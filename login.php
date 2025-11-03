<?php
session_start();
include("connect.php"); // Make sure this file is correct

$error = "";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $error = "Both fields are required!";
    } else {
        // Prepare statement to fetch user from users table
        $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows == 1) {
            $user = $result->fetch_assoc();

            // Verify password
            if (password_verify($password, $user['password'])) {
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['username']; // exact column name
                header("Location: index.html"); // redirect to your home page
                exit();
            } else {
                $error = "Incorrect password!";
            }
        } else {
            $error = "Email not registered!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | Rooh Jewels</title>
<style>
body {margin:0;font-family:'Poppins',sans-serif;background: linear-gradient(135deg,#fff8f2,#fdf2eb);display:flex;justify-content:center;align-items:center;height:100vh;}
.container {background:#fffaf7;padding:40px;border-radius:20px;width:350px;text-align:center;box-shadow:0 4px 15px rgba(183,139,126,0.3);border:2px solid #f3ddd2;}
h2 {color:#b78b7e;margin-bottom:20px;font-family:'Playfair Display', serif;}
input {width:100%;padding:12px;margin:10px 0;border-radius:10px;border:1px solid #d4a88c;outline:none;}
button {width:100%;padding:12px;border:none;border-radius:25px;background:#b78b7e;color:white;font-size:16px;cursor:pointer;font-weight:600;box-shadow:0 4px 10px rgba(183,139,126,0.3);transition:0.3s;}
button:hover {background:#d4a88c;transform:scale(1.03);}
p {margin-top:10px;font-size:14px;color:#4b3a2f;}
a {color:#b78b7e;text-decoration:none;font-weight:bold;}
a:hover {text-decoration:underline;}
.error {color:red;font-size:14px;}
</style>
</head>
<body>
<div class="container">
<h2>Login to Rooh Jewels ✨</h2>
<?php if ($error != "") echo "<p class='error'>$error</p>"; ?>
<form method="POST" action="">
<input type="email" name="email" placeholder="Enter your email" required>
<input type="password" name="password" placeholder="Enter your password" required>
<button type="submit">Login</button>
</form>
<p>Don't have an account? <a href="register.php">Create one</a></p>
</div>
</body>
</html>
