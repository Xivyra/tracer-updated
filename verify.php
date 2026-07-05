<?php
include 'db.php'; // Includes the verification logic

$status_script = "";

// Check if the verification button from db.php was triggered
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'invalid') {
        $status_script = "Swal.fire('Error', 'Invalid OTP code. Please try again.', 'error');";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify OTP | Alumni Tracer</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; display: flex; justify-content: center; padding: 40px; }
        .card { background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 350px; text-align: center; }
        input { width: 100%; padding: 10px; margin: 15px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; text-align: center; font-size: 20px; letter-spacing: 5px; }
        button { width: 100%; padding: 10px; background: #3498db; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Enter OTP</h2>
        <p>Sent to: <?php echo htmlspecialchars($_GET['email']); ?></p>
        <form method="post" action="db.php?email=<?php echo urlencode($_GET['email']); ?>">
            <input type="text" name="otp" placeholder="000000" maxlength="6" required>
            <button type="submit" name="verify_btn">Verify Account</button>
        </form>
    </div>
    <script><?php echo $status_script; ?></script>
</body>
</html>