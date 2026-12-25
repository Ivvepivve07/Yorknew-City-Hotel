<?php

declare(strict_types=1);

require __DIR__ . '/booking.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yorknew City Hotel</title>
    <link rel="stylesheet" href="/index.css">
</head>

<body>
    <header>
        <img class="logo" src="/images/Hunter-Liscence.svg" alt="Logo">
    </header>
    <main>
        <div class="heroImage">
            <div class="hotelName">
                <h1>Yorknew</h1>
            </div>
        </div>
    </main>
    <?php if (isset($_GET['booked'])): ?>
        <p>Thank you, your booking is confirmed!</p>
    <?php endif; ?>
    <form action="" method="POST">
        <div>
            <label for="visitorName">Enter your name</label>
            <input name="inputName" type="text" id="visitorName" value="" />
        </div>

        <div>
            <label for="roomType">Choose room type</label>

            <select name="roomType" id="roomType">
                <option value="budget">Budget</option>
                <option value="standard">standard</option>
                <option value="luxury">Luxury</option>
            </select>
        </div>

        <div>

            <label for="bookingStart">Choose first day of booking</label>
            <input name="inputStartDate" type="date" id="bookingStart" value="" />
        </div>
        <div>
            <label for="bookingEnd">Choose last day of booking</label>
            <input name="inputEndDate" type="date" id="bookingEnd" value="" />
        </div>
        <div>
            <button>confirm information</button>
        </div>
    </form>


</body>

</html>