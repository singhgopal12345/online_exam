<?php
require_once __DIR__ . "/../config/db.php";
requireAdmin();

$students  = (int)$conn->query("SELECT COUNT(*) total FROM students")->fetch_assoc()['total'];
$exams     = (int)$conn->query("SELECT COUNT(*) total FROM exams")->fetch_assoc()['total'];
$questions = (int)$conn->query("SELECT COUNT(*) total FROM questions")->fetch_assoc()['total'];
$attempts  = (int)$conn->query("SELECT COUNT(*) total FROM exam_attempts")->fetch_assoc()['total'];

$recent_exams = $conn->query(
    "SELECT e.id, e.exam_name, e.duration, e.total_questions, e.status, e.allow_retake,
            s.subject_name, COUNT(q.id) AS added_questions
     FROM exams e
     JOIN subjects s ON s.id = e.subject_id
     LEFT JOIN questions q ON q.exam_id = e.id
     GROUP BY e.id
     ORDER BY e.id DESC
     LIMIT 6"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Online Examination Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
        }
        .navbar-custom {
            background-color: #16213e;
        }
        .welcome-banner {
            background: linear-gradient(90deg, #1d5bd6 0%, #0f2557 100%);
            color: #ffffff;
            border-radius: 10px;
        }
        .stat-card {
            border: 1px solid #e3e8ee;
            border-radius: 8px;
            background: #ffffff;
        }
        .action-card {
            border: 1px solid #e3e8ee;
            border-radius: 8px;
            background: #ffffff;
            overflow: hidden;
        }
        .action-strip {
            height: 5px;
            width: 100%;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark navbar-custom px-4">
    <span class="navbar-brand fw-semibold mb-0">Admin Dashboard</span>
    <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
</nav>

<div class="container py-4">

    <div class="welcome-banner p-4 mb-4">
        <h4 class="fw-bold mb-1">Welcome, Admin!</h4>
        <p class="mb-0 small opacity-75">Manage subjects, examinations, questions, students, and view results.</p>
    </div>

    <div class="row g-3 mb-4">
        <?php
        $cards = [
            ["Students", $students, "text-primary"],
            ["Examinations", $exams, "text-success"],
            ["Questions", $questions, "text-info"],
            ["Attempts", $attempts, "text-dark"]
        ];

        foreach ($cards as $card):
        ?>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card p-3 shadow-sm">
                <div class="text-muted small"><?= clean($card[0]) ?></div>
                <div class="fs-2 fw-semibold <?= $card[2] ?>"><?= (int)$card[1] ?></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <h6 class="fw-bold mb-3">Manage Portal</h6>
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="action-card shadow-sm h-100 d-flex flex-column">
                <div class="action-strip bg-primary"></div>
                <div class="p-3 d-flex flex-column flex-grow-1">
                    <h6 class="fw-bold mb-1">Manage Subjects</h6>
                    <p class="text-muted small mb-3 flex-grow-1">Add and organize exam subjects.</p>
                    <a href="subjects.php" class="btn btn-primary btn-sm w-100">Open</a>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="action-card shadow-sm h-100 d-flex flex-column">
                <div class="action-strip bg-success"></div>
                <div class="p-3 d-flex flex-column flex-grow-1">
                    <h6 class="fw-bold mb-1">Manage Examinations</h6>
                    <p class="text-muted small mb-3 flex-grow-1">Create exams, set status and retake rules.</p>
                    <a href="exams.php" class="btn btn-success btn-sm w-100">Open</a>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="action-card shadow-sm h-100 d-flex flex-column">
                <div class="action-strip bg-info"></div>
                <div class="p-3 d-flex flex-column flex-grow-1">
                    <h6 class="fw-bold mb-1">Manage Students</h6>
                    <p class="text-muted small mb-3 flex-grow-1">View registered student accounts.</p>
                    <a href="students.php" class="btn btn-info text-white btn-sm w-100">Open</a>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="action-card shadow-sm h-100 d-flex flex-column">
                <div class="action-strip bg-secondary"></div>
                <div class="p-3 d-flex flex-column flex-grow-1">
                    <h6 class="fw-bold mb-1">View Results</h6>
                    <p class="text-muted small mb-3 flex-grow-1">Check scores and pass/fail status.</p>
                    <a href="results.php" class="btn btn-secondary btn-sm w-100">Open</a>
                </div>
            </div>
        </div>
    </div>

    <h6 class="fw-bold mb-3">Recent Examinations</h6>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Examination</th>
                        <th>Subject</th>
                        <th>Duration</th>
                        <th>Questions</th>
                        <th>Retake</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($recent_exams && $recent_exams->num_rows > 0): ?>
                        <?php $i = 1; while ($e = $recent_exams->fetch_assoc()): ?>
                            <?php
                                $added  = (int)$e['added_questions'];
                                $needed = (int)$e['total_questions'];
                                $status = $e['status'];
                                $badge_class = match ($status) {
                                    'active'   => 'bg-success',
                                    'inactive' => 'bg-danger',
                                    default    => 'bg-secondary',
                                };
                            ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td class="fw-medium"><?= clean($e['exam_name']) ?></td>
                                <td><?= clean($e['subject_name']) ?></td>
                                <td><?= (int)$e['duration'] ?> min</td>
                                <td>
                                    <?= $added ?> / <?= $needed ?>
                                    <?php if ($added < $needed): ?>
                                        <span class="badge bg-warning text-dark ms-1">Incomplete</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= ((int)$e['allow_retake'] === 1)
                                        ? '<span class="badge bg-info text-dark">Yes</span>'
                                        : '<span class="badge bg-light text-dark border">No</span>' ?>
                                </td>
                                <td>
                                    <span class="badge <?= $badge_class ?>"><?= ucfirst(clean($status)) ?></span>
                                </td>
                                <td>
                                    <a href="questions.php?exam_id=<?= (int)$e['id'] ?>"
                                       class="btn btn-primary btn-sm">Questions</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">No examinations found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>