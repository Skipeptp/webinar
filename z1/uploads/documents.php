<?php
require_once 'FileUploader.php';

$uploader = new DocumentUploader();
$files = array_filter($uploader->getAllFiles(), function ($item) {
    return $item['class_type'] === 'DocumentUploader';
});

if (isset($_GET['delete'])) {
    $uploader->deleteFile($_GET['delete']);
    header('Location: documents.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Документы</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>Документы</h2>
    <div class="row">
        <?php foreach ($files as $file): ?>
            <?= $uploader->generateCard($file) ?>
        <?php endforeach; ?>
    </div>
    <a href="index.php">Назад</a>
</div>
</body>
</html>