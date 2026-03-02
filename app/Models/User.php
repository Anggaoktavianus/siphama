<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'province_id',
        'regency_id',
        'district_id',
        'karisidenan',
        'village_id',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }
    
    /**
     * Get the role that owns the user.
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }
    
    /**
     * Get the province that owns the user.
     */
    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class);
    }
    
    /**
     * Get the regency that owns the user.
     */
    public function regency(): BelongsTo
    {
        return $this->belongsTo(Regency::class);
    }
    
    /**
     * Get the district that owns the user.
     */
    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }
    
    /**
     * Get the village that owns the user.
     */
    public function village(): BelongsTo
    {
        return $this->belongsTo(Village::class);
    }
    
    /**
     * Get the pest attacks created by the user.
     */
    public function pestAttacks(): HasMany
    {
        return $this->hasMany(PestAttack::class, 'created_by');
    }
    
    /**
     * Get the pest controls created by the user.
     */
    public function pestControls(): HasMany
    {
        return $this->hasMany(PestControl::class, 'created_by');
    }
    
    /**
     * Check if user has specific permission.
     */
    public function hasPermission(string $resource, string $action): bool
    {
        return $this->role && $this->role->hasPermission($resource, $action);
    }
    
    /**
     * Check if user is superadmin.
     */
    public function isSuperadmin(): bool
    {
        return $this->role && $this->role->name === 'superadmin';
    }
    
    /**
     * Get user's scope level.
     */
    public function getScope(): string
    {
        return $this->role ? $this->role->getScope() : 'village';
    }
}
