<?php
require_once __DIR__ . "/../config/db.php";
requireAdmin();

$allowed_statuses = ['draft', 'active', 'inactive'];
$flash_error = '';

if (isset($_POST['add'])) {

    $subject = (int)$_POST['subject_id'];
    $name = trim($_POST['exam_name']);
    $total_questions = (int)$_POST['total_questions'];
    $total_marks = (int)$_POST['total_marks'];
    $passing_marks = (int)$_POST['passing_marks'];
    $duration = (int)$_POST['duration'];

    $start = $_POST['start_time'] ?: null;
    $end = $_POST['end_time'] ?: null;

    $shuffle_q = isset($_POST['shuffle_questions']) ? 1 : 0;
    $shuffle_o = isset($_POST['shuffle_options']) ? 1 : 0;
    $allow_retake = isset($_POST['allow_retake']) ? 1 : 0;

    if ($name === '' || $subject <= 0 || $total_questions < 1 || $total_marks < 1 || $duration < 1) {
        $flash_error = "Please enter valid exam details.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO exams
            (subject_id, exam_name, total_questions, total_marks,
            passing_marks, duration, start_time, end_time,
            shuffle_questions, shuffle_options, allow_retake)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "isiiiissiii",
            $subject,
            $name,
            $total_questions,
            $total_marks,
            $passing_marks,
            $duration,
            $start,
            $end,
            $shuffle_q,
            $shuffle_o,
            $allow_retake
        );

        if ($stmt->execute()) {
            header("Location: exams.php");
            exit;
        }
        $flash_error = "Could not create examination.";
    }
}

if (isset($_POST['set_status'])) {
    $exam_id = (int)$_POST['exam_id'];
    $new_status = $_POST['status'] ?? 'draft';
    $allow_retake = isset($_POST['allow_retake']) ? 1 : 0;

    if ($exam_id > 0 && in_array($new_status, $allowed_statuses, true)) {
        $stmt = $conn->prepare(
            "UPDATE exams SET status=?, allow_retake=? WHERE id=?"
        );
        $stmt->bind_param("sii", $new_status, $allow_retake, $exam_id);
        if ($stmt->execute()) {
            header("Location: exams.php");
            exit;
        }
        $flash_error = "Could not update examination settings.";
    }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    if ($id > 0) {
        $stmt = $conn->prepare(
            "DELETE FROM exams WHERE id=?"
        );
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            header("Location: exams.php");
            exit;
        }
        $flash_error = "Could not delete examination.";
    }
}

$subjects = $conn->query(
    "SELECT * FROM subjects WHERE status=1"
);

