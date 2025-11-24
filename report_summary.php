<?php
// STEP 1: Connect to database
require_once 'database.php';

// STEP 2: List of all campuses
$campuses = ['Main', 'Banilad', 'LM', 'Pardo'];
$data = [];

// STEP 3: Get data for each campus
foreach ($campuses as $campus) {
    $result = mysqli_query($conn, "SELECT COUNT(*) as reg, SUM(amountPaid) as total, SUM(CASE WHEN attended='Yes' THEN 1 ELSE 0 END) as att FROM Registration WHERE campus='$campus'");
    $row = mysqli_fetch_assoc($result);
    $data[$campus] = [
        'reg' => $row['reg'] ? $row['reg'] : 0,
        'att' => $row['att'] ? $row['att'] : 0,
        'total' => $row['total'] ? $row['total'] : 0
    ];
}

// STEP 4: Calculate grand totals
$totalReg = 0;
$totalAtt = 0;
$totalMoney = 0;
foreach ($data as $d) {
    $totalReg += $d['reg'];
    $totalAtt += $d['att'];
    $totalMoney += $d['total'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Summary Report</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Summary Report (All Campuses)</h1>
        <a href="index.php">Back to Menu</a>
        
        <table>
            <tr>
                <th>Campus</th>
                <th>Registered</th>
                <th>Attended</th>
                <th>Total Collection</th>
            </tr>
            <?php foreach ($campuses as $campus): ?>
            <tr>
                <td><?php echo $campus; ?></td>
                <td><?php echo $data[$campus]['reg']; ?></td>
                <td><?php echo $data[$campus]['att']; ?></td>
                <td><?php echo number_format($data[$campus]['total'], 2); ?></td>
            </tr>
            <?php endforeach; ?>
            <tr class="totals">
                <td><strong>TOTALS</strong></td>
                <td><strong><?php echo $totalReg; ?></strong></td>
                <td><strong><?php echo $totalAtt; ?></strong></td>
                <td><strong><?php echo number_format($totalMoney, 2); ?></strong></td>
            </tr>
        </table>
        
        <p><strong>Date Generated:</strong> <?php echo date('m/d/Y'); ?></p>
    </div>
</body>
</html>
