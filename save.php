<?php
$servername = "localhost"; // Change if needed
$username = "root"; // Your DB username
$password = ""; // Your DB password
$dbname = "love_calculator"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get POST data
$name1 = $_POST['name1'] ?? '';
$name2 = $_POST['name2'] ?? '';
$score = $_POST['score'] ?? '';

if ($name1 && $name2 && $score !== '') {
    $stmt = $conn->prepare("INSERT INTO results (name1, name2, score) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $name1, $name2, $score);
    $stmt->execute();
    $stmt->close();
}

$conn->close();
?>
