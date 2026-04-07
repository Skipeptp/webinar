<?php
require_once 'config/database.php';

$subjects = [
    'Математический анализ',
    'Физика',
    'Программирование',
    'Базы данных',
    'Философия',
    'Иностранный язык',
    'История',
    'Экономика'
];

$added = 0;
$skipped = 0;

foreach ($subjects as $name) {
    $stmt = mysqli_prepare($connection, "SELECT id FROM subjects WHERE name = ?");
    mysqli_stmt_bind_param($stmt, "s", $name);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) == 0) {
        $insert = mysqli_prepare($connection, "INSERT INTO subjects (name) VALUES (?)");
        mysqli_stmt_bind_param($insert, "s", $name);
        if (mysqli_stmt_execute($insert)) {
            $added++;
        }
        mysqli_stmt_close($insert);
    } else {
        $skipped++;
    }
    mysqli_stmt_close($stmt);
}

echo "<div style='font-family: Arial; padding: 20px;'>";
echo "<h3>Результат:</h3>";
echo "<p>Добавлено: <strong>$added</strong></p>";
echo "<p>Пропущено (уже существуют): <strong>$skipped</strong></p>";
echo "<p><a href='index.php'>На главную</a></p>";
echo "</div>";

mysqli_close($connection);
?>