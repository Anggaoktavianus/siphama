<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ControlDocument extends Model
{
    protected $fillable = [
        'pest_control_id',
        'document_type', 
        'file_name',
        'file_path',
        'file_size',
        'mime_type',
        'title',
        'description',
        'taken_at',
        'latitude',
        'longitude',
        'uploaded_by',
    ];
    
    protected $casts = [
        'file_size' => 'integer',
        'taken_at' => 'datetime',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];
    
    public function pestControl(): BelongsTo
    {
        return $this->belongsTo(PestControl::class);
    }
    
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
