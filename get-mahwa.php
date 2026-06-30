<?php
session_start();
require_once 'db.php'; // Include your database connection

// Set the content type to JSON
header('Content-Type: application/json');

// Fetch manhwa data from the database
$sql = "SELECT MANHWA_ID, TITLE, AUTHOR, ManhwaImage, DESCRIPTION, AVGRATING FROM TBLMANHWA";
$result = $conn->query($sql);

$manhwaList = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $manhwaList[] = [
            'id' => $row['MANHWA_ID'],
            'title' => $row['TITLE'],
            'author' => $row['AUTHOR'],
            'image' => $row['ManhwaImage'] ? $row['ManhwaImage'] : 'default_image.png', // Use a default image if none exists
            'description' => $row['DESCRIPTION'],
            'genre' => 'Unknown' // You can modify this if you have a genre table
        ];
    }
}

// Return the manhwa list as JSON
echo json_encode($manhwaList);

// Close the database connection
$conn->close();
?>