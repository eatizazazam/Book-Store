<?php
session_start();


$adminUsername = "admin";
$adminPassword = "password123";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['admin_name'];
    $password = $_POST['password'];


    if ($username === $adminUsername && $password === $adminPassword) {
       
        $_SESSION['loggedin'] = true;
        $_SESSION['admin_name'] = $username;

       
        header('location:http://localhost/project/admin-dashboard.php');
        exit();
    } else {
        
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="login.css">
    <title>Login</title>
<style>
    .button{
        background:none;
        color:white;
        width:100px;
    }
    a{
        color:white;
        text-decoration:none;
    }
</style>

</head>
<body>
    <div class="regis background">
        <form method="post" action="<?php echo $_SERVER['PHP_SELF'] ?>">
            <h1>Welcome To Admin Login</h1>
            <?php if (isset($error_message)) { ?>
                <p><?php echo $error_message; ?></p>
                <?php } ?>
                <input type="text" required name="admin_name" placeholder="Email">
                <br><br>
                <input type="password" required name="password" placeholder="Password">
                <br><br>
                <input type="submit" value="Login" name="Submit" class="btn"> 
                <button class="button"><a href="login.php">User Login</a></button>
        </form>
    </div>
</body>
</html>
