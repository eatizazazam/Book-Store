<?php
session_start();
if (!isset($_SESSION['user_email'])) {
    header('location:login.php');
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
            <li><a href="view.php">View Books</a></li>
            <li><a href="#blog">Blog</a></li>
            <li><a href="#contact">Contact us</a></li>
        </ul>
        <div class="right-nav v-class">
            
        <button class="btn btn-sm"><a href="logout.php">Logout</a></button>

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
                <p class="big">This is the future of education</p>
                <p class="small">This the biggest virtual library of the city. You can get
                    Alomost one million books here of different domains.Grow with us here
                    with our advance technology.</p>
                <div class="buttons">
                    <button class="btn">Order Now</button>
                    <button class="btn">Contact us</button>
                </div>
            </div>

        </div>
    </section>
    <section class="section2" id="blog">
        <div class="paras">
            <p class="big">The home to millioin books</p>
            <p class="small">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Illo sequi libero, atque non
                laboriosam sunt minima veritatis officia dicta, expedita repudiandae assumenda, ipsa facilis. Ratione,
                minus? Sequi neque quibusdam impedit hic porro! Recusandae asperiores, maxime quae suscipit repellendus
                culpa, quas aliquid fugit pariatur dicta voluptatum inventore, doloribus excepturi autem! Hic eligendi
                maxime molestiae optio, nobis ea tenetur provident velit quasi!</p>
        </div>
        <div class="thumbnail">
            <img src="https://source.unsplash.com/random/1920x1080/?library,book" alt="" width="250px">
        </div>
    </section>
    <section class="section2 down">
        <div class="paras">
            <p class="big ">Transforming education in Pakistan</p>
            <p class="small">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Illo sequi libero, atque non
                laboriosam sunt minima veritatis officia dicta, expedita repudiandae assumenda, ipsa facilis. Ratione,
                minus? Sequi neque quibusdam impedit hic porro! Recusandae asperiores, maxime quae suscipit repellendus
                culpa, quas aliquid fugit pariatur dicta voluptatum inventore, doloribus excepturi autem! Hic eligendi
                maxime molestiae optio, nobis ea tenetur provident velit quasi!</p>
        </div>
        <div class="thumbnail">
            <img src="https://source.unsplash.com/random/1920x1080/?technology,programming" alt="" width="250px">
        </div>
    </section>
    <section class="section2 ">
        <div class="paras">
            <p class="big ">Let's grow with us</p>
            <p class="small">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Illo sequi libero, atque non
                laboriosam sunt minima veritatis officia dicta, expedita repudiandae assumenda, ipsa facilis. Ratione,
                minus? Sequi neque quibusdam impedit hic porro! Recusandae asperiores, maxime quae suscipit repellendus
                culpa, quas aliquid fugit pariatur dicta voluptatum inventore, doloribus excepturi autem! Hic eligendi
                maxime molestiae optio, nobis ea tenetur provident velit quasi!</p>
        </div>
        <div class="thumbnail">
            <img src="https://source.unsplash.com/random/1920x1080/?technology,schools" alt="" width="250px">
        </div>
    </section>
    <section class="contact" id="contact">
        <h2 class="center">Contact us</h2>
        <div class="form">
            <input class="form-input" type="text" name="name" id="name" placeholder="Enter your name">
            <input class="form-input" type="text" name="phone" id="phone" placeholder="Enter your phone">
            <input class="form-input" type="text" name="email" id="email" placeholder="Enter your email">
            <textarea class="form-input" name="text" id="text" cols="30" rows="10"
                placeholder="Tell us your problem"></textarea>
            <button class="dark">Submit</button>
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