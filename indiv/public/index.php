<?php

require_once __DIR__ . "/../vendor/autoload.php";

use Student\Indiv\Database;
use Student\Indiv\BookRepository;
use Student\Indiv\Auth;

$database = new Database();

$bookRepository = new BookRepository($database->getConnection());

$booksCount = $bookRepository->getBooksCount();
$genresCount = $bookRepository->getGenresCount();
$latestBooks = $bookRepository->getLatestBooks();

$auth = new Auth();
$auth->startSession();

require __DIR__ . "/../templates/home.php";