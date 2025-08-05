<?php

$host = "host";
$dbname ="bala";
$username = "root";
$password ="";

$conn = new mysqli($host,$username,$password,$dbname);

if ($conn->connect_error){
    die("connection: " .$conn->connect_error);
}                                 
 
if($_SERVER["REQUEST_METHOD"] =="POST"){
    $name =trim($_POST['name']);
    $email =trim($_POST['email']);
    $number =trim($_POST['number']);
    $password =trim($_POST['password']);

    $stmt = $conn->prepare("INSERT INTO login(name,email,number,password) VALUES (?,?,?,?)");
    $stmt->bind_param("ssis",$name,$email,$number,$password);

    if($stmt->execute()){
        echo " data submitted sucessfully!";
    }else{
        echo" erroe:".$stmt->error;
    }
    $stmt->close();
}
$conn->close();
?>