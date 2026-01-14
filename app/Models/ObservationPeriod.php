<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ObservationPeriod extends Model
{
    protected $fillable = [
        'code',
        'name',
        'season',
        'start_date',
        'end_date',
        'year',
        'period_number',
        'description',
        'is_active',
    ];
    
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'year' => 'integer',
        'period_number' => 'integer',
        'is_active' => 'boolean',
    ];
    
    public function plantingAreas(): HasMany
    {
        return $this->hasMany(PlantingArea::class);
    }
    
    public function pestAttacks(): HasMany
    {
        return $this->hasMany(PestAttack::class);
    }
    
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }
    
    public function dataImports(): HasMany
    {
        return $this->hasMany(DataImport::class);
    }
}
