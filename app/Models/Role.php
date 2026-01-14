<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $fillable = [
        'name',
        'display_name',
        'description',
        'permissions',
        'is_active',
    ];
    
    protected $casts = [
        'permissions' => 'array',
        'is_active' => 'boolean',
    ];
    
    /**
     * Get the users for the role.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
    
    /**
     * Check if role has specific permission.
     */
    public function hasPermission(string $resource, string $action): bool
    {
        if (!$this->permissions) {
            return false;
        }
        
        return isset($this->permissions[$resource]) && 
               in_array($action, $this->permissions[$resource]);
    }
    
    /**
     * Get scope level for the role.
     */
    public function getScope(): string
    {
        return $this->permissions['scope'] ?? 'village';
    }
}
