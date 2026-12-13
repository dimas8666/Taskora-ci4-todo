<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        return redirect()->to(
            session()->get('logged_in') === true ? base_url('dashboard') : base_url('login'),
        );
    }
}
