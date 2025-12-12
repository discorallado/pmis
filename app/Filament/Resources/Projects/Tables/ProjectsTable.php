<?php

namespace App\Filament\Resources\Projects\Tables;

use App\Enums\PriorityEnum;
use App\Enums\ProjectStatusEnum;
use App\Filament\Tables\Columns\ProgressColumn;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProjectsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // Primary Info
                TextColumn::make('code')
                    ->label('Project Code')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('name')
                    ->label('Project Name')
                    ->searchable()
                    ->sortable()
                    ->limit(40)
                    ->tooltip(fn(TextColumn $column): ?string => $column->getState()),

                // Status & Priority
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn(ProjectStatusEnum $state): string => match ($state) {
                        ProjectStatusEnum::Planned => 'info',
                        ProjectStatusEnum::Active => 'success',
                        ProjectStatusEnum::Paused => 'warning',
                        ProjectStatusEnum::Completed => 'gray',
                        ProjectStatusEnum::Cancelled => 'danger',
                    })
                    ->searchable()
                    ->sortable(),
                TextColumn::make('priority')
                    ->label('Priority')
                    ->badge()
                    ->color(fn(PriorityEnum $state): string => match ($state) {
                        PriorityEnum::LOW => 'info',
                        PriorityEnum::MEDIUM => 'warning',
                        PriorityEnum::HIGH => 'danger',
                        PriorityEnum::CRITICAL => 'danger',
                    })
                    ->searchable()
                    ->sortable(),

                // Team
                TextColumn::make('manager.name')
                    ->label('Project Manager')
                    ->searchable()
                    ->sortable()
                    ->placeholder('-'),

                // Progress
                ProgressColumn::make('progress')
                    ->label('Progress')
                    // ->colors(['warning' => 50, 'success' => 100])
                    ->sortable(),

                // Dates
                TextColumn::make('planned_start_date')
                    ->label('Planned Start')
                    ->date('M d, Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('planned_end_date')
                    ->label('Planned End')
                    ->date('M d, Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('start_date')
                    ->label('Actual Start')
                    ->date('M d, Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('end_date')
                    ->label('Actual End')
                    ->date('M d, Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                // Budget Info
                TextColumn::make('budget')
                    ->label('Budget')
                    ->money('USD')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('actual_cost')
                    ->label('Actual Cost')
                    ->money('USD')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                // Timestamps
                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('M d, Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime('M d, Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->label('Deleted')
                    ->dateTime('M d, Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(ProjectStatusEnum::class),
                SelectFilter::make('priority')
                    ->label('Priority')
                    ->options(PriorityEnum::class),
                Filter::make('budget_range')
                    ->label('Over Budget')
                    ->query(fn(Builder $query): Builder => $query->whereColumn('actual_cost', '>', 'budget')),
                Filter::make('not_started')
                    ->label('Not Started')
                    ->query(fn(Builder $query): Builder => $query->whereNull('start_date')),
                Filter::make('in_progress')
                    ->label('In Progress')
                    ->query(fn(Builder $query): Builder => $query->whereNotNull('start_date')->whereNull('end_date')),
                TrashedFilter::make(),
            ])
            ->defaultSort('planned_start_date', 'desc')
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
