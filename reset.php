<?php
require_once "config.php";

// Check if ID parameter is set in the URL
if (isset($_GET['id']) && !empty($_GET['id'])) {
    // Prepare SQL statement to update addmilk and buymilk to zero
    $sql = "UPDATE record SET bid = 1 WHERE id = ?";

    if ($stmt = mysqli_prepare($link, $sql)) {
        // Bind ID parameter to the prepared statement
        mysqli_stmt_bind_param($stmt, "i", $_GET['id']);

        // Attempt to execute the prepared statement
        if (mysqli_stmt_execute($stmt)) {
            // Record updated successfully. Redirect to index page
            header("location: home.php");
            exit();
        } else {
            echo "Something went wrong. Please try again later.";
        }
    }

    // Close statement
    mysqli_stmt_close($stmt);
} else {
    // ID parameter not provided in the URL
    echo "Error: ID parameter is missing.";
}

// Close connection
mysqli_close($link);
?>
