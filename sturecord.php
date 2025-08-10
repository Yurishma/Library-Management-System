<?php

include("connection.php");
$sql ="SELECT * FROM student ";
$result = $conn->query($sql);
if (isset($_GET["action"]) && $_GET["action"] == "delete") {
    $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
    if ($id > 0) {
        $sql = "DELETE FROM student WHERE `s_id` ='$id'";
        $result = $conn->query($sql);
        if ($result) {
            header("Location: sturecord.php");
        } else {
            echo "Could not delete data";
        }
    }
}
?>

<html>
    <head>
        <link rel="stylesheet" href="sturecord.css">
        <title>Student Record</title>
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

<div style="display:block">

<h1 style=" position:absolute; top:15%; left:45%;"> Student Details</h1>
<table style="position: absolute;
  top: 50%;
  left: 55%;
  transform: translate(-50%, -50%); width:70%">
    <tr>
        <th>id</th>
        <th>Name </th>
        <th>Faculty</th>
        <th>Semester</th>
        <th>Year</th>
        <th>email</th>
        <th>Delete</th>
</tr>

<?php
        if ($result->num_rows >0) {
        // output data of each row
        while($row = mysqli_fetch_assoc($result)) {
        $x = 1;
        while($row = $result->fetch_assoc()) {
            ?>
            <tr>
                <td><?php echo $row["s_id"]; ?></td>
                
                
                <td><?php echo $row["Name"]; ?></td>
                <td><?php echo $row["Faculty"]; ?></td>
                <td><?php echo $row["Semester"]; ?></td>
                <td><?php echo $row["Year"]; ?></td>
                <td><?php echo $row["email"]; ?></td>
                
            
                <!--<td><?php echo $row["Delete"]; ?></td>-->
                <td> <a href="sturecord.php?action=delete&id=<?php echo $row["s_id"]; ?>" onclick="return confirm('Are you sure you want to delete student?')" class="update">Delete</a></td>
            </tr>
            <?php
           // $x++;
        }
    }
    
    }
       else {
            echo "0 results";
        }
    
?>

</table>
</div>
</body>
</html>
    



