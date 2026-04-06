<?php require_once 'core/dbConfig.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert New Attendee</title>
</head>
<body>

    <?php
    // 1. PREPARE THE INSERT QUERY //
    $sql = "INSERT INTO attendance (first_name, last_name, gender, email) 
            VALUES (?, ?, ?, ?)";
            
    $stmt = $pdo->prepare($sql);

    // 2. EXECUTE WITH DATA //
    $newAttendee = ["Lars", "Ulrich", "Male", "lars@metallica.com"];

    if ($stmt->execute($newAttendee)) {
        // 3. SUCCESS MESSAGE //
        echo "<h1>Success!</h1>";
        echo "<p>New record added to the rock concert attendance list.</p>";
    } else {
        // Error handling if something goes wrong
        echo "<h1>Error!</h1>";
        echo "<p>Failed to insert the record.</p>";
    }
    ?>

    <a href="index.php">View All Attendees</a>

</body>
</html>