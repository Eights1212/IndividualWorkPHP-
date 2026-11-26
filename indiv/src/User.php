<?php

namespace Student\Indiv;

use PDO;

//класс для работы с пользователями
class User
{
    private PDO $connection;

    //получение подключения к базе данных
    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }

    /**
     * Регистрация нового пользователя.
     *
     * @param string $username Имя пользователя
     * @param string $email Электронная почта
     * @param string $password Пароль
     * @return bool Результат регистрации
     */
    public function register(string $username, string $email, string $password): bool
    {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (username, email, password)
                VALUES (:username, :email, :password)";

        $statement = $this->connection->prepare($sql);

        return $statement->execute([
            "username" => $username,
            "email" => $email,
            "password" => $hashedPassword
        ]);
    }

    /**
     * Поиск пользователя и проверка пароля.
     *
     * @param string $email Электронная почта
     * @param string $password Пароль
     * @return array|false Данные пользователя или false
     */
    public function login(string $email, string $password): array|false
    {
        $sql = "SELECT * FROM users WHERE email = :email";

        $statement = $this->connection->prepare($sql);
        $statement->execute([
            "email" => $email
        ]);

        $user = $statement->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user["password"])) {
            return $user;
        }

        return false;
    }

    /**
     * Получение списка всех пользователей.
     *
     * @return array Список пользователей
     */
    public function getAllUsers(): array
    {
        $sql = "SELECT id, username, email, role FROM users ORDER BY id";

        $statement = $this->connection->query($sql);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Создание нового администратора.
     *
     * @param string $username Имя администратора
     * @param string $email Электронная почта
     * @param string $password Пароль
     * @return bool Результат создания
     */
    public function createAdmin(string $username, string $email, string $password): bool
    {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (username, email, password, role)
                VALUES (:username, :email, :password, 'admin')";

        $statement = $this->connection->prepare($sql);

        return $statement->execute([
            "username" => $username,
            "email" => $email,
            "password" => $hashedPassword
        ]);
    }
}