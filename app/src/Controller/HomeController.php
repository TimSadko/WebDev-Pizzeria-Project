<?php

namespace App\Controller;

use App\Exception\LoginException;
use App\Exception\ValidationException;
use App\Other\Sessions;
use App\Service\HomeService;
use App\Service\UserService;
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
        $error = Sessions::popTempError();
        $error_data = Sessions::popTempData();

        require __DIR__ . '/../../views/home.php';
        exit;
    }

    public function login()
    {
        $error = Sessions::popTempError();
        $error_data = Sessions::popTempData();

        if(Sessions::isUserSet()){
            header('Location: /');
            exit;
        }
        else{
            require __DIR__ . '/../../views/user/login.php';
        }
    }

    public function loginUser(){
        if (!Sessions::verifyCsrfToken($_POST['csrf_token'] ?? null)) {
            $this->accessRestricted();       
        }

        try{
            $this->user_service->loginUser($_POST['email'] ?? '', $_POST['password'] ?? '');
            
            header('Location: /');
            exit;
        }
        catch(ValidationException $ex){
            Sessions::addTempError($ex->getMessage(), $ex->getErrors());
        }
        catch(LoginException $ex){
            Sessions::addTempError($ex->getMessage(), $ex->getData());
        }
        catch(Exception $ex){
            Sessions::addTempError("Something went wrong, try again later." . $ex->getMessage(), null);
        }

        header('Location: /login');
        exit;
    }

    public function register()
    {
        $error = Sessions::popTempError();
        $error_data = Sessions::popTempData();

        require __DIR__ . '/../../views/user/register.php';
    }

    public function registerUser()
    {
        require __DIR__ . '/../../views/user/register.php';
    }

    public function accessRestricted()
    {
        http_response_code(403);

        require __DIR__ . '/../../views/errors/access-restricted.php';

        exit;
    }
}
