<?php

namespace App\Controllers;

class RoleRedirect extends BaseController
{
    public function index()
    {
        if (in_groups('admin')) {
            return redirect()->to('/admin/dashboard');
        } elseif (in_groups('user')) {
            return redirect()->to('/user/dashboard');
        } else {
            return redirect()->to('/');
        }
    }
}
