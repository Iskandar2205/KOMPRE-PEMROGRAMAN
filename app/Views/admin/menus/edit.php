<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<?php
/**
 * @var array $menu
 * @var array $categories
 */
?>

<!-- PAGE HEADER -->
<div class="mb-4">

    <a href="<?= site_url('admin/menus') ?>"
       class="text-decoration-none text-primary-green small">

        &larr; Kembali ke Daftar Menu

    </a>

    <h1 class="h3 fw-bold mt-3 mb-1">
        Edit Menu
    </h1>

    <p class="text-secondary">
        Perbarui informasi makanan atau minuman KantinKu.
    </p>

</div>


<!-- FORM CARD -->
<div class="card stat-card">

    <div class="card-body p-4">

        <h2 class="h5 fw-bold mb-1">
            Informasi Menu
        </h2>

        <p class="text-secondary small">
            Ubah informasi menu yang diperlukan.
        </p>

        <hr class="mb-4">


        <!-- NOTIFIKASI -->
        <div id="formAlert"
             class="alert d-none"
             role="alert">
        </div>


        <form id="editMenuForm"

              data-api-url="<?= esc(
                  site_url('api/menus/' . $menu['id']),
                  'attr'
              ) ?>"

              data-redirect-url="<?= esc(
                  site_url('admin/menus'),
                  'attr'
              ) ?>">

            <div class="row g-4">


                <!-- NAMA MENU -->
                <div class="col-12">

                    <label for="name"
                           class="form-label fw-semibold">

                        Nama Menu
                        <span class="text-danger">*</span>

                    </label>

                    <input type="text"
                           id="name"
                           name="name"
                           class="form-control"
                           value="<?= esc($menu['name'], 'attr') ?>"
                           minlength="2"
                           maxlength="150"
                           required>

                </div>


                <!-- DESKRIPSI -->
                <div class="col-12">

                    <label for="description"
                           class="form-label fw-semibold">

                        Deskripsi

                    </label>

                    <textarea id="description"
                              name="description"
                              class="form-control"
                              maxlength="1000"
                              rows="4"><?= esc($menu['description'] ?? '') ?></textarea>

                </div>


                <!-- KATEGORI -->
                <div class="col-md-6">

                    <label for="category_id"
                           class="form-label fw-semibold">

                        Kategori
                        <span class="text-danger">*</span>

                    </label>

                    <select id="category_id"
                            name="category_id"
                            class="form-select"
                            required>

                        <option value="">
                            Pilih kategori
                        </option>

                        <?php foreach ($categories as $category): ?>

                            <option
                                value="<?= esc($category['id'], 'attr') ?>"

                                <?= (int) $category['id'] ===
                                    (int) $menu['category_id']
                                    ? 'selected' : '' ?>>

                                <?= esc($category['name']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- HARGA -->
                <div class="col-md-6">

                    <label for="price"
                           class="form-label fw-semibold">

                        Harga
                        <span class="text-danger">*</span>

                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            Rp
                        </span>

                        <input type="number"
                               id="price"
                               name="price"
                               class="form-control"
                               value="<?= esc($menu['price'], 'attr') ?>"
                               min="0.01"
                               max="9999999999.99"
                               step="0.01"
                               required>

                    </div>

                </div>


                <!-- STATUS KETERSEDIAAN -->
                <div class="col-12">

                    <label for="availability"
                           class="form-label fw-semibold">

                        Status Ketersediaan
                        <span class="text-danger">*</span>

                    </label>

                    <select id="availability"
                            name="availability"
                            class="form-select"
                            required>

                        <option value="available"

                            <?= $menu['availability'] === 'available'
                                ? 'selected' : '' ?>>

                            Tersedia

                        </option>

                        <option value="sold_out"

                            <?= $menu['availability'] === 'sold_out'
                                ? 'selected' : '' ?>>

                            Habis

                        </option>

                    </select>

                </div>

            </div>


            <hr class="my-4">


            <!-- TOMBOL -->
            <div class="d-flex justify-content-end gap-2">

                <a href="<?= site_url('admin/menus') ?>"
                   class="btn btn-outline-secondary px-4">

                    Batal

                </a>

                <button type="submit"
                        id="saveButton"
                        class="btn primary-button px-4">

                    Simpan Perubahan

                </button>

            </div>

        </form>

    </div>

</div>

<?= $this->endSection() ?>


<?= $this->section('scripts') ?>

<script src="<?= base_url('assets/js/edit-menu.js') ?>"></script>

<?= $this->endSection() ?>
