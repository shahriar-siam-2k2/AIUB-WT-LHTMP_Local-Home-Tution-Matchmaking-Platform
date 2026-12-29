<?php

class AuthController
{
    private User $users;

    public function __construct(User $users)
    {
        $this->users = $users;
    }

    public function login(): void
    {
        if (isset($_SESSION['user'])) {
            header('Location: index.php?action=index');
            exit;
        }

        $errors = [];
        $login = $_COOKIE['remember_user'] ?? '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $login = trim($_POST['login'] ?? '');
            $password = $_POST['password'] ?? '';
            $errors = $this->validate($login, $password);

            if (!$errors) {
                $user = $this->users->findByLogin($login);

                if (!$user || !password_verify($password, $user['password'])) {
                    $errors['form'] = 'Invalid email/phone number or password. Please try again.';
                } elseif ($user['status'] !== 'Active') {
                    $errors['form'] = 'You cannot log in. Your account status is: ' . $user['status'] . '.';
                } else {
                    if (isset($_POST['remember'])) {
                        setcookie('remember_user', $login, time() + 86400 * 7, '/');
                    } else {
                        setcookie('remember_user', '', time() - 3600, '/');
                    }

                    session_regenerate_id(true);
                    $_SESSION['user'] = $this->users->find((int) $user['id']);
                    header('Location: index.php?action=index');
                    exit;
                }
            }
        }

        require __DIR__ . '/../views/auth/login.php';
    }

    public function logout(): void
    {
        session_unset();
        session_destroy();
        header('Location: index.php?action=login&success=logout');
        exit;
    }

    private function validate(string $login, string $password): array
    {
        $errors = [];

        if ($login === '') {
            $errors['login'] = 'Enter email or phone number.';
        } elseif (preg_match('/^[0-9]+$/', $login) && strlen($login) !== 11) {
            $errors['login'] = 'Phone number must be 11 digits and contain only numbers.';
        } elseif (!preg_match('/^[0-9]+$/', $login) && !filter_var($login, FILTER_VALIDATE_EMAIL)) {
            $errors['login'] = 'Enter a valid email address.';
        }

        if ($password === '') {
            $errors['password'] = 'Enter password.';
        }

        return $errors;
    }
}
