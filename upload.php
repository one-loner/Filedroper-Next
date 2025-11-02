<?php
session_start();

// Массив токенов
$valid_tokens = ['ваш_токен_1', 'ваш_токен_2', 'ваш_токен_3'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input_token = $_POST['token'] ?? '';

    // Проверка на наличие токена в массиве
    if (!in_array($input_token, $valid_tokens)) {
        die('Неверный токен.');
    }

    if (isset($_FILES['file'])) {
        $file = $_FILES['file'];
        $random_name = bin2hex(random_bytes(10));
        $upload_dir = 'uploads/' . $random_name;

        if (!mkdir($upload_dir, 0755, true)) {
            die('Не удалось создать директорию.');
        }

        move_uploaded_file($file['tmp_name'], $upload_dir . '/' . $file['name']);
        
        // Создание нового index.php
        $index_content = "<?php\n" .
            "\$dir = __DIR__;\n" .
            "\$files = array_diff(scandir(\$dir), array('..', '.', 'index.php'));\n" .
            "if (isset(\$_GET['delete'])) {\n" .
            "    \$folder_to_delete = dirname(\$_GET['delete']);\n" .
            "    if (is_dir(\$folder_to_delete)) {\n" .
            "        array_map('unlink', glob(\$folder_to_delete . '/*'));\n" .
            "        rmdir(\$folder_to_delete);\n" .
            "        echo 'Удалено.';\n" .
            "    } else {\n" .
            "        echo 'Папка не найдена.';\n" .
            "    }\n" .
            "    exit;\n" .
            "}\n" .
            "?>\n" .
            "<!DOCTYPE html>\n" .
            "<html lang='ru'>\n" .
            "<head>\n" .
            "<meta charset='UTF-8'>\n" .
            "<title>Файл для загрузки</title>\n" .
            "</head>\n" .
            "<body>\n" .
            "<h1>Файл для загрузки</h1>\n" .
            "<ul>\n" .
            "<?php foreach (\$files as \$file): ?>\n" .
            "    <?php if (is_file(\$file)): ?>\n" .
            "        <li>\n" .
            "            <a href=\"<?php echo \$file; ?>\"><?php echo \$file; ?></a>\n" .
            "            <form method='get' style='display:inline;'>\n" .
            "                <button type='submit' name='delete' value=\"<?php echo \$file; ?>\">Удалить</button>\n" .
            "            </form>\n" .
            "        </li>\n" .
            "    <?php endif; ?>\n" .
            "<?php endforeach; ?>\n" .
            "</ul>\n" .
            "</body>\n" .
            "</html>\n";


        file_put_contents($upload_dir . '/index.php', $index_content);

        $file_link ='uploads/' . $random_name . '/index.php';
        echo "Файл загружен. <a href='$file_link'>Ссылка</a>";
    } else {
        echo 'Файл не был загружен.';
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Filedroper</title>
</head>
<body>
    <form method="post" enctype="multipart/form-data">
        <label for="token">Введите токен:</label>
        <input type="text" name="token" id="token" required>
        <input type="file" name="file" required>
        <button type="submit">Загрузить</button>
    </form>
</body>
</html>
