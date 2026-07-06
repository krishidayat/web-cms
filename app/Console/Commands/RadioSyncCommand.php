<?php

namespace App\Console\Commands;

use App\Modules\Radio\Services\SchedulerEngine;
use Illuminate\Console\Command;

class RadioSyncCommand extends Command
{
    protected $signature = 'radio:sync
                            {station? : Station slug or ID to sync (omit for all)}
                            {--dry-run : Preview without making changes}
                            {--verbose : Show detailed output}';

    protected $description = 'Sync all radio stations with Liquidsoap based on current schedule';

    public function handle(): int
    {
        $engine = new SchedulerEngine();
        $wib = $engine->getWIB();

        $this->info("=== Radio Scheduler Sync ===");
        $this->info("WIB: {$wib->format('Y-m-d H:i:s')}");

        if ($this->option('dry-run')) {
            $this->warn("DRY RUN — no changes will be made");
        }

        if ($this->argument('station')) {
            $station = \App\Models\Station::where('slug', $this->argument('station'))
                ->orWhere('id', $this->argument('station'))
                ->first();

            if (!$station) {
                $this->error("Station not found: " . $this->argument('station'));
                return 1;
            }

            $schedule = $engine->getActiveSchedule($station);
            $this->displayStationStatus($station, $schedule);

            if (!$this->option('dry-run')) {
                $result = $engine->syncStation($station);
                $this->displayResult($result);
            }
        } else {
            $stations = \App\Models\Station::where('is_active', true)->get();
            $this->info("Processing {$stations->count()} stations...");

            foreach ($stations as $station) {
                $schedule = $engine->getActiveSchedule($station);

                if ($this->option('verbose')) {
                    $this->displayStationStatus($station, $schedule);
                }

                if (!$this->option('dry-run')) {
                    $result = $engine->syncStation($station);
                    $statusIcon = $result['status'] === 'ok' ? '✔' : '✘';
                    $this->line("  {$statusIcon} {$result['station_slug']}: {$result['schedule_name']} [{$result['show_type']}]");
                }
            }
        }

        $this->info("Sync complete.");
        return 0;
    }

    protected function displayStationStatus($station, $schedule): void
    {
        $host = $station->name;
        $show = $schedule?->name ?? '-';
        $type = $schedule?->show_type ?? 'idle';
        $active = $schedule ? 'ACTIVE' : 'idle';

        $this->line("  [{$host}] {$show} ({$type}) — {$active}");
    }

    protected function displayResult(array $result): void
    {
        if ($this->option('verbose')) {
            if (isset($result['now_playing'])) {
                $np = $result['now_playing'];
                $this->line("    ▶ Now: {$np['title']}" . (isset($np['artist']) ? " — {$np['artist']}" : ''));
            }
            if (isset($result['note'])) {
                $this->warn("    ⚠ {$result['note']}");
            }
            if (isset($result['error'])) {
                $this->error("    ✘ {$result['error']}");
            }
        }
    }
}
