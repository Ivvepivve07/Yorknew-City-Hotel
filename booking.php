<?php

require __DIR__ . '/createdb.php';

$name = $_POST['inputName'];
$roomType = $_POST['roomType'];
$bookingStart = $_POST['inputStartDate'];
$bookingEnd = $_POST['inputEndDate'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['inputName'] ?? '');
    $roomType = $_POST['roomType'] ?? '';
    $bookingStart = $_POST['inputStartDate'] ?? '';
    $bookingEnd = $_POST['inputEndDate'] ?? '';

    if ($name !== ''){
        $statement = $database->prepare(
            "INSERT INTO booking(name, room_Type, booking_Start, booking_End)"
        )
    }
}
