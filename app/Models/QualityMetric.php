<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class QualityMetric extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'project_id',
        'name',
        'description',
        'unit',
        'target_value',
        'metadata',
    ];

    protected $casts = [
        'target_value' => 'integer',
        'metadata' => 'array',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function records()
    {
        return $this->hasMany(QualityControlRecord::class, 'quality_metric_id');
    }
}
