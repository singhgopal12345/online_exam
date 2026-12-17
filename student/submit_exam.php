
<?php
require_once "../config/db.php";
requireStudent();

$student_id = $_SESSION['student_id'];

$attempt_id = (int)(
    $_POST['attempt_id'] ??
    $_GET['id'] ??
    0
);

$conn->begin_transaction();

try {

    $stmt = $conn->prepare(
        "SELECT a.*,e.total_marks,e.passing_marks
         FROM exam_attempts a
         JOIN exams e ON e.id=a.exam_id
         WHERE a.id=? AND a.student_id=?
         FOR UPDATE"
    );

    $stmt->bind_param("ii", $attempt_id, $student_id);
    $stmt->execute();

    $attempt = $stmt->get_result()->fetch_assoc();

    if (!$attempt) {
        throw new Exception("Invalid attempt");
    }

    // Submission is idempotent.
    if ($attempt['status'] !== 'ongoing') {
        $conn->commit();

        header("Location: result.php?id=".$attempt_id);
        exit;
    }

    $deadlinePassed = strtotime($attempt['deadline']) <= time();

    // Do not allow early automatic GET submission.
    if (
        $_SERVER['REQUEST_METHOD'] !== 'POST' &&
        !$deadlinePassed
    ) {
        throw new Exception("Examination time is not over");
    }

    // Calculate answers using database values.
    $stmt = $conn->prepare(
        "SELECT q.id,q.correct_answer,q.marks,
                q.negative_marks,sa.selected_answer
         FROM attempt_questions aq
         JOIN questions q ON q.id=aq.question_id
         LEFT JOIN student_answers sa
           ON sa.attempt_id=aq.attempt_id
           AND sa.question_id=aq.question_id
         WHERE aq.attempt_id=?"
    );

    $stmt->bind_param("i", $attempt_id);
    $stmt->execute();

    $answers = $stmt->get_result();

    $correct = 0;
    $wrong = 0;
    $unanswered = 0;
    $attempted = 0;
    $score = 0;

    $update = $conn->prepare(
        "UPDATE student_answers
         SET is_correct=?,marks_obtained=?
         WHERE attempt_id=? AND question_id=?"
    );

    while ($row = $answers->fetch_assoc()) {

        $selected = $row['selected_answer'];

        if ($selected === null || $selected === '') {

            $unanswered++;

            continue;
        }

        $attempted++;

        $isCorrect = ($selected === $row['correct_answer']);

        if ($isCorrect) {
            $correct++;
            $marks = (float)$row['marks'];
        } else {
            $wrong++;
            $marks = -(float)$row['negative_marks'];
        }

        $score += $marks;

        $flag = $isCorrect ? 1 : 0;
        $qid = (int)$row['id'];

        $update->bind_param(
            "idii",
            $flag,
            $marks,
            $attempt_id,
            $qid
        );

        $update->execute();
    }

    $total = (float)$attempt['total_marks'];

    $percentage = $total > 0
        ? ($score / $total) * 100
        : 0;

    $result_status =
        $score >= (float)$attempt['passing_marks']
        ? 'pass'
        : 'fail';

    $status = $deadlinePassed
        ? 'auto_submitted'
        : 'submitted';

    $now = date('Y-m-d H:i:s');

    $stmt = $conn->prepare(
        "UPDATE exam_attempts SET
         end_time=?,
         submitted_at=?,
         attempted_questions=?,
         correct_answers=?,
         wrong_answers=?,
         unanswered=?,
         score=?,
         status=?
         WHERE id=?"
    );

    $stmt->bind_param(
        "ssiiiidsi",
        $now,
        $now,
        $attempted,
        $correct,
        $wrong,
        $unanswered,
        $score,
        $status,
        $attempt_id
    );

    $stmt->execute();

    $stmt = $conn->prepare(
        "INSERT INTO results
        (attempt_id,student_id,exam_id,total_marks,
         obtained_marks,percentage,result_status)
        VALUES (?,?,?,?,?,?,?)
        ON DUPLICATE KEY UPDATE
        obtained_marks=VALUES(obtained_marks),
        percentage=VALUES(percentage),
        result_status=VALUES(result_status)"
    );

    $exam_id = (int)$attempt['exam_id'];

    $stmt->bind_param(
        "iiiddds",
        $attempt_id,
        $student_id,
        $exam_id,
        $total,
        $score,
        $percentage,
        $result_status
    );

    $stmt->execute();

    $conn->commit();

    header("Location: submission_success.php?id=" . $attempt_id);
    exit;

} catch (Throwable $e) {

    $conn->rollback();
    http_response_code(400);

    die(clean($e->getMessage()));
}
?>
