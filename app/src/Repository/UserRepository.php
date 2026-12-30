<?php

namespace App\Repository;

use App\Model\User;
use App\Repository\Repository;
use PDO;

class UserRepository extends Repository
{
    public function getUserByEmail(string $email): ?User
    {
        $con = $this->connection->prepare("SELECT `id`, `email`, `password`, `name`, `role`, `registered_at` FROM `users` WHERE `email` = :email LIMIT 1;");
        $con->execute(['email' => $email]);

        $con->setFetchMode(PDO::FETCH_CLASS, User::class);

        $user = $con->fetch();

        return $user === false ? null : $user;
    }
}