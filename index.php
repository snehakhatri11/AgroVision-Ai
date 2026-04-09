<?php session_start(); ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AgroVision AI – Smart Farming</title>
    <link rel="stylesheet" href="css/index.css">
</head>

<body>


<header>
    <?php include 'topmenu.php'; ?>
</header>


<section class="hero">
    <h1>AgroVision AI</h1>
    <p>Smart Farming with Artificial Intelligence</p>
</section>

<!-- AI QUICK ACCESS (TOP PRIORITY SECTION) -->
<section class="ai-top">
    <h2>AI Tools at Your Fingertips</h2>

    <div class="ai-container">

        <!-- CHAT AI -->
        <div class="ai-card">
            
            <h3>🤖 ChatAI Assistant</h3>
            <p>
                Ask anything related to farming — crop advice, fertilizers, soil health, and more.
                Get instant AI-based answers to improve your farming decisions.
            </p>
            <a href="chatbot.php" class="btn">Open Chat</a>
        </div>

        <!-- IMAGE AI -->
        <div class="ai-card">
            
            <h3>📷 ImageAI Detection</h3>
            <p>
                Upload crop images and detect diseases instantly using AI.
                Get solutions and prevent crop damage early.
            </p>
            <a href="imageai.php" class="btn">Upload Image</a>
        </div>

    </div>
</section>

<!-- ABOUT US -->
<section class="about-section">
    <h2>About AgroVision AI</h2>

    <p>
        AgroVision AI is a smart farming platform designed to support modern agriculture using Artificial Intelligence.
        It helps farmers make better decisions by providing instant guidance, disease detection, and crop suggestions.
    </p>

    <p>
        Agriculture plays a vital role in India’s economy. Farmers face challenges like unpredictable weather,
        crop diseases, and lack of timely guidance. AgroVision AI aims to solve these problems by combining
        technology with agriculture, making farming smarter and more efficient.
    </p>

    <h3>Our Mission</h3>
    <ul>
        <li>Help farmers increase productivity</li>
        <li>Reduce crop loss using AI</li>
        <li>Provide instant farming solutions</li>
        <li>Promote smart agriculture technology</li>
    </ul>
</section>

<!-- GOVERNMENT SCHEMES -->
<section class="schemes-section">
    <h2>Government Schemes for Farmers</h2>

    <ul>
        <li><strong>PM-KISAN:</strong> ₹6000 yearly support for farmers.</li>
        <li><strong>PM Fasal Bima Yojana:</strong> Crop insurance for protection against losses.</li>
        <li><strong>Kisan Credit Card:</strong> Easy loans at low interest.</li>
        <li><strong>PM Krishi Sinchai Yojana:</strong> Irrigation support for better water usage.</li>
        <li><strong>Soil Health Card:</strong> Scientific soil testing and fertilizer advice.</li>
        <li><strong>PM KUSUM:</strong> Solar pump subsidy for farmers.</li>
    </ul>
</section>

<!-- FOOTER -->
<footer class="footer">
    <p>© 2026 AgroVision AI | Smart Farming Platform</p>
    <p>Empowering Farmers with Technology</p>
</footer>

</body>
</html>