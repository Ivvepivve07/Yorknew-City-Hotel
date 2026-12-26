<?php

declare(strict_types=1);

require __DIR__ . '/../multiple-use-documents/head.php';
require __DIR__ . '/../multiple-use-documents/booking.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="/multiple-use-documents/booking.css">
</head>

<body>
    <?php require __DIR__ . '/../multiple-use-documents/header.php'; ?>
    <main>

        <?php if (isset($_GET['booked'])): ?>
            <p>Thank you, your booking is confirmed!</p>
        <?php endif; ?>

        <div class="bookingMain">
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
                        <input class="startField" value="name here" name="inputStartDate" type="date" id="bookingStart" min="2027-01-01" required />
                    </div>
                    <div class="inputFeild">
                        <label for="bookingEnd">Choose <span>Last</span> Day</label>
                        <input class="endField" name="inputEndDate" type="date" id="bookingEnd" min="2027-01-01" max="2027-03-31" required />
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