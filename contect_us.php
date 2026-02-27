<?php
// PHP placeholder for handling form submission.
// In a real application, you would connect this to a mail server (like PHPMailer or a service like SendGrid).

$message_sent = false;
$error_message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $subject = filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_STRING);
    $body = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);

    if (!$name || !$email || !$subject || !$body) {
        $error_message = "Please fill out all required fields correctly.";
    } elseif (!$email) {
         $error_message = "The email address provided is invalid.";
    } else {
        // --- Placeholder for actual email sending logic ---
        // For demonstration, we just simulate success.
        $message_sent = true;
        
        // Example server-side logging (optional)
        // error_log("Contact form submission received from: $name ($email). Subject: $subject");
        //
        // NOTE: In a production environment, you would use PHP's mail() function or an external library/API here.
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Luxe Tech Support</title>
    <style>
        /* Base Styles: Dark, Futuristic Theme (Same as About Us) */
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: radial-gradient(ellipse at top, #0f172a, #000000), linear-gradient(180deg, #1e1b4b 0%, #0c0a1f 100%);
            background-attachment: fixed;
            color: #e2e8f0; 
            padding: 40px 20px;
            min-height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Container */
        .container {
            max-width: 900px;
            width: 100%;
            margin: 0 auto;
            background: linear-gradient(145deg, rgba(30, 41, 59, 0.95), rgba(15, 23, 42, 0.98));
            padding: 30px;
            border-radius: 20px;
            border: 1px solid rgba(96, 165, 250, 0.2);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.8), inset 0 1px 0 rgba(255, 255, 255, 0.05);
        }

        /* Heading */
        h1 {
            margin-top: 0;
            margin-bottom: 30px;
            font-size: 44px;
            font-weight: 900;
            background: linear-gradient(135deg, #60a5fa 0%, #a78bfa 50%, #ec4899 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: 2px;
            text-align: center;
        }

        /* Section Title */
        h2 {
            font-size: 28px;
            font-weight: 700;
            color: #a5b4fc;
            padding-bottom: 8px;
            margin: 30px 0 20px 0;
            text-align: center;
        }
        
        /* Back Button Styling */
        .back-link {
            display: inline-block;
            margin-bottom: 25px;
            color: #60a5fa;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }
        .back-link:hover {
            color: #a78bfa;
        }

        /* Contact Details Grid */
        .contact-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        .detail-card {
            background: #1f2937;
            padding: 20px;
            border-radius: 10px;
            border-bottom: 3px solid #60a5fa;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }
        .detail-card h3 {
            color: #fff;
            margin-top: 0;
            font-size: 18px;
        }
        .detail-card p {
            color: #94a3b8;
            margin: 5px 0 0;
            font-size: 14px;
        }
        .detail-card a {
            color: #a5b4fc;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }
        .detail-card a:hover {
            color: #60a5fa;
        }
        
        /* Form Styling (Kept for potential re-use, though form is removed from body) */
        .contact-form {
            display: flex;
            flex-direction: column;
            gap: 15px;
            padding: 20px 0;
        }

        input[type="text"], input[type="email"], textarea {
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #334155;
            background: #0f172a;
            color: #e2e8f0;
            transition: border-color 0.3s;
            font-size: 16px;
        }
        input:focus, textarea:focus {
            border-color: #60a5fa;
            outline: none;
            box-shadow: 0 0 0 2px rgba(96, 165, 250, 0.2);
        }
        
        textarea {
            resize: vertical;
            min-height: 120px;
        }

        .btn-submit { 
            background: linear-gradient(135deg, #a78bfa, #ec4899); 
            color: #fff; 
            border: none; 
            padding: 12px 25px; 
            border-radius: 8px; 
            cursor: pointer; 
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 6px 15px rgba(167, 139, 250, 0.3);
            align-self: flex-start; /* Align button to the left */
        }

        .btn-submit:hover { 
            background: linear-gradient(135deg, #ec4899, #a78bfa);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(236, 72, 153, 0.5);
        }

        /* Messages */
        .message-success {
            padding: 20px;
            background: rgba(34, 197, 94, 0.2); 
            color: #4ade80; 
            border: 1px solid #22c55e;
            border-radius: 10px;
            font-weight: 600;
            text-align: center;
            margin-bottom: 20px;
        }
        .message-error {
            padding: 15px;
            background: rgba(239, 68, 68, 0.2); 
            color: #f87171; 
            border: 1px solid #ef4444; 
            border-radius: 10px;
            font-weight: 600;
            margin-bottom: 20px;
        }
        
        /* Social Icons */
        .social-icons {
            text-align: center;
            margin-top: 30px;
        }
        .social-icons a {
            display: inline-block;
            margin: 0 15px;
            color: #a5b4fc;
            font-size: 24px;
            text-decoration: none;
            transition: color 0.3s;
        }
        .social-icons a:hover {
            color: #60a5fa;
            transform: translateY(-2px);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            h1 {
                font-size: 34px;
            }
            .contact-details {
                grid-template-columns: 1fr;
            }
            .btn-submit {
                align-self: stretch; /* Make button full width on mobile */
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="home.php" class="back-link">← Back to Store Home</a>

        <h1>Get in Touch with Luxe Tech Support</h1>
        <p style="text-align:center; color:#a5b4fc; font-size:18px;">We're here to assist you with sales, technical queries, and support.</p>

        <!-- Display Messages (Keeping this in case PHP logic for form error is still intended elsewhere) -->
        <?php if ($message_sent): ?>
            <div class="message-success">
                Thank you, <?= htmlspecialchars($name) ?>! Your message has been received. We aim to respond within 24 hours.
            </div>
        <?php elseif ($error_message): ?>
            <div class="message-error">
                Error: <?= htmlspecialchars($error_message) ?>
            </div>
        <?php endif; ?>

        <!-- Contact Details -->
        <div class="contact-details">
            <div class="detail-card">
                <h3>Customer Service</h3>
                <p>For orders and sales inquiries.</p>
                <a href="mailto:support@luxetech.com">support@luxetech.com</a>
            </div>
            <div class="detail-card">
                <h3>Technical Support</h3>
                <p>Hardware, software, and warranty help.</p>
                <a href="tel:+919998181000">+91 99981 81000</a>
            </div>
            <div class="detail-card">
                <h3>Headquarters</h3>
                <p>Global Command Center (Visits by appointment only).</p>
                <p style="color:#e2e8f0;">Rajkot, Gujarat, India</p>
            </div>
        </div>

    <footer style="margin-top:40px;text-align:center;color:#94a3b8;font-size:14px; width: 100%;">
        &copy; 2025 Luxe Tech. Defining the future of digital luxury.
    </footer>
</body>
</html>
