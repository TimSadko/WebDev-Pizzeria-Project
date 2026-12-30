<?php

namespace App\Services;

use App\Other\Sessions;
use App\Repositories\UserRepository;
use Exception;

class UserService {
    private UserRepository $user_rep;

    public function __construct()
    {
        $this->user_rep = new UserRepository();
    }

    /**
     * Checks if the password is valid.
     * @param string $password password to check.
     * @return int return number, 0 - password is valid, 1 - password is empty, 2 - password is too short, 3 - password is too long.
     */
    public function isPasswordValid(string $password) : int {
        if(!isset($password) || empty(trim($password))) return 1;    

        if(strlen($password) < 8) return 2;

        if(strlen($password) > 256 ) return 3;

        return 0;
    }

    /**
     * Checks if the email is valid.
     * @param string $email email to check.
     * @return int return number, 0 - email is valid, 1 - email is empty, 2 - email is invalid.
     */
    public function isEmailValid(string $email) : int {
        if(!isset($email) || empty(trim($email))) return 1;    

        if(!filter_var($email, FILTER_VALIDATE_EMAIL)) return 2;

        return 0;
    }

    /**
     * Login user
     * @param string $email 
     * @param string $password
     * @return int return codes: 0 - user is successfuly logged in, 1 - email is empty, 2 - password is empty, 3 - no user with such email, 4 - passwords do not match.
     */
    public function loginUser(string $email, string $password) : int {
        if(empty(trim($email))) return 1;
        if(empty(trim($password))) return 2;

        $user = $this->user_rep->getUserByEmail($email);

        if($user == null) return 3;

        if(!password_verify($password, $user->password)) return 4;

        Sessions::setUser($user);

        return 0;
    }

    public function registerUser(string $email, string $password, string $name, array $profile_pic){
        
    }
}