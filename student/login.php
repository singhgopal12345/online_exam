
<?php
require_once "../config/db.php";

if (isset($_SESSION['student_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $roll = trim($_POST['roll_no']);
    $password = $_POST['password'];

    $stmt = $conn->prepare(
        "SELECT id,password FROM students
         WHERE roll_no=? AND status=1"
    );

    $stmt->bind_param("s", $roll);
    $stmt->execute();

    $student = $stmt->get_result()->fetch_assoc();

    if ($student && password_verify(
        $password,
        $student['password']
    )) {

        session_regenerate_id(true);

        $_SESSION['student_id'] = $student['id'];

        header("Location: dashboard.php");
        exit;

    } else {
        $error = "Invalid roll number or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4 mx-auto"
         style="max-width:400px">

        <h3 class="text-center">Student Login</h3>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <?= clean($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <input name="roll_no"
                   class="form-control mb-3"
                   placeholder="Roll Number" required>

            <input type="password" name="password"
                   class="form-control mb-3"
                   placeholder="Password" required>

            <button class="btn btn-primary w-100">
                Login
            </button>

        </form>
    </div>
</div>

</body>
</html>
