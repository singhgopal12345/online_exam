
<?php
require_once "../config/db.php";

if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare(
        "SELECT id, password FROM admins
         WHERE email = ? AND status = 1"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $admin = $stmt->get_result()->fetch_assoc();

    if ($admin && password_verify(
        $password,
        $admin['password']
    )) {
        session_regenerate_id(true);

        $_SESSION['admin_id'] = $admin['id'];

        header("Location: dashboard.php");
        exit;
    }

    $error = "Invalid login credentials";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4 mx-auto" style="max-width:400px">

        <h3 class="text-center">Admin Login</h3>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <?= clean($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <input type="email" name="email"
                   class="form-control mb-3"
                   placeholder="Email" required>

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
