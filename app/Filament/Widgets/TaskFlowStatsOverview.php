<?php

namespace App\Filament\Widgets;

use App\Enums\TaskStatus;
use App\Models\Project;
use App\Models\Task;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TaskFlowStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total de projetos', Project::count())
                ->description('Projetos cadastrados'),
            Stat::make('Total de tarefas', Task::count())
                ->description('Tarefas cadastradas'),
            Stat::make('Tarefas pendentes', Task::where('status', TaskStatus::Pending->value)->count())
                ->color('warning'),
            Stat::make('Tarefas concluidas', Task::where('status', TaskStatus::Completed->value)->count())
                ->color('success'),
        ];
    }
}
