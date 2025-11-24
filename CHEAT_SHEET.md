# CRUD Cheat Sheet - Easy to Memorize

## 1. Database Connection (database.php)
```php
$conn = mysqli_connect($host, $user, $pass, $db);
```

## 2. CREATE (create.php)
```php
if ($_POST) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    mysqli_query($conn, "INSERT INTO users (name, email) VALUES ('$name', '$email')");
    header("Location: index.php");
}
```

## 3. READ (index.php)
```php
$result = mysqli_query($conn, "SELECT * FROM users");
while($row = mysqli_fetch_assoc($result)) {
    echo $row['name'];
}
```

## 4. UPDATE (update.php)
```php
if ($_POST) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    mysqli_query($conn, "UPDATE users SET name='$name', email='$email' WHERE id=$id");
    header("Location: index.php");
}
```

## 5. DELETE (index.php)
```php
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM users WHERE id=$id");
    header("Location: index.php");
}
```

## Key Patterns to Remember:
- **Connection**: `mysqli_connect(host, user, pass, db)`
- **Query**: `mysqli_query($conn, "SQL")`
- **Fetch**: `mysqli_fetch_assoc($result)`
- **Redirect**: `header("Location: index.php")`
- **POST check**: `if ($_POST)`
- **GET check**: `if (isset($_GET['id']))`

## SQL Commands:
- **INSERT**: `INSERT INTO table (col1, col2) VALUES ('val1', 'val2')`
- **SELECT**: `SELECT * FROM table`
- **UPDATE**: `UPDATE table SET col='val' WHERE id=1`
- **DELETE**: `DELETE FROM table WHERE id=1`

