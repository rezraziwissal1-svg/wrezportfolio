<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("127.0.0.1", "root", "", "portfolio_db", 3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* ADD PROJECT */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_project'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];

    $sql = "INSERT INTO projects (title, description) VALUES ('$title', '$description')";
    $conn->query($sql);
}

/* DELETE PROJECT */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $sql = "DELETE FROM projects WHERE id = $id";
    $conn->query($sql);

    header("Location: dashboard.php");
    exit();
}

$projects = $conn->query("SELECT * FROM projects");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<section>
    <h1>Admin Dashboard</h1>

    <a href="logout.php">
        <button>Logout</button>
    </a>

    <br><br>

    <h2>Add New Project</h2>

    <form method="POST">
        <input type="text" name="title" placeholder="Project Title" required>

        <textarea name="description" placeholder="Project Description" required></textarea>

        <button type="submit" name="add_project">Add Project</button>
    </form>
</section>

<section>
    <h2>Manage Projects</h2>

    <?php while($row = $projects->fetch_assoc()) { ?>

        <div class="project-card">
            <h3><?php echo $row['title']; ?></h3>
            <p><?php echo $row['description']; ?></p>

            <a href="dashboard.php?delete=<?php echo $row['id']; ?>"
               onclick="return confirm('Are you sure you want to delete this project?');">
                <button>Delete</button>
            </a>
        </div>

        <br>

    <?php } ?>

</section>

</body>
</html>