<?php
require_once 'FileUploader.php';

$uploader = new PhotoUploader();
$files = array_filter($uploader->getAllFiles(), function ($item) {
    return $item['class_type'] === 'PhotoUploader';
});

if (isset($_GET['delete'])) {
    $uploader->deleteFile($_GET['delete']);
    header('Location: photos.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Фото</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>Фото</h2>
    <div class="row">
        <?php foreach ($files as $file): ?>
            <?= $uploader->generateCard($file) ?>
        <?php endforeach; ?>
    </div>
    <a href="index.php">Назад</a>
</div>
</body>
</html>