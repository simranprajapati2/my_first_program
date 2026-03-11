<<?php

$conn = mysqli_connect("localhost","root","","feedback_db",4306);
//$conn = mysqli_connect("localhost","root","","attendance_system",4306);

if(!$conn){
    die("Connection failed");
}

$name = $_POST['name'];
$email = $_POST['email'];
$rating = $_POST['rating'];
$message = $_POST['message'];

$sql = "INSERT INTO feedback(name,email,rating,message) 
VALUES('$name','$email','$rating','$message')";

if(mysqli_query($conn,$sql)){
    echo "Feedback Submitted Successfully";
}else{
    echo "Error";
}

?>
