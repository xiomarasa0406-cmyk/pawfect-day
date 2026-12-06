
// Wait until the website finishes loading.
$(document).ready(function () {

    // Detect when a checkbox is checked or unchecked.
    $(".activity").change(function () {

        // Count all the activity checkboxes.
        let total = $(".activity").length;

        // Count the completed activities.
        let completed = $(".activity:checked").length;

        // Calculate the completion percentage.
        let progress = (completed / total) * 100;

        // Display the new percentage on the page.
        $("#progressText").text(progress + "%");
// Fill the progress bar based on completed activities.
$("#progressBar").css("width", progress + "%");
    }); // End the checkbox function.

    // Detect when the reset button is clicked.
    $("#reset").click(function () {

        // Uncheck all activity checkboxes.
        $(".activity").prop("checked", false);

        // Reset the displayed percentage to zero.
        $("#progressText").text("0%");
        // Empty the progress bar when the checklist is reset.
$("#progressBar").css("width", "0%");

    }); // End the reset function.

}); // End the document ready function.
