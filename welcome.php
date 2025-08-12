<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
    <title>Welcome</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eff3f8;
            margin: 0;
            padding: 0;
}
        .navbar {
            background-color: #eff3f8;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
}

        .navbar h1 {
            color: #6689bf;
            margin: 0;
            font-family: 'Playfair Display', serif;
            font-size: 26px !important;  
            font-weight: 600;
            line-height: 1;
            display: inline-block;
            letter-spacing: 0.6px;
}

        .navbar a {
            color: #6689bf;
            text-decoration: none;
            margin-left: 15px;
            font-size: 14px;
            font-weight: bold;
}
        .navbar a:hover {
            text-decoration: none;
}

        .container {
            background: white;
            padding: 20px;
            border-radius: 5px;
            border: 1px solid #E3E4E6;
            width: 40%;
            min-height: 70px;
            max-width: 1000px; /* too wide on large screens */
            margin: 30px auto;
            text-align: left;
}
        h1 {
            color: #191970;
}
        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background: #6689bf;
            color: white;
            border-radius: 5px;
            text-decoration: none;
}
        .btn:hover {
            background: #191970;
}
        .footer {
            background-color: #6689bf;
            color: white;
            text-align: center;
            padding: 30px 0; /* taller height */
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            font-size: 14px;
            min-height: 250px;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <h1>BOOKCLUB</h1>
    <div>
            <a href="home.php">HOME</a>
            <a href="profile.php">PROFILE</a>
            <a href="logout.php">LOGOUT</a>
        </div>
    </div>

         <div class="container" style="display: flex; align-items: center; justify-content: space-between;">
    <div>
       <h1> Welcome, 
    <span style="color: #6689bf; font-family: 'Playfair Display', serif;">
        <?php echo $_SESSION['name']; ?>!
    </span>
</h1>

        <p>You have successfully logged in.</p>
         <a class="btn" href="surprise.php">Surprise chapter</a>
    </div>
    <img src="wow.jpg" alt="Wow" style="max-width: 200px; height: auto;">
</div>
 <div class="footer">
        &copy; <?php echo date("Y"); ?> BOOKCLUB. All rights reserved.
    </div> 
</body>
</html>
