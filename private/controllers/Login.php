<?php

class Login extends Controller
{

    public function index()
    {
        $this->view('auth/login');
    }

    public function login()
    {
        $user = new User();

        $email    = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $this->view('auth/login', [
                'error' => 'Email and password are required'
            ]);
            return;
        }

        $rows = $user->where('email', $email);

        if (!$rows) {
            $this->view('auth/login', [
                'error' => 'User not found'
            ]);
            return;
        }

        $row = $rows[0];

        if (!password_verify($password, $row->password)) {
            $this->view('auth/login', [
                'error' => 'Invalid credentials'
            ]);
            return;
        }

        // STORE USER IN SESSION
        $_SESSION['user'] = [
            'id'    => $row->id,
            'email' => $row->email,
            'role'  => $row->role
        ];

        redirect('dashboard');
        die;
    }

    public function logout()
    {
        // Remove user from session
        unset($_SESSION['user']);

        // Optional: destroy whole session
        // session_destroy();

        redirect('auth');
    }
}
