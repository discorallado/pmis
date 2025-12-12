<?php

namespace App\Models;

use App\Enums\CostTypeEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cost extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'project_id',
        'work_package_id',
        'task_id',
        'estimated_cost',
        'actual_cost',
        'cost_type',
        'description',
        'incurred_date',
        'metadata',
    ];

    protected $casts = [
        'estimated_cost' => 'integer',
        'actual_cost' => 'integer',
        'cost_type' => CostTypeEnum::class,
        'incurred_date' => 'date',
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

    public function task()
    {
        return $this->belongsTo(Task::class);
    }
}
