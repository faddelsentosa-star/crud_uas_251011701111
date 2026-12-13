<?php

namespace Database\Seeders;

use App\Models\Dessert;
use Illuminate\Database\Seeder;

class DessertSeeder extends Seeder
{
    /**
     * Seed minimal 8 menu dessert realistis Crème & Co. Patisserie.
     */
    public function run(): void
    {
        $desserts = [
            [
                'gambar' => 'burnt-basque-cheesecake.jpg',
                'nama_dessert' => 'Burnt Basque Cheesecake',
                'kategori' => 'Cheesecake',
                'harga' => 58000,
                'status' => 'Tersedia',
                'deskripsi_singkat' => 'Cheesecake panggang suhu tinggi ala San Sebastián dengan karamelisasi lembut dan bagian tengah creamy.',
                'komposisi' => 'Cream cheese Prancis, heavy whipping cream, telur ayam kampung, gula kastor, ekstrak vanilla Madagascar, sedikit tepung terigu protein rendah.',
            ],
            [
                'gambar' => 'classic-tiramisu.jpg',
                'nama_dessert' => 'Classic Tiramisu',
                'kategori' => 'Cake & Crepe',
                'harga' => 52000,
                'status' => 'Tersedia',
                'deskripsi_singkat' => 'Dessert berlapis mascarpone Italia yang ringan dengan biskuit ladyfinger seduhan espresso Arabica.',
                'komposisi' => 'Keju mascarpone Italia, ladyfinger panggang, double shot espresso Arabica, kuning telur pasteurisasi, gula halus, bubuk dark cocoa Belanda.',
            ],
            [
                'gambar' => 'matcha-mille-crepe.jpg',
                'nama_dessert' => 'Matcha Mille Crepe',
                'kategori' => 'Cake & Crepe',
                'harga' => 56000,
                'status' => 'Tersedia',
                'deskripsi_singkat' => 'Dua puluh lapis crepe tipis lembut berpadu krim Uji matcha autentik dengan aroma teh hijau yang seimbang.',
                'komposisi' => '20 lapis crepe mentega, bubuk ceremonial Uji matcha Jepang, diplomat pastry cream, susu segar UHT, gula kastor, taburan matcha murni.',
            ],
            [
                'gambar' => 'raspberry-tartlet.jpg',
                'nama_dessert' => 'Raspberry Tartlet',
                'kategori' => 'Tart & Pastry',
                'harga' => 48000,
                'status' => 'Tersedia',
                'deskripsi_singkat' => 'Kulit sablé mentega renyah berisikan vanilla pastry cream lembut dan raspberry segar berkilau.',
                'komposisi' => 'Adonan pâte sucrée mentega Prancis, tepung almond, vanilla bean pastry cream, buah raspberry segar, glaze aprikot, daun mint.',
            ],
            [
                'gambar' => 'belgian-chocolate-eclair.jpg',
                'nama_dessert' => 'Belgian Chocolate Éclair',
                'kategori' => 'Choux & Eclair',
                'harga' => 42000,
                'status' => 'Tersedia',
                'deskripsi_singkat' => 'Choux pastry renyah di luar, penuh isi dark chocolate custard 70% dengan kilau cokelat Belgia.',
                'komposisi' => 'Choux pastry panggang, dark chocolate couverture Belgia 70%, krim cokelat pastry, hazelnut panggang cincang, gold leaf edible.',
            ],
            [
                'gambar' => 'pistachio-gelato.jpg',
                'nama_dessert' => 'Pistachio Gelato',
                'kategori' => 'Gelato & Panna Cotta',
                'harga' => 45000,
                'status' => 'Tersedia',
                'deskripsi_singkat' => 'Gelato artisan khas Sisilia dengan cita rasa kacang pistachio panggang yang gurih dan tekstur padat lembut.',
                'komposisi' => 'Pasta kacang pistachio panggang Bronte, susu segar organik, krim murni, gula tebu halus, remahan pistachio sangrai, sejumput sea salt.',
            ],
            [
                'gambar' => 'vanilla-bean-panna-cotta.jpg',
                'nama_dessert' => 'Vanilla Bean Panna Cotta',
                'kategori' => 'Gelato & Panna Cotta',
                'harga' => 44000,
                'status' => 'Tersedia',
                'deskripsi_singkat' => 'Puding krim dingin bertabur biji vanilla asli yang berpadu manis-asam dengan saus beri segar.',
                'komposisi' => 'Heavy cream, susu murni, polong vanilla Madagascar asli, gelatin halal, gula kastor, saus berry coulis (stroberi, raspberry, blackberry).',
            ],
            [
                'gambar' => 'almond-croissant.jpg',
                'nama_dessert' => 'Almond Croissant',
                'kategori' => 'Tart & Pastry',
                'harga' => 38000,
                'status' => 'Tersedia',
                'deskripsi_singkat' => 'Viennoiserie berlapis mentega Prancis isi krim frangipane almond dengan taburan irisan almond panggang.',
                'komposisi' => 'Adonan croissant laminasi Elle & Vire butter, krim frangipane almond, sirup vanilla ringan, irisan almond panggang, gula halus.',
            ],
        ];

        foreach ($desserts as $item) {
            Dessert::updateOrCreate(
                ['nama_dessert' => $item['nama_dessert']],
                $item
            );
        }
    }
}
