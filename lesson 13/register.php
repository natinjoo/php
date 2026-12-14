<?php
include_once ('connection.php');





if(isset($_POST['submit'])){
    $username=$_POST['inputUsername'];
    $password=$_POST['inputPassword'];

    if(empty($username) || empty($password)){
        echo "please fill all the fields";      

} 

else{
    $sql="select username from users where username=:username";    
    $checkUsername=$conn->prepare($sql);
    $checkUsername->bindParam(':username',$username);
    $checkUsername->execute();

    if($checkUsername->fetch()){
        echo "username already exists";
        echo "<a href='signup.php'>lo(ck) in</a>";    
    }
    else{
        $hashhedPassword=password_hash($password,PASSWORD_DEFAULT);

        $sql="INSERT INTO users(username,password) VALUES(:username,:password)";
        $sqlQuery=$conn->prepare($sql);
        $sqlQuery->bindParam(':username',$username);
        $sqlQuery->bindParam(':password',$hashhedPassword);
        $sqlQuery->execute();
        echo "data save successfully";

        

    }

}

}
?>