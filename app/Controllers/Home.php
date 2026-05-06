<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('welcome_message', ['logged_in' => session()->get('logged_in')]);
    }
}
