<?php
$servername="localhost";
$username="root";
$password="";
$dbname="bn";
$conn=new mysqli($servername,$username,$password,$dbname);
if ($conn->connect_error){
    die("falha na conexao:" . $conn->connect_error);
}
?>