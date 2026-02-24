<?php
include "connect.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $task_id = $_POST['task_id'];
    $progress = $_POST['progress'];

    $update = mysqli_query($db, "UPDATE task SET sts='$progress' WHERE id='$task_id'");

    if ($update) {
        echo '<script>alert("Progress updated successfully!"); window.location="user-profile.php";</script>';
    } else {
        echo '<script>alert("Failed to update progress."); window.location="user-profile.php";</script>';
    }
}
?>
