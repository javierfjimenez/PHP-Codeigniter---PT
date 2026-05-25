<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Vehículos</h4>
    <?php if (session()->get('user_role') === 'admin'): ?>
        <a href="/vehicles/create" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Nuevo vehículo</a>
    <?php endif; ?>
</div>

<!-- Filtros -->
<div class="mb-3">
    <a href="/vehicles" class="btn btn-sm <?= !$filter ? 'btn-dark' : 'btn-outline-secondary' ?>">Todos</a>
    <a href="/vehicles?status=available" class="btn btn-sm <?= $filter === 'available' ? 'btn-success' : 'btn-outline-success' ?>">Disponibles</a>
    <a href="/vehicles?status=rented" class="btn btn-sm <?= $filter === 'rented' ? 'btn-primary' : 'btn-outline-primary' ?>">Alquilados</a>
    <a href="/vehicles?status=maintenance" class="btn btn-sm <?= $filter === 'maintenance' ? 'btn-warning' : 'btn-outline-warning' ?>">Mantenimiento</a>
</div>

<div class="row g-3">
<?php if (empty($vehicles)): ?>
    <div class="col-12 text-center text-muted py-5">No hay vehículos para mostrar.</div>
<?php else: ?>
    <?php foreach ($vehicles as $v): ?>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h5 class="mb-1"><?= esc($v['brand'] . ' ' . $v['model']) ?></h5>
                        <p class="text-muted small mb-2"><?= $v['year'] ?> &bull; <?= esc($v['color'] ?? '—') ?></p>
                    </div>
                    <span class="badge badge-<?= $v['status'] ?>"><?= $v['status'] ?></span>
                </div>
                <p class="mb-1"><strong>Matrícula:</strong> <?= esc($v['plate']) ?></p>
                <p class="mb-2"><strong>Tarifa:</strong> $<?= number_format($v['daily_rate'], 2) ?>/día</p>
                <?php if ($v['description']): ?>
                    <p class="text-muted small"><?= esc($v['description']) ?></p>
                <?php endif; ?>
            </div>
            <div class="card-footer bg-white border-0 d-flex gap-2">
                <a href="/vehicles/<?= $v['id'] ?>" class="btn btn-sm btn-outline-primary">Ver</a>
                <?php if (session()->get('user_role') === 'admin'): ?>
                    <a href="/vehicles/<?= $v['id'] ?>/edit" class="btn btn-sm btn-outline-secondary">Editar</a>
                <?php endif; ?>
                <?php if ($v['status'] === 'available'): ?>
                    <a href="/rentals/create?vehicle_id=<?= $v['id'] ?>" class="btn btn-sm btn-success">Alquilar</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>
</div>

<?= $this->endSection() ?>
