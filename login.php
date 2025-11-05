<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $user_email = $_POST['user_email'];
    $user_password = $_POST['password'];

    include('connect.php');

    $qry = 'SELECT user_email, user_password FROM user';
    $data = mysqli_query($conn, $qry);
    while ($db_data = mysqli_fetch_assoc($data)) {
        if ($user_email == $db_data['user_email'] && $user_password == $db_data['user_password']) {
            session_start();
            $_SESSION['user_email'] = $user_email;
            header('location:http://localhost/project/dashboard.php');
        }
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
            <h1>Login</h1>
            <?php if (isset($error_message)) { ?>
                <p><?php echo $error_message; ?></p>
                <?php } ?>
                <input type="email" required name="user_email" placeholder="Email">
                <br><br>
                <input type="password" required name="password" placeholder="Password">
                <br><br>
                <input type="submit" value="Login" name="Submit" class="btn"> 
                <p style="color:white;">Don't have an account yet ? <a  style="color:blue;"href="signup.php">Sign Up</a></p>
                <button class="button"><a href="admin.php">Admin</a></button>
        </form>
    </div>
</body>
</html>
