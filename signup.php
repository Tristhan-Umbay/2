<?php
include 'db_connect.php'; // connect to your DB

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $id = uniqid("U");
  $role = $_POST['role'];
  $school_id = $_POST['school_id'];
  $first_name = $_POST['first_name'];
  $last_name = $_POST['last_name'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

  // Handle profile upload
  $target_dir = "uploads/";
  if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
  }
  $profile_name = basename($_FILES["profile"]["name"]);
  $target_file = $target_dir . $profile_name;

  if (move_uploaded_file($_FILES["profile"]["tmp_name"], $target_file)) {
    $stmt = $conn->prepare("INSERT INTO users (id, role, school_id, first_name, last_name, profile, password)
                            VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $id, $role, $school_id, $first_name, $last_name, $target_file, $password);

    if ($stmt->execute()) {
      echo "<script>alert('Account created successfully! You can now log in.'); window.location='login.php';</script>";
    } else {
      echo "<script>alert('Error: Unable to register.');</script>";
    }
  } else {
    echo "<script>alert('Error uploading profile picture.');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sign Up | NNCHS Research Hub</title>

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

    .signup-container {
      position: relative;
      width: 540px;
      padding: 70px 60px;
      background: rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(15px);
      border-radius: 24px;
      box-shadow: 0 8px 40px rgba(0, 0, 0, 0.4);
      animation: fadeIn 1s ease-out;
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

    .input-group input::placeholder {
      color: #ccc;
    }

    .toggle-password {
      position: absolute;
      top: 50%;
      right: 18px;
      transform: translateY(-50%);
      cursor: pointer;
      font-size: 20px;
      color: #ddd;
      user-select: none;
      transition: color 0.3s;
    }

    .toggle-password:hover {
      color: white;
    }

    .visible-dropdown {
      display: flex;
      gap: 15px;
      justify-content: center;
      margin-top: 10px;
    }

    .visible-dropdown .option {
      flex: 1;
      background: rgba(255, 255, 255, 0.15);
      border-radius: 10px;
      text-align: center;
      padding: 14px 0;
      cursor: pointer;
      color: #f4f6fa;
      font-weight: 500;
      transition: all 0.3s ease;
      border: 2px solid transparent;
    }

    .visible-dropdown .option:hover {
      background: rgba(255, 255, 255, 0.25);
      transform: scale(1.05);
    }

    .visible-dropdown .option.active {
      background: linear-gradient(90deg, hsl(220, 90%, 60%), hsl(280, 80%, 65%));
      border: 2px solid rgba(255,255,255,0.6);
      transform: scale(1.08);
      box-shadow: 0 0 15px rgba(255,255,255,0.2);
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
    }

    .back-btn span {
      font-size: 22px;
      margin-right: 8px;
      transition: transform 0.3s;
    }

    .back-btn:hover span {
      transform: translateX(-5px);
    }

    .register {
      text-align: center;
      margin-top: 25px;
    }

    .register a {
      color: #aad4ff;
      text-decoration: none;
    }

    .register a:hover {
      text-decoration: underline;
    }

    /* Eye SVG style */
    .toggle-password svg {
      width: 22px;
      height: 22px;
      pointer-events: none;
    }
  </style>
</head>

<body>
  <div class="signup-container">
    <button class="back-btn" onclick="window.location.href='login.php'"><span>&#8592;</span>Back</button>

    <form method="POST" enctype="multipart/form-data">
      <h2>Create Account</h2>

      <div class="input-group">
        <label>Role:</label>
        <input type="hidden" name="role" id="roleInput" required>
        <div class="visible-dropdown">
          <div class="option" data-value="teacher">Teacher</div>
          <div class="option" data-value="student">Student</div>
        </div>
      </div>

      <div class="input-group">
        <input type="text" name="school_id" placeholder="Enter School ID" required>
      </div>

      <div class="input-group">
        <input type="text" name="first_name" placeholder="Enter First Name" required>
      </div>

      <div class="input-group">
        <input type="text" name="last_name" placeholder="Enter Last Name" required>
      </div>

      <div class="input-group">
        <input type="file" name="profile" accept="image/*" required>
      </div>

      <div class="input-group">
        <input type="password" id="password" name="password" placeholder="Enter Password" required>
        <span class="toggle-password" onclick="togglePassword()" id="toggleEye">
          <!-- Default: eye visible -->
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"/>
            <circle cx="12" cy="12" r="3"/>
          </svg>
        </span>
      </div>

      <button type="submit">Sign Up</button>

      <div class="register">
        Already have an account? <a href="login.php">Log In</a>
      </div>
    </form>
  </div>

  <script>
    // ✅ Toggle role selection
    const options = document.querySelectorAll('.visible-dropdown .option');
    const roleInput = document.getElementById('roleInput');

    options.forEach(option => {
      option.addEventListener('click', () => {
        options.forEach(opt => opt.classList.remove('active'));
        option.classList.add('active');
        roleInput.value = option.dataset.value;
      });
    });

    // ✅ Show/Hide Password Eye
    function togglePassword() {
      const passwordField = document.getElementById("password");
      const toggleEye = document.getElementById("toggleEye");

      if (passwordField.type === "password") {
        passwordField.type = "text";
        toggleEye.innerHTML = `
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" 
          stroke-width="2" viewBox="0 0 24 24">
            <path d="M17.94 17.94A10.94 10.94 0 0112 20c-7 0-11-8-11-8 
            a10.94 10.94 0 013.06-4.94m4.24-2.12A10.94 10.94 0 0112 4
            c7 0 11 8 11 8a10.94 10.94 0 01-2.06 3.06M1 1l22 22"/>
          </svg>`;
      } else {
        passwordField.type = "password";
        toggleEye.innerHTML = `
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" 
          stroke-width="2" viewBox="0 0 24 24">
            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"/>
            <circle cx="12" cy="12" r="3"/>
          </svg>`;
      }
    }
  </script>
</body>
</html>
