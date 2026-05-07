<?php  
include_once "db.php";

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];

    $insertquery = "INSERT INTO `users`(`name`, `email`) VALUES ('$name','$email');";
    mysqli_query($cont , $insertquery);

header('location: product.php');
exit();

} else {
    header('location: product.php');
    exit();
}





?>
