<?php

namespace App\Controllers\Api;

use App\Services\MenuService;
use CodeIgniter\RESTful\ResourceController;
use InvalidArgumentException;
use Throwable;

class MenuApiController extends ResourceController
{
    protected $format = 'json';

    // Membuat instance MenuService
    private function menuService(): MenuService
    {
        return new MenuService();
    }

    // GET: Mengambil seluruh menu
    public function index()
    {
        try {
            $menus = $this->menuService()->getAllMenus();

            return $this->respond([
                'success' => true,
                'message' => 'Daftar menu berhasil diambil.',
                'data' => $menus
            ], 200);

        } catch (Throwable $e) {

            log_message('error', $e->getMessage());

            return $this->respond([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil menu.'
            ], 500);
        }
    }

    // GET: Mengambil detail satu menu
    public function show($id = null)
    {
        $id = filter_var($id, FILTER_VALIDATE_INT);

        if (!$id || $id <= 0) {
            return $this->respond([
                'success' => false,
                'message' => 'ID menu tidak valid.'
            ], 400);
        }

        try {
            $menu = $this->menuService()->getMenuById($id);

            if (!$menu) {
                return $this->respond([
                    'success' => false,
                    'message' => 'Menu tidak ditemukan.'
                ], 404);
            }

            return $this->respond([
                'success' => true,
                'message' => 'Detail menu berhasil diambil.',
                'data' => $menu
            ], 200);

        } catch (Throwable $e) {

            log_message('error', $e->getMessage());

            return $this->respond([
                'success' => false,
                'message' => 'Terjadi kesalahan pada server.'
            ], 500);
        }
    }

    // POST: Menambahkan menu baru
    public function create()
    {
        $data = $this->request->getJSON(true);

        if (!is_array($data)) {
            return $this->respond([
                'success' => false,
                'message' => 'Request harus menggunakan JSON yang valid.'
            ], 400);
        }

        try {
            $id = $this->menuService()->createMenu($data);

            $menu = $this->menuService()->getMenuById($id);

            return $this->respond([
                'success' => true,
                'message' => 'Menu berhasil ditambahkan.',
                'data' => $menu
            ], 201);

        } catch (InvalidArgumentException $e) {

            return $this->respond([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);

        } catch (Throwable $e) {

            log_message('error', $e->getMessage());

            return $this->respond([
                'success' => false,
                'message' => 'Gagal menambahkan menu.'
            ], 500);
        }
    }

    // PUT: Memperbarui menu
    public function update($id = null)
    {
        $id = filter_var($id, FILTER_VALIDATE_INT);

        if (!$id || $id <= 0) {
            return $this->respond([
                'success' => false,
                'message' => 'ID menu tidak valid.'
            ], 400);
        }

        $data = $this->request->getJSON(true);

        if (!is_array($data)) {
            return $this->respond([
                'success' => false,
                'message' => 'Request harus menggunakan JSON yang valid.'
            ], 400);
        }

        try {
            $updated = $this->menuService()->updateMenu($id, $data);

            if (!$updated) {
                return $this->respond([
                    'success' => false,
                    'message' => 'Menu tidak ditemukan.'
                ], 404);
            }

            return $this->respond([
                'success' => true,
                'message' => 'Menu berhasil diperbarui.',
                'data' => $this->menuService()->getMenuById($id)
            ], 200);

        } catch (InvalidArgumentException $e) {

            return $this->respond([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);

        } catch (Throwable $e) {

            log_message('error', $e->getMessage());

            return $this->respond([
                'success' => false,
                'message' => 'Gagal memperbarui menu.'
            ], 500);
        }
    }

    // DELETE: Menghapus menu
    public function delete($id = null)
    {
        $id = filter_var($id, FILTER_VALIDATE_INT);

        if (!$id || $id <= 0) {
            return $this->respond([
                'success' => false,
                'message' => 'ID menu tidak valid.'
            ], 400);
        }

        try {
            $deleted = $this->menuService()->deleteMenu($id);

            if (!$deleted) {
                return $this->respond([
                    'success' => false,
                    'message' => 'Menu tidak ditemukan.'
                ], 404);
            }

            return $this->respond([
                'success' => true,
                'message' => 'Menu berhasil dihapus.'
            ], 200);

        } catch (Throwable $e) {

            log_message('error', $e->getMessage());

            return $this->respond([
                'success' => false,
                'message' => 'Gagal menghapus menu.'
            ], 500);
        }
    }

    // PATCH: Mengubah status ketersediaan
    public function availability($id = null)
    {
        $id = filter_var($id, FILTER_VALIDATE_INT);

        if (!$id || $id <= 0) {
            return $this->respond([
                'success' => false,
                'message' => 'ID menu tidak valid.'
            ], 400);
        }

        $data = $this->request->getJSON(true);

        if (
            !is_array($data) ||
            !isset($data['availability'])
        ) {
            return $this->respond([
                'success' => false,
                'message' => 'Status ketersediaan wajib dikirim.'
            ], 400);
        }

        try {
            $updated = $this->menuService()->updateAvailability(
                $id,
                $data['availability']
            );

            if (!$updated) {
                return $this->respond([
                    'success' => false,
                    'message' => 'Menu tidak ditemukan.'
                ], 404);
            }

            return $this->respond([
                'success' => true,
                'message' => 'Status menu berhasil diperbarui.',
                'data' => $this->menuService()->getMenuById($id)
            ], 200);

        } catch (InvalidArgumentException $e) {

            return $this->respond([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);

        } catch (Throwable $e) {

            log_message('error', $e->getMessage());

            return $this->respond([
                'success' => false,
                'message' => 'Gagal memperbarui status menu.'
            ], 500);
        }
    }
}
