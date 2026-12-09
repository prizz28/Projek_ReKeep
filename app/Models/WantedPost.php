<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WantedPost extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'material_name',
        'description',
        'quantity',
        'unit',
        'location',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
        ];
    }

    // Relasi dengan pengguna
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi dengan kategori
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
