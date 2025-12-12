<?php

namespace App\Filament\Resources\Projects\Schemas;

use App\Enums\PriorityEnum;
use App\Enums\ProjectStatusEnum;
use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Slider;
use Filament\Forms\Components\Slider\Enums\PipsMode;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\RawJs;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('etapas')
                    ->persistTab()
                    ->id('project-tabs')
                    ->tabs([
                        Tab::make('Inicio')
                            ->icon('heroicon-o-rocket-launch')
                            ->schema([
                                Section::make('Información básica')
                                    ->description('Datos principales del proyecto')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('code')
                                            ->label('Código')
                                            ->placeholder('p. ej. PROJ-2025-001')
                                            ->unique('projects', 'code', ignoreRecord: true)
                                            ->required(),

                                        TextInput::make('name')
                                            ->label('Nombre')
                                            ->placeholder('Nombre descriptivo del proyecto')
                                            ->required(),

                                        Textarea::make('description')
                                            ->label('Descripción')
                                            ->placeholder('Resumen corto del proyecto')
                                            ->rows(4)
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('Equipo')
                                    ->description('Responsables clave del proyecto')
                                    ->columns(2)
                                    ->schema([
                                        Select::make('project_manager_id')
                                            ->label('Director del proyecto')
                                            ->relationship('manager', 'name')
                                            ->searchable()
                                            ->preload()
                                            ->required(),

                                        Select::make('sponsor_id')
                                            ->label('Patrocinador')
                                            ->relationship('sponsor', 'name')
                                            ->searchable()
                                            ->preload(),
                                    ]),
                            ])
                            ->columns(1),

                        Tab::make('Planificación')
                            ->icon('heroicon-o-calendar')
                            ->schema([
                                Section::make('Estado y prioridades')
                                    ->columns(2)
                                    ->schema([
                                        Select::make('status')
                                            ->label('Estado')
                                            ->options(ProjectStatusEnum::options())
                                            ->default(ProjectStatusEnum::Planned->value)
                                            ->required(),

                                        ToggleButtons::make('priority')
                                            ->label('Prioridad')
                                            ->options(PriorityEnum::options())
                                            ->default(PriorityEnum::MEDIUM)
                                            ->colors(PriorityEnum::colors())
                                            ->icons(PriorityEnum::icons())
                                            ->inline()
                                            // ->columns(3)
                                            ->required(),
                                    ]),

                                Section::make('Cronograma planificado')
                                    ->columns(2)
                                    ->schema([
                                        DatePicker::make('planned_start_date')
                                            ->label('Inicio planificado')
                                            ->required(),

                                        DatePicker::make('planned_end_date')
                                            ->label('Fin planificado')
                                            ->required(),
                                    ]),

                                Section::make('Presupuesto')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('budget')
                                            ->label('Presupuesto $')
                                            ->numeric()
                                            ->mask(RawJs::make('$money($input,\',\', \'.\')'))
                                            ->stripCharacters('.')
                                            ->minValue(0)
                                            ->prefix('$')
                                            ->required(),

                                        TextInput::make('actual_cost')
                                            ->label('Costo actual $')
                                            ->numeric()
                                            ->mask(RawJs::make('$money($input,\',\', \'.\')'))
                                            ->stripCharacters('.')
                                            ->minValue(0)
                                            ->prefix('$')
                                            ->helperText('Se actualizará desde tareas y recursos'),
                                    ]),
                            ])
                            ->columns(1),

                        Tab::make('Ejecución y Cierre')
                            ->icon('heroicon-o-check-badge')
                            ->schema([
                                Section::make('Cronograma real')
                                    ->columns(2)
                                    ->schema([
                                        DatePicker::make('start_date')
                                            ->label('Inicio real'),

                                        DatePicker::make('end_date')
                                            ->label('Fin real'),
                                    ]),

                                Section::make('Seguimiento')
                                    ->columns(2)
                                    ->schema([
                                        Slider::make('progress')
                                            ->range(minValue: 0, maxValue: 100)
                                            ->tooltips(RawJs::make(<<<'JS'
        `${$value.toFixed(0)}%`
        JS))
                                            ->fillTrack()
                                            ->pips(density: 5)
                                            ->pipsFormatter(RawJs::make(<<<'JS'
        `${$value.toFixed(0)}%`
        JS))
                                            ->step(5)
                                            ->label('Progreso (%)')
                                            ->default(0),

                                        TextInput::make('unused_placeholder')
                                            ->label('')
                                            ->hidden(),
                                    ]),

                                Section::make('Alcance y entregables')
                                    ->columns(1)
                                    ->schema([
                                        RichEditor::make('objectives')
                                            ->label('Objetivos')
                                            ->columnSpanFull(),

                                        RichEditor::make('scope')
                                            ->label('Alcances')
                                            ->columnSpanFull(),

                                        RichEditor::make('deliverables')
                                            ->label('Entregables')
                                            ->columnSpanFull(),

                                        RichEditor::make('success_criteria')
                                            ->label('Criterios de éxito')
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('Ajustes avanzados')
                                    ->columns(1)
                                    ->schema([
                                        Textarea::make('metadata')
                                            ->label('Metadatos (JSON)')
                                            ->rows(5)
                                            ->columnSpanFull(),
                                    ]),
                            ])
                            ->columns(1),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
