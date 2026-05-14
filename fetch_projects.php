<?php
$servername = "127.0.0.1";
$username = "root";
$password = "";
$database = "portfolio_db";
$port = 3307;

$conn = new mysqli($servername, $username, $password, $database, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM projects";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    echo "
        <div class='project-card'>
            <h3>" . $row['title'] . "</h3>
            <p>" . $row['description'] . "</p>
        </div>
    ";
}

$conn->close();
?>