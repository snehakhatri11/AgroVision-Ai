<?php
session_start();
include 'config/db.php';

// Fetch all crops from database
$cropsQuery = "SELECT * FROM crops ORDER BY crop_name";
$cropsResult = $conn->query($cropsQuery);
$allCrops = [];
while ($row = $cropsResult->fetch_assoc()) {
    $allCrops[] = $row;
}

// Get recommendation based on user inputs
function getRecommendations($landSize, $soilType, $waterAvailability, $budget, $season, $conn) {
    $recommendations = [];
    
    $query = "SELECT * FROM crops WHERE 1=1";
    
    // Filter by season
    if ($season != 'any') {
        $query .= " AND season LIKE '%$season%'";
    }
    
    // Filter by soil type
    if ($soilType != 'any') {
        $query .= " AND soil_type LIKE '%$soilType%'";
    }
    
    // Filter by water requirement based on availability
    if ($waterAvailability == 'low') {
        $query .= " AND water_requirement = 'Low'";
    } elseif ($waterAvailability == 'limited') {
        $query .= " AND water_requirement IN ('Low', 'Medium')";
    }
    
    // Filter by budget
    if ($budget > 0) {
        $query .= " AND min_investment_per_acre <= $budget";
    }
    
    $result = $conn->query($query);
    
    while ($crop = $result->fetch_assoc()) {
        $profitPerAcre = $crop['expected_profit_per_acre'];
        $totalProfit = $profitPerAcre * $landSize;
        $totalInvestment = $crop['min_investment_per_acre'] * $landSize;
        $roi = ($profitPerAcre / $crop['min_investment_per_acre']) * 100;
        
        // Calculate suitability score
        $score = 0;
        if ($crop['water_requirement'] == 'Low' && $waterAvailability == 'low') $score += 30;
        if ($crop['difficulty_level'] == 'Easy') $score += 20;
        if ($crop['market_demand'] == 'Very High') $score += 25;
        if ($crop['market_demand'] == 'High') $score += 15;
        if ($roi > 150) $score += 25;
        elseif ($roi > 100) $score += 15;
        
        $recommendations[] = [
            'crop' => $crop,
            'totalProfit' => $totalProfit,
            'totalInvestment' => $totalInvestment,
            'roi' => $roi,
            'score' => $score
        ];
    }
    
    // Sort by score (highest first)
    usort($recommendations, function($a, $b) {
        return $b['score'] - $a['score'];
    });
    
    return array_slice($recommendations, 0, 5);
}

// Handle form submission
$recommendations = [];
$landSize = 1;
$soilType = 'any';
$waterAvailability = 'good';
$budget = 0;
$season = date('n') >= 10 || date('n') <= 2 ? 'Rabi' : (date('n') >= 6 ? 'Kharif' : 'Summer');

