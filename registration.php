<?php
// STEP 1: Connect to database
require_once 'database.php';

// STEP 2: DELETE - Remove student
if (isset($_GET['delete'])) {
    $idNum = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM Registration WHERE idNum='$idNum'");
    header("Location: registration.php");
}

// STEP 3: CREATE - Add new student
if ($_POST && isset($_POST['create'])) {
    $idNum = $_POST['idNum'];
    $campus = $_POST['campus'];
    $studFName = $_POST['studFName'];
    $studLName = $_POST['studLName'];
    $amountPaid = $_POST['amountPaid'];
    mysqli_query($conn, "INSERT INTO Registration (idNum, campus, studFName, studLName, amountPaid) VALUES ('$idNum', '$campus', '$studFName', '$studLName', '$amountPaid')");
    header("Location: registration.php");
}

// STEP 4: READ - Get all students
$result = mysqli_query($conn, "SELECT * FROM Registration ORDER BY studLName");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Registration</h1>
        <a href="index.php">Back to Menu</a>
        
        <h2>Add New</h2>
        <form method="POST">
            <input type="hidden" name="create" value="1">
            <p>ID#: <input type="text" name="idNum" required></p>
            <p>Campus: 
                <select name="campus" required>
                    <option value="Main">Main</option>
                    <option value="Banilad">Banilad</option>
                    <option value="LM">LM</option>
                    <option value="Pardo">Pardo</option>
                </select>
            </p>
            <p>First Name: <input type="text" name="studFName" required></p>
            <p>Last Name: <input type="text" name="studLName" required></p>
            <p>Amount: <input type="number" name="amountPaid" step="0.01" required></p>
            <button type="submit">Save</button>
        </form>

        <h2>List</h2>
        <table>
            <tr>
                <th>ID#</th>
                <th>Name</th>
                <th>Campus</th>
                <th>Amount</th>
                <th>Actions</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $row['idNum']; ?></td>
                <td><?php echo $row['studLName'] . ', ' . $row['studFName']; ?></td>
                <td><?php echo $row['campus']; ?></td>
                <td><?php echo number_format($row['amountPaid'], 2); ?></td>
                <td>
                    <a href="registration_edit.php?idNum=<?php echo $row['idNum']; ?>">Edit</a>
                    <a href="registration.php?delete=<?php echo $row['idNum']; ?>" onclick="return confirm('Delete?')">Del</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>
