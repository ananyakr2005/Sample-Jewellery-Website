<?php
session_start();
include("connect.php");

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if(empty($username) || empty($email) || empty($password)){
        $error = "All fields are required!";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        
        $check = $conn->prepare("SELECT * FROM users WHERE email=?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $error = "Email already registered!";
        } else {
            $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $email, $hashed_password);

            if ($stmt->execute()) {
                header("Location: login.php");
                exit();
            } else {
                $error = "Error: Could not register user.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register | Rooh Jewels</title>
<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background-color: #fff8f2;
    background-image: linear-gradient(135deg, #fff8f2, #fdf2eb);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.container {
    background: #fffaf7;
    padding: 40px;
    border-radius: 20px;
    width: 350px;
    text-align: center;
    box-shadow: 0 4px 15px rgba(183,139,126,0.3);
    border: 2px solid #f3ddd2;
}
h2 {
    color: #b78b7e;
    margin-bottom: 20px;
    font-family: 'Playfair Display', serif;
}
input {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 10px;
    border: 1px solid #d4a88c;
    outline: none;
}
button {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 25px;
    background: #b78b7e;
    color: white;
    font-size: 16px;
    cursor: pointer;
    font-weight: 600;
    box-shadow: 0 4px 10px rgba(183,139,126,0.3);
    transition: 0.3s;
}
button:hover {
    background: #d4a88c;
    transform: scale(1.03);
}
p {
    margin-top: 10px;
    font-size: 14px;
    color: #4b3a2f;
}
a {
    color: #b78b7e;
    text-decoration: none;
    font-weight: bold;
}
a:hover {
    text-decoration: underline;
}
.error {
    color: red;
    font-size: 14px;
}
</style>
</head>
<body>
<div class="container">
    <h2>Create Your Account ✨</h2>
    <?php if($error != "") echo "<p class='error'>$error</p>"; ?>
    <form method="POST" action="">
        <input type="text" name="username" placeholder="Enter username" required>
        <input type="email" name="email" placeholder="Enter email" required>
        <input type="password" name="password" placeholder="Create password" required>
        <button type="submit">Register</button>
    </form>
    <p>Already have an account? <a href="login.php">Login here</a></p>
</div>
</body>
</html>
