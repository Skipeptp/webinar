<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Доки</title>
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
    <h1>файлы</h1>
    <div>
        <div>
            <h5>Загрузить</h5>
        </div>
        <div>
            <form action="files.php" method="post" enctype="multipart/form-data">
                <div>
                    <label for="file">Файл</label>
                    <input type="file" name="file" id="file" required accept=".doc,.docx,.pdf,.xls,.xlsx">
                </div>
                <div>
                    <label for="title">Название</label>
                    <input type="text" name="title" id="title" required placeholder="Введите название">
                </div>
                <button type="submit" name="docupload">Загрузить</button>
            </form>
        </div>
    </div>

    <?php
    $docdir = "documents";
    @mkdir($docdir, 0700);
    
    $MAX_SIZE = 10000000;
    $allowed_types = array('doc', 'docx', 'pdf', 'xls', 'xlsx');
    if (isset($_POST["docupload"]) && $_FILES && $_FILES["file"]["error"] == UPLOAD_ERR_OK) {
        $file_ext = strtolower(pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION));
        if (!in_array($file_ext, $allowed_types)) {
            echo "<div>Ошибка: расширение</div>";
        }

        elseif ($_FILES["file"]["size"] > $MAX_SIZE) {
            echo "<div>Ошибка: размер файла</div>";
        } else {
            $title = htmlspecialchars($_POST["title"]);
            $name = $docdir . "/" . $_FILES["file"]["name"];
            
            $title_file = $docdir . "/" . pathinfo($_FILES["file"]["name"], PATHINFO_FILENAME) . "_title.txt";
            file_put_contents($title_file, $title);
            
            if (move_uploaded_file($_FILES["file"]["tmp_name"], $name)) {
                echo "<div>загружен</div>";
            } else {
                echo "<div>Ошибка</div>";
            }
        }
    }
    
    $d = opendir($docdir);
    $documents = array();
    
    while (($e = readdir($d)) !== false) {
        if (!preg_match("/^(.*)\\.(doc|docx|pdf|xls|xlsx)$/i", $e, $p)) continue;
        if (strpos($e, '_title.txt') !== false) continue;
        
        $path = "$docdir/$e";
        $tm = filemtime($path);
        $size = filesize($path);
        $ext = strtoupper(pathinfo($e, PATHINFO_EXTENSION));
        
        $title_file = $docdir . "/" . pathinfo($e, PATHINFO_FILENAME) . "_title.txt";
        $doc_title = "";
        if (file_exists($title_file)) {
            $doc_title = file_get_contents($title_file);
        } else {
            $doc_title = pathinfo($e, PATHINFO_FILENAME);
        }
        
        $format_name = "";
        switch($ext) {
            case 'DOC':
            case 'DOCX':
                $format_name = "Word";
                break;
            case 'XLS':
            case 'XLSX':
                $format_name = "Excel";
                break;
            case 'PDF':
                $format_name = "PDF";
                break;
        }
        
        $documents[$tm] = array(
            'time' => $tm,
            'name' => $e,
            'title' => $doc_title,
            'url' => $path,
            'size' => $size,
            'ext' => $ext,
            'format' => $format_name
        );
    }
    closedir($d);
    
    krsort($documents);
    ?>
    
    <div>
        <div>
            <h5>Список документов</h5>
        </div>
        <div>
            <ul>
                <?php foreach ($documents as $n => $doc) { ?>
                <li>
                    <div>
                        <strong><?php echo $doc['title']; ?></strong><br>
                        <small>
                            Добавлен <?php echo date("d.m.Y H:i:s", $doc['time']); ?>
                        </small>
                    </div>
                    <div>
                        <a href="<?php echo $doc['url']; ?>" download>
                            формат <?php echo $doc['format']; ?>, <?php echo round($doc['size']/1024, 0); ?> kb
                        </a>
                    </div>
                </li>
                <?php } ?>
            </ul>
            
            <?php if (empty($documents)) { ?>
                <div>пусто</div>
            <?php } ?>
        </div>
    </div>
</div>
</body>
</html>