<?php

$servername = "127.0.0.1";
$username = "root";
$password = "";
$database = "portfolio_db";
$port = 3307;

/* DATABASE CONNECTION */

$conn = new mysqli(
    $servername,
    $username,
    $password,
    $database,
    $port
);

/* CHECK CONNECTION */

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* GET FORM DATA */

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

/* SQL INSERT */

$sql = "INSERT INTO contacts (name, email, message)
VALUES ('$name', '$email', '$message')";

/* EXECUTE */

if ($conn->query($sql) === TRUE) {

    echo "
    <h1>Message Sent Successfully!</h1>
    <a href='index.php'>Go Back</a>
    ";

} else {

    echo "Error: " . $conn->error;
}

$conn->close();

?>