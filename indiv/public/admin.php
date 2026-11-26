<?php

require_once __DIR__ . "/../vendor/autoload.php";

use Student\Indiv\Database;
use Student\Indiv\BookRepository;
use Student\Indiv\User;
use Student\Indiv\Auth;
use Student\Indiv\Csrf;

$auth = new Auth();
$auth->startSession();

//проверка роли администратора
if (!$auth->isAdmin()) {
    http_response_code(403);
    die("Доступ запрещён. Эта страница доступна только администраторам.");
}

$database = new Database();
$connection = $database->getConnection();

$bookRepository = new BookRepository($connection);
$userRepository = new User($connection);

$errors = [];
$success = "";

//получение CSRF-токена
$csrfToken = Csrf::generateToken();

//создание нового администратора
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $token = $_POST["csrf_token"] ?? "";

    if (!Csrf::verifyToken($token)) {
        $errors[] = "Ошибка проверки безопасности. Обновите страницу.";
    } else {

        $username = trim($_POST["username"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";

        if (strlen($username) < 3 || strlen($username) > 50) {
            $errors[] = "Имя должно содержать от 3 до 50 символов.";
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Введите правильный адрес электронной почты.";
        }

        if (strlen($email) > 100) {
            $errors[] = "Электронная почта слишком длинная.";
        }

        if (strlen($password) < 8) {
            $errors[] = "Пароль должен содержать минимум 8 символов.";
        }

        if (empty($errors)) {
            try {
                $userRepository->createAdmin($username, $email, $password);
                $success = "Новый администратор успешно создан.";
            } catch (PDOException $e) {
                if ($e->getCode() === "23505") {
                    $errors[] = "Пользователь с таким именем или электронной почтой уже существует.";
                } else {
                    $errors[] = "Произошла ошибка при создании администратора.";
                }
            }
        }
    }
}

//получение всех книг и пользователей
$books = $bookRepository->getAllBooks();
$users = $userRepository->getAllUsers();

//отображение административной панели
require __DIR__ . "/../templates/admin.php";