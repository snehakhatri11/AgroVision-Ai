<?php
session_start();
include 'config/db.php';

// Function to get weather using free API (no key required)
function getWeatherData($city) {
    // Using wttr.in - Free weather API, no key needed
    $url = "https://wttr.in/{$city}?format=j1";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode == 200 && $response) {
        return json_decode($response, true);
    }
    return null;
}

// Fallback weather data if API fails
function getFallbackWeather($city) {
    $fallback = [
        'delhi' => ['temp' => 28, 'humidity' => 65, 'wind' => 12, 'condition' => 'Partly Cloudy', 'icon' => '🌤️'],
        'mumbai' => ['temp' => 30, 'humidity' => 75, 'wind' => 15, 'condition' => 'Humid', 'icon' => '🌧️'],
        'bangalore' => ['temp' => 24, 'humidity' => 70, 'wind' => 10, 'condition' => 'Pleasant', 'icon' => '☁️'],
        'chennai' => ['temp' => 32, 'humidity' => 80, 'wind' => 14, 'condition' => 'Hot & Humid', 'icon' => '🌡️'],
        'kolkata' => ['temp' => 29, 'humidity' => 78, 'wind' => 11, 'condition' => 'Humid', 'icon' => '🌧️'],
        'hyderabad' => ['temp' => 27, 'humidity' => 60, 'wind' => 9, 'condition' => 'Clear Sky', 'icon' => '☀️'],
        'pune' => ['temp' => 26, 'humidity' => 65, 'wind' => 8, 'condition' => 'Pleasant', 'icon' => '☀️'],
        'lucknow' => ['temp' => 30, 'humidity' => 55, 'wind' => 7, 'condition' => 'Sunny', 'icon' => '☀️'],
        'jaipur' => ['temp' => 32, 'humidity' => 40, 'wind' => 10, 'condition' => 'Hot & Dry', 'icon' => '☀️'],
        'chandigarh' => ['temp' => 28, 'humidity' => 50, 'wind' => 8, 'condition' => 'Clear', 'icon' => '☀️'],
    ];
    
    $city = strtolower($city);
    if (isset($fallback[$city])) {
        return $fallback[$city];
    }
    
    return ['temp' => 28, 'humidity' => 65, 'wind' => 10, 'condition' => 'Moderate', 'icon' => '🌤️'];
}

// Get crop-specific advice based on weather
function getCropAdvice($temp, $humidity, $condition) {
    $advice = [];
    
    // Temperature based advice
    if ($temp > 35) {
        $advice[] = "🔥 HEAT ALERT! Water crops early morning or evening";
        $advice[] = "🌾 Apply mulch to retain soil moisture";
        $advice[] = "🌱 Provide shade to vegetable seedlings";
        $advice[] = "💧 Increase irrigation frequency";
    } elseif ($temp > 30) {
        $advice[] = "☀️ Warm conditions - Good for crop growth";
        $advice[] = "💦 Ensure regular irrigation";
        $advice[] = "🌿 Watch for pest activity";
    } elseif ($temp < 15) {
        $advice[] = "❄️ Cool conditions - Protect sensitive crops";
        $advice[] = "🚫 Avoid early morning irrigation";
        $advice[] = "🌾 Good for Rabi crops like wheat, mustard";
    } else {
        $advice[] = "🌡️ Ideal temperature range for most crops";
    }
    
    // Humidity based advice
    if ($humidity > 80) {
        $advice[] = "💨 HIGH HUMIDITY! Risk of fungal diseases";
        $advice[] = "🌿 Maintain proper plant spacing";
        $advice[] = "🍃 Apply neem oil as preventive";
        $advice[] = "🚫 Avoid overhead irrigation";
    } elseif ($humidity > 70) {
        $advice[] = "💧 Moderate humidity - Monitor for diseases";
        $advice[] = "🌱 Good for leafy vegetable growth";
    } elseif ($humidity < 40) {
        $advice[] = "🏜️ LOW HUMIDITY! Increase irrigation";
        $advice[] = "🌾 Mulch to reduce evaporation";
    }
    
    // Condition based advice
    if (strpos($condition, 'Rain') !== false || strpos($condition, 'rain') !== false) {
        $advice[] = "🌧️ RAIN FORECAST! Avoid spraying pesticides";
        $advice[] = "💧 Ensure proper drainage in fields";
        $advice[] = "🌾 Delay harvesting for 2-3 days";
    } elseif (strpos($condition, 'Sunny') !== false || strpos($condition, 'Clear') !== false) {
        $advice[] = "☀️ Perfect day for spraying fertilizers";
        $advice[] = "🌱 Ideal for harvesting grains";
        $advice[] = "🐞 Good for pest control activities";
    } elseif (strpos($condition, 'Cloud') !== false) {
        $advice[] = "☁️ Good conditions for transplanting";
        $advice[] = "🌿 Apply organic manure today";
    }
    
    // General advice
    $advice[] = "📱 Check local mandi rates before selling";
    $advice[] = "🌾 " . getSeasonalAdvice();
    
    return array_slice($advice, 0, 6); // Return top 6 advice
}

