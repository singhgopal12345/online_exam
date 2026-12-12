
<?php
require_once "../config/db.php";
requireAdmin();

if (isset($_GET['publish'])) {

    $id = (int)$_GET['publish'];

    $stmt = $conn->prepare(
        "UPDATE results SET published=1 WHERE id=?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: results.php");
    exit;
}

$results = $conn->query(
    "SELECT r.*,s.student_name,s.roll_no,
            e.exam_name
     FROM results r
     JOIN students s ON s.id=r.student_id
     JOIN exams e ON e.id=r.exam_id
     ORDER BY r.id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Examination Results</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<div class="container-fluid py-4">

    <a href="dashboard.php">← Dashboard</a>

    <h3 class="my-3">Examination Results</h3>

    <div class="card p-3">

        <div class="table-responsive">
            <table class="table table-bordered table-striped">

                <tr>
                    <th>Student</th>
                    <th>Roll Number</th>
                    <th>Examination</th>
                    <th>Total Marks</th>
                    <th>Obtained Marks</th>
                    <th>Percentage</th>
                    <th>Result</th>
                    <th>Publish</th>
                </tr>

                <?php while ($r = $results->fetch_assoc()): ?>

                <tr>
                    <td><?= clean($r['student_name']) ?></td>
                    <td><?= clean($r['roll_no']) ?></td>
                    <td><?= clean($r['exam_name']) ?></td>
                    <td><?= clean($r['total_marks']) ?></td>
                    <td><?= clean($r['obtained_marks']) ?></td>
                    <td>
                        <?= number_format($r['percentage'],2) ?>%
                    </td>
                    <td><?= strtoupper(clean($r['result_status'])) ?></td>
                    <td>
                        <?php if (!$r['published']): ?>
                            <a href="?publish=<?= (int)$r['id'] ?>"
                               class="btn btn-success btn-sm">
                               Publish
                            </a>
                        <?php else: ?>
                            <span class="badge bg-success">Published</span>
                        <?php endif; ?>
                    </td>
                </tr>

                <?php endwhile; ?>

            </table>
        </div>

    </div>
</div>
</body>
</html>
