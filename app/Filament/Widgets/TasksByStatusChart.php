<?php

namespace App\Filament\Widgets;

use App\Enums\TaskStatus;
use App\Models\Task;
use Filament\Widgets\ChartWidget;

class TasksByStatusChart extends ChartWidget
{
    protected ?string $heading = 'Tarefas por status';

    protected function getData(): array
    {
        $counts = Task::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'datasets' => [
                [
                    'label' => 'Tarefas',
                    'data' => collect(TaskStatus::cases())
                        ->map(fn (TaskStatus $status): int => (int) $counts->get($status->value, 0))
                        ->all(),
                ],
            ],
            'labels' => collect(TaskStatus::cases())
                ->map(fn (TaskStatus $status): string => $status->label())
                ->all(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
