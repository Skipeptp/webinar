<?php
$filename = "form_data.txt";
if (!file_exists($filename)) {
    die("Ошибка");
}

if (!is_readable($filename)) {
    die("Ошибка");
}

$fp = fopen($filename, "r");
if ($fp) {
    echo "<h2>Сохраненные записи</h2>";
    echo "<pre>";
    while (!feof($fp)) {
        $line = fgets($fp);
        echo htmlspecialchars($line);
    }
    
    echo "</pre>";
    fclose($fp);
} else {
    die("Ошибка");
}
?>