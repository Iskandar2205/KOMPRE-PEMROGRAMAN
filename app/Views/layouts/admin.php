<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= esc($title ?? 'KantinKu') ?></title>

    <!-- Bootstrap 5 CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        :root {
            --kk-primary: #176B4D;
            --kk-background: #F7F9F7;
            --kk-soft-green: #E8F2EC;
            --kk-text: #26352D;
        }

        body {
            background: var(--kk-background);
            color: var(--kk-text);
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 260px;
            flex: 0 0 260px;
            background: #FFFFFF;
        }

        .brand {
            color: var(--kk-primary);
            font-size: 25px;
            font-weight: 700;
            text-decoration: none;
        }

        .nav-link {
            color: #64736B;
            padding: 12px 15px;
            border-radius: 10px;
            font-weight: 500;
            margin-bottom: 5px;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--kk-primary);
            background: var(--kk-soft-green);
        }

        .main-header {
            background: #FFFFFF;
            border-bottom: 1px solid #E8EDE9;
        }

        .stat-card {
            border: none;
            border-radius: 15px;
            background: #FFFFFF;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.035);
        }

        .primary-button {
            background: var(--kk-primary);
            color: #FFFFFF;
            border: none;
        }

        .primary-button:hover {
            background: #12563D;
            color: #FFFFFF;
        }

        .text-primary-green {
            color: var(--kk-primary);
        }

        @media (max-width: 991.98px) {
            .sidebar {
                width: 280px;
            }
        }
    </style>
</head>

<body>

<div class="d-lg-flex min-vh-100">

    <!-- SIDEBAR -->
    <aside
        class="sidebar offcanvas-lg offcanvas-start border-end"
        tabindex="-1"
        id="adminSidebar"
        aria-labelledby="adminSidebarLabel"
    >

        <div class="offcanvas-header d-lg-none">
            <h5 id="adminSidebarLabel" class="brand">
                KantinKu
            </h5>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="offcanvas"
                aria-label="Close"
            ></button>
        </div>

        <div class="offcanvas-body p-3 d-flex flex-column">

            <div class="mb-4 d-none d-lg-block">
                <a href="<?= site_url('admin') ?>" class="brand">
                    KantinKu.
                </a>

                <p class="text-secondary small mb-0">
                    Sistem Pengelolaan Menu
                </p>
            </div>

            <p class="text-uppercase text-secondary small fw-bold mt-2">
                Menu Utama
            </p>

            
        <nav class="nav nav-pills flex-column">

            <a href="<?= site_url('admin') ?>"
            class="nav-link <?= ($activeMenu ?? 'dashboard') === 'dashboard'
                ? 'active' : '' ?>">

                Dashboard

            </a>

            <a href="<?= site_url('admin/menus') ?>"
            class="nav-link <?= ($activeMenu ?? '') === 'menus'
                ? 'active' : '' ?>">

                Daftar Menu

            </a>

        </nav>


            <div class="mt-auto pt-4">
                <hr>

                <p class="text-secondary small mb-0">
                    KantinKu Web Application
                </p>

                <p class="text-secondary small mb-0">
                    Version 1.0
                </p>
            </div>

        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="flex-grow-1 min-w-0">

        <header class="main-header p-3 d-flex align-items-center">

            <button
                class="btn btn-outline-secondary d-lg-none"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#adminSidebar"
                aria-controls="adminSidebar"
            >
                Menu
            </button>

            <div class="ms-auto">
                <span class="small fw-semibold">
                    Administrator
                </span>
            </div>

        </header>

        <main class="container-fluid p-3 p-md-4">

            <?= $this->renderSection('content') ?>

        </main>

    </div>

</div>

<!-- Bootstrap 5 JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?= $this->renderSection('scripts') ?>

</body>
</html>