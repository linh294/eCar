<?php
   include '../app.php';
   
   if(session_destroy()) {
      header("Location: index.php");
   }
?>