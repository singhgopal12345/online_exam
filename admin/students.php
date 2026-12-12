
<?php
require_once "../config/db.php";
requireAdmin();

if (isset($_POST['add'])) {

    $name = trim($_POST['student_name']);
    $roll = trim($_POST['roll_no']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $password = password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );

    $stmt = $conn->prepare(
        "INSERT INTO students
        (student_name,roll_no,email,mobile,password)
        VALUES (?,?,?,?,?)"
    );

    $stmt->bind_param(
        "sssss",
        $name, $roll, $email, $mobile, $password
    );

    if (!$stmt->execute()) {
        $error = "Unable to create student. Check duplicate roll number or email.";
    } else {
        header("Location: students.php");
        exit;
    }
}

$students = $conn->query(
    "SELECT id,student_name,roll_no,email,mobile,status
     FROM students ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">

    <a href="dashboard.php">← Dashboard</a>
    <h3 class="my-3">Student Management</h3>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= clean($error) ?></div>
    <?php endif; ?>

    <div class="card p-4 mb-4">
        <form method="POST">

            <input name="student_name"
                   class="form-control mb-3"
                   placeholder="Student Name" required>

            <input name="roll_no"
                   class="form-control mb-3"
                   placeholder="Roll Number" required>

            <input type="email" name="email"
                   class="form-control mb-3"
                   placeholder="Email" required>

            <input name="mobile"
                   class="form-control mb-3"
                   placeholder="Mobile Number">

            <input type="password" name="password"
                   class="form-control mb-3"
                   placeholder="Password" minlength="8" required>

            <button name="add" class="btn btn-primary">
                Add Student
            </button>
        </form>
    </div>

    <div class="card p-3">
        <table class="table table-bordered">
            <tr>
                <th>Name</th>
                <th>Roll No</th>
                <th>Email</th>
                <th>Mobile</th>
            </tr>

            <?php while ($s = $students->fetch_assoc()): ?>
            <tr>
                <td><?= clean($s['student_name']) ?></td>
                <td><?= clean($s['roll_no']) ?></td>
                <td><?= clean($s['email']) ?></td>
                <td><?= clean($s['mobile']) ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

</div>
</body>
</html>
