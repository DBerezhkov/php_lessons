<?php

namespace App\Models;

/**
 * Простой класс User для примеров в уроках
 * Без использования базы данных - все данные статичные
 */
class User
{
    public $name;
    public $email;
    private $password;

    public function __construct($name = null, $email = null)
    {
        $this->name = $name;
        $this->email = $email;
    }

    public function showName()
    {
        return $this->name;
    }

    private function showPassword()
    {
        return $this->password;
    }

    public function getInfo()
    {
        return "Имя: {$this->name}, Email: {$this->email}";
    }
}
