<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DataImport extends Model
{
    protected $fillable = [
        'observation_period_id',
        'import_type',
        'source_file',
        'source_sheet',
        'file_path',
        'total_rows',
        'success_rows',
        'failed_rows',
        'error_log',
        'status',
        'started_at',
        'completed_at',
        'imported_by',
    ];
    
    protected $casts = [
        'total_rows' => 'integer',
        'success_rows' => 'integer',
        'failed_rows' => 'integer',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];
    
    public function observationPeriod(): BelongsTo
    {
        return $this->belongsTo(ObservationPeriod::class);
    }
    
    public function importer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'imported_by');
    }
}
