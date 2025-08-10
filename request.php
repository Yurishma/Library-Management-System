<?php
include("connection.php");
$sql = "SELECT issue.*, book.Book_name, student.Name 
        FROM issue 
        INNER JOIN book ON issue.b_id = book.b_id 
        INNER JOIN student ON issue.s_id = student.s_id";
$result = $conn->query($sql);
if (isset($_GET["action"]) && $_GET["action"] == "delete") {
    $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
    if ($id > 0) {
        $sql = "DELETE FROM issue WHERE `b_id` = '$id'";
        $result = $conn->query($sql);
        if ($result) {
            header("Location: request.php");
        } else {
            echo "Could not delete data";
        }
    }
}


//$sql = "SELECT * FROM issue";
//$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="request.css">
    <title>Book Request</title>
    <style>
        .tab {
            background-color: mediumpurple;
            display: inline-grid;
            width: 149px;
            margin-top: 41px;
            float: left;
        }
        .btn {
            width: 107px;
            margin-left: 23px;
            margin-top: 30px;
        }
        td, th {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 3px;
        }
        table {
            position: absolute;
            top: 50%;
            left: 55%;
            transform: translate(-50%, -50%);
            width: 65%;
        }
    </style>
</head>
<body style="background-color: lemonchiffon;">
    <header>
        <div class="top">
            <img src="uc.png" style="height: 50px;">
        </div>
    </header>

    <div class="tab">
        <a href="adside.php">
        <button class="btn">Add Book</button>
    </a>
        <a href="brent.php">
            <button class="btn">Book Report</button>
        </a>
        <a href="request.php">
            <button class="btn">Book Request</button>
        </a>
        <a href="addstu.php">
            <button class="btn">Add Student</button>
        </a>
        <a href="sturecord.php">
            <button class="btn">Student Record</button>
        </a>
        
        <a href="issuerecord.php">
            <button class="btn">Issue Report</button>
        </a>
        <button class="btn">Logout</button>
    </div>

    <h1 style="text-align: center; position: absolute; top: 20%; left: 50%; transform: translate(-50%, -50%);">Request Approve</h1>

    <table>
    <tr>
    <th>Book Name</th>
    <th>Student Name</th>
    <th>Issue Date</th>
    <th>Due Date</th>
    <th>Accept</th>
    <th>Delete</th>
</tr>

<?php
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $issueDateFormatted = date('Y-m-d', strtotime($row['IssueDate']));
                $dueDateFormatted = date('Y-m-d', strtotime($row['DueDate']));
?>
<tr>
    <td><?php echo $row["Book_name"]; ?></td>
    <td><?php echo $row["Name"]; ?></td>
    <td><?php echo $row["IssueDate"]; ?></td>
    <td><?php echo $row["DueDate"]; ?></td>
    
    <td>
        <a href="accept.php?action=accept&Book_name=<?php echo $row["Book_name"];?>&name=<?php echo $row["Name"]?>&issue=<?php echo $row["IssueDate"]?>&due=<?php echo $row["DueDate"]?>" onclick="return confirm('Are you sure you want to accept book?')" class="update">Accept</a>
    </td>
    <td>
    <a href="request.php?action=delete&id=<?php echo $row["b_id"]; ?>" onclick="return confirm('Are you sure you want to delete ?')" class="update">Delete</a></td>
            
    </td>
</tr>
<?php
    }
} else {
    echo "<tr><td colspan='6'>No results</td></tr>";
}
?>
