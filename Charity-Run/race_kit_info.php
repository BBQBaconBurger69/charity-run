<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Race Kit Information</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 30px 20px;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        
        .header {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 35px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }
        
        .header p {
            font-size: 16px;
            opacity: 0.95;
        }
        
        .content {
            padding: 40px;
        }
        
        .section {
            margin-bottom: 35px;
        }
        
        .section h2 {
            color: #2d3748;
            font-size: 22px;
            margin-bottom: 18px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e2e8f0;
        }
        
        .kit-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 25px;
        }

        .kit-grid .kit-item:last-child {
            grid-column: 2 / 3; /* This centers the last item */
        }
        
        .kit-item {
            background: #f7fafc;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            border: 2px solid #e2e8f0;
            transition: all 0.3s;
        }
        
        .kit-item:hover {
            border-color: #4299e1;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(66, 153, 225, 0.2);
        }
        
        .kit-item .icon {
            font-size: 40px;
            margin-bottom: 12px;
        }
        
        .kit-item h3 {
            color: #2d3748;
            font-size: 16px;
            margin-bottom: 8px;
        }
        
        .kit-item p {
            color: #718096;
            font-size: 13px;
            line-height: 1.5;
        }
        
        .info-box {
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
        }
        
        .info-box h3 {
            color: #c05621;
            margin-bottom: 12px;
            font-size: 18px;
        }
        
        .info-box p {
            color: #744210;
            line-height: 1.7;
        }
        
        .collection-info {
            background: #ebf8ff;
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid #4299e1;
        }
        
        .collection-info h3 {
            color: #2c5282;
            margin-bottom: 15px;
        }
        
        .collection-info ul {
            list-style: none;
            padding-left: 0;
        }
        
        .collection-info li {
            color: #2d3748;
            padding: 8px 0;
            padding-left: 25px;
            position: relative;
        }
        
        .collection-info li:before {
            content: "✓";
            position: absolute;
            left: 0;
            color: #4299e1;
            font-weight: bold;
        }
        
        .buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        
        .btn {
            flex: 1;
            padding: 14px;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .btn-print {
            background: #4299e1;
            color: white;
        }
        
        .btn-back {
            background: #e2e8f0;
            color: #4a5568;
        }
        
        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .buttons {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎽 Race Kit Information</h1>
            <p>Everything you need for race day</p>
        </div>
        
        <div class="content">
            <div class="section">
                <h2>What's Included in Your Race Kit</h2>
                
                <div class="kit-grid">
                    <div class="kit-item">
                        <div class="icon">👕</div>
                        <h3>Bright Coloured T-Shirt</h3>
                        <p>Official event shirt in your registered size</p>
                    </div>
                    
                    <div class="kit-item">
                        <div class="icon">🏷️</div>
                        <h3>Race Bib with Number</h3>
                        <p>Your unique participant number</p>
                    </div>
                    
                    <div class="kit-item">
                        <div class="icon">📌</div>
                        <h3>Safety Pins</h3>
                        <p>To attach your bib securely</p>
                    </div>
                    
                    <div class="kit-item">
                        <div class="icon">🏅</div>
                        <h3>Finisher Medal</h3>
                        <p>Awarded to all finishers</p>
                    </div>
                    
                    <div class="kit-item">
                        <div class="icon">⌚</div>
                        <h3>Event Wristband</h3>
                        <p>Your access pass to event areas</p>
                    </div>
                    
                    <div class="kit-item">
                        <div class="icon">💧</div>
                        <h3>Reusable Water Bottle</h3>
                        <p>Stay hydrated during the race</p>
                    </div>
                    
                    <div class="kit-item">
                        <div class="icon">🍫</div>
                        <h3>Energy Snack Pack</h3>
                        <p>Boost your energy before the race</p>
                    </div>
                </div>
            </div>
            
            <div class="section">
                <div class="collection-info">
                    <h3>📦 Kit Collection Details</h3>
                    <ul>
                        <li>Collect your race kit 2 days before the event</li>
                        <li>Bring your e-ticket and valid ID for verification</li>
                        <li>Collection hours: 9:00 AM - 6:00 PM</li>
                        <li>Location: Same venue as race day</li>
                        <li>Someone can collect on your behalf with authorization letter</li>
                    </ul>
                </div>
            </div>
            
            <div class="section">
                <div class="info-box">
                    <h3>⚠️ Important Notes</h3>
                    <p>
                        Please inspect your race kit immediately upon collection. 
                        If there are any issues with your items (wrong size, damaged items, etc.), 
                        please inform the staff at the collection counter right away. 
                        No exchanges will be made on race day.
                    </p>
                </div>
            </div>
            
            <div class="buttons">
                <button class="btn btn-print" onclick="window.print()">🖨️ Print This Page</button>
                <button class="btn btn-back" onclick="window.location.href='mainpage.html'">← Back to Dashboard</button>
            </div>
        </div>
    </div>
</body>
</html>