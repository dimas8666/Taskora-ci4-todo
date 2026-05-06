<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function register()
    {
        helper(['form']);
        $userModel = new UserModel();

        if ($this->request->getMethod(true) === 'POST') {
            $username = trim($this->request->getPost('username'));
            $password = $this->request->getPost('password');

            if ($username === '' || $password === '') {
                return redirect()->back()->withInput()->with('error', 'Username dan password wajib diisi.');
            }

            $existingUser = $userModel->where('username', $username)->first();

            if ($existingUser) {
                return redirect()->back()->withInput()->with('error', 'Username sudah digunakan.');
            }

            $userModel->insert([
                'username' => $username,
                'password' => password_hash($password, PASSWORD_DEFAULT),
            ]);

            return redirect()->to(base_url('login'))->with('success', 'Registrasi berhasil. Silakan login.');
        }

        return view('register');
    }

    public function login()
    {
        helper(['form']);
        $session = session();
        $userModel = new UserModel();

        if ($session->get('logged_in')) {
            return redirect()->to(base_url('dashboard'));
        }

        if ($this->request->getMethod(true) === 'POST') {
            $username = trim($this->request->getPost('username'));
            $password = $this->request->getPost('password');

            if ($username === '' || $password === '') {
                return redirect()->back()->withInput()->with('error', 'Username dan password wajib diisi.');
            }

            $user = $userModel->where('username', $username)->first();

            if (!$user) {
                return redirect()->back()->withInput()->with('error', 'User tidak ditemukan.');
            }

            if (!password_verify($password, $user['password'])) {
                return redirect()->back()->withInput()->with('error', 'Password salah.');
            }

            $session->regenerate();

            $session->set([
                'user_id'   => $user['id'],
                'username'  => $user['username'],
                'logged_in' => true,
            ]);

            return redirect()->to(base_url('dashboard'));
        }

        return view('login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('login'));
    }
}