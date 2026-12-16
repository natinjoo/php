<?php

include_once 'header.php';

?>


<div class="d-flex justify-content-center align-items-center vh-100">
   <form action="loginlogic.php" method="post" class="w-25">
    <h1 class="h3 mb-3 fw-normal">Please sign in</h1>

    <label for="inputUsername">Username:</label>
    <input type="text" id="Username" name="username" class="form-control mb-3" placeholder="Username">

    <label for="inputPassword">Password:</label>
    <input type="password" id="Password" name="password" class="form-control mb-3" placeholder="Password">
    <button type="submit" class="btn btn-primary btn-lg" name="submit">Sign In</button>

</form>


<small>dont have an account? <a href="signup.php">Sign up</a></small>


    </div>


</div>




<?php

include_once 'footer.php';


?>
