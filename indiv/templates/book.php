<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($book["title"]) ?> — Онлайн-библиотека</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>

    <header>
        <h1>Онлайн-библиотека</h1>

        <nav>
            <a href="/index.php">Главная</a>
            <a href="/catalog.php">Каталог</a>
        </nav>
    </header>

    <main>

        <h2><?= htmlspecialchars($book["title"]) ?></h2>

        <?php if ($auth->isAdmin()): ?>

            <p>
                <a href="/edit_book.php?id=<?= (int) $book["id"] ?>">
                    Редактировать книгу
                </a>
            </p>

            <form action="/delete_book.php" method="POST"
                  onsubmit="return confirm('Вы действительно хотите удалить эту книгу?');">

                <input
                    type="hidden"
                    name="id"
                    value="<?= (int) $book["id"] ?>"
                >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars(\Student\Indiv\Csrf::generateToken()) ?>"
                >

                <button type="submit">Удалить книгу</button>

            </form>

        <?php endif; ?>

        <p>
            <strong>Автор:</strong>
            <?= htmlspecialchars($book["author"]) ?>
        </p>

        <p>
            <strong>Жанр:</strong>
            <?= htmlspecialchars($book["genre"] ?? "Не указан") ?>
        </p>

        <p>
            <strong>Год издания:</strong>
            <?= htmlspecialchars((string) ($book["publication_year"] ?? "Не указан")) ?>
        </p>

        <p>
            <strong>ISBN:</strong>
            <?= htmlspecialchars($book["isbn"] ?? "Не указан") ?>
        </p>

        <p>
            <strong>Описание:</strong>
            <?= nl2br(htmlspecialchars($book["description"] ?? "Описание отсутствует")) ?>
        </p>

        <p>
            <strong>Количество просмотров:</strong>
            <?= (int) $book["views_count"] + 1 ?>
        </p>

        <a href="/catalog.php">Вернуться в каталог</a>

    </main>

</body>
</html>