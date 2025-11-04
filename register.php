<?php
include "databases.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    // Check if passwords match
    if ($password !== $confirm_password) {
        echo "
        <div class='error-message'>
            <h2>Passwords do not match!</h2>
            <p>Please make sure both passwords are the same.</p>
        </div>
        ";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Check if email already exists
        $check = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            // Email already exists
            echo "
            <div class='error-message'>
                <h2>Email already registered!</h2>
                <p><a href='login.php'>Login here</a> instead.</p>
            </div>
            ";
        } else {
            // Proceed with registration
            $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $email, $hashed_password);

            if ($stmt->execute()) {
                echo "
                <div class='success-message'>
                    <h2>Registered successfully!</h2>
                    <p><a href='login.php'>Login here</a></p>
                </div>
                ";
            } else {
                echo "Error: " . $conn->error;
            }

            $stmt->close();
        }

        $check->close();
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register | GroupHub</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .password-wrapper {
      position: relative;
      width: 100%;
    }

    .password-wrapper input {
      width: 100%;
      padding-right: 1px;
    }

    .toggle-password {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      user-select: none;
      font-size: 20px;
      color: #666;
      background: none;
      border: none;
      padding: 5px;
    }

    .toggle-password:hover {
      color: #333;
    }
  </style>
</head>



<body>

  <div class="container">
    <h1>Welcome to <span class="gradient-text">GroupHub</span></h1>
    <h4>Find study partners and groupmates who share your learning goals — 
      <span class="accent">connect, collaborate, and grow with groups that fit your vibe.</span>
    </h4>

    <form method="POST" class="register-form">
      <label for="fullname">Full Name</label>
      <input type="text" id="fullname" name="name" required>

      <label for="email">Email</label>
      <input type="email" id="email" name="email" required>

      <label for="password">Password</label>
      <div class="password-wrapper">
        <input type="password" id="password" name="password" required>
        <button type="button" class="toggle-password" onclick="togglePassword('password', this)">👁️</button>
      </div>

      <label for="confirm_password">Confirm Password</label>
      <div class="password-wrapper">
        <input type="password" id="confirm_password" name="confirm_password" required>
        <button type="button" class="toggle-password" onclick="togglePassword('confirm_password', this)">👁️</button>
      </div>

      <button type="submit">Join Now</button>
    </form>
  </div>

  <script>
    function togglePassword(fieldId, button) {
      const field = document.getElementById(fieldId);
      if (field.type === "password") {
        field.type = "text";
        button.textContent = "🙈";
      } else {
        field.type = "password";
        button.textContent = "👁️";
      }
    }
  </script>

</body>
</html>