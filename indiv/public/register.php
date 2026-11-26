<?php

require_once __DIR__ . "/../vendor/autoload.php";

use Student\Indiv\Database;
use Student\Indiv\User;

$errors = [];
$old = [];

//получение данных из формы
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    $old["username"] = $username;
    $old["email"] = $email;

    //проверка имени пользователя
    if (mb_strlen($username) < 3 || mb_strlen($username) > 50) {
        $errors[] = "Имя пользователя должно содержать от 3 до 50 символов.";
    }

    //проверка электронной почты
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        $errors[] = "Введите корректную электронную почту.";
    }

    //проверка пароля
    if (strlen($password) < 8) {
        $errors[] = "Пароль должен содержать минимум 8 символов.";
    }

    //проверка повторного пароля
    if ($password !== $confirmPassword) {
        $errors[] = "Пароли не совпадают.";
    }

    //сохранение пользователя в базе данных
    if (empty($errors)) {

        try {
            $database = new Database();
            $user = new User($database->getConnection());

            $user->register($username, $email, $password);

            header("Location: /login.php?registered=1");
            exit;

        } catch (PDOException $e) {

            if ($e->getCode() === "23505") {
                $errors[] = "Пользователь с таким именем или почтой уже существует.";
            } else {
                $errors[] = "Не удалось выполнить регистрацию. Попробуйте позже.";
            }
        }
    }
}

//отображение страницы регистрации
require __DIR__ . "/../templates/register.php";