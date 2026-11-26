<?php

require_once __DIR__ . "/../vendor/autoload.php";

use Student\Indiv\Database;
use Student\Indiv\User;
use Student\Indiv\Auth;

$errors = [];
$old = [];

$auth = new Auth();
$auth->startSession();

//получение данных из формы
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $old["email"] = $email;

    //проверка заполнения полей
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Введите корректную электронную почту.";
    }

    if ($password === "") {
        $errors[] = "Введите пароль.";
    }

    //проверка пользователя в базе данных
    if (empty($errors)) {

        $database = new Database();
        $user = new User($database->getConnection());

        $userData = $user->login($email, $password);

        if ($userData) {

            $auth->login($userData);

            header("Location: /index.php");
            exit;

        } else {
            $errors[] = "Неверная электронная почта или пароль.";
        }
    }
}

//отображение страницы входа
require __DIR__ . "/../templates/login.php";