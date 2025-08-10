<?php
include("connection.php");
$name = $_POST['Name']; // Ensure the key matches your form input name
$faculty = $_POST['Faculty'];
$email = $_POST['email'];
$sem = $_POST['Semester'] ?? ' ';
$year = $_POST['Year'] ?? ' '; // Ensure the key matches your form input name
$pass=$_POST['password'];
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo '<script>alert("Please enter a valid email"); window.location.href="register.php";</script>';
    exit; // Exit the script to prevent further execution
}

else{
// SQL query with corrected variable names and column names
$sql = "INSERT INTO student (`Name`, `Faculty`,`email`,`Semester`,`Year`,`password`) 
        VALUES ('$name','$faculty', '$email', '$sem', '$year','$pass')";

// Execute the query
$result = $conn->query($sql);

// Check if the query was successful
if ($result) {
    echo "<script>alert('successful')</script>";
    header("Location:userlog.php");
} else {
    echo "Error: " . $conn->error;
}
}

// Close the database connection
$conn->close();
?>
