<?php

namespace App\Filament\Resources\StudentResource\Widgets;
use App\Models\Student;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StudentStats extends BaseWidget
{
    protected function getStats(): array
    {
    return [
        Stat::make('Всего студентов', \App\Models\Student::count())
            ->color('primary'),

        Stat::make('Новые', \App\Models\Student::where('status', 'new')->count())
            ->color('warning'),

        Stat::make('В обработке', \App\Models\Student::where('status', 'processing')->count())
            ->color('info'),

        Stat::make('Приняты', \App\Models\Student::where('status', 'accepted')->count())
            ->color('success'),

        Stat::make('Отклонены', \App\Models\Student::where('status', 'rejected')->count())
            ->color('danger'),
    ];
    }
}
