<?php require_once 'core/dbConfig.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Attendee Record</title>
</head>
<body>

    <?php
    // 1. DEFINE THE ID TO DELETE //
    $idToDelete = 1;
    // 2. PREPARE THE DELETE QUERY //
    $sql = "DELETE FROM attendance WHERE attendee_id = ?";
    $stmt = $pdo->prepare($sql);
    // 3. EXECUTE THE DELETION //
    if ($stmt->execute([$idToDelete])) {
        // 4. SUCCESS NOTIFICATION //
        if ($stmt->rowCount() > 0) {
            echo "<h1>Record Deleted!</h1>";
            echo "<p>Attendee with ID #$idToDelete has been removed from the rock concert list.</p>";
        } else {
            echo "<h1>Notice</h1>";
            echo "<p>No record was found with ID #$idToDelete.</p>";
        }
        
    } else {
        // Basic error handling
        echo "<h1>Error!</h1>";
        echo "<p>Something went wrong with the database request.</p>";
    }
    ?>

    <a href="index.php">Go Back to Attendance List</a>

</body>
</html>