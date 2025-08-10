<?php
?>
<html>
    <head>
       <link rel="stylesheet" href="addstu.css">
       <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="hideshow.js"></script>
    <style>
        .hidden { display: none; }
    </style>
       <title>Add Student</title>
</head>
<body style="background-color: lemonchiffon;">
<header>
        <div class="top">
            <img src="uc.png"; style="height: 50px;">
        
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
    
    <button class="btn" style="width: 107px;
    margin-left: 23px;
    margin-top: 30px; margin-bottom: 20px;">Logout</button>


   <div class="main1" style=" position: absolute;
    top: 45%;
    left: 38%;
    background-color:burlywood;
    transform: translate(-50%, -50%); width: 490px; height: 445px;margin-top: 30px; ">
   
    <div class="head"><h1 style="text-align:center"> Add Student </h1></div>
    <div class="forum1">
    <form action="stuadd.php" method="post">
        <p class="s1">
        <label> Name:</label>
        <input type="text" id="stu name" name="Name" required>
</p>
<p class="s2">
        <label>Faculty:</label>
        
        
        <input type="radio" id="BCA" name="Faculty" value="BCA">
        <label for="BCA">BCA</label><br>
  
        <input type="radio" id="BBM" name="Faculty" value="BBM" style="margin-left: 45px;">
        <label for="BBM">BBM</label><br>

     <input type="radio" id="BBS" name="Faculty" value="BBS" style="margin-left: 60px;" >
     <label for="BBS">BBS</label>
</p>
<div id="sem" class="hidden" style="margin-left:44px;">
                            <label for="semester">Choose your Semester</label><br>
                            <select id="sem" name="Semester" class="select">
                                <option value="" disabled selected>Choose Semester</option>
                                <option value="1st sem">1st sem</option>
                                <option value="2nd sem">2nd sem</option>
                                <option value="3rd sem">3rd sem</option>
                                <option value="4th sem">4th sem</option>
                                <option value="5th sem">5th sem</option>
                                <option value="6th sem">6th sem</option>
                                <option value="7th sem">7th sem</option>
                                <option value="8th sem">8th sem</option>
                            </select>
                        </div>

                        <div id="yr" class="hidden" style="margin-left:44px; margin-top:12px;">
                            <label for="yr">Choose your Year</label><br>
                            <select id="yr" name="Year" class="select">
                                <option value="" disabled selected>Choose Year</option>
                                <option value="1st Year">1st Year</option>
                                <option value="2nd Year">2nd Year</option>
                                <option value="3rd Year">3rd Year</option>
                                <option value="4th Year">4th Year</option>
                                </select>
                        </div><br>
                    </div>

    
        

         
</p>
<p class="s4" style="margin-left:103px; margin-top:-15px;">
        <label>email:</label>
        <input type="text" id="email" name="email">
</p>


            <p class="sub1" style="margin-left:386px;">
			<input type="submit" id="submit" value="submit">
</p>
</div>
</div>      
</body>
</html>