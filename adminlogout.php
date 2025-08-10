<?php

session_start();
session_destroy();

    echo '<script>alert("Are you sure you want to logout?"); window.location.href="front.php";</script>';
    exit; // Exit the script to prevent further execution


?>