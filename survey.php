<?php
// Обробляємо форму лише тоді, коли її надіслали методом POST.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Отримуємо дані форми та прибираємо зайві пробіли.
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $language = $_POST["language"] ?? "";
    $study = $_POST["study"] ?? "";
    $device = $_POST["device"] ?? "";

    // Перевіряємо обов'язкові поля та правильність email.
    if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Введіть ім’я та правильну електронну пошту.";
    } else {
        // Готуємо відповіді для збереження в текстовому файлі.
        $dateTime = date("Y-m-d_H-i-s");
        $displayDate = date("d.m.Y H:i:s");

        $content = "Дата та час: " . $displayDate . PHP_EOL;
        $content .= "Ім’я: " . $name . PHP_EOL;
        $content .= "Email: " . $email . PHP_EOL;
        $content .= "Улюблена мова програмування: " . $language . PHP_EOL;
        $content .= "Як навчаюся: " . $study . PHP_EOL;
        $content .= "Пристрій для навчання: " . $device . PHP_EOL;

        // Створюємо унікальний текстовий файл у папці survey.
        $fileName = __DIR__ . "/survey/answer_" . $dateTime . ".txt";
        if (file_put_contents($fileName, $content, LOCK_EX) !== false) {
            $success = "Дякуємо за відповіді!";
        } else {
            $error = "Не вдалося зберегти відповідь. Перевірте права доступу до папки survey.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Анкета студента</title>
    <style>
        body {
            margin: 0;
            padding: 30px 15px;
            font-family: Arial, sans-serif;
            background: #f1f2ff;
            color: #252545;
        }
        main {
            max-width: 620px;
            margin: auto;
            padding: 28px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 5px 20px #20205018;
        }
        h1 { text-align: center; color: #4545a8; }
        p { line-height: 1.5; }
        label { display: block; margin-top: 18px; font-weight: bold; }
        input, select {
            box-sizing: border-box;
            width: 100%;
            padding: 11px;
            margin-top: 7px;
            border: 1px solid #b8b8dd;
            border-radius: 8px;
            font-size: 16px;
        }
        button {
            width: 100%;
            margin-top: 24px;
            padding: 13px;
            border: 0;
            border-radius: 9px;
            background: #5555c8;
            color: white;
            font-size: 17px;
            cursor: pointer;
        }
        button:hover { background: #39399b; }
        .success { padding: 12px; background: #e4f8e9; border-radius: 8px; color: #17652b; }
        .error { padding: 12px; background: #ffe8e8; border-radius: 8px; color: #922; }
        .note { color: #65658a; font-size: 14px; }
    </style>
</head>
<body>
<main>
    <h1>Анкета студента 💻</h1>
    <p>Опитування про технології та навчання. Заповни поля й натисни «Надіслати відповіді».</p>

    <?php if (isset($success)): ?>
        <p class="success">
            <?= htmlspecialchars($success, ENT_QUOTES, "UTF-8") ?><br>
            Дата та час заповнення: <?= htmlspecialchars($displayDate, ENT_QUOTES, "UTF-8") ?>
        </p>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <p class="error"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="name">Твоє ім’я</label>
        <input id="name" name="name" type="text" required>

        <label for="email">Електронна пошта</label>
        <input id="email" name="email" type="email" required>

        <label for="language">Яка мова програмування тобі цікава?</label>
        <select id="language" name="language" required>
            <option value="">Обери відповідь</option>
            <option>Python</option>
            <option>JavaScript</option>
            <option>PHP</option>
            <option>C++</option>
            <option>Ще не визначився/визначилася</option>
        </select>

        <label for="study">Як тобі зручніше навчатися?</label>
        <select id="study" name="study" required>
            <option value="">Обери відповідь</option>
            <option>За відеоуроками</option>
            <option>За текстовими інструкціями</option>
            <option>На практиці</option>
            <option>У групі з іншими студентами</option>
        </select>

        <label for="device">Який пристрій використовуєш для навчання?</label>
        <select id="device" name="device" required>
            <option value="">Обери відповідь</option>
            <option>Ноутбук</option>
            <option>Настільний комп’ютер</option>
            <option>Планшет</option>
            <option>Телефон</option>
        </select>

        <button type="submit">Надіслати відповіді</button>
    </form>

    <p class="note">Дані анкети зберігаються у текстовому файлі в папці survey на сервері.</p>
</main>
</body>
</html>
