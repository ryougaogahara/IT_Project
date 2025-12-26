<?php
include 'ryouga.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $start_datetime = $_POST['start_datetime'];
    $end_datetime = $_POST['end_datetime'];
    $description = $_POST['description'];
    $userId = $_POST['userId'];

    $stmt = $conn->prepare("INSERT INTO events (title, start_datetime, end_datetime, description,userId) 
                            VALUES (:title, :start_datetime, :end_datetime, :description , :userId)");
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':start_datetime', $start_datetime);
    $stmt->bindParam(':end_datetime', $end_datetime);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':userId', $userId);

    echo $end_datetime;

    if ($stmt->execute()) {
        echo "Event added successfully!";
    } else {
        echo "Error adding event!";
    }
}
?>
