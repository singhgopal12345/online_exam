
<?php
require_once "../config/db.php";
requireStudent();

$student_id = (int)$_SESSION['student_id'];

// ========================================
// 1. FETCH STUDENT DETAILS
// ========================================

$stmt = $conn->prepare(
    "SELECT id, student_name, roll_no, email, mobile
     FROM students
     WHERE id = ? AND status = 1"
);

$stmt->bind_param("i", $student_id);
$stmt->execute();

$student = $stmt->get_result()->fetch_assoc();

if (!$student) {
    session_unset();
    session_destroy();

    header("Location: login.php");
    exit;
}

// ========================================
// 2. FETCH AVAILABLE EXAMINATIONS
// ========================================

$stmt = $conn->prepare(
    "SELECT
        e.*,
        s.subject_name,

        (SELECT COUNT(*)
         FROM exam_attempts a
         WHERE a.exam_id = e.id
         AND a.student_id = ?
        ) AS attempt_count,

        (SELECT COUNT(*)
         FROM exam_attempts a
         WHERE a.exam_id = e.id
         AND a.student_id = ?
         AND a.status = 'ongoing'
        ) AS ongoing_count

     FROM exams e

     JOIN subjects s
        ON s.id = e.subject_id

     WHERE e.status = 'active'

     AND (
        e.start_time IS NULL
        OR e.start_time <= NOW()
     )

     AND (
        e.end_time IS NULL
        OR e.end_time >= NOW()
     )

     ORDER BY e.id DESC"
);

$stmt->bind_param(
    "ii",
    $student_id,
    $student_id
);

$stmt->execute();

$exams = $stmt->get_result();

// Store examinations
$exam_list = [];

while ($exam = $exams->fetch_assoc()) {
    $exam_list[] = $exam;
}

// ========================================
// 3. FETCH PUBLISHED RESULTS
// ========================================

$stmt = $conn->prepare(
    "SELECT
        r.id,
        r.attempt_id,
        r.total_marks,
        r.obtained_marks,
        r.percentage,
        r.result_status,
        r.created_at,
        e.exam_name,
        s.subject_name

     FROM results r

     JOIN exams e
        ON e.id = r.exam_id

     JOIN subjects s
        ON s.id = e.subject_id

     WHERE r.student_id = ?
     AND r.published = 1

     ORDER BY r.id DESC"
);

$stmt->bind_param("i", $student_id);
$stmt->execute();

$result_data = $stmt->get_result();

// Store results
$history = [];

while ($row = $result_data->fetch_assoc()) {
    $history[] = $row;
}

// ========================================
// 4. DASHBOARD STATISTICS
// ========================================

$total_exams = count($exam_list);

$total_results = count($history);

$passed = 0;
$failed = 0;
$total_percentage = 0;

foreach ($history as $row) {

    if ($row['result_status'] == 'pass') {
        $passed++;
    } else {
        $failed++;
    }

    $total_percentage += (float)$row['percentage'];
}

$average_percentage = $total_results > 0
    ? $total_percentage / $total_results
    : 0;

// ========================================
// 5. FETCH TOTAL ATTEMPTS
// ========================================

$stmt = $conn->prepare(
    "SELECT COUNT(*) AS total
     FROM exam_attempts
     WHERE student_id = ?"
);

$stmt->bind_param("i", $student_id);
$stmt->execute();

$total_attempts = (int)$stmt->get_result()
    ->fetch_assoc()['total'];

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Student Dashboard - Online Examination Portal</title>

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

.navbar-brand {
    font-weight: bold;
}

.welcome-box {
    background: linear-gradient(
        135deg,
        #2563eb,
        #172554
    );
    color: white;
    border-radius: 12px;
    padding: 25px;
}

.stat-card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.exam-card {
    border: none;
    border-radius: 12px;
    transition: 0.2s;
    height: 100%;
}

.exam-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.section-title {
    font-weight: bold;
    color: #172554;
}

.profile-info {
    color: #64748b;
}

.table th {
    white-space: nowrap;
}

footer {
    color: #64748b;
    text-align: center;
    padding: 20px;
}

</style>

</head>

