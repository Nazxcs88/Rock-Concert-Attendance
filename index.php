<?php require_once 'core/dbConfig.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rock Concert Attendance Recorder</title>
</head>
<body>

    <h1>Rock Concert Attendance Recorder</h1>

    <!-- fetchAll() with print_r() -->
    <h2>All Concert Attendees (fetchAll)</h2>
    <?php
    // Get all records from the table
    $stmt = $pdo->prepare("SELECT * FROM rock_concert_attendances");

    if ($stmt->execute()) {
        echo "<pre>";
        print_r($stmt->fetchAll()); // fetchAll() returns all rows
        echo "</pre>";
    }
    ?>

    <hr>

    <!-- fetch() with print_r() -->
    <h2>Single Fan Info (fetch)</h2>
    <?php
    // Get only the fan with ticket_id = 1
    $stmt = $pdo->prepare("SELECT * FROM rock_concert_attendances WHERE ticket_id = 1");

    if ($stmt->execute()) {
        echo "<pre>";
        print_r($stmt->fetch()); // fetch() returns only one row
        echo "</pre>";
    }
    ?>

    <hr>

    <!-- INSERT a new fan -->
    <h2>Add New Fan (INSERT)</h2>
    <?php
    // Insert a new record into the table
    $query = "INSERT INTO rock_concert_attendances 
                  (first_name, last_name, favorite_band, ticket_type, concert_date, time_entered) 
              VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($query);

    $newFan = ["Alex", "Turner", "Arctic Monkeys", "VIP", "2026-08-20", "17:00:00"];
    $executeQuery = $stmt->execute($newFan);

    if ($executeQuery) {
        echo "New fan added successfully!";
    }
    ?>

    <hr>

    <!-- UPDATE a fan's ticket -->
    <h2>Update Fan Ticket (UPDATE)</h2>
    <?php
    // Change the ticket type of the fan with ticket_id = 2
    $query = "UPDATE rock_concert_attendances SET ticket_type = ? WHERE ticket_id = ?";

    $stmt = $pdo->prepare($query);

    $updateData = ["VIP Platinum", 2];
    if ($stmt->execute($updateData)) {
        echo "Ticket updated successfully!";
    }
    ?>

    <hr>

    <!-- DELETE a fan record -->
    <h2>Delete Fan Record (DELETE)</h2>
    <?php
    // Remove the fan with ticket_id = 3
    $query = "DELETE FROM rock_concert_attendances WHERE ticket_id = ?";

    $stmt = $pdo->prepare($query);

    if ($stmt->execute([3])) {
        echo "Record deleted successfully!";
    }
    ?>

    <hr>

    <!-- Show all fans in an HTML table -->
    <h2>Fan Attendance Table (HTML Table)</h2>
    <table border="1">
        <tr>
            <th>Ticket ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Favorite Band</th>
            <th>Ticket Type</th>
            <th>Concert Date</th>
            <th>Time Entered</th>
        </tr>

        <?php
        // Get all fans and display them in the table
        $stmt = $pdo->prepare("SELECT * FROM rock_concert_attendances");
        $stmt->execute();
        $allFans = $stmt->fetchAll();

        foreach ($allFans as $row) { ?>
            <tr>
                <td><?php echo $row['ticket_id']; ?></td>
                <td><?php echo $row['first_name']; ?></td>
                <td><?php echo $row['last_name']; ?></td>
                <td><?php echo $row['favorite_band']; ?></td>
                <td><?php echo $row['ticket_type']; ?></td>
                <td><?php echo $row['concert_date']; ?></td>
                <td><?php echo $row['time_entered']; ?></td>
            </tr>
        <?php } ?>
    </table>

</body>
</html>