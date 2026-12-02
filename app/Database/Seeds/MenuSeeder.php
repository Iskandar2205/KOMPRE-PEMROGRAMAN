<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run()
    {
        // Mengambil data kategori
        $categories = $this->db
            ->table('categories')
            ->select('id, name')
            ->get()
            ->getResultArray();

        // Menyimpan ID kategori ke dalam array
        $categoryIds = [];

        foreach ($categories as $category) {
            $categoryIds[$category['name']] =
                (int) $category['id'];
        }

        // Memastikan kategori sudah tersedia
        if (
            !isset($categoryIds['Makanan']) ||
            !isset($categoryIds['Minuman'])
        ) {
            throw new \RuntimeException(
                'Kategori Makanan dan Minuman belum tersedia.'
            );
        }

        // Mencegah data menu menjadi duplikat
        $count = $this->db
            ->table('menus')
            ->countAllResults();

        if ($count > 0) {
            echo "Data menu sudah tersedia.\n";
            return;
        }

        // Waktu pembuatan data
        $now = date('Y-m-d H:i:s');

        // Data contoh menu
        $data = [
            [
                'category_id' => $categoryIds['Makanan'],
                'name' => 'Nasi Goreng',
                'description' => 'Nasi goreng spesial',
                'price' => 15000,
                'availability' => 'available',
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'category_id' => $categoryIds['Makanan'],
                'name' => 'Mie Ayam',
                'description' => 'Mie ayam dengan topping ayam',
                'price' => 12000,
                'availability' => 'available',
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'category_id' => $categoryIds['Makanan'],
                'name' => 'Bakso',
                'description' => 'Bakso kuah dengan mie',
                'price' => 13000,
                'availability' => 'available',
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'category_id' => $categoryIds['Makanan'],
                'name' => 'Ayam Geprek',
                'description' => 'Ayam geprek sambal pedas',
                'price' => 18000,
                'availability' => 'available',
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'category_id' => $categoryIds['Minuman'],
                'name' => 'Es Teh',
                'description' => 'Es teh manis segar',
                'price' => 5000,
                'availability' => 'available',
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'category_id' => $categoryIds['Minuman'],
                'name' => 'Jus Alpukat',
                'description' => 'Jus alpukat segar',
                'price' => 10000,
                'availability' => 'sold_out',
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'category_id' => $categoryIds['Minuman'],
                'name' => 'Air Mineral',
                'description' => 'Air mineral kemasan',
                'price' => 4000,
                'availability' => 'available',
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'category_id' => $categoryIds['Minuman'],
                'name' => 'Kopi Susu',
                'description' => 'Kopi susu dingin',
                'price' => 8000,
                'availability' => 'sold_out',
                'created_at' => $now,
                'updated_at' => $now
            ]
        ];

        // Memasukkan seluruh data menu
        $this->db
            ->table('menus')
            ->insertBatch($data);

        echo "8 data menu berhasil ditambahkan.\n";
    }
}
