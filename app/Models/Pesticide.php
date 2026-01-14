<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Pesticide extends Model
{
    protected $fillable = [
        'code',
        'name',
        'type',
        'active_ingredient',
        'target_pest',
        'dosage',
        'application_method',
        'safety_period',
        'is_registered',
        'registration_number',
        'is_active',
    ];
    
    protected $casts = [
        'safety_period' => 'integer',
        'is_registered' => 'boolean',
        'is_active' => 'boolean',
    ];
    
    /**
     * Get the pest controls that use this pesticide.
     */
    public function pestControls(): BelongsToMany
    {
        return $this->belongsToMany(PestControl::class, 'control_pesticides')
            ->withPivot('quantity', 'unit', 'dosage', 'application_method', 'application_frequency', 'cost')
            ->withTimestamps();
    }
}