<body>

<!-- ==================================
     NAVIGATION
=================================== -->

<nav class="navbar navbar-expand-lg navbar-dark">

    <div class="container-fluid px-4">

        <a class="navbar-brand" href="dashboard.php">
            Online Examination Portal
        </a>

        <div class="ms-auto">

            <span class="text-white me-3">
                <?= clean($student['student_name']) ?>
            </span>

            <a href="logout.php"
               class="btn btn-danger btn-sm"
               onclick="return confirm('Are you sure you want to logout?')">

                Logout

            </a>

        </div>

    </div>

</nav>


<div class="container-fluid px-4 py-4">

<!-- ==================================
     WELCOME
=================================== -->

<div class="welcome-box mb-4">

    <h3>
        Welcome, <?= clean($student['student_name']) ?>!
    </h3>

    <p class="mb-0">
        Attend your examinations and check your examination results.
    </p>

</div>


<!-- ==================================
     STUDENT INFORMATION
=================================== -->

<div class="card stat-card p-3 mb-4">

    <h5 class="section-title">
        Student Information
    </h5>

    <div class="row">

        <div class="col-md-3 mb-2">
            <small class="profile-info">Student Name</small>

            <div>
                <?= clean($student['student_name']) ?>
            </div>
        </div>

        <div class="col-md-3 mb-2">
            <small class="profile-info">Roll Number</small>

            <div>
                <?= clean($student['roll_no']) ?>
            </div>
        </div>

        <div class="col-md-3 mb-2">
            <small class="profile-info">Email</small>

            <div>
                <?= clean($student['email']) ?>
            </div>
        </div>

        <div class="col-md-3 mb-2">
            <small class="profile-info">Mobile</small>

            <div>
                <?= clean($student['mobile'] ?? '') ?>
            </div>
        </div>

    </div>

</div>


<!-- ==================================
     STATISTICS
=================================== -->

<div class="row g-3 mb-5">

    <div class="col-md-3">

        <div class="card stat-card p-4">

            <h6 class="text-secondary">
                Available Exams
            </h6>

            <h2 class="text-primary">
                <?= $total_exams ?>
            </h2>

        </div>

    </div>


    <div class="col-md-3">

        <div class="card stat-card p-4">

            <h6 class="text-secondary">
                Total Attempts
            </h6>

            <h2 class="text-primary">
                <?= $total_attempts ?>
            </h2>

        </div>

    </div>


    <div class="col-md-3">

        <div class="card stat-card p-4">

            <h6 class="text-secondary">
                Published Results
            </h6>

            <h2 class="text-info">
                <?= $total_results ?>
            </h2>

        </div>

    </div>


    <div class="col-md-3">

        <div class="card stat-card p-4">

            <h6 class="text-secondary">
                Average Percentage
            </h6>

            <h2 class="text-success">
                <?= number_format($average_percentage, 2) ?>%
            </h2>

        </div>

    </div>

</div>


<!-- ==================================
     AVAILABLE EXAMINATIONS
=================================== -->

<h4 class="section-title mb-3">
    Available Examinations
</h4>

<div class="row g-3 mb-5">