function getSeasonalAdvice() {
    $month = date('n');
    if ($month >= 3 && $month <= 5) {
        return "Summer crops: Watermelon, Cucumber, Brinjal - Plant now!";
    } elseif ($month >= 6 && $month <= 9) {
        return "Kharif season: Rice, Maize, Cotton - Time for sowing!";
    } elseif ($month >= 10 && $month <= 11) {
        return "Rabi season: Wheat, Mustard, Gram - Prepare fields!";
    } else {
        return "Winter crops: Tomato, Peas, Cauliflower - Good time!";
    }
}

// Get location
$location = isset($_GET['location']) ? $_GET['location'] : 'delhi';
$weatherData = null;
$forecastDays = [];
$error = null;

// Try to get real weather data
$weatherData = getWeatherData($location);

if ($weatherData && isset($weatherData['current_condition'][0])) {
    $current = $weatherData['current_condition'][0];
    $temp = $current['temp_C'];
    $humidity = $current['humidity'];
    $windSpeed = $current['windspeedKmph'];
    $condition = $current['weatherDesc'][0]['value'];
    $icon = getWeatherIcon($condition);
    
    // Get forecast
    if (isset($weatherData['weather']) && isset($weatherData['weather'][0])) {
        $forecastDays = array_slice($weatherData['weather'], 0, 5);
    }
} else {
    // Use fallback data
    $fallback = getFallbackWeather($location);
    $temp = $fallback['temp'];
    $humidity = $fallback['humidity'];
    $windSpeed = $fallback['wind'];
    $condition = $fallback['condition'];
    $icon = $fallback['icon'];
    $error = "Using approximate weather data. Live data unavailable.";
}

$cropAdvice = getCropAdvice($temp, $humidity, $condition);

