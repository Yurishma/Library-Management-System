<?php

include("connection.php");

// Check if the form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $bookName = $_POST["Book_name"];
    $studentName = $_POST["Name"];
    $issueDate = $_POST["IssueDate"];
    $dueDate = $_POST["DueDate"];

    // Retrieve b_id and s_id based on book name and student name
    $bookQuery = "SELECT b_id FROM book WHERE Book_name = ?";
    $stmtBook = $conn->prepare($bookQuery);
    $stmtBook->bind_param("s", $bookName);
    $stmtBook->execute();
    $bookResult = $stmtBook->get_result();
    $bookRow = $bookResult->fetch_assoc();
    $b_id = $bookRow["b_id"];
    $stmtBook->close();

    $studentQuery = "SELECT s_id FROM student WHERE Name = ?";
    $stmtStudent = $conn->prepare($studentQuery);
    $stmtStudent->bind_param("s", $studentName);
    $stmtStudent->execute();
    $studentResult = $stmtStudent->get_result();
    $studentRow = $studentResult->fetch_assoc();
    $s_id = $studentRow["s_id"];
    $stmtStudent->close();

    // Update the status in the issue table
    $updateSql = "UPDATE issue SET status = 'borrowed' WHERE b_id = ? AND s_id = ? AND IssueDate = ? AND DueDate = ?";
    $stmtUpdate = $conn->prepare($updateSql);
    $stmtUpdate->bind_param("iiss", $b_id, $s_id, $issueDate, $dueDate);
    $stmtUpdate->execute();

    // Check if the update was successful
    if($stmtUpdate->affected_rows > 0) {
        // Update the availability of the book in the book table
        $updateBookSql = "UPDATE book SET Availability = Availability - 1 , Rent=Rent +1 WHERE b_id = ?";
        $stmtUpdateBook = $conn->prepare($updateBookSql);
        $stmtUpdateBook->bind_param("i", $b_id);
        $stmtUpdateBook->execute();

       

        // Check if the book availability update was successful
        if($stmtUpdateBook->affected_rows > 0) {
            echo '<script>alert("Book request accepted and book borrowed successfully."); window.location.href="request.php";</script>';
            exit;
        } else {
            echo "Error updating book availability: " . $conn->error;
        }

        $stmtUpdateBook->close();
    } else {
        echo "Error updating record: " . $conn->error;
    }

    $stmtUpdate->close();
}

// Close the database connection
$conn->close();
?>
