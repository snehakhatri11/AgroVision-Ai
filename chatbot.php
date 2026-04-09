<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgroVision ChatAI - Smart Farming Assistant</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&family=Playfair+Display:ital@0;1&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: linear-gradient(135deg, #0a0f0d 0%, #0d1f14 25%, #0a2b1a 50%, #0d1f14 75%, #0a0f0d 100%);
            min-height: 100vh;
            color: #e8f5e9;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            width: 200%;
            height: 200%;
            background: repeating-linear-gradient(45deg, rgba(82,183,136,0.03) 0px, rgba(82,183,136,0.03) 2px, transparent 2px, transparent 8px);
            animation: patternMove 20s linear infinite;
            pointer-events: none;
        }

        @keyframes patternMove {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }

        .orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.3;
            animation: orbFloat 15s ease-in-out infinite;
            pointer-events: none;
        }

        .orb-1 { width: 300px; height: 300px; background: #2d6a4f; top: -100px; left: -100px; }
        .orb-2 { width: 400px; height: 400px; background: #1b4332; bottom: -150px; right: -150px; animation-delay: 5s; }
        .orb-3 { width: 250px; height: 250px; background: #52b788; top: 50%; left: 50%; transform: translate(-50%, -50%); opacity: 0.15; }

        @keyframes orbFloat {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(50px, -50px) scale(1.1); }
            66% { transform: translate(-50px, 50px) scale(0.9); }
        }

        .chat-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 1rem;
            position: relative;
            z-index: 1;
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .chat-header {
            background: rgba(10, 20, 15, 0.7);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 1rem 2rem;
            margin-bottom: 1rem;
            border: 1px solid rgba(82, 183, 136, 0.3);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .header-info h1 {
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #52b788, #2d6a4f, #c8e6d9);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .header-info p {
            font-size: 0.8rem;
            color: rgba(200, 230, 210, 0.7);
        }

        .ai-status {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(82, 183, 136, 0.2);
            padding: 0.5rem 1rem;
            border-radius: 50px;
        }

        .ai-status .dot {
            width: 10px;
            height: 10px;
            background: #52b788;
            border-radius: 50%;
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.2); }
        }

        .chat-main {
            display: flex;
            gap: 1rem;
            flex: 1;
            min-height: 0;
        }

        .chat-sidebar {
            width: 280px;
            background: rgba(10, 20, 15, 0.7);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            border: 1px solid rgba(82, 183, 136, 0.3);
            padding: 1rem;
            overflow-y: auto;
        }

        .sidebar-title {
            font-size: 0.9rem;
            font-weight: 600;
            color: #52b788;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid rgba(82, 183, 136, 0.3);
        }

        .suggestion-chip {
            background: rgba(82, 183, 136, 0.1);
            border: 1px solid rgba(82, 183, 136, 0.3);
            border-radius: 50px;
            padding: 0.6rem 1rem;
            margin-bottom: 0.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .suggestion-chip:hover {
            background: rgba(82, 183, 136, 0.2);
            transform: translateX(5px);
            border-color: #52b788;
        }

        .chat-messages {
            flex: 1;
            background: rgba(10, 20, 15, 0.7);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            border: 1px solid rgba(82, 183, 136, 0.3);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .messages-area {
            flex: 1;
            overflow-y: auto;
            padding: 1.5rem;
        }

        .message {
            margin-bottom: 1rem;
            display: flex;
            animation: messageSlide 0.3s ease;
        }

        @keyframes messageSlide {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .message.user { justify-content: flex-end; }
        .message.bot { justify-content: flex-start; }

        .message-content {
            max-width: 70%;
            padding: 0.8rem 1.2rem;
            border-radius: 18px;
            position: relative;
        }

        .message.user .message-content {
            background: linear-gradient(135deg, #2d6a4f, #1b4332);
            color: white;
            border-bottom-right-radius: 4px;
        }

        .message.bot .message-content {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(82, 183, 136, 0.3);
            border-bottom-left-radius: 4px;
        }

        .message-time {
            font-size: 0.7rem;
            opacity: 0.6;
            margin-top: 0.3rem;
        }

        .typing-indicator {
            display: none;
            align-items: center;
            gap: 0.3rem;
            padding: 0.8rem 1.2rem;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 18px;
            width: fit-content;
            border-bottom-left-radius: 4px;
        }

        .typing-indicator.show { display: flex; }

        .typing-indicator span {
            width: 8px;
            height: 8px;
            background: #52b788;
            border-radius: 50%;
            animation: typing 1.4s infinite;
        }

        .typing-indicator span:nth-child(2) { animation-delay: 0.2s; }
        .typing-indicator span:nth-child(3) { animation-delay: 0.4s; }

        @keyframes typing {
            0%, 60%, 100% { transform: translateY(0); opacity: 0.5; }
            30% { transform: translateY(-10px); opacity: 1; }
        }

        .chat-input-area {
            padding: 1rem;
            border-top: 1px solid rgba(82, 183, 136, 0.3);
            display: flex;
            gap: 0.5rem;
        }

        .chat-input-area input {
            flex: 1;
            padding: 0.8rem 1rem;
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(82, 183, 136, 0.3);
            border-radius: 50px;
            color: white;
            font-family: inherit;
            transition: all 0.3s ease;
        }

        .chat-input-area input:focus {
            outline: none;
            border-color: #52b788;
            background: rgba(0, 0, 0, 0.5);
        }

        .chat-input-area button {
            background: linear-gradient(135deg, #2d6a4f, #1b4332);
            border: none;
            border-radius: 50px;
            padding: 0.8rem 1.5rem;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .chat-input-area button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(82, 183, 136, 0.4);
        }

        .quick-actions {
            display: flex;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            overflow-x: auto;
            border-top: 1px solid rgba(82, 183, 136, 0.3);
        }

        .quick-action {
            background: rgba(82, 183, 136, 0.1);
            border: 1px solid rgba(82, 183, 136, 0.3);
            border-radius: 50px;
            padding: 0.4rem 0.8rem;
            font-size: 0.75rem;
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.3s ease;
        }

        .quick-action:hover {
            background: rgba(82, 183, 136, 0.2);
            transform: translateY(-2px);
        }

        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb {
            background: #52b788;
            border-radius: 3px;
        }

        @media (max-width: 768px) {
            .chat-sidebar { display: none; }
            .message-content { max-width: 85%; }
            .chat-header { flex-direction: column; text-align: center; }
        }
    </style>
</head>
<body>

<div class="orb orb-1"></div>
<div class="orb orb-2"></div>
<div class="orb orb-3"></div>

<div class="chat-container">
    <div class="chat-header">
        <div class="header-info">
            <h1><i class="fas fa-robot"></i> AgroVision ChatAI</h1>
            <p>Your 24/7 AI Farming Assistant</p>
        </div>
        <div class="ai-status">
            <div class="dot"></div>
            <span>AI Active • Smart Farming Mode</span>
        </div>
    </div>

    <div class="chat-main">
        <div class="chat-sidebar">
            <div class="sidebar-title">
                <i class="fas fa-lightbulb"></i> Popular Questions
            </div>
            <div class="suggestion-chip" onclick="sendQuickMessage('How to increase crop yield?')">
                <i class="fas fa-chart-line"></i> How to increase crop yield?
            </div>
            <div class="suggestion-chip" onclick="sendQuickMessage('Best fertilizer for wheat?')">
                <i class="fas fa-flask"></i> Best fertilizer for wheat?
            </div>
            <div class="suggestion-chip" onclick="sendQuickMessage('Organic farming tips')">
                <i class="fas fa-leaf"></i> Organic farming tips
            </div>
            <div class="suggestion-chip" onclick="sendQuickMessage('Soil health improvement')">
                <i class="fas fa-seedling"></i> Soil health improvement
            </div>
            <div class="suggestion-chip" onclick="sendQuickMessage('Pest control natural methods')">
                <i class="fas fa-bug"></i> Natural pest control
            </div>
            <div class="suggestion-chip" onclick="sendQuickMessage('Government schemes for farmers')">
                <i class="fas fa-hand-holding-heart"></i> Government schemes
            </div>
            <div class="suggestion-chip" onclick="sendQuickMessage('Best time to plant tomatoes')">
                <i class="fas fa-calendar"></i> Best planting time
            </div>
            <div class="suggestion-chip" onclick="sendQuickMessage('Irrigation methods')">
                <i class="fas fa-tint"></i> Irrigation methods
            </div>
        </div>

        <div class="chat-messages">
            <div class="messages-area" id="messagesArea">
                <div class="message bot">
                    <div class="message-content">
                        <i class="fas fa-leaf"></i> Namaste! I'm AgroVision AI Assistant.<br>
                        Ask me anything about farming, crop diseases, fertilizers, government schemes, and more. I'm here to help you 24/7!
                        <div class="message-time">Just now</div>
                    </div>
                </div>
            </div>

            <div class="typing-indicator" id="typingIndicator">
                <span></span>
                <span></span>
                <span></span>
            </div>

            <div class="quick-actions">
                <div class="quick-action" onclick="sendQuickMessage('Crop disease detection')">🌾 Crop Disease</div>
                <div class="quick-action" onclick="sendQuickMessage('Fertilizer recommendation')">🧪 Fertilizer</div>
                <div class="quick-action" onclick="sendQuickMessage('Weather advice')">☁️ Weather</div>
                <div class="quick-action" onclick="sendQuickMessage('Market price')">💰 Market Price</div>
                <div class="quick-action" onclick="sendQuickMessage('Seed variety')">🌱 Seeds</div>
                <div class="quick-action" onclick="sendQuickMessage('Pest control')">🐛 Pest Control</div>
            </div>

            <div class="chat-input-area">
                <input type="text" id="messageInput" placeholder="Ask me anything about farming..." onkeypress="handleKeyPress(event)">
                <button onclick="sendMessage()">
                    <i class="fas fa-paper-plane"></i> Send
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// ============================================
// ENHANCED AI KNOWLEDGE BASE - STRONGER & SMARTER
// ============================================

const farmingKnowledge = {
    // Crop-specific detailed guides
    'tomato': {
        keywords: ['tomato', 'tamatar', 'टमाटर'],
        response: "🍅 TOMATO FARMING GUIDE\n\n🌱 SEASON: Rabi (Oct-Nov) or Summer (Feb-Mar)\n💧 WATER: Drip irrigation - 2-3 days interval\n🧪 FERTILIZER: 120:60:60 NPK kg/ha + Boron\n🐞 DISEASES: Early blight, Late blight, Leaf curl\n🌿 ORGANIC: Neem oil (5ml/L) + Garlic spray\n📊 YIELD: 25-30 tons/acre\n💰 COST: ₹40,000-50,000/acre\n💵 PROFIT: ₹1.5-2 Lakhs/acre"
    },
    'wheat': {
        keywords: ['wheat', 'gehu', 'गेहूं'],
        response: "🌾 WHEAT FARMING GUIDE\n\n🌱 SEASON: Rabi (Nov-Dec)\n💧 WATER: 5-6 irrigations\n🧪 FERTILIZER: 120:60:40 NPK kg/ha\n🐞 DISEASES: Rust, Smut, Powdery mildew\n🌿 ORGANIC: Trichoderma seed treatment\n📊 YIELD: 20-25 quintals/acre\n💰 COST: ₹25,000-30,000/acre\n💵 PROFIT: ₹40,000-50,000/acre"
    },
    'rice': {
        keywords: ['rice', 'chawal', 'dhan', 'धान'],
        response: "🍚 RICE FARMING GUIDE\n\n🌱 SEASON: Kharif (June-July)\n💧 WATER: Flooding - 5cm standing water\n🧪 FERTILIZER: 100:50:50 NPK kg/ha + Zinc\n🐞 DISEASES: Blast, Brown spot, Sheath blight\n🌿 ORGANIC: Silica + Neem cake application\n📊 YIELD: 25-30 quintals/acre\n💰 COST: ₹30,000-35,000/acre\n💵 PROFIT: ₹50,000-60,000/acre"
    },
    'potato': {
        keywords: ['potato', 'aloo', 'आलू'],
        response: "🥔 POTATO FARMING GUIDE\n\n🌱 SEASON: Oct-Nov (Rabi)\n💧 WATER: 10-12 irrigations\n🧪 FERTILIZER: 150:100:100 NPK kg/ha\n🐞 DISEASES: Late blight, Early blight, Scab\n🌿 ORGANIC: Trichoderma + Pseudomonas\n📊 YIELD: 200-250 quintals/acre\n💰 COST: ₹50,000-60,000/acre\n💵 PROFIT: ₹1-1.5 Lakhs/acre"
    },
    'onion': {
        keywords: ['onion', 'pyaj', 'प्याज'],
        response: "🧅 ONION FARMING GUIDE\n\n🌱 SEASON: Rabi (Oct-Nov) or Kharif (Jun-Jul)\n💧 WATER: 8-10 irrigations\n🧪 FERTILIZER: 100:50:50 NPK kg/ha + Sulfur\n🐞 DISEASES: Purple blotch, Downy mildew\n🌿 ORGANIC: Garlic extract + Trichoderma\n📊 YIELD: 150-200 quintals/acre\n💰 COST: ₹40,000-45,000/acre\n💵 PROFIT: ₹80,000-1 Lakh/acre"
    },
    
    // Disease detection
    'disease': {
        keywords: ['disease', 'rog', 'बीमारी', 'infection', 'blight', 'spot', 'mildew'],
        response: "🔬 CROP DISEASE DIAGNOSIS\n\n📋 COMMON DISEASES:\n• LATE BLIGHT: Brown spots on leaves - Apply Mancozeb\n• EARLY BLIGHT: Target spots - Use Chlorothalonil\n• POWDERY MILDEW: White powder - Sulfur spray\n• LEAF CURL: Leaves curling - Remove infected plants\n• RUST: Orange pustules - Apply Propiconazole\n\n🌿 ORGANIC REMEDIES:\n• Neem oil + Baking soda spray\n• Garlic + Green chili solution\n• Buttermilk spray for mildew\n\n⚠️ PREVENTION:\n• Crop rotation\n• Resistant varieties\n• Proper spacing\n• Clean tools"
    },
    
    // Fertilizer recommendations
    'fertilizer': {
        keywords: ['fertilizer', 'khad', 'उर्वरक', 'npk', 'urea', 'dap', 'potash'],
        response: "🧪 SMART FERTILIZER GUIDE\n\n📊 NPK RATIOS BY CROP:\n🌾 Wheat/Cereals: 120:60:40\n🍅 Vegetables: 100:50:50\n🥔 Potato: 150:100:100\n🌿 Pulses: 20:50:20\n🍓 Fruits: 200:100:100\n\n🌱 ORGANIC OPTIONS:\n• Vermicompost: 5 tons/acre\n• Neem cake: 200-300 kg/acre\n• Bone meal: 200 kg/acre\n• Seaweed extract: Foliar spray\n\n💡 APPLICATION TIPS:\n• Basal: Before sowing\n• Top dressing: 30-40 days after\n• Foliar: For quick deficiency correction\n\n💰 COST SAVING:\n• Soil test first\n• Use neem-coated urea\n• Mix with organic manure"
    },
    
    // Pest control
    'pest': {
        keywords: ['pest', 'keeda', 'कीड़ा', 'insect', 'bug', 'worm', 'caterpillar'],
        response: "🐞 NATURAL PEST CONTROL\n\n🌿 ORGANIC SPRAYS:\n• NEEM OIL: 5ml/L + soap - For all insects\n• GARLIC-CHILI: 10 cloves + 5 chilies/L\n• TOBACCO: 50g/L - For caterpillars\n• BAKING SODA: 1tsp/L - For fungal issues\n\n🪴 COMPANION PLANTS:\n• Marigold: Repels nematodes\n• Basil: Repels flies & mosquitoes\n• Mint: Repels ants & aphids\n• Nasturtium: Trap crop for aphids\n\n🐞 BENEFICIAL INSECTS:\n• Ladybugs: Eat aphids\n• Praying mantis: Eats all pests\n• Lacewings: Eat soft-bodied insects\n• Parasitic wasps: Control caterpillars\n\n⚠️ CHEMICAL CONTROL (Last resort):\n• Cypermethrin: 2ml/L\n• Imidacloprid: 0.5ml/L\n• Always follow waiting period"
    },
    
    // Soil health
    'soil': {
        keywords: ['soil', 'miti', 'मिट्टी', 'land', 'ground'],
        response: "🌍 SOIL HEALTH IMPROVEMENT\n\n🔬 IDEAL SOIL PARAMETERS:\n• pH: 6.0-7.5 (Most crops)\n• Organic carbon: >0.5%\n• Nitrogen: 280-560 kg/ha\n• Phosphorus: 20-50 kg/ha\n• Potassium: 120-300 kg/ha\n\n🌱 ORGANIC MATTER:\n• Add compost: 5-10 tons/acre/year\n• Green manure: Dhaincha, Sunhemp\n• Mulching: Straw, leaves, grass\n• Vermicompost: 2-3 tons/acre\n\n💧 WATER MANAGEMENT:\n• Drip irrigation for efficiency\n• Rainwater harvesting\n• Contour farming on slopes\n\n🔄 CROP ROTATION:\n• Legumes after cereals\n• Deep root after shallow\n• Leave fields fallow\n\n📊 SOIL TESTING:\n• Every 2-3 years\n• Free under Soil Health Card scheme\n• Sample from 15-20 spots/acre"
    },
    
    // Government schemes
    'scheme': {
        keywords: ['scheme', 'sarkari', 'सरकारी', 'government', 'yojana', 'subsidy'],
        response: "💰 GOVERNMENT SCHEMES 2024\n\n1️⃣ PM-KISAN:\n• ₹6000/year per farmer\n• 3 installments of ₹2000\n• All farmers eligible\n\n2️⃣ PM Fasal Bima Yojana:\n• Crop insurance at 1.5-2% premium\n• Covers pre/post harvest losses\n• Claim within 15 days\n\n3️⃣ Kisan Credit Card (KCC):\n• Loan up to ₹3 Lakhs at 4% interest\n• Interest subvention benefit\n• Flexible repayment\n\n4️⃣ PM Krishi Sinchai Yojana:\n• 80% subsidy on micro-irrigation\n• Drip/sprinkler systems\n• Water conservation\n\n5️⃣ Soil Health Card:\n• Free soil testing every 2 years\n• Crop-wise fertilizer recommendation\n• Available at local agriculture office\n\n6️⃣ PM KUSUM:\n• 60% subsidy on solar pumps\n• 30% bank loan\n• Only 10% farmer share\n\n📞 HELPLINES:\n• Kisan Call Center: 1800-180-1551\n• PM-KISAN: 155261\n• Crop Insurance: 14404"
    },
    
    // Organic farming
    'organic': {
        keywords: ['organic', 'jaivik', 'जैविक', 'natural farming', 'zero budget'],
        response: "🌿 ORGANIC FARMING GUIDE\n\n✅ CERTIFICATION PROCESS:\n1. 3-year conversion period\n2. Register with APEDA/NCOF\n3. Annual inspection\n4. Get organic certificate\n\n🌱 INPUT PREPARATION:\n• Jeevamrut: Cow dung + urine + water\n• Beejamrut: Seed treatment\n• Ghanjeevamrut: Solid manure\n• Vermicompost: Earthworm compost\n\n🐞 PEST MANAGEMENT:\n• Neemastra: Neem + cow urine\n• Brahmastra: 5 plant extracts\n• Agniastra: Chili + garlic\n• Trap crops: Marigold, Castor\n\n📈 MARKETING:\n• Premium price (20-50% higher)\n• Organic mandis\n• Online platforms\n• Direct to consumers\n\n💡 TIPS:\n• Start small (1-2 acres)\n• Maintain records\n• Join farmer groups\n• Get certification"
    },
    
    // Irrigation
    'irrigation': {
        keywords: ['irrigation', 'sinchai', 'सिंचाई', 'water', 'drip', 'sprinkler'],
        response: "💧 SMART IRRIGATION GUIDE\n\n📊 METHODS COMPARISON:\n💦 Drip: 90% efficiency - Best for vegetables/fruits\n💦 Sprinkler: 70% efficiency - For grains/lawns\n💦 Flood: 40% efficiency - Traditional, low cost\n💦 Furrow: 60% efficiency - For row crops\n\n💰 SUBSIDIES:\n• PMKSY: 80% subsidy for small farmers\n• State schemes: 50-70% subsidy\n• Solar pump: 60% under PM KUSUM\n\n⏰ BEST TIMING:\n• Early morning (4-7 AM)\n• Late evening (5-7 PM)\n• Avoid midday (40% evaporation loss)\n\n📏 WATER REQUIREMENTS:\n• Wheat: 400-500 mm\n• Rice: 1200-1500 mm\n• Vegetables: 300-400 mm\n• Fruits: 500-800 mm\n\n💡 WATER SAVING TIPS:\n• Mulching reduces 30% evaporation\n• Rainwater harvesting\n• Deficit irrigation\n• Soil moisture sensors"
    },
    
    // Weather advice
    'weather': {
        keywords: ['weather', 'mausam', 'मौसम', 'rain', 'temperature', 'climate'],
        response: "☁️ WEATHER-BASED FARMING\n\n🌡️ SEASONAL ADVICE:\n☀️ SUMMER (Mar-Jun):\n• Mulch to retain moisture\n• Irrigate early morning/evening\n• Use shade nets for nursery\n• Plant heat-tolerant varieties\n\n🌧️ MONSOON (Jul-Sep):\n• Ensure drainage\n• Avoid water logging\n• Use raised beds\n• Apply less nitrogen\n\n🍂 WINTER (Oct-Feb):\n• Protect from frost\n• Irrigate at noon\n• Use row covers\n• Plant Rabi crops\n\n📱 WEATHER APPS:\n• Meghdoot (IMD)\n• Windy.com\n• AccuWeather\n• Crop-specific alerts\n\n⚠️ EXTREME WEATHER:\n• Hail: Use nets\n• Flood: Drainage channels\n• Drought: Mulch + drip\n• Frost: Smoke + covers"
    },
    
    // Market prices
    'market': {
        keywords: ['market', 'mandi', 'मंडी', 'price', 'bhav', 'rate'],
        response: "📈 MARKET PRICE GUIDE\n\n📱 CHECK MANDI RATES:\n• e-NAM portal: nam.gov.in\n• Agmarknet: agmarknet.gov.in\n• Mobile apps: Mandi rates\n• SMS: Type 'MANDI [crop] [state]' to 51969\n\n💡 SELLING TIPS:\n• Check 3-5 mandis before selling\n• Sell in bulk for better rate\n• Grade produce for premium\n• Use storage for off-season\n\n💰 PRICE FACTORS:\n• Quality and grade\n• Supply and demand\n• Season and storage\n• Distance to mandi\n\n🚚 TRANSPORT:\n• Form groups for transport\n• Use government logistics\n• Claim transport subsidy\n\n🛒 DIRECT MARKETING:\n• Farmer markets (20-30% premium)\n• Online platforms (Kisan Network)\n• Bulk to processors\n• Farm gate sales"
    },
    
    // Seeds
    'seed': {
        keywords: ['seed', 'beej', 'बीज', 'variety', 'hybrid'],
        response: "🌱 SEED SELECTION GUIDE\n\n✅ CERTIFIED SOURCES:\n• NSC (National Seed Corporation)\n• State Seed Corporations\n• ICAR institutes\n• Private companies (Mahyco, Bayer, Syngenta)\n\n📊 TYPES:\n• Hybrid: High yield, costly, one-time use\n• Open-pollinated: Lower yield, save seeds\n• GM: Pest resistant, high cost\n• Organic: Untreated, certified\n\n💡 CHECKLIST BEFORE BUYING:\n• Germination rate (>85%)\n• Physical purity (>98%)\n• Moisture (<12%)\n• Disease-free certificate\n\n🌿 SEED TREATMENT:\n• Trichoderma: 5g/kg for fungal\n• Rhizobium: 20g/kg for legumes\n• PSB: 20g/kg for phosphate\n• Neem oil: 5ml/kg for storage\n\n📦 STORAGE:\n• Cool, dry place\n• Airtight containers\n• Neem leaves for pests\n• Check monthly"
    },
    
    // Crop yield
    'yield': {
        keywords: ['yield', 'upaj', 'उपज', 'production', 'productivity'],
        response: "📊 BOOST CROP YIELD\n\n🌱 HIGH-YIELD PRACTICES:\n1. Quality seeds (Hybrids give 30% more)\n2. Optimal spacing (Avoid overcrowding)\n3. Balanced nutrition (Soil test based)\n4. Timely irrigation (Drip system)\n5. Pest management (Early detection)\n\n📈 YIELD COMPARISON:\n🌾 Traditional: 10-15 quintals/acre\n🌾 Improved: 20-25 quintals/acre\n🌾 Hybrid: 30-35 quintals/acre\n🌾 SRI method (Rice): 40-50 quintals/acre\n\n💡 PROVEN TIPS:\n• System of Rice Intensification (SRI)\n• Zero-till farming\n• Mulching (increases 20-30%)\n• Micro-nutrients (Zn, Fe, B)\n• Growth regulators\n\n💰 PROFIT INCREASE:\n• 30% higher yield = 40% more profit\n• Quality produce = 20% premium\n• Timely market = 15% better price"
    }
};

// Enhanced response generator
function getAIResponse(question) {
    const lowerQuestion = question.toLowerCase();
    
    // Check each knowledge category
    for (const [category, data] of Object.entries(farmingKnowledge)) {
        for (const keyword of data.keywords) {
            if (lowerQuestion.includes(keyword)) {
                return data.response;
            }
        }
    }
    
    // Check for specific queries
    if (lowerQuestion.includes('hello') || lowerQuestion.includes('hi') || lowerQuestion.includes('namaste')) {
        return "🙏 Namaste! I'm AgroVision AI, your farming assistant. How can I help you today? You can ask me about:\n• Crop farming guides\n• Disease identification\n• Fertilizer recommendations\n• Pest control methods\n• Government schemes\n• Market prices\n• Organic farming\n• Irrigation techniques";
    }
    
    if (lowerQuestion.includes('thank')) {
        return "😊 You're welcome! Happy farming! Remember, I'm always here to help. Keep growing! 🌾";
    }
    
    // Default response with suggestions
    return "🌾 Thank you for your question!\n\nTo give you the best advice, please tell me more about:\n• Which crop are you asking about?\n• What problem are you facing?\n• Your location/region\n\nYou can also try asking about:\n✅ Specific crop (Tomato, Wheat, Rice)\n✅ Disease symptoms (Yellow leaves, Spots)\n✅ Fertilizer for specific crop\n✅ Pest control methods\n✅ Government schemes\n\nI'm here to help 24/7! 🚜";
}

// Rest of the functions remain same
function sendMessage() {
    const input = document.getElementById('messageInput');
    const message = input.value.trim();
    
    if (message === '') return;
    
    addMessage(message, 'user');
    input.value = '';
    showTypingIndicator();
    
    setTimeout(() => {
        const aiResponse = getAIResponse(message);
        hideTypingIndicator();
        addMessage(aiResponse, 'bot');
    }, 800);
}

function sendQuickMessage(message) {
    document.getElementById('messageInput').value = message;
    sendMessage();
}

function addMessage(text, sender) {
    const messagesArea = document.getElementById('messagesArea');
    const messageDiv = document.createElement('div');
    messageDiv.className = `message ${sender}`;
    const time = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    
    messageDiv.innerHTML = `
        <div class="message-content">
            ${text.replace(/\n/g, '<br>')}
            <div class="message-time">${time}</div>
        </div>
    `;
    
    messagesArea.appendChild(messageDiv);
    messagesArea.scrollTop = messagesArea.scrollHeight;
}

function showTypingIndicator() {
    document.getElementById('typingIndicator').classList.add('show');
}

function hideTypingIndicator() {
    document.getElementById('typingIndicator').classList.remove('show');
}

function handleKeyPress(event) {
    if (event.key === 'Enter') {
        sendMessage();
    }
}
<?php if (isset($_SESSION['user_name'])): ?>
setTimeout(() => {
    addMessage("Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>! 👋\n\nHow can I help you with your farming needs today?", 'bot');
}, 1000);
<?php endif; ?>

console.log('AgroVision ChatAI - Enhanced Intelligence Loaded');
</script>

</body>
</html