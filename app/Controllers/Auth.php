<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

class Auth extends BaseController
{
    public function register()
    {
        helper(['form']);

        if ($this->request->getMethod() !== 'POST') {
            return view('register');
        }

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        if (! \is_string($username) || ! \is_string($password)) {
            return redirect()->back()->with('error', 'Username dan kata sandi tidak valid.');
        }

        $username = mb_strtolower(trim($username));

        if (! preg_match('/\A[a-z0-9_.-]{3,30}\z/', $username)) {
            return redirect()->back()
                ->with('username', $username)
                ->with('error', 'Username harus 3–30 karakter dan hanya boleh berisi huruf, angka, titik, garis bawah, atau tanda hubung.');
        }

        if (\strlen($password) < 8 || \strlen($password) > 72) {
            return redirect()->back()
                ->with('username', $username)
                ->with('error', 'Kata sandi harus terdiri dari 8–72 karakter.');
        }

        $userModel = new UserModel();

        if ($userModel->where('username', $username)->first() !== null) {
            return redirect()->back()
                ->with('username', $username)
                ->with('error', 'Username sudah digunakan.');
        }

        try {
            $created = $userModel->insert([
                'username' => $username,
                'password' => password_hash($password, PASSWORD_DEFAULT),
            ]);
        } catch (DatabaseException $exception) {
            if ($userModel->where('username', $username)->first() !== null) {
                return redirect()->back()
                    ->with('username', $username)
                    ->with('error', 'Username sudah digunakan.');
            }

            throw $exception;
        }

        if ($created === false) {
            return redirect()->back()
                ->with('username', $username)
                ->with('error', 'Akun tidak dapat dibuat. Silakan coba kembali.');
        }

        return redirect()->to(base_url('login'))->with('success', 'Registrasi berhasil. Silakan login.');
    }

    public function login()
    {
        helper(['form']);
        $session = session();

        if ($session->get('logged_in') === true) {
            return redirect()->to(base_url('dashboard'));
        }

        if ($this->request->getMethod() !== 'POST') {
            return view('login');
        }

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        if (! \is_string($username) || ! \is_string($password)) {
            return redirect()->back()->with('error', 'Username atau kata sandi salah.');
        }

        $username = mb_strtolower(trim($username));
        $user     = (new UserModel())->where('username', $username)->first();

        if ($user === null || ! password_verify($password, $user['password'])) {
            return redirect()->back()
                ->with('username', $username)
                ->with('error', 'Username atau kata sandi salah.');
        }

        $session->regenerate(true);
        $session->set([
            'user_id'   => $user['id'],
            'username'  => $user['username'],
            'logged_in' => true,
        ]);

        return redirect()->to(base_url('dashboard'));
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(base_url('login'));
    }
}
