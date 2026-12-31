<?php
session_start();
$conn = new mysqli("localhost","root","","cafe");
$conn->set_charset("utf8");
function check(){ if(!isset($_SESSION['user'])) header("Location: login.php"); }
?>