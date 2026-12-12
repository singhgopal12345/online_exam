
<?php
require_once "../config/db.php";
requireAdmin();

if (isset($_POST['add'])) {
    $name = trim($_POST['subject_name']);
    $description = trim($_POST['description']);

    if ($name !== '') {
        $stmt = $conn->prepare(
            "INSERT INTO subjects (subject_name,description)
             VALUES (?,?)"
        );
        $stmt->bind_param("ss", $name, $description);
        $stmt->execute();
    }

    header("Location: subjects.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    $stmt = $conn->prepare(
        "DELETE FROM subjects WHERE id=?"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: subjects.php");
    exit;
}

$subjects = $conn->query(
    "SELECT * FROM subjects ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Subjects</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">

    <a href="dashboard.php">← Dashboard</a>
    <h3 class="my-3">Subject Management</h3>

    <div class="card p-4 mb-4">
        <form method="POST">

            <input name="subject_name"
                   class="form-control mb-3"
                   placeholder="Subject Name" required>

            <textarea name="description"
                      class="form-control mb-3"
                      placeholder="Description"></textarea>

            <button name="add" class="btn btn-primary">
                Add Subject
            </button>

        </form>
    </div>

    <div class="card p-3">
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>Subject</th>
                <th>Description</th>
                <th>Action</th>
            </tr>

            <?php while ($row = $subjects->fetch_assoc()): ?>
            <tr>
                <td><?= (int)$row['id'] ?></td>
                <td><?= clean($row['subject_name']) ?></td>
                <td><?= clean($row['description']) ?></td>
                <td>
                    <a href="?delete=<?= (int)$row['id'] ?>"
                       onclick="return confirm('Delete subject?')"
                       class="btn btn-danger btn-sm">
                       Delete
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

</div>
</body>
</html>
