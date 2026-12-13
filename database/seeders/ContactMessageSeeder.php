<?php

namespace Database\Seeders;

use App\Models\ContactMessage;
use Illuminate\Database\Seeder;

class ContactMessageSeeder extends Seeder
{
    /**
     * Seed pesan kontak awal agar dashboard admin langsung informatif.
     */
    public function run(): void
    {
        $messages = [
            [
                'nama_pengirim' => 'Nadia Kusuma',
                'email' => 'nadia.kusuma@auroraholdings.co.id',
                'subjek' => 'Penawaran Corporate Dessert Box (120 Pax)',
                'pesan' => 'Halo tim Crème & Co., perusahaan kami berencana mengadakan Executive Townhall bulan depan dan membutuhkan 120 box pilihan Burnt Basque Cheesecake dan Belgian Chocolate Éclair. Mohon informasi paket korporat dan jadwal tasting.',
                'is_read' => false,
            ],
            [
                'nama_pengirim' => 'Dimas Pradipta',
                'email' => 'dimas.pradipta@gmail.com',
                'subjek' => 'Reservasi Private Tasting & Wedding Dessert Table',
                'pesan' => 'Selamat siang, kami tertarik memesan kurasi dessert table untuk acara resepsi intim untuk 80 tamu di kawasan Dharmawangsa. Apakah memungkinkan menjadwalkan sesi tasting di atelier Senopati akhir pekan ini?',
                'is_read' => false,
            ],
            [
                'nama_pengirim' => 'Clarissa Tanuwijaya',
                'email' => 'clarissa@hotelveranda.id',
                'subjek' => 'Kolaborasi Afternoon Tea Lounge',
                'pesan' => 'Kami dari tim Food & Beverage Hotel Veranda ingin menjajaki kerja sama penyediaan Matcha Mille Crepe dan Raspberry Tartlet untuk menu Afternoon Tea musiman.',
                'is_read' => true,
            ],
            [
                'nama_pengirim' => 'Raka Wijaya',
                'email' => 'raka.wijaya@kreatifstudio.id',
                'subjek' => 'Apresiasi Layanan Hampers Klien',
                'pesan' => 'Terima kasih atas pengiriman 40 hampers Almond Croissant dan Classic Tiramisu yang tiba tepat waktu dengan kemasan sangat rapi. Klien kami sangat terkesan dengan kualitas rasanya.',
                'is_read' => true,
            ],
        ];

        foreach ($messages as $item) {
            ContactMessage::updateOrCreate(
                ['email' => $item['email'], 'subjek' => $item['subjek']],
                $item
            );
        }
    }
}
