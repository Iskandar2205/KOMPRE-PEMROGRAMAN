
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<!-- PAGE HEADER -->
<div class="d-flex flex-wrap justify-content-between
            align-items-center gap-3 mb-4">

    <div>
        <p class="small text-primary-green fw-semibold mb-2">
            MANAJEMEN KANTIN
        </p>

        <h1 class="h3 fw-bold mb-1">
            Daftar Menu
        </h1>

        <p class="text-secondary mb-0">
            Kelola seluruh makanan dan minuman kantin.
        </p>
    </div>

        <a href="<?= site_url('admin/menus/create') ?>"
         class="btn primary-button px-4 py-2">

            + Tambah Menu

        </a>

</div>

<!-- NOTIFIKASI -->
<div id="alertBox"
     class="alert d-none"
     role="alert">
</div>

<!-- MENU CARD -->
<div class="card stat-card">

    <div class="card-body p-4">

        <!-- FILTER -->
        <div class="row g-3 mb-4">

            <div class="col-md-6">
                <label class="form-label small fw-semibold">
                    Pencarian
                </label>

                <input
                    type="search"
                    id="searchInput"
                    class="form-control"
                    placeholder="Cari nama menu..."
                >
            </div>

            <div class="col-md-3">
                <label class="form-label small fw-semibold">
                    Kategori
                </label>

                <select id="categoryFilter"
                        class="form-select">

                    <option value="">Semua Kategori</option>
                    <option value="Makanan">Makanan</option>
                    <option value="Minuman">Minuman</option>

                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label small fw-semibold">
                    Ketersediaan
                </label>

                <select id="statusFilter"
                        class="form-select">

                    <option value="">Semua Status</option>
                    <option value="available">Tersedia</option>
                    <option value="sold_out">Habis</option>

                </select>
            </div>

        </div>

        <!-- TABLE -->
        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="menuTable">

                    <tr>
                        <td colspan="6"
                            class="text-center py-5">
                            Memuat data menu...
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

        <!-- FOOTER TABLE -->
        <p id="menuCount"
           class="small text-secondary mb-0">
        </p>

    </div>

</div>

<!-- API URL -->
<div id="menuConfig"

     data-api-url="<?= esc(
         site_url('api/menus'),
         'attr'
     ) ?>"

     data-edit-url="<?= esc(
         site_url('admin/menus/edit'),
         'attr'
     ) ?>">

</div>

<?= $this->endSection() ?>


<?= $this->section('scripts') ?>

<script src="<?= base_url('assets/js/admin-menus.js') ?>"></script>
<script src="<?= base_url('assets/js/customer-menus.js') ?>"></script>

<?= $this->endSection() ?>
