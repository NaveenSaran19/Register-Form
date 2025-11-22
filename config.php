<?php

$firstName = $_POST["firstName"] ?? '';
$lastName = $_POST["lastname"] ?? '';
$gender = $_POST["gender"] ?? '';
$email = $_POST["email"] ?? '';

$password = $_POST["password"] ?? '';
$number = $_POST["number"] ?? '';

// Create database connection
$conn = new mysqli("localhost", "root", "", "mydatabase");
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}


$stmt = $conn->prepare("INSERT INTO emit  (firstName, lastName, gender, email, password, number) VALUES (?, ?, ?, ?, ?, ?, ?)");
if ($stmt === false) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("sssssi", $firstName, $lastName, $gender, $email, $password, $number);
$executed = $stmt->execute();

if ($executed) {
    echo "Registration successfully completed. ";
} else {
    echo "Error during registration: " . $stmt->error;                                 
}


$stmt->close();
$conn->close()
?>