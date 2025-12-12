<?php

namespace App\Models;

use App\Enums\CommunicationMediumEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Communication extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'project_id',
        'sender_id',
        'recipient_id',
        'subject',
        'message',
        'medium',
        'sent_at',
        'attachments',
        'metadata',
    ];

    protected $casts = [
        'medium' => CommunicationMediumEnum::class,
        'sent_at' => 'datetime',
        'attachments' => 'array',
        'metadata' => 'array',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function recipient()
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }
}
