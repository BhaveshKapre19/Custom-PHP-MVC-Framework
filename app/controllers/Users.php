<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class Users extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function register(): void
    {
        if (isLoggedIn()) {
            redirect('Admin');
        }

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $this->requirePostWithCsrf();

            $data = [
                'name' => trim((string) ($_POST['name'] ?? '')),
                'email' => trim((string) ($_POST['email'] ?? '')),
                'password' => (string) ($_POST['password'] ?? ''),
                'confirm_password' => (string) ($_POST['confirm_password'] ?? ''),
                'name_error' => '',
                'password_error' => '',
                'email_error' => '',
                'confirm_password_error' => '',
            ];

            if ($data['email'] === '' || filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {
                $data['email_error'] = 'Please enter a valid email address.';
            } elseif ($this->userModel->findUserByEmail($data['email'])) {
                $data['email_error'] = 'An account with this email already exists.';
            }

            if ($data['name'] === '') {
                $data['name_error'] = 'Please enter your name.';
            }

            if ($data['password'] === '') {
                $data['password_error'] = 'Please enter a password.';
            } elseif (strlen($data['password']) < 8) {
                $data['password_error'] = 'Password must be at least 8 characters.';
            }

            if ($data['confirm_password'] === '') {
                $data['confirm_password_error'] = 'Please confirm your password.';
            } elseif ($data['confirm_password'] !== $data['password']) {
                $data['confirm_password_error'] = 'Passwords do not match.';
            }

            if (
                $data['email_error'] === '' &&
                $data['name_error'] === '' &&
                $data['password_error'] === '' &&
                $data['confirm_password_error'] === ''
            ) {
                $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);

                if ($this->userModel->register($data)) {
                    flash('register_success', 'Account created! You can now log in.');
                    redirect('users/login');
                }

                flash('register_error', 'Registration failed. Please try again.', 'alert alert-danger');
            }

            $this->view('register', $data);
            return;
        }

        $this->view('register', [
            'name' => '',
            'email' => '',
            'password' => '',
            'confirm_password' => '',
            'name_error' => '',
            'password_error' => '',
            'email_error' => '',
            'confirm_password_error' => '',
        ]);
    }

    public function login(): void
    {
        if (isLoggedIn()) {
            redirect('Admin');
        }

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $this->requirePostWithCsrf();

            $data = [
                'email' => trim((string) ($_POST['email'] ?? '')),
                'password' => (string) ($_POST['password'] ?? ''),
                'password_error' => '',
                'email_error' => '',
            ];

            if ($data['email'] === '' || filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {
                $data['email_error'] = 'Please enter a valid email address.';
            }

            if ($data['password'] === '') {
                $data['password_error'] = 'Please enter your password.';
            }

            if ($data['email_error'] === '' && $data['password_error'] === '') {
                $loggedInUser = $this->userModel->login($data['email'], $data['password']);
                if ($loggedInUser !== false) {
                    if ((int) $loggedInUser->status !== 1) {
                        $data['email_error'] = 'Your account is inactive. Please contact an administrator.';
                        $this->view('login', $data);
                        return;
                    }

                    loginUser($loggedInUser);
                    $role = strtolower((string) $loggedInUser->user_role);
                    redirect(in_array($role, ['admin', 'author'], true) ? 'Admin' : 'Home');
                }

                $data['password_error'] = 'Invalid email or password.';
            }

            $this->view('login', $data);
            return;
        }

        $this->view('login', [
            'email' => '',
            'password' => '',
            'password_error' => '',
            'email_error' => '',
        ]);
    }

    public function logout(): never
    {
        logoutUser();
        redirect('users/login');
    }
}
