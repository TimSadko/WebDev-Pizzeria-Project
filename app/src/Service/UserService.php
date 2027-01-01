<?php

namespace App\Service;

use App\Exception\LoginException;
use App\Exception\ValidationException;
use App\Other\Sessions;
use App\Repository\UserRepository;
use Exception;

class UserService {
    private UserRepository $user_rep;

    public function __construct()
    {
        $this->user_rep = new UserRepository();
    }

    /**
     * Validates password.
     * @param string $password password to check.
     * @return ?string returns null if password is valid. Returns descripion string of why it is not valid.  
     */
    public function validatePassword(string $password) : ?string {
        if(empty($password) || empty(trim($password))) return "Password is empty. Enter a valid password.";    

        if(mb_strlen($password) < 8) return "Password is too short. Minimum password length is 8 characters.";

        if(mb_strlen($password) > 128 ) return "Password is too long. Maximum password length is 128 characters.";

        return null;
    }

    /**
     * Validates email.
     * @param string $email email to check.
     * @return ?string returns null if email is valid. Returns descripion string of why it is not valid.  
     */
    public function validateEmail(string $email) : ?string {
        if(empty($email) || empty(trim($email))) return "Email is empty. Enter a valid email.";   
    
        if(mb_strlen($email) > 254 ) return "Email is too long. Maximum email length is 254 characters.";

        if(!filter_var(strtolower($email), FILTER_VALIDATE_EMAIL)) return "Email is invalid. Enter a valid email.";     

        return null;
    }

    /**
     * Validates name.
     * @param string $name name to check.
     * @return ?string returns null if name is valid. Returns descripion string of why it is not valid.  
     */
    public function validateName(string $name) : ?string {
        if(empty($name) || empty(trim($name))) return "Name is empty. Enter a valid name.";   
    
        if(mb_strlen($name) > 255 ) return "Name is too long. Maximum name length is 255 characters.";

        return null;
    }

    /**
     * Login user
     * @param string $email 
     * @param string $password
     */
    public function loginUser(string $email, string $password) {
        $errors = [];

        if($er = $this->validateEmail($email)){
            $errors[] = $er;
        }

        if($er = $this->validatePassword($password)){
            $errors[] = $er;
        }

        if(!empty($errors)){
            throw new ValidationException($errors);
        }

        $user = $this->user_rep->getUserByEmail($email);

        if($user === null || !password_verify($password, $user->password)){
            throw new LoginException("Incorrect email or password.");
        }

        Sessions::setUser($user);
    }

    public function registerUser(string $email, string $password, string $name, array $profile_pic){
        
    }
}