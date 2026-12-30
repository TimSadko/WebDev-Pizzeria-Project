<?php

namespace App\Services;

use App\Other\Sessions;
use App\Repositories\UserRepository;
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