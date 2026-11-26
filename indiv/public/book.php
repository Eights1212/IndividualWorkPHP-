<?php

require_once __DIR__ . "/../vendor/autoload.php";

use Student\Indiv\Database;
use Student\Indiv\BookRepository;
use Student\Indiv\Auth;

$database = new Database();

$bookRepository = new BookRepository($database->getConnection());

//получение идентификатора книги
$id = $_GET["id"] ?? 0;

//проверка идентификатора
if (!ctype_digit((string) $id) || (int) $id < 1) {
    http_response_code(404);
    die("Книга не найдена.");
}

//получение книги
$book = $bookRepository->getBookById((int) $id);

//проверка существования книги
if (!$book) {
    http_response_code(404);
    die("Книга не найдена.");
}

//увеличение количества просмотров
$sql = "UPDATE books SET views_count = views_count + 1 WHERE id = :id";

$statement = $database->getConnection()->prepare($sql);

$statement->execute([
    "id" => $id
]);

$auth = new Auth();
$auth->startSession();

require __DIR__ . "/../templates/book.php";