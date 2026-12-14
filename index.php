<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel= "stylesheet" href="design.css">

    <title> pawfect day</title>
</head>
<body>
  
    <!-- Website header -->
    <header>
    <!-- Pawfect Day website logo -->
<img src="pawfect day logo.png" alt="Pawfect Day Logo" class="logo">
<!-- Website header and navigation menu -->

    <!-- Links to each page -->
    <nav>
       <a href="index.php" class="active">Home</a>
        <a href="dailycare.php">Daily Care</a>
        <a href="profile.php">Pet Profile</a>
        <a href="health.php">Health Tracker</a>
        <a href="tips.php">Care Tips</a>
    </nav>
        <!-- Dog picture slideshow -->
</header>

<!-- Dog picture slideshow -->
<div class="slideshow">

    <img src="dog1.jpg" alt="Cute puppy" class="slide">

    <img src="dog2.jpg" alt="Happy dog" class="slide">

    <img src="dog3.jpg" alt="Adorable dog" class="slide">

    <img src="dog4.avif" alt="Cute dog" class="slide">

    <img src="dog5.jpg" alt="Lovely puppy" class="slide">

</div>
    </header>

    <!-- Welcome section -->
    <main>
        <h2>Welcome to Pawfect Day!</h2>

        <p>A little love, every single day.</p>

        <p>Keep track of your dog's daily care, 
        health, and happy moments.</p>

      <!-- Open the Daily Care page -->
<button onclick="window.location.href='dailycare.php'">
    Get Started
</button> 

<!-- Homepage navigation cards -->
<div class="cards">

    <a href="dailycare.php" class="card">
        <h3>🦴 Daily Care</h3>
        <p>Track daily activities.</p>
    </a>

    <a href="profile.php" class="card">
        <h3>🐶 Pet Profile</h3>
        <p>Meet your furry friend.</p>
    </a>

    <a href="health.php" class="card">
        <h3>🩺 Health Tracker</h3>
        <p>Keep health records.</p>
    </a>

    <a href="tips.php" class="card">
        <h3>💗 Care Tips</h3>
        <p>Learn helpful tips.</p>
    </a>

</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Connect our JavaScript file -->
<script src="script.js"></script> 
    </main>

    <!-- Website footer -->
    <footer>
        <p>Made with love for your furry friends.</p>
    </footer>
  <!-- Connect the jQuery library -->

</body>
</html>