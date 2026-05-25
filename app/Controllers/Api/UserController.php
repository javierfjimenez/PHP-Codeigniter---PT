<?php

namespace App\Controllers\Api;

use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class UserController extends ResourceController
{
    protected $format    = 'json';
    protected $modelName = UserModel::class;

    public function index(): ResponseInterface
    {
        $users = $this->model->select('id, name, email, role, created_at')->findAll();
        return $this->respond(['status' => 'success', 'data' => $users]);
    }

    public function show($id = null): ResponseInterface
    {
        $user = $this->model->select('id, name, email, role, created_at')->find($id);

        if (!$user) {
            return $this->respond(['status' => 'error', 'message' => 'Usuario no encontrado.'], 404);
        }

        return $this->respond(['status' => 'success', 'data' => $user]);
    }

    public function create(): ResponseInterface
    {
        $rules = [
            'name'     => 'required|min_length[2]|max_length[100]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'role'     => 'permit_empty|in_list[admin,client]',
        ];

        if (!$this->validate($rules)) {
            return $this->respond(['status' => 'error', 'errors' => $this->validator->getErrors()], 422);
        }

        $body = $this->request->getJSON(true);
        $id   = $this->model->insert([
            'name'     => $body['name'],
            'email'    => $body['email'],
            'password' => $body['password'],
            'role'     => $body['role'] ?? 'client',
        ]);

        if (!$id) {
            return $this->respond(['status' => 'error', 'message' => 'Error al crear usuario.'], 500);
        }

        $user = $this->model->select('id, name, email, role, created_at')->find($id);

        return $this->respondCreated(['status' => 'success', 'data' => $user]);
    }

    public function update($id = null): ResponseInterface
    {
        $user = $this->model->find($id);

        if (!$user) {
            return $this->respond(['status' => 'error', 'message' => 'Usuario no encontrado.'], 404);
        }

        $body  = $this->request->getJSON(true);
        $rules = [
            'name'  => 'permit_empty|min_length[2]|max_length[100]',
            'email' => "permit_empty|valid_email|is_unique[users.email,id,{$id}]",
            'role'  => 'permit_empty|in_list[admin,client]',
        ];

        if (isset($body['password'])) {
            $rules['password'] = 'required|min_length[6]';
        }

        if (!$this->validate($rules)) {
            return $this->respond(['status' => 'error', 'errors' => $this->validator->getErrors()], 422);
        }

        $data = array_filter([
            'name'     => $body['name'] ?? null,
            'email'    => $body['email'] ?? null,
            'role'     => $body['role'] ?? null,
            'password' => $body['password'] ?? null,
        ]);

        $this->model->update($id, $data);
        $updated = $this->model->select('id, name, email, role, created_at')->find($id);

        return $this->respond(['status' => 'success', 'data' => $updated]);
    }

    public function delete($id = null): ResponseInterface
    {
        $user = $this->model->find($id);

        if (!$user) {
            return $this->respond(['status' => 'error', 'message' => 'Usuario no encontrado.'], 404);
        }

        $this->model->delete($id);

        return $this->respondDeleted(['status' => 'success', 'message' => 'Usuario eliminado.']);
    }
}
