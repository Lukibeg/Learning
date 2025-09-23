<?php

namespace backend;

use backend\SessionManager;
use backend\SessionInterface;

require_once 'SessionManager.php';

class LoginController
{
    private string $user = 'Luki';
    private string $passwordSet = '123456';
    private string $role = 'admin';
    private SessionInterface $sessionManager;

    public function __construct(SessionInterface $sessionManager)
    {
        $this->sessionManager = $sessionManager;
    }

    public function login($email, $password)
    {

        $email = isset($_POST['email']) ? $_POST['email'] : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';

        if (empty($email) || empty($password)) {
            header('Location: ../frontend/login.html?error=empty');
        }

        if ($email === $this->user && $password === $this->passwordSet) {
            $sessionManager = $this->sessionManager;
            $sessionManager->createSession($this->user, $this->role);
            header('Location: ../frontend/dashboard.php');
        } else {
            header('Location: ../frontend/login.html?error=invalid');
        }
    }
}

$loginController = new LoginController(new SessionManager());
$loginController->login($_POST['email'], $_POST['password']);
