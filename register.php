<?php
include 'config/db.php';

$message = "";

if (isset($_POST['register'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $name, $email, $password);

    if ($stmt->execute()) {
        $message = "✅ Registration successful!";
    } else {
        $message = "❌ Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - AgroVision AI</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800;900&family=Playfair+Display:ital@0;1&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0a0f0d 0%, #0d1f14 25%, #0a2b1a 50%, #0d1f14 75%, #0a0f0d 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* Animated Dark Background Pattern */
        body::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background: repeating-linear-gradient(
                45deg,
                rgba(82, 183, 136, 0.03) 0px,
                rgba(82, 183, 136, 0.03) 2px,
                transparent 2px,
                transparent 8px
            );
            animation: patternMove 20s linear infinite;
        }

        @keyframes patternMove {
            0% {
                transform: translate(0, 0);
            }
            100% {
                transform: translate(50px, 50px);
            }
        }

        /* Floating Animated Orbs */
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.3;
            animation: orbFloat 15s ease-in-out infinite;
        }

        .orb-1 {
            width: 300px;
            height: 300px;
            background: #2d6a4f;
            top: -100px;
            left: -100px;
            animation-delay: 0s;
        }

        .orb-2 {
            width: 400px;
            height: 400px;
            background: #1b4332;
            bottom: -150px;
            right: -150px;
            animation-delay: 5s;
        }

        .orb-3 {
            width: 250px;
            height: 250px;
            background: #52b788;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation-delay: 3s;
            opacity: 0.15;
        }

        @keyframes orbFloat {
            0%, 100% {
                transform: translate(0, 0) scale(1);
            }
            33% {
                transform: translate(50px, -50px) scale(1.1);
            }
            66% {
                transform: translate(-50px, 50px) scale(0.9);
            }
        }

        /* Animated glowing lines */
        .glow-line {
            position: absolute;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, #52b788, #2d6a4f, #52b788, transparent);
            animation: lineMove 8s linear infinite;
        }

        .line-1 { top: 20%; }
        .line-2 { top: 60%; animation-delay: 3s; }
        .line-3 { top: 80%; animation-delay: 6s; }

        @keyframes lineMove {
            0% {
                transform: translateX(-100%);
            }
            100% {
                transform: translateX(100%);
            }
        }

        /* Floating agricultural icons */
        .float-icon {
            position: absolute;
            font-size: 30px;
            opacity: 0.15;
            pointer-events: none;
            animation: floatIcon 12s ease-in-out infinite;
        }

        @keyframes floatIcon {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            50% {
                transform: translateY(-30px) rotate(10deg);
            }
        }

        .icon-1 { top: 10%; left: 5%; animation-duration: 14s; }
        .icon-2 { top: 70%; right: 8%; animation-duration: 16s; animation-delay: 2s; }
        .icon-3 { bottom: 15%; left: 10%; animation-duration: 12s; animation-delay: 4s; }
        .icon-4 { top: 40%; right: 15%; animation-duration: 18s; animation-delay: 1s; }
        .icon-5 { top: 85%; right: 25%; animation-duration: 15s; animation-delay: 3s; }

        /* Main Container */
        .register-container {
            background: rgba(10, 20, 15, 0.85);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 50px 45px;
            width: 100%;
            max-width: 460px;
            text-align: center;
            position: relative;
            z-index: 10;
            border: 1px solid rgba(82, 183, 136, 0.3);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(82, 183, 136, 0.1);
            animation: containerGlow 3s ease-in-out infinite;
        }

        @keyframes containerGlow {
            0%, 100% {
                box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(82, 183, 136, 0.1);
            }
            50% {
                box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5), 0 0 20px 1px rgba(82, 183, 136, 0.2);
            }
        }

        .register-container:hover {
            transform: translateY(-5px);
            transition: transform 0.3s ease;
        }

        /* Header with Quote */
        .quote {
            font-family: 'Playfair Display', serif;
            font-size: 14px;
            color: #52b788;
            margin-bottom: 15px;
            font-style: italic;
            letter-spacing: 1px;
            animation: fadeInUp 0.8s ease;
        }

        h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 38px;
            font-weight: 800;
            background: linear-gradient(135deg, #52b788, #2d6a4f, #c8e6d9);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 10px;
            letter-spacing: 2px;
            animation: fadeInUp 0.8s ease 0.1s both;
        }

        .subtitle {
            color: rgba(200, 230, 210, 0.7);
            font-size: 14px;
            margin-bottom: 30px;
            font-weight: 500;
            letter-spacing: 1px;
            animation: fadeInUp 0.8s ease 0.2s both;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Form Inputs */
        input {
            width: 100%;
            padding: 14px 18px;
            margin-bottom: 18px;
            border: 2px solid rgba(82, 183, 136, 0.3);
            border-radius: 14px;
            font-size: 15px;
            font-family: 'Montserrat', sans-serif;
            font-weight: 500;
            background: rgba(0, 0, 0, 0.4);
            color: #e8f5e9;
            transition: all 0.3s ease;
        }

        input::placeholder {
            color: rgba(200, 230, 210, 0.5);
            font-weight: 400;
        }

        input:focus {
            outline: none;
            border-color: #52b788;
            background: rgba(0, 0, 0, 0.6);
            transform: scale(1.02);
            box-shadow: 0 0 15px rgba(82, 183, 136, 0.3);
        }

        input:hover {
            border-color: #52b788;
        }

        /* Register Button */
        button {
            background: linear-gradient(135deg, #2d6a4f, #1b4332);
            color: white;
            padding: 14px 30px;
            border: none;
            border-radius: 14px;
            font-size: 16px;
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            letter-spacing: 1.5px;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            text-transform: uppercase;
            margin-top: 10px;
        }

        button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }

        button:hover::before {
            left: 100%;
        }

        button:hover {
            background: linear-gradient(135deg, #1b4332, #0d2b1f);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(82, 183, 136, 0.4);
        }

        button:active {
            transform: translateY(0);
        }

        /* Message Styling (Success/Error) */
        .message {
            margin-top: 18px;
            padding: 12px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            text-align: left;
            animation: fadeInUp 0.5s ease;
        }

        .message-success {
            background: rgba(40, 167, 69, 0.15);
            color: #6bff8b;
            border-left: 3px solid #28a745;
        }

        .message-error {
            background: rgba(220, 53, 69, 0.15);
            color: #ff6b6b;
            border-left: 3px solid #dc3545;
            animation: shake 0.5s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        /* Login Link */
        .login-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 25px;
            color: #52b788;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s ease;
            letter-spacing: 1px;
        }

        .login-link:hover {
            color: #c8e6d9;
            transform: translateX(-5px);
            gap: 12px;
        }

        /* Beautiful rotating sentences */
        .rotating-quote {
            margin-top: 25px;
            font-size: 12px;
            color: rgba(82, 183, 136, 0.7);
            font-family: 'Playfair Display', serif;
            font-style: italic;
            height: 40px;
            overflow: hidden;
            position: relative;
        }

        .quote-text {
            animation: rotateText 12s ease-in-out infinite;
            position: absolute;
            width: 100%;
            left: 0;
            opacity: 0;
            transform: translateY(10px);
        }

        .quote-text:nth-child(1) { animation-delay: 0s; }
        .quote-text:nth-child(2) { animation-delay: 4s; }
        .quote-text:nth-child(3) { animation-delay: 8s; }

        @keyframes rotateText {
            0%, 15% {
                opacity: 1;
                transform: translateY(0);
            }
            33%, 100% {
                opacity: 0;
                transform: translateY(-10px);
            }
        }

        /* Responsive */
        @media (max-width: 640px) {
            .register-container {
                padding: 35px 25px;
                margin: 20px;
            }
            
            h2 {
                font-size: 28px;
            }
            
            .quote {
                font-size: 11px;
            }
        }
    </style>
</head>
<body>

<!-- Animated Orbs -->
<div class="orb orb-1"></div>
<div class="orb orb-2"></div>
<div class="orb orb-3"></div>

<!-- Glowing Lines -->
<div class="glow-line line-1"></div>
<div class="glow-line line-2"></div>
<div class="glow-line line-3"></div>

<!-- Floating Icons -->
<div class="float-icon icon-1">🌾</div>
<div class="float-icon icon-2">🌿</div>
<div class="float-icon icon-3">🌱</div>
<div class="float-icon icon-4">🍃</div>
<div class="float-icon icon-5">🌻</div>

<div class="register-container">
    <div class="quote">❝ Join the smart farming revolution ❞</div>
    <h2>🌱 CREATE ACCOUNT</h2>
    <div class="subtitle">Start your AI-powered farming journey</div>

    <form method="POST">
        <input type="text" name="name" placeholder="👤 Full Name" required>
        <input type="email" name="email" placeholder="📧 Email Address" required>
        <input type="password" name="password" placeholder="🔒 Create Password" required>
        <button type="submit" name="register">REGISTER →</button>
    </form>

    <?php 
    if ($message) {
        $is_success = strpos($message, '✅') !== false;
        $message_class = $is_success ? 'message-success' : 'message-error';
        echo "<div class='message $message_class'>$message</div>";
    }
    ?>

    <div class="rotating-quote">
        <div class="quote-text">✨ "Empowering farmers with AI technology"</div>
        <div class="quote-text">🌱 "Smart solutions for sustainable agriculture"</div>
        <div class="quote-text">🌾 "Your journey to smarter farming starts here"</div>
    </div>

    <a href="login.php" class="login-link">← BACK TO LOGIN</a>
</div>

</body>
</html>