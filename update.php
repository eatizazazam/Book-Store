<?php
session_start();
if (!isset($_SESSION['admin_name'])) {
    header('location:admin.php');
}
?>
<?php
include ('connect.php');
$id = $_GET['updateid'];

$sql="SELECT * from `book_details` where `book_details`.`book_id` = '$id'";
$qry=mysqli_query($conn,$sql);
$result=mysqli_fetch_assoc($qry);
$title = $result['book_title'];
$author = $result['book_author'];
$isbn = $result['book_isbn'];
$book_price=$result['book_price'];
$img = $result['book_image'];

if (isset($_POST['update'])) {
    $book_title = $_POST['title'];
    $book_author = $_POST['author'];
    $book_isbn=$_POST['isbn'];
    $book_price=$_POST['price'];
    $file_name = $_FILES['image']['name'];
    $tmpname = $_FILES['image']['tmp_name'];
    $folder = "pic/";
    $img = $folder . basename($file_name); // Concatenate the folder path with the filename 
    $move_result = move_uploaded_file($tmpname, $img); // Move the uploaded file to the specified folder
    
        $sql = "UPDATE `book_details` SET `book_title` = '$book_title', `book_author` = '$book_author',
         `book_isbn` = '$book_isbn', `book_price`='$book_price',`book_image` = '$img'  WHERE `book_details`.`book_id` = '$id'";

        
        $query = mysqli_query($conn, $sql);

        if ($query) {
        header('location:http://localhost/project/admin-view.php');
            
        }
    
    else{
    echo die(mysqli_error($conn));
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Book Details</title>

    <style>
        label {
                width: 110px;
                display: inline-block;
                margin-left: 8px;
                margin-bottom: 20px;
                color:white;
            }
            input {
                
                border-radius:10px;
                padding: 5px;
                padding-left: 10px;
                margin-left: 40px;
                background:none;
                color:white;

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
    </style>
</head>
<body>


    <center><h2>Update Book Details</h2></center>
    <div class="container background">

        <form method="POST" action="<?php echo $_SERVER['PHP_SELF'] ?>" enctype="multipart/form-data">
            <label for="title">Title:</label>
            <input type="text" name="title" placeholder="Enter book title" value="<?php echo $title?>"required><br>
            
            <label for="author">Author:</label>
            <input type="text" name="author"   placeholder="Enter book author"value="<?php echo $author?>" required><br>
            
            <label for="isbn">ISBN:</label>
            <input type="text" name="isbn"  placeholder="Enter book ISBN"value="<?php echo $isbn?>" required><br>

            <label for="isbn">Price:</label>
            <input type="text" name="price"  placeholder="Enter book Price" required><br>


            <label for="img">Image</label>
            <input type="file" name="image"  >
            
            <input type="submit"  name="update"value="Update" id="reg">
        </form>
    </div>
    </body>
</html>

