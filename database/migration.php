<?php
$conn =mysqli_connect("localhost", "root", "");
if (!$conn) {
   echo "Connection failed: " . mysqli_connect_error($conn);
}
$sql = "CREATE DATABASE IF NOT EXISTS todo_app";
$result = mysqli_query($conn, $sql);

mysqli_close($conn);

//create table
$conn =mysqli_connect("localhost", "root", "", "todo_app");

if (!$conn) {
   echo "Connection failed: " . mysqli_connect_error($conn);
}


$sql = "CREATE TABLE IF NOT EXISTS tasks (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL

  )";

$result = mysqli_query($conn, $sql);
echo mysqli_error($conn);
mysqli_close($conn);



echo "<pre>";
var_dump($conn);