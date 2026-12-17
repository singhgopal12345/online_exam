<?php
require_once __DIR__ . "/../config/db.php";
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Online Examination Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <style>
        body {
            background: #f4f6f9;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }
        .navbar {
            background: #16213e;
        }
        .navbar-brand {
            font-weight: 600;
        }
        .welcome-box {
            background: linear-gradient(135deg, #1d5bd6, #0f2557);
            color: #ffffff;
            border-radius: 12px;
            padding: 24px;
        }
        .stat-card {
            border: 1px solid #e3e8ee;
            border-radius: 10px;
            background: #ffffff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }
        .exam-card {
            border: 1px solid #e3e8ee;
            border-radius: 10px;
            background: #ffffff;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .exam-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
        }
        .section-title {
            font-weight: 700;
            color: #16213e;
        }
        .profile-label {
            font-size: 0.8rem;
            color: #64748b;
            display: block;
        }
        .table th {
            white-space: nowrap;
        }
        footer {
            color: #64748b;
            text-align: center;
            padding: 20px;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid px-4">
        <a class="navbar-brand" href="dashboard.php">
            Online Examination Portal
        </a>
        <div class="ms-auto d-flex align-items-center gap-3">
            <span class="text-light small">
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

<div class="container py-4">

    <!-- Welcome Banner -->
    <div class="welcome-box mb-4">
        <h3 class="fw-bold mb-1">
            Welcome, <?= clean($student['student_name']) ?>!
        </h3>
        <p class="mb-0 opacity-75">
            Attend your active examinations and review your published results.
        </p>
    </div>

    <!-- Student Information -->
    <div class="card stat-card p-3 mb-4">
        <h5 class="section-title mb-3">
            Student Information
        </h5>
        <div class="row g-3">
            <div class="col-md-3 col-sm-6">
                <span class="profile-label">Student Name</span>
                <div class="fw-medium"><?= clean($student['student_name']) ?></div>
            </div>
            <div class="col-md-3 col-sm-6">
                <span class="profile-label">Roll Number</span>
                <div class="fw-medium"><?= clean($student['roll_no']) ?></div>
            </div>
            <div class="col-md-3 col-sm-6">
                <span class="profile-label">Email</span>
                <div class="fw-medium"><?= clean($student['email']) ?></div>
            </div>
            <div class="col-md-3 col-sm-6">
                <span class="profile-label">Mobile</span>
                <div class="fw-medium"><?= clean($student['mobile'] ?? '-') ?></div>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="card stat-card p-4">
                <div class="text-secondary small">Available Exams</div>
                <div class="fs-2 fw-bold text-primary"><?= $total_exams ?></div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card stat-card p-4">
                <div class="text-secondary small">Total Attempts</div>
                <div class="fs-2 fw-bold text-primary"><?= $total_attempts ?></div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card stat-card p-4">
                <div class="text-secondary small">Published Results</div>
                <div class="fs-2 fw-bold text-info"><?= $total_results ?></div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card stat-card p-4">
                <div class="text-secondary small">Average Percentage</div>
                <div class="fs-2 fw-bold text-success"><?= number_format($average_percentage, 2) ?>%</div>
            </div>
        </div>
    </div>

    <!-- Available Examinations -->
    <h4 class="section-title mb-3">
        Available Examinations
    </h4>

    <div class="row g-3 mb-5">
        <?php if (count($exam_list) > 0): ?>
            <?php foreach ($exam_list as $exam): ?>
                <?php
                $attempt_count = (int)$exam['attempt_count'];
                $allow_retake  = (int)$exam['allow_retake'];
                $ongoing_count = (int)$exam['ongoing_count'];
                $can_start     = ($attempt_count == 0 || $allow_retake == 1);
                ?>
                <div class="col-md-4 col-lg-3">
                    <div class="card exam-card p-3">
                        <div class="d-flex flex-column flex-grow-1">
                            <?php if ($ongoing_count > 0): ?>
                                <span class="badge bg-warning text-dark align-self-start mb-2">
                                    Examination In Progress
                                </span>
                            <?php elseif ($attempt_count == 0): ?>
                                <span class="badge bg-success align-self-start mb-2">
                                    New Examination
                                </span>
                            <?php elseif ($allow_retake == 1): ?>
                                <span class="badge bg-info text-dark align-self-start mb-2">
                                    Retake Available
                                </span>
                            <?php else: ?>
                                <span class="badge bg-secondary align-self-start mb-2">
                                    Already Attempted
                                </span>
                            <?php endif; ?>

                            <h5 class="fw-bold mb-1">
                                <?= clean($exam['exam_name']) ?>
                            </h5>
                            <p class="text-secondary small mb-2">
                                Subject: <?= clean($exam['subject_name']) ?>
                            </p>

                            <hr class="my-2">

                            <p class="mb-1 small">
                                <strong>Duration:</strong> <?= (int)$exam['duration'] ?> Minutes
                            </p>
                            <p class="mb-1 small">
                                <strong>Questions:</strong> <?= (int)$exam['total_questions'] ?>
                            </p>
                            <p class="mb-1 small">
                                <strong>Total Marks:</strong> <?= clean($exam['total_marks']) ?>
                            </p>
                            <p class="mb-1 small">
                                <strong>Your Attempts:</strong> <?= $attempt_count ?>
                            </p>
                            <p class="mb-3 small">
                                <strong>Retake:</strong> <?= $allow_retake ? 'Allowed' : 'Not Allowed' ?>
                            </p>
                        </div>

                        <div class="mt-auto">
                            <?php if ($ongoing_count > 0): ?>
                                <a href="start_exam.php?id=<?= (int)$exam['id'] ?>"
                                   class="btn btn-warning text-dark fw-medium w-100">
                                    Resume Examination
                                </a>
                            <?php elseif ($can_start): ?>
                                <a href="start_exam.php?id=<?= (int)$exam['id'] ?>"
                                   class="btn btn-primary w-100">
                                    <?= $attempt_count > 0 ? 'Retake Examination' : 'Start Examination' ?>
                                </a>
                            <?php else: ?>
                                <button type="button" class="btn btn-secondary w-100" disabled>
                                    Already Attempted
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info mb-0">
                    No examinations are currently available.
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Result History -->
    <h4 class="section-title mb-3">
        My Examination Results
    </h4>

    <div class="card stat-card p-3 mb-4">
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle mb-0">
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
                                <td><?= $index + 1 ?></td>
                                <td><?= clean($r['exam_name']) ?></td>
                                <td><?= clean($r['subject_name']) ?></td>
                                <td><?= clean($r['total_marks']) ?></td>
                                <td><?= clean($r['obtained_marks']) ?></td>
                                <td><?= number_format((float)$r['percentage'], 2) ?>%</td>
                                <td>
                                    <?php if ($r['result_status'] == 'pass'): ?>
                                        <span class="badge bg-success">PASS</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">FAIL</span>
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
                            <td colspan="8" class="text-center text-secondary p-4">
                                No published examination results available.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<footer>
    Online Examination Portal | &copy; <?= date('Y') ?> All Rights Reserved
</footer>

</body>
</html>