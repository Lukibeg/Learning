<?php

namespace backend;
interface SessionInterface
{
    public function createSession($user, $role);
    public function checkSession();
    public function destroySession();
}
