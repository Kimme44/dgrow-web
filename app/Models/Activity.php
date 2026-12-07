<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Activity extends Model
{
    protected $fillable = [
        'title',
        'category',
        'location',
        'event_date',
        'description',
        'photo',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
        ];
    }

    public const CATEGORIES = [
        'Workshop Sekolah',
        'Workshop Forum / Komunitas Remaja',
        'Kolaborasi Mitra / Brand / Institusi',
        'Knowledge Sharing',
    ];

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}