<?php
include('databases.php');
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Prepare statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if user exists
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            // Redirect to main page
            header("Location: webpage.php");
            exit;
        } else {
            echo "
            <div class='error-message'>
                <h2>Invalid password!</h2>
                <p>Please try again.</p>
            </div>
            ";
        }
    } else {
        echo "
        <div class='error-message'>
            <h2>No account found with that email.</h2>
            <p><a href='register.php'>Create one here</a></p>
        </div>
        ";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang='en'>
<head>
  <meta charset='UTF-8'>
  <meta name='viewport' content='width=device-width, initial-scale=1.0'>
  <title>Login | GroupHub</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .password-wrapper {
      position: relative;
      width: 100%;
    }

    .password-wrapper input {
      width: 100%;
      padding-right: 1xapx;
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
  <div class='container'>
    <h1>Welcome to GroupHub</h1>
    <h4>Connect with your study partners and collaborate seamlessly!</h4>

    <form method='POST' class='login-form'>
      <label for='email'>Email</label>
      <input type='email' id='email' name='email' required>

      <label for='password'>Password</label>
      <div class="password-wrapper">
        <input type='password' id='password' name='password' required>
        <button type="button" class="toggle-password" onclick="togglePassword('password', this)">👁️</button>
      </div>

      <button type='submit'>Login</button>

      <p class='small-text'>Don't have an account? <a href='register.php'>Register here</a></p>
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