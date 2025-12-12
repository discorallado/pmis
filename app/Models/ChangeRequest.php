<?php

namespace App\Models;

use App\Enums\ChangeRequestTypeEnum;
use App\Enums\PriorityEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChangeRequest extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'project_id',
        'work_package_id',
        'task_id',
        'cr_number',
        'title',
        'description',
        'type',
        'priority',
        'justification',
        'impact_analysis',
        'alternatives_considered',
        'cost_impact',
        'schedule_impact_days',
        'requested_by',
        'request_date',
        'reviewed_by',
        'review_date',
        'approved_by',
        'approval_date',
        'implemented_by',
        'implementation_date',
        'status',
        'metadata',
    ];

    protected $casts = [
        'type' => ChangeRequestTypeEnum::class,
        'priority' => PriorityEnum::class,
        'request_date' => 'date',
        'review_date' => 'date',
        'approval_date' => 'date',
        'implementation_date' => 'date',
        'cost_impact' => 'integer',
        'schedule_impact_days' => 'integer',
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

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function implementer()
    {
        return $this->belongsTo(User::class, 'implemented_by');
    }
}
