<?php

namespace App\Controllers\Auth;

use CodeIgniter\Controller;
use Myth\Auth\Config\Auth as AuthConfig;
use Myth\Auth\Models\LoginModel;
use CodeIgniter\HTTP\IncomingRequest;


class LoginController extends Controller
{
    protected $auth;
    protected $config;
    protected $session;

    public function __construct()
    {
        $this->auth = service('authentication');
        $this->config = config('Auth');
        $this->session = session();

        helper('auth'); // WAJIB, supaya fungsi in_groups() bisa dipakai
    }

    public function index()
    {
        // Jika sudah login, redirect langsung
        if ($this->auth->check()) {
            return $this->redirectByRole();
        }

        return view('auth/login'); // ganti dengan view login kamu
    }

    public function attempt()
    {
        $rules = [
            'login'    => 'required',
            'password' => 'required',
        ];

        if ($this->config->validFields === ['email']) {
            $rules['login'] .= '|valid_email';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $login    = $this->request->getPost('login');
        $password = $this->request->getPost('password');
        $remember = (bool) $this->request->getPost('remember');

        $type = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (!$this->auth->attempt([$type => $login, 'password' => $password], $remember)) {
            return redirect()->back()->withInput()->with('error', $this->auth->error() ?? lang('Auth.badAttempt'));
        }

        return $this->redirectByRole();
    }

    public function logout()
    {
        $this->auth->logout();
        return redirect()->to('/login');
    }
    protected function redirectByRole()
    {
        if (in_groups('admin')) {
            return redirect()->to('/dashboard')->with('message', 'Login sebagai Admin');
        } elseif (in_groups('user')) {
            return redirect()->to('/absensi')->with('message', 'Login sebagai User');
        } else {
            return redirect()->to('/')->with('message', 'Login Berhasil');
        }
    }
}
