<?php
session_start();
if (!isset($_SESSION['user_email'])) {
    header('location: login.php');
}
?>

<?php
include("connect.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="view.css">
    <title>Book Details</title>

    <style>
        li{
            display: inline;
            margin-left:10px;
        }
    </style>
</head>

<body>
<nav class="navbar">
        <ul class="left-nav v-class">
            
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="cart.php">Go To Cart</a></li>

         
        </ul>
    </nav>
    <h1>Avaliable Books</h1>
    <div class="main">
        <?php
        $sql = "SELECT * from `book_details`";
        $qry = mysqli_query($conn, $sql);
        while ($result = mysqli_fetch_assoc($qry)) {
            $book_id = $result['book_id'];
        ?>
            <div class="book-box">
                <img src="<?php echo $result['book_image']; ?>" alt="Book Image" class="book-image">
                <div class="book-details">
                <label for=""><b>Book Title:</b> </label>
                <span><?php echo $result['book_title']; ?></span><br>
                    <label for=""><b>Author Name:</b></label>
                    <span> <?php echo $result['book_author']; ?></span><br>
                    <label for=""><b>Isbn:</b></label>
                    <span><?php echo $result['book_isbn']; ?></span><br>
                    <label for=""><b>Price:</b></label>
                    <span><?php echo $result['book_price']; ?></span><br>
                    <button class="button"><a href="http://localhost/project/cart.php?bookid=<?php echo $book_id; ?>">Add to Cart</a></button>
                </div>
            </div>
        <?php } ?>
    </div>
</body>

</html>
