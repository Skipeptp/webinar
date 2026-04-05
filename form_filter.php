<?php
$filename = "form_data.txt";
$column_type = isset($_POST['column_type']) ? $_POST['column_type'] : 'none';
?>
<!DOCTYPE html>
<html>
<head><title>Выборка</title></head>
<body>
<h2>Фильтр</h2>
<a href='form.php'>К форме</a> | <a href='form_read.php'>Все записи</a>
<hr>

<form method="post">
    <label>Выберите данные:</label>
    <select name="column_type">
        <option value="none" disabled selected>-- Выберите --</option>
        <option value="name">Имя</option>
        <option value="mail">Email</option>
    </select>
    <button type="submit">Показать</button>
</form>

<hr>

<?php
if ($column_type !== 'none' && file_exists($filename)) {
    $lines = file($filename);
    
    echo "<h3>Результат: " . ($column_type == 'name' ? 'Имена' : 'Email') . "</h3>";
    
    if ($column_type == 'name') {
        foreach ($lines as $line) {
            $data = explode("|", $line);
            if (isset($data[1])) {
                echo explode(":", $data[1])[1];
                echo "<br>";
            }
        }
    } elseif ($column_type == 'mail') {
        foreach ($lines as $line) {
            $data = explode("|", $line);
            if (isset($data[3])) {
                echo explode(":", $data[3])[1];
                echo "<br>";
            }
        }
    }
} elseif ($column_type !== 'none') {
    echo "Файл не найден.";
}
?>
</body>
</html>