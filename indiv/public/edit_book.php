<?php

require_once __DIR__ . "/../vendor/autoload.php";

use Student\Indiv\Database;
use Student\Indiv\BookRepository;
use Student\Indiv\Auth;
use Student\Indiv\Csrf;

$auth = new Auth();
$auth->startSession();

//проверка роли администратора
if (!$auth->isAdmin()) {
    http_response_code(403);
    die("Доступ запрещён. Только администратор может редактировать книги.");
}

//получение ID книги
$id = $_GET["id"] ?? 0;

//проверка ID
if (!ctype_digit((string) $id) || (int) $id < 1) {
    http_response_code(404);
    die("Книга не найдена.");
}

$database = new Database();

$bookRepository = new BookRepository($database->getConnection());

//получение книги
$book = $bookRepository->getBookById((int) $id);

if (!$book) {
    http_response_code(404);
    die("Книга не найдена.");
}

//получение жанров
$genres = $bookRepository->getAllGenres();

$errors = [];
$old = [];

//получение CSRF-токена
$csrfToken = Csrf::generateToken();

//обработка формы
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"] ?? "");
    $author = trim($_POST["author"] ?? "");
    $genreId = $_POST["genre_id"] ?? "";
    $year = trim($_POST["year"] ?? "");
    $isbn = trim($_POST["isbn"] ?? "");
    $description = trim($_POST["description"] ?? "");

    $old = [
        "title" => $title,
        "author" => $author,
        "genre_id" => $genreId,
        "year" => $year,
        "isbn" => $isbn,
        "description" => $description
    ];

    //проверка CSRF-токена
    $token = $_POST["csrf_token"] ?? "";

    if (!Csrf::verifyToken($token)) {
        $errors[] = "Ошибка проверки безопасности. Обновите страницу.";
    } else {

        //проверка названия
        if (mb_strlen($title) < 2 || mb_strlen($title) > 150) {
            $errors[] = "Название должно содержать от 2 до 150 символов.";
        }

        //проверка автора
        if (mb_strlen($author) < 2 || mb_strlen($author) > 100) {
            $errors[] = "Имя автора должно содержать от 2 до 100 символов.";
        }

        //проверка жанра
        $genreExists = false;

        foreach ($genres as $genre) {
            if ((string) $genre["id"] === (string) $genreId) {
                $genreExists = true;
                break;
            }
        }

        if (!$genreExists) {
            $errors[] = "Выберите корректный жанр.";
        }

        //проверка года
        if ($year !== "" &&
            (!ctype_digit($year) ||
            (int) $year < 1 ||
            (int) $year > (int) date("Y"))) {
            $errors[] = "Введите корректный год публикации.";
        }

        //проверка ISBN
        if ($isbn !== "" && mb_strlen($isbn) > 20) {
            $errors[] = "ISBN не должен превышать 20 символов.";
        }

        //проверка описания
        if (mb_strlen($description) > 5000) {
            $errors[] = "Описание не должно превышать 5000 символов.";
        }

        //сохранение изменений
        if (empty($errors)) {

            try {
                $bookRepository->updateBook((int) $id, [
                    "title" => $title,
                    "author" => $author,
                    "genre_id" => (int) $genreId,
                    "publication_year" => $year === "" ? null : (int) $year,
                    "isbn" => $isbn === "" ? null : $isbn,
                    "description" => $description === "" ? null : $description
                ]);

                header("Location: /book.php?id=" . $id . "&updated=1");
                exit;

            } catch (PDOException $e) {
                if ($e->getCode() === "23505") {
                    $errors[] = "Книга с таким ISBN уже существует.";
                } else {
                    $errors[] = "Не удалось изменить книгу.";
                }
            }
        }
    }

} else {
    //заполнение формы текущими данными книги
    $old = [
        "title" => $book["title"],
        "author" => $book["author"],
        "genre_id" => $book["genre_id"],
        "year" => $book["publication_year"],
        "isbn" => $book["isbn"],
        "description" => $book["description"]
    ];
}

require __DIR__ . "/../templates/edit_book.php";