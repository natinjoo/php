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
    $sqlquery=$conn->prepare($sql);
    $sqlquery->bindParam(':username',$username);
    $sqlquery->execute();
    $user=$sqlquery->fetch();

        if($user&&password_verify($password,$user['password'])){

        session_regenerate_id(true);    
        $_SESSION['username']=$user['username'];
        header('location:dashboard.php');
    }
    else{
        echo "invalid username or password";
        echo "<a href='login.php'>login</a>";
    }

        }




}
?>