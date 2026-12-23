<?php

require __DIR__ . '/createdb.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['inputName'] ?? '');
    $roomType = $_POST['roomType'] ?? '';
    $bookingStart = $_POST['inputStartDate'] ?? '';
    $bookingEnd = $_POST['inputEndDate'] ?? '';

    $availableRoom = in_array($roomType, ['budget', 'standard', 'luxury'], true);
    $availableDate = $bookingStart !== '' && $bookingEnd >= $bookingStart;

    if ($name !== '' && $availableRoom && $availableDate) {
        $statement = $database->prepare(
            'INSERT INTO booking(name, room_Type, booking_Start, booking_End)
            VALUES(:name, :roomType, :start, :end)'
        );

        $statement->execute([
            ':name' => $name,
            ':roomType' => $roomType,
            ':start' => $bookingStart,
            ':end' => $bookingEnd,
        ]);

        header('location: index.php?booked=1');
        exit;
    }
}
