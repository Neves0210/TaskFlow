<?php

namespace App\Filament\Resources\Tasks\Schemas;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TaskForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('project_id')
                    ->label('Projeto')
                    ->relationship('project', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('assigned_user_id')
                    ->label('Responsavel')
                    ->relationship('assignedUser', 'name')
                    ->searchable()
                    ->preload(),
                TextInput::make('title')
                    ->label('Titulo')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->label('Descricao')
                    ->rows(4)
                    ->columnSpanFull(),
                Select::make('priority')
                    ->label('Prioridade')
                    ->options(TaskPriority::options())
                    ->required()
                    ->default(TaskPriority::Medium->value),
                Select::make('status')
                    ->label('Status')
                    ->options(TaskStatus::options())
                    ->required()
                    ->default(TaskStatus::Pending->value),
                DatePicker::make('due_date')
                    ->label('Data limite'),
            ])
            ->columns(2);
    }
}
