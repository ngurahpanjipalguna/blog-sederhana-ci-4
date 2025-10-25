<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    // Show login form
    public function login()
    {
        // If already logged in, redirect to blog
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/blog');
        }
        
        return view('auth/login');
    }

    // Process login
    public function attemptLogin()
    {
        $userModel = new UserModel();
        
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $userModel->verifyPassword($username, $password);

        if ($user) {
            // Set session
            session()->set([
                'user_id' => $user['id'],
                'username' => $user['username'],
                'email' => $user['email'],
                'role' => $user['role'],
                'isLoggedIn' => true,
            ]);

            return redirect()->to('/blog')->with('success', 'Selamat datang, ' . $user['username'] . '!');
        } else {
            return redirect()->back()->with('error', 'Username atau password salah!');
        }
    }

    // Logout
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/blog')->with('success', 'Berhasil logout!');
    }
}
