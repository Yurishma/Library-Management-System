<?php
include("connection.php");

if(!empty($_POST)){
    $str = "SELECT * FROM `admin` WHERE email = '".$_POST["email"]."' AND password = '".$_POST["password"]."'";
    $result = $conn->query($str);
    if($result && $result->num_rows > 0){
        $row = $result->fetch_assoc();
        $_SESSION["id"] = $row["id"];
        $_SESSION["email"] = $row["email"];
        $_SESSION["password"] = $row["password"];
       
        
        header("Location:adside.php");
    }else{
        
            echo '<script>alert("Please enter a valid email and password"); window.location.href="adminlog.php";</script>';
            exit; // Exit the script to prevent further execution
        
        
    }
}
?>


<html>
    <head>
        <link rel="stylesheet" href="admin.css">
        <title>Login</title>
    </head>
    <body class="back1">
    
        
        <header>
            <div class="top">
                <img src="uc.png"; style="height: 50px; background-color: antiquewhite;">
            
</div>
</header>
<form method="post" action="">
<div class="box">
   <center > <h2 style="padding-top:15px;">Login</h2 > </center>
    <p class="element">
        <label>email:</label>
        <input type="text" id= "email" name="email">
    </p>
    <p class="element1">
        <label>password:</label>
        <input type="password" id="password" name="password">
    </p>
    <p class="sub">
    <input type="submit" id="submit" value="submit">
</p>
</div>
</form>
</body>
</html>

