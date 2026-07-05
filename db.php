<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "alumni_system";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/**
 * OTP VERIFICATION LOGIC
 * This handles the verification request from verify.php
 */
if (isset($_POST['verify_btn'])) {
    $user_otp = mysqli_real_escape_string($conn, $_POST['otp']);
    $email = mysqli_real_escape_string($conn, $_GET['email']);

    // Fetch the stored OTP for this email 
    $stmt = $conn->prepare("SELECT otp_code FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    if ($result && $result['otp_code'] === $user_otp) {
        // Mark user as verified and clear the OTP 
        $update = $conn->prepare("UPDATE users SET is_verified = 1, otp_code = NULL WHERE email = ?");
        $update->bind_param("s", $email);
        
        if ($update->execute()) {
            // We use a query parameter for SweetAlert to catch on the frontend
            header("Location: login.php?verified=success");
            exit();
        }
    } else {
        // Redirect back with an error status
        header("Location: verify.php?email=$email&error=invalid");
        exit();
    }
}
?>