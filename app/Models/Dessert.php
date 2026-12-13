<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dessert extends Model
{
    /**
     * Nama tabel di database.
     */
    protected $table = 'desserts';

    /**
     * Primary key kustom sesuai spesifikasi UAS.
     */
    protected $primaryKey = 'id_dessert';

    /**
     * Kolom yang dapat diisi secara massal.
     */
    protected $fillable = [
        'gambar',
        'nama_dessert',
        'komposisi',
        'harga',
        'kategori',
        'deskripsi_singkat',
        'status',
    ];

    /**
     * Konversi tipe atribut.
     */
    protected $casts = [
        'harga' => 'integer',
    ];

    /**
     * Daftar kategori dessert resmi Crème & Co. Patisserie.
     */
    public const CATEGORIES = [
        'Cheesecake',
        'Cake & Crepe',
        'Tart & Pastry',
        'Choux & Eclair',
        'Gelato & Panna Cotta',
    ];

    /**
     * Format harga dalam mata uang Rupiah.
     */
    public function getFormattedHargaAttribute(): string
    {
        return 'Rp ' . number_format((int) $this->harga, 0, ',', '.');
    }

    /**
     * URL publik gambar dessert di public/uploads/desserts/.
     */
    public function getImageUrlAttribute(): string
    {
        return asset('uploads/desserts/' . $this->gambar);
    }
}
