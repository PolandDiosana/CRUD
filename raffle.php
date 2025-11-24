<?php
// STEP 1: Connect to database
require_once 'database.php';

// STEP 2: Initialize variable
$winner = null;

// STEP 3: Process form submission
if ($_POST && isset($_POST['reveal'])) {
    // Get selected campuses
    $campuses = [];
    if (isset($_POST['Main'])) $campuses[] = "Main";
    if (isset($_POST['Banilad'])) $campuses[] = "Banilad";
    if (isset($_POST['LM'])) $campuses[] = "LM";
    
    // Get random winner from selected campuses who attended
    if (count($campuses) > 0) {
        $campusFilter = "'" . implode("','", $campuses) . "'";
        $result = mysqli_query($conn, "SELECT * FROM Registration WHERE campus IN ($campusFilter) AND attended='Yes' ORDER BY RAND() LIMIT 1");
        if (mysqli_num_rows($result) > 0) {
            $winner = mysqli_fetch_assoc($result);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Raffle</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Raffle</h1>
        <a href="index.php">Back to Menu</a>
        
        <form method="POST">
            <h2>Set filters here:</h2>
            <p>
                <input type="checkbox" name="Main" value="1"> Main
                <input type="checkbox" name="Banilad" value="1"> Banilad
                <input type="checkbox" name="LM" value="1"> LM
            </p>
            <input type="hidden" name="reveal" value="1">
            <button type="submit">Reveal the Lucky Winner!</button>
        </form>

        <?php if ($winner): ?>
        <div class="winner">
            <h2>CONGRATULATIONS!!!</h2>
            <p><strong>ID#</strong> <?php echo $winner['idNum']; ?></p>
            <p><strong>Name</strong> <?php echo $winner['studLName'] . ', ' . $winner['studFName']; ?></p>
            <p><strong>Campus</strong> <?php echo $winner['campus']; ?></p>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
