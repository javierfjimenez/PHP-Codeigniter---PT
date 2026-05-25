<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Alquileres</h4>
    <a href="/rentals/create" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Nuevo alquiler</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th><th>Cliente</th><th>Vehículo</th><th>Matrícula</th>
                        <th>Inicio</th><th>Fin previsto</th><th>Devolución</th>
                        <th>Costo</th><th>Estado</th><th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($rentals)): ?>
                    <tr><td colspan="10" class="text-center text-muted py-5">No hay alquileres.</td></tr>
                <?php else: ?>
                    <?php foreach ($rentals as $r): ?>
                    <tr>
                        <td><?= $r['id'] ?></td>
                        <td><?= esc($r['user_name']) ?></td>
                        <td><?= esc($r['brand'] . ' ' . $r['model']) ?></td>
                        <td><code><?= esc($r['plate']) ?></code></td>
                        <td><?= $r['start_date'] ?></td>
                        <td><?= $r['end_date'] ?></td>
                        <td><?= $r['actual_return_date'] ?? '—' ?></td>
                        <td>$<?= number_format($r['total_cost'], 2) ?></td>
                        <td><span class="badge badge-<?= $r['status'] ?>"><?= $r['status'] ?></span></td>
                        <td>
                            <?php if ($r['status'] === 'active'): ?>
                                <form method="POST" action="/rentals/<?= $r['id'] ?>/return" class="d-inline">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-sm btn-success" onclick="return confirm('¿Confirmar devolución?')">
                                        Devolver
                                    </button>
                                </form>
                                <form method="POST" action="/rentals/<?= $r['id'] ?>/cancel" class="d-inline">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Cancelar alquiler?')">
                                        Cancelar
                                    </button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
