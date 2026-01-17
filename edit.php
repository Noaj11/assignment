<?php
include 'db.php';

$id = $_GET['id'];

if (isset($_POST['update_task'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $deadline = $_POST['deadline'];
    $status = $_POST['status'];

    $sql = "UPDATE tasks SET
            title='$title',
            description='$description',
            deadline='$deadline',
            status='$status'
            WHERE id=$id";

    mysqli_query($conn, $sql);
    header("Location: index.php");
}
?>
