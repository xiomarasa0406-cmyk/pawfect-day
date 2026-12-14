// Wait until the website finishes loading.
$(document).ready(function () {

    // Update the daily checklist progress.
    function updateProgress() {

        let total = $(".activity").length;
        let completed = $(".activity:checked").length;

        if (total === 0) return;

        let progress = Math.round((completed / total) * 100);

        // Update the percentage, progress bar and task counter.
        $("#progressText").text(progress + "%");
        $("#progressBar").css("width", progress + "%");
        $("#taskCount").text(completed + " of " + total + " activities completed");

        // Display a message when all activities are completed.
        if (progress === 100) {
            $("#successMessage").text("🎉 Pawfect job! All activities completed!");
        } else {
            $("#successMessage").text("");
        }
        // Save daily checklist progress
localStorage.setItem("careDate", new Date().toDateString());

localStorage.setItem("careTasks", JSON.stringify(
    $(".activity").map(function () {
        return this.checked;
    }).get()
));
    }

    // Update progress when an activity is checked.
    $(".activity").change(updateProgress);

    // Reset all daily activities.
    $("#reset").click(function () {
        $(".activity").prop("checked", false);
        updateProgress();
    });

// Restore today's checklist
if (localStorage.getItem("careDate") === new Date().toDateString()) {
    let tasks = JSON.parse(localStorage.getItem("careTasks") || "[]");

    $(".activity").each(function (i) {
        this.checked = tasks[i] || false;
    });
}

// Display the saved progress.
updateProgress();

    // Homepage picture slideshow.
    let current = 0;
    let total = $(".slide").length;

    if (total > 0) {

        // Change the picture every five seconds.
        setInterval(function () {

            $(".slide").eq(current).hide();

            current = current + 1;

            // Return to the first picture.
            if (current == total) {
                current = 0;
            }

            $(".slide").eq(current).fadeIn(500);

        }, 5000);
    }

});