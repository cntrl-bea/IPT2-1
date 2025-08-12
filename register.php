<?php
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role = trim($_POST['role']); // ✅ Get role from form

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address with '@'.";
    } elseif (strlen($password) < 8) {
        $message = "Password must be at least 8 characters long.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $message = "Email is already registered.";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $email, $hashedPassword, $role);

            if ($stmt->execute()) {
                $message = "Registration successful!";
            } else {
                $message = "Error: " . $conn->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eff3f8;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
            width: 320px;
            border: 1px solid #E3E4E6;
            box-sizing: border-box;
            text-align: center;
        }
            /*Register heading*/
        h2 {
            color: #191970;
            margin-bottom: 15px;
        }
            /* dropdown */
        select {
            width: 100%;
            padding: 10px;
            margin: 6px 0;
            border-radius: 30px;
            border: 1px solid #E3E4E6;
            box-sizing: border-box;
            background-color: white;
            color: #333;
            font-size: 14px;
        }
            /*dropdown*/
        select:focus {
            outline: none;
            border-color: #4682B4;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.5);
        }
            /* select role*/
        select[name="role"] {
            width: 80%;
            padding: 8px;
            font-size: 12px;
            margin: 6px auto;
            display: block;
        }


        select[name="role"] option:first-child {
            color: #888;
        }

          /* select role*/
        select[name="role"]:focus {
            outline: none;
            border-color: #00008B;
            box-shadow: 0 0 5px rgba(0,0,1,0.5);
        }
            /* message*/
        .message {
            min-height: 20px;
            font-size: 14px;
            color: #5F9EA0;
            margin-bottom: 10px;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        select {
            width: 100%;
            padding: 10px;
            margin: 6px 0;
            border-radius: 30px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            background-color: white;
            color: #333;
            font-size: 14px;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus,
        select:focus {
            outline: none;
            border-color: #00008B;
            box-shadow: 0 0 5px rgba(0,0,1,0.5);
        }
            /*register submit*/
        input[type="submit"] {
            width: 100%;
            padding: 10px;
            margin: 6px 0;
            border-radius: 30px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            background: #6689bf;
            color: white;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
        }
        input[type="submit"]:hover {
            background: #191970;
        }
        a {
            color: #6689bf;
            text-decoration: none;
        }
        .login-link {
            margin-top: 10px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Register</h2>
        <div class="message"><?php echo $message; ?></div>
        <form method="POST" action="">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
      
             <!-- Password Field with Eye Toggle -->
    <div style="position: relative; display: flex; align-items: center;">
        <input type="password" name="password" id="password" placeholder="Password (min 8 chars)" required style="flex: 1; padding-right: 40px;">
        <span id="toggleEye" onclick="togglePassword()" style="position: absolute; right: 10px; cursor: pointer; color: #888; font-size: 18px;">
        👁
    </span>
</div>
            <!--Role Dropdown -->
    <select name="role" required>
        <option value="">Select Role</option>
        <option value="admin">Admin</option>
        <option value="user">User</option>
</select>

    <input type="submit" value="Register">
        </form>
        <div class="login-link">
            Already have an account? <a href="login.php">Login here</a>
        </div>
        
    <script>
    function togglePassword() {
        const passwordField = document.getElementById("password");
        const toggleEye = document.getElementById("toggleEye");
        
        if (passwordField.type === "password") {
            passwordField.type = "text";
            toggleEye.textContent = "👁";
        } else {
            passwordField.type = "password";
            toggleEye.textContent = "👁";
        }
    }
    </script>
</body>
</html>
    </div>
</body>
</html>
