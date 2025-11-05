<?php
session_start();
if (!isset($_SESSION['admin_name'])) {
    header('location:admin.php');
}

include('connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete'])){
    $id = $_POST['deleteid'];
    
    $sql = "DELETE FROM `book_details` WHERE `book_details`.`book_id` = '$id'";
    $query = mysqli_query($conn, $sql);
    
    if ($query) {
        header('location:http://localhost/project/admin-view.php');
        exit;
    } else {
        echo 'Error in query: ' . mysqli_error($conn);
    }
}

?>
