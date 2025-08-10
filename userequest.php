<?php
include("connection.php");
if (isset($_SESSION["id"])) {
    $id = $_SESSION["id"];
} else {    
    $id = 0;
}
$sql = "SELECT * FROM book";
$res = $conn->query($sql);
if(!$res){
    echo "No result found";
}
echo $id;



?>
<html>
<head>
    <link rel="stylesheet" href="admin.css">
    <title>Request</title>
</head>
<body class="back1">
    <header>
        <div class="top">
            <img src="uc.png" style="height: 50px; background-color: antiquewhite;">
        </div>
    </header>

    <div class="main" style="border-radius:20px; width: 546px; height: 400px; margin-left: 408px; margin-top: 45px; background-color: burlywood;">
        <div class="head">
            <h1 style="text-align:center; padding-top: 27px;"> Request book </h1>
        </div>
        <div class="forum">
            <form action="userissue.php" method="post">
                <p class="b1" style=" padding-left: 173px;">
                    <label>Book name:</label>
                    <select name="b_id" id="b_id" style="width:5rem">
                        <?php
                        if($res && mysqli_num_rows($res) > 0){
                            while($row = $res->fetch_assoc()){
                        ?>
                        <option value="<?php echo $row["b_id"]; ?>" style="color:black;background:white;"><?php echo $row["Book_name"]; $book = $row['Book_name'] ?></option>
                        <?php
                            }
                        }
                        ?>
                    </select>
                    </p>
                            
                <p class="b5" style="padding-left:148px;">
                    <label>Issue date:</label>
                    <input type="date" name="IssueDate">
                </p>
                <p class="b6" style="padding-left:150px;">
                    <label>Due date:</label>
                    <input type="date" name="DueDate">
                </p>
                
                <input type="number" name="s_id" id="" value="<?php echo $id?>" hidden/>
                
                <p class="sub" style="padding-left: 431px; padding-top: 25px;">
                    <input type="submit" value="submit">
                </p>
            </form>
        </div>
    </div>
</body>
</html>
