<?php



include("connection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $bookId = $_POST["b_id"];
    $studentId = $_POST["s_id"];
    $issueDateFormatted = date('Y-m-d', strtotime($_POST["IssueDate"]));
    $dueDateFormatted = date('Y-m-d', strtotime($_POST["DueDate"]));

    // SQL query to insert into issue table
    $sql = "INSERT INTO issue (`b_id`, `s_id`, `IssueDate`, `DueDate`, `Status`) 
            VALUES (?, ?, ?, ?, 'requested')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiss", $bookId, $studentId, $issueDateFormatted, $dueDateFormatted);

    // Execute the query
    if ($stmt->execute()) {
        echo '<script>alert("Book request submitted successfully."); window.location.href="userside.php";</script>';
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
}

// Close the database connection
$conn->close();




?>
