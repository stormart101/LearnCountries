<?php
session_start();

// Include database configuration
require_once 'dbconfig/config.php';

// Extract data from the request
$username = $_SESSION['username'];
$points = intval($_POST['points']); // Assuming you're sending 'points' from the client-side
$maxPoints = 10;

// Prepare and execute the SQL query
$sql = 'INSERT INTO results (userName, score, maxScore) VALUES (?, ?, ?)';
$stmt = $con->prepare($sql);
$stmt->bind_param('sii', $username, $points, $maxPoints);
$stmt->execute();
$stmt->close();

// Close the database connection
$con->close();
?>
