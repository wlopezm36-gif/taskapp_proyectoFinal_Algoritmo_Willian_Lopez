<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use Myth\Auth\Models\UserModel;

class ProfileController extends BaseController
{
    public function index()
    {
        if (!logged_in()) {
            return redirect()->to('/login');
        }

        $userModel = new UserModel();
        $user = $userModel->find(user_id());

        $data = [
            'user' => $user,
            'title' => 'Mi Perfil - TaskApp'
        ];

        return view('profile/index', $data);
    }

    public function edit()
    {
        if (!logged_in()) {
            return redirect()->to('/login');
        }

        $userModel = new UserModel();
        $user = $userModel->find(user_id());

        $data = [
            'user' => $user,
            'title' => 'Editar Perfil - TaskApp'
        ];

        return view('profile/edit', $data);
    }

    public function update()
    {
        if (!logged_in()) {
            return redirect()->to('/login');
        }

        $userModel = new UserModel();
        $user = $userModel->find(user_id());

        $rules = [
            'username' => 'required|alpha_numeric_space|min_length[3]|max_length[30]',
            'email'    => 'required|valid_email',
        ];

        // Si el email cambió, verificar que no exista
        if ($this->request->getPost('email') !== $user->email) {
            $rules['email'] .= '|is_unique[users.email]';
        }

        // Si el username cambió, verificar que no exista
        if ($this->request->getPost('username') !== $user->username) {
            $rules['username'] .= '|is_unique[users.username]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
        ];

        // Si se proporciona una nueva contraseña
        if ($this->request->getPost('password')) {
            $data['password'] = $this->request->getPost('password');
            // Myth Auth automáticamente hasheará la contraseña
        }

        if (!$userModel->update(user_id(), $data)) {
            return redirect()->back()->withInput()->with('errors', $userModel->errors());
        }

        // Actualizar datos en sesión
        $session = session();
        $session->set([
            'username' => $data['username'],
            'email'    => $data['email']
        ]);

        return redirect()->to('/profile')->with('success', 'Perfil actualizado correctamente');
    }
}