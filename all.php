<?php require_once 'core/dbConfig.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rock Concert Attendance List</title>
    <style>
        table { width: 80%; border-collapse: collapse; margin: 20px 0; font-family: Arial, sans-serif; }
        th, td { border: 1px solid #dddddd; text-align: left; padding: 12px; }
        th { background-color: #333; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
    </style>
</head>
<body>

    <h1>Rock Concert Attendees</h1>

    <?php
    // 1. FETCH ALL DATA //
    $stmt = $pdo->prepare("SELECT * FROM attendance");

    if ($stmt->execute()) {
        $allAttendees = $stmt->fetchAll();

        // 2. RENDER HTML TABLE //
        echo "<table>";
        echo "<tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Gender</th>
                <th>Email Address</th>
              </tr>";

        // 3. LOOP THROUGH RECORDS //
        foreach ($allAttendees as $row) {
            echo "<tr>";
            echo "<td>" . $row['attendee_id'] . "</td>";
            echo "<td>" . $row['first_name'] . "</td>";
            echo "<td>" . $row['last_name'] . "</td>";
            echo "<td>" . $row['gender'] . "</td>";
            echo "<td>" . $row['email'] . "</td>";
            echo "</tr>";
        }

        echo "</table>";
    }
    ?>

</body>
</html>