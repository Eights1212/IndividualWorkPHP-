<?php

require_once __DIR__ . "/../vendor/autoload.php";

use Student\Indiv\Database;
use Student\Indiv\BookRepository;
use Student\Indiv\Auth;
use Student\Indiv\Csrf;

$auth = new Auth();
$auth->startSession();

//проверка администратора
if (!$auth->isAdmin()) {
    http_response_code(403);
    die("Доступ запрещён.");
}

//проверка метода запроса
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    die("Недопустимый метод запроса.");
}

//проверка CSRF-токена
$token = $_POST["csrf_token"] ?? "";

if (!Csrf::verifyToken($token)) {
    http_response_code(403);
    die("Ошибка проверки безопасности.");
}

//проверка идентификатора книги
$id = $_POST["id"] ?? "";

if (!ctype_digit((string) $id) || (int) $id < 1) {
    http_response_code(400);
    die("Некорректный идентификатор книги.");
}

//подключение к базе данных
$database = new Database();

$bookRepository = new BookRepository($database->getConnection());

//проверка существования книги
$book = $bookRepository->getBookById((int) $id);

if (!$book) {
    http_response_code(404);
    die("Книга не найдена.");
}

//удаление книги
$bookRepository->deleteBook((int) $id);

//перенаправление в каталог
header("Location: /catalog.php?deleted=1");
exit;