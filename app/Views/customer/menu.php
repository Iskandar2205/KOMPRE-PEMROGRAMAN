<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>


<!-- PAGE HEADER -->
<section class="menu-hero">

    <div class="container text-center">

        <p class="hero-label mb-3">
            MENU KANTINKU
        </p>

        <h1 class="fw-bold display-5 mb-3">
            Temukan Menu Favoritmu
        </h1>

        <p class="text-secondary mb-0">
            Pilihan makanan dan minuman dengan harga bersahabat.
        </p>

    </div>

</section>


<!-- MENU SECTION -->
<section class="section-padding">

    <div class="container">

        <!-- SEARCH AND FILTER -->
        <div class="card menu-filter-card mb-4">

            <div class="card-body p-4">

                <div class="row g-3">

                    <!-- PENCARIAN -->
                    <div class="col-md-8">

                        <label for="searchInput"
                               class="form-label fw-semibold">
                            Cari Menu
                        </label>

                        <div class="input-group">

                            <span class="input-group-text bg-white">
                                <i class="bi bi-search"></i>
                            </span>

                            <input type="search"
                                   id="searchInput"
                                   class="form-control"
                                   placeholder="Cari makanan atau minuman...">

                        </div>

                    </div>


                    <!-- FILTER STATUS -->
                    <div class="col-md-4">

                        <label for="statusFilter"
                               class="form-label fw-semibold">
                            Ketersediaan
                        </label>

                        <select id="statusFilter"
                                class="form-select">

                            <option value="">
                                Semua Status
                            </option>

                            <option value="available">
                                Tersedia
                            </option>

                            <option value="sold_out">
                                Habis
                            </option>

                        </select>

                    </div>

                </div>


                <!-- FILTER KATEGORI -->
                <div class="d-flex flex-wrap gap-2 mt-4"
                     id="categoryButtons">

                    <button type="button"
                            class="btn category-filter active"
                            data-category=""
                            aria-pressed="true">

                        Semua Menu

                    </button>

                    <button type="button"
                            class="btn category-filter"
                            data-category="Makanan"
                            aria-pressed="false">

                        <i class="bi bi-fork-knife me-1"></i>
                        Makanan

                    </button>

                    <button type="button"
                            class="btn category-filter"
                            data-category="Minuman"
                            aria-pressed="false">

                        <i class="bi bi-cup-straw me-1"></i>
                        Minuman

                    </button>

                </div>

            </div>

        </div>


        <!-- NOTIFIKASI ERROR -->
        <div id="alertBox"
             class="alert alert-danger d-none"
             role="alert">
        </div>


        <!-- JUMLAH MENU -->
        <p id="menuCount"
           class="small text-secondary mb-4"
           aria-live="polite">
        </p>


        <!-- DAFTAR MENU -->
        <div class="row g-4" id="menuList">

            <div class="col-12 text-center py-5">

                <div class="spinner-border text-success"
                     role="status">

                    <span class="visually-hidden">
                        Memuat...
                    </span>

                </div>

                <p class="text-secondary mt-3">
                    Memuat daftar menu...
                </p>

            </div>

        </div>


        <!-- KONFIGURASI API -->
        <div id="menuConfig"
             data-api-url="<?= esc(
                 site_url('api/menus'),
                 'attr'
             ) ?>">
        </div>

    </div>

</section>


<?= $this->endSection() ?>


<?= $this->section('scripts') ?>

<script src="<?= base_url('assets/js/customer-menus.js') ?>"></script>

<?= $this->endSection() ?>
