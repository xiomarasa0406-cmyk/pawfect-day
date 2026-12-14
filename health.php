
<?php
// Connect to the database
include "database.php";
// Delete a selected health record
if (isset($_POST["delete_id"])) {

    $id = (int) $_POST["delete_id"];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM health WHERE id = ?");

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: health.php");
    exit;
}

// Check if the form was submitted
if (isset($_POST["save"])) {

    // Get information from the form
    $activity = $_POST["activity"];
    $date = $_POST["date"];
    $notes = $_POST["notes"];

    // Prepare the SQL command to save the information
    $stmt = mysqli_prepare($conn,
        "INSERT INTO health (activity, date, notes)
        VALUES (?, ?, ?)");

    // Connect the form values to the SQL command
    mysqli_stmt_bind_param($stmt, "sss", $activity, $date, $notes);

    // Save the information in MySQL
    mysqli_stmt_execute($stmt);

    // Return to the page to prevent duplicate submissions
    header("Location: health.php");
    exit;
}
// Display the newest health records first
$result = mysqli_query($conn, "SELECT * FROM health ORDER BY date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health Tracker</title>
   <link rel= "stylesheet" href="design.css">
</head>

<body>

    <!-- Header and navigation menu -->
    <header>
        <!-- Pawfect Day website logo -->
<img src="pawfect day logo.png" alt="Pawfect Day Logo" class="logo">

        <nav>
            <a href="index.php">Home</a>
            <a href="dailycare.php">Daily Care</a>
            <a href="profile.php">Pet Profile</a>
            <a href="health.php" class="active">Health Tracker</a>
            <a href="tips.php">Care Tips</a>
        </nav>
    </header>

    <main class="health-page">
        <h2>Health Tracker</h2>
        <p>Keep track of your dog's health.</p>

        <!-- Form to add health records -->
        <form method="POST">

            <p>
                <label for="activity">Health Activity</label>
            </p>
          <!-- Choose a health activity -->
<select id="activity" name="activity" required>
    <option value="">Select a health activity</option>
    <option value="Vet Visit">🩺 Vet Visit</option>
    <option value="Vaccination">💉 Vaccination</option>
    <option value="Medication">💊 Medication</option>
    <option value="Weight Check">⚖️ Weight Check</option>
    <option value="Dental Care">🦷 Dental Care</option>
    <option value="Symptoms">📝 Symptoms</option>
    <option value="Flea and Tick Prevention">🐾 Flea and Tick Prevention</option>
    <option value="Other">Other</option>
</select>
            <p>
                <label for="date">Date</label>
            </p>
            <input type="date" id="date" name="date" required>

            <p>
                <label for="notes">Notes</label>
            </p>
            <textarea id="notes" name="notes"></textarea>

            <p>
                <button type="submit" name="save">Save Record</button>
            </p>

        </form>

        <hr>

        <h2>Health History</h2>

        <?php
        // Display each saved health record
        while ($row = mysqli_fetch_assoc($result)) {
        ?>

           <!-- Display each health record in a card -->
<div class="health-card">

    <h3>🐾 <?php echo htmlspecialchars($row["activity"]); ?></h3>

    <p><strong>Date:</strong>
        <?php echo htmlspecialchars($row["date"]); ?>
    </p>

    <p><strong>Notes:</strong>
        <?php echo htmlspecialchars($row["notes"]); ?>

    </p>

    <!-- Delete health record -->
<form method="POST">
    <button class="delete-health" name="delete_id"
        value="<?php echo (int) $row['id']; ?>"
        aria-label="Delete record">✕</button>
</form> 
</div>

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
