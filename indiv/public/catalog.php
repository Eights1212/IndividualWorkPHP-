<?php

require_once __DIR__ . "/../vendor/autoload.php";

use Student\Indiv\Database;
use Student\Indiv\BookRepository;
use Student\Indiv\Auth;

$database = new Database();

$bookRepository = new BookRepository($database->getConnection());

//получение жанров
$genres = $bookRepository->getAllGenres();

//получение критериев поиска
$filters = [
    "title" => trim($_GET["title"] ?? ""),
    "author" => trim($_GET["author"] ?? ""),
    "genre_id" => $_GET["genre_id"] ?? "",
    "year" => $_GET["year"] ?? ""
];

//проверка года
if ($filters["year"] !== "" &&
    (!ctype_digit((string) $filters["year"]) ||
    (int) $filters["year"] < 1 ||
    (int) $filters["year"] > (int) date("Y"))) {

    $filters["year"] = "";
}

//получение книг
$books = $bookRepository->searchBooks($filters);

//проверка авторизации
$auth = new Auth();
$auth->startSession();

require __DIR__ . "/../templates/catalog.php";