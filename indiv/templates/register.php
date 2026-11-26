<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация — Онлайн-библиотека</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>

    <h1>Регистрация</h1>

    <form action="/register.php" method="POST">

        <label>Имя пользователя:</label>
        <input
            type="text"
            name="username"
            value="<?= htmlspecialchars($old["username"] ?? "") ?>"
            minlength="3"
            maxlength="50"
            required
        >

        <label>Электронная почта:</label>
        <input
            type="email"
            name="email"
            value="<?= htmlspecialchars($old["email"] ?? "") ?>"
            maxlength="100"
            required
        >

        <label>Пароль:</label>
        <input
            type="password"
            name="password"
            minlength="8"
            required
        >

        <label>Повторите пароль:</label>
        <input
            type="password"
            name="confirm_password"
            minlength="8"
            required
        >

        <?php if (!empty($errors)): ?>
            <div class="errors">
                <?php foreach ($errors as $error): ?>
                    <p><?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <button type="submit">Зарегистрироваться</button>

    </form>

    <p>Уже есть аккаунт? <a href="/login.php">Войти</a></p>

</body>
</html>