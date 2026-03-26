<?php
sesion_start();
require 'db.php';
if($_SERVE['REQUEST_METHOD'] == 'POST'){
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $stmt =$pdo->prepare("SELECT * FROM users WHERE
    username = ? AND password =?");
    $stmt->execute([$username, $password]);

    if($stmt->rowcount() > 0){
        $_SESSION['user'] ='username'
        header("Location: dashboard.php");
        exit();
    }else{
        $error = "Invalid username or Password";
    }

}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Login</h2>
    <?php if (!empty($error)) echo "p style = 'color:red'>$error</php>"
    <form method="POST">
  <label for="fname">First name:</label><br>
  <input type="text" id="fname" name="fname"><br>
  <label for="lname">Last name:</label><br>
  <input type="password" name="password"><br>
  <button type="">Login</button>
   </form>
    
</body>
</html>