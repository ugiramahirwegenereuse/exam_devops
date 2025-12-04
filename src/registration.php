<?php
// --------------------------
// Database Connection
// --------------------------
$host = "25rp19942_db"; // Docker service name for MySQL
$dbname = "25rp19942_shareride_db";
$username = "root";
$passwordDB = "rootpassword";

$conn = new mysqli($host, $username, $passwordDB, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --------------------------
// Initialize Variables
// --------------------------
$firstName = $lastName = $gender = $email = $password = "";
$errors = [];

// --------------------------
// Handle Form Submission
// --------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Sanitize and collect input
    $firstName = htmlspecialchars(trim($_POST['firstName']));
    $lastName  = htmlspecialchars(trim($_POST['lastName']));
    $gender    = $_POST['gender'] ?? "";
    $email     = strtolower(trim($_POST['email'])); // lowercase email to avoid duplicates
    $password  = $_POST['password'];

    // Validations
    if (empty($firstName)) $errors[] = "First name is required.";
    if (empty($lastName))  $errors[] = "Last name is required.";
    if (empty($gender))    $errors[] = "Gender is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
    if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters.";

    // Check if email already exists
    if (empty($errors)) {
        $checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $checkStmt->bind_param("s", $email);
        $checkStmt->execute();
        $checkStmt->store_result();

        if ($checkStmt->num_rows > 0) {
            $errors[] = "Email is already registered.";
        }
        $checkStmt->close();
    }

    // Insert into database
    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, gender, email, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $firstName, $lastName, $gender, $email, $hashedPassword);

        if ($stmt->execute()) {
            echo "<p style='color: green;'>Registration successful! You can now <a href='login.php'>login</a>.</p>";
            // Reset form values
            $firstName = $lastName = $gender = $email = $password = "";
        } else {
            $errors[] = "Database error: Could not register user.";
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
    <title>Register</title>
    <style>
        body { font-family: Arial; background: #f0f0f0; padding: 50px; text-align: center; }
        form { display: inline-block; text-align: left; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px #ccc; }
        input, select { display: block; margin-bottom: 15px; width: 100%; padding: 8px; }
