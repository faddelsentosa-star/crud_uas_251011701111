<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    protected $fillable = [
        'nama_perusahaan',
        'tagline',
        'deskripsi_hero',
        'tentang_kami',
        'visi',
        'misi',
        'tahun_berdiri',
        'alamat',
        'telepon',
        'email',
        'jam_operasional',
        'instagram',
        'logo',
    ];

    /**
     * Ambil profil perusahaan aktif atau fallback default yang aman.
     */
    public static function current(): self
    {
        return static::query()->first() ?? new self([
            'nama_perusahaan' => 'Crème & Co. Patisserie',
            'tagline' => 'Seni Patisserie Prancis dalam Hangatnya Hospitality Modern',
            'deskripsi_hero' => 'Menghadirkan kreasi dessert artisan berbahan mentega Prancis dan cokelat Belgia pilihan untuk setiap momen istimewa maupun jamuan korporat.',
            'tentang_kami' => 'Didirikan pada tahun 2019, Crème & Co. Patisserie berkomitmen menyatukan teknik pastry klasik Prancis dengan selera hospitality modern Indonesia.',
            'visi' => 'Menjadi rumah patisserie artisan terdepan di Indonesia yang dikenal akan presisi rasa, estetika editorial, dan layanan hospitality berkelas.',
            'misi' => "Menggunakan 100% bahan autentik tanpa pengawet.\nMenjaga kesegaran setiap sajian yang dipanggang harian.\nMenghadirkan layanan katering dessert korporat dan privat yang elegan.",
            'tahun_berdiri' => '2019',
            'alamat' => 'Jl. Senopati Raya No. 48, Kebayoran Baru, Jakarta Selatan 12190',
            'telepon' => '(021) 5790-4821',
            'email' => 'hello@cremeandco.id',
            'jam_operasional' => 'Senin – Minggu, 08.00 – 21.00 WIB',
            'instagram' => '@cremeandco.patisserie',
            'logo' => null,
        ]);
    }
}
