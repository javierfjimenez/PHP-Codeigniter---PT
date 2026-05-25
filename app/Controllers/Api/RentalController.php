<?php

namespace App\Controllers\Api;

use App\Models\RentalModel;
use App\Models\VehicleModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class RentalController extends ResourceController
{
    protected $format    = 'json';
    protected $modelName = RentalModel::class;

    public function index(): ResponseInterface
    {
        $tokenUser = $this->request->user;
        $userId    = $tokenUser->role === 'admin' ? null : (int) $tokenUser->uid;

        $rentals = $this->model->getWithDetails($userId);

        return $this->respond(['status' => 'success', 'data' => $rentals]);
    }

    public function show($id = null): ResponseInterface
    {
        $tokenUser = $this->request->user;

        $rental = $this->model->find($id);

        if (!$rental) {
            return $this->respond(['status' => 'error', 'message' => 'Alquiler no encontrado.'], 404);
        }

        if ($tokenUser->role !== 'admin' && (int) $rental['user_id'] !== (int) $tokenUser->uid) {
            return $this->respond(['status' => 'error', 'message' => 'Acceso denegado.'], 403);
        }

        return $this->respond(['status' => 'success', 'data' => $rental]);
    }

    public function create(): ResponseInterface
    {
        $tokenUser = $this->request->user;
        $body      = $this->request->getJSON(true);

        $rules = [
            'vehicle_id' => 'required|integer',
            'start_date' => 'required|valid_date[Y-m-d]',
            'end_date'   => 'required|valid_date[Y-m-d]',
        ];

        if (!$this->validate($rules)) {
            return $this->respond(['status' => 'error', 'errors' => $this->validator->getErrors()], 422);
        }

        if ($body['start_date'] >= $body['end_date']) {
            return $this->respond(['status' => 'error', 'message' => 'La fecha de fin debe ser posterior a la de inicio.'], 422);
        }

        $vehicleModel = new VehicleModel();
        $vehicle      = $vehicleModel->find($body['vehicle_id']);

        if (!$vehicle) {
            return $this->respond(['status' => 'error', 'message' => 'Vehículo no encontrado.'], 404);
        }

        if ($vehicle['status'] !== 'available') {
            return $this->respond([
                'status'  => 'error',
                'message' => "El vehículo no está disponible (estado actual: {$vehicle['status']}).",
            ], 409);
        }

        $userId = $tokenUser->role === 'admin' && isset($body['user_id'])
            ? (int) $body['user_id']
            : (int) $tokenUser->uid;

        $totalCost = $this->model->calculateCost($body['start_date'], $body['end_date'], $vehicle['daily_rate']);

        $rentalId = $this->model->insert([
            'user_id'    => $userId,
            'vehicle_id' => $body['vehicle_id'],
            'start_date' => $body['start_date'],
            'end_date'   => $body['end_date'],
            'status'     => 'active',
            'total_cost' => $totalCost,
            'notes'      => $body['notes'] ?? null,
        ]);

        if (!$rentalId) {
            return $this->respond(['status' => 'error', 'message' => 'Error al crear el alquiler.'], 500);
        }

        $vehicleModel->setStatus($body['vehicle_id'], 'rented');

        return $this->respondCreated(['status' => 'success', 'data' => $this->model->find($rentalId)]);
    }

    public function returnVehicle(int $id): ResponseInterface
    {
        $tokenUser = $this->request->user;
        $rental    = $this->model->find($id);

        if (!$rental) {
            return $this->respond(['status' => 'error', 'message' => 'Alquiler no encontrado.'], 404);
        }

        if ($rental['status'] !== 'active') {
            return $this->respond(['status' => 'error', 'message' => 'Este alquiler no está activo.'], 409);
        }

        if ($tokenUser->role !== 'admin' && (int) $rental['user_id'] !== (int) $tokenUser->uid) {
            return $this->respond(['status' => 'error', 'message' => 'Acceso denegado.'], 403);
        }

        $returnDate = date('Y-m-d');

        $this->model->update($id, [
            'status'             => 'completed',
            'actual_return_date' => $returnDate,
        ]);

        $vehicleModel = new VehicleModel();
        $vehicleModel->setStatus($rental['vehicle_id'], 'available');

        return $this->respond([
            'status'  => 'success',
            'message' => 'Vehículo devuelto correctamente.',
            'data'    => $this->model->find($id),
        ]);
    }

    public function cancel(int $id): ResponseInterface
    {
        $tokenUser = $this->request->user;
        $rental    = $this->model->find($id);

        if (!$rental) {
            return $this->respond(['status' => 'error', 'message' => 'Alquiler no encontrado.'], 404);
        }

        if ($rental['status'] !== 'active') {
            return $this->respond(['status' => 'error', 'message' => 'Solo se pueden cancelar alquileres activos.'], 409);
        }

        if ($tokenUser->role !== 'admin' && (int) $rental['user_id'] !== (int) $tokenUser->uid) {
            return $this->respond(['status' => 'error', 'message' => 'Acceso denegado.'], 403);
        }

        $this->model->update($id, ['status' => 'cancelled']);

        $vehicleModel = new VehicleModel();
        $vehicleModel->setStatus($rental['vehicle_id'], 'available');

        return $this->respond([
            'status'  => 'success',
            'message' => 'Alquiler cancelado.',
            'data'    => $this->model->find($id),
        ]);
    }
}
