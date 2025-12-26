<?php
include 'ryouga.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM events WHERE id = :id");
    $stmt->bindParam(':id', $id);
    
    if ($stmt->execute()) {
        echo "Event deleted successfully!";
    } else {
        echo "Error deleting event!";
    }
}
?>
