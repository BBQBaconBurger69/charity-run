<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Session Debug</title>
    <style>
        body { font-family: monospace; padding: 20px; background: #f5f5f5; }
        .box { background: white; padding: 20px; margin: 10px 0; border-radius: 5px; }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>
    <h1>Session Debug Information</h1>
    
    <div class="box">
        <h2>Session ID:</h2>
        <p><?php echo session_id(); ?></p>
    </div>
    
    <div class="box">
        <h2>User ID Status:</h2>
        <?php if (isset($_SESSION['user_id'])): ?>
            <p class="success">✓ User ID is SET: <?php echo $_SESSION['user_id']; ?></p>
        <?php else: ?>
            <p class="error">✗ User ID is NOT SET</p>
        <?php endif; ?>
    </div>
    
    <div class="box">
        <h2>All Session Data:</h2>
        <pre><?php print_r($_SESSION); ?></pre>
    </div>
    
    <div class="box">
        <h2>Session Save Path:</h2>
        <p><?php echo session_save_path(); ?></p>
    </div>
    
    <div class="box">
        <h2>Cookie Parameters:</h2>
        <pre><?php print_r(session_get_cookie_params()); ?></pre>
    </div>
</body>
</html>