<?php

namespace Student\Indiv;

//класс для защиты от CSRF-атак
class Csrf
{
    /**
     * Создание CSRF-токена.
     *
     * @return string Сгенерированный токен
     */
    public static function generateToken(): string
    {
        if (empty($_SESSION["csrf_token"])) {
            $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
        }

        return $_SESSION["csrf_token"];
    }

    /**
     * Проверка CSRF-токена.
     *
     * @param string $token Полученный токен
     * @return bool Результат проверки
     */
    public static function verifyToken(string $token): bool
    {
        if (empty($_SESSION["csrf_token"])) {
            return false;
        }

        return hash_equals($_SESSION["csrf_token"], $token);
    }
}