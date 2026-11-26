<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавление книги</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>

<header>
    <h1>Добавление книги</h1>

    <nav>
        <a href="/index.php">Главная</a>
        <a href="/catalog.php">Каталог</a>
        <a href="/logout.php">Выйти</a>
    </nav>
</header>

<main>
    <h2>Новая книга</h2>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <?php foreach ($errors as $error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form action="/add_book.php" method="POST">

        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($csrfToken) ?>">

        <label for="title">Название книги:</label>
        <input
            type="text"
            id="title"
            name="title"
            minlength="2"
            maxlength="150"
            value="<?= htmlspecialchars($old["title"] ?? "") ?>"
            required
        >

        <label for="author">Автор:</label>
        <input
            type="text"
            id="author"
            name="author"
            minlength="2"
            maxlength="100"
            value="<?= htmlspecialchars($old["author"] ?? "") ?>"
            required
        >

        <label for="genre_id">Жанр:</label>
        <select id="genre_id" name="genre_id" required>
            <option value="">Выберите жанр</option>

            <?php foreach ($genres as $genre): ?>
                <option
                    value="<?= $genre["id"] ?>"
                    <?= (string) ($old["genre_id"] ?? "") === (string) $genre["id"] ? "selected" : "" ?>
                >
                    <?= htmlspecialchars($genre["name"]) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="year">Год публикации:</label>
        <input
            type="number"
            id="year"
            name="year"
            min="1"
            max="<?= date("Y") ?>"
            value="<?= htmlspecialchars($old["year"] ?? "") ?>"
        >

        <label for="isbn">ISBN:</label>
        <input
            type="text"
            id="isbn"
            name="isbn"
            maxlength="20"
            value="<?= htmlspecialchars($old["isbn"] ?? "") ?>"
        >

        <label for="description">Описание:</label>
        <textarea
            id="description"
            name="description"
            maxlength="5000"
            rows="5"
        ><?= htmlspecialchars($old["description"] ?? "") ?></textarea>

        <button type="submit">Добавить книгу</button>

    </form>

    <p>
        <a href="/catalog.php">Вернуться в каталог</a>
    </p>
</main>

</body>
</html>