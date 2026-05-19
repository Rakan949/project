<?php
include "db.php";

if(isset($_POST['send']))
{
$name = mysqli_real_escape_string($conn, $_POST['name']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$message = mysqli_real_escape_string($conn, $_POST['message']);

$sql = "INSERT INTO contacts (name, email, message)
VALUES ('$name', '$email', '$message')";
if(mysqli_query($conn, $sql))
{
header("Location: index.php?success=1#contact");
exit();
} 
else 
{
header("Location: index.php?error=1#contact");
exit();
}
}
?>