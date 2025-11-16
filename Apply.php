<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mars Tour</title>
    <!--Link to CSS for decoration and size and others.-->
    <link rel="stylesheet" href="Style (1).css">
    <!--This is link to JavaScript so that way if its just empty they get alert saying that they need to fill the form out.-->
    <script src="Script.js"></script> 
</head>
<body>
<!--This is the menu to take you home or Application-->
    <div class = "menu">
        <a href="index.php">Home</a>
        <a href="Apply.php">Application</a>
    </div>

    <!--This is where people will fill out the form and it links to the other php.-->
    <h1>Pilot Application Form</h1>
    <form action="submit.php" method="post" onsubmit="return ScriptForm();">

        <!--People will enter there first name-->
        <label>Full Name:</label><br>
        <input type="text" name="fullname" id="fullname"><br><br>
        
        <!--Next it will be there Age-->
        <label>Age:</label><br>
        <input type="number" name="age" id="age"><br><br>

        <!--The third one is how many years of experience so that way we know people will be safe-->
        <label>How many years of flight experience:</label><br>
        <input type="number" name="experience" id="experience"><br><br>

        <!--This gives us to see people point of view why they want to ride it.-->
        <label>Why do you want to fly to Mars: </label><br>
        <textarea name="reason" id="reason" Style="width: 400px;"></textarea><br><br>

        <!--This is incase of people want to ride again or if they had experience before.-->
        <label>Have you flown before?</label><br>

        <!--This is the selection box to pick yes or no.-->
        <select name="flown" id="flown">
            <option value="">Select one</option>
            <option value="Yes">Yes</option>
            <option value="No">No</option>
        </select><br><br>
        
        <!--After filling this out they click this box to submit.-->
        <input type="submit" value="Submit Application">

    </form>
</body>
</html>