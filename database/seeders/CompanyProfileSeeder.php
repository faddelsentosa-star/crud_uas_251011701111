<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    /**
     * Seed profil perusahaan lengkap untuk Crème & Co. Patisserie.
     */
    public function run(): void
    {
        CompanyProfile::updateOrCreate(
            ['email' => 'hello@cremeandco.id'],
            [
                'nama_perusahaan' => 'Crème & Co. Patisserie',
                'tagline' => 'Seni Patisserie Prancis dalam Hangatnya Hospitality Modern',
                'deskripsi_hero' => 'Setiap kreasi Crème & Co. Patisserie diracik dari mentega Prancis pilihan, cokelat couverture Belgia, serta bahan alami berkualitas tinggi yang dipanggang hangat setiap pagi untuk pengalaman kuliner kelas atas.',
                'tentang_kami' => "Berdiri sejak tahun 2019 di jantung kawasan Senopati, Jakarta Selatan, Crème & Co. Patisserie lahir dari kecintaan mendalam terhadap seni pastri klasik Eropa dan standar hospitality modern. Di dapur atelier kami, setiap lapis mille crepe, adonan sablé, hingga krim mascarpone diolah secara presisi dengan kontrol suhu ketat dan tanpa bahan pengawet.\n\nSelain melayani tamu butik harian, Crème & Co. dipercaya oleh berbagai perusahaan multinasional, hotel bintang lima, dan perayaan privat sebagai mitra kurasi dessert table dan corporate hampers eksklusif.",
                'visi' => 'Menjadi rumah patisserie dan mitra hospitality artisan terkemuka di Indonesia yang diakui melalui keaslian rasa, estetika editorial, dan pelayanan yang hangat serta personal.',
                'misi' => "Menggunakan 100% bahan autentik pilihan seperti mentega Prancis, cokelat Belgia 70%, dan vanilla Madagascar.\nMenjaga kesegaran setiap produk melalui produksi harian dalam batch terbatas.\nMenghadirkan layanan katering korporat, private event, dan custom dessert dengan standar penyajian bintang lima.\nTerus berinovasi memadukan teknik patisserie klasik dengan preferensi rasa kontemporer.",
                'tahun_berdiri' => '2019',
                'alamat' => 'Jl. Senopati Raya No. 48, Kebayoran Baru, Jakarta Selatan 12190',
                'telepon' => '(021) 5790-4821',
                'email' => 'hello@cremeandco.id',
                'jam_operasional' => 'Senin – Minggu, 08.00 – 21.00 WIB',
                'instagram' => '@cremeandco.patisserie',
                'logo' => null,
            ]
        );
    }
}
