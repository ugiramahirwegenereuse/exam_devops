<?php
// Database connection
$host = "localhost";
$dbname = "user_system";
$username = "root"; // replace with your DB username
$passwordDB = "";   // replace with your DB password

$conn = new mysqli($host, $username, $passwordDB, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables
$firstName = $lastName = $gender = $email = $password = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize input
    $firstName = htmlspecialchars(trim($_POST['firstName']));
    $lastName  = htmlspecialchars(trim($_POST['lastName']));
    $gender    = $_POST['gender'] ?? "";
    $email     = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password  = $_POST['password'];

    // Validations
    if (empty($firstName)) $errors[] = "First name is required.";
    if (empty($lastName)) $errors[] = "Last name is required.";
    if (empty($gender)) $errors[] = "Gender is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
    if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters.";

    if (empty($errors)) {
        // Hash the password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert into database
        $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, gender, email, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $firstName, $lastName, $gender, $email, $hashedPassword);

        if ($stmt->execute()) {
            echo "<p style='color: green;'>Registration successful! You can now <a href='login.php'>login</a>.</p>";
            $firstName = $lastName = $gender = $email = $password = "";
        } else {
            $errors[] = "Error: Email already exists or database issue.";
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
    <title>Registration</title>
    <style>
        body { font-family: Arial; background: #f0f0f0; padding: 50px; text-align: center; }
        form { display: inline-block; text-align: left; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px #ccc; }
        input, select { display: block; margin-bottom: 15px; width: 100%; padding: 8px; }
        button { padding: 10px 20px; background: #007BFF; border: none; color: #fff; border-radius: 5px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .error { color: red; }
    </style>
</head>
<body>
<h1>Register</h1>

<?php
if (!empty($errors)) {
    echo "<div class='error'><ul>";
    foreach ($errors as $error) echo "<li>$error</li>";
    echo "</ul></div>";
}
?>

<form method="POST" action="">
    <label>First Name:</label>
    <input type="text" name="firstName" value="<?= $firstName ?>" required>

    <label>Last Name:</label>
    <input type="text" name="lastName" value="<?= $lastName ?>" required>

    <label>Gender:</label>
    <select name="gender" required>
        <option value="">--Select--</option>
        <option value="Male" <?= ($gender == "Male") ? "selected" : "" ?>>Male</option>
        <option value="Female" <?= ($gender == "Female") ? "selected" : "" ?>>Female</option>
        <option value="Other" <?= ($gender == "Other") ? "selected" : "" ?>>Other</option>
    </select>

    <label>Email:</label>
    <input type="email" name="email" value="<?= $email ?>" required>

    <label>Password:</label>
    <input type="password" name="password" required>

    <button type="submit">Register</button>
</form>
</body>
</html>
