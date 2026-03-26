<?php>
$host = 'localhost';
$host = simple_login;
$user = 'root';
$pass = '';

try{
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass)
    $pdo->setAtribute(PDO: : ATTR_ERRMODE,
    PDO: :ERRMODE_EXCEPTION);
}catch (PDOException $e){
    die("Connection failed: ". $e->get_Message());

    
}
?>