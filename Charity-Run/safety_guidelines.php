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
    <title>Safety Guidelines</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            min-height: 100vh;
            padding: 30px 20px;
        }
        
        .container {
            max-width: 850px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        
        .header {
            background: linear-gradient(135deg, #ff6b6b 0%, #c92a2a 100%);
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
        
        .intro {
            background: #fff5f5;
            border-left: 4px solid #fc8181;
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 5px;
        }
        
        .intro p {
            color: #742a2a;
            line-height: 1.7;
            font-size: 15px;
        }
        
        .guideline-item {
            background: #f7fafc;
            padding: 22px;
            margin-bottom: 18px;
            border-radius: 10px;
            border-left: 4px solid #4299e1;
            transition: all 0.3s;
        }
        
        .guideline-item:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .guideline-item h3 {
            color: #2d3748;
            font-size: 18px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .guideline-item h3 .icon {
            font-size: 24px;
        }
        
        .guideline-item p {
            color: #4a5568;
            line-height: 1.7;
            font-size: 15px;
        }
        
        .emergency-box {
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            padding: 25px;
            border-radius: 10px;
            margin: 30px 0;
            text-align: center;
        }
        
        .emergency-box h2 {
            color: #c05621;
            margin-bottom: 15px;
            font-size: 22px;
        }
        
        .emergency-box p {
            color: #744210;
            font-size: 16px;
            line-height: 1.7;
        }
        
        .emergency-box .phone {
            font-size: 28px;
            font-weight: bold;
            color: #c05621;
            margin: 15px 0;
            display: block;
        }
        
        .section-title {
            color: #2d3748;
            font-size: 24px;
            margin: 35px 0 20px 0;
            padding-bottom: 10px;
            border-bottom: 2px solid #e2e8f0;
        }
        
        .buttons {
            display: flex;
            gap: 15px;
            margin-top: 35px;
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
            <h1>🛡️ Safety Guidelines</h1>
            <p>Your safety is our priority</p>
        </div>
        
        <div class="content">
            <div class="intro">
                <p>
                    <strong>Welcome to Charity Run 2025!</strong><br>
                    Please read these safety guidelines carefully before race day. 
                    Following these guidelines will ensure a safe and enjoyable experience for everyone. 
                    Your cooperation is essential for a successful event.
                </p>
            </div>
            
            <h2 class="section-title">Essential Safety Guidelines</h2>
            
            <div class="guideline-item">
                <h3><span class="icon">💧</span> Hydrate Well</h3>
                <p>
                    Drink plenty of water before, during, and after the run. Stay hydrated the night before 
                    and morning of the race. Water stations will be available along the route every 2-3km. 
                    Avoid alcohol and excessive caffeine before the race.
                </p>
            </div>
            
            <div class="guideline-item">
                <h3><span class="icon">🏃</span> Warm Up & Cool Down</h3>
                <p>
                    Stretch properly before starting to prevent injuries. Spend at least 10-15 minutes warming 
                    up your muscles with light jogging and dynamic stretches. After finishing, cool down with 
                    walking and static stretches to help your body recover.
                </p>
            </div>
            
            <div class="guideline-item">
                <h3><span class="icon">🛣️</span> Follow the Route</h3>
                <p>
                    Stay on the designated running path at all times. Do not take shortcuts or deviate from 
                    the marked route. Follow the directional signs and instructions from course marshals. 
                    The route has been planned for your safety.
                </p>
            </div>
            
            <div class="guideline-item">
                <h3><span class="icon">🏷️</span> Wear Your Bib</h3>
                <p>
                    Ensure your race bib is visible on the front of your shirt at all times. Do not fold, 
                    cut, or alter your bib number. This is essential for timing, identification, and emergency 
                    response. Pin it securely with all four corners attached.
                </p>
            </div>
            
            <div class="guideline-item">
                <h3><span class="icon">📢</span> Listen to Announcements</h3>
                <p>
                    Follow instructions from race officials, volunteers, and marshals. Pay attention to 
                    pre-race briefings and announcements. If officials ask you to stop or move, comply 
                    immediately for your safety and others.
                </p>
            </div>
            
            <div class="guideline-item">
                <h3><span class="icon">🤝</span> No Pushing or Rough Play</h3>
                <p>
                    Be respectful of other runners and maintain safe spacing. Avoid sudden stops or direction 
                    changes without looking around. If you need to stop, move to the side of the route. 
                    Pass other runners safely on the left while saying "On your left."
                </p>
            </div>
            
            <div class="guideline-item">
                <h3><span class="icon">🩺</span> Seek Help if Needed</h3>
                <p>
                    Approach the nearest marshal or first aid station if you feel unwell, dizzy, or experience 
                    chest pain, severe breathing difficulty, or unusual symptoms. Medical staff will be stationed 
                    throughout the course. Never hesitate to ask for help - it's better to be safe.
                </p>
            </div>
            
            <div class="guideline-item">
                <h3><span class="icon">👟</span> Wear Proper Running Gear</h3>
                <p>
                    Use comfortable, broken-in running shoes. Avoid new or untested apparel that might cause 
                    chafing or discomfort. Dress appropriately for the weather - wear light, breathable fabrics. 
                    Apply sunscreen and wear a hat or visor for sun protection.
                </p>
            </div>
            
            <div class="guideline-item">
                <h3><span class="icon">👀</span> Stay Alert</h3>
                <p>
                    Watch out for uneven surfaces, potholes, or obstacles along the route. Be aware of your 
                    surroundings at all times. If using headphones, keep the volume low enough to hear 
                    instructions and traffic. Stay focused and avoid distractions.
                </p>
            </div>
            
            <div class="emergency-box">
                <h2>🚨 Emergency Contact</h2>
                <p>In case of emergency, contact:</p>
                <span class="phone">📞 999 (Emergency Services)</span>
                <p style="margin-top: 10px;">Event Medical Team will also be on standby throughout the course</p>
            </div>
            
            <div class="buttons">
                <button class="btn btn-print" onclick="window.print()">🖨️ Print Guidelines</button>
                <button class="btn btn-back" onclick="window.location.href='mainpage.html'">← Back to Dashboard</button>
            </div>
        </div>
    </div>
</body>
</html>