<?php if (count($exam_list) > 0): ?>

    <?php foreach ($exam_list as $exam): ?>

        <?php

        $attempt_count = (int)$exam['attempt_count'];

        $allow_retake = (int)$exam['allow_retake'];

        $ongoing_count = (int)$exam['ongoing_count'];

        $can_start = (
            $attempt_count == 0 ||
            $allow_retake == 1
        );

        ?>

        <div class="col-md-4 col-lg-3">

            <div class="card exam-card shadow-sm p-3">

                <?php if ($ongoing_count > 0): ?>

                    <span class="badge bg-warning text-dark mb-3">
                        Examination In Progress
                    </span>

                <?php elseif ($attempt_count == 0): ?>

                    <span class="badge bg-success mb-3">
                        New Examination
                    </span>

                <?php elseif ($allow_retake == 1): ?>

                    <span class="badge bg-info text-dark mb-3">
                        Retake Available
                    </span>

                <?php else: ?>

                    <span class="badge bg-secondary mb-3">
                        Already Attempted
                    </span>

                <?php endif; ?>


                <h5>
                    <?= clean($exam['exam_name']) ?>
                </h5>

                <p class="text-secondary mb-2">

                    Subject:
                    <?= clean($exam['subject_name']) ?>

                </p>

                <hr>

                <p class="mb-2">

                    <strong>Duration:</strong>

                    <?= (int)$exam['duration'] ?> Minutes

                </p>

                <p class="mb-2">

                    <strong>Questions:</strong>

                    <?= (int)$exam['total_questions'] ?>

                </p>

                <p class="mb-2">

                    <strong>Total Marks:</strong>

                    <?= clean($exam['total_marks']) ?>

                </p>

                <p class="mb-2">

                    <strong>Your Attempts:</strong>

                    <?= $attempt_count ?>

                </p>

                <p class="mb-3">

                    <strong>Retake:</strong>

                    <?= $allow_retake ? 'Allowed' : 'Not Allowed' ?>

                </p>


                <!-- EXAMINATION BUTTON -->

                <?php if ($ongoing_count > 0): ?>

                    <a href="javascript:void(0)"
                       class="btn btn-warning w-100"
                       onclick="return false;"
                       title="Resume the existing examination">

                        Examination In Progress

                    </a>

                    <a href="start_exam.php?id=<?= (int)$exam['id'] ?>"
                       class="btn btn-outline-primary w-100 mt-2">

                        Resume Examination

                    </a>

                <?php elseif ($can_start): ?>

                    <a href="start_exam.php?id=<?= (int)$exam['id'] ?>"
                       class="btn btn-primary w-100">

                        <?= $attempt_count > 0
                            ? 'Retake Examination'
                            : 'Start Examination' ?>

                    </a>

                <?php else: ?>

                    <button class="btn btn-secondary w-100"
                            disabled>

                        Already Attempted

                    </button>

                <?php endif; ?>

            </div>

        </div>

    <?php endforeach; ?>

<?php else: ?>

    <div class="col-12">

        <div class="alert alert-info">
            No examinations are currently available.
        </div>

    </div>

<?php endif; ?>

</div>


<!-- ==================================
     RESULT HISTORY
=================================== -->

<h4 class="section-title mb-3">
    My Examination Results
</h4>

<div class="card stat-card p-3 mb-4">

    <div class="table-responsive">

        <table class="table table-bordered table-striped align-middle">

            <thead class="table-dark">

                <tr>

                    <th>Sl No.</th>
                    <th>Examination</th>
                    <th>Subject</th>
                    <th>Total Marks</th>
                    <th>Obtained Marks</th>
                    <th>Percentage</th>
                    <th>Result</th>
                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

            <?php if (count($history) > 0): ?>

                <?php foreach ($history as $index => $r): ?>

                    <tr>

                        <td>
                            <?= $index + 1 ?>
                        </td>

                        <td>
                            <?= clean($r['exam_name']) ?>
                        </td>

                        <td>
                            <?= clean($r['subject_name']) ?>
                        </td>

                        <td>
                            <?= clean($r['total_marks']) ?>
                        </td>

                        <td>
                            <?= clean($r['obtained_marks']) ?>
                        </td>

                        <td>
                            <?= number_format(
                                $r['percentage'], 2
                            ) ?>%
                        </td>

                        <td>

                            <?php if ($r['result_status'] == 'pass'): ?>

                                <span class="badge bg-success">
                                    PASS
                                </span>

                            <?php else: ?>

                                <span class="badge bg-danger">
                                    FAIL
                                </span>

                            <?php endif; ?>

                        </td>

                        <td>

                            <a href="result.php?id=<?= (int)$r['attempt_id'] ?>"
                               class="btn btn-primary btn-sm">

                                View Result

                            </a>

                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>

                    <td colspan="8"
                        class="text-center text-secondary p-4">

                        No published examination results available.

                    </td>

                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

</div>


<!-- ==================================
     FOOTER
=================================== -->

<footer>

    Online Examination Portal |

    &copy; <?= date('Y') ?> All Rights Reserved

</footer>

</body>
</html>
