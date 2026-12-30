<?php
namespace App\Repository;

use PDO;

class Repository
{
    protected PDO $connection;

    public function __construct()
    {
        $connectionString = 'mysql:host=' . $_ENV['DB_HOST'] . ';dbname=' . $_ENV['DB_NAME'] . ';charset=utf8mb4';
        $this->connection = new PDO($connectionString, $_ENV['DB_USER'], $_ENV['DB_PASS']);
        $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function getConnection() : PDO
    {
        return $this->connection;
    }
}