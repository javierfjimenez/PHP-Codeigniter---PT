<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h4 class="mb-4">Dashboard</h4>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fs-1 text-primary"><i class="bi bi-car-front"></i></div>
            <div class="fs-2 fw-bold"><?= $total_vehicles ?></div>
            <div class="text-muted">Total vehículos</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fs-1 text-success"><i class="bi bi-check-circle"></i></div>
            <div class="fs-2 fw-bold"><?= $available ?></div>
            <div class="text-muted">Disponibles</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fs-1 text-primary"><i class="bi bi-key"></i></div>
            <div class="fs-2 fw-bold"><?= $rented ?></div>
            <div class="text-muted">Alquilados</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fs-1 text-warning"><i class="bi bi-tools"></i></div>
            <div class="fs-2 fw-bold"><?= $maintenance ?></div>
            <div class="text-muted">Mantenimiento</div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fs-1 text-info"><i class="bi bi-clipboard-data"></i></div>
            <div class="fs-2 fw-bold"><?= $total_rentals ?></div>
            <div class="text-muted">Total alquileres</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fs-1 text-danger"><i class="bi bi-activity"></i></div>
            <div class="fs-2 fw-bold"><?= $active_rentals ?></div>
            <div class="text-muted">Alquileres activos</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fs-1 text-secondary"><i class="bi bi-people"></i></div>
            <div class="fs-2 fw-bold"><?= $total_users ?></div>
            <div class="text-muted">Usuarios</div>
        </div>
    </div>
</div>

<!-- Recent rentals -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Alquileres recientes</h6>
        <a href="/rentals/create" class="btn btn-sm btn-primary"><i class="bi bi-plus"></i> Nuevo</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th><th>Cliente</th><th>Vehículo</th>
                        <th>Inicio</th><th>Fin</th><th>Costo</th><th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($recent_rentals)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">Sin alquileres aún.</td></tr>
                <?php else: ?>
                    <?php foreach (array_slice($recent_rentals, 0, 8) as $r): ?>
                    <tr>
                        <td><?= $r['id'] ?></td>
                        <td><?= esc($r['user_name']) ?></td>
                        <td><?= esc($r['brand'] . ' ' . $r['model']) ?> <small class="text-muted">(<?= esc($r['plate']) ?>)</small></td>
                        <td><?= $r['start_date'] ?></td>
                        <td><?= $r['end_date'] ?></td>
                        <td>$<?= number_format($r['total_cost'], 2) ?></td>
                        <td><span class="badge badge-<?= $r['status'] ?>"><?= $r['status'] ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
