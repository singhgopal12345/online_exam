
<?php
require_once "../config/db.php";
requireStudent();

$student_id = $_SESSION['student_id'];
$attempt_id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare(
    "SELECT a.*,e.exam_name
     FROM exam_attempts a
     JOIN exams e ON e.id=a.exam_id
     WHERE a.id=? AND a.student_id=?"
);
$stmt->bind_param("ii", $attempt_id, $student_id);
$stmt->execute();

$attempt = $stmt->get_result()->fetch_assoc();

if (!$attempt) {
    die("Invalid examination attempt");
}

if ($attempt['status'] !== 'ongoing') {
    header("Location: result.php?id=".$attempt_id);
    exit;
}

if (strtotime($attempt['deadline']) <= time()) {
    header("Location: submit_exam.php?id=".$attempt_id);
    exit;
}

$stmt = $conn->prepare(
    "SELECT aq.question_id,aq.question_order,
            aq.option_order,q.question,
            q.option_a,q.option_b,
            q.option_c,q.option_d,
            sa.selected_answer
     FROM attempt_questions aq
     JOIN questions q ON q.id=aq.question_id
     LEFT JOIN student_answers sa
       ON sa.attempt_id=aq.attempt_id
       AND sa.question_id=aq.question_id
     WHERE aq.attempt_id=?
     ORDER BY aq.question_order"
);

$stmt->bind_param("i", $attempt_id);
$stmt->execute();

$result = $stmt->get_result();
$questions = [];

while ($row = $result->fetch_assoc()) {
    $row['option_order'] = json_decode(
        $row['option_order'], true
    );

    if (!is_array($row['option_order'])) {
        $row['option_order'] = ['A','B','C','D'];
    }

    $questions[] = $row;
}

if (!$questions) {
    die("No questions assigned");
}

$deadline_ms = strtotime($attempt['deadline']) * 1000;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Examination</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body { background:#f4f6f9; }
        .question-card { min-height:300px; }
        .question-nav {
            width:42px;
            height:42px;
            margin:4px;
        }
        .option {
            display:block;
            border:1px solid #ddd;
            padding:12px;
            margin-bottom:10px;
            border-radius:8px;
            cursor:pointer;
        }
        .option:hover { background:#eef4ff; }
    </style>
</head>

<body>

<nav class="navbar navbar-dark bg-primary px-4">
    <span class="navbar-brand">
        <?= clean($attempt['exam_name']) ?>
    </span>

    <span class="text-white">
        Time: <strong id="timer">Loading...</strong>
    </span>
</nav>

<div class="container-fluid py-4">

    <div class="row">

        <div class="col-lg-9">

            <div class="card shadow-sm p-4 question-card">

                <div class="d-flex justify-content-between">
                    <h5 id="questionNumber"></h5>
                    <span class="badge bg-success">Online Exam</span>
                </div>

                <h5 id="questionText" class="my-4"></h5>

                <div id="options"></div>

                <div class="mt-auto d-flex justify-content-between">
                    <button class="btn btn-secondary"
                            id="previous">
                        Previous
                    </button>

                    <button class="btn btn-primary"
                            id="next">
                        Next
                    </button>
                </div>

            </div>
        </div>

        <div class="col-lg-3 mt-3 mt-lg-0">

            <div class="card p-3 shadow-sm">
                <h5>Question Palette</h5>

                <div id="palette" class="my-3"></div>

                <hr>

                <p>
                    <span class="badge bg-success">Green</span>
                    Answered
                </p>

                <p>
                    <span class="badge bg-secondary">Grey</span>
                    Not Answered
                </p>

                <button class="btn btn-danger w-100"
                        id="submitButton">
                    Submit Examination
                </button>
            </div>

        </div>

    </div>
</div>

<form id="submitForm" method="POST"
      action="submit_exam.php">
    <input type="hidden" name="attempt_id"
           value="<?= $attempt_id ?>">
</form>

<script>
const questions = <?= json_encode(
    $questions,
    JSON_HEX_TAG |
    JSON_HEX_APOS |
    JSON_HEX_QUOT |
    JSON_HEX_AMP
) ?>;

const attemptId = <?= $attempt_id ?>;
const deadline = <?= $deadline_ms ?>;

let current = 0;
let answers = {};

questions.forEach((q, i) => {
    answers[i] = q.selected_answer || "";
});

function renderQuestion() {

    const q = questions[current];

    document.getElementById('questionNumber').innerText =
        `Question ${current + 1} of ${questions.length}`;

    document.getElementById('questionText').innerText =
        q.question;

    const options = document.getElementById('options');
    options.innerHTML = "";

    const labels = ['A','B','C','D'];

    q.option_order.forEach((originalKey, index) => {

        const text = q['option_' + originalKey.toLowerCase()];
        const displayKey = labels[index];

        const label = document.createElement('label');
        label.className = 'option';

        const radio = document.createElement('input');

        radio.type = 'radio';
        radio.name = 'answer';
        radio.value = originalKey;
        radio.checked = answers[current] === originalKey;

        radio.addEventListener('change', () => {
            saveAnswer(originalKey);
        });

        label.appendChild(radio);
        label.appendChild(
            document.createTextNode(
                ' ' + displayKey + '. ' + text
            )
        );

        options.appendChild(label);
    });

    document.getElementById('previous').disabled =
        current === 0;

    document.getElementById('next').disabled =
        current === questions.length - 1;

    renderPalette();
}

function renderPalette() {

    const palette = document.getElementById('palette');
    palette.innerHTML = "";

    questions.forEach((q, i) => {

        const button = document.createElement('button');

        button.className =
            'btn question-nav ' +
            (answers[i] ? 'btn-success' : 'btn-secondary');

        button.innerText = i + 1;

        button.onclick = () => {
            current = i;
            renderQuestion();
        };

        palette.appendChild(button);
    });
}

async function saveAnswer(value) {

    answers[current] = value;
    renderPalette();

    const data = new URLSearchParams();

    data.append('attempt_id', attemptId);
    data.append('question_id', questions[current].question_id);
    data.append('answer', value);

    try {
        const response = await fetch('save_answer.php', {
            method: 'POST',
            headers: {
                'Content-Type':
                    'application/x-www-form-urlencoded'
            },
            body: data.toString()
        });

        const result = await response.json();

        if (!result.success) {
            alert(result.message);
        }
    } catch (error) {
        alert("Unable to save answer. Please check your connection.");
    }
}

document.getElementById('previous').onclick = () => {
    if (current > 0) {
        current--;
        renderQuestion();
    }
};

document.getElementById('next').onclick = () => {
    if (current < questions.length - 1) {
        current++;
        renderQuestion();
    }
};

document.getElementById('submitButton').onclick = () => {
    if (confirm("Are you sure you want to submit?")) {
        document.getElementById('submitForm').requestSubmit();
    }
};

function countdown() {

    const remaining = Math.max(
        0,
        Math.floor((deadline - Date.now()) / 1000)
    );

    const minutes = Math.floor(remaining / 60);
    const seconds = remaining % 60;

    document.getElementById('timer').innerText =
        String(minutes).padStart(2, '0') + ':' +
        String(seconds).padStart(2, '0');

    if (remaining <= 0) {
        document.getElementById('submitForm').requestSubmit();
    }
}

renderQuestion();
countdown();
setInterval(countdown, 1000);
</script>

</body>
</html>
