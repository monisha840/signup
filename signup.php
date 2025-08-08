<?php

$host = "localhost";
$dbname = "signup";
$username = "root";
$password  = "";

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die("connection failed: ". $conn->connect_error);
}

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["namee"]);
    $email = trim($_POST["email"]);
    $pass = MD5(trim($_POST["passwordd"]));

$stmt = $conn->prepare("INSERT INTO sign(namee,email,passwordd) VALUES(?,?,?)");
$stmt->bind_param("sss", $name, $email,$pass);

if ($stmt->execute()) {
    echo" success";
}
else {
    echo " signup failed: " . $stmt ->error;
}

$stmt->close();
}

$conn->close();
?>
