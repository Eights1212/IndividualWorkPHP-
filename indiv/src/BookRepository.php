<?php

namespace Student\Indiv;

use PDO;

//класс для получения книг из базы данных
class BookRepository
{
    private PDO $connection;

    //получение подключения к базе данных
    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }

    /**
     * Получение общего количества книг.
     *
     * @return int Количество книг
     */
    public function getBooksCount(): int
    {
        $sql = "SELECT COUNT(*) FROM books";

        return (int) $this->connection->query($sql)->fetchColumn();
    }

    /**
     * Получение общего количества жанров.
     *
     * @return int Количество жанров
     */
    public function getGenresCount(): int
    {
        $sql = "SELECT COUNT(*) FROM genres";

        return (int) $this->connection->query($sql)->fetchColumn();
    }

    /**
     * Получение последних добавленных книг.
     *
     * @return array Список последних книг
     */
    public function getLatestBooks(): array
    {
        $sql = "SELECT books.*, genres.name AS genre
                FROM books
                LEFT JOIN genres ON books.genre_id = genres.id
                ORDER BY books.created_at DESC
                LIMIT 5";

        return $this->connection->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
        /**
     * Получение всех жанров.
     *
     * @return array Список жанров
     */
    public function getAllGenres(): array
    {
        $sql = "SELECT * FROM genres ORDER BY name";

        return $this->connection->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Поиск книг по заданным критериям.
     *
     * @param array $filters Критерии поиска
     * @return array Найденные книги
     */
    public function searchBooks(array $filters): array
    {
        $sql = "SELECT books.*, genres.name AS genre
                FROM books
                LEFT JOIN genres ON books.genre_id = genres.id
                WHERE 1=1";

        $params = [];

        if (!empty($filters["title"])) {
            $sql .= " AND books.title ILIKE :title";
            $params["title"] = "%" . $filters["title"] . "%";
        }

        if (!empty($filters["author"])) {
            $sql .= " AND books.author ILIKE :author";
            $params["author"] = "%" . $filters["author"] . "%";
        }

        if (!empty($filters["genre_id"])) {
            $sql .= " AND books.genre_id = :genre_id";
            $params["genre_id"] = $filters["genre_id"];
        }

        if (!empty($filters["year"])) {
            $sql .= " AND books.publication_year = :year";
            $params["year"] = $filters["year"];
        }

        $sql .= " ORDER BY books.title";

        $statement = $this->connection->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
        /**
     * Получение книги по её идентификатору.
     *
     * @param int $id Идентификатор книги
     * @return array|false Данные книги или false
     */
    public function getBookById(int $id): array|false
    {
        $sql = "SELECT books.*, genres.name AS genre
                FROM books
                LEFT JOIN genres ON books.genre_id = genres.id
                WHERE books.id = :id";

        $statement = $this->connection->prepare($sql);

        $statement->execute([
            "id" => $id
        ]);

        return $statement->fetch(PDO::FETCH_ASSOC);
    }
        /**
     * Добавление новой книги в базу данных.
     *
     * @param array $book Данные новой книги
     * @return bool Результат добавления
     */
    public function addBook(array $book): bool
    {
        $sql = "INSERT INTO books
                (title, author, genre_id, publication_year, isbn, description, created_by)
                VALUES
                (:title, :author, :genre_id, :publication_year, :isbn, :description, :created_by)";

        $statement = $this->connection->prepare($sql);

        return $statement->execute([
            "title" => $book["title"],
            "author" => $book["author"],
            "genre_id" => $book["genre_id"],
            "publication_year" => $book["publication_year"],
            "isbn" => $book["isbn"],
            "description" => $book["description"],
            "created_by" => $book["created_by"]
        ]);
    }
        /**
     * Редактирование существующей книги.
     *
     * @param int $id Идентификатор книги
     * @param array $book Новые данные книги
     * @return bool Результат редактирования
     */
    public function updateBook(int $id, array $book): bool
    {
        $sql = "UPDATE books
                SET title = :title,
                    author = :author,
                    genre_id = :genre_id,
                    publication_year = :publication_year,
                    isbn = :isbn,
                    description = :description
                WHERE id = :id";

        $statement = $this->connection->prepare($sql);

        return $statement->execute([
            "title" => $book["title"],
            "author" => $book["author"],
            "genre_id" => $book["genre_id"],
            "publication_year" => $book["publication_year"],
            "isbn" => $book["isbn"],
            "description" => $book["description"],
            "id" => $id
        ]);
    }

    /**
     * Удаление книги из базы данных.
     *
     * @param int $id Идентификатор книги
     * @return bool Результат удаления
     */
    public function deleteBook(int $id): bool
    {
        $sql = "DELETE FROM books WHERE id = :id";

        $statement = $this->connection->prepare($sql);

        return $statement->execute([
            "id" => $id
        ]);
    }

    /**
     * Получение всех книг для административной панели.
     *
     * @return array Список всех книг
     */
    public function getAllBooks(): array
    {
        $sql = "SELECT books.*, genres.name AS genre
                FROM books
                LEFT JOIN genres ON books.genre_id = genres.id
                ORDER BY books.id DESC";

        $statement = $this->connection->query($sql);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
}