<?php
namespace App\Repository;

use App\Config\DBConfig;
use PDO;

class Repository
{
    protected PDO $connection;

    public function __construct()
    {
        $this->connection = new PDO(DBConfig::connString(), DBConfig::user(), DBConfig::password());
        $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function getConnection() : PDO
    {
        return $this->connection;
    }
}