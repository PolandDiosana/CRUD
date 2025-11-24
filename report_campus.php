<?php
// STEP 1: Connect to database
require_once 'database.php';

// STEP 2: Get selected campuses
$campuses = [];
if (isset($_POST['Main'])) $campuses[] = "Main";
if (isset($_POST['Banilad'])) $campuses[] = "Banilad";
if (isset($_POST['LM'])) $campuses[] = "LM";

// STEP 3: Initialize variables
$result = null;
$total = 0;
$count = 0;
$attended = 0;

// STEP 4: Get data if campuses selected
if (count($campuses) > 0) {
    $campusFilter = "'" . implode("','", $campuses) . "'";
    $result = mysqli_query($conn, "SELECT * FROM Registration WHERE campus IN ($campusFilter) ORDER BY campus, studLName");
    
    // Calculate totals
    while ($row = mysqli_fetch_assoc($result)) {
        $total += $row['amountPaid'];
        $count++;
        if ($row['attended'] == 'Yes') $attended++;
    }
    mysqli_data_seek($result, 0); // Reset to start
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Report By Campus</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Report (By Campus)</h1>
        <a href="index.php">Back to Menu</a>
        
        <form method="POST">
            <h2>Set filters here:</h2>
            <p>
                <input type="checkbox" name="Main" value="1" <?php if(in_array('Main', $campuses)) echo 'checked'; ?>> Main
                <input type="checkbox" name="Banilad" value="1" <?php if(in_array('Banilad', $campuses)) echo 'checked'; ?>> Banilad
                <input type="checkbox" name="LM" value="1" <?php if(in_array('LM', $campuses)) echo 'checked'; ?>> LM
            </p>
            <button type="submit">Generate Report</button>
        </form>

        <?php if ($result && mysqli_num_rows($result) > 0): ?>
        <table>
            <tr>
                <th>ID#</th>
                <th>Name</th>
                <th>Campus</th>
                <th>Amount</th>
                <th>Attended</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $row['idNum']; ?></td>
                <td><?php echo $row['studLName'] . ', ' . $row['studFName']; ?></td>
                <td><?php echo $row['campus']; ?></td>
                <td><?php echo number_format($row['amountPaid'], 2); ?></td>
                <td><?php echo $row['attended']; ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
        
        <div class="summary">
            <p><strong># of Registrants:</strong> <?php echo $count; ?></p>
            <p><strong>Total Collection:</strong> <?php echo number_format($total, 2); ?></p>
            <p><strong># of Attendees:</strong> <?php echo $attended; ?></p>
            <p><strong>Date Generated:</strong> <?php echo date('m/d/Y'); ?></p>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
