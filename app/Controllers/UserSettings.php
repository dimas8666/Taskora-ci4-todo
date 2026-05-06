<?php

namespace App\Controllers;

use App\Models\UserModel;

class UserSettings extends BaseController
{
    public function update()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $userModel = new UserModel();
        $userId = session()->get('user_id');

        $password = $this->request->getPost('password');
        
        if (!empty($password)) {
            $userModel->update($userId, [
                'password' => password_hash($password, PASSWORD_DEFAULT)
            ]);
            session()->setFlashdata('settings_success', 'Kata sandi berhasil diperbarui.');
        }

        return redirect()->to('/dashboard');
    }
}
