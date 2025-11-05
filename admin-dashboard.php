<?php
session_start();
if (!isset($_SESSION['admin_name'])) {
    header('location:admin.php');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <title>E-Library</title>


    <style>
        .background {
    background: rgba(0, 0, 0, 0.7) url("library.jpg");
    background-size: cover;
    background-blend-mode: darken;
}
a{
    color:white;
    padding: 5px 5px;
    text-decoration:none;
}
    </style>
</head>

<body>
    <nav class="navbar background h-nav">
        <ul class="left-nav v-class">
            <div class="logo"><img src="img/Logo.png" alt=""></div>
            <li><a href="#home">Home</a></li>
            <li><a href="addBook.php">Add Books</a></li>
            <li><a href="admin-view.php">View and Manage Books</a></li>
        </ul>
        <div class="right-nav v-class">
            <button class="btn btn-sm"><a href="admin-logout.php">Logout</a></button>
        </div>
        <div class="burger">
            <div class="line"></div>
            <div class="line"></div>
            <div class="line"></div>
        </div>
    </nav>
    <section class="background section1" id="home">
        <div class="main-box">
            <div class="right">
                <p class="big">Welcome to Admin's Dashboard</p>
            </div>

        </div>
    </section>
    
    <footer class="background">
        <p class="text">
            copyright &copy; Harbour library
        </p>
    </footer>
    <script src="js/script.js"></script>
</body>

</html>