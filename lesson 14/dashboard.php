
    

<?php

include_once "connection.php";

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}





$sql = "SELECT * FROM users";   
$get_users= $conn->prepare($sql);
$get_users->execute();
$users = $get_users->fetchAll();

?>

<?php include "header.php"; ?>

<nav class="navbar navbar-dark bg-dark p-3">
    <a href="dashboard.php" class="navbar-brand">welcome, <?php echo $_SESSION['username']; ?></a>
    <a href="logout.php" class="text-white">Logout</a>
</nav>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 bg-dark text-white p-3">
         <ul>
             <li><a href="dashboard.php" class="text-white">Dashboard</a></li>
             <li><a href="users.php" class="text-white">Users</a></li>
 
            </ul>

        </div>
    </div class="col-md-10 p-3">
        <table>
    
    <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Password</th>
    </tr>

    <?php foreach($users as $user)?>
    

     "<tr>";
     "<td>" . $user['id'] . "</td>";
     "<td>" . $user['username'] . "</td>";
     "<td>" . $user['password'] . "</td>";
     "<td><a href='edit.php?id=" . $user['id'] . "'>Edit</a></td>";
     "<td><a href='delete.php?id=" . $user['id'] . "' onclick='return confirm(\"Are you sure you want to delete this user?\")'>Delete</a></td>";

     "</tr>";

        
    ?>
 </table>
<br>
<a href="index.php">add user</a>


    </div>

</div>






</body>
</html>