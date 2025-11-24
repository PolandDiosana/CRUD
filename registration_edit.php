<?php
// STEP 1: Connect to database
require_once 'database.php';

// STEP 2: Get student ID from URL
$idNum = $_GET['idNum'];

// STEP 3: Get student data
$result = mysqli_query($conn, "SELECT * FROM Registration WHERE idNum='$idNum'");
$student = mysqli_fetch_assoc($result);

// STEP 4: UPDATE - Save changes
if ($_POST) {
    $campus = $_POST['campus'];
    $studFName = $_POST['studFName'];
    $studLName = $_POST['studLName'];
    $amountPaid = $_POST['amountPaid'];
    mysqli_query($conn, "UPDATE Registration SET campus='$campus', studFName='$studFName', studLName='$studLName', amountPaid='$amountPaid' WHERE idNum='$idNum'");
    header("Location: registration.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Edit</h1>
        <form method="POST">
            <p>ID#: <input type="text" value="<?php echo $student['idNum']; ?>" readonly></p>
            <p>Campus: 
                <select name="campus" required>
                    <option value="Main" <?php if($student['campus']=='Main') echo 'selected'; ?>>Main</option>
                    <option value="Banilad" <?php if($student['campus']=='Banilad') echo 'selected'; ?>>Banilad</option>
                    <option value="LM" <?php if($student['campus']=='LM') echo 'selected'; ?>>LM</option>
                    <option value="Pardo" <?php if($student['campus']=='Pardo') echo 'selected'; ?>>Pardo</option>
                </select>
            </p>
            <p>First Name: <input type="text" name="studFName" value="<?php echo $student['studFName']; ?>" required></p>
            <p>Last Name: <input type="text" name="studLName" value="<?php echo $student['studLName']; ?>" required></p>
            <p>Amount: <input type="number" name="amountPaid" step="0.01" value="<?php echo $student['amountPaid']; ?>" required></p>
            <button type="submit">Update</button>
            <a href="registration.php">Cancel</a>
        </form>
    </div>
</body>
</html>
