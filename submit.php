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
    <!--This is incase of people want to ride again or if they had experience before.-->
    <div class = "menu">
        <!--This the menu so you can go to home page or application.-->
        <a href="index.php">Home</a>
        <a href="Apply.php">Application</a>

    </div>
    <!--This is saying thank you for filling out..-->
    <h1>Thank You for Applying!</h1>
    <p>Your pilot application has beem submitted. We will be reviewing this and hopefully get right back to you.</p>
    
    <h2>Your information:</h2>
    <!--This PHP gets the user info that they typed in and displays it. -->
    <p><strong>Full Name:</strong> <?php echo $_POST["fullname"]; ?></p>
    <p><strong>Age:</strong> <?php echo $_POST["age"]; ?></p>
    <p><strong>Years of Flight Experience:</strong> <?php echo $_POST["experience"]; ?></p>
    <p><strong>reason why fly to Mars:</strong> <?php echo $_POST["reason"]; ?></p>
    <p><strong>Have you flown before?:</strong> <?php echo $_POST["flown"]; ?></p>


</body>
</html>