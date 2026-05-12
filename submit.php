<?php
include __DIR__ . '/db.php';

/** @var mysqli $conn */

// Check if form submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get data safely
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $marks = (int)($_POST['marks'] ?? 0);
    $course = $_POST['course'] ?? '';
    $city = $_POST['city'] ?? '';

    // Prepared statement (SAFE)
    $stmt = $conn->prepare("INSERT INTO students (name, email, phone, marks, course, city) VALUES (?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("sssiss", $name, $email, $phone, $marks, $course, $city);

    if ($stmt->execute()) {
        header("Location: success.html");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>