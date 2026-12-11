<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaterialRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'material_id',
        'quantity',
        'message',
        'status',
        'handed_over_at',
        'received_at',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'handed_over_at' => 'datetime',
        'received_at' => 'datetime',
    ];

    // Relasi dengan pengguna yang meminta
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi dengan material yang diminta
    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }
}
