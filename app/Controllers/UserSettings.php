<?php

namespace App\Controllers;

use App\Models\UserModel;

class UserSettings extends BaseController
{
    public function update()
    {
        $currentPassword = $this->request->getPost('current_password');
        $password        = $this->request->getPost('password');
        $confirmPassword = $this->request->getPost('password_confirm');

        if (! is_string($currentPassword) || ! is_string($password) || ! is_string($confirmPassword)) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Data kata sandi tidak valid.');
        }

        if (strlen($password) < 8 || strlen($password) > 72) {
            return redirect()->to(base_url('dashboard'))
                ->with('error', 'Kata sandi baru harus terdiri dari 8–72 karakter.');
        }

        if (! hash_equals($password, $confirmPassword)) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Konfirmasi kata sandi tidak cocok.');
        }

        $userModel = new UserModel();
        $user       = $userModel->find((int) session()->get('user_id'));

        if ($user === null || ! password_verify($currentPassword, $user['password'])) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Kata sandi saat ini salah.');
        }

        if (! $userModel->update($user['id'], ['password' => password_hash($password, PASSWORD_DEFAULT)])) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Kata sandi tidak dapat diperbarui.');
        }

        return redirect()->to(base_url('dashboard'))->with('settings_success', 'Kata sandi berhasil diperbarui.');
    }
}
