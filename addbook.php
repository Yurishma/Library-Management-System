<?php
include("connection.php");

// Retrieve form data using $_POST
$Book = $_POST['Book_name']; // Ensure the key matches your form input name
$Author = $_POST['Author'];
$Publication = $_POST['Publication'];
$Quantity = $_POST['Quantity'];
$Availability = $_POST['Availability']; // Ensure the key matches your form input name
$Rent = $_POST['Rent'];
 // Ensure the key matches your form input name

// SQL query with corrected variable names and column names
$sql = "INSERT INTO book (Book_name, Author, Publication, Quantity, Availability, Rent ) 
        VALUES ('$Book', '$Author', '$Publication', '$Quantity', '$Availability', '$Rent')";

// Execute the query
$result = $conn->query($sql);

// Check if the query was successful
if ($result) {
    echo '<script>alert("successful"); window.location.href="adside.php";</script>';
    exit;
} else {
    echo "Error: " . $conn->error;
}

// Close the database connection
$conn->close();
?>