if (isset($_POST['recommend'])) {
    $landSize = floatval($_POST['land_size']);
    $soilType = $_POST['soil_type'];
    $waterAvailability = $_POST['water_availability'];
    $budget = floatval($_POST['budget']);
    $season = $_POST['season'];
    
    $recommendations = getRecommendations($landSize, $soilType, $waterAvailability, $budget, $season, $conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crop Recommendation - AgroVision AI | Smart Farming</title>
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

        /* Form Card */
        .form-card {
            background: rgba(10, 20, 15, 0.7);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 2rem;
            margin-bottom: 2rem;
            border: 1px solid rgba(82, 183, 136, 0.3);
        }

        .form-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #52b788;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .input-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .input-group label {
            font-weight: 600;
            color: #c8e6d9;
            font-size: 0.9rem;
        }

        .input-group input, .input-group select {
            padding: 0.8rem 1rem;
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(82, 183, 136, 0.3);
            border-radius: 12px;
            color: white;
            font-family: inherit;
            transition: all 0.3s ease;
        }

        .input-group input:focus, .input-group select:focus {
            outline: none;
            border-color: #52b788;
        }

        .submit-btn {
            background: linear-gradient(135deg, #2d6a4f, #1b4332);
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(82, 183, 136, 0.4);
        }

        /* Results */
        .results-section {
            margin-top: 2rem;
        }

        .result-card {
            background: rgba(10, 20, 15, 0.7);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border: 1px solid rgba(82, 183, 136, 0.3);
            transition: all 0.3s ease;
            animation: slideIn 0.5s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .result-card:hover {
            transform: translateY(-5px);
            border-color: #52b788;
        }

        .crop-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .crop-name {
            font-size: 1.8rem;
            font-weight: 800;
            color: #52b788;
        }

        .crop-icon {
            font-size: 3rem;
        }

        .profit-badge {
            background: rgba(82, 183, 136, 0.2);
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-weight: 700;
            color: #52b788;
        }

        .crop-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin: 1rem 0;
            padding: 1rem 0;
            border-top: 1px solid rgba(82, 183, 136, 0.2);
            border-bottom: 1px solid rgba(82, 183, 136, 0.2);
        }

        .detail {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .detail i {
            color: #52b788;
            width: 25px;
        }

        .growing-tips {
            background: rgba(0, 0, 0, 0.3);
            padding: 1rem;
            border-radius: 16px;
            margin-top: 1rem;
        }

        .growing-tips h4 {
            color: #52b788;
            margin-bottom: 0.5rem;
        }

        .badge {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .badge-high { background: rgba(40, 167, 69, 0.2); color: #28a745; }
        .badge-medium { background: rgba(255, 193, 7, 0.2); color: #ffc107; }
        .badge-low { background: rgba(220, 53, 69, 0.2); color: #dc3545; }

        @media (max-width: 768px) {
            .container { padding: 1rem; }
            .header h1 { font-size: 1.8rem; }
            .crop-name { font-size: 1.3rem; }
        }
    </style>
</head>
<body>

<div class="orb orb-1"></div>
<div class="orb orb-2"></div>
<div class="orb orb-3"></div>

<div class="container">
    <div class="header">
        <h1><i class="fas fa-chart-line"></i> AI Crop Recommendation</h1>
        <p>Get personalized crop suggestions based on your farm conditions</p>
    </div>

    <div class="form-card">
        <div class="form-title">
            <i class="fas fa-sliders-h"></i> Tell us about your farm
        </div>
        
        <form method="POST">
            <div class="form-grid">
                <div class="input-group">
                    <label><i class="fas fa-chart-simple"></i> Land Size (acres)</label>
                    <input type="number" name="land_size" step="0.1" value="<?php echo $landSize; ?>" required>
                </div>
                
                <div class="input-group">
                    <label><i class="fas fa-mountain"></i> Soil Type</label>
                    <select name="soil_type">
                        <option value="any" <?php echo $soilType == 'any' ? 'selected' : ''; ?>>Any Soil</option>
                        <option value="Loamy" <?php echo $soilType == 'Loamy' ? 'selected' : ''; ?>>Loamy (Best)</option>
                        <option value="Sandy Loamy" <?php echo $soilType == 'Sandy Loamy' ? 'selected' : ''; ?>>Sandy Loamy</option>
                        <option value="Clay" <?php echo $soilType == 'Clay' ? 'selected' : ''; ?>>Clay</option>
                        <option value="Black" <?php echo $soilType == 'Black' ? 'selected' : ''; ?>>Black Soil</option>
                    </select>
                </div>
                
                <div class="input-group">
                    <label><i class="fas fa-tint"></i> Water Availability</label>
                    <select name="water_availability">
                        <option value="good" <?php echo $waterAvailability == 'good' ? 'selected' : ''; ?>>Good (Regular irrigation)</option>
                        <option value="limited" <?php echo $waterAvailability == 'limited' ? 'selected' : ''; ?>>Limited (Borewell/Tank)</option>
                        <option value="low" <?php echo $waterAvailability == 'low' ? 'selected' : ''; ?>>Low (Rainfed only)</option>
                    </select>
                </div>
                
                <div class="input-group">
                    <label><i class="fas fa-rupee-sign"></i> Budget per acre (₹)</label>
                    <input type="number" name="budget" step="5000" value="<?php echo $budget; ?>" placeholder="Your budget">
                </div>
                
                <div class="input-group">
                    <label><i class="fas fa-calendar"></i> Season</label>
                    <select name="season">
                        <option value="Kharif" <?php echo $season == 'Kharif' ? 'selected' : ''; ?>>Kharif (June-October) - Monsoon</option>
                        <option value="Rabi" <?php echo $season == 'Rabi' ? 'selected' : ''; ?>>Rabi (October-March) - Winter</option>
                        <option value="Summer" <?php echo $season == 'Summer' ? 'selected' : ''; ?>>Summer (March-June)</option>
                        <option value="any" <?php echo $season == 'any' ? 'selected' : ''; ?>>Any Season</option>
                    </select>
                </div>
            </div>
            
            <button type="submit" name="recommend" class="submit-btn">
                <i class="fas fa-magic"></i> Get Recommendations
            </button>
        </form>
    </div>

    <?php if (!empty($recommendations)): ?>
        <div class="results-section">
            <div class="form-title">
                <i class="fas fa-star"></i> Top 5 Recommended Crops for You
            </div>
            
            <?php foreach ($recommendations as $index => $rec): 
                $crop = $rec['crop'];
                $demandClass = $crop['market_demand'] == 'Very High' ? 'badge-high' : ($crop['market_demand'] == 'High' ? 'badge-high' : 'badge-medium');
                $difficultyClass = $crop['difficulty_level'] == 'Easy' ? 'badge-high' : ($crop['difficulty_level'] == 'Medium' ? 'badge-medium' : 'badge-low');
            ?>
                <div class="result-card">
                    <div class="crop-header">
                        <div>
                            <span class="crop-name">#<?php echo $index + 1; ?> <?php echo $crop['crop_name']; ?></span>
                            <span class="badge <?php echo $demandClass; ?>" style="margin-left: 1rem;">
                                <?php echo $crop['market_demand']; ?> Demand
                            </span>
                            <span class="badge <?php echo $difficultyClass; ?>">
                                <?php echo $crop['difficulty_level']; ?> to Grow
                            </span>
                        </div>
                        <div class="crop-icon"><?php echo $crop['image_icon']; ?></div>
                    </div>
                    
                    <div class="crop-details">
                        <div class="detail">
                            <i class="fas fa-calendar"></i>
                            <span>Season: <strong><?php echo $crop['season']; ?></strong></span>
                        </div>
                        <div class="detail">
                            <i class="fas fa-mountain"></i>
                            <span>Soil: <strong><?php echo $crop['soil_type']; ?></strong></span>
                        </div>
                        <div class="detail">
                            <i class="fas fa-tint"></i>
                            <span>Water: <strong><?php echo $crop['water_requirement']; ?></strong></span>
                        </div>
                        <div class="detail">
                            <i class="fas fa-clock"></i>
                            <span>Harvest: <strong><?php echo $crop['days_to_harvest']; ?> days</strong></span>
                        </div>
                        <div class="detail">
                            <i class="fas fa-chart-line"></i>
                            <span>Yield: <strong><?php echo $crop['expected_yield_per_acre']; ?>/acre</strong></span>
                        </div>
                        <div class="detail">
                            <i class="fas fa-rupee-sign"></i>
                            <span>Investment: <strong>₹<?php echo number_format($crop['min_investment_per_acre']); ?>/acre</strong></span>
                        </div>
                        <div class="detail">
                            <i class="fas fa-money-bill-wave"></i>
                            <span>Expected Profit: <strong>₹<?php echo number_format($rec['totalProfit']); ?></strong></span>
                        </div>
                        <div class="detail">
                            <i class="fas fa-percent"></i>
                            <span>ROI: <strong><?php echo round($rec['roi']); ?>%</strong></span>
                        </div>
                    </div>
                    
                    <div class="growing-tips">
                        <h4><i class="fas fa-seedling"></i> Growing Tips</h4>
                        <p><?php echo $crop['growing_tips']; ?></p>
                    </div>
                    
                    <div class="growing-tips" style="margin-top: 0.5rem; background: rgba(82,183,136,0.05);">
                        <h4><i class="fas fa-flask"></i> Fertilizer Requirement</h4>
                        <p><?php echo $crop['fertilizer_requirement']; ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php elseif (isset($_POST['recommend'])): ?>
        <div class="form-card" style="text-align: center;">
            <i class="fas fa-sad-tear" style="font-size: 3rem; color: #52b788;"></i>
            <p style="margin-top: 1rem;">No crops match your criteria. Try adjusting your budget or water availability.</p>
        </div>
    <?php endif; ?>
</div>

<script>
console.log('Crop Recommendation System Loaded');
</script>

</body>
</html>