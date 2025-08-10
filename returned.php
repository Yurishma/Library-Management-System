<?php

// Include the database connection
include("connection.php");

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $bookId = $_POST["b_id"];
    $studentId = $_POST["s_id"];
    $returnDate = $_POST["ReturnDate"];
    $returnDateFormatted = date('Y-m-d', strtotime($returnDate));
   
    // Get the IssueDate and DueDate from the issue table
    $sql = "SELECT IssueDate, DueDate FROM issue WHERE b_id = ? AND s_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $bookId, $studentId);
    $stmt->execute();
    $stmt->bind_result($issueDate, $dueDate);
    $stmt->fetch();
    $stmt->close();

    // Debugging output
    echo "Issue Date: " . $issueDate. "<br>";
    echo "Due Date: " . $dueDate. "<br>";
    echo "Return Date: " . $returnDateFormatted . "<br>";

    $issueDate = strtotime($issueDate); // Convert to Unix timestamp
    $dueDate = strtotime($dueDate); // Convert to Unix timestamp
    $returnDate = strtotime($returnDateFormatted); // Convert to Unix timestamp


    // Compare ReturnDate with DueDate to determine if it's within the due date range
    if (strtotime($returnDateFormatted) <= strtotime($dueDate)) {
        // Update the status and return date in the issue table
        $updateSql = "UPDATE issue SET Status = 'returned', ReturnDate = ? WHERE b_id = ? AND s_id = ?";
        $updateStmt = $conn->prepare($updateSql);
        $updateStmt->bind_param("sii", $returnDateFormatted, $bookId, $studentId);
        $updateStmt->execute();

        // Check if the update was successful
        if ($updateStmt->affected_rows > 0) {
            echo '<script>alert("Book returned successfully."); window.location.href="userside.php";</script>';
            exit;
        } else {
            echo "Error updating record: " . $conn->error;
        }

        // Close the statement
        $updateStmt->close();
    } else {
        echo "Return date is past the due date. Cannot update.";
    }
}

// Close the database connection
$conn->close();
?>


   


   


