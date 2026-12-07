<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recruitment extends Model
{
    protected $fillable = [
        'batch_title',
        'description',
        'divisions',
        'requirements',
        'deadline',
        'gform_url',
        'is_open',
    ];

    protected function casts(): array
    {
        return [
            'divisions' => 'array',
            'deadline' => 'date',
            'is_open' => 'boolean',
        ];
    }

    public const DIVISIONS = [
        'Event Department' => 'Merancang konsep acara, menyusun rundown, dan mengeksekusi workshop maupun seminar.',
        'Facilities Department' => 'Mengelola kebutuhan perlengkapan, teknis tempat, dan logistik operasional kegiatan.',
        'Communication Department' => 'Menjalin komunikasi dan kemitraan dengan pihak sekolah, forum remaja, serta narasumber.',
        'Social Media Specialist' => 'Mengelola strategi konten, publikasi digital, dan interaksi komunitas di Instagram @dgrow.in.',
        'Creative & Documentation Department' => 'Membuat desain visual publikasi serta mendokumentasikan seluruh rangkaian acara.',
    ];
}