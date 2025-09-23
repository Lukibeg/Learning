<?php

class Database
{
    public static function connect()
    {

        $host = 'none';
        $dbname = 'bancoparatestes';
        $user = 'luki';
        $password = '88964302lL@';

        try {
            $connection = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
            return $connection;
        } catch (PDOException $e) {
            return "Não foi possível se conectar ao banco de dados: " . $e->getMessage();
        }
    }
}

print_r($connect = Database::connect());
