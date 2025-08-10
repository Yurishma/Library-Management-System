<?php
include("connection.php");
    $book=$_GET["Book_name"];
    $name=$_GET["name"];
    $issue=$_GET["issue"];
    $due=$_GET["due"];
    ?>


<html>
   
<form id="accept-form" action="update.php" method="POST">
    <label for="book">Book Name:</label>
    <input type="text" id="book" name="Book_name" value="<?php echo $book?>" readonly>
    <label for="student">Student Name:</label>
    <input type="text" id="student" name="Name" value="<?php echo $name?>" readonly>
    <label for="issue">Issue Date:</label>
    <input type="text" id="issue" name="IssueDate" value="<?php echo $issue?>" readonly>
    <label for="due">Due Date:</label>
    <input type="text" id="due" name="DueDate" value="<?php echo $due?>" readonly>
    
    <input type="submit" value="Accept">

</form>
<style>
    /* CSS for the form */
#accept-form {
  width: 300px;
  margin: 0 auto;
  padding: 20px;
  background-color: #f4f4f4;
  border-radius: 10px;
}

#accept-form label {
  display: block;
  margin-bottom: 10px;
  font-weight: bold;
}

#accept-form input[type="text"] {
  width: calc(100% - 20px);
  padding: 8px;
  margin-bottom: 15px;
  border: 1px solid #ccc;
  border-radius: 5px;
}

#accept-form input[type="submit"] {
  width: 100%;
  padding: 10px;
  background-color: #4CAF50;
  color: white;
  border: none;
  border-radius: 5px;
  cursor: pointer;
}

#accept-form input[type="submit"]:hover {
  background-color: #45a049;
}

/* Center the form */
html, body {
  height: 100%;
}

body {
  display: flex;
  justify-content: center;
  align-items: center;
  background-color: #f2f2f2;
}
</style>
</html>

