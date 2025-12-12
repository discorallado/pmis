<?php

namespace App\Models;

use App\Enums\PriorityEnum;
use App\Enums\TaskStatusEnum;
use App\Enums\TaskTypeEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'project_id',
        'work_package_id',
        'code',
        'name',
        'description',
        'type',
        'status',
        'priority',
        'planned_start_date',
        'planned_end_date',
        'actual_start_date',
        'actual_end_date',
        'planned_effort',
        'actual_effort',
        'progress',
        'assigned_to',
        'reviewer_id',
        'dependencies',
        'tags',
        'metadata',
    ];

    protected $casts = [
        'type' => TaskTypeEnum::class,
        'status' => TaskStatusEnum::class,
        'priority' => PriorityEnum::class,
        'planned_start_date' => 'date',
        'planned_end_date' => 'date',
        'actual_start_date' => 'date',
        'actual_end_date' => 'date',
        'planned_effort' => 'decimal:2',
        'actual_effort' => 'decimal:2',
        'progress' => 'integer',
        'dependencies' => 'array',
        'tags' => 'array',
        'metadata' => 'array',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function workPackage()
    {
        return $this->belongsTo(WorkPackage::class);
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function costs()
    {
        return $this->hasMany(Cost::class);
    }
}
