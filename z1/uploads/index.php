<?php
require_once 'FileUploader.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] ?? 'photo';
    $comment = $_POST['comment'] ?? '';
    $file = $_FILES['file'] ?? null;

    try {
        if ($type === 'photo') {
            $uploader = new PhotoUploader();
        } else {
            $uploader = new DocumentUploader();
        }

        $uploader->uploadFile($file, $comment);
        $message = 'загружен';
    } catch (Exception $e) {
        $message = 'Ошибка: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Загрузка</title>
</head>
<body>
<div>
    <h2>Загрузка</h2>
    <?php if ($message): ?>
        <div><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
        <div>
            <label>Тип</label>
            <select name="type">
                <option value="photo">Фото</option>
                <option value="document">Документ</option>
            </select>
        </div>
        <div>
            <label>Файл</label>
            <input type="file" name="file" required>
        </div>
        <div>
            <label>Комментарий</label>
            <input type="text" name="comment">
        </div>
        <button type="submit">Загрузить</button>
    </form>
    <div>
        <a href="photos.php">Фото</a>
        <a href="documents.php">Документы</a>
    </div>
</div>
</body>
</html>