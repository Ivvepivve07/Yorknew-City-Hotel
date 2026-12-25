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
                    <div class="exploreOptions">
                        <a class="headerLink" href="#">Envoirment</a>
                        <a class="headerLink" href="#">Rooms</a>
                    </div>
                </nav>
            </div>

            <div class="logoBox">
                <a href="index.php">
                    <img class="logo" src="/images/Hunter-Liscence.svg" alt="Logo">
                </a>
            </div>

            <div>
                <nav class="optionBoxTwo">
                    <div class="exploreOptions">
                        <a class="headerLink" href="#">Deals</a>
                        <a class="headerLink" href="/bookingsite.php">Booking</a>
                    </div>
                </nav>
            </div>
        </div>
    </header>
    <main>
        <div class="mainContent">
            <div class="mainDescription">
                <h1>The Worlds most <br> <span>exotic</span> island</h1>
                <h2>Book your stay now</h2>
            </div class="cardBox">
            <div class="imageCards">
                <img src="" alt="">
                <img src="" alt="">
                <img src="" alt="">
            </div>
        </div>
    </main>