<?php

require_once __DIR__ . "/../vendor/autoload.php";

use Student\Indiv\Database;
use Student\Indiv\BookRepository;
use Student\Indiv\Auth;
use Student\Indiv\Csrf;

$auth = new Auth();
$auth->startSession();

//проверка авторизации
if (!$auth->isLoggedIn()) {
    header("Location: /login.php");
    exit;
}

$database = new Database();

$bookRepository = new BookRepository($database->getConnection());

$genres = $bookRepository->getAllGenres();

$errors = [];
$old = [];

//получение CSRF-токена
$csrfToken = Csrf::generateToken();

//получение данных из формы
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    //проверка CSRF-токена
    $token = $_POST["csrf_token"] ?? "";

    if (!Csrf::verifyToken($token)) {
        $errors[] = "Ошибка проверки безопасности. Обновите страницу.";
    } else {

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

        //проверка года публикации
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

        //сохранение книги
        if (empty($errors)) {

            try {
                $bookRepository->addBook([
                    "title" => $title,
                    "author" => $author,
                    "genre_id" => (int) $genreId,
                    "publication_year" => $year === "" ? null : (int) $year,
                    "isbn" => $isbn === "" ? null : $isbn,
                    "description" => $description === "" ? null : $description,
                    "created_by" => $_SESSION["user_id"]
                ]);

                header("Location: /catalog.php?added=1");
                exit;

            } catch (PDOException $e) {
                if ($e->getCode() === "23505") {
                    $errors[] = "Книга с таким ISBN уже существует.";
                } else {
                    $errors[] = "Не удалось добавить книгу. Попробуйте позже.";
                }
            }
        }
    }
}

require __DIR__ . "/../templates/add_book.php";