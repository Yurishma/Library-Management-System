<?php
// Include the database connection
include("connection.php");

// SQL query to fetch book name, student name, and status from issue table
$sql = "SELECT issue.status, book.Book_name, student.Name
        FROM issue
        INNER JOIN book ON issue.b_id = book.b_id
        INNER JOIN student ON issue.s_id = student.s_id";

// Execute the query
$result = $conn->query($sql);

// Check if any rows are returned
/*if ($result->num_rows > 0) {
    // Output data of each row
    while ($row = $result->fetch_assoc()) {
        // Output book name, student name, and status
        echo "Book Name: " . $row["Book_name"] . " - Student Name: " . $row["Name"] . " - Status: " . $row["status"] . "<br>";
    }
} else {
    echo "No records found";
}*/

// Close the database connection
$conn->close();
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
    <div class="tab1">
    <h1 style="text-align:center; position: absolute;top: 15%;left: 50%;transform: translate(-50%, -50%);">  Record </h1>
    <table class="table" style="position: absolute;
    left: 298px;
    top: 170px;">
    <style>
        .table {
            font-family: arial, sans-serif;
            border-collapse: collapse;
            width: 62%;
            
        }

        .table td, .table th {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }
    </style>
        <tr>
            <th>Student name</th>
            <th>Book name</th>
            <th>Status</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            // Output data of each row
            while ($row = $result->fetch_assoc()) {
                ?>
                <tr>
                    <td><?php echo $row["Name"];?></td>
                    <td><?php echo $row["Book_name"]; ?> </td>
                    <td><?php echo $row["status"]; ?> </td>
                </tr>
                <?php
            }
        } else {
            // Output a row indicating no records found
            echo "<tr><td colspan='2'>No records found</td></tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
