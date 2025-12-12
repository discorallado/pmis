<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'first_name',
        'last_name',
        'email',
        'password',
        'phone',
        'department',
        'position',
        'employee_id',
        'avatar',
        'is_active',
        'last_login_at',
        'last_login_ip',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_login_at' => 'datetime',
        'email_verified_at' => 'datetime',
    ];

    // ================= RELATIONS =================

    public function managedProjects()
    {
        return $this->hasMany(Project::class, 'project_manager_id');
    }

    public function sponsoredProjects()
    {
        return $this->hasMany(Project::class, 'sponsor_id');
    }

    public function assignedTasks()
    {
        return $this->hasMany(Task::class, 'assigned_to');
    }

    public function reviewedTasks()
    {
        return $this->hasMany(Task::class, 'reviewer_id');
    }

    public function projectsAsManager()
    {
        return $this->hasMany(Project::class, 'project_manager_id');
    }

    public function projectsAsSponsor()
    {
        return $this->hasMany(Project::class, 'sponsor_id');
    }

    public function teams()
    {
        return $this->hasMany(Team::class);
    }

    public function contractsSigned()
    {
        return $this->hasMany(Contract::class, 'signatory_id');
    }

    public function contractsCreated()
    {
        return $this->hasMany(Contract::class, 'created_by');
    }

    public function communicationsSent()
    {
        return $this->hasMany(Communication::class, 'sender_id');
    }

    public function communicationsReceived()
    {
        return $this->hasMany(Communication::class, 'recipient_id');
    }

    public function risksIdentified()
    {
        return $this->hasMany(Risk::class, 'identified_by');
    }

    public function risksOwned()
    {
        return $this->hasMany(Risk::class, 'risk_owner_id');
    }

    public function qualityRecordsMeasured()
    {
        return $this->hasMany(QualityControlRecord::class, 'measured_by');
    }

    public function qualityRecordsCorrected()
    {
        return $this->hasMany(QualityControlRecord::class, 'corrected_by');
    }

    public function changeRequestsRequested()
    {
        return $this->hasMany(ChangeRequest::class, 'requested_by');
    }

    public function changeRequestsReviewed()
    {
        return $this->hasMany(ChangeRequest::class, 'reviewed_by');
    }

    public function changeRequestsApproved()
    {
        return $this->hasMany(ChangeRequest::class, 'approved_by');
    }

    public function changeRequestsImplemented()
    {
        return $this->hasMany(ChangeRequest::class, 'implemented_by');
    }
}
