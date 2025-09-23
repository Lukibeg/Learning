<?php
/*
O que a SessionManager deve fazer?
- Inicia uma sessão
- Criar uma sessão para o usuário
- Verificar se o usuário está logado
- SessionManager não precisa saber se o usuário tem permissão para acessar a página
*/

namespace backend;

class SessionManager implements SessionInterface
{

    public function __construct()
    {
        session_start();
    }
    public function createSession($user, $role)
    {
    
        $_SESSION['user'] = $user;
        $_SESSION['role'] = $role;
        $_SESSION['isLogged'] = true;
    }

    public function checkSession(): bool
    {
        if (!isset($_SESSION['user']) || $_SESSION['isLogged'] !== true) {
            header('Location: ../frontend/login.html');
        }
        return true;
    }

    public function destroySession()
    {
        session_destroy();
    }
}
