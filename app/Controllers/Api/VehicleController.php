<?php

namespace App\Controllers\Api;

use App\Models\VehicleModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class VehicleController extends ResourceController
{
    protected $format    = 'json';
    protected $modelName = VehicleModel::class;

    public function index(): ResponseInterface
    {
        $status = $this->request->getGet('status');

        $builder = $this->model;

        if ($status && in_array($status, ['available', 'rented', 'maintenance'])) {
            $builder = $builder->where('status', $status);
        }

        $vehicles = $builder->findAll();

        return $this->respond(['status' => 'success', 'data' => $vehicles]);
    }

    public function show($id = null): ResponseInterface
    {
        $vehicle = $this->model->find($id);

        if (!$vehicle) {
            return $this->respond(['status' => 'error', 'message' => 'Vehículo no encontrado.'], 404);
        }

        return $this->respond(['status' => 'success', 'data' => $vehicle]);
    }

    public function create(): ResponseInterface
    {
        $body  = $this->request->getJSON(true);
        $rules = [
            'brand'      => 'required|max_length[80]',
            'model'      => 'required|max_length[80]',
            'year'       => 'required|integer|greater_than[1900]',
            'plate'      => 'required|max_length[20]|is_unique[vehicles.plate]',
            'daily_rate' => 'required|decimal|greater_than[0]',
            'color'      => 'permit_empty|max_length[40]',
            'status'     => 'permit_empty|in_list[available,rented,maintenance]',
        ];

        if (!$this->validate($rules)) {
            return $this->respond(['status' => 'error', 'errors' => $this->validator->getErrors()], 422);
        }

        $id = $this->model->insert([
            'brand'       => $body['brand'],
            'model'       => $body['model'],
            'year'        => $body['year'],
            'plate'       => strtoupper($body['plate']),
            'color'       => $body['color'] ?? null,
            'daily_rate'  => $body['daily_rate'],
            'status'      => $body['status'] ?? 'available',
            'description' => $body['description'] ?? null,
        ]);

        if (!$id) {
            return $this->respond(['status' => 'error', 'message' => 'Error al crear vehículo.'], 500);
        }

        return $this->respondCreated(['status' => 'success', 'data' => $this->model->find($id)]);
    }

    public function update($id = null): ResponseInterface
    {
        $vehicle = $this->model->find($id);

        if (!$vehicle) {
            return $this->respond(['status' => 'error', 'message' => 'Vehículo no encontrado.'], 404);
        }

        $body  = $this->request->getJSON(true);
        $rules = [
            'brand'      => 'permit_empty|max_length[80]',
            'model'      => 'permit_empty|max_length[80]',
            'year'       => 'permit_empty|integer|greater_than[1900]',
            'plate'      => "permit_empty|max_length[20]|is_unique[vehicles.plate,id,{$id}]",
            'daily_rate' => 'permit_empty|decimal|greater_than[0]',
            'color'      => 'permit_empty|max_length[40]',
            'status'     => 'permit_empty|in_list[available,rented,maintenance]',
        ];

        if (!$this->validate($rules)) {
            return $this->respond(['status' => 'error', 'errors' => $this->validator->getErrors()], 422);
        }

        $allowed = ['brand', 'model', 'year', 'plate', 'color', 'daily_rate', 'status', 'description'];
        $data    = array_filter(
            array_intersect_key($body, array_flip($allowed)),
            fn($v) => $v !== null
        );

        if (isset($data['plate'])) {
            $data['plate'] = strtoupper($data['plate']);
        }

        $this->model->update($id, $data);

        return $this->respond(['status' => 'success', 'data' => $this->model->find($id)]);
    }

    public function delete($id = null): ResponseInterface
    {
        $vehicle = $this->model->find($id);

        if (!$vehicle) {
            return $this->respond(['status' => 'error', 'message' => 'Vehículo no encontrado.'], 404);
        }

        if ($vehicle['status'] === 'rented') {
            return $this->respond(['status' => 'error', 'message' => 'No se puede eliminar un vehículo actualmente alquilado.'], 409);
        }

        $this->model->delete($id);

        return $this->respondDeleted(['status' => 'success', 'message' => 'Vehículo eliminado.']);
    }
}
