<?php
include("connection.php");
$name = $_POST['Name']; // Ensure the key matches your form input name
$faculty = $_POST['Faculty'];
$email = $_POST['email'];
$sem = $_POST['Semester'];
$year = $_POST['Year']; // Ensure the key matches your form input name

// SQL query with corrected variable names and column names
$sql = "INSERT INTO student (`Name`, `Faculty`,`email`,`Semester`,`Year`) 
        VALUES ('$name','$faculty', '$email', '$sem', '$year')";

// Execute the query
$result = $conn->query($sql);

// Check if the query was successful
if ($result) {
    echo '<script>alert("Successful"); window.location.href="addstu.php";</script>';
    exit;
} else {
    echo "Error: " . $conn->error;
}

// Close the database connection
$conn->close();
?>
