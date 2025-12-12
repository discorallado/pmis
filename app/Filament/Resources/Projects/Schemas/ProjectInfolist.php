<?php

namespace App\Filament\Resources\Projects\Schemas;

use App\Filament\Infolists\Components\ProgressEntry;
use App\Models\Project;
use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class ProjectInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('etapas')
                    ->tabs([
                        Tab::make('Inicio')
                            ->icon('heroicon-o-rocket-launch')
                            ->schema([
                                Section::make('Información básica')
                                    ->description('Datos principales del proyecto')
                                    ->columns(2)
                                    ->schema([
                                        TextEntry::make('code')
                                            ->label('Código')
                                            ->placeholder('-'),

                                        TextEntry::make('name')
                                            ->label('Nombre')
                                            ->placeholder('-'),

                                        TextEntry::make('description')
                                            ->label('Descripción')
                                            ->placeholder('-')
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('Equipo')
                                    ->description('Responsables clave del proyecto')
                                    ->columns(2)
                                    ->schema([
                                        TextEntry::make('manager.name')
                                            ->label('Director del proyecto')
                                            ->placeholder('-'),

                                        TextEntry::make('sponsor.name')
                                            ->label('Patrocinador')
                                            ->placeholder('-'),
                                    ]),
                            ])
                            ->columns(1),

                        Tab::make('Planificación')
                            ->icon('heroicon-o-calendar')
                            ->schema([
                                Section::make('Estado y prioridades')
                                    ->columns(2)
                                    ->schema([
                                        TextEntry::make('status')
                                            ->label('Estado')
                                            ->badge()
                                            ->placeholder('-'),

                                        TextEntry::make('priority')
                                            ->label('Prioridad')
                                            ->badge()
                                            ->placeholder('-'),
                                    ]),

                                Section::make('Cronograma planificado')
                                    ->columns(2)
                                    ->schema([
                                        TextEntry::make('planned_start_date')
                                            ->label('Inicio planificado')
                                            ->date()
                                            ->placeholder('-'),

                                        TextEntry::make('planned_end_date')
                                            ->label('Fin planificado')
                                            ->date()
                                            ->placeholder('-'),
                                    ]),

                                Section::make('Presupuesto')
                                    ->columns(2)
                                    ->schema([
                                        TextEntry::make('budget')
                                            ->label('Presupuesto (USD)')
                                            ->money('USD')
                                            ->placeholder('-'),

                                        TextEntry::make('actual_cost')
                                            ->label('Costo actual (USD)')
                                            ->money('USD')
                                            ->placeholder('-'),
                                    ]),
                            ])
                            ->columns(1),

                        Tab::make('Ejecución y Cierre')
                            ->icon('heroicon-o-check-badge')
                            ->schema([
                                Section::make('Cronograma real')
                                    ->columns(2)
                                    ->schema([
                                        TextEntry::make('start_date')
                                            ->label('Inicio real')
                                            ->date()
                                            ->placeholder('-'),

                                        TextEntry::make('end_date')
                                            ->label('Fin real')
                                            ->date()
                                            ->placeholder('-'),
                                    ]),

                                Section::make('Seguimiento')
                                    ->columns(2)
                                    ->schema([
                                        ProgressEntry::make('progress')
                                            ->label('Progreso (%)'),

                                        TextEntry::make('placeholder')
                                            ->label('')
                                            ->hidden(),
                                    ]),

                                Section::make('Alcance y entregables')
                                    ->columns(1)
                                    ->schema([
                                        TextEntry::make('objectives')
                                            ->label('Objetivos')
                                            ->placeholder('-')
                                            ->html()
                                            ->columnSpanFull(),

                                        TextEntry::make('scope')
                                            ->label('Alcance')
                                            ->placeholder('-')
                                            ->html()
                                            ->columnSpanFull(),

                                        TextEntry::make('deliverables')
                                            ->label('Entregables')
                                            ->placeholder('-')
                                            ->html()
                                            ->columnSpanFull(),

                                        TextEntry::make('success_criteria')
                                            ->label('Criterios de éxito')
                                            ->placeholder('-')
                                            ->html()
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('Ajustes avanzados')
                                    ->columns(1)
                                    ->schema([
                                        TextEntry::make('metadata')
                                            ->label('Metadatos (JSON)')
                                            ->placeholder('-')
                                            ->columnSpanFull(),

                                        TextEntry::make('created_at')
                                            ->label('Creado')
                                            ->dateTime()
                                            ->placeholder('-'),

                                        TextEntry::make('updated_at')
                                            ->label('Actualizado')
                                            ->dateTime()
                                            ->placeholder('-'),

                                        TextEntry::make('deleted_at')
                                            ->label('Eliminado')
                                            ->dateTime()
                                            ->visible(fn(Project $record): bool => $record->trashed())
                                            ->placeholder('-'),
                                    ]),
                            ])
                            ->columns(1),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
