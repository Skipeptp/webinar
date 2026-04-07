<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$subject_id = filter_input(INPUT_GET, 'subject_id', FILTER_VALIDATE_INT);
$students = [];
$selected_subject = null;

if ($subject_id) {
    $students = get_students_by_subject($subject_id);
    $stmt = mysqli_prepare($connection, "SELECT name FROM subjects WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $subject_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $selected_subject = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
}

$subjects = get_all_subjects();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Студенты по предмету</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<div class="container mt-5">
    <h2><i class="fas fa-list"></i> Студенты, изучающие предмет</h2>
    
    <form method="GET" class="card p-4 shadow-sm mb-4">
        <div class="mb-3">
            <label class="form-label">Выберите предмет</label>
            <select name="subject_id" class="form-select" onchange="this.form.submit()" required>
                <option value="">Выберите предмет</option>
                <?php while ($subject = mysqli_fetch_assoc($subjects)): ?>
                    <option value="<?= $subject['id'] ?>" <?= $subject_id == $subject['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($subject['name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
    </form>

    <?php if ($subject_id && $selected_subject): ?>
        <h4>Предмет: <?= htmlspecialchars($selected_subject['name']) ?></h4>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>ФИО</th>
                        <th>Email</th>
                        <th>Курс</th>
                        <th>Факультет</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($students) > 0): ?>
                        <?php while ($student = mysqli_fetch_assoc($students)): ?>
                            <tr>
                                <td><?= $student['id'] ?></td>
                                <td><?= htmlspecialchars($student['name']) ?></td>
                                <td><?= htmlspecialchars($student['email']) ?></td>
                                <td><?= $student['course'] ?></td>
                                <td><?= htmlspecialchars($student['faculty_name'] ?? 'Не указан') ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">На этом предмете нет студентов</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
    
    <a href="index.php" class="btn btn-secondary">На главную</a>
    <a href="enroll.php" class="btn btn-primary">Записать студента</a>
</div>
</body>
</html>