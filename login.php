<?php
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        if (password_verify($password, $user['password'])) {
            session_start();
            $_SESSION['email'] = $user['email'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role']; 

            if ($user['role'] === 'admin') {
                header("Location: admin.php");
                exit();
            } else {
                header("Location: welcome.php");
                exit();
            }
        } else {
            $message = "Incorrect password.";
        }
    } else {
        $message = "Email not found.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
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
        h2 {
            color: #191970;
            margin-bottom: 15px;
        }

        /* inputs */
        .input {
            width: 100%;
            padding: 10px 14px;
            margin: 8px 0;
            border-radius: 30px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            font-size: 14px;
            height: 44px; /* consistent height */
        }

        /* wrapper so icon can be positioned inside input */
        .input-wrapper {
            position: relative;
            display: block;
            width: 100%;
            margin: 0; /* spacing is on .input */
        }

        /* eye inside the input */
        .eye-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            font-size: 18px;
            color: #666;
            z-index: 2;
            user-select: none;
        }
          /* login */
        input[type="submit"] {
            background: #6689bf;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            border-radius: 30px;
            height: 44px;
        }
        input[type="submit"]:hover {
            background: #191970;
        }
        .error-message {
            color: #5F9EA0;
            font-size: 14px;
            height: 18px;
            margin-bottom: 10px;
        }
        .register-link {
            margin-top: 10px;
            font-size: 14px;
        }
        a {
            color: #5F9EA0;
            text-decoration: none;
            color: #6689bf;
        }
        input::placeholder {
            color: #999;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Login</h2>
        <div class="error-message"><?php echo $message; ?></div>

        <form method="POST" action="">
            <input class="input" type="email" name="email" placeholder="Email Address" required>

            <!-- password with wrapper and inline eye -->
            <div class="input-wrapper" aria-hidden="false">
                <input class="input" type="password" name="password" id="password" placeholder="Password" required>
                <span class="eye-toggle" id="eyeToggle" onclick="togglePassword()" aria-label="Show password">👁</span>
            </div>

            <input type="submit" value="Login">
        </form>

        <div class="register-link">
            Don't have an account? <a href="register.php">Register here</a>
        </div>
    </div>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const eye = document.getElementById('eyeToggle');
            if (!password) return;
            if (password.type === 'password') {
                password.type = 'text';
                eye.textContent = '👁';
            } else {
                password.type = 'password';
                eye.textContent = '👁';
            }
        }
    </script>
</body>
</html>
