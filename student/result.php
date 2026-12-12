
<?php
require_once "../config/db.php";
requireStudent();

$student_id = $_SESSION['student_id'];
$attempt_id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare(
    "SELECT r.*,e.exam_name,
            a.correct_answers,a.wrong_answers,
            a.unanswered,a.status,a.submitted_at
     FROM results r
     JOIN exams e ON e.id=r.exam_id
     JOIN exam_attempts a ON a.id=r.attempt_id
     WHERE r.attempt_id=? AND r.student_id=?
     AND r.published=1"
);

$stmt->bind_param("ii", $attempt_id, $student_id);
$stmt->execute();

$result = $stmt->get_result()->fetch_assoc();

if (!$result) {
    die("Result not available or not published");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Examination Result</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="card shadow p-4 mx-auto"
         style="max-width:650px">

        <h3 class="text-center">Examination Result</h3>

        <h5 class="text-center mt-3">
            <?= clean($result['exam_name']) ?>
        </h5>

        <hr>

        <div class="row text-center">

            <div class="col-6 p-3">
                <h6>Total Marks</h6>
                <h3><?= clean($result['total_marks']) ?></h3>
            </div>

            <div class="col-6 p-3">
                <h6>Obtained Marks</h6>
                <h3><?= clean($result['obtained_marks']) ?></h3>
            </div>

            <div class="col-6 p-3">
                <h6>Correct Answers</h6>
                <h3 class="text-success">
                    <?= (int)$result['correct_answers'] ?>
                </h3>
            </div>

            <div class="col-6 p-3">
                <h6>Wrong Answers</h6>
                <h3 class="text-danger">
                    <?= (int)$result['wrong_answers'] ?>
                </h3>
            </div>

            <div class="col-6 p-3">
                <h6>Unanswered</h6>
                <h3><?= (int)$result['unanswered'] ?></h3>
            </div>

            <div class="col-6 p-3">
                <h6>Percentage</h6>
                <h3><?= number_format($result['percentage'],2) ?>%</h3>
            </div>

        </div>

        <hr>

        <h4 class="text-center">
            Result:
            <span class="<?= $result['result_status']=='pass'
                ? 'text-success' : 'text-danger' ?>">
                <?= strtoupper(clean($result['result_status'])) ?>
            </span>
        </h4>

        <a href="dashboard.php"
           class="btn btn-primary mt-3">
            Back to Dashboard
        </a>

    </div>

</div>
</body>
</html>
