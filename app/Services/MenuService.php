<?php

namespace App\Services;

use App\Domain\MenuItem;
use App\Models\CategoryModel;
use App\Models\MenuModel;
use InvalidArgumentException;
use PHPUnit\TextUI\InvalidSocketException;
use RuntimeException;

class MenuService
{
    private MenuModel $menuModel;

    private CategoryModel $categoryModel;

    private MenuItemFactory $factory;

    // Constructor
    public function __construct(
        ?MenuModel $menuModel = null,
        ?CategoryModel $categoryModel = null,
        ?MenuItemFactory $factory = null
    ) {
        $this->menuModel = $menuModel ?? new MenuModel();

        $this->categoryModel = $categoryModel ?? new CategoryModel();

        $this->factory = $factory ?? new MenuItemFactory();
    }

    // Mengambil seluruh menu
    public function getAllMenus(): array
    {
        $rows = $this->menuModel->getMenusWithCategory();

        $menus = [];

        foreach ($rows as $row) {
            $item = $this->factory->create(
                $row,
                $row['category_name']
            );

            $menus[] = array_merge(
                [
                    'id' => (int) $row['id'],
                    'category_id' => (int) $row['category_id'],
                    'category_name' => $row['category_name']
                ],
                $item->toArray()
            );
        }

        return $menus;
    }

    // Mengambil satu menu berdasarkan ID
    public function getMenuById(int $id): ?array
    {
        $row = $this->menuModel->getMenuWithCategory($id);

        if (!$row) {
            return null;
        }

        $item = $this->factory->create(
            $row,
            $row['category_name']
        );

        return array_merge(
            [
                'id' => (int) $row['id'],
                'category_id' => (int) $row['category_id'],
                'category_name' => $row['category_name']
            ],
            $item->toArray()
        );
    }

    // Menambahkan menu baru
    public function createMenu(array $data): int
    {
        $categoryId = (int) ($data['category_id'] ?? 0);

        $category = $this->findCategory($categoryId);

        $item = $this->factory->create(
            $data,
            $category['name']
        );

        $result = $this->menuModel->insert(
            $this->buildPayload($categoryId, $item),
            true
        );

        if ($result === false) {
            throw new InvalidArgumentException(
                'Data menu tidak valid: ' .
                implode(' ', $this->menuModel->errors())
            );
        }

        return (int) $result;
    }

    // Memperbarui informasi menu
    public function updateMenu(int $id, array $data): bool
    {
        if (!$this->menuModel->find($id)) {
            return false;
        }

        $categoryId = (int) ($data['category_id'] ?? 0);

        $category = $this->findCategory($categoryId);

        $item = $this->factory->create(
            $data,
            $category['name']
        );

        $result = $this->menuModel->update(
            $id,
            $this->buildPayload($categoryId, $item)
        );

        if (!$result) {
            throw new RuntimeException(
                'Gagal memperbarui menu: ' .
                implode(' ', $this->menuModel->errors())
            );
        }

        return true;
    }

    // Menghapus menu
    public function deleteMenu(int $id): bool
    {
        if (!$this->menuModel->find($id)) {
            return false;
        }

        return (bool) $this->menuModel->delete($id);
    }

    // Mengubah status ketersediaan menu
    public function updateAvailability(
        int $id,
        string $availability
    ): bool {

        $row = $this->menuModel->getMenuWithCategory($id);

        if (!$row) {
            return false;
        }

        $data = array_merge(
            $row,
            ['availability' => $availability]
        );

        $item = $this->factory->create(
            $data,
            $row['category_name']
        );

        $result = $this->menuModel->update(
            $id,
            $this->buildPayload(
                (int) $row['category_id'],
                $item
            )
        );

        if (!$result) {
            throw new RuntimeException(
                'Gagal mengubah status menu: ' .
                implode(' ', $this->menuModel->errors())
            );
        }

        return true;
    }

    // Memeriksa kategori
    private function findCategory(int $categoryId): array
    {
        if ($categoryId <= 0) {
            throw new InvalidArgumentException(
                'Kategori wajib dipilih.'
            );
        }

        $category = $this->categoryModel->find($categoryId);

        if (!$category) {
            throw new InvalidArgumentException(
                'Kategori tidak ditemukan.'
            );
        }

        return $category;
    }

    // Menyiapkan data untuk database
    private function buildPayload(
        int $categoryId,
        MenuItem $item
    ): array {
        return [
            'category_id' => $categoryId,
            'name' => $item->getName(),
            'description' => $item->getDescription(),
            'price' => $item->getPrice(),
            'availability' => $item->getAvailability()
        ];
    }
}
