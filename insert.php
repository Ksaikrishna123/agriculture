<?php
// Display PHP errors (for debugging)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Get form data
$fname = $_POST['fname'];
$lname = $_POST['lname'];
$fathername = $_POST['fathername'];
$mothername = $_POST['mothername'];
$bestiename = $_POST['bestiename'];

// Connect to MySQL database
$conn = new mysqli('localhost', 'root', '', 'school');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Prepare SQL statement
$stmt = $conn->prepare("INSERT INTO registration(fname, lname, fathername, mothername, bestiename) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $fname, $lname, $fathername, $mothername, $bestiename);

// Execute and show message
if ($stmt->execute()) {
    echo "✅ New record inserted successfully!";
} else {
    echo "❌ Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
