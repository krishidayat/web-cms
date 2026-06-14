<?php

namespace App\Helpers;

use Carbon\Carbon;

class CalendarHelper
{
    public static function generate(int $year, int $month): array
    {
        $startOfMonth = Carbon::create($year, $month, 1);
        $endOfMonth = $startOfMonth->copy()->endOfMonth();

        $startOfCalendar = $startOfMonth->copy()->startOfWeek(Carbon::SUNDAY);
        $endOfCalendar = $endOfMonth->copy()->endOfWeek(Carbon::SATURDAY);

        $weeks = [];
        $current = $startOfCalendar->copy();

        while ($current->lte($endOfCalendar)) {
            $week = [];
            for ($i = 0; $i < 7; $i++) {
                $week[] = [
                    'date' => $current->copy(),
                    'isCurrentMonth' => $current->month === $month,
                    'isToday' => $current->isToday(),
                ];
                $current->addDay();
            }
            $weeks[] = $week;
        }

        return $weeks;
    }

    public static function monthName(int $month): string
    {
        return Carbon::create()->month($month)->locale('id')->translatedFormat('F');
    }
}
