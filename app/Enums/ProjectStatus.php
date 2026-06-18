<?php

namespace App\Enums;

enum ProjectStatus: string
{
    case Planning = 'planning';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Canceled = 'canceled';

    public function label(): string
    {
        return match ($this) {
            self::Planning => 'Planejamento',
            self::InProgress => 'Em andamento',
            self::Completed => 'Concluido',
            self::Canceled => 'Cancelado',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Planning => 'gray',
            self::InProgress => 'info',
            self::Completed => 'success',
            self::Canceled => 'danger',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $status): array => [$status->value => $status->label()])
            ->all();
    }
}
