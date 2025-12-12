<?php

namespace App\Filament\Resources\Projects\Resources\WorkPackages\Resources\Tasks;

use App\Filament\Resources\Projects\Resources\WorkPackages\Resources\Tasks\Pages\CreateTask;
use App\Filament\Resources\Projects\Resources\WorkPackages\Resources\Tasks\Pages\EditTask;
use App\Filament\Resources\Projects\Resources\WorkPackages\Resources\Tasks\Pages\ViewTask;
use App\Filament\Resources\Projects\Resources\WorkPackages\Resources\Tasks\Schemas\TaskForm;
use App\Filament\Resources\Projects\Resources\WorkPackages\Resources\Tasks\Schemas\TaskInfolist;
use App\Filament\Resources\Projects\Resources\WorkPackages\Resources\Tasks\Tables\TasksTable;
use App\Filament\Resources\Projects\Resources\WorkPackages\WorkPackageResource;
use App\Models\Task;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TaskResource extends Resource
{
    protected static ?string $model = Task::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $parentResource = WorkPackageResource::class;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return TaskForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TaskInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TasksTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'create' => CreateTask::route('/create'),
            'view' => ViewTask::route('/{record}'),
            'edit' => EditTask::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
