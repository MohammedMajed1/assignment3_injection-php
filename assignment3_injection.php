<?php
$host = "localhost";
$username= "root";
$password = "";
$database_name = "testdatabase";

$connection = new mysqli($host,$username,$password,$database_name);

if(isset($_POST['login'])){
    $username = $_POST["username"];
    $password = $_POST["password"];

    $statment = $connection->prepare(
        "SELECT * FROM users WHERE username = ? AND password = ?"
    );

    $statment->bind_param("ss",$username,$password);
    $statment->execute();

    $result = $statment->get_result();

    if($result->num_rows >= 1){
        echo "login data true";
    }else {
        echo "login data false";
    }
    $statment->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sql injection</title>
</head>
<body>
    <center>
        <form method="post">
            <input type="text" name="username">
            <br>
            <br>
            <label> password</label>
            <input type="password" name="password">
            <br>
             <input type="submit" name="login" value="login">
        </form>
    </center>
</body>
</html>