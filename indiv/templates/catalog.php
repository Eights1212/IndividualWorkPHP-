<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Каталог — Онлайн-библиотека</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>

    <header>
        <h1>Каталог книг</h1>
        <?php if (isset($_GET["added"])): ?>
    <p class="success">
        Книга успешно добавлена!
    </p>
    <?php endif; ?>
        <?php if ($auth->isLoggedIn()): ?>
    <p>
        <a href="/add_book.php">Добавить книгу</a>
    </p>
    <?php endif; ?>
        <nav>
            <a href="/index.php">Главная</a>
            <a href="/catalog.php">Каталог</a>

            <?php if ($auth->isLoggedIn()): ?>
                <span>Привет, <?= htmlspecialchars($_SESSION["username"]) ?>!</span>
                <a href="/logout.php">Выйти</a>
            <?php else: ?>
                <a href="/login.php">Войти</a>
                <a href="/register.php">Регистрация</a>
            <?php endif; ?>
        </nav>
    </header>

    <main>

        <h2>Поиск книг</h2>

        <form action="/catalog.php" method="GET">

            <label>Название книги:</label>
            <input
                type="text"
                name="title"
                value="<?= htmlspecialchars($filters["title"]) ?>"
            >

            <label>Автор:</label>
            <input
                type="text"
                name="author"
                value="<?= htmlspecialchars($filters["author"]) ?>"
            >

            <label>Жанр:</label>
            <select name="genre_id">
                <option value="">Все жанры</option>

                <?php foreach ($genres as $genre): ?>
                    <option
                        value="<?= $genre["id"] ?>"
                        <?= $filters["genre_id"] == $genre["id"] ? "selected" : "" ?>
                    >
                        <?= htmlspecialchars($genre["name"]) ?>
                    </option>
                <?php endforeach; ?>

            </select>

            <label>Год издания:</label>
            <input
                type="number"
                name="year"
                min="1"
                max="<?= date("Y") ?>"
                value="<?= htmlspecialchars($filters["year"]) ?>"
            >

            <button type="submit">Найти книги</button>

            <a href="/catalog.php">Сбросить поиск</a>

        </form>

        <h2>Результаты поиска</h2>

        <?php if (empty($books)): ?>

            <p>Книги не найдены.</p>

        <?php else: ?>

            <?php foreach ($books as $book): ?>

                <article>
                    <h3><?= htmlspecialchars($book["title"]) ?></h3>

                    <p>Автор: <?= htmlspecialchars($book["author"]) ?></p>

                    <p>Жанр: <?= htmlspecialchars($book["genre"] ?? "Не указан") ?></p>

                    <p>Год издания: <?= htmlspecialchars((string) ($book["publication_year"] ?? "Не указан")) ?></p>

                    <a href="/book.php?id=<?= (int) $book["id"] ?>">Подробнее</a>
                </article>

            <?php endforeach; ?>

        <?php endif; ?>

    </main>

</body>
</html>