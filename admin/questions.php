
<?php
require_once "../config/db.php";
requireAdmin();

$exam_id = (int)($_GET['exam_id'] ?? 0);

$stmt = $conn->prepare(
    "SELECT * FROM exams WHERE id=?"
);
$stmt->bind_param("i", $exam_id);
$stmt->execute();
$exam = $stmt->get_result()->fetch_assoc();

if (!$exam) {
    die("Examination not found");
}

if (isset($_POST['add'])) {

    $question = trim($_POST['question']);
    $a = trim($_POST['option_a']);
    $b = trim($_POST['option_b']);
    $c = trim($_POST['option_c']);
    $d = trim($_POST['option_d']);
    $correct = $_POST['correct_answer'];
    $marks = (int)$_POST['marks'];
    $negative = (float)$_POST['negative_marks'];

    if (
        $question !== '' &&
        $a !== '' && $b !== '' &&
        $c !== '' && $d !== '' &&
        in_array($correct, ['A','B','C','D'], true) &&
        $marks > 0 && $negative >= 0
    ) {
        $stmt = $conn->prepare(
            "INSERT INTO questions
            (exam_id,question,option_a,option_b,
            option_c,option_d,correct_answer,marks,negative_marks)
            VALUES (?,?,?,?,?,?,?,?,?)"
        );

        $stmt->bind_param(
            "issssssid",
            $exam_id,
            $question,
            $a,
            $b,
            $c,
            $d,
            $correct,
            $marks,
            $negative
        );

        $stmt->execute();

        header("Location: questions.php?exam_id=".$exam_id);
        exit;
    }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    $stmt = $conn->prepare(
        "DELETE FROM questions WHERE id=? AND exam_id=?"
    );

    $stmt->bind_param("ii", $id, $exam_id);
    $stmt->execute();

    header("Location: questions.php?exam_id=".$exam_id);
    exit;
}

$stmt = $conn->prepare(
    "SELECT * FROM questions
     WHERE exam_id=? ORDER BY id DESC"
);
$stmt->bind_param("i", $exam_id);
$stmt->execute();
$questions = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Questions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">

    <a href="exams.php">← Back to Exams</a>

    <h3 class="my-3">
        Questions: <?= clean($exam['exam_name']) ?>
    </h3>

    <div class="card p-4 mb-4">

        <form method="POST">

            <label>Question</label>
            <textarea name="question"
                      class="form-control mb-3"
                      required></textarea>

            <label>Option A</label>
            <input name="option_a" class="form-control mb-3" required>

            <label>Option B</label>
            <input name="option_b" class="form-control mb-3" required>

            <label>Option C</label>
            <input name="option_c" class="form-control mb-3" required>

            <label>Option D</label>
            <input name="option_d" class="form-control mb-3" required>

            <label>Correct Answer</label>
            <select name="correct_answer" class="form-select mb-3">
                <option value="A">Option A</option>
                <option value="B">Option B</option>
                <option value="C">Option C</option>
                <option value="D">Option D</option>
            </select>

            <label>Marks</label>
            <input type="number" name="marks"
                   class="form-control mb-3"
                   value="1" min="1" required>

            <label>Negative Marks</label>
            <input type="number" name="negative_marks"
                   class="form-control mb-3"
                   value="0" min="0" step="0.01" required>

            <button name="add" class="btn btn-primary">
                Add Question
            </button>

        </form>
    </div>

    <div class="card p-3">
        <h5>Question List</h5>

        <?php while ($q = $questions->fetch_assoc()): ?>
            <div class="border rounded p-3 mb-3">

                <strong><?= clean($q['question']) ?></strong>

                <ol type="A">
                    <li><?= clean($q['option_a']) ?></li>
                    <li><?= clean($q['option_b']) ?></li>
                    <li><?= clean($q['option_c']) ?></li>
                    <li><?= clean($q['option_d']) ?></li>
                </ol>

                <p>
                    Correct: <?= clean($q['correct_answer']) ?>
                    | Marks: <?= (int)$q['marks'] ?>
                </p>

                <a href="?exam_id=<?= $exam_id ?>&delete=<?= (int)$q['id'] ?>"
                   onclick="return confirm('Delete this question?')"
                   class="btn btn-danger btn-sm">
                   Delete
                </a>
            </div>
        <?php endwhile; ?>

    </div>
</div>
</body>
</html>
