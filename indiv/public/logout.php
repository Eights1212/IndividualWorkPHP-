<?php

require_once __DIR__ . "/../vendor/autoload.php";

use Student\Indiv\Auth;

//создание объекта авторизации
$auth = new Auth();

//запуск сессии
$auth->startSession();

//выход из аккаунта
$auth->logout();

//перенаправление на главную страницу
header("Location: /index.php");
exit;
