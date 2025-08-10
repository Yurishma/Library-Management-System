<?php
// Include the database connection
include("connection.php");

// Check if user is logged in and retrieve user's session ID

if(!isset($_SESSION['id'])) {
    // Redirect user to login page if not logged in
    header("Location: userside.php");
    exit();
}

// Fetch user details from the database based on session ID
$id = $_SESSION['id'];
$sql = "SELECT * FROM student WHERE s_id = '$id'";
$result = $conn->query($sql);

// Check if user details are found
if ($result->num_rows > 0) {
    // Fetch user details
    $row = $result->fetch_assoc();
    $s_id = $row['s_id'];
    $name = $row['Name'];
    $faculty = $row['Faculty'];
    if ($faculty == 'BCA' || $faculty == 'BBM') {
        $semester = $row['Semester'];
        $year = ""; // Set year to empty string
    } elseif ($faculty == 'BBS') {
        $year = $row['Year'];
        $semester = ""; // Set semester to empty string
    } else {
        // Handle other faculties if needed
        $semester = "";
        $year = "";
    }
} else {
    // No user details found
    $s_id = "";
    $name = "";
    $faculty = "";
    $semester = "";
    $year = "";
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <!-- Add your CSS stylesheets here -->
</head>
<body>
    <!-- Header section -->
    <header>
        <h1>User Profile</h1>
    </header>

    <!-- Main content section -->
    <main>
        <!-- Display user details -->
        <div>
            <p><strong>Student ID:</strong> <?php echo $s_id; ?></p>
            <p><strong>Name:</strong> <?php echo $name; ?></p>
            <p><strong>Faculty:</strong> <?php echo $faculty; ?></p>
            <?php if ($semester !== ""): ?>
                <p><strong>Semester:</strong> <?php echo $semester; ?></p>
            <?php elseif ($year !== ""): ?>
                <p><strong>Year:</strong> <?php echo $year; ?></p>
            <?php endif; ?>
            <!-- Add more details as needed -->
        </div>
    </main>

    <!-- Footer section -->
    <footer>
        <!-- Add your footer content here -->
    </footer>
</body>
</html>
