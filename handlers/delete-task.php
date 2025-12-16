<?php
session_start();
if (isset($_GET['id'])) {
    $conn =mysqli_connect("localhost", "root", "", "todo_app");
    if (!$conn) {
       $_SESSION['errors'] = "Connection failed: " . mysqli_connect_error($conn);
    }



    $id = $_GET['id'];

       $sql = "SELECT * FROM `tasks` WHERE id = $id";
       $result = mysqli_query($conn, $sql);
       $task = mysqli_fetch_assoc($result);
    if (!$task) {
        $_SESSION['errors'] =  "Task not found";
        exit;
    }else{
    $sql = "DELETE FROM `tasks` WHERE id = $id";
    $result = mysqli_query($conn, $sql);

    if (mysqli_affected_rows($conn) == 1){
        $_SESSION['success'] = "Task deleted successfully";
    } else {
        $_SESSION['errors'] =  "Failed to delete task";
    }
    }
            header("Location: ../index.php");
    mysqli_close($conn);
}