<?php
// Database connection
$host = "localhost";
$dbname = "charity_run";
$user = "root";
$pass = "";

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];

$query = "SELECT u.name, u.email, e.event_id, e.district, e.date, e.time, e.race_category, 
          e.tshirt_size, e.bib_number, e.location 
          FROM user u 
          LEFT JOIN event e ON u.id = e.user_id 
          WHERE u.id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data || !$data['event_id']) {
    echo "<script>alert('No registration found. Please register for an event first.'); window.location.href='mainpage.html';</script>";
    exit();
}

$qr_data = "NAME:" . $data['name'] . "|BIB:" . $data['bib_number'] . "|CATEGORY:" . $data['race_category'];
$qr_code_url = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($qr_data);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>E-Ticket</title>
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; font-family: Arial; }
        .ticket { max-width: 600px; margin: 0 auto; background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.2); }
        .header { background: linear-gradient(135deg, #4299e1 0%, #667eea 100%); color: white; padding: 30px; text-align: center; }
        .body { padding: 35px; }
        .info { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #e2e8f0; }
        .label { font-weight: 600; color: #4a5568; }
        .qr { text-align: center; padding: 30px; background: #f7fafc; border-radius: 10px; margin: 25px 0; }
        .bib { text-align: center; padding: 25px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; border-radius: 10px; margin: 25px 0; }
        .bib .number { font-size: 52px; font-weight: bold; }
        .btn { padding: 14px 30px; border: none; border-radius: 8px; font-size: 15px; font-weight: 600; cursor: pointer; margin: 10px 5px; }
        .btn-print { background: #4299e1; color: white; }
        .btn-back { background: #e2e8f0; color: #4a5568; }
        .btn:hover { opacity: 0.9; }
        @media print {
            .btn { display: none; }
        }
    </style>
</head>
<body>
    <div class="ticket">
        <div class="header">
            <h1>🏃 Charity Run 2025</h1>
            <p>Official E-Ticket</p>
        </div>
        <div class="body">
            <div class="info"><span class="label">Name:</span><span><?php echo htmlspecialchars($data['name']); ?></span></div>
            <div class="info"><span class="label">Email:</span><span><?php echo htmlspecialchars($data['email']); ?></span></div>
            <div class="info"><span class="label">Category:</span><span><?php echo htmlspecialchars($data['race_category']); ?></span></div>
            <div class="info"><span class="label">District:</span><span><?php echo htmlspecialchars($data['district']); ?></span></div>
            <div class="info"><span class="label">Location:</span><span><?php echo htmlspecialchars($data['location']); ?></span></div>
            <div class="info"><span class="label">Date:</span><span><?php echo date('F d, Y', strtotime($data['date'])); ?></span></div>
            <div class="info"><span class="label">Time:</span><span><?php echo htmlspecialchars($data['time']); ?></span></div>
            <div class="info"><span class="label">T-Shirt Size:</span><span><?php echo htmlspecialchars($data['tshirt_size']); ?></span></div>
            
            <div class="bib">
                <h2>Your Bib Number</h2>
                <div class="number"><?php echo htmlspecialchars($data['bib_number']); ?></div>
            </div>
            
            <div class="qr">
                <img src="<?php echo $qr_code_url; ?>" alt="QR Code">
                <p style="margin-top: 15px; color: #4a5568;">Show this QR code at registration</p>
            </div>
            
            <div style="text-align: center;">
                <button class="btn btn-print" onclick="window.print()">🖨️ Print Ticket</button>
                <button class="btn btn-back" onclick="window.location.href='mainpage.html'">← Back to Dashboard</button>
            </div>
        </div>
    </div>
</body>
</html>