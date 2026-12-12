
<?php
require_once "../config/db.php";
requireStudent();

header('Content-Type: application/json');

$student_id = $_SESSION['student_id'];

$attempt_id = (int)($_POST['attempt_id'] ?? 0);
$question_id = (int)($_POST['question_id'] ?? 0);
$answer = $_POST['answer'] ?? '';

if (!in_array($answer, ['A','B','C','D'], true)) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid answer'
    ]);
    exit;
}

$stmt = $conn->prepare(
    "SELECT id FROM exam_attempts
     WHERE id=? AND student_id=?
     AND status='ongoing'
     AND deadline > NOW()"
);

$stmt->bind_param("ii", $attempt_id, $student_id);
$stmt->execute();

if (!$stmt->get_result()->fetch_assoc()) {
    echo json_encode([
        'success' => false,
        'message' => 'Examination expired or unavailable'
    ]);
    exit;
}

$stmt = $conn->prepare(
    "SELECT id FROM attempt_questions
     WHERE attempt_id=? AND question_id=?"
);

$stmt->bind_param("ii", $attempt_id, $question_id);
$stmt->execute();

if (!$stmt->get_result()->fetch_assoc()) {
    echo json_encode([
        'success' => false,
        'message' => 'Question does not belong to this attempt'
    ]);
    exit;
}

$stmt = $conn->prepare(
    "INSERT INTO student_answers
    (attempt_id,question_id,selected_answer,answered_at)
    VALUES (?,?,?,NOW())
    ON DUPLICATE KEY UPDATE
    selected_answer=VALUES(selected_answer),
    answered_at=NOW()"
);

$stmt->bind_param(
    "iis",
    $attempt_id,
    $question_id,
    $answer
);

$stmt->execute();

echo json_encode([
    'success' => true,
    'message' => 'Answer saved'
]);
?>
