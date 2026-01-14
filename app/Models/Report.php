<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    protected $fillable = [
        'observation_period_id',
        'regency_id',
        'report_type',
        'report_code',
        'report_date',
        'title',
        'file_path',
        'file_type',
        'file_size',
        'summary',
        'total_attack_area',
        'total_control_area',
        'status',
        'submitted_at',
        'approved_at',
        'approved_by',
        'rejection_reason',
        'notes',
        'created_by',
    ];
    
    protected $casts = [
        'report_date' => 'date',
        'file_size' => 'integer',
        'total_attack_area' => 'decimal:2',
        'total_control_area' => 'decimal:2',
        'submitted_at' => 'datetime',
        'approved_at' => 'datetime',
    ];
    
    public function observationPeriod(): BelongsTo
    {
        return $this->belongsTo(ObservationPeriod::class);
    }
    
    public function regency(): BelongsTo
    {
        return $this->belongsTo(Regency::class);
    }
    
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
    
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
