<?php

include_once ('connection.php');

if(isset($_POST['update'])){
    $username=$_POST['username'];
    $password=$_POST['password'];
    $id=$_POST['id'];

    $sql="UPDATE users SET username=:username, password=:password WHERE id=:id";

    $sqlQuery=$conn->prepare($sql);
    $sqlQuery->bindParam(':username',$username);
    $sqlQuery->bindParam(':password',$password);
    $sqlQuery->bindParam(':id',$id);
    $sqlQuery->execute();
    echo "data save successfully";

}

header("Location: dashboard.php");



?>


