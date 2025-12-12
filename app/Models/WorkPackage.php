<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkPackage extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'project_id',
        'parent_id',
        'code',
        'name',
        'description',
        'planned_start_date',
        'planned_end_date',
        'actual_start_date',
        'actual_end_date',
        'planned_effort',
        'actual_effort',
        'budget',
        'actual_cost',
        'progress',
        'status',
        'responsible_id',
        'predecessors',
        'successors',
        'metadata',
    ];

    protected $casts = [
        'planned_start_date' => 'date',
        'planned_end_date' => 'date',
        'actual_start_date' => 'date',
        'actual_end_date' => 'date',
        'planned_effort' => 'decimal:2',
        'actual_effort' => 'decimal:2',
        'budget' => 'integer',
        'actual_cost' => 'integer',
        'progress' => 'integer',
        'predecessors' => 'array',
        'successors' => 'array',
        'metadata' => 'array',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function parent()
    {
        return $this->belongsTo(WorkPackage::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(WorkPackage::class, 'parent_id');
    }

    public function responsible()
    {
        return $this->belongsTo(User::class, 'responsible_id');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}
