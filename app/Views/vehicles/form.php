<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><?= $vehicle ? 'Editar vehículo' : 'Nuevo vehículo' ?></h4>
    <a href="/vehicles" class="btn btn-outline-dark btn-sm">Volver</a>
</div>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
        <?php foreach (session()->getFlashdata('errors') as $e): ?>
            <li><?= esc($e) ?></li>
        <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="POST" action="<?= $vehicle ? "/vehicles/{$vehicle['id']}/update" : '/vehicles/store' ?>">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Marca *</label>
                    <input type="text" name="brand" class="form-control" required
                           value="<?= esc(old('brand', $vehicle['brand'] ?? '')) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Modelo *</label>
                    <input type="text" name="model" class="form-control" required
                           value="<?= esc(old('model', $vehicle['model'] ?? '')) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Año *</label>
                    <input type="number" name="year" class="form-control" required min="1900" max="<?= date('Y') + 1 ?>"
                           value="<?= old('year', $vehicle['year'] ?? date('Y')) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Matrícula *</label>
                    <input type="text" name="plate" class="form-control" required
                           value="<?= esc(old('plate', $vehicle['plate'] ?? '')) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Color</label>
                    <input type="text" name="color" class="form-control"
                           value="<?= esc(old('color', $vehicle['color'] ?? '')) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tarifa diaria ($) *</label>
                    <input type="number" name="daily_rate" class="form-control" required step="0.01" min="0"
                           value="<?= old('daily_rate', $vehicle['daily_rate'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Estado</label>
                    <select name="status" class="form-select">
                        <?php foreach (['available', 'rented', 'maintenance'] as $s): ?>
                            <option value="<?= $s ?>" <?= old('status', $vehicle['status'] ?? 'available') === $s ? 'selected' : '' ?>>
                                <?= $s ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Descripción</label>
                    <textarea name="description" class="form-control" rows="3"><?= esc(old('description', $vehicle['description'] ?? '')) ?></textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <?= $vehicle ? 'Guardar cambios' : 'Crear vehículo' ?>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
