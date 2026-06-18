<?php

namespace App\Filament\Resources\Projects\Schemas;

use App\Enums\ProjectStatus;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nome')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->label('Descricao')
                    ->rows(4)
                    ->columnSpanFull(),
                DatePicker::make('start_date')
                    ->label('Data de inicio')
                    ->required(),
                DatePicker::make('end_date')
                    ->label('Data de termino')
                    ->afterOrEqual('start_date'),
                Select::make('status')
                    ->label('Status')
                    ->options(ProjectStatus::options())
                    ->required()
                    ->default(ProjectStatus::Planning->value),
            ])
            ->columns(2);
    }
}
