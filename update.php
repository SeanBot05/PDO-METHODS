<?php require_once 'core/dbConfig.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Attendee Record</title>
</head>
<body>

    <?php
    // 1. DEFINE THE DATA TO UPDATE //
    $idToUpdate = 2;
    $newFirstName = "Axls";
    $newEmail = "axl.new@gnr.com";
    // 2. PREPARE THE UPDATE QUERY //
    $sql = "UPDATE attendance 
            SET first_name = ?, email = ? 
            WHERE attendee_id = ?";
            
    $stmt = $pdo->prepare($sql);
    // 3. EXECUTE THE UPDATE//
    $updateData = [$newFirstName, $newEmail, $idToUpdate];

    if ($stmt->execute($updateData)) {
        // 4. CHECK IF ANY ROWS WERE CHANGED //
        if ($stmt->rowCount() > 0) {
            echo "<h1>Update Successful!</h1>";
            echo "<p>Attendee #$idToUpdate has been updated to: <strong>$newFirstName</strong> ($newEmail).</p>";
        } else {
            echo "<h1>No Changes Made</h1>";
            echo "<p>Either the ID was not found, or the data was already the same as what you sent.</p>";
        }
        
    } else {
        // Error handling
        echo "<h1>Error!</h1>";
        echo "<p>Could not update the database record.</p>";
    }
    ?>

    <a href="index.php">View Updated Attendance List</a>

</body>
</html>