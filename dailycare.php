<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel= "stylesheet" href="style.css">

    <title> pawfect day</title>
</head>
<body>
      <!-- Website header -->
    <header>
        <h1>Pawfect Day</h1>
        <a href="index.php">Home</a>
    </header>

    <!-- Daily care section -->
    <main>
        <h2>Daily Care</h2>
        <p>Keep track of your dog's daily activities.</p>

        <!-- Daily checklist -->
        <div class="checklist">

            <p><label>
                <input type="checkbox" class="activity">
                Feeding
            </label></p>

            <p><label>
                <input type="checkbox" class="activity">
                Fresh Water
            </label></p>

            <p><label>
                <input type="checkbox" class="activity">
                Potty Break
            </label></p>

            <p><label>
                <input type="checkbox" class="activity">
                Walking
            </label></p>

            <p><label>
                <input type="checkbox" class="activity">
                Playtime
            </label></p>

        </div>

        <!-- Daily progress -->
        <h3>Today's Progress</h3>
        <p id="progressText">0%</p>
        <!-- Daily progress bar from 0 to 100 -->
<div class="progress-container">
    <div id="progressBar"></div>
</div>

        <button id="reset">Reset Checklist</button>

    </main>

    <footer>
        <p>Made with love for your furry friends.</p>
    </footer>
    <!-- Connect the jQuery library -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Connect our JavaScript file -->
<script src="script.js"></script>
</body>
</html>