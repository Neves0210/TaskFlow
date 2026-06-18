<?php

namespace App\Filament\Resources\Comments\Schemas;

use App\Enums\UserRole;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class CommentForm
{
    public static function configure(Schema $schema): Schema
    {
        $user = auth()->user();

        return $schema
            ->components([
                Select::make('task_id')
                    ->label('Tarefa')
                    ->relationship('task', 'title')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('user_id')
                    ->label('Autor')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->default($user?->id)
                    ->required()
                    ->visible($user?->role === UserRole::Admin),
                Hidden::make('user_id')
                    ->default($user?->id)
                    ->visible($user?->role !== UserRole::Admin),
                Textarea::make('comment')
                    ->label('Comentario')
                    ->required()
                    ->rows(5)
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }
}
