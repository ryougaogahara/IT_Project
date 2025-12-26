<?php
$servername = "localhost";
$username = "root"; // あなたのMySQLのユーザー名
$password = ""; // あなたのMySQLのパスワード
$dbname = "calendar_app";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
