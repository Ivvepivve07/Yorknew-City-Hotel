<?php

$name = $_POST['inputName'];
$roomType = $_POST['roomType'];
$bookingStart = $_POST['inputStartDate'];
$bookingEnd = $_POST['inputEndDate'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['inputName'] ?? '');
    $roomType = $_POST['roomType'] ?? '';
    $bookingStart = $_POST['inputStartDate'] ?? '';
    $bookingEnd = $_POST['inputEndDate'] ?? '';
}
