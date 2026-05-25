<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'RentCar') ?> | RentCar</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; background-color: #1a1a2e; }
        .sidebar .nav-link { color: #ccc; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background: rgba(255,255,255,0.1); border-radius: 6px; }
        .sidebar .brand { color: #fff; font-size: 1.3rem; font-weight: 700; }
        .badge-available  { background-color: #198754; }
        .badge-rented     { background-color: #0d6efd; }
        .badge-maintenance { background-color: #ffc107; color: #000; }
        .badge-active     { background-color: #0d6efd; }
        .badge-completed  { background-color: #198754; }
        .badge-cancelled  { background-color: #dc3545; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav class="col-md-2 d-none d-md-block sidebar py-3 px-3">
            <div class="mb-4">
                <a href="/dashboard" class="text-decoration-none brand">
                    <i class="bi bi-car-front-fill me-2"></i>RentCar
                </a>
            </div>
            <div class="mb-3 text-muted small">
                <i class="bi bi-person-circle me-1"></i>
                <?= esc(session()->get('user_name')) ?>
                <span class="badge bg-secondary ms-1"><?= esc(session()->get('user_role')) ?></span>
            </div>
            <ul class="nav flex-column gap-1">
                <li class="nav-item">
                    <a href="/dashboard" class="nav-link <?= uri_string() === 'dashboard' ? 'active' : '' ?>">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/vehicles" class="nav-link <?= str_starts_with(uri_string(), 'vehicles') ? 'active' : '' ?>">
                        <i class="bi bi-car-front me-2"></i>Vehículos
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/rentals" class="nav-link <?= str_starts_with(uri_string(), 'rentals') ? 'active' : '' ?>">
                        <i class="bi bi-clipboard-check me-2"></i>Alquileres
                    </a>
                </li>
            </ul>
            <hr class="border-secondary mt-4">
            <a href="/logout" class="nav-link text-danger">
                <i class="bi bi-box-arrow-left me-2"></i>Cerrar sesión
            </a>
        </nav>

        <!-- Main content -->
        <main class="col-md-10 ms-sm-auto px-4 py-4">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?= esc(session()->getFlashdata('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?= esc(session()->getFlashdata('error')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
