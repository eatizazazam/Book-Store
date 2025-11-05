<?php
session_start();
if (!isset($_SESSION['user_email'])) {
    header('location: login.php');
}
?>

<?php
include("connect.php");
$id = $_GET['bookid'];

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="cart.css">

    <title>Document</title>
    
</head>
<body>
<nav class="navbar">
    <ul class="left-nav v-class">
            
        <li><a href="dashboard.php">Dashboard</a></li>
         
        </ul>
    </nav>
    <h1>Cart</h1>
    <div class="main">
        <?php
$sql="SELECT * from `book_details` where `book_details`.`book_id` = '$id'";
        $qry = mysqli_query($conn, $sql);
        while ($result = mysqli_fetch_assoc($qry)) {
            $book_id = $result['book_id'];
        ?>
        <div class="container">
            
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
                    
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
<div class="confirm">

    <form action="confirm.php" method="POST">
        <h2>Cart Details</h2>
  <label for="name">Name:</label>
  <input type="text"  name="name" required>
  
  <label for="email">Email:</label>
  <input type="email"  name="email" required>
  
  <label for="address">Address:</label>
  <textarea  name="address" required></textarea>
  <label for="payment">Select Payment Method:</label>
  <select name="payment" id="">
  <option value="Select" selected disabled>Chosse one</option>
    <option value="Cash">Cash</option>
    <option value="Debit">Debit Card</option>
  </select>
  <input type="submit" value="Confirm Order">
</form>
</div>


</body>
</html>