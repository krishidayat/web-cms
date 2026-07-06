<?php

namespace App\Filament\Pages;

use App\Models\Schedule;
use App\Models\Station;
use Carbon\Carbon;
use Filament\Pages\Page;
use Filament\Notifications\Notification;

class ScheduleCalendar extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationLabel = 'Kalender Jadwal';
    protected static ?string $navigationGroup = 'Radio';
    protected static ?int $navigationSort = 5;
    protected static ?string $slug = 'schedule-calendar';
    protected static string $view = 'filament.pages.schedule-calendar';

    public ?string $stationId = null;
    public string $weekStart = '';
    public string $viewMode = 'week';
    public string $resolution = '60';

    public function mount(): void
    {
        $this->weekStart = now()->startOfWeek(Carbon::MONDAY)->format('Y-m-d');
        $first = Station::where('is_active', true)->first();
        $this->stationId = $first ? (string) $first->id : null;
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->role !== 'user';
    }

    public function getStations()
    {
        return Station::where('is_active', true)->get(['id', 'name', 'slug']);
    }

    public function getNowPlaying(): ?array
    {
        $now = now();
        $dayKey = strtolower($now->format('l'));
        $today = $now->format('Y-m-d');

        $schedules = $this->getSchedules();
        foreach ($schedules as $s) {
            if ($s['day'] === $dayKey && $s['date'] === $today && $s['is_currently_on']) {
                return $s;
            }
        }
        return null;
    }

    public function getDaysProperty(): array
    {
        $start = Carbon::parse($this->weekStart);

        if ($this->viewMode === 'day') {
            return [[
                'date'     => $start->format('Y-m-d'),
                'dayName'  => $start->format('l'),
                'dayLabel' => $start->isoFormat('dddd D MMMM YYYY'),
                'isToday'  => $start->isToday(),
            ]];
        }

        $days = [];
        for ($i = 0; $i < 7; $i++) {
            $date = $start->copy()->addDays($i);
            $days[] = [
                'date'     => $date->format('Y-m-d'),
                'dayName'  => $date->format('l'),
                'dayLabel' => $date->isoFormat('dddd D'),
                'isToday'  => $date->isToday(),
            ];
        }
        return $days;
    }

    public function getSchedules()
    {
        if (!$this->stationId) return [];

        $schedules = Schedule::with('show.station')
            ->where('station_id', $this->stationId)
            ->where('is_active', true)
            ->orderBy('start_time')
            ->get();

        $days = $this->days;
        $result = [];
        $now = now();

        foreach ($days as $day) {
            $date = Carbon::parse($day['date']);
            $dayKey = strtolower($date->format('l'));

            foreach ($schedules as $schedule) {
                if (!$schedule->isActiveOnDate($date)) continue;

                $start = Carbon::parse($schedule->start_time);
                $end = Carbon::parse($schedule->end_time);
                $durationMinutes = $start->diffInMinutes($end);

                $scheduleStart = Carbon::parse($day['date'] . ' ' . $schedule->start_time->format('H:i:s'));
                $scheduleEnd = Carbon::parse($day['date'] . ' ' . $schedule->end_time->format('H:i:s'));
                if ($scheduleEnd->lessThan($scheduleStart)) {
                    $scheduleEnd->addDay();
                }
                $isCurrentlyOn = $day['isToday'] && $now->between($scheduleStart, $scheduleEnd);
                $isComingNext = $day['isToday'] && $now->lessThan($scheduleStart) && !$isCurrentlyOn;

                $startLabel = $schedule->start_time instanceof Carbon
                    ? $schedule->start_time->format('H:i')
                    : substr((string) $schedule->start_time, 0, 5);
                $endLabel = $schedule->end_time instanceof Carbon
                    ? $schedule->end_time->format('H:i')
                    : substr((string) $schedule->end_time, 0, 5);

                $result[] = [
                    'id'               => $schedule->id,
                    'show_id'          => $schedule->show_id,
                    'day'              => $dayKey,
                    'date'             => $day['date'],
                    'show_name'        => $schedule->show?->name ?? $schedule->name,
                    'host'             => $schedule->show?->host,
                    'color'            => $schedule->show?->color ?? $schedule->color ?? '#0EA5E9',
                    'start_time'       => $startLabel,
                    'end_time'         => $endLabel,
                    'start_label'      => $startLabel,
                    'end_label'        => $endLabel,
                    'duration_minutes' => $durationMinutes,
                    'top_pct'          => $this->timeToPercent($startLabel),
                    'height_pct'       => max($this->minutesToPercent($durationMinutes), 2.5),
                    'priority'         => $schedule->priority,
                    'has_playlist'     => $schedule->show?->auto_playlist ?? false,
                    'is_live'          => $schedule->show?->type === 'live',
                    'genre'            => $schedule->show?->genre,
                    'is_currently_on'  => $isCurrentlyOn,
                    'is_coming_next'   => $isComingNext,
                ];
            }
        }

        usort($result, fn($a, $b) => strcmp($a['start_time'], $b['start_time']));

        return $result;
    }

    public function getHours(): array
    {
        $resolutionMin = (int) $this->resolution;
        $hours = [];
        for ($h = 0; $h < 24; $h++) {
            for ($m = 0; $m < 60; $m += $resolutionMin) {
                $hours[] = sprintf('%02d:%02d', $h, $m);
            }
        }
        return $hours;
    }

    private function timeToPercent(string $time): float
    {
        $parts = explode(':', $time);
        return ((int) $parts[0] * 60 + (int) ($parts[1] ?? 0)) / 1440 * 100;
    }

    private function minutesToPercent(int $minutes): float
    {
        return $minutes / 1440 * 100;
    }

    public function previousWeek(): void
    {
        if ($this->viewMode === 'day') {
            $this->weekStart = Carbon::parse($this->weekStart)->subDay()->format('Y-m-d');
        } else {
            $this->weekStart = Carbon::parse($this->weekStart)->subWeek()->format('Y-m-d');
        }
    }

    public function nextWeek(): void
    {
        if ($this->viewMode === 'day') {
            $this->weekStart = Carbon::parse($this->weekStart)->addDay()->format('Y-m-d');
        } else {
            $this->weekStart = Carbon::parse($this->weekStart)->addWeek()->format('Y-m-d');
        }
    }

    public function goToToday(): void
    {
        $this->weekStart = now()->startOfWeek(Carbon::MONDAY)->format('Y-m-d');
        if ($this->viewMode === 'day') {
            $this->weekStart = now()->format('Y-m-d');
        }
    }

    public function getWeekLabel(): string
    {
        if ($this->viewMode === 'day') {
            return Carbon::parse($this->weekStart)->isoFormat('dddd, D MMMM YYYY');
        }
        $start = Carbon::parse($this->weekStart);
        $end = $start->copy()->addDays(6);
        return $start->isoFormat('D MMM') . ' — ' . $end->isoFormat('D MMM YYYY');
    }

    public function getCurrentTimePercent(): float
    {
        $now = now();
        $minutes = (int) $now->format('H') * 60 + (int) $now->format('i');
        return $minutes / 1440 * 100;
    }

    public function updateSchedule(int $scheduleId, string $dayOfWeek, string $newTime): void
    {
        $schedule = Schedule::find($scheduleId);
        if (!$schedule) {
            Notification::make()->title('Jadwal tidak ditemukan')->danger()->send();
            return;
        }

        $schedule->update([
            'day_of_week' => $dayOfWeek,
            'start_time'  => $newTime,
        ]);

        Notification::make()
            ->title('Jadwal diperbarui')
            ->success()
            ->send();
    }

    public function deleteSchedule(int $scheduleId): void
    {
        $schedule = Schedule::find($scheduleId);
        if ($schedule) {
            $schedule->delete();
            Notification::make()->title('Jadwal dihapus')->success()->send();
        }
    }
}
