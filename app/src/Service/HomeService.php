<?php

namespace App\Service;

use App\Other\Sessions;
use App\Repository\UserRepository;
use Exception;

class HomeService{
    private UserRepository $user_rep;

    public function __construct()
    {
        $user_rep = new UserRepository();
    }

    public function getHomeViewModel(){
        
    }
}