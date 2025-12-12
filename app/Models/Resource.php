<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Resource extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'description',
        'type',
        'role',
        'manager_id',
        'cost_rate',
        'availability',
        'skills',
        'metadata',
    ];

    protected $casts = [
        'cost_rate' => 'integer',
        'availability' => 'decimal:2',
        'skills' => 'array',
        'metadata' => 'array',
    ];

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function projects()
    {
        return $this->belongsToMany(Project::class, 'project_resource')
            ->using(ProjectResource::class)
            ->withPivot(['allocated_units', 'utilization_rate', 'start_date', 'end_date', 'budget_cost', 'actual_cost', 'calendar', 'metadata'])
            ->withTimestamps();
    }
}
