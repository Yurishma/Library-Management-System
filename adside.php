<?php



?>
<html>
    <head>
    <link rel="stylesheet" href="adside.css">
        <title>admin portal</title>
</head>
<body class="back1" style="background-color: lemonchiffon;">
    
        
        <header>
            <div class="top" style="display:flex; justify-content:space-between;background-color: transparent;" >
                <img src="uc.png"; style="height: 50px; ">
            
</div>
</header>

        <div class="tab" style="background-color: mediumpurple;display: inline-grid;width: 149px;
    margin-top: 41px; float:left;">
<a href="adside.php">
    <button class="btn" style="width: 107px;
    margin-left: 23px;
    margin-top: 30px;">Add Book</button>
    </a>
<a href="brent.php">
   <button class="btn" style="width: 107px;
    margin-left: 23px;
    margin-top: 30px;">Book Report</button>
    </a>

<a href="request.php">
    <button class="btn" style="width: 107px;
    margin-left: 23px;
    margin-top: 30px;">Book Request</button>
    </a>
<a href="addstu.php">
    <button class="btn" style="width: 107px;
    margin-left: 23px;
    margin-top: 30px;">Add Student</button>
    </a>

    <a href="sturecord.php">
   <button class="btn" style="width: 107px;
    margin-left: 23px;
    margin-top: 30px;">Student Record</button>
    </a>
    


<a href="issuerecord.php">
    <button class="btn"style="width: 107px;
    margin-left: 23px;
    margin-top: 30px;">Issue Report</button>
    </a>
    <a href="adminlogout.php">
    <button class="btn" style="width: 107px;
    margin-left: 23px;
    margin-top: 30px; margin-bottom: 20px;">Logout</button>
    </a>

</div>
<!--add book part-->

<div class="main" style="border-radius:20px; width: 546px; height: 400px;
    margin-left: 408px; margin-top: 45px;  background-color:burlywood;">
    

    <div class="head"><h1 style="text-align:center; padding-top: 27px;"> Add book </h1></div>
    <div class="forum">
        <!--<button class="btn" >Add book</button>-->
    <form action="addbook.php" method="post" enctype="multipart/form-data">
        <p class="b1" style=" padding-left: 103px;">
        <label>Book name:</label>
        <input type="text" id="Book name" name="Book_name">
</p>
<p class="b2" style=" padding-left: 132px;">
        <label>Author:</label>
        <input type="text" id="author" name="Author">
</p>
<p class="b3" style=" padding-left: 106px;">
        <label>Publication:</label>
        <input type="text" id="publication" name="Publication">
</p>
<p class="b4" style=" padding-left: 124px;">
        <label>Quantity:</label>
        <input type="number" id="quantity" name="Quantity">
</p>
<p class="b5" style="padding-left:106px;">
<label>Availability:</label>
<input type="number" id="availability" name="Availability">
</p>

<p class="b6" style="padding-left:150px;">
<label>Rent:</label>
<input type="number" id="rent" name="Rent">
</p>


            <p class="sub1" style="float:right;">
			<input type="submit" id="submit" value="submit">
</p>
</form>
</div>
</div>
</div>
</div>


</body>
</html>