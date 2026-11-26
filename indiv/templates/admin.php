<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Панель администратора</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>

<div class="container">

    <h1>Панель администратора</h1>

    <p>
        <a href="/index.php">Главная</a> |
        <a href="/catalog.php">Каталог</a> |
        <a href="/logout.php">Выйти</a>
    </p>

    <hr>

    <h2>Управление книгами</h2>

    <p>
        <a href="/add_book.php">Добавить новую книгу</a>
    </p>

    <table>
        <tr>
            <th>ID</th>
            <th>Название</th>
            <th>Автор</th>
            <th>Жанр</th>
            <th>Год</th>
            <th>Действия</th>
        </tr>

        <?php foreach ($books as $book): ?>
            <tr>
                <td><?= htmlspecialchars((string) $book["id"]) ?></td>
                <td><?= htmlspecialchars($book["title"]) ?></td>
                <td><?= htmlspecialchars($book["author"]) ?></td>
                <td><?= htmlspecialchars($book["genre"] ?? "Не указан") ?></td>
                <td><?= htmlspecialchars((string) ($book["publication_year"] ?? "")) ?></td>
                <td>
                    <a href="/book.php?id=<?= (int) $book["id"] ?>">Открыть</a>

                    <a href="/edit_book.php?id=<?= (int) $book["id"] ?>">Изменить</a>

                    <form action="/delete_book.php" method="POST"
                          onsubmit="return confirm('Удалить эту книгу?');">

                        <input type="hidden" name="id"
                               value="<?= (int) $book["id"] ?>">

                        <input type="hidden" name="csrf_token"
                               value="<?= htmlspecialchars($csrfToken) ?>">

                        <button type="submit">Удалить</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>

    </table>

    <hr>

    <h2>Создание администратора</h2>

    <?php if (!empty($success)): ?>
        <p style="color: green;">
            <?= htmlspecialchars($success) ?>
        </p>
    <?php endif; ?>

    <?php foreach ($errors as $error): ?>
        <p style="color: red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endforeach; ?>

    <form action="/admin.php" method="POST">

        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($csrfToken) ?>">

        <p>
            <label>Имя пользователя:</label><br>
            <input type="text" name="username" minlength="3"
                   maxlength="50" required>
        </p>

        <p>
            <label>Электронная почта:</label><br>
            <input type="email" name="email" maxlength="100" required>
        </p>

        <p>
            <label>Пароль:</label><br>
            <input type="password" name="password" minlength="8" required>
        </p>

        <button type="submit">Создать администратора</button>

    </form>

    <hr>

    <h2>Зарегистрированные пользователи</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Имя пользователя</th>
            <th>Электронная почта</th>
            <th>Роль</th>
        </tr>

        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= htmlspecialchars((string) $user["id"]) ?></td>
                <td><?= htmlspecialchars($user["username"]) ?></td>
                <td><?= htmlspecialchars($user["email"]) ?></td>
                <td><?= htmlspecialchars($user["role"]) ?></td>
            </tr>
        <?php endforeach; ?>

    </table>

</div>

</body>
</html>