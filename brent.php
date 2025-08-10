<?php
include("connection.php");
$sql ="SELECT * FROM book ";
$result = $conn->query($sql);
if (isset($_GET["action"]) && $_GET["action"] == "delete") {
    $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
    if ($id > 0) {
        $sql = "DELETE FROM book WHERE `b_id` = '$id'";
        $result = $conn->query($sql);
        if ($result) {
            header("Location: brent.php");
        } else {
            echo "Could not delete data";
        }
    }
}



?>
<html>
    <head>
    <link rel="stylesheet" href="brent.css">
        <title>Book rent</title>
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
    
    <a href="adminlogout.php">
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
  top: 55%;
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
    <th>Quantity</th>
    <th>Availability</th>
    <th>Rent</th>
    <th>Delete</th>
   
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
                <td><?php echo $row["Quantity"]; ?></td>
                <td><?php echo $row["Availability"]; ?></td>
                <td><?php echo $row["Rent"]; ?></td>

                
                <td> <a href="brent.php?action=delete&id=<?php echo $row["b_id"]; ?>" onclick="return confirm('Are you sure you want to delete book?')" class="update">Delete</a></td>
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
<?


    