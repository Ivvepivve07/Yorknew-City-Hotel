<?php
$database = new PDO('sqlite:' . __DIR__ . '/booking.db');
$database->exec('CREATE TABLE IF NOT EXISTS booking (
    id INTEGER PRIMARY KEY,
    name varchar(50),
    room_Type VARCHAR(10),
    booking_Start DATE,
    booking_End DATE
)');
