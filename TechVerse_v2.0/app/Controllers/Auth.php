<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function login()
    {
        $session = session();

        // Redirect if already authenticated
        if (is_logged_in()) {
            return redirect()->to($this->postLoginRedirect((string) $session->get('user_role')));
        }

        $error = $session->getFlashdata('flash_error');

        if ($this->request->is('post')) {
            $email = trim((string) $this->request->getPost('email'));
            $password = (string) $this->request->getPost('password');

            if (empty($email) || empty($password)) {
                $error = 'Please enter both your email address and password.';
            } else {
                $user = $this->userModel->findByEmail($email);

                if ($user && password_verify($password, $user['password_hash'])) {
                    // Prevent session fixation
                    $session->regenerate(true);

                    $session->set([
                        'is_logged_in' => true,
                        'user_id'      => $user['id'],
                        'user_name'    => $user['name'],
                        'user_email'   => $user['email'],
                        'user_role'    => $user['role'],
                    ]);

                    return redirect()->to($this->postLoginRedirect($user['role']));
                }

                $error = 'Invalid email address or password. Please try again.';
            }
        }

        $data = [
            'pageTitle' => 'TechVerse - Sign In',
            'bodyClass' => 'bg-light text-dark d-flex flex-column min-vh-100',
            'error'     => $error,
            'email'     => $this->request->getPost('email') ?? 'admin@techverse.io',
        ];

        return view('auth/login', $data);
    }

    public function register()
    {
        $session = session();
        if (is_logged_in()) {
            return redirect()->to('/');
        }

        $errors = [];
        $name = '';
        $email = '';

        if ($this->request->is('post')) {
            $name = trim((string) $this->request->getPost('name'));
            $email = trim((string) $this->request->getPost('email'));
            $password = (string) $this->request->getPost('password');

            if (strlen($name) < 2) {
                $errors[] = 'Name must be at least 2 characters.';
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Please enter a valid email address.';
            } elseif ($this->userModel->findByEmail($email)) {
                $errors[] = 'An account with this email already exists.';
            }
            if (strlen($password) < 6) {
                $errors[] = 'Password must be at least 6 characters.';
            }

            if (empty($errors)) {
                $userId = $this->userModel->insert([
                    'name'          => $name,
                    'email'         => $email,
                    'password_hash' => password_hash($password, PASSWORD_BCRYPT),
                    'role'          => 'reader',
                    'created_at'    => date('Y-m-d H:i:s'),
                ]);

                $session->regenerate(true);
                $session->set([
                    'is_logged_in' => true,
                    'user_id'      => $userId,
                    'user_name'    => $name,
                    'user_email'   => $email,
                    'user_role'    => 'reader',
                ]);

                $session->setFlashdata('flash_success', 'Welcome to TechVerse! Your reader account has been created.');
                return redirect()->to('/');
            }
        }

        return view('auth/register', [
            'pageTitle' => 'TechVerse - Create Reader Account',
            'bodyClass' => 'bg-light text-dark d-flex flex-column min-vh-100',
            'errors'    => $errors,
            'name'      => $name,
            'email'     => $email,
        ]);
    }

    public function logout()
    {
        $session = session();
        $session->destroy();

        return redirect()->to('/login.php');
    }

    private function postLoginRedirect(string $role): string
    {
        return in_array($role, ['admin', 'editor', 'reporter'], true) ? '/admin-articles.php' : '/';
    }
}
