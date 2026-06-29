<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('user_id')) {
            return $this->redirectByRole();
        }
        return view('auth/login', ['title' => 'Login — Rally Club']);
    }

    public function loginProcess()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new UserModel();
        $user  = $model->findByEmail($this->request->getPost('email'));

        if (! $user || ! password_verify($this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Incorrect email or password.');
        }

        session()->set([
            'user_id' => $user['id_user'],
            'nama'    => $user['nama'],
            'email'   => $user['email'],
            'role'    => $user['role'],
            'logged_in' => true,
        ]);

        return $this->redirectByRole();
    }

    public function register()
    {
        if (session()->get('user_id')) {
            return $this->redirectByRole();
        }
        return view('auth/register', ['title' => 'Register — Rally Club']);
    }

    public function registerProcess()
    {
        $model = new UserModel();

        $rules = [
            'nama'     => 'required|min_length[2]|max_length[100]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'konfirmasi_password' => 'required|matches[password]',
            'no_telp'  => 'permit_empty|max_length[20]',
        ];

        $messages = [
            'email'    => ['is_unique' => 'This email is already registered.'],
            'konfirmasi_password' => ['matches' => 'Password confirmation does not match.'],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model->insert([
            'nama'     => $this->request->getPost('nama'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
            'no_telp'  => $this->request->getPost('no_telp'),
            'role'     => 'pemain',
        ]);

        return redirect()->to('/login')->with('success', 'Account created successfully! Please log in.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'You have been logged out.');
    }

    private function redirectByRole()
    {
        return session()->get('role') === 'admin'
            ? redirect()->to('/admin/dashboard')
            : redirect()->to('/courts');
    }
}
