<?php
// Read the information from the JSON file
$jsonData = file_get_contents("tips.json");

// Convert the JSON information into a PHP array
$tips = json_decode($jsonData, true);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Connect the CSS design -->
    <link rel="stylesheet" href="design.css">

    <title>Pawfect Day - Care Tips</title>
</head>

<body>

    <!-- Website header -->
    <header>

        <!-- Website logo -->
        <img src="pawfect day logo.png" alt="Pawfect Day Logo" class="logo">

        <!-- Navigation menu -->
        <nav>
            <a href="index.php">Home</a>
            <a href="dailycare.php">Daily Care</a>
            <a href="profile.php">Pet Profile</a>
            <a href="health.php">Health Tracker</a>
            <a href="tips.php" class="active">Care Tips</a>
        </nav>

    </header>

    <!-- Main care tips section -->
    <main class="tips-page">

        <h2>Pawfect Care Tips</h2>

        <p>
            Learn how to keep your furry friend happy,
            healthy, safe, and comfortable every day.
        </p>

        <!-- Container for all care tip cards -->
        <div class="tips-grid">
           <?php
          // Go through each care tip from the JSON file
            foreach ($tips as $tip) {
            ?>
          <!-- Individual care tip card -->
          <div class="tip-card">
  <!-- Display the icon -->
    <div class="tip-icon">
        <?php echo htmlspecialchars($tip["icon"]); ?>
   </div>

   <!-- Display the title -->
                    <h3>
       <?php echo htmlspecialchars($tip["title"]); ?>
                    </h3>

                    <!-- Display the detailed information -->
                    <p>
                   <?php echo htmlspecialchars($tip["tip"]); ?>
                    </p>
                </div>

            <?php
            }
            ?>

        </div>

        <!-- Important pet health disclaimer -->
        <p class="disclaimer">
            These care tips are for educational purposes.
            Always consult your veterinarian for advice.
        </p>

    </main>

</body>

</html>