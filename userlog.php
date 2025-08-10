
<?php
include("connection.php");

if(!empty($_POST)){
    $str = "SELECT * FROM `student` WHERE email = '".$_POST["email"]."' AND password = '".$_POST["password"]."'";
    $result = $conn->query($str);
    if($result && $result->num_rows > 0){
        $row = $result->fetch_assoc();
        $_SESSION["id"] = $row["s_id"];
        $_SESSION["email"] = $row["email"];
        $_SESSION["password"] = $row["password"];
       
        
        header("Location:userside.php");
    }else{
        
            echo '<script>alert("Please enter a valid email and password"); window.location.href="userlog.php";</script>';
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
<form action="" method="POST">
<div class="box">
   <center > <h2 style="padding-top:15px;">Login</h2 > </center>
    <p class="element">
        <label>email:</label>
        <input type="text" name="email">
    </p>
    <p class="element1">
        <label>password:</label>
        <input type="password" name="password">
    </p>
    <div class="block" style="display: flex;
    justify-content: space-evenly;
    padding-top: 18px;">
   <p class="sub" style="padding-left: 61px;
    padding-top: 1px;">
    <input type="submit" id="submit" value="submit">
</p>
<a href="register.php">
    <p class="create" >
    <input type="button" value="Create an account">
</p>
</a>
</div>
</div>
</form>
</body>
</html>

