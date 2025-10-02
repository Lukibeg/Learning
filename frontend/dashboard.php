<?php

use backend\SessionManager;

require_once '../backend/SessionManager.php';
require_once '../backend/helper.php';

$sessionManager = new SessionManager();

$name = $_SESSION['user'];
$role = $_SESSION['role'];
$isLogged = $_SESSION['isLogged'];

$sessionManager->checkSession();

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>

<body>

    <h1>Dashboard</h1>
    <p>Bem vindo, <?php echo $name; ?></p>

    <?php if(hasPermission($role, 'delete')): ?>
    <div class="ifAdmin">
        Você é administrador
    </div>
    <?php endif; ?>

</body>

</html>