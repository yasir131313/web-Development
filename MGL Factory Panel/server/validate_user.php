<?php  
session_start(); 

// Check if the 'user_id' is present in the session
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit; // Important: Terminate the current script to prevent further execution
  }


?>