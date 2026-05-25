<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><?= esc($vehicle['brand'] . ' ' . $vehicle['model']) ?></h4>
    <div class="d-flex gap-2">
        <?php if (session()->get('user_role') === 'admin'): ?>
            <a href="/vehicles/<?= $vehicle['id'] ?>/edit" class="btn btn-outline-secondary btn-sm">Editar</a>
            <form method="POST" action="/vehicles/<?= $vehicle['id'] ?>/delete"
                  onsubmit="return confirm('¿Eliminar este vehículo?')">
                <?= csrf_field() ?>
                <button class="btn btn-danger btn-sm">Eliminar</button>
            </form>
        <?php endif; ?>
        <a href="/vehicles" class="btn btn-outline-dark btn-sm">Volver</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted mb-3">Datos del vehículo</h6>
                <table class="table table-sm">
                    <tr><td class="text-muted">Marca</td><td><strong><?= esc($vehicle['brand']) ?></strong></td></tr>
                    <tr><td class="text-muted">Modelo</td><td><strong><?= esc($vehicle['model']) ?></strong></td></tr>
                    <tr><td class="text-muted">Año</td><td><?= $vehicle['year'] ?></td></tr>
                    <tr><td class="text-muted">Matrícula</td><td><code><?= esc($vehicle['plate']) ?></code></td></tr>
                    <tr><td class="text-muted">Color</td><td><?= esc($vehicle['color'] ?? '—') ?></td></tr>
                    <tr><td class="text-muted">Tarifa/día</td><td><strong>$<?= number_format($vehicle['daily_rate'], 2) ?></strong></td></tr>
                    <tr>
                        <td class="text-muted">Estado</td>
                        <td><span class="badge badge-<?= $vehicle['status'] ?>"><?= $vehicle['status'] ?></span></td>
                    </tr>
                </table>
                <?php if ($vehicle['description']): ?>
                    <p class="text-muted small mt-2"><?= esc($vehicle['description']) ?></p>
                <?php endif; ?>

                <?php if ($vehicle['status'] === 'available'): ?>
                    <a href="/rentals/create?vehicle_id=<?= $vehicle['id'] ?>" class="btn btn-success w-100 mt-2">
                        <i class="bi bi-key me-1"></i>Alquilar este vehículo
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white"><h6 class="mb-0">Historial de alquileres</h6></div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 table-sm">
                        <thead class="table-light">
                            <tr><th>Cliente</th><th>Inicio</th><th>Fin</th><th>Costo</th><th>Estado</th></tr>
                        </thead>
                        <tbody>
                        <?php if (empty($history)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">Sin historial.</td></tr>
                        <?php else: ?>
                            <?php foreach ($history as $r): ?>
                            <tr>
                                <td><?= esc($r['user_name']) ?></td>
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
    </div>
</div>

<?= $this->endSection() ?>
