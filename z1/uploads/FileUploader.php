<?php
class FileUploader {
    protected $uploadDir;
    protected $allowedTypes = [];
    protected $maxSize = 52428800;
    protected $dataFile = 'files_data.json';

    public function __construct($uploadDir = 'uploads/') {
        $this->uploadDir = $uploadDir;
        if (!file_exists($this->uploadDir)) {
            mkdir($this->uploadDir, 0777, true);
        }
    }
    public function uploadFile($file, $comment = '') {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('Ошибка: ' . $file['error']);
        }

        $fileType = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($fileType, $this->allowedTypes)) {
            throw new Exception('Не тот тип');
        }

        if ($file['size'] > $this->maxSize) {
            throw new Exception('Файл слишком большой');
        }

        $fileName = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file['name']);
        $filePath = $this->uploadDir . $fileName;

        if (!move_uploaded_file($file['tmp_name'], $filePath)) {
            throw new Exception('Не удалось сохранить');
        }

        $this->saveFileData($fileName, $file['name'], $comment, $fileType);
        return $fileName;
    }

    public function deleteFile($fileName) {
        $filePath = $this->uploadDir . $fileName;

        if (file_exists($filePath)) {
            unlink($filePath);
        }

        $this->removeFileData($fileName);
        return true;
    }
    protected function saveFileData($fileName, $originalName, $comment, $fileType) {
        $data = $this->loadFileData();

        $fileData = [
            'file_name' => $fileName,
            'original_name' => $originalName,
            'comment' => $comment,
            'type' => $fileType,
            'upload_date' => date('Y-m-d H:i:s'),
            'class_type' => get_class($this)
        ];

        $data[] = $fileData;
        file_put_contents($this->dataFile, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    protected function removeFileData($fileName) {
        $data = $this->loadFileData();
        $data = array_filter($data, function ($item) use ($fileName) {
            return $item['file_name'] !== $fileName;
        });
        file_put_contents($this->dataFile, json_encode(array_values($data), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    public function loadFileData() {
        if (file_exists($this->dataFile)) {
            $json = file_get_contents($this->dataFile);
            return json_decode($json, true) ?: [];
        }
        return [];
    }
    public function getAllFiles() {
        return $this->loadFileData();
    }

    public function generateCard($fileData) {
        $filePath = $this->uploadDir . $fileData['file_name'];
        $currentPage = basename($_SERVER['PHP_SELF']);
        $deleteUrl = $currentPage . '?delete=' . $fileData['file_name'];

        $card = '<div class="col-md-4 mb-4">';
        $card .= '<div class="card h-100">';
        $card .= $this->generateCardBody($fileData, $filePath);
        $card .= '<div class="card-footer">';
        $card .= '<small class="text-muted">Загружено: ' . $fileData['upload_date'] . '</small>';
        $card .= '<form method="GET" action="' . $deleteUrl . '" style="display:inline;" onsubmit="return confirm(\'Удалить файл?\')">';
        $card .= '<button type="submit" class="btn btn-danger btn-sm float-end">Удалить</button>';
        $card .= '</form>';
        $card .= '</div>';
        $card .= '</div>';
        $card .= '</div>';

        return $card;
    }

    protected function generateCardBody($fileData, $filePath) {
        return '<div class="card-body">
                    <h5 class="card-title">' . htmlspecialchars($fileData['original_name']) . '</h5>
                    <p class="card-text">' . htmlspecialchars($fileData['comment']) . '</p>
                    <a href="' . $filePath . '" class="btn btn-primary" download>Скачать</a>
                </div>';
    }
}

class PhotoUploader extends FileUploader {
    public function __construct($uploadDir = 'uploads/photos/') {
        parent::__construct($uploadDir);
        $this->allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $this->maxSize = 104857600;
    }

    protected function generateCardBody($fileData, $filePath) {
        return '<div class="card-body text-center">
                    <img src="' . $filePath . '" class="card-img-top mb-3" alt="' . htmlspecialchars($fileData['original_name']) . '" style="max-height: 200px; object-fit: cover;">
                    <h5 class="card-title">' . htmlspecialchars($fileData['original_name']) . '</h5>
                    <p class="card-text">' . htmlspecialchars($fileData['comment']) . '</p>
                    <a href="' . $filePath . '" class="btn btn-primary" download>Скачать</a>
                </div>';
    }
}

class DocumentUploader extends FileUploader {
    public function __construct($uploadDir = 'uploads/documents/') {
        parent::__construct($uploadDir);
        $this->allowedTypes = ['pdf', 'doc', 'docx', 'txt', 'xls', 'xlsx', 'ppt', 'pptx'];
        $this->maxSize = 209715200;
    }

    protected function getFileIcon($type) {
        return '📄';
    }

    protected function generateCardBody($fileData, $filePath) {
        $icon = $this->getFileIcon($fileData['type']);

        return '<div class="card-body text-center">
                    <div class="mb-3" style="font-size: 3rem;">' . $icon . '</div>
                    <h5 class="card-title">' . htmlspecialchars($fileData['original_name']) . '</h5>
                    <p class="card-text">' . htmlspecialchars($fileData['comment']) . '</p>
                    <p class="text-muted">.' . $fileData['type'] . '</p>
                    <a href="' . $filePath . '" class="btn btn-primary" download>Скачать</a>
                </div>';
    }
}
?>