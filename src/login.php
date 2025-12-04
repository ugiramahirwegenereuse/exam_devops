<?php
// Database connection
$host = "localhost";
$dbname = "user_system";
$username = "root"; 
$passwordDB = "";  

$conn = new mysqli($host, $username, $passwordDB, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$email = $password = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $password = trim($_POST['password']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email.";
    } elseif (empty($password)) {
        $error = "Password is required.";
    } else {
        $stmt = $conn->prepare("SELECT password, first_name FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            $stmt->bind_result($hashedPassword, $firstName);
            $stmt->fetch();
            if (password_verify($password, $hashedPassword)) {
                echo "<p style='color:green;'>Login successful! Welcome back, $firstName.</p>";
            } else {
                $error = "Invalid email or password.";
            }
        } else {
            $error = "Invalid email or password.";
        }
        $stmt->close();
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        body { font-family: Arial; background: #f0f0f0; padding: 50px; text-align: center; }
        form { display: inline-block; text-align: left; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px #ccc; }
        input { display: block; margin-bottom: 15px; width: 100%; padding: 8px; }
        button { padding: 10px 20px; background: #007BFF; border: none; color: #fff; border-radius: 5px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .error { color: red; margin-bottom: 15px; }
    </style>
</head>
<body>
<h1>Login</h1>

<?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>

<form method="POST" action="">
    <label>Email:</label>
    <input type="email" name="email" value="<?= $email ?>" required>

    <label>Password:</label>
    <input type="password" name="password" required>

    <button type="submit">Login</button>
</form>
</body>
</html>
