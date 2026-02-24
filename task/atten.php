<?php
include 'connect.php';

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect post variables
    $username = $_POST['username'];
    $status = $_POST['status'];

    $sql = "INSERT INTO attendance (username, status) VALUES (?, ?)";

    // Prepare and bind
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $status);

    // Execute
    if ($stmt->execute()) {
        echo "Attendance recorded successfully";
    } else {
        echo "Error recording attendance: " . $conn->error;
    }

    $stmt->close();
}

$conn->close();
?>
