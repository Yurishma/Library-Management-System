<?php
include("connection.php");
$sql ="SELECT * FROM book ";
$result = $conn->query($sql);




?>
<html>
    <head>
    <link rel="stylesheet" href="brent.css">
        <title>Book request</title>
</head>
    <body style="background-color: lemonchiffon;">
    
        
    <header>
        <div class="top">
            <img src="uc.png"; style="height: 50px;">
        
</div>
</header>

<div class="tab" style="background-color: mediumpurple;display: inline-grid;width: 149px;
    margin-top: 120px; float:left;">

<a href="profile.php">
    <button class="btn" style="width:107px;
     margin-left: 23px;
    margin-top: 30px;">Profile</button>
    </a>

    
<a href="userside.php">
   <button class="btn" style="width: 107px;
    margin-left: 23px;
    margin-top: 30px;">Book view</button>
    </a>

<a href="userecord.php">
    <button class="btn" style="width:107px;
     margin-left: 23px;
    margin-top: 30px;">Record</button>
    </a>

    
    <a href="userlogout.php">
    <button class="btn" style="width: 107px;
    margin-left: 23px;
    margin-top: 30px; margin-bottom: 20px;">Logout</button>
    </a>

<div class="tab1">
<h1 style="text-align:center; position: absolute;
  top: 20%;
  left: 50%;
  transform: translate(-50%, -50%);"> Book Record </h1>
<table style="position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%); width:65%; margin: left 70%;">
  <style>
    .table {
    font-family: arial, sans-serif;
    border-collapse: collapse;
    position: absolute;
  top: 60%;
  left: 50%;
  transform: translate(-50%, -50%);
    width: 100%;
  }
  
  .table td, th {
    border: 1px solid #dddddd;
    text-align: left;
   padding: 8px;
  }
  </style>
    <tr>
        <th>id</th>
    <th>Book name</th>
     <th>Author</th>
    <th>Publication</th>
    <th>Availability</th>
    <th>Request</th>
    <th>Return</th>
   
    <!--<th>Delete</th>-->
</tr>

</div>
</div>
</body>
</html>
<?php
        if ($result->num_rows >0) {
        // output data of each row
        while($row = mysqli_fetch_assoc($result)) {
        $x = 1;
        while($row = $result->fetch_assoc()) {
            ?>
            <tr>
                <td><?php echo $row["b_id"]; ?></td>
                
                
                <td><?php echo $row["Book_name"]; ?></td>
                
    
                <td><?php echo $row["Author"]; ?></td>
                <td><?php echo $row["Publication"]; ?></td>
              <td><?php echo $row["Availability"]; ?></td>
                
            
                <!--<td><?php echo $row["Request"]; ?></td>-->
                <td> <a href="userequest.php?action=request&id=<?php echo $row["b_id"]; ?>" onclick="return confirm('Are you sure you want to request book?')" class="update">Request</a></td>

                <!--<td><?php echo $row["Return"]; ?></td>-->
                <td> <a href="usereturn.php?action=return&id=<?php echo $row["b_id"]; ?>" onclick="return confirm('Are you sure you want to return book?')" class="update">Return</a></td>
            </tr>
            <?php
            $x++;
        }
    }
    
    }
       else {
            echo "0 results";
        }
    
       ?>
       </table>
     



    