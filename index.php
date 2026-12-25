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

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Gloock&family=Petrona:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>

<body>
    <header>
        <div class="navBox">
            <div>
                <nav class="optionBoxOne">
                    <h2 class="exploreTitle">explore</h2>
                    <div class="exploreOptions">
                        <a href="#">Envoirment</a>
                        <a href="#">Rooms</a>
                    </div>
                </nav>
            </div>

            <div class="logoBox">
                <img class="logo" src="/images/Hunter-Liscence.svg" alt="Logo">
            </div>

            <div>
                <nav class="optionBoxTwo">
                    <h2 class="exploreTitle">explore</h2>
                    <div class="exploreOptions">
                        <a href="#">Envoirment</a>
                        <a href="#">Rooms</a>
                    </div>
                </nav>
            </div>
        </div>
    </header>
    <main>
        <div class="hotelName">
            <h1>Yorknew</h1>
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