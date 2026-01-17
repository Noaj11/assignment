<?php
include 'db.php';

if (isset($_POST['add_task'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $deadline = $_POST['deadline'];
    $status = 0; // pending

    $sql = "INSERT INTO tasks (title, description, deadline, status)
            VALUES ('$title', '$description', '$deadline', '$status')";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
    } else {
        echo "Error!";
    }
}
?>
