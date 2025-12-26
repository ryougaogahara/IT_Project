<?php
include 'ryouga.php';
include_once('./model/functions.php');

$userId = $_SESSION['userId'];

$stmt = $conn->prepare('SELECT * FROM `events` WHERE `userId` = :userId');
$stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
$stmt->execute();
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);


echo json_encode($events);
?>
