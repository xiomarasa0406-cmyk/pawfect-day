
<?php
// Connect to our database
include "database.php";

// Get pet information from the pets table
$sql = "SELECT * FROM pets";

// Run the SQL query
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Profile</title>
    <link rel= "stylesheet" href="design.css">
</head>

<body>

    <!-- Header and navigation menu -->
    <header>
        <h1>Pawfect Day</h1>

        <nav>
            <a href="index.php">Home</a>
            <a href="dailycare.php">Daily Care</a>
            <a href="profile.php" class="active">Pet Profile</a>
            <a href="health.php">Health Tracker</a>
            <a href="tips.php">Care Tips</a>
        </nav>
    </header>

    <main>
        <h2>My Pet Profile</h2>

        <?php
        // Display each pet from the database
        while ($pet = mysqli_fetch_assoc($result)) {
        ?>

            <h2><?php echo htmlspecialchars($pet["name"]); ?></h2>

            <p>Breed: <?php echo htmlspecialchars($pet["breed"]); ?></p>

            <p>Birthday: <?php echo htmlspecialchars($pet["birthday"]); ?></p>

            <p>Gender: <?php echo htmlspecialchars($pet["gender"]); ?></p>

        <?php
        } // End the loop

        // Close the database connection
        mysqli_close($conn);
        ?>

    </main>

    <footer>
        <p>Made with love for your furry friends.</p>
    </footer>

</body>
</html>
