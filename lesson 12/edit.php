<?php


include_once ('connection.php');

$id = $_GET['id'];
$sql="SELECT * FROM users WHERE id=:id";
$sqlQuery=$conn->prepare($sql);
$sqlQuery->bindParam(':id',$id);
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

   <button type="update" name="update" value="update">update</button>

</form>