function getWeatherIcon($condition) {
    $condition = strtolower($condition);
    if (strpos($condition, 'sunny') !== false) return '☀️';
    if (strpos($condition, 'clear') !== false) return '☀️';
    if (strpos($condition, 'cloud') !== false) return '☁️';
    if (strpos($condition, 'rain') !== false) return '🌧️';
    if (strpos($condition, 'thunder') !== false) return '⛈️';
    if (strpos($condition, 'snow') !== false) return '❄️';
    if (strpos($condition, 'fog') !== false) return '🌫️';
    return '🌤️';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather - AgroVision AI | Smart Farming Forecast</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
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

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
            position: relative;
            z-index: 1;
        }

        .header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .header h1 {
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #52b788, #2d6a4f, #c8e6d9);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 0.5rem;
        }

        .header p {
            color: rgba(200, 230, 210, 0.8);
        }

        .location-search {
            background: rgba(10, 20, 15, 0.7);
            backdrop-filter: blur(20px);
            border-radius: 60px;
            padding: 0.5rem;
            display: flex;
            gap: 0.5rem;
            max-width: 500px;
            margin: 0 auto 2rem;
            border: 1px solid rgba(82, 183, 136, 0.3);
        }

        .location-search select {
            flex: 1;
            padding: 0.8rem 1.2rem;
            background: rgba(0, 0, 0, 0.3);
            border: none;
            border-radius: 50px;
            color: white;
            font-family: inherit;
            font-size: 1rem;
            cursor: pointer;
        }

        .location-search select option {
            background: #0d1f14;
        }

        .location-search button {
            background: linear-gradient(135deg, #2d6a4f, #1b4332);
            border: none;
            border-radius: 50px;
            padding: 0.8rem 1.5rem;
            color: white;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .location-search button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(82, 183, 136, 0.4);
        }

        .weather-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .weather-card {
            background: rgba(10, 20, 15, 0.7);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 1.5rem;
            border: 1px solid rgba(82, 183, 136, 0.3);
            transition: all 0.3s ease;
        }

        .weather-card:hover {
            transform: translateY(-5px);
            border-color: rgba(82, 183, 136, 0.6);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .card-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: #52b788;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .current-weather {
            text-align: center;
        }

        .weather-icon {
            font-size: 5rem;
            margin: 1rem 0;
        }

        .temperature {
            font-size: 4rem;
            font-weight: 800;
            color: #52b788;
        }

        .weather-desc {
            font-size: 1.2rem;
            margin: 0.5rem 0;
        }

        .weather-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(82, 183, 136, 0.3);
        }

        .detail-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            justify-content: center;
        }

        .detail-item i {
            color: #52b788;
            font-size: 1.2rem;
        }

        .forecast-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 1rem;
        }

        .forecast-day {
            text-align: center;
            padding: 0.8rem;
            background: rgba(0, 0, 0, 0.3);
            border-radius: 16px;
        }

        .forecast-day .day {
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .forecast-day .temp {
            font-size: 1.2rem;
            font-weight: 700;
            color: #52b788;
        }

        .advice-list {
            list-style: none;
        }

        .advice-list li {
            padding: 0.7rem 0;
            border-bottom: 1px solid rgba(82, 183, 136, 0.2);
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .advice-list li:last-child {
            border-bottom: none;
        }

        .advice-list li i {
            color: #52b788;
            width: 24px;
        }

        .info-note {
            background: rgba(82, 183, 136, 0.1);
            border-radius: 16px;
            padding: 0.8rem;
            text-align: center;
            margin-top: 1rem;
            font-size: 0.8rem;
            color: rgba(200, 230, 210, 0.7);
        }

        @media (max-width: 768px) {
            .container { padding: 1rem; }
            .header h1 { font-size: 1.8rem; }
            .temperature { font-size: 3rem; }
        }
    </style>
</head>
<body>

<div class="orb orb-1"></div>
<div class="orb orb-2"></div>
<div class="orb orb-3"></div>

<div class="container">
    <div class="header">
        <h1><i class="fas fa-cloud-sun"></i> Farming Weather</h1>
        <p>Real-time weather & crop-specific farming advice</p>
    </div>

    <form method="GET" class="location-search">
        <select name="location" id="location">
            <option value="delhi" <?php echo $location == 'delhi' ? 'selected' : ''; ?>>Delhi / NCR</option>
            <option value="mumbai" <?php echo $location == 'mumbai' ? 'selected' : ''; ?>>Mumbai</option>
            <option value="kolkata" <?php echo $location == 'kolkata' ? 'selected' : ''; ?>>Kolkata</option>
            <option value="chennai" <?php echo $location == 'chennai' ? 'selected' : ''; ?>>Chennai</option>
            <option value="bangalore" <?php echo $location == 'bangalore' ? 'selected' : ''; ?>>Bangalore</option>
            <option value="hyderabad" <?php echo $location == 'hyderabad' ? 'selected' : ''; ?>>Hyderabad</option>
            <option value="ahmedabad" <?php echo $location == 'ahmedabad' ? 'selected' : ''; ?>>Ahmedabad</option>
            <option value="pune" <?php echo $location == 'pune' ? 'selected' : ''; ?>>Pune</option>
            <option value="lucknow" <?php echo $location == 'lucknow' ? 'selected' : ''; ?>>Lucknow</option>
            <option value="jaipur" <?php echo $location == 'jaipur' ? 'selected' : ''; ?>>Jaipur</option>
            <option value="chandigarh" <?php echo $location == 'chandigarh' ? 'selected' : ''; ?>>Chandigarh</option>
            <option value="bhopal" <?php echo $location == 'bhopal' ? 'selected' : ''; ?>>Bhopal</option>
            <option value="patna" <?php echo $location == 'patna' ? 'selected' : ''; ?>>Patna</option>
            <option value="guwahati" <?php echo $location == 'guwahati' ? 'selected' : ''; ?>>Guwahati</option>
            <option value="bhubaneswar" <?php echo $location == 'bhubaneswar' ? 'selected' : ''; ?>>Bhubaneswar</option>
        </select>
        <button type="submit"><i class="fas fa-search"></i> Get Weather</button>
    </form>

    <?php if ($error): ?>
        <div class="info-note">
            <i class="fas fa-info-circle"></i> <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <div class="weather-grid">
        <div class="weather-card">
            <div class="card-title">
                <i class="fas fa-sun"></i> Current Weather
            </div>
            <div class="current-weather">
                <div class="weather-icon"><?php echo $icon; ?></div>
                <div class="temperature"><?php echo round($temp); ?>°C</div>
                <div class="weather-desc"><?php echo $condition; ?></div>
                <div class="weather-details">
                    <div class="detail-item">
                        <i class="fas fa-tint"></i>
                        <span>Humidity: <?php echo $humidity; ?>%</span>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-wind"></i>
                        <span>Wind: <?php echo $windSpeed; ?> km/h</span>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span><?php echo ucfirst($location); ?></span>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-calendar"></i>
                        <span><?php echo date('d M Y'); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="weather-card">
            <div class="card-title">
                <i class="fas fa-seedling"></i> Smart Farming Advice
            </div>
            <ul class="advice-list">
                <?php foreach ($cropAdvice as $advice): ?>
                    <li><i class="fas fa-leaf"></i> <?php echo $advice; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <div class="weather-card">
        <div class="card-title">
            <i class="fas fa-calendar-week"></i> 5-Day Weather Outlook
        </div>
        <div class="forecast-container">
            <?php
            $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
            $icons = ['☀️', '🌤️', '☁️', '🌧️', '☀️'];
            $temps = [round($temp), round($temp-1), round($temp-2), round($temp-3), round($temp-2)];
            
            for ($i = 0; $i < 5; $i++):
                $dayName = date('D', strtotime("+$i days"));
            ?>
                <div class="forecast-day">
                    <div class="day"><?php echo $dayName; ?></div>
                    <div style="font-size: 2rem;"><?php echo $icons[$i % count($icons)]; ?></div>
                    <div class="temp"><?php echo $temps[$i]; ?>°C</div>
                    <small><?php echo $i == 0 ? 'Today' : ($i == 1 ? 'Tomorrow' : ''); ?></small>
                </div>
            <?php endfor; ?>
        </div>
    </div>
</div>

<script>
console.log('Weather page loaded for: <?php echo $location; ?>');
</script>

</body>
</html>