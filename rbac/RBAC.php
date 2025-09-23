<?php

namespace rbac;


function roles()
{
    return [
        'admin' => ['create', 'read', 'update', 'delete'],
        'user' => ['read'],
    ];
}

function hasPermission($userRole, $permission)
{
    $roles = roles();
    if (isset($roles[$userRole])) {
        return in_array($permission, $roles[$userRole]);
    }
    return false;
}
