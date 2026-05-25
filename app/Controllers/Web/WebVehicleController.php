<?php

namespace App\Controllers\Web;

use App\Models\RentalModel;
use App\Models\VehicleModel;
use CodeIgniter\Controller;

class WebVehicleController extends Controller
{
    public function index()
    {
        $model    = new VehicleModel();
        $status   = $this->request->getGet('status');
        $vehicles = $status
            ? $model->where('status', $status)->findAll()
            : $model->findAll();

        return view('vehicles/index', ['vehicles' => $vehicles, 'filter' => $status]);
    }

    public function show(int $id)
    {
        $model   = new VehicleModel();
        $vehicle = $model->find($id);

        if (!$vehicle) {
            return redirect()->to('/vehicles')->with('error', 'Vehículo no encontrado.');
        }

        $rentalModel   = new RentalModel();
        $rentalHistory = $rentalModel->getWithDetails(null);
        $rentalHistory = array_filter($rentalHistory, fn($r) => (int) $r['vehicle_id'] === $id);

        return view('vehicles/show', ['vehicle' => $vehicle, 'history' => array_values($rentalHistory)]);
    }

    public function create()
    {
        return view('vehicles/form', ['vehicle' => null]);
    }

    public function store()
    {
        $model = new VehicleModel();
        $data  = [
            'brand'       => $this->request->getPost('brand'),
            'model'       => $this->request->getPost('model'),
            'year'        => $this->request->getPost('year'),
            'plate'       => strtoupper($this->request->getPost('plate')),
            'color'       => $this->request->getPost('color'),
            'daily_rate'  => $this->request->getPost('daily_rate'),
            'status'      => $this->request->getPost('status') ?: 'available',
            'description' => $this->request->getPost('description'),
        ];

        if (!$model->save($data)) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        return redirect()->to('/vehicles')->with('success', 'Vehículo creado correctamente.');
    }

    public function edit(int $id)
    {
        $model   = new VehicleModel();
        $vehicle = $model->find($id);

        if (!$vehicle) {
            return redirect()->to('/vehicles')->with('error', 'Vehículo no encontrado.');
        }

        return view('vehicles/form', ['vehicle' => $vehicle]);
    }

    public function update(int $id)
    {
        $model   = new VehicleModel();
        $vehicle = $model->find($id);

        if (!$vehicle) {
            return redirect()->to('/vehicles')->with('error', 'Vehículo no encontrado.');
        }

        $newPlate = $this->request->getPost('plate') ? strtoupper($this->request->getPost('plate')) : null;

        if ($newPlate && $newPlate !== $vehicle['plate']) {
            if ($model->where('plate', $newPlate)->where('id !=', $id)->first()) {
                return redirect()->back()->withInput()->with('errors', ['plate' => 'La matrícula ya está registrada.']);
            }
        }

        $data = array_filter([
            'brand'       => $this->request->getPost('brand'),
            'model'       => $this->request->getPost('model'),
            'year'        => $this->request->getPost('year'),
            'plate'       => $newPlate,
            'color'       => $this->request->getPost('color'),
            'daily_rate'  => $this->request->getPost('daily_rate'),
            'status'      => $this->request->getPost('status'),
            'description' => $this->request->getPost('description'),
        ]);

        if (!$model->skipValidation(true)->update($id, $data)) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        return redirect()->to("/vehicles/{$id}")->with('success', 'Vehículo actualizado.');
    }

    public function delete(int $id)
    {
        $model   = new VehicleModel();
        $vehicle = $model->find($id);

        if (!$vehicle) {
            return redirect()->to('/vehicles')->with('error', 'Vehículo no encontrado.');
        }

        if ($vehicle['status'] === 'rented') {
            return redirect()->to('/vehicles')->with('error', 'No se puede eliminar un vehículo alquilado.');
        }

        $model->delete($id);

        return redirect()->to('/vehicles')->with('success', 'Vehículo eliminado.');
    }
}
