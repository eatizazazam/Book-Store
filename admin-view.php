
<?php
session_start();
if (!isset($_SESSION['admin_name'])) {
    header('location:admin.php');
    exit;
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
</head>

<body>

<nav class="navbar">
        <ul class="left-nav v-class">
            
            <li><a href="admin-dashboard.php">Dashboard</a></li>
         
        </ul>
    </nav>
    <h1>Manage Book Details</h1>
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

                    <button class="button"><a href="http://localhost/project/update.php?updateid=<?php echo $book_id; ?>">Edit</a></button>
                        <form method="POST" action="delete.php" style=" display:inline;">
                            <input type="hidden" name="deleteid" value="<?php echo $result['book_id']; ?>">
                            <input type="submit" name="delete" value="Delete" class="button">
                        </form>
                </div>
            </div>
        <?php } ?>
</div>
</body>
</html>