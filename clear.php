<?php

function deleteEmptyDirectories($dir) {
    // Поскольку это рекурсивная функция, мы сначала проверим все подпапки
    if (!is_dir($dir)) {
        return;
    }

    // Получаем список всех элементов внутри папки
    $items = scandir($dir);
    foreach ($items as $item) {
        if ($item == '.' || $item == '..') {
            continue; // Пропускаем текущую и родительскую папки
        }

        // Полный путь к элементу
        $path = $dir . DIRECTORY_SEPARATOR . $item;

        // Если это директория, вызываем функцию рекурсивно
        if (is_dir($path)) {
            deleteEmptyDirectories($path);
        }
    }

    // Проверяем, пустая ли директория
    if (count(scandir($dir)) == 2) {
        // Удаляем пустую директорию
        rmdir($dir);
    }
}
// Укажите путь к вашей папке uploads
$uploadsDir = 'uploads';
deleteEmptyDirectories($uploadsDir);

?>
