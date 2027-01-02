<?php

declare(strict_types=1);

require __DIR__ . '/../multiple-use/booking.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php require __DIR__ . '/../multiple-use/head.php'; ?>
    <link rel="stylesheet" href="/multiple-use/booking.css">
</head>

<body>
    <?php require __DIR__ . '/../multiple-use/header.php'; ?>
    <main>

        <?php if (isset($_GET['booked'])): ?>
            <p>Thank you, your booking is confirmed!</p>
        <?php endif; ?>

        <div class="bookingMain">
            <div class="calendarBox">
                <h1 class="calendarTitle">Calender</h1>
                <div class="calendarInfo">
                    <h2 class="freeInfo">Day is Free: <span class="freeBox"></span></h2>
                    <h2 class="bookedInfo">Day is Booked: <span class="bookedBox"></span></h2>
                </div>
                <div class="calendar">
                    <?php for ($i = 1; $i <= 31; $i++): ?>
                        <?php $date = sprintf('2027-01-%02d', $i); ?>
                        <?php $isBooked = false; ?>
                        <?php foreach ($bookings as $booking) {
                            if ($date >= $booking['booking_Start'] && $date < $booking['booking_End']) {
                                $isBooked = true;
                            }
                        } ?>
                        <span class="<?= $isBooked ? 'booked' : 'free' ?>"><?= ($i) ?></span>
                    <?php endfor; ?>
                </div>
            </div>
            <div class="bookingForm">

                <form action="" method="POST">
                    <div class="inputFeild">
                        <label for="visitorName">Enter your <span>Name:</span></label>
                        <input class="nameField" name="inputName" type="text" id="visitorName" placeholder="Gon Freecss" required />
                    </div>

                    <div class=" inputFeild">
                        <label for="roomType">Choose <span>Room</span> type:</label>

                        <select class="roomField" name="roomType" id="roomType">
                            <option value="budget">Budget</option>
                            <option value="standard">standard</option>
                            <option value="luxury">Luxury</option>
                        </select>
                    </div>

                    <div class="inputFeild">

                        <label for="bookingStart">Choose <span>First</span> Day:</label>
                        <input class="startField" name="inputStartDate" type="date" id="bookingStart" min="2027-01-01" max="2027-01-31" required />
                    </div>
                    <div class="inputFeild">
                        <label for="bookingEnd">Choose <span>Last</span> Day</label>
                        <input class="endField" name="inputEndDate" type="date" id="bookingEnd" min="2027-01-01" max="2027-01-31" required />
                    </div>
                    <div class="inputFeild confirmButton">
                        <button class="confirmField">Confirm information!</button>
                    </div>
                </form>
            </div>
            <div class="bookingOptions"></div>
        </div>

        <?php foreach ($errors as $error): ?>
            <p class="errorMessage"><?= htmlspecialchars($error) ?></p>
        <?php endforeach; ?>


    </main>
</body>

</html>