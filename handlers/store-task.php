<?php
session_start();
$conn =mysqli_connect("localhost", "root", "", "todo_app");
if (!$conn) {
   echo "Connection failed: " . mysqli_connect_error($conn);
}
if ( $_SERVER['REQUEST_METHOD'] ==='POST' && isset($_POST['title']) ) {
    $title = trim(htmlspecialchars(htmlentities($_POST['title'])));
    // echo $title;
    $sql = "INSERT INTO `tasks` (title) VALUES ('$title')";
    $result = mysqli_query($conn, $sql);
    if (    mysqli_affected_rows($conn) == 1){
        $_SESSION['success'] = "Task added successfully";
        header("Location: ../index.php");
    } else {
        $_SESSION['error'] = "Failed to add task";
        header("Location: ../index.php");
    }
    mysqli_close($conn);
}
    
