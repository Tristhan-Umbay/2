<?php
session_start();

function validate_login($username, $password) {
    $conn = new mysqli("localhost", "root", "", "user_db");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $username = $conn->real_escape_string($username);
    $password = $conn->real_escape_string($password);

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    $is_valid = ($result->num_rows > 0);

    $conn->close();
    return $is_valid;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    if (validate_login($username, $password)) {
        $_SESSION["username"] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login | NNCHS Research Hub</title>

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }

    body {
      background: linear-gradient(135deg, hsl(220, 90%, 15%), hsl(230, 70%, 25%));
      color: #f4f6fa;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      transition: background 0.5s, color 0.5s;
    }

    /* ✅ Light Mode */
    body.light-mode {
      background: linear-gradient(135deg, hsl(220, 20%, 95%), hsl(230, 10%, 85%));
      color: #1a1a1a;
    }

    .login-container {
      position: relative;
      width: 540px;
      padding: 70px 60px;
      background: rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(15px);
      border-radius: 24px;
      box-shadow: 0 8px 40px rgba(0, 0, 0, 0.4);
      animation: fadeIn 1s ease-out;
      transition: background 0.5s, box-shadow 0.5s;
    }

    body.light-mode .login-container {
      background: rgba(0, 0, 0, 0.05);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(40px); }
      to { opacity: 1; transform: translateY(0); }
    }

    h2 {
      text-align: center;
      margin-bottom: 35px;
      font-size: 2.4rem;
      background: linear-gradient(90deg, hsl(220, 90%, 65%), hsl(280, 80%, 70%));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .input-group {
      position: relative;
      margin-bottom: 25px;
    }

    .input-group input {
      width: 100%;
      padding: 14px 50px 14px 18px;
      border: none;
      border-radius: 10px;
      outline: none;
      background: rgba(255, 255, 255, 0.15);
      color: white;
      font-size: 1rem;
      transition: background 0.3s, color 0.3s;
    }

    body.light-mode .input-group input {
      background: rgba(0, 0, 0, 0.05);
      color: #1a1a1a;
    }

    .input-group input::placeholder {
      color: #ccc;
    }

    body.light-mode .input-group input::placeholder {
      color: #666;
    }

    .toggle-password {
      position: absolute;
      top: 50%;
      right: 18px;
      transform: translateY(-50%);
      cursor: pointer;
      font-size: 18px;
      color: #ddd;
      user-select: none;
      transition: color 0.3s;
    }

    body.light-mode .toggle-password {
      color: #333;
    }

    button {
      width: 100%;
      padding: 14px;
      background: linear-gradient(90deg, hsl(220, 90%, 60%), hsl(280, 80%, 65%));
      border: none;
      border-radius: 10px;
      font-size: 1.1rem;
      color: white;
      font-weight: 600;
      cursor: pointer;
      transition: transform 0.3s ease;
      margin-top: 10px;
    }

    button:hover {
      transform: translateY(-3px);
    }

    /* ✅ Go Back Button (Arrow Style) */
    .back-btn {
      position: absolute;
      top: 20px;
      left: 20px;
      background: none;
      border: none;
      color: inherit;
      font-size: 1rem;
      font-weight: 600;
      display: flex;
      align-items: center;
      cursor: pointer;
      transition: color 0.3s ease;
    }

    .back-btn span {
      font-size: 22px;
      margin-right: 8px;
      transition: transform 0.3s;
    }

    .back-btn:hover span {
      transform: translateX(-5px);
    }

    .error {
      color: #ff7b7b;
      text-align: center;
      margin-top: 12px;
      font-size: 0.9rem;
    }

    .register {
      text-align: center;
      margin-top: 25px;
    }

    .register a {
      color: #aad4ff;
      text-decoration: none;
    }

    body.light-mode .register a {
      color: #333;
    }

    .register a:hover {
      text-decoration: underline;
    }
  </style>
</head>

<body>
  <div class="login-container">
    <button class="back-btn" onclick="window.location.href='index.php'">
      <span>←</span> Go Back
    </button>

    <h2>Login</h2>

    <form action="login.php" method="POST">
      <div class="input-group">
        <input type="text" name="username" placeholder="Username" required>
      </div>

      <div class="input-group">
        <input type="password" name="password" id="password" placeholder="Password" required>
        <span class="toggle-password" onclick="togglePassword()">👁</span>
      </div>

      <button type="submit">Login</button>
      <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
    </form>

    <div class="register">
      <p>Don’t have an account? <a href="signup.php">Sign up</a></p>
    </div>
  </div>

  <script>
    // ✅ Show/Hide Password
    function togglePassword() {
      const passwordField = document.getElementById("password");
      passwordField.type = passwordField.type === "password" ? "text" : "password";
    }

    // ✅ Sync dark mode from index.php using localStorage
    document.addEventListener("DOMContentLoaded", () => {
      const theme = localStorage.getItem("theme");
      if (theme === "light") {
        document.body.classList.add("light-mode");
      } else {
        document.body.classList.remove("light-mode");
      }
    });
  </script>
</body>
</html>