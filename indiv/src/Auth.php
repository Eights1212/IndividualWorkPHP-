<?php

namespace Student\Indiv;

//класс для управления авторизацией пользователей
class Auth
{
    /**
     * Запуск пользовательской сессии.
     *
     * @return void
     */
    public function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Сохранение данных пользователя в сессии.
     *
     * @param array $user Данные пользователя
     * @return void
     */
    public function login(array $user): void
    {
        session_regenerate_id(true);

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];
        $_SESSION["role"] = $user["role"];
    }

    /**
     * Проверка авторизации пользователя.
     *
     * @return bool Результат проверки
     */
    public function isLoggedIn(): bool
    {
        return isset($_SESSION["user_id"]);
    }

    /**
     * Проверка роли администратора.
     *
     * @return bool Результат проверки
     */
    public function isAdmin(): bool
    {
        return isset($_SESSION["role"]) && $_SESSION["role"] === "admin";
    }

    /**
     * Завершение пользовательской сессии.
     *
     * @return void
     */
    public function logout(): void
    {
        $_SESSION = [];

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }
}