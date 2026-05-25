<?php

namespace App\Controllers\Web;

use App\Models\UserModel;
use CodeIgniter\Controller;

class WebAuthController extends Controller
{
    public function loginForm()
    {
        if (session()->get('user_id')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    public function login()
    {
        $email = $this->request->getPost('email');
        $pass  = $this->request->getPost('password');

        $model = new UserModel();
        $user  = $model->findByEmailWithPassword($email);

        if (!$user || !password_verify($pass, $user['password'])) {
            return redirect()->back()->with('error', 'Email o contraseña incorrectos.');
        }

        session()->set([
            'user_id'    => $user['id'],
            'user_name'  => $user['name'],
            'user_email' => $user['email'],
            'user_role'  => $user['role'],
        ]);

        return redirect()->to('/dashboard');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
