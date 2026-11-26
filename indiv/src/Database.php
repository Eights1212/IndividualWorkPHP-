<?php

namespace Student\Indiv;

use PDO;
use PDOException;

//класс для подключения к базе данных
class Database
{
    private PDO $connection;

    //создание подключения к PostgreSQL
    public function __construct()
    {
        $config = require __DIR__ . "/../config/database.php";

        try {
            $this->connection = new PDO(
                "pgsql:host=" . $config["host"] .
                ";port=" . $config["port"] .
                ";dbname=" . $config["dbname"],
                $config["user"],
                $config["password"]
            );

            $this->connection->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

        } catch (PDOException $e) {
            die("Ошибка подключения к базе данных: " . $e->getMessage());
        }
    }

    //получение подключения
    public function getConnection(): PDO
    {
        return $this->connection;
    }
}