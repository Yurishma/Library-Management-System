<?php
// Include the database connection
include("connection.php");

// SQL query to fetch book name and status from the issue table
$sql = "SELECT book.Book_name, issue.status
        FROM issue
        INNER JOIN book ON issue.b_id = book.b_id
        WHERE issue.s_id = {$_SESSION['id']}";

// Execute the query
$result = $conn->query($sql);
?>

<html>
<head>
    <link rel="stylesheet" href="brent.css">
    <title>Record</title>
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
</head>
<body style="background-color: lemonchiffon;">

<header>
    <div class="top">
        <img src="uc.png" style="height: 50px;">
    </div>
</header>

<div class="tab" style="background-color: mediumpurple;display: inline-grid;width: 149px;
    margin-top: 120px; float:left;">
    <a href="profile.php">
        <button class="btn" style="width:107px;margin-left: 23px;margin-top: 30px;">Profile</button>
    </a>
    <a href="userside.php">
        <button class="btn" style="width: 107px;margin-left: 23px;margin-top: 30px;">Book view</button>
    </a>
    <a href="userecord.php">
        <button class="btn" style="width:107px;margin-left: 23px;margin-top: 30px;">Record</button>
    </a>
    <a href="userlogout.php">
        <button class="btn" style="width: 107px;margin-left: 23px;margin-top: 30px; margin-bottom: 20px;">Logout</button>
    </a>
</div>

<div class="tab1">
    <h1 style="text-align:center; position: absolute;top: 20%;left: 50%;transform: translate(-50%, -50%);"> My Record </h1>
    <table class="table">
        <tr>
            <th>Book name</th>
            <th>Status</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            // Output data of each row
            while ($row = $result->fetch_assoc()) {
                ?>
                <tr>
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
