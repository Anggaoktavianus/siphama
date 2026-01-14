<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ControlPesticide extends Pivot
{
    protected $table = 'control_pesticides';
    
    public $incrementing = true;
    
    protected $fillable = [
        'pest_control_id',
        'pesticide_id',
        'pesticide_type',
        'quantity',
        'unit',
        'dosage',
        'application_method',
        'application_frequency',
        'cost',
    ];
    
    protected $casts = [
        'quantity' => 'decimal:2',
        'application_frequency' => 'integer',
        'cost' => 'decimal:2',
    ];
    
    public function pestControl(): BelongsTo
    {
        return $this->belongsTo(PestControl::class);
    }
    
    public function pesticide(): BelongsTo
    {
        return $this->belongsTo(Pesticide::class);
    }
}