$exams = $conn->query(
    "SELECT e.*, s.subject_name, COUNT(q.id) AS added_questions
     FROM exams e
     JOIN subjects s ON s.id=e.subject_id
     LEFT JOIN questions q ON q.exam_id=e.id
     GROUP BY e.id
     ORDER BY e.id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Exams</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">

    <a href="dashboard.php">← Dashboard</a>
    <h3 class="my-3">Examination Management</h3>

    <?php if ($flash_error !== ''): ?>
        <div class="alert alert-danger"><?= clean($flash_error) ?></div>
    <?php endif; ?>

    <div class="card p-4 mb-4">
        <form method="POST">

            <label>Subject</label>
            <select name="subject_id" class="form-select mb-3" required>
                <?php while ($s = $subjects->fetch_assoc()): ?>
                    <option value="<?= (int)$s['id'] ?>">
                        <?= clean($s['subject_name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <input name="exam_name" class="form-control mb-3"
                   placeholder="Exam Name" required>

            <div class="row">
                <div class="col-md-6">
                    <input type="number" name="total_questions"
                           class="form-control mb-3"
                           placeholder="Total Questions" min="1" required>
                </div>

                <div class="col-md-6">
                    <input type="number" name="total_marks"
                           class="form-control mb-3"
                           placeholder="Total Marks" min="1" required>
                </div>

                <div class="col-md-6">
                    <input type="number" name="passing_marks"
                           class="form-control mb-3"
                           placeholder="Passing Marks" min="0" required>
                </div>

                <div class="col-md-6">
                    <input type="number" name="duration"
                           class="form-control mb-3"
                           placeholder="Duration (Minutes)" min="1" required>
                </div>

                <div class="col-md-6" hidden>
                    <label>Exam Start</label>
                    <input type="datetime-local" name="start_time"
                           class="form-control mb-3">
                </div>

                <div class="col-md-6" hidden>
                    <label>Exam End</label>
                    <input type="datetime-local" name="end_time"
                           class="form-control mb-3">
                </div>
            </div>

            <div class="form-check">
                <input type="checkbox" name="shuffle_questions" id="shuffle_questions"
                       class="form-check-input" checked>
                <label class="form-check-label" for="shuffle_questions">
                    Shuffle Questions
                </label>
            </div>

            <div class="form-check">
                <input type="checkbox" name="shuffle_options" id="shuffle_options"
                       class="form-check-input" checked>
                <label class="form-check-label" for="shuffle_options">
                    Shuffle Options
                </label>
            </div>

            <div class="form-check mb-3">
                <input type="checkbox" name="allow_retake" id="allow_retake"
                       class="form-check-input">
                <label class="form-check-label" for="allow_retake">
                    Allow Retake
                </label>
            </div>

            <button name="add" class="btn btn-primary">
                Create Examination (Draft)
            </button>

        </form>
    </div>

    <div class="card p-3">
        <table class="table table-bordered align-middle">
            <tr>
                <th>Exam</th>
                <th>Subject</th>
                <th>Duration</th>
                <th>Questions</th>
                <th>Retake</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php while ($e = $exams->fetch_assoc()): ?>
            <?php
                $added = (int)$e['added_questions'];
                $needed = (int)$e['total_questions'];
                $retakeEnabled = (int)$e['allow_retake'] === 1;
            ?>
            <tr>
                <td><?= clean($e['exam_name']) ?></td>
                <td><?= clean($e['subject_name']) ?></td>
                <td><?= (int)$e['duration'] ?> min</td>
                <td>
                    <?= $added ?> / <?= $needed ?>
                    <?php if ($added < $needed): ?>
                        <span class="badge bg-warning text-dark ms-1">Incomplete</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($retakeEnabled): ?>
                        <span class="badge bg-info text-dark">Yes</span>
                    <?php else: ?>
                        <span class="badge bg-secondary">No</span>
                    <?php endif; ?>
                </td>
                <td><?= clean($e['status']) ?></td>
                <td>
                    <form method="POST" class="d-inline-flex gap-2 align-items-center me-1">
                        <input type="hidden" name="exam_id" value="<?= (int)$e['id'] ?>">

                        <select name="status" class="form-select form-select-sm" style="width: auto;">
                            <?php foreach ($allowed_statuses as $st): ?>
                                <option value="<?= $st ?>" <?= $e['status'] === $st ? 'selected' : '' ?>>
                                    <?= ucfirst($st) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <div class="form-check mb-0">
                            <input type="checkbox" name="allow_retake"
                                   id="retake_<?= (int)$e['id'] ?>"
                                   class="form-check-input"
                                   <?= $retakeEnabled ? 'checked' : '' ?>>
                            <label class="form-check-label small" for="retake_<?= (int)$e['id'] ?>">
                                Retake
                            </label>
                        </div>

                        <button type="submit" name="set_status" class="btn btn-secondary btn-sm">
                            Update
                        </button>
                    </form>

                    <a href="questions.php?exam_id=<?= (int)$e['id'] ?>"
                       class="btn btn-success btn-sm">Questions</a>

                    <a href="?delete=<?= (int)$e['id'] ?>"
                       onclick="return confirm('Delete exam?')"
                       class="btn btn-danger btn-sm">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

</div>
</body>
</html>