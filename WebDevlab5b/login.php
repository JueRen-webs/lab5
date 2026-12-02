<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "webdevlab_5b";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric = trim($_POST['matric']);
    $input_password = $_POST['password'];

    $stmt = $conn->prepare("SELECT matric, name, password, role FROM users WHERE matric = ?");
    $stmt->bind_param("s", $matric);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        if (password_verify($input_password, $row['password'])) {
            $_SESSION['matric'] = $row['matric'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['role'] = $row['role'];
            $stmt->close();
            $conn->close();
            header("Location: display.php");
            exit();
        }
    }
    $error = "Invalid username or password, try <a href='login.php'>login</a> again.";
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Lab 5b</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        form { max-width: 350px; }
        label { display: block; margin-top: 10px; }
        input { width: 100%; padding: 6px; margin-top: 4px; box-sizing: border-box; }
        button { margin-top: 15px; padding: 8px 16px; }
        .error { color: red; margin-top: 10px; }
    </style>
</head>
<body>
    <h2>Login</h2>
    <form method="POST" action="">
        <label for="matric">Matric:</label>
        <input type="text" name="matric" id="matric" required>

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required>

        <button type="submit">Login</button>
    </form>

    <p><a href="registration.php">Register</a> here if you have not.</p>

    <?php if ($error) echo "<p class='error'>$error</p>"; ?>
</body>
</html>
<?php
$conn->close();
?>