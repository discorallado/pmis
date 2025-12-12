<?php

namespace App\Models;

use App\Enums\PriorityEnum;
use App\Enums\ProjectStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'description',
        'status',
        'priority',
        'start_date',
        'end_date',
        'planned_start_date',
        'planned_end_date',
        'budget',
        'actual_cost',
        'progress',
        'project_manager_id',
        'sponsor_id',
        'objectives',
        'scope',
        'deliverables',
        'success_criteria',
        'metadata',
    ];

    protected $casts = [
        'status' => ProjectStatusEnum::class,
        'priority' => PriorityEnum::class,
        'start_date' => 'date',
        'end_date' => 'date',
        'planned_start_date' => 'date',
        'planned_end_date' => 'date',
        'budget' => 'integer',
        'actual_cost' => 'integer',
        'progress' => 'integer',
        'metadata' => 'array',
    ];

    // Relations
    public function manager()
    {
        return $this->belongsTo(User::class, 'project_manager_id');
    }

    public function sponsor()
    {
        return $this->belongsTo(User::class, 'sponsor_id');
    }

    public function workPackages()
    {
        return $this->hasMany(WorkPackage::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function costs()
    {
        return $this->hasMany(Cost::class);
    }

    public function risks()
    {
        return $this->hasMany(Risk::class);
    }

    public function contracts()
    {
        return $this->hasMany(Contract::class);
    }

    public function communications()
    {
        return $this->hasMany(Communication::class);
    }

    public function stakeholders()
    {
        return $this->hasMany(Stakeholder::class);
    }

    public function qualityMetrics()
    {
        return $this->hasMany(QualityMetric::class);
    }

    public function documents()
    {
        return $this->hasMany(ProjectDocument::class);
    }

    public function resources()
    {
        return $this->belongsToMany(Resource::class, 'project_resource')
            ->using(ProjectResource::class)
            ->withPivot(['allocated_units', 'utilization_rate', 'start_date', 'end_date', 'budget_cost', 'actual_cost', 'calendar', 'metadata'])
            ->withTimestamps();
    }
}
