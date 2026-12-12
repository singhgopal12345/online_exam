
<?php
require_once "../config/db.php";
requireStudent();

$student_id = $_SESSION['student_id'];
$exam_id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare(
    "SELECT * FROM exams
     WHERE id=? AND status='active'"
);
$stmt->bind_param("i", $exam_id);
$stmt->execute();
$exam = $stmt->get_result()->fetch_assoc();

if (!$exam) {
    die("Examination unavailable");
}

$now = time();

if ($exam['start_time'] && $now < strtotime($exam['start_time'])) {
    die("Examination has not started");
}

if ($exam['end_time'] && $now > strtotime($exam['end_time'])) {
    die("Examination has ended");
}

$conn->begin_transaction();

try {
    // Resume an existing ongoing attempt.
    $stmt = $conn->prepare(
        "SELECT id FROM exam_attempts
         WHERE student_id=? AND exam_id=?
         AND status='ongoing'
         LIMIT 1 FOR UPDATE"
    );
    $stmt->bind_param("ii", $student_id, $exam_id);
    $stmt->execute();

    $existing = $stmt->get_result()->fetch_assoc();

    if ($existing) {
        $attempt_id = (int)$existing['id'];
        $conn->commit();

        header("Location: examination.php?id=".$attempt_id);
        exit;
    }

    // Check retake permission.
    $stmt = $conn->prepare(
        "SELECT COUNT(*) total FROM exam_attempts
         WHERE student_id=? AND exam_id=?"
    );
    $stmt->bind_param("ii", $student_id, $exam_id);
    $stmt->execute();

    $count = (int)$stmt->get_result()
        ->fetch_assoc()['total'];

    if ($count > 0 && !$exam['allow_retake']) {
        throw new Exception("You have already attempted this exam");
    }

    $attempt_no = $count + 1;

    $stmt = $conn->prepare(
        "SELECT id FROM questions WHERE exam_id=?"
    );
    $stmt->bind_param("i", $exam_id);
    $stmt->execute();

    $question_result = $stmt->get_result();
    $question_ids = [];

    while ($q = $question_result->fetch_assoc()) {
        $question_ids[] = (int)$q['id'];
    }

    if (count($question_ids) < $exam['total_questions']) {
        throw new Exception("Not enough questions available");
    }

    if ($exam['shuffle_questions']) {
        shuffle($question_ids);
    }

    $question_ids = array_slice(
        $question_ids,
        0,
        (int)$exam['total_questions']
    );

    $start = date('Y-m-d H:i:s');
    $deadline = date(
        'Y-m-d H:i:s',
        time() + ((int)$exam['duration'] * 60)
    );

    if ($exam['end_time']) {
        $deadline = date(
            'Y-m-d H:i:s',
            min(strtotime($deadline), strtotime($exam['end_time']))
        );
    }

    $stmt = $conn->prepare(
        "INSERT INTO exam_attempts
        (student_id,exam_id,attempt_no,start_time,
         deadline,total_questions,status)
        VALUES (?,?,?,?,?,?,'ongoing')"
    );

    $total = count($question_ids);

    $stmt->bind_param(
        "iisssi",
        $student_id,
        $exam_id,
        $attempt_no,
        $start,
        $deadline,
        $total
    );

    $stmt->execute();

    $attempt_id = $conn->insert_id;

    $insert = $conn->prepare(
        "INSERT INTO attempt_questions
        (attempt_id,question_id,question_order,option_order)
        VALUES (?,?,?,?)"
    );

    foreach ($question_ids as $index => $qid) {

        $options = ['A','B','C','D'];

        if ($exam['shuffle_options']) {
            shuffle($options);
        }

        $option_json = json_encode($options);
        $order = $index + 1;

        $insert->bind_param(
            "iiis",
            $attempt_id,
            $qid,
            $order,
            $option_json
        );

        $insert->execute();
    }

    $conn->commit();

    header("Location: examination.php?id=".$attempt_id);
    exit;

} catch (Throwable $e) {

    $conn->rollback();
    die(clean($e->getMessage()));
}
?>
