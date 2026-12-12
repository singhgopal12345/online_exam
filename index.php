
<?php
require_once "config/db.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Online Examination Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow mx-auto p-5 text-center"
         style="max-width:600px">

        <h2>Online Examination Portal</h2>
        <p>Welcome to the online examination system.</p>

        <a href="student/login.php"
           class="btn btn-primary mb-3">
           Student Login
        </a>

        <a href="admin/login.php"
           class="btn btn-dark">
           Admin Login
        </a>

    </div>
</div>

</body>
</html>
