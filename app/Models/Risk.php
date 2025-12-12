<?php

namespace App\Models;

use App\Enums\RiskImpactEnum;
use App\Enums\RiskProbabilityEnum;
use App\Enums\RiskSeverityEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Risk extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'project_id',
        'work_package_id',
        'task_id',
        'code',
        'name',
        'description',
        'probability',
        'impact',
        'severity',
        'identified_by',
        'risk_owner_id',
        'identified_date',
        'closed_date',
        'mitigation_plan',
        'metadata',
    ];

    protected $casts = [
        'probability' => RiskProbabilityEnum::class,
        'impact' => RiskImpactEnum::class,
        'severity' => RiskSeverityEnum::class,
        'identified_date' => 'date',
        'closed_date' => 'date',
        'mitigation_plan' => 'array',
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

    public function identifiedBy()
    {
        return $this->belongsTo(User::class, 'identified_by');
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'risk_owner_id');
    }
}
