<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>альбом</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/magnific-popup.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/themify-icons.css">
    <link rel="stylesheet" href="css/nice-select.css">
    <link rel="stylesheet" href="css/flaticon.css">
    <link rel="stylesheet" href="css/gijgo.css">
    <link rel="stylesheet" href="css/animate.css">
    <link rel="stylesheet" href="css/slicknav.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div>
    <?php 
    include("header.php");
    ?>
    <h1>альбом</h1>
    <div>
        <div>
            <h5>Добавить</h5>
        </div>
        <div>
            <form action="photos.php" method="post" enctype="multipart/form-data">
                <div>
                    <label for="file">Файл</label>
                    <input type="file" name="file" id="file" required accept="image/*">
                </div>
                <div>
                    <label for="comment">Комментарий</label>
                    <input type="text" name="comment" id="comment" required placeholder="комментарий">
                </div>
                <button type="submit" name="doupload">Загрузить</button>
            </form>
        </div>
    </div>

    <?php
    $imgdir = "images";
    @mkdir($imgdir, 0700);
    
    $MAX_SIZE = 50000000;
    $comment = NULL;
    
    if (isset($_POST["doupload"]) && $_FILES && $_FILES["file"]["error"] == UPLOAD_ERR_OK) {
        if ($_FILES["file"]["size"] > $MAX_SIZE) {
            echo "<div>Ошибка: Размер файла</div>";
        } else {
            if (isset($_POST["comment"])) {
                $comment = htmlspecialchars($_POST["comment"]);
            }
            
            $name = $imgdir . "/" . $_FILES["file"]["name"];
            $image_info = getimagesize($_FILES["file"]["tmp_name"]);
            
            if ($image_info !== false) {
                $image_width = $image_info[0];
                $image_height = $image_info[1];
                
                if ($image_width > 10000 || $image_height > 10000) {
                    echo "<div>Ошибка: Изображение слишком большое</div>";
                } else {
                    $comment_file = $imgdir . "/" . pathinfo($_FILES["file"]["name"], PATHINFO_FILENAME) . ".txt";
                    file_put_contents($comment_file, $comment);
                    
                    if (move_uploaded_file($_FILES["file"]["tmp_name"], $name)) {
                        echo "<div>загружен</div>";
                    } else {
                        echo "<div>Ошибка загрузки</div>";
                    }
                }
            } else {
                echo "<div>Ошибка: Не удалось получить изображение</div>";
            }
        }
    }
    
    $d = opendir($imgdir);
    $photos = array();
    
    while (($e = readdir($d)) !== false) {
        if (!preg_match("/^(.*)\\.(gif|jpg|jpeg|png)$/i", $e, $p)) continue;
        
        $path = "$imgdir/$e";
        $sz = getimagesize($path);
        $tm = filemtime($path);
        
        $comment_file = $imgdir . "/" . pathinfo($e, PATHINFO_FILENAME) . ".txt";
        $photo_comment = "";
        if (file_exists($comment_file)) {
            $photo_comment = file_get_contents($comment_file);
        }
        
        $photos[$tm] = array(
            'time' => $tm,
            'name' => $e,
            'url' => $path,
            'w' => $sz[0],
            'h' => $sz[1],
            'wh' => $sz[3],
            'size' => filesize($path),
            'comment' => $photo_comment
        );
    }
    closedir($d);

    krsort($photos);
    ?>

    <div class="row">
        <?php foreach ($photos as $n => $img) { ?>
<div class="col-md-3 mb-4">
    <div class="card h-100">
        <img src="<?php echo $img['url']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($img['name']); ?>" style="height: 200px; object-fit: cover;">
        <div class="card-body">
            <h6 class="card-subtitle mb-2 text-muted"><?php echo htmlspecialchars($img['name']); ?></h6>
            <p class="card-text"><?php echo htmlspecialchars($img['comment']); ?></p>
            <small class="text-muted">
                <?php echo $img['w']; ?>x<?php echo $img['h']; ?><br>
                <?php echo date("d.m.Y H:i:s", $img['time']); ?>
            </small>
        </div>
    </div>
</div>
<?php } ?>
    </div>
    
    <?php if (empty($photos)) { ?>
        <div class="alert alert-info">пусто</div>
    <?php } ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>