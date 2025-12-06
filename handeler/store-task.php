<?php

session_start();

//connection
$conn = mysqli_connect("localhost","root","","todoapp");
if (!$conn){
    echo "connect error " . mysqli_connect_error($conn);
}


if($_SERVER['REQUEST_METHOD']  == "POST" && isset($_POST['title'])){

    $title=trim(htmlspecialchars(htmlentities($_POST['title'])));
    // echo $title;

    if(strlen($title) < 3){
        $_SESSION['errors'] = "task must be greater than 3 chars "; 
    }

    if(empty($_SESSION['errors'])){
        $sql="INSERT INTO `tasks`(`title`) VALUES('$title')";
        // to make a query 
        $result = mysqli_query($conn,$sql);
        if(mysqli_affected_rows($conn)==1){
            $_SESSION['success'] = "data inserted successfully";
        }
    }

    //redirection 
    header("location:../index.php");

}