
<?php
require_once "../config/db.php";
requireAdmin();

$students = $conn->query("SELECT COUNT(*) total FROM students")->fetch_assoc()['total'];
$exams = $conn->query("SELECT COUNT(*) total FROM exams")->fetch_assoc()['total'];
$questions = $conn->query("SELECT COUNT(*) total FROM questions")->fetch_assoc()['total'];
$attempts = $conn->query("SELECT COUNT(*) total FROM exam_attempts")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand">Admin Panel</span>
    <a href="logout.php" class="btn btn-danger">Logout</a>
</nav>

<div class="container py-4">
    <h3>Dashboard</h3>

    <div class="row g-3 mt-2">

        <?php
        $cards = [
            ["Students", $students],
            ["Examinations", $exams],
            ["Questions", $questions],
            ["Attempts", $attempts]
        ];

        foreach ($cards as $card):
        ?>
        <div class="col-md-3">
            <div class="card shadow-sm p-4 text-center">
                <h5><?= clean($card[0]) ?></h5>
                <h2><?= (int)$card[1] ?></h2>
            </div>
        </div>
        <?php endforeach; ?>

    </div>

    <div class="card shadow-sm p-4 mt-4">
        <h5>Manage Portal</h5>

        <div class="list-group mt-3">
            <a href="subjects.php" class="list-group-item">
                Manage Subjects
            </a>
            <a href="exams.php" class="list-group-item">
                Manage Examinations
            </a>
            <a href="questions.php" class="list-group-item">
                Manage Questions
            </a>
            <a href="students.php" class="list-group-item">
                Manage Students
            </a>
            <a href="results.php" class="list-group-item">
                View Results
            </a>
        </div>
    </div>
</div>

</body>
</html>
