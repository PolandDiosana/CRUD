<?php
// STEP 1: Connect to database
require_once 'database.php';

// STEP 2: Initialize variables
$message = '';
$student = null;

// STEP 3: Process form submission
if ($_POST && isset($_POST['idNum'])) {
    $idNum = $_POST['idNum'];
    
    // Check if student exists
    $result = mysqli_query($conn, "SELECT * FROM Registration WHERE idNum='$idNum'");
    
    if (mysqli_num_rows($result) == 0) {
        // Not registered
        $message = "ID # is NOT YET REGISTERED";
    } else {
        $student = mysqli_fetch_assoc($result);
        
        if ($student['attended'] == 'Yes') {
            // Already attended
            $message = "Student's Attendance RECORD ALREADY EXISTS";
        } else {
            // Mark as attended
            mysqli_query($conn, "UPDATE Registration SET attended='Yes' WHERE idNum='$idNum'");
            $message = "Student Attendance is SUCCESSFULLY RECORDED";
            $student['attended'] = 'Yes';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Attendance</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Attendance</h1>
        <a href="index.php">Back to Menu</a>
        
        <form method="POST">
            <p>Input ID#: <input type="text" name="idNum" value="<?php echo isset($_POST['idNum']) ? $_POST['idNum'] : ''; ?>" required></p>
            <button type="submit">Submit</button>
        </form>

        <?php if ($message): ?>
        <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>

        <?php if ($student): ?>
        <table>
            <tr>
                <th>ID#</th>
                <th>Name</th>
                <th>Campus</th>
                <th>Amount</th>
                <th>Action</th>
            </tr>
            <tr>
                <td><?php echo $student['idNum']; ?></td>
                <td><?php echo $student['studLName'] . ', ' . $student['studFName']; ?></td>
                <td><?php echo $student['campus']; ?></td>
                <td><?php echo number_format($student['amountPaid'], 2); ?></td>
                <td><?php echo $student['attended']; ?></td>
            </tr>
        </table>
        <?php endif; ?>
    </div>
</body>
</html>
