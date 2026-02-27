<?php
include 'db.php';
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username   = $_POST['username'];
    $password   = $_POST['password'];
    $login_type = $_POST['login_type'];

    // Default admin credentials
    $admin_id   = 'admin';
    $admin_pass = 'admin123';

    if ($login_type === 'admin') {
        if ($username === $admin_id && $password === $admin_pass) {
            $_SESSION['admin'] = $admin_id;
            header("Location: admin_home.php");
            exit();
        } else {
            $error = "Invalid admin credentials!";
        }
    } else {
        // Use prepared statements for security
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user   = $result->fetch_assoc();
        $stmt->close(); // Close statement

        if ($user && $password == $user['password']) { 
            // ⚠️ For production, use password_hash & password_verify
            $_SESSION['username'] = $username;
            header("Location: home.php");
            exit();
        } else {
            $error = "Invalid user login!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxe Store Login</title>
    <style>
        /* Base Styles: Dark, Futuristic Background */
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: radial-gradient(ellipse at top, #0f172a, #000000), linear-gradient(180deg, #1e1b4b 0%, #0c0a1f 100%);
            background-attachment: fixed;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: #ffffff;
            overflow: hidden;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95) translateY(-20px); }
            to   { opacity: 1; transform: scale(1) translateY(0); }
        }
        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }

        /* Auth Form Container (Luxe Card) */
        .auth-form {
            width: 380px;
            padding: 40px;
            background: linear-gradient(145deg, rgba(30, 41, 59, 0.9), rgba(15, 23, 42, 0.95));
            border-radius: 20px;
            border: 1px solid rgba(96, 165, 250, 0.2);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.7), inset 0 1px 0 rgba(255, 255, 255, 0.05);
            text-align: center;
            backdrop-filter: blur(10px);
            animation: fadeIn 0.8s ease-in-out;
        }

        .auth-form h2 {
            margin-bottom: 30px;
            font-size: 32px;
            font-weight: 800;
            background: linear-gradient(135deg, #60a5fa 0%, #a78bfa 50%, #ec4899 100%);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: 1px;
            animation: shimmer 3s linear infinite;
        }

        /* Input fields */
        .auth-form input[type="text"],
        .auth-form input[type="password"] {
            width: 100%;
            box-sizing: border-box;
            padding: 16px;
            margin: 15px 0;
            border: 1px solid #334155;
            border-radius: 12px;
            font-size: 16px;
            background: #1e293b;
            color: #fff;
            outline: none;
            box-shadow: inset 0 0 8px rgba(96, 165, 250, 0.1);
            transition: all 0.3s ease;
        }

        .auth-form input:focus {
            border-color: #60a5fa;
            box-shadow: 0 0 15px rgba(96, 165, 250, 0.6), inset 0 0 8px #60a5fa;
            background: #0f172a;
        }

        .auth-form input::placeholder {
            color: #94a3b8;
            opacity: 0.8;
        }

        /* Button */
        .auth-form button {
            width: 100%;
            padding: 16px;
            margin-top: 30px;
            border: none;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            background: linear-gradient(135deg, #a78bfa, #60a5fa);
            color: white;
            box-shadow: 0 10px 25px rgba(167, 139, 250, 0.4);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            letter-spacing: 1px;
        }

        .auth-form button:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(167, 139, 250, 0.7);
            background: linear-gradient(135deg, #60a5fa, #a78bfa);
        }
        
        /* Links */
        .auth-form a {
            display: block;
            margin-top: 20px;
            font-size: 14px;
            color: #a5b4fc;
            text-decoration: none;
            transition: color 0.3s ease;
            font-weight: 500;
        }

        .auth-form a:hover {
            color: #ffffff;
            text-shadow: 0 0 5px rgba(167, 139, 250, 0.5);
        }

        /* Radio group (Login Type) */
        .login-type-group {
            display: flex;
            justify-content: space-evenly;
            margin: 20px 0 15px 0;
            padding: 5px 0;
            border-radius: 12px;
            background: #1e293b;
        }

        .login-type-label {
            font-size: 15px;
            color: #94a3b8;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 10px;
            transition: background 0.2s, color 0.2s;
        }
        
        .login-type-label:has(input:checked) {
            background: rgba(96, 165, 250, 0.1);
            color: #60a5fa;
            font-weight: 600;
        }

        .login-type-label:hover {
            background: rgba(96, 165, 250, 0.05);
            color: #cbd5e1;
        }

        .login-type-label input[type="radio"] {
            /* Hide default radio circle and use CSS for custom look if needed, but keeping default for simplicity */
            accent-color: #a78bfa;
            margin: 0;
            transform: scale(1.2);
        }

        /* Error message */
        .error-message {
            color: #ef4444;
            background: rgba(239, 68, 68, 0.2);
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 15px;
            border: 1px solid #ef4444;
        }

        /* Responsive adjustments */
        @media (max-width: 480px) {
            .auth-form {
                width: 90%;
                padding: 30px 20px;
            }
            .auth-form h2 {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
    <div class="auth-form">
        <form method="POST">
            <h2>Luxe Login</h2>
            <?php if ($error) { echo '<div class="error-message">'.$error.'</div>'; } ?>
            
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>

            <div class="login-type-group">
                <label class="login-type-label">
                    <input type="radio" name="login_type" value="user" checked> User
                </label>
                <label class="login-type-label">
                    <input type="radio" name="login_type" value="admin"> Admin
                </label>
            </div>

            <button type="submit">Access System</button>
        </form>
        <a href="register.php">Don't have an account? Register Here.</a>
    </div>
</body>
</html>
