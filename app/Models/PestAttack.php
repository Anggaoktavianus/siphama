<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PestAttack extends Model
{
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
        'planting_area_id',
        'regency_id',
        'district_id',
        'village_id',
        'commodity_id',
        'variety_text',
        'total_area',
        'pest_type_id',
        'observation_period_id',
        'observation_date',
        'observation_month',
        'remaining_light',
        'remaining_moderate',
        'remaining_severe',
        'remaining_puso',
        'new_light',
        'new_moderate',
        'new_severe',
        'new_puso',
        'controlled_area',
        'harvested_area',
        'alert_area',
        'final_light',
        'final_moderate',
        'final_severe',
        'final_puso',
        'total_attack_area',
        'severity_level',
        'is_controlled',
        'data_source',
        'source_sheet',
        'source_row_number',
        'notes',
        'created_by',
    ];

    protected $appends = ['status_label', 'status_badge'];

    
    protected $casts = [
        'observation_date' => 'date',
        'observation_month' => 'integer',
        'total_area' => 'decimal:2',
        'remaining_light' => 'decimal:2',
        'remaining_moderate' => 'decimal:2',
        'remaining_severe' => 'decimal:2',
        'remaining_puso' => 'decimal:2',
        'new_light' => 'decimal:2',
        'new_moderate' => 'decimal:2',
        'new_severe' => 'decimal:2',
        'new_puso' => 'decimal:2',
        'controlled_area' => 'decimal:2',
        'harvested_area' => 'decimal:2',
        'alert_area' => 'decimal:2',
        'final_light' => 'decimal:2',
        'final_moderate' => 'decimal:2',
        'final_severe' => 'decimal:2',
        'final_puso' => 'decimal:2',
        'total_attack_area' => 'decimal:2',
        'is_controlled' => 'boolean',
        'source_row_number' => 'integer',
    ];
    
    public function plantingArea(): BelongsTo
    {
        return $this->belongsTo(PlantingArea::class);
    }

    public function commodity(): BelongsTo
    {
        return $this->belongsTo(Commodity::class);
    }
    
    /**
     * Get the varieties associated with the pest attack.
     */
    public function varieties(): BelongsToMany
    {
        return $this->belongsToMany(Variety::class, 'pest_attack_variety');
    }

    /**
     * Get the pest type for the attack.
     */
    public function pestType(): BelongsTo
    {
        return $this->belongsTo(PestType::class);
    }
    
    public function observationPeriod(): BelongsTo
    {
        return $this->belongsTo(ObservationPeriod::class);
    }
    
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    
    public function pestControls(): HasMany
    {
        return $this->hasMany(PestControl::class);
    }
    
    public function attackHistory(): HasOne
    {
        return $this->hasOne(AttackHistory::class);
    }
    
    public function documents(): HasMany
    {
        return $this->hasMany(AttackDocument::class);
    }

    public function regency(): BelongsTo
    {
        return $this->belongsTo(Regency::class);
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function village(): BelongsTo
    {
        return $this->belongsTo(Village::class);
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

    public function getTotalDamageAreaAttribute()
    {
        return $this->new_light + $this->new_moderate + $this->new_severe + $this->new_puso +
               $this->remaining_light + $this->remaining_moderate + $this->remaining_severe + $this->remaining_puso;
    }
    
    // AUTO-CALCULATED TOTALS (Accessor Methods)
    
    /**
     * Jumlah Sisa Serangan = sum(remaining_*)
     */
    public function getTotalRemainingAttribute()
    {
        return $this->remaining_light + $this->remaining_moderate + 
               $this->remaining_severe + $this->remaining_puso;
    }
    
    /**
     * Jumlah Tambah Serangan = sum(new_*)
     */
    public function getTotalNewAttribute()
    {
        return $this->new_light + $this->new_moderate + 
               $this->new_severe + $this->new_puso;
    }
    
    /**
     * Jumlah Keadaan Akhir = sum(final_*)
     */
    public function getTotalFinalAttribute()
    {
        return $this->final_light + $this->final_moderate + 
               $this->final_severe + $this->final_puso;
    }
    
    /**
     * Nama bulan pengamatan untuk display
     */
    public function getObservationMonthNameAttribute()
    {
        if (!$this->observation_month) {
            return '-';
        }
        
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        
        return $months[$this->observation_month] ?? '-';
    }
    
    /**
     * Calculate final status automatically
     * Keadaan Akhir = (Sisa + Tambah) - Terkendali - Panen
     */
    // public function calculateFinalStatus()
    // {
    //     $total = $this->total_remaining + $this->total_new;
    //     $reduced = $this->controlled_area + $this->harvested_area;
        
    //     return max(0, $total - $reduced);
    // }

    public function calculateFinalStatus()
    {
        $total = $this->total_remaining + $this->total_new;        
        return max(0, $total);
    }
    
    /**
     * Validate that totals match expected calculations
     */
    // public function validateTotals()
    // {
    //     $errors = [];
        
    //     // Total KEADAAN SERANGAN harus = (SISA + TAMBAH) - (TERKENDALI + PANEN)
    //     $expected_final = $this->calculateFinalStatus();
    //     $actual_final = $this->total_final;
        
    //     if (abs($expected_final - $actual_final) > 0.01) {
    //         $errors[] = "Total keadaan akhir tidak sesuai. Expected: {$expected_final}, Actual: {$actual_final}";
    //     }
        
    //     // Luas tidak boleh negatif
    //     $fields = [
    //         'remaining_light', 'remaining_moderate', 'remaining_severe', 'remaining_puso',
    //         'new_light', 'new_moderate', 'new_severe', 'new_puso',
    //         'final_light', 'final_moderate', 'final_severe', 'final_puso',
    //         'controlled_area', 'harvested_area', 'alert_area', 'total_attack_area'
    //     ];
        
    //     foreach ($fields as $field) {
    //         if ($this->$field < 0) {
    //             $errors[] = "Field {$field} tidak boleh negatif: {$this->$field}";
    //         }
    //     }
        
    //     // Total tidak boleh melebihi luas tanam
    //     if ($this->plantingArea && $this->total_attack_area > $this->plantingArea->area) {
    //         $errors[] = "Total luas serangan ({$this->total_attack_area} Ha) melebihi luas tanam ({$this->plantingArea->area} Ha)";
    //     }
        
    //     return empty($errors) ? true : $errors;
    // }

    public function validateTotals()
    {
        $errors = [];

        // 1. Hitung keadaan akhir
        $expected_final = (float) $this->calculateFinalStatus();

        // if (abs($expected_final) > 0.01) {
        //     $errors[] = "Total keadaan akhir tidak sesuai. Expected: {$expected_final}";
        // }
        // $actual_final   = (float) ($this->total_final ?? 0);

        // if (abs($expected_final - $actual_final) > 0.01) {
        //     $errors[] = "Total keadaan akhir tidak sesuai. Expected: {$expected_final}, Actual: {$actual_final}";
        // }


        // 2. Validasi field tidak negatif
        $fields = [
            'remaining_light', 'remaining_moderate', 'remaining_severe', 'remaining_puso',
            'new_light', 'new_moderate', 'new_severe', 'new_puso',
            'final_light', 'final_moderate', 'final_severe', 'final_puso',
            'controlled_area', 'harvested_area', 'alert_area', 'total_attack_area'
        ];

        foreach ($fields as $field) {
            $value = (float) ($this->$field ?? 0);
            if ($value < 0) {
                $errors[] = "Field {$field} tidak boleh negatif: {$value}";
            }
        }

        // 3. Validasi luas tanam 
        $totalAttack = (float) ($this->total_attack_area ?? 0);

        if ($this->plantingArea) {
            $plantingArea = (float) ($this->plantingArea->area ?? 0);

            // HANYA dibandingkan kalau luas tanam > 0
            if ($plantingArea > 0 && $totalAttack > $plantingArea) {
                $errors[] = "Total luas serangan ({$totalAttack} Ha) melebihi luas tanam ({$plantingArea} Ha)";
            }
        }

        return empty($errors) ? true : $errors;
    }

}