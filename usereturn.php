<?php
include("connection.php");
//$s_id = $_SESSION['id']; 
//$name = $_SESSION['name'];

$sql = "SELECT * FROM book";
$res = $conn->query($sql);
if(!$res){
    echo "No result found";
}

?>

<html>
<head>
    <link rel="stylesheet" href="admin.css">
    <title>Return</title>
</head>
<body class="back1">
    <header>
        <div class="top">
            <img src="uc.png" style="height: 50px; background-color: antiquewhite;">
        </div>
    </header>

    <div class="main" style="border-radius:20px; width: 546px; height: 400px; margin-left: 408px; margin-top: 45px; background-color: burlywood;">
        <div class="head">
            <h1 style="text-align:center; padding-top: 27px;"> Return book </h1>
        </div>
        <div class="forum">
            <form action="returned.php" method="post">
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
                  <!--  <p class="b1" style=" padding-left: 173px;">
                    <label>Student name:</label>
                    <select name="s_id" id="s_id" style="width:5rem">
                        <?php
                        if($res && mysqli_num_rows($res) > 0){
                            while($row = $res->fetch_assoc()){
                        ?>
                        <option value="<?php echo $row["s_id"]; ?>" style="color:black;background:white;"><?php echo $row["Name"]; ?></option>
                        <?php
                            }
                        }
                        ?>
                    </select>
                    </p>-->
                            
                <p class="b5" style="padding-left:148px;">
                    <label>Return date:</label>
                    <input type="date" name="ReturnDate">
                </p>
                
                
                <input type="number" name="s_id" id="s_id" value="103" hidden/>
                <input type="text" name="Name" id="" value="<?php echo $_SESSION['id']?>"hidden/>
                
                <p class="sub" style="padding-left: 431px; padding-top: 25px;">
                    <input type="submit" value="submit">
                </p>
            </form>
        </div>
    </div>
</body>
</html>
