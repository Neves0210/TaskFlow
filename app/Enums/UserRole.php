<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Collaborator = 'collaborator';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrador',
            self::Collaborator => 'Colaborador',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $role): array => [$role->value => $role->label()])
            ->all();
    }
}
