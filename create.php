<?php
require 'db.php';
require 'functions.php';

if($_SERVER['REQUEST_METHOD' == 'POST']){
    if(isset($_POST['submit'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email = $_POST['email'];

if ($username && $password && email >= 0){
    $stmt =$pdo->prepare("INSERT INTO user (username, password, email) VALUES (?, ?, ?)");
    $stmt -> execute([$username, $password, $email]);
    header ("location: index.php");

}
    }
}

?>