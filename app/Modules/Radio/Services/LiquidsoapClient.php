<?php

namespace App\Modules\Radio\Services;

use Illuminate\Support\Facades\Log;

class LiquidsoapClient
{
    private $socket;
    private string $host;
    private int $port;
    private float $timeout;

    public function __construct()
    {
        $this->host = config('radio.liquidsoap.host', '127.0.0.1');
        $this->port = (int) config('radio.liquidsoap.port', 1234);
        $this->timeout = (float) config('radio.liquidsoap.timeout', 3.0);
    }

    public function connect(): bool
    {
        if ($this->isConnected()) {
            return true;
        }

        $errno = 0;
        $errstr = '';

        $this->socket = @fsockopen(
            $this->host,
            $this->port,
            $errno,
            $errstr,
            $this->timeout
        );

        if (!$this->socket) {
            Log::warning("[Liquidsoap] Connection failed: {$errstr} ({$errno})");
            return false;
        }

        stream_set_timeout($this->socket, (int) $this->timeout);

        $this->read(); // consume greeting

        return true;
    }

    public function disconnect(): void
    {
        if ($this->isConnected()) {
            fclose($this->socket);
        }
        $this->socket = null;
    }

    public function isConnected(): bool
    {
        return is_resource($this->socket) || $this->socket !== null;
    }

    public function command(string $cmd): string
    {
        if (!$this->isConnected()) {
            if (!$this->connect()) {
                return '';
            }
        }

        $cmd = trim($cmd) . "\n";
        fwrite($this->socket, $cmd);
        return $this->read();
    }

    public function reload(string $sourceId): bool
    {
        $response = $this->command("{$sourceId}.reload");
        return str_contains($response, 'OK');
    }

    public function skip(string $sourceId): bool
    {
        $response = $this->command("{$sourceId}.skip");
        return str_contains($response, 'OK');
    }

    public function metadata(string $sourceId): array
    {
        $response = $this->command("{$sourceId}.metadata");

        if (empty($response)) {
            return [];
        }

        $meta = [];
        preg_match_all('/(\w+)="([^"]*)"/', $response, $matches, PREG_SET_ORDER);

        foreach ($matches as $match) {
            $meta[$match[1]] = $match[2];
        }

        return $meta;
    }

    public function remaining(string $sourceId): ?int
    {
        $response = $this->command("{$sourceId}.remaining");
        $response = trim($response);

        if (is_numeric($response)) {
            return (int) $response;
        }

        return null;
    }

    public function listSources(): array
    {
        $response = $this->command('list');
        if (empty($response)) {
            return [];
        }

        return array_filter(explode("\n", trim($response)));
    }

    public function nowPlaying(string $sourceId): array
    {
        return $this->metadata($sourceId);
    }

    private function read(): string
    {
        if (!$this->isConnected()) {
            return '';
        }

        $buffer = '';
        stream_set_blocking($this->socket, false);

        $start = microtime(true);
        while (microtime(true) - $start < $this->timeout) {
            while (!feof($this->socket)) {
                $chunk = fread($this->socket, 4096);
                if ($chunk === false || $chunk === '') {
                    break 2;
                }
                $buffer .= $chunk;
            }
            usleep(50000);
        }

        stream_set_blocking($this->socket, true);

        if (str_ends_with($buffer, "\r\nEND\r\n")) {
            $buffer = substr($buffer, 0, -7);
        }

        return trim($buffer);
    }

    public function __destruct()
    {
        $this->disconnect();
    }
}
