<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Онлайн-библиотека</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>

    <header>
        <h1>Онлайн-библиотека</h1>

        <nav>
            <a href="/index.php">Главная</a>
            <a href="/catalog.php">Каталог</a>

            <?php if ($auth->isLoggedIn()): ?>
                <span>Привет, <?= htmlspecialchars($_SESSION["username"]) ?>!</span>
                
                <?php if ($auth->isAdmin()): ?>
                    <a href="/admin.php">Панель администратора</a>
                    <?php endif; ?>

                <a href="/logout.php">Выйти</a>
            <?php else: ?>
                <a href="/login.php">Войти</a>
                <a href="/register.php">Регистрация</a>
            <?php endif; ?>
        </nav>
    </header>

    <main>

        <h2>Добро пожаловать в онлайн-библиотеку!</h2>

        <p>Здесь вы можете находить интересные книги и знакомиться с новыми авторами.</p>

        <section>
            <h2>Статистика библиотеки</h2>

            <p>Всего книг: <?= $booksCount ?></p>
            <p>Всего жанров: <?= $genresCount ?></p>
        </section>

        <section>
            <h2>Последние добавленные книги</h2>

            <?php if (empty($latestBooks)): ?>

                <p>Пока книг нет.</p>

            <?php else: ?>

                <?php foreach ($latestBooks as $book): ?>

                    <article>
                        <h3><?= htmlspecialchars($book["title"]) ?></h3>

                        <p>Автор: <?= htmlspecialchars($book["author"]) ?></p>

                        <p>Жанр: <?= htmlspecialchars($book["genre"] ?? "Не указан") ?></p>

                    </article>

                <?php endforeach; ?>

            <?php endif; ?>

        </section>

    </main>

</body>
</html>