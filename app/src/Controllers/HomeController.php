<?php

namespace App\Controllers;

use App\Models\Exceptions\LoginException;
use App\Other\Sessions;
use App\Services\HomeService;
use App\Services\UserService;
use Exception;

class HomeController
{
    private HomeService $service;
    private UserService $user_service;

    public function __construct()
    {
        $this->service = new HomeService();
        $this->user_service = new UserService();
    }

    public function index()
    {
        require __DIR__ . '/../Views/home.php';
    }

    public function login()
    {
        $error_message = Sessions::popTempError();

        require __DIR__ . '/../Views/user/login.php';
    }

    public function loginUser(){
        try{
            $this->verifyPassword($_POST['password']);
            $this->verifyEmail($_POST['email']);

            $this->logUserIn($_POST['email'], $_POST['password']);
            
            require __DIR__ . '/../Views/home.php'; 
            return;
        }
        catch(LoginException $ex){
            Sessions::addTempError($ex->getMessage());
        }
        catch(Exception $ex){
            Sessions::addTempError("Something went wrong, try again later.");
        }

        header("Location: /login");
    }

    /**
     * Verifies password. If the password is bad, throws LoginException. If it is ok, returns void.
     * @param mixed $password
     * @throws LoginException 
     * @return void
     */
    private function verifyPassword(?string $password){
        $exit_code = $this->user_service->isPasswordValid($password);

        if($exit_code != 0){
            
            switch($exit_code){
                case 1: 
                    throw new LoginException("Password is empty. Enter a valid password.");
                case 2: 
                    throw new LoginException("Password too short. Minimum password length is 8 characters.");
                case 3: 
                    throw new LoginException("Password too long. Maximum password length is 256 characters.");
            }
        }
    }

    /**
     * Verifies email. If the email is bad, throws LoginException. If it is ok, returns void.
     * @param mixed $email
     * @throws LoginException 
     * @return void
     */
    private function verifyEmail(?string $email){
        $exit_code = $this->user_service->isEmailValid($email);

        if($exit_code != 0){
            switch($exit_code){
                case 1: 
                    throw new LoginException("Email is empty. Enter a valid email.");
                case 2: 
                    throw new LoginException("Email is invalid. Enter a valid email.");
            }
        }
    }

    /**
     * logs user in. If login fails, throws LoginException. If it was succesfull, returns void.
     * @param mixed $email
     * @param mixed $password
     * @throws LoginException 
     * @return void
     */
    private function logUserIn(?string $email, ?string $password){
        $exit_code = $this->user_service->loginUser($email, $password);

        if($exit_code != 0){
            switch($exit_code){
                case 1: 
                    throw new LoginException("Email is empty. Enter a valid email.");
                case 2: 
                    throw new LoginException("Password is empty. Enter a valid password.");
                case 3: 
                case 4: 
                    throw new LoginException("Wrong password. Check if the password is correct.");
            }
        }
    }
}
