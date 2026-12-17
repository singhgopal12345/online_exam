
<?php
require_once "../config/db.php";
requireStudent();

$student_id = (int)$_SESSION['student_id'];
$attempt_id = (int)($_GET['id'] ?? 0);

if ($attempt_id <= 0) {
    die("Invalid examination attempt.");
}

// Verify attempt belongs to the logged-in student
$stmt = $conn->prepare(
    "SELECT ea.id, ea.status, ea.submitted_at,
            e.exam_name, r.published
     FROM exam_attempts ea
     INNER JOIN exams e ON ea.exam_id = e.id
     LEFT JOIN results r ON r.attempt_id = ea.id
     WHERE ea.id = ?
       AND ea.student_id = ?
       AND ea.status IN ('submitted', 'auto_submitted')
     LIMIT 1"
);

$stmt->bind_param("ii", $attempt_id, $student_id);
$stmt->execute();

$attempt = $stmt->get_result()->fetch_assoc();

if (!$attempt) {
    die("Submission details not found.");
}

// If result is already published, student can view it
if ((int)($attempt['published'] ?? 0) === 1) {
    header("Location: result.php?id=" . $attempt_id);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Submission Successful</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #172554;
        }

        .success-card {
            background: white;
            border-radius: 12px;
            padding: 40px 25px;
            max-width: 600px;
            margin: 70px auto;
            text-align: center;
            box-shadow: 0 3px 12px rgba(0,0,0,.06);
        }

        .success-icon {
            width: 80px;
            height: 80px;
            background: #d1e7dd;
            color: #198754;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 42px;
            margin: 0 auto 20px;
        }

        .status-box {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin: 25px 0;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark px-4 py-3">
    <span class="navbar-brand mb-0">
        Online Examination Portal
    </span>

    <a href="logout.php" class="btn btn-danger btn-sm">
        Logout
    </a>
</nav>

<div class="container">

    <div class="success-card">

        <div class="success-icon">
            &#10003;
        </div>

        <h3 class="text-success mb-3">
            Examination Submitted Successfully!
        </h3>

        <p class="text-muted">
            Your examination has been submitted successfully.
            Your answers have been saved and evaluated.
        </p>

        <div class="status-box">

            <h6 class="text-secondary">Examination</h6>

            <h5 class="mb-3">
                <?= clean($attempt['exam_name']) ?>
            </h5>

            <hr>

            <div class="d-flex justify-content-between mb-2">
                <span>Submission Status</span>
                <strong class="text-success">Completed</strong>
            </div>

            <div class="d-flex justify-content-between">
                <span>Result Status</span>
                <strong class="text-warning">
                    Awaiting Publication
                </strong>
            </div>

        </div>

        <div class="alert alert-info">
            Your result will be available after the
            administrator publishes it.
        </div>

        <a href="dashboard.php"
           class="btn btn-primary px-4">
            Back to Dashboard
        </a>

    </div>

</div>

</body>
</html>
