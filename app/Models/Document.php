<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    protected $fillable = [
        'title',
        'category',
        'type',
        'drive_url',
        'description',
        'access_note',
        'user_id',
    ];

    public const CATEGORIES = [
        'Workshop Sekolah',
        'Workshop Forum/Komunitas Remaja',
        'Kolaborasi Mitra/Brand/Institusi',
        'Event Department',
        'Facilities Department',
        'Communication Department',
        'Social Media Specialist',
        'Creative & Documentation Department',
        'Dokumen Umum & Core Team',
    ];

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}