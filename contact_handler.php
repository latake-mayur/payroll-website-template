<?php

// DB connection
$servername = "localhost";
$username = "root";
$password = ""; // default for XAMPP
$database = "ibntask";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get form data safely
$full_name = $conn->real_escape_string($_POST['full_name']);
$email = $conn->real_escape_string($_POST['email']);
$company_name = $conn->real_escape_string($_POST['company_name']);
$num_employees = $conn->real_escape_string($_POST['num_employees']);
$message = $conn->real_escape_string($_POST['message']);

// Insert into database
$sql = "INSERT INTO inquiries (full_name, email, company_name, num_employees, message)
        VALUES ('$full_name', '$email', '$company_name', '$num_employees', '$message')";

if ($conn->query($sql) === TRUE) {
  echo "<script>alert('Thank you! Your quote request has been submitted.'); window.location='index.php';</script>";
} else {
  echo "Error: " . $conn->error;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  die("Invalid email format");
}

$conn->close();
?>

