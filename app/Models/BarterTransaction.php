<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BarterTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'sender_id',
        'receiver_id',
        'requested_material_id',
        'offered_material_id',
        'status',
        'message',
    ];

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function requestedMaterial(): BelongsTo
    {
        return $this->belongsTo(
            Material::class,
            'requested_material_id'
        );
    }

    public function offeredMaterial(): BelongsTo
    {
        return $this->belongsTo(
            Material::class,
            'offered_material_id'
        );
    }
}