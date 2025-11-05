<?php
session_start();
if (!isset($_SESSION['admin_name'])) {
    header('location:admin.php');
}

?>
<?php
include ('connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
    $book_title = $_POST['title'];
    $book_author = $_POST['author'];
    $book_isbn=$_POST['isbn'];
    $book_price=$_POST['price'];

    $file_name = $_FILES['image']['name'];
    $tmpname = $_FILES['image']['tmp_name'];
    $folder = "pic/";
    $img = $folder . basename($file_name); // Concatenate the folder path with the filename
    $move_result = move_uploaded_file($tmpname, $img); // Move the uploaded file to the specified folder

    if ($move_result) {
        $sql = "INSERT INTO `book_details` (`book_title`, `book_author`, `book_isbn` ,`book_price`,`book_image`) 
        VALUES ('$book_title', '$book_author', ' $book_isbn','$book_price','$img')";
        $query = mysqli_query($conn, $sql);

        if ($query) {
        header('location:http://localhost/project/admin-view.php');
            
        }
    }
    else{
    echo 'Error occurred while uploading the file';
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Details</title>

    <style>
        label {
                width: 110px;
                display: inline-block;
                margin-left: 8px;
                margin-bottom: 20px;
                color:white;

            }
            input {
                
                background:none;
                color:white;
                border-radius:10px;
                padding: 5px;
                padding-left: 10px;
                margin-left: 40px;

            }
        .container {
          display: flex;
          justify-content: center;
          align-items: center;
          height: 100vh; 
        }
        #reg {
               
               border-radius: 15px ;
               font-weight: 600;
               width: 25%;
               margin-left: 160px;
               background:none;
               color:white;


           }
           body{
            background-color:grey;
           }
           .background {
              background: rgba(0, 0, 0, 0.7) url("library.jpg");
              background-size: cover;
              background-blend-mode: darken;
            }
       ::placeholder{
        color:white;
       }
       .navbar{
    
    height:50px;
    text-align:center;
    display: flex;
    position:sticky;
}
.navbar ul li{
list-style: none;
}
a{
    text-decoration:none;
    color:white;
}
    </style>
</head>
<body>

<nav class="navbar">
        <ul class="left-nav v-class">
            
            <li><a href="admin-dashboard.php">Dashboard</a></li>
         
        </ul>
    </nav>
    <center><h2>Add Book Details</h2></center>
    <div class="container background">

        <form method="POST" action="<?php echo $_SERVER['PHP_SELF'] ?>" enctype="multipart/form-data">
            <label for="title">Title:</label>
            <input type="text" name="title" placeholder="Enter book title" required><br>
            
            <label for="author">Author:</label>
            <input type="text" name="author"   placeholder="Enter book author" required><br>
            
            <label for="isbn">ISBN:</label>
            <input type="text" name="isbn"  placeholder="Enter book ISBN" required><br>
            <label for="isbn">Price:</label>
            <input type="text" name="price"  placeholder="Enter book Price" required><br>


            <label for="isbn">Image</label>
            <input type="file" name="image"  >
            
            <input type="submit"  name="submit"value="Add Book" id="reg">
        </form>
    </div>
    </body>
</html>

