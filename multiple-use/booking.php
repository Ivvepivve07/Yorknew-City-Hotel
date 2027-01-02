<?php

declare(strict_types=1);

require __DIR__ . '/../single-use/createdb.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['inputName'] ?? '');
    $roomType = $_POST['roomType'] ?? '';
    $bookingStart = $_POST['inputStartDate'] ?? '';
    $bookingEnd = $_POST['inputEndDate'] ?? '';

    $availableRoom = in_array($roomType, ['budget', 'standard', 'luxury'], true);


    if ($name === '') {
        $errors[] = 'Please enter your name';
    }
    if (!$availableRoom) {
        $errors[] = 'Please enter an avalaible room';
    }
    if ($bookingStart < '2027-01-01' || $bookingEnd > '2027-01-31') {
        $errors[] = 'Dates must be in January 2027.';
    }
    if ($bookingEnd <= $bookingStart) {
        $errors[] = 'Please enter eligible date';
    }

    if (empty($errors)) {

        $check = $database->prepare('SELECT COUNT(*) FROM booking
        WHERE room_Type = :roomType
        AND booking_Start < :newEnd
        AND booking_End > :newStart');

        $check->execute([
            ':roomType' => $roomType,
            ':newStart' => $bookingStart,
            ':newEnd' => $bookingEnd,
        ]);

        $alreadyBooked = (int) $check->fetchColumn();

        if ($alreadyBooked > 0) {
            $errors[] = 'this room is already booked for those dates';
        }

        if (empty($errors)) {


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

            header('Location: /single-use/bookingsite.php?booked=1');
            exit;
        }
    }
}

$bookings = $database->prepare(
    'SELECT booking_Start, booking_End FROM booking
    WHERE room_Type = :roomType'
);

$bookings->execute([':roomType' => 'budget']);

$bookings = $bookings->fetchAll(PDO::FETCH_ASSOC);
