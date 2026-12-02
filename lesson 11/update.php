<?php

include_once ('connection.php');

if(isset($_POST['update'])){
    $username=$_POST['username'];
    $password=$_POST['password'];
    $id=$_POST['ID'];

    $sql="UPDATE users SET username=:username, password=:password WHERE ID=:ID";

    $sqlQuery=$conn->prepare($sql);
    $sqlQuery->bindParam(':username',$username);
    $sqlQuery->bindParam(':password',$password);
    $sqlQuery->bindParam(':ID',$id);
    $sqlQuery->execute();
    echo "data save successfully";

}

header("Location: dashboard.php");



?>


