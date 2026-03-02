<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PestControl extends Model
{
    protected static function boot()
    {
        parent::boot();

        static::saved(function ($control) {
            if ($control->pestAttack) {
                $totalControlled = \App\Models\PestControl::where('pest_attack_id', $control->pest_attack_id)
                    ->get()
                    ->sum('control_area');
                $control->pestAttack->update(['controlled_area' => $totalControlled]);
            }
        });

        static::deleted(function ($control) {
            if ($control->pestAttack) {
                $totalControlled = \App\Models\PestControl::where('pest_attack_id', $control->pest_attack_id)
                    ->get()
                    ->sum('control_area');
                $control->pestAttack->update(['controlled_area' => $totalControlled]);
            }
        });
    }

    const STATUS_SUBMITTED = 'submitted';
    const STATUS_APPROVED_DISTRICT = 'approved_district';
    const STATUS_APPROVED_REGENCY = 'approved_regency';
    const STATUS_APPROVED_LAB = 'approved_lab';
    const STATUS_APPROVED_PROVINCE = 'approved_province';
    const STATUS_APPROVED = 'approved';
    const STATUS_REVISION = 'revision';
    const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'status',
        'rejection_note',
        'approved_by_district',
        'approved_by_regency',
        'approved_by_lab',
        'approved_by_province',
        'approved_at',
        'pest_attack_id',
        'control_date',
        'pesticide_chemical_area',
        'pesticide_biological_area',
        'eradication_area',
        'other_method_area',
        'control_method_description',
        'eradication_method',
        'other_method',
        'effectiveness',
        'effectiveness_percentage',
        'cost',
        'notes',
        'created_by',
    ];

    protected $appends = ['status_label', 'status_badge'];

    
    protected $casts = [
        'control_date' => 'date',
        'pesticide_chemical_area' => 'decimal:2',
        'pesticide_biological_area' => 'decimal:2',
        'eradication_area' => 'decimal:2',
        'other_method_area' => 'decimal:2',
        'effectiveness_percentage' => 'decimal:2',
        'cost' => 'decimal:2',
    ];
    
    public function pestAttack(): BelongsTo
    {
        return $this->belongsTo(PestAttack::class);
    }
    
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    
    // AUTO-CALCULATED TOTALS (Accessor Methods)
    
    /**
     * Jumlah Pengendalian = sum(pesticide_* + eradication + other_method)
     */
    public function getTotalControlAreaAttribute()
    {
        return $this->pesticide_chemical_area + $this->pesticide_biological_area + 
               $this->eradication_area + $this->other_method_area;
    }
    
    /**
     * Validate that areas are not negative
     */
     public function validateAreas()
    {
        $errors = [];
        
        $fields = [
            'pesticide_chemical_area',
            'pesticide_biological_area',
            'eradication_area',
            'other_method_area',
            'cost'
        ];
        
        foreach ($fields as $field) {
            if ($this->$field < 0) {
                $errors[] = "Field {$field} tidak boleh negatif: {$this->$field}";
            }
        }
        
        // Total pengendalian tidak boleh melebihi total serangan
        
        // if ($this->pestAttack) {
        //     $total_attack = $this->pestAttack->total_remaining + $this->pestAttack->total_new;
        //     if ($this->total_control_area > $total_attack) {
        //         $errors[] = "Total luas pengendalian ({$this->total_control_area} Ha) melebihi total luas serangan ({$total_attack} Ha)";
        //     }
        // }
        
        return empty($errors) ? true : $errors;
    }
    
    public function pesticides(): BelongsToMany
    {
        return $this->belongsToMany(Pesticide::class, 'control_pesticides')
            ->withPivot('quantity', 'unit', 'dosage', 'application_method', 'application_frequency', 'cost')
            ->withTimestamps();
    }
    
    public function controlPesticides(): HasMany
    {
        return $this->hasMany(ControlPesticide::class);
    }
    
    public function documents(): HasMany
    {
        return $this->hasMany(ControlDocument::class);
    }

    public function districtApprover(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_district');
    }

    public function regencyApprover(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_regency');
    }

    public function labApprover(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_lab');
    }

    public function provinceApprover(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_province');
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            self::STATUS_SUBMITTED => 'Menunggu Verifikasi Kecamatan',
            self::STATUS_APPROVED_DISTRICT => 'Menunggu Verifikasi Kabupaten',
            self::STATUS_APPROVED_REGENCY => 'Menunggu Verifikasi LPHP',
            self::STATUS_APPROVED_LAB => 'Menunggu Verifikasi Provinsi',
            self::STATUS_APPROVED_PROVINCE => 'Disetujui Provinsi',
            self::STATUS_APPROVED => 'Disetujui',
            self::STATUS_REVISION => 'Revisi',
            self::STATUS_REJECTED => 'Ditolak',
            default => 'Unknown'
        };
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            self::STATUS_SUBMITTED => 'warning',
            self::STATUS_APPROVED_DISTRICT => 'info',
            self::STATUS_APPROVED_REGENCY => 'primary',
            self::STATUS_APPROVED_LAB => 'primary',
            self::STATUS_APPROVED_PROVINCE => 'success',
            self::STATUS_APPROVED => 'success',
            self::STATUS_REVISION => 'warning',
            self::STATUS_REJECTED => 'danger',
            default => 'secondary'
        };
    }

    public function getControlAreaAttribute(): float
    {
        return (float) ($this->pesticide_chemical_area ?? 0) +
               (float) ($this->pesticide_biological_area ?? 0) +
               (float) ($this->eradication_area ?? 0) +
               (float) ($this->other_method_area ?? 0);
    }

    public function getControlMethodAttribute(): string
    {
        $methods = [];
        if (($this->pesticide_chemical_area ?? 0) > 0) $methods[] = 'Kimiawi';
        if (($this->pesticide_biological_area ?? 0) > 0) $methods[] = 'Hayati';
        if (($this->eradication_area ?? 0) > 0) $methods[] = 'Eradikasi';
        if (($this->other_method_area ?? 0) > 0) $methods[] = 'Lainnya';
        
        return empty($methods) ? '-' : implode(', ', $methods);
    }
}