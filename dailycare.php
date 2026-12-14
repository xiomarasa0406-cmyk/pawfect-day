<?php

// Connect to the database
include "database.php";
// Delete a reminder from the database
if (isset($_POST["delete_id"])) {

    $id = (int) $_POST["delete_id"];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM reminders WHERE id = ?");

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    // Refresh the page after deleting
    header("Location: dailycare.php");
    exit;
}
// Save a new reminder
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $date = $_POST["date"];
    $category = $_POST["category"];

    // Insert the reminder safely into MySQL
    $stmt = mysqli_prepare($conn,
        "INSERT INTO reminders (name, reminder_date, category)
        VALUES (?, ?, ?)");

    mysqli_stmt_bind_param($stmt, "sss", $name, $date, $category);
    mysqli_stmt_execute($stmt);

    // Refresh the page after saving
    header("Location: dailycare.php");
    exit;
}

// Retrieve reminders in date order
$reminders = mysqli_query($conn,
    "SELECT * FROM reminders ORDER BY reminder_date ASC");

?>
<!DOCTYPE html>
<html lang="en"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Connect the CSS design -->
    <link rel="stylesheet" href="design.css">

    <title>Pawfect Day - Daily Care</title>
</head>

<body>

    <!-- Website header -->
    <header>

        <!-- Website logo -->
        <img src="pawfect day logo.png" alt="Pawfect Day Logo" class="logo">

        <!-- Navigation menu -->
        <nav>
            <a href="index.php">Home</a>
            <a href="dailycare.php" class="active">Daily Care</a>
            <a href="profile.php">Pet Profile</a>
            <a href="health.php">Health Tracker</a>
            <a href="tips.php">Care Tips</a>
        </nav>

    </header>

    <!-- Main daily care planner -->
    <main class="daily-page">

        <h2>My Pawfect Planner 🐾</h2>
        <p>A little love, every single day.</p>

        <!-- Daily progress section -->
        <div class="daily-progress">

            <h3>Today's Progress</h3>

            <p id="progressText">0%</p>

            <!-- Progress bar -->
            <div class="progress-container">
                <div id="progressBar"></div>
            </div>

            <!-- Display completed activities -->
            <p id="taskCount">0 of 10 activities completed</p>

            <!-- Display a message when all tasks are completed -->
            <p id="successMessage"></p>

        </div>

        <!-- Daily checklist -->
        <h3>Daily Care Checklist</h3>

        <div class="checklist">

            <p><label>
                <input type="checkbox" class="activity">
                🥣 Morning Feeding
            </label></p>

            <p><label>
                <input type="checkbox" class="activity">
                💧 Refresh Water Bowl
            </label></p>

            <p><label>
                <input type="checkbox" class="activity">
                🐾 Potty Breaks
            </label></p>

            <p><label>
                <input type="checkbox" class="activity">
                🦮 Daily Walk
            </label></p>

            <p><label>
                <input type="checkbox" class="activity">
                🎾 Playtime
            </label></p>

            <p><label>
                <input type="checkbox" class="activity">
                🪮 Brushing and Grooming
            </label></p>

            <p><label>
                <input type="checkbox" class="activity">
                🦷 Dental Care
            </label></p>

            <p><label>
                <input type="checkbox" class="activity">
                🍽️ Evening Feeding
            </label></p>

            <p><label>
                <input type="checkbox" class="activity">
                💗 Quality Time
            </label></p>

            <p><label>
                <input type="checkbox" class="activity">
                🌙 Bedtime Potty Break
            </label></p>

        </div>

        <!-- Reset all daily activities -->
        <button id="reset">Reset Checklist</button>

        <hr>

        <!-- Upcoming reminders section -->
        <section class="reminders">

            <h2>Upcoming Reminders 📅</h2>

            <p>Never forget your furry friend's important dates.</p>

          <!-- Display reminders from the database -->
<div id="reminderList">

    <?php while ($row = mysqli_fetch_assoc($reminders)) { ?>

        <div class="reminder-card">

            <!-- Display the calendar date -->
            <div class="reminder-date">

                <?php echo date("M", strtotime($row["reminder_date"])); ?>

                <h3>
                    <?php echo date("d", strtotime($row["reminder_date"])); ?>
                </h3>

            </div>

            <!-- Display the reminder information -->
            <div class="reminder-info">

                <h3><?php echo htmlspecialchars($row["name"]); ?></h3>

                <p><?php echo htmlspecialchars($row["category"]); ?></p>
                <!-- Delete reminder button -->
<form method="POST">
    <input type="hidden" name="delete_id"
           value="<?php echo $row["id"]; ?>">

    <button type="submit" class="delete-reminder"
            onclick="return confirm('Delete this reminder?');">
        🗑 Delete
    </button>
</form>

            </div>

        </div>

    <?php } ?>

            <!-- Form for adding new reminders -->
            <div class="reminder-form">

                <h3>Add a New Reminder</h3>

              <form id="reminderForm" method="POST">

    <label>Reminder Name</label>
    <input type="text" id="reminderName"
           name="name" placeholder="Enter reminder name" required>

    <label>Date</label>
    <input type="date" id="reminderDate"
           name="date" required>

    <label>Category</label>
    <select id="reminderCategory" name="category">
        <option>Veterinary Care</option>
        <option>Birthday</option>
        <option>Insurance Payment</option>
        <option>Grooming</option>
        <option>Medication</option>
        <option>Other</option>
    </select>

    <button type="submit" id="addReminder">
        + Add Reminder
    </button>

</form>
</div>
  </section>
    </main>
    <!-- Website footer -->
    <footer>
  <p>Made with love for your furry friends. 🐾</p>
    </footer>
    <!-- Connect the jQuery library -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Connect our JavaScript file -->
    <script src="script.js?v=2"></script>
</body>
</html>