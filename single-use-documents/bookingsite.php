<?php require __DIR__ . '/../multiple-use-documents/booking.php'; ?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yorknew City Hotel</title>
    <link rel="stylesheet" href="/multiple-use-documents/index.css">
    <link rel="stylesheet" href="/multiple-use-documents/booking.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Gloock&family=Petrona:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>

<body>
    <header>
        <div class="navBox">
            <div>
                <nav class="optionBoxOne">
                    <div class="exploreOptions">
                        <a class="headerLink" href="#">Envoirment</a>
                        <a class="headerLink" href="#">Rooms</a>
                    </div>
                </nav>
            </div>

            <div class="logoBox">
                <a href="/multiple-use-documents/index.php">
                    <img class="logo" src="/images/Hunter-Liscence.svg" alt="Logo">
                </a>
            </div>

            <div>
                <nav class="optionBoxTwo">
                    <div class="exploreOptions">
                        <a class="headerLink" href="#">Deals</a>
                        <a class="headerLink" href="/single-use-documents/bookingsite.php">Booking</a>
                    </div>
                </nav>
            </div>
        </div>
    </header>
    <main>
        <div class="hotelName">
            <h1>Yorknew</h1>
        </div>

        <?php if (isset($_GET['booked'])): ?>
            <p>Thank you, your booking is confirmed!</p>
        <?php endif; ?>
        <form action="" method="POST">
            <div>
                <label for="visitorName">Enter your name</label>
                <input name="inputName" type="text" id="visitorName" required />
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
                <input name="inputStartDate" type="date" id="bookingStart" min="2027-01-01" required />
            </div>
            <div>
                <label for=" bookingEnd">Choose last day of booking</label>
                <input name="inputEndDate" type="date" id="bookingEnd" min="2027-01-01" max="2027-03-31" required />
            </div>
            <div>
                <button>confirm information</button>
            </div>
        </form>

        <?php foreach ($errors as $error): ?>
            <p class="errorMessage"><?= htmlspecialchars($error) ?></p>
        <?php endforeach; ?>


    </main>
</body>

</html>