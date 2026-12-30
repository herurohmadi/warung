<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // [nama, kategori, jenis harga, harga / minimal beli, satuan, deskripsi, favorit, urutan]
        $data = [
            // Bubur
            ['Bubur Ayam Komplit', 'bubur', 'fixed', 10000, 'porsi', 'Suwiran ayam, cakwe, kerupuk, bawang goreng', true, 1],
            ['Bubur Polos', 'bubur', 'fixed', 6000, 'porsi', 'Bubur hangat, cocok dipadu lauk', false, 2],
            ['Bubur Ayam Spesial', 'bubur', 'fixed', 13000, 'porsi', 'Plus telur dan ati ampela', false, 3],

            // Sayur matang (beli berapa pun)
            ['Sayur Lodeh', 'sayur', 'flexible', 3000, 'porsi', 'Santan gurih, sayuran segar', true, 1],
            ['Oseng Kacang Panjang', 'sayur', 'flexible', 3000, 'porsi', 'Dioseng pedas manis', false, 2],
            ['Sayur Asem', 'sayur', 'flexible', 3000, 'porsi', 'Segar dan asam manis', false, 3],

            // Gorengan
            ['Tempe Goreng', 'gorengan', 'fixed', 1000, 'biji', 'Renyah, baru diangkat', false, 1],
            ['Tahu Isi', 'gorengan', 'fixed', 1500, 'biji', 'Isi sayur, pedas gurih', true, 2],
            ['Bakwan', 'gorengan', 'fixed', 1000, 'biji', 'Sayuran renyah', false, 3],
            ['Pisang Goreng', 'gorengan', 'fixed', 2000, 'biji', 'Manis dan hangat', false, 4],

            // Lauk
            ['Ayam Goreng', 'lauk', 'fixed', 8000, 'potong', 'Bumbu kuning, empuk', true, 1],
            ['Telur Balado', 'lauk', 'fixed', 5000, 'butir', 'Sambal balado pedas', false, 2],
            ['Tempe Orek', 'lauk', 'flexible', 2000, 'porsi', 'Manis gurih, beli berapa pun boleh', false, 3],
        ];

        foreach ($data as [$name, $category, $type, $price, $unit, $description, $featured, $sort]) {
            // Jangan menimpa menu yang sudah ada / sudah diubah admin.
            // Seeder hanya menambahkan menu contoh yang belum ada.
            Menu::firstOrCreate(
                ['name' => $name],
                [
                    'category'     => $category,
                    'price_type'   => $type,
                    'price'        => $price,
                    'unit'         => $unit,
                    'description'  => $description,
                    'is_featured'  => $featured,
                    'sort_order'   => $sort,
                    'is_available' => true,
                ]
            );
        }
    }
}
