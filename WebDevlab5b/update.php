<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "webdevlab_5b";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $old_matric = $_POST['old_matric'];
    $matric = trim($_POST['matric']);
    $name = trim($_POST['name']);
    $role = $_POST['role'];

    $stmt = $conn->prepare("UPDATE users SET matric = ?, name = ?, role = ? WHERE matric = ?");
    $stmt->bind_param("ssss", $matric, $name, $role, $old_matric);

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        header("Location: display.php");
        exit();
    } else {
        echo "Error updating record: " . $stmt->error;
    }
    $stmt->close();
}

if (isset($_GET['matric'])) {
    $target_matric = $_GET['matric'];
    $stmt = $conn->prepare("SELECT matric, name, role FROM users WHERE matric = ?");
    $stmt->bind_param("s", $target_matric);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();
} else {
    $conn->close();
    header("Location: display.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update User - Lab 5b</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        form { max-width: 350px; }
        label { display: block; margin-top: 10px; }
        input, select { width: 100%; padding: 6px; margin-top: 4px; box-sizing: border-box; }
        button { margin-top: 15px; padding: 8px 16px; }
    </style>
</head>
<body>
    <h2>Update User</h2>
    <form method="POST" action="">
        <input type="hidden" name="old_matric" value="<?php echo htmlspecialchars($user['matric']); ?>">

        <label for="matric">Matric</label>
        <input type="text" name="matric" id="matric" value="<?php echo htmlspecialchars($user['matric']); ?>" maxlength="10" required>

        <label for="name">Name</label>
        <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($user['name']); ?>" maxlength="100" required>

        <label for="role">Access Level</label>
        <select name="role" id="role" required>
            <option value="lecturer" <?php if ($user['role'] == 'lecturer') echo 'selected'; ?>>Lecturer</option>
            <option value="student" <?php if ($user['role'] == 'student') echo 'selected'; ?>>Student</option>
        </select>

        <button type="submit">Update</button>
        <a href="display.php" style="margin-left: 10px;">Cancel</a>
    </form>
</body>
</html>
<?php
$conn->close();
?>