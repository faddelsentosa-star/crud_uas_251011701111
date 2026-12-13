<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'nama_klien',
        'jabatan',
        'isi_testimoni',
        'rating',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];
}
