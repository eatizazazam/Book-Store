<?php

include('connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_Name = $_POST['user_name'];
    $user_email = $_POST['user_email'];
    $user_mobile = $_POST['user_mobile'];
    $user_password = $_POST['Password'];
   

    $sql = "INSERT INTO `user` (`username`, `user_email`, `user_phone`, `user_password`) 
            VALUES ('$user_Name', '$user_email', '$user_mobile', '$user_password')";

    $qry = mysqli_query($conn, $sql);
    if (!$qry) {
        echo "Failed to insert";
    } else {
        //echo "Data entered successfully";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="login.css">
    <head>
<style>
    a{
        text-decoration:none;
        color:blue;
    }
</style>
</head>

<body>
    <div class="regis background">
        
        <form method="POST" action="<?php echo $_SERVER['PHP_SELF'] ?>">
        <fieldset">
        <h1>SignUp</h1>
            <input type="text" required name="user_name" placeholder="Username">
            <br>
            <br>
            <input type="email" required name="user_email" placeholder="Email">
            <br>
            <br>
            <input type="text" required name="user_mobile" placeholder="Phone">
            <br>
            <br>
            <input type="password" required name="Password" placeholder="Password">
            <br>
            <br>
            <input type="password" required name="CPassword" placeholder=" Confirm Password">
            <br>
            <br>
             <input type="submit" value="Signup" name="Submit" class="btn"> 
        
        </fieldset>
    </form>
    <p style="color:white;">Already have an Account ? <a href="login.php">Login</a></p>
</div>
</body>

</html>