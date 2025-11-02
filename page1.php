<?php
session_start();

include('nav.php');

if (!isset($_SESSION['empty']) && empty($_SESSION['email'])){
    header('Location: login.php');
}else{
    echo $_SESSION['email'];
    echo "<br>";
    echo "marhba bik 3andna f page 1 am3alm";

}
?>