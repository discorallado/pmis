<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class QualityControlRecord extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'quality_metric_id',
        'measured_by',
        'corrected_by',
        'measured_at',
        'measured_value',
        'observations',
        'corrective_action_by',
        'corrective_action_date',
        'metadata',
    ];

    protected $casts = [
        'measured_at' => 'date',
        'measured_value' => 'decimal:2',
        'corrective_action_date' => 'date',
        'metadata' => 'array',
    ];

    public function metric()
    {
        return $this->belongsTo(QualityMetric::class, 'quality_metric_id');
    }

    public function measuredBy()
    {
        return $this->belongsTo(User::class, 'measured_by');
    }

    public function correctedBy()
    {
        return $this->belongsTo(User::class, 'corrected_by');
    }

    public function correctiveActionBy()
    {
        return $this->belongsTo(User::class, 'corrective_action_by');
    }
}
