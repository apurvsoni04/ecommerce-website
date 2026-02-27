<?php
include 'db.php';
session_start();

// Initialize error message
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password']; 

    if (empty($username) || empty($password)) {
        $error = "Both username and password are required.";
    } else {
        try {
            // Check if user already exists
            $check_stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
            $check_stmt->bind_param("s", $username);
            $check_stmt->execute();
            $check_result = $check_stmt->get_result();

            if ($check_result->num_rows > 0) {
                $error = "Username already exists. Please choose another.";
            } else {
                // ⚠️ Plain text password storage (for demo only). 
                // In real production, use password_hash($password, PASSWORD_DEFAULT)
                $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
                $stmt->bind_param("ss", $username, $password);
                $stmt->execute();
                
                // Registration successful, redirect to login
                header("Location: login.php?registered=true");
                exit();
            }
            $check_stmt->close();
        } catch (Exception $e) {
            $error = "Registration failed: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxe Store Register</title>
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
        
        /* Success message */
        .success-message {
            color: #22c55e;
            background: rgba(34, 197, 94, 0.2);
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 15px;
            border: 1px solid #22c55e;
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
            <h2>Luxe Register</h2>
            <?php if ($error) { echo '<div class="error-message">'.$error.'</div>'; } ?>
            
            <input type="text" name="username" placeholder="Choose a Username" required>
            <input type="password" name="password" placeholder="Set a Password" required>

            <button type="submit">Create Account</button>
        </form>
        <a href="login.php">Already have an account? Login Here.</a>
    </div>
</body>
</html>
