<?php

namespace App\Controllers\Api;

use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;
use Firebase\JWT\JWT;

class AuthController extends ResourceController
{
    protected $format = 'json';

    public function register(): ResponseInterface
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

        $model = new UserModel();
        $id = $model->insert([
            'name'     => $this->request->getJSON(true)['name'],
            'email'    => $this->request->getJSON(true)['email'],
            'password' => $this->request->getJSON(true)['password'],
            'role'     => $this->request->getJSON(true)['role'] ?? 'client',
        ]);

        if (!$id) {
            return $this->respond(['status' => 'error', 'message' => 'Error al registrar usuario.'], 500);
        }

        $user = $model->find($id);
        unset($user['password']);

        return $this->respondCreated(['status' => 'success', 'data' => $user]);
    }

    public function login(): ResponseInterface
    {
        $body  = $this->request->getJSON(true);
        $email = $body['email'] ?? '';
        $pass  = $body['password'] ?? '';

        if (empty($email) || empty($pass)) {
            return $this->respond(['status' => 'error', 'message' => 'Email y contraseña requeridos.'], 422);
        }

        $model = new UserModel();
        $user  = $model->findByEmailWithPassword($email);

        if (!$user || !password_verify($pass, $user['password'])) {
            return $this->respond(['status' => 'error', 'message' => 'Credenciales incorrectas.'], 401);
        }

        $payload = [
            'iss'   => base_url(),
            'iat'   => time(),
            'exp'   => time() + (int) getenv('JWT_EXPIRE'),
            'uid'   => $user['id'],
            'email' => $user['email'],
            'role'  => $user['role'],
        ];

        $token = JWT::encode($payload, getenv('JWT_SECRET'), 'HS256');

        return $this->respond([
            'status' => 'success',
            'token'  => $token,
            'user'   => [
                'id'    => $user['id'],
                'name'  => $user['name'],
                'email' => $user['email'],
                'role'  => $user['role'],
            ],
        ]);
    }

    public function me(): ResponseInterface
    {
        $tokenUser = $this->request->user;
        $model     = new UserModel();
        $user      = $model->find($tokenUser->uid);

        if (!$user) {
            return $this->respond(['status' => 'error', 'message' => 'Usuario no encontrado.'], 404);
        }

        unset($user['password']);

        return $this->respond(['status' => 'success', 'data' => $user]);
    }
}
