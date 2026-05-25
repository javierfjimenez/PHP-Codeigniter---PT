<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Nuevo alquiler</h4>
    <a href="/rentals" class="btn btn-outline-dark btn-sm">Volver</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="POST" action="/rentals/store">
            <?= csrf_field() ?>
            <div class="row g-3">
                <?php if (session()->get('user_role') === 'admin' && !empty($users)): ?>
                <div class="col-md-6">
                    <label class="form-label">Cliente *</label>
                    <select name="user_id" class="form-select" required>
                        <option value="">— Seleccionar cliente —</option>
                        <?php foreach ($users as $u): ?>
                            <option value="<?= $u['id'] ?>"><?= esc($u['name']) ?> (<?= esc($u['email']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>

                <div class="col-md-6">
                    <label class="form-label">Vehículo disponible *</label>
                    <select name="vehicle_id" class="form-select" required>
                        <option value="">— Seleccionar vehículo —</option>
                        <?php foreach ($vehicles as $v): ?>
                            <option value="<?= $v['id'] ?>"
                                <?= (string) ($preselected_vehicle ?? '') === (string) $v['id'] ? 'selected' : '' ?>>
                                <?= esc($v['brand'] . ' ' . $v['model']) ?> — <?= esc($v['plate']) ?> ($<?= number_format($v['daily_rate'], 2) ?>/día)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Fecha de inicio *</label>
                    <input type="date" name="start_date" class="form-control" required
                           min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Fecha de devolución *</label>
                    <input type="date" name="end_date" class="form-control" required
                           min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                           value="<?= date('Y-m-d', strtotime('+3 days')) ?>">
                </div>

                <div class="col-12">
                    <label class="form-label">Notas</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Observaciones opcionales..."></textarea>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-key me-1"></i>Crear alquiler
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
