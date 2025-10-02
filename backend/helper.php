<?php

/* Funções para controlar a sessão do usuário 


*/

$roleAndPermissions = ['admin' => ['create', 'read', 'update', 'delete'], 'user' => ['read']];

function hasPermission($role, $permission) {
    global $roleAndPermissions;
    if(isset($roleAndPermissions[$role])){
        return in_array($permission, $roleAndPermissions[$role]);
    }
}
