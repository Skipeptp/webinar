<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = filter_input(INPUT_POST, 'student_id', FILTER_VALIDATE_INT);
    $subject_id = filter_input(INPUT_POST, 'subject_id', FILTER_VALIDATE_INT);

    if ($student_id && $subject_id) {
        if (!is_enrolled($student_id, $subject_id)) {
            if (enroll_student($student_id, $subject_id)) {
                $message = 'Студент успешно записан на предмет';
            } else {
                $error = 'Ошибка при записи';
            }
        } else {
            $error = 'Студент уже записан на этот предмет';
        }
    } else {
        $error = 'Некорректные данные';
    }
}

$students = get_all_students_list();
$subjects = get_all_subjects();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Запись на предмет</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<div class="container mt-5">
    <h2><i class="fas fa-user-graduate"></i> Запись студента на предмет</h2>
    
    <?php if ($message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" class="card p-4 shadow-sm">
        <div class="mb-3">
            <label class="form-label">Студент</label>
            <select name="student_id" class="form-select" required>
                <option value="">Выберите студента</option>
                <?php while ($student = mysqli_fetch_assoc($students)): ?>
                    <option value="<?= $student['id'] ?>"><?= htmlspecialchars($student['name']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Предмет</label>
            <select name="subject_id" class="form-select" required>
                <option value="">Выберите предмет</option>
                <?php while ($subject = mysqli_fetch_assoc($subjects)): ?>
                    <option value="<?= $subject['id'] ?>"><?= htmlspecialchars($subject['name']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Записать</button>
        <a href="index.php" class="btn btn-secondary">Назад</a>
    </form>
</div>
</body>
</html>