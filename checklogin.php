<?php
if(!isset($_SESSION["id"]) || $_SESSION["id"] == 0){
    header("Location:adminlog.php");
}
?>