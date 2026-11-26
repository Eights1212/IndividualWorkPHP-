<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">  
    <title>Вход — Онлайн-библиотека</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>

    <h1>Вход в аккаунт</h1>

    <?php if (isset($_GET["registered"])): ?>
        <p>Регистрация прошла успешно! Теперь войдите в аккаунт.</p>
    <?php endif; ?>

    <form action="/login.php" method="POST">

        <label>Электронная почта:</label>
        <input
            type="email"
            name="email"
            value="<?= htmlspecialchars($old["email"] ?? "") ?>"
            required
        >

        <label>Пароль:</label>
        <input
            type="password"
            name="password"
            required
        >

        <?php if (!empty($errors)): ?>
            <div class="errors">
                <?php foreach ($errors as $error): ?>
                    <p><?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <button type="submit">Войти</button>

    </form>

    <p>Нет аккаунта? <a href="/register.php">Зарегистрироваться</a></p>

</body>
</html>