<?php
$filename = "form_data.txt";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $age = isset($_POST['age']) ? trim($_POST['age']) : '';
    $mail = isset($_POST['mail']) ? trim($_POST['mail']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';
    $courses = isset($_POST['intensive-courses']) ? 'Да' : 'Нет';
    $books = isset($_POST['books']) ? 'Да' : 'Нет';
    $video = isset($_POST['video']) ? 'Да' : 'Нет';
    $preference = isset($_POST['preference']) ? $_POST['preference'] : 'Не указано';

    if (empty($name) || empty($mail) || empty($phone)) {
        die("Ошибка");
    }
    $name = htmlspecialchars($name);
    $mail = htmlspecialchars($mail);
    $phone = htmlspecialchars($phone);
    $comment = htmlspecialchars($comment);

    $date = date("d.m.Y H:i:s");
    $entry = "Дата: $date | Имя: $name | Возраст: $age | Email: $mail | Телефон: $phone | Курсы: $courses | Книги: $books | Видео: $video | Предпочтение: $preference | Комментарий: $comment\n";
    $entry .= "--------------------------------------------------\n";

    $fp = fopen($filename, "a");
    if ($fp) {
        fwrite($fp, $entry);
        fclose($fp);
        echo "Данные сохранены.<br>";
        echo "<a href='form.php'>Вернуться к форме</a>";
    } else {
        die("Ошибка");
    }
} else {
    header("Location: form.php");
    exit();
}
?>