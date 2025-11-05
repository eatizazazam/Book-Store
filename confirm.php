<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
        .con{
            text-align:center;
            margin-top:20%;
            width: 400px;
            padding: 20px;
            margin-left:30%;
            background-color: #f2f2f2;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-family: Arial, sans-serif;
        }
        body{
            background-color:#D3D3D3;
        }
        pre{
            font-size:1rem;
            font-family:Arial, sans-serif;
        }
        button{
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
         }
    </style>
</head>
<body>
      <div class="con">
        <img src="tick.png" alt="" width="100px">
          <h1>Your Order is Confirmed!</h1>
          <pre>We will soon send you shipping confirmation
as soon as your order ships
          </pre>
          <button>Check Status</button>
      </div>
      </div>
</body>
</html>
<?php
session_start();
if (!isset($_SESSION['user_email'])) {
    header('location: login.php');
}
?>



<?php

include('connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_Name = $_POST['name'];
    $user_email = $_POST['email'];
    $user_address = $_POST['address'];
    $payment = $_POST['payment'];

   

    $sql = "INSERT INTO `confirm` (`Name`, `Email`, `Address`,`paymentMethod`) 
            VALUES ('$user_Name', '$user_email', '$user_address','$payment')";

    $qry = mysqli_query($conn, $sql);
    if (!$qry) {
        echo "Failed to insert";
    } else {
        //echo "Data entered successfully";
    }
}




