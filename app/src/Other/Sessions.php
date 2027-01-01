<?php

namespace App\Other;

use App\Model\User;

class Sessions{
    public static function get(string $key)
    {
        return $_SESSION[$key] ?? null;
    }

    public static function set(string $key, $value): void
    {
        $_SESSION[$key] = $value;
    }

    public static function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public static function pop(string $key)
    {
        $value = $_SESSION[$key] ?? null;

        unset($_SESSION[$key]);

        return $value;
    }

    public static function setUser(User $user){
        $_SESSION['user_id'] = $user->id;
        $_SESSION['user_name'] = $user->name;
    }

    public static function getUser() : ?User{
        if(empty($_SESSION['user_id'])) return null;
        
        $user = new User;

        $user->id = $_SESSION['user_id'];
        $user->name = $_SESSION['user_name'];

        return $user;
    }

    public static function isUserSet() : bool{
        return !empty($_SESSION['user_id']);
    }

    public static function addTempError(string $error_message, $error_data){
        Sessions::set('temp_error', $error_message);
        Sessions::set('temp_error_data', $error_data);
    }

    public static function popTempError() : ?string{
        return Sessions::pop('temp_error');
    }

    public static function popTempData() : ?array{
        return Sessions::pop('temp_error_data');
    }

    public static function getCsrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public static function verifyCsrfToken(?string $token): bool
    {
        if (empty($_SESSION['csrf_token']) || !is_string($token)) {
            return false;
        }

        return hash_equals($_SESSION['csrf_token'], $token);
    }
}