<?php

include 'config.php';


session_start();
$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:adminlogin.php');
};

if(isset($_GET['logout'])){
   unset($user_id);
   session_destroy();
   header('location:adminlogin.php');
}

?>