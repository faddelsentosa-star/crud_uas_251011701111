<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Seed testimoni klien individu dan korporat.
     */
    public function run(): void
    {
        $testimonials = [
            [
                'nama_klien' => 'Amanda Hartono',
                'jabatan' => 'Corporate Event Director, Bank Nusantara',
                'isi_testimoni' => 'Kualitas Burnt Basque Cheesecake dan Matcha Mille Crepe dari Crème & Co. selalu menjadi pusat perhatian di setiap jamuan direksi kami. Penyajiannya elegan dan konsisten.',
                'rating' => 5,
            ],
            [
                'nama_klien' => 'Dr. Hendra Gunawan',
                'jabatan' => 'Managing Partner, Gunawan & Associates',
                'isi_testimoni' => 'Setiap bingkisan klien tahunan kami percayakan pada Crème & Co. Patisserie. Tekstur Almond Croissant dan rasa dark chocolate éclair-nya benar-benar berkelas internasional.',
                'rating' => 5,
            ],
            [
                'nama_klien' => 'Salsabila Putri',
                'jabatan' => 'Culinary Editor, Majalah Gastronomi',
                'isi_testimoni' => 'Keseimbangan rasa manis yang halus dan penggunaan bahan autentik membuat Classic Tiramisu mereka terasa seperti menikmati patisserie langsung di Milan maupun Paris.',
                'rating' => 5,
            ],
            [
                'nama_klien' => 'Kevin Santoso',
                'jabatan' => 'F&B Hospitality Consultant',
                'isi_testimoni' => 'Tim dapur dan hospitality Crème & Co. sangat responsif untuk kebutuhan catering berskala besar. Packaging aman, higienis, dan selalu tiba dalam kondisi prima.',
                'rating' => 5,
            ],
        ];

        foreach ($testimonials as $item) {
            Testimonial::updateOrCreate(
                ['nama_klien' => $item['nama_klien']],
                $item
            );
        }
    }
}
