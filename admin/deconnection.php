<?php

session_start();

if(isset($_SESSION["Lunoline1997"])){
    $_SESSION["Lunoline1997"] = array();

 session_destroy();

    header("Location: ../");
}else{
    header("Location: ../login.php");
}


?>