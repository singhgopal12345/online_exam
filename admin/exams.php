<?php
require_once "../config/db.php";
requireAdmin();

$allowed_statuses = ['draft', 'active', 'inactive'];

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

    $status = $_POST['status'] ?? 'draft';
    if (!in_array($status, $allowed_statuses, true)) {
        $status = 'draft';
    }

    $stmt = $conn->prepare(
        "INSERT INTO exams
        (subject_id,exam_name,total_questions,total_marks,
        passing_marks,duration,start_time,end_time,
        shuffle_questions,shuffle_options,status)
        VALUES (?,?,?,?,?,?,?,?,?,?,?)"
    );

    $stmt->bind_param(
        "isiiiisssii",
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
        $status
    );

    $stmt->execute();

    header("Location: exams.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    $stmt = $conn->prepare(
        "DELETE FROM exams WHERE id=?"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: exams.php");
    exit;
}

$subjects = $conn->query(
    "SELECT * FROM subjects WHERE status=1"
);

$exams = $conn->query(
    "SELECT e.*,s.subject_name
     FROM exams e
     JOIN subjects s ON s.id=e.subject_id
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

                <div class="col-md-6">
                    <label>Exam Start</label>
                    <input type="datetime-local" name="start_time"
                           class="form-control mb-3">
                </div>

                <div class="col-md-6">
                    <label>Exam End</label>
                    <input type="datetime-local" name="end_time"
                           class="form-control mb-3">
                </div>

                <div class="col-md-6">
                    <label>Status</label>
                    <select name="status" class="form-select mb-3" required>
                        <option value="draft">Draft</option>
                        <option value="active" selected>Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>

            <div class="form-check">
                <input type="checkbox" name="shuffle_questions"
                       class="form-check-input" checked>
                <label class="form-check-label">
                    Shuffle Questions
                </label>
            </div>

            <div class="form-check mb-3">
                <input type="checkbox" name="shuffle_options"
                       class="form-check-input" checked>
                <label class="form-check-label">
                    Shuffle Options
                </label>
            </div>

            <button name="add" class="btn btn-primary">
                Create Examination
            </button>

        </form>
    </div>

    <div class="card p-3">
        <table class="table table-bordered">
            <tr>
                <th>Exam</th>
                <th>Subject</th>
                <th>Duration</th>
                <th>Questions</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php while ($e = $exams->fetch_assoc()): ?>
            <tr>
                <td><?= clean($e['exam_name']) ?></td>
                <td><?= clean($e['subject_name']) ?></td>
                <td><?= (int)$e['duration'] ?> min</td>
                <td><?= (int)$e['total_questions'] ?></td>
                <td><?= clean($e['status']) ?></td>
                <td>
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