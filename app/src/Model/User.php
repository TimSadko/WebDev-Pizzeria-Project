<?php

namespace App\Model;

use DateTime;
use App\Enum\UserRole;

class User{
    public int $id;
    public string $email;
    public string $password;
    public string $name;
    public UserRole $role;
    public DateTime $registration_date;

    function __set($name, $value) {
        if($name === "registered_at") {
            $this->registration_date = new DateTime($value);
        }
        else if($name === "role"){
            $this->role = UserRole::from($value);
        }
    }
}