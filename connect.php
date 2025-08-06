<?php
// Database configuration
$host = "localhost:3306";
$username = "root";
$password = "";
$database = "food4you";

// Enable error reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Create connection
$conn = new mysqli("localhost:3308", "root", "", "food4you");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name   = trim($_POST['name']);
    $email  = trim($_POST['email']);
    $date   = $_POST['date'];
    $time   = $_POST['time'];
    $people = trim($_POST['people']);

    $stmt = $conn->prepare("INSERT INTO reservations (name, email, date, time, people) VALUES (?, ?, ?, ?, ?)");
    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("sssss", $name, $email, $date, $time, $people);

    if ($stmt->execute()) {
        // Redirect to thank you page
        header("Location: thankyou.html");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
