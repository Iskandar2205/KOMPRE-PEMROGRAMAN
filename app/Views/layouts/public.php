<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title><?= esc($title ?? 'KantinKu') ?></title>

    <!-- Bootstrap 5 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Bootstrap Icons -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <!-- Custom CSS -->
    <link rel="stylesheet"
          href="<?= base_url('assets/css/public.css') ?>">

</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-light
                bg-white border-bottom sticky-top">

        <div class="container py-2">

            <!-- BRAND -->
            <a class="navbar-brand brand"
               href="<?= site_url('/') ?>">

                KantinKu.

            </a>

            <!-- MOBILE MENU -->
            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#publicNavbar"
                    aria-controls="publicNavbar"
                    aria-expanded="false"
                    aria-label="Buka navigasi">

                <span class="navbar-toggler-icon"></span>

            </button>


            <!-- NAVIGATION -->
            <div class="collapse navbar-collapse"
                 id="publicNavbar">

                <ul class="navbar-nav ms-auto
                           align-items-lg-center gap-lg-4">

                    <li class="nav-item">

                        <a href="<?= site_url('/') ?>"
                           class="nav-link <?= ($activeMenu ?? '') === 'home'
                               ? 'active' : '' ?>">

                            Beranda

                        </a>

                    </li>


                    <li class="nav-item">

                        <a href="<?= site_url('menu') ?>"
                           class="nav-link <?= ($activeMenu ?? '') === 'menu'
                               ? 'active' : '' ?>">

                            Daftar Menu

                        </a>

                    </li>


                    <li class="nav-item">

                        <a href="<?= site_url('admin') ?>"
                           class="btn btn-outline-green px-4">

                            Admin

                        </a>

                    </li>

                </ul>

            </div>

        </div>

    </nav>


    <!-- MAIN CONTENT -->
    <main class="flex-grow-1">

        <?= $this->renderSection('content') ?>

    </main>


    <!-- FOOTER -->
    <footer class="public-footer py-4 mt-auto">

        <div class="container text-center">

            <h5 class="fw-bold mb-2">
                KantinKu.
            </h5>

            <p class="small mb-2">

                Sistem Informasi Pengelolaan Menu Kantin

            </p>

            <p class="small mb-0">

                &copy; <?= date('Y') ?> KantinKu.
                All rights reserved.

            </p>

        </div>

    </footer>


    <!-- Bootstrap JavaScript -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

    <?= $this->renderSection('scripts') ?>

</body>

</html>
