<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>submitted</title>
    <!--Link to CSS for decoration and size and others.-->
    <link rel="stylesheet" href="Style (1).css">
</head>
<body>

    <?php 
    /*This stores the trip date for the countdown*/
    $tripDate = "December 31, 2025 10:00 AM";
    ?>

    <!--This is incase of people want to ride again or if they had experience before.-->
    <div class = "menu">
        <!--This the menu so you can go to home page or application.-->
        <a href="index.php">Home</a>
        <a href="Apply.php">Application</a>
        <a href="clock.php">Next Mars Trip</a>
    </div>
    <!--This is the title on this page-->
    <h1 style="text-align: center;">Next Mars Trip Countdown</h1>

    <!--This is the coundown on how mayn days, hours and minutes-->
    <div id="clock" style="font-size: 28px; text-align:center; margin-top: 20px;"></div>

    <!--This shows the message how close the trip is.-->
    <div id="message" style="font-size: 22px; text-align: center; margin-top:10px"></div>

    <script>
        /*This gets the trip date on php so Javascript can use it*/
        let tripTime = new Date("<?php echo $tripDate; ?>").getTime();
        /*The function calculate and updates the Countdown*/
        function updateClock() {
        /*The JavaScript gets the current time.*/
        let now = new Date().getTime();
        /*This calculates how much time is left until the Mars trip*/
        let timeLeft = tripTime - now;
        /*How many days are left*/
        let days = Math.floor(timeLeft / (1000 * 60 * 60 * 24));
        /*how many full hours are left*/
        let hours = Math.floor((timeLeft % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        /*how many minutes are left*/
        let minutes = Math.floor((timeLeft % (1000 * 60 * 60)) / (1000 * 60));
        /*This will show the countdown on the page*/
        document.getElementById("clock").innerHTML =
        days + " days " + hours + " hours " + minutes + " minutes";

        /*Pick a message based on how many days are left.*/
        let message = "";
        
        /*This is if else statement if its under 30 days it will take that and placed it on the let message*/
        if (days>30) {
            message = "Plenty of time left!";
        } else if (days > 7) {
            message = "Getting Closer!";
        } else if (days > 1) {
            message = "You better ready! Get your bags ready!";
        } else if (days > 0) {
            message = "Its getting ready to launch it will not hesitate to leave you";
        } else {
            message = "The ship is gone!"
        }

        /*Show the message on the page*/
        document.getElementById("message").innerHTML = message;
    }

        /*It starts the countdown and it keeps it update*/
        updateClock();
        setInterval(updateClock, 60000);


    </script>

</body>
</html>