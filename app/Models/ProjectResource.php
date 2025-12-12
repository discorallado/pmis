<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class ProjectResource extends Pivot
{
    use HasFactory;

    protected $table = 'project_resource';

    protected $fillable = [
        'project_id',
        'resource_id',
        'allocated_units',
        'utilization_rate',
        'start_date',
        'end_date',
        'budget_cost',
        'actual_cost',
        'calendar',
        'metadata',
    ];

    protected $casts = [
        'allocated_units' => 'decimal:2',
        'utilization_rate' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'budget_cost' => 'integer',
        'actual_cost' => 'integer',
        'calendar' => 'array',
        'metadata' => 'array',
    ];
}
