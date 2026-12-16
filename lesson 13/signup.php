<?php

include_once 'header.php';

?>


<div class="d-flex justify-content-center align-items-center vh-100">
   <form action="register.php" method="post" class="w-25">
    <h1 class="h3 mb-3 fw-normal">Please sign up</h1>

    <label for="inputUsername">Username:</label>
    <input type="text" id="inputUsername" name="username" class="form-control mb-3" placeholder="Username">

    <label for="inputPassword">Password:</label>
    <input type="password" id="inputPassword" name="password" class="form-control mb-3" placeholder="Password">
    <button type="submit" class="btn btn-primary btn-lg" name="submit">Sign Up</button>

</form>


<small>already have account? <a href="login.php">Log in</a></small>


    


</div>




<?php

include_once 'footer.php';


?>
