<?php

use function PHPSTORM_META\sql_injection_subst;

include_once ('connection.php');

$_GET['ID'];
$sql="SELECT * FROM users WHERE ID=:ID";
$sqlQuery=$conn->prepare($sql);
$sqlQuery->bindParam(':ID',$_GET['ID']);
$sqlQuery->execute();
$data=$sqlQuery->fetch();


if(!$data)
die("error 404 user not found. <a href='dashboard.php'>back to dashboard</a>");

?>
    

<h2>Edit User</h2>

<a href="dashboard.php">dashboard</a>
<form method="post" action="update.php" >

    <input type="hidden" name="id" value="<?=$data["id"]?>">
    <input type="text" name="username" value="<?=$data["username"]?>">
    <input type="password" id="password" name="password">

   <input type="submit" name="submit" value="submit">

</form>
