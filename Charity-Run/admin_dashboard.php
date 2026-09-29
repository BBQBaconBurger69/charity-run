<?php
$mysqli = new mysqli("localhost", "root", "", "charity_run");

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$action = $_GET['action'] ?? 'metrics';

if ($action === 'metrics') {
    // Total funds
    $funds = $mysqli->query("SELECT SUM(donation_amount) as total FROM donation")->fetch_assoc()['total'] ?? 0;

    // Registrants
    $registrants = $mysqli->query("SELECT COUNT(*) as cnt FROM event")->fetch_assoc()['cnt'];

    // Average donation
    $avgDonation = $mysqli->query("SELECT AVG(donation_amount) as avg FROM donation")->fetch_assoc()['avg'] ?? 0;

    // Funds over time
    $fundsData = $mysqli->query("SELECT DATE(registration_date) as d, SUM(registration_fee_amount) as total FROM event GROUP BY DATE(registration_date)");
    $fundsTimeline = ["labels"=>[], "values"=>[]];
    while ($row = $fundsData->fetch_assoc()) {
        $fundsTimeline["labels"][] = $row['d'];
        $fundsTimeline["values"][] = $row['total'];
    }

    // Registrations over time
    $regData = $mysqli->query("SELECT DATE(registration_date) as d, COUNT(*) as total FROM event GROUP BY DATE(registration_date)");
    $regTimeline = ["labels"=>[], "values"=>[]];
    while ($row = $regData->fetch_assoc()) {
        $regTimeline["labels"][] = $row['d'];
        $regTimeline["values"][] = $row['total'];
    }

    // Recent activity
    $activity = [];
    $res1 = $mysqli->query("SELECT name, registration_date FROM user JOIN event ON user.id = event.user_id ORDER BY registration_date DESC LIMIT 5");
    while ($row = $res1->fetch_assoc()) {
        $activity[] = $row['name'] . " registered on " . $row['registration_date'];
    }
    $res2 = $mysqli->query("SELECT name, donation_amount FROM user JOIN donation ON user.id = donation.user_donation_id ORDER BY donation_id DESC LIMIT 5");
    while ($row = $res2->fetch_assoc()) {
        $activity[] = "Donation of $" . $row['donation_amount'] . " made by " . $row['name'];
    }

    echo json_encode([
        "totalFunds" => $funds,
        "totalRegistrants" => $registrants,
        "avgDonation" => number_format($avgDonation, 2),
        "fundsTimeline" => $fundsTimeline,
        "regTimeline" => $regTimeline,
        "activity" => $activity
    ]);
}

elseif ($action === 'participate') {
    $res = $mysqli->query("SELECT e.*, u.name FROM event e JOIN user u ON e.user_id = u.id");
    echo "<table><tr><th>Name</th><th>District</th><th>Date</th><th>Time</th><th>Race</th><th>T-Shirt</th><th>Bib</th><th>Status</th><th>Fee</th><th>Reg Date</th><th>Location</th></tr>";
    while ($row = $res->fetch_assoc()) {
        echo "<tr>
          <td>{$row['name']}</td>
          <td>{$row['district']}</td>
          <td>{$row['date']}</td>
          <td>{$row['time']}</td>
          <td>{$row['race_category']}</td>
          <td>{$row['tshirt_size']}</td>
          <td>{$row['bib_number']}</td>
          <td>{$row['registration_fee_status']}</td>
          <td>{$row['registration_fee_amount']}</td>
          <td>{$row['registration_date']}</td>
          <td>{$row['location']}</td>
        </tr>";
    }
    echo "</table>";
}

elseif ($action === 'fund') {
    $res = $mysqli->query("SELECT d.*, u.name FROM donation d JOIN user u ON d.user_donation_id = u.id");
    echo "<table><tr><th>Name</th><th>Donation</th><th>Status</th></tr>";
    while ($row = $res->fetch_assoc()) {
        echo "<tr>
          <td>{$row['name']}</td>
          <td>{$row['donation_amount']}</td>
          <td>{$row['payment_status']}</td>
        </tr>";
    }
    echo "</table>";
}

elseif ($action === 'orders') {
    $res = $mysqli->query("SELECT * FROM merchandise");
    
    echo "<table>
        <tr>
            <th>ID</th>
            <th>Item</th>
            <th>Quantity</th>
            <th>Price</th>
        </tr>";
    
    while ($row = $res->fetch_assoc()) {
        echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['item']}</td>
            <td>{$row['quantity']}</td>
            <td>\${$row['price']}</td>
            
        </tr>";
    }
    echo "</table>";
}
?>
