<?php

namespace App\Commands;

use App\Models\CategoryModel;
use App\Services\MenuService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Throwable;

class TestMenuService extends BaseCommand
{
    protected $group = 'KantinKu';

    protected $name = 'kantinku:test-menu';

    protected $description = 'Menguji integrasi MenuService dengan database.';

    public function run(array $params)
    {
        $service = null;
        $testMenuId = null;

        try {
            // Membuat objek Service
            $service = new MenuService();

            CLI::write('=== PENGUJIAN OOP KANTINKU ===', 'green');

            // 1. Mengambil kategori Makanan
            $categoryModel = new CategoryModel();

            $category = $categoryModel
                ->where('name', 'Makanan')
                ->first();

            if (!$category) {
                throw new \RuntimeException(
                    'Kategori Makanan belum tersedia. Jalankan CategorySeeder.'
                );
            }

            CLI::write('[1] Kategori berhasil ditemukan.');

            // 2. Mengambil seluruh menu
            $menus = $service->getAllMenus();

            CLI::write(
                '[2] Total menu ditemukan: ' . count($menus)
            );

            // Memeriksa hasil Factory
            foreach ($menus as $menu) {
                CLI::write(
                    $menu['name'] . ' => ' . $menu['menu_type']
                );
            }

            // 3. Menambahkan menu pengujian
            $testName = 'Menu Uji OOP ' . date('YmdHis');

            $testMenuId = $service->createMenu([
                'category_id' => (int) $category['id'],
                'name' => $testName,
                'description' => 'Menu untuk pengujian OOP',
                'price' => '10000',
                'availability' => 'available'
            ]);

            CLI::write('[3] Tambah menu berhasil.');

            // 4. Mengambil detail menu
            $menu = $service->getMenuById($testMenuId);

            if (!$menu || $menu['menu_type'] !== 'Makanan') {
                throw new \RuntimeException(
                    'Pembentukan objek FoodMenu gagal.'
                );
            }

            CLI::write('[4] Pembentukan objek FoodMenu berhasil.');

            // 5. Mengubah data menu
            $service->updateMenu($testMenuId, [
                'category_id' => (int) $category['id'],
                'name' => $testName,
                'description' => 'Deskripsi berhasil diperbarui',
                'price' => '12000',
                'availability' => 'available'
            ]);

            CLI::write('[5] Update menu berhasil.');

            // 6. Mengubah status ketersediaan
            $service->updateAvailability(
                $testMenuId,
                'sold_out'
            );

            $updatedMenu = $service->getMenuById($testMenuId);

            if (
                !$updatedMenu ||
                $updatedMenu['availability'] !== 'sold_out'
            ) {
                throw new \RuntimeException(
                    'Update status menu gagal.'
                );
            }

            CLI::write('[6] Update status berhasil.');

            // 7. Menghapus menu pengujian
            $deleted = $service->deleteMenu($testMenuId);

            if (!$deleted || $service->getMenuById($testMenuId) !== null) {
                throw new \RuntimeException(
                    'Penghapusan menu gagal.'
                );
            }

            $testMenuId = null;

            CLI::write('[7] Hapus menu berhasil.');

            CLI::newLine();

            CLI::write(
                'SELURUH PENGUJIAN BERHASIL!',
                'green'
            );

        } catch (Throwable $e) {

            // Membersihkan data pengujian jika terjadi kegagalan
            if ($testMenuId !== null && $service !== null) {
                try {
                    $service->deleteMenu($testMenuId);
                } catch (Throwable $cleanupError) {
                    CLI::error(
                        'Pembersihan data pengujian gagal.'
                    );
                }
            }

            CLI::error('PENGUJIAN GAGAL: ' . $e->getMessage());

            CLI::write(
                $e->getFile() . ':' . $e->getLine()
            );
        }
    }
}
