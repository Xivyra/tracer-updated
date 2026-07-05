<?php
    // Make includes work from any folder (root or subfolder)
    $root_path = dirname(__DIR__); // goes up one level if login.php is inside a subfolder
    if (!file_exists($root_path . '/db.php')) {
        $root_path = __DIR__; // fallback to current folder if in root
    }
    include $root_path . '/db.php';
    
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    require $root_path . '/PHPMailer/PHPMailer-master/src/Exception.php';
    require $root_path . '/PHPMailer/PHPMailer-master/src/PHPMailer.php';
    require $root_path . '/PHPMailer/PHPMailer-master/src/SMTP.php';

    $swal_script  = "";
    $default_panel = "login";

    // ── REGISTER ──────────────────────────────────────────────────────────────
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] === 'register') {
        $default_panel = "register";

        $fname    = mysqli_real_escape_string($conn, $_POST['first_name']);
        $lname    = mysqli_real_escape_string($conn, $_POST['last_name']);
        $mname    = !empty($_POST['middle_name']) ? mysqli_real_escape_string($conn, $_POST['middle_name']) : "N/A";
        $email    = $_POST['email'];
        $password         = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        $civil_status     = $_POST['civil_status'];
        $contact          = $_POST['contact_number'];
        $otp              = rand(100000, 999999);

        if ($password !== $confirm_password) {
            $swal_script = "Swal.fire('Error','Passwords do not match!','error');";
        } elseif (strlen($contact) !== 11 || !ctype_digit($contact)) {
            $swal_script = "Swal.fire('Error','Contact number must be exactly 11 digits!','error');";
        } else {
            $pass_hash  = password_hash($password, PASSWORD_DEFAULT);
            $checkEmail = $conn->prepare("SELECT email FROM users WHERE email = ?");
            $checkEmail->bind_param("s", $email);
            $checkEmail->execute();

            if ($checkEmail->get_result()->num_rows > 0) {
                $swal_script = "Swal.fire('Error','Email already registered!','error');";
            } else {
                $full_name = $fname . " " . $lname;
                $role      = "user";
                $is_verified = 0;
                $stmt      = $conn->prepare("INSERT INTO users (username,first_name,last_name,middle_name,email,password,role,civil_status,contact_number,otp_code,is_verified) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
                $stmt->bind_param("ssssssssssi", $full_name, $fname, $lname, $mname, $email, $pass_hash, $role, $civil_status, $contact, $otp, $is_verified);

                if ($stmt->execute()) {
                    $mail = new PHPMailer(true);
                    try {
                        $mail->isSMTP();
                        $mail->Host       = 'smtp.gmail.com';
                        $mail->SMTPAuth   = true;
                        $mail->Username   = 'mariaangelaliwagon.gip@gmail.com';
                        $mail->Password   = 'bmxj cbiu mlir kxxt';
                        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                        $mail->Port       = 587;
                        $mail->setFrom('mariaangelaliwagon.gip@gmail.com', 'Alumni System');
                        $mail->addAddress($email);
                        $mail->isHTML(true);
                        $mail->Subject = 'Verify Your Account';
                        $mail->Body    = "Hello $fname, your OTP is: <b>$otp</b>";
                        $mail->send();
                        $swal_script = "Swal.fire('Success','OTP sent to $email','success').then(()=>{ window.location='verify.php?email=$email'; });";
                    } catch (Exception $e) {
                        $swal_script = "Swal.fire('Mail Error','OTP could not be sent.','error');";
                    }
                } else {
                    $swal_script = "Swal.fire('Error','Registration failed.','error');";
                }
            }
        }
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] === 'login') {
        $email    = $_POST['email'];
        $password = $_POST['password'];
        $stmt     = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // 1. Check if the user is an admin
            if (isset($user['role']) && $user['role'] === 'admin') {
                $swal_script = "Swal.fire({
                    title: 'Access Denied',
                    text: 'Administrators cannot log in through the user portal.',
                    icon: 'error'
                });";
            } 
            // 2. Proceed with standard user login if not an admin
            elseif (password_verify($password, $user['password'])) {
                // Check verification
                $verified = true;
                if (array_key_exists('is_verified', $user) && $user['is_verified'] == 0) {
                    $verified = false;
                    $swal_script = "Swal.fire('Verification Required','Please verify your email address before logging in.','warning');";
                }
                
                if ($verified) {
                    session_start();
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['email'] = $user['email'];
                    
                    // Redirect to dashboard inside userKo/ folder
                    $swal_script = "Swal.fire({
                        title: 'Welcome Back!',
                        text: 'Login successful. Redirecting...',
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location = 'userKo/user_dashboard.php';
                    });";
                }
            } else {
                $swal_script = "Swal.fire('Login Failed','Invalid email or password.','error');";
            }
        } else {
            $swal_script = "Swal.fire('Login Failed','Invalid email or password.','error');";
        }
    }
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumni Tracer System — Auth</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
    /* (your existing CSS stays exactly the same) */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root { --ink: #0f1623; --ink-soft: #3b4460; --muted: #8a93a8; --accent: #4f72ff; --accent-2: #7b5ef8; --surface: #ffffff; --field: #f3f5fb; --border: #e4e8f5; --glow: rgba(79,114,255,.22); --r: 28px; }
    body { font-family: 'Poppins', sans-serif; background: #eef1fb; min-height: 100vh; display: flex; align-items: center; justify-content: center; overflow: hidden; }
    .orb { position: fixed; border-radius: 50%; filter: blur(100px); pointer-events: none; z-index: 0; animation: drift 12s ease-in-out infinite alternate; }
    .orb-1 { width: 500px; height: 500px; background: rgba(79,114,255,.18); top: -150px; left: -180px; }
    .orb-2 { width: 350px; height: 350px; background: rgba(123,94,248,.16); bottom: -120px; right: -100px; }
    .orb-3 { width: 200px; height: 200px; background: rgba(99,179,237,.14); top: 40%; left: 55%; }
    @keyframes drift { 0% { transform: translate(0,0) scale(1); } 100% { transform: translate(30px,20px) scale(1.08); } }
    .container { background-color: var(--surface); border-radius: var(--r); box-shadow: 0 30px 80px rgba(15,22,35,.12), 0 2px 0 rgba(255,255,255,.9) inset; position: relative; overflow: hidden; width: min(900px,96vw); height: 560px; z-index: 1; }
    .back-home-btn { position: absolute; top: 20px; left: 20px; z-index: 200; background: rgba(255,255,255,0.85); backdrop-filter: blur(8px); padding: 8px 18px; border-radius: 40px; text-decoration: none; font-size: 0.85rem; font-weight: 500; color: var(--accent); border: 1px solid rgba(79,114,255,0.3); transition: all 0.2s ease; display: inline-flex; align-items: center; gap: 6px; }
    .back-home-btn:hover { background: white; transform: translateY(-1px); box-shadow: 0 6px 14px rgba(79,114,255,0.15); border-color: var(--accent); color: var(--accent-2); }
    .form-container { position: absolute; top: 0; height: 100%; transition: all 0.6s cubic-bezier(0.23,1,0.32,1); padding: 40px 52px; overflow-y: auto; display: flex; flex-direction: column; justify-content: center; align-items: center; }
    .sign-in-container { left: 50%; width: 50%; z-index: 2; opacity: 1; }
    .sign-up-container { left: 0; width: 50%; opacity: 0; z-index: 1; }
    .container.right-panel-active .sign-in-container { transform: translateX(100%); opacity: 0; }
    .container.right-panel-active .sign-up-container { transform: translateX(0); opacity: 1; z-index: 5; }
    .overlay-container { position: absolute; top: 0; left: 0; width: 50%; height: 100%; overflow: hidden; transition: transform 0.6s cubic-bezier(0.23,1,0.32,1), border-radius 0.6s ease-in-out; z-index: 100; border-radius: 0 100px 100px 0; }
    .container.right-panel-active .overlay-container { transform: translateX(100%); border-radius: 100px 0 0 100px; }
    .overlay { background: linear-gradient(145deg, var(--accent) 0%, var(--accent-2) 100%); position: relative; left: -100%; height: 100%; width: 200%; transform: translateX(0); transition: transform 0.6s cubic-bezier(0.23,1,0.32,1); color: #fff; }
    .container.right-panel-active .overlay { transform: translateX(50%); }
    .overlay-panel { position: absolute; display: flex; align-items: center; justify-content: center; flex-direction: column; text-align: center; top: 0; height: 100%; width: 50%; transform: translateX(0); transition: transform 0.6s cubic-bezier(0.23,1,0.32,1); padding: 0 40px; }
    .overlay-left { transform: translateX(-20%); }
    .container.right-panel-active .overlay-left { transform: translateX(0); }
    .overlay-right { right: 0; transform: translateX(0); }
    .container.right-panel-active .overlay-right { transform: translateX(20%); }
    .overlay-panel .circle-icon { width: 200px; height: 200px; background: rgba(255,255,255,0.2); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 20px; backdrop-filter: blur(4px); border: 2px solid rgba(255,255,255,0.5); transition: transform 0.3s ease; }
    .overlay-panel .circle-icon img { width: 200px; height: 200px; object-fit: cover; border-radius: 50%; }
    .overlay-panel h2 { font-family: 'Poppins', sans-serif; font-weight: 600; font-size: 2rem; margin-bottom: 10px; }
    .overlay-panel p { font-size: .85rem; opacity: .9; margin-bottom: 30px; }
    .ghost-btn { padding: 10px 32px; border: 2px solid rgba(255,255,255,.7); background: transparent; color: #fff; border-radius: 50px; font-weight: 600; cursor: pointer; transition: all .25s; }
    .ghost-btn:hover { background: #fff; color: var(--accent); border-color: #fff; transform: translateY(-2px); }
    form { width: 100%; max-width: 320px; }
    .form-container h3 { font-weight: 600; font-size: 1.8rem; color: var(--ink); margin-bottom: 20px; text-align: center; }
    .field { position: relative; width: 100%; margin-bottom: 12px; }
    .field-row { display: flex; gap: 10px; }
    input, select { width: 100%; padding: 12px 16px; background: var(--field); border: 2px solid transparent; border-radius: 12px; font-size: .875rem; font-family: 'Poppins', sans-serif; color: var(--ink); outline: none; transition: all .25s; }
    input:focus, select:focus { border-color: var(--accent); background: #fff; box-shadow: 0 0 0 4px var(--glow); transform: translateY(-1px); }
    .forgot { display: block; text-align: right; font-size: .76rem; color: var(--muted); text-decoration: none; margin-bottom: 14px; }
    .forgot:hover { color: var(--accent); }
    .submit-btn { width: 100%; padding: 13px; background: linear-gradient(135deg, var(--accent) 0%, var(--accent-2) 100%); color: #fff; border: none; border-radius: 12px; font-weight: 600; cursor: pointer; box-shadow: 0 8px 24px var(--glow); transition: all .2s; }
    .submit-btn:hover { transform: translateY(-2px); box-shadow: 0 14px 32px var(--glow); filter: brightness(1.06); }
    @media (max-width: 768px) { /* same responsive rules – keep as in original */ }
    </style>
    </head>
    <body>
    <div class="orb orb-1"></div><div class="orb orb-2"></div><div class="orb orb-3"></div>
    <div class="container <?php echo $default_panel === 'register' ? 'right-panel-active' : ''; ?>" id="container">
        <a href="index.php" class="back-home-btn">← Back to Home</a>
        <!-- SIGN UP FORM -->
        <div class="form-container sign-up-container">
            <form method="post">
                <h3>Create Account</h3>
                <input type="hidden" name="action" value="register">
                <div class="field-row">
                    <div class="field"><input type="text" name="first_name" placeholder="First Name" required></div>
                    <div class="field"><input type="text" name="last_name" placeholder="Surname" required></div>
                </div>
                <div class="field"><input type="text" name="middle_name" placeholder="Middle Name (Optional)"></div>
                <div class="field">
                    <select name="civil_status" required onchange="this.classList.add('filled')">
                        <option value="" disabled selected>Civil Status</option>
                        <option value="Single">Single</option>
                        <option value="Married">Married</option>
                        <option value="Widowed">Widowed</option>
                    </select>
                </div>
                <div class="field"><input type="text" name="contact_number" placeholder="Contact Number (11 digits)" pattern="\d{11}" maxlength="11" required></div>
                <div class="field"><input type="email" name="email" placeholder="Gmail Address" required></div>
                <div class="field-row">
                    <div class="field"><input type="password" name="password" placeholder="Password" required></div>
                    <div class="field"><input type="password" name="confirm_password" placeholder="Confirm Password" required></div>
                </div>
                <button type="submit" class="submit-btn" style="margin-top:14px">Sign Up</button>
            </form>
        </div>
        <!-- SIGN IN FORM -->
        <div class="form-container sign-in-container">
            <form method="post">
                <h3>Sign In</h3>
                <input type="hidden" name="action" value="login">
                <div class="field"><input type="email" name="email" placeholder="Email Address" required></div>
                <div class="field"><input type="password" name="password" placeholder="Password" required></div>
                <a href="#" class="forgot">Forgot Password?</a>
                <button type="submit" class="submit-btn">Login</button>
            </form>
        </div>
        <!-- OVERLAY -->
        <div class="overlay-container">
            <div class="overlay">
                <div class="overlay-panel overlay-left">
                    <div class="circle-icon"><img src="logo.jpg" alt="alumni logo"></div>
                    <h2>Welcome Back!</h2>
                    <p>To keep connected with us please login with your personal info</p>
                    <button class="ghost-btn" id="signIn">Sign In</button>
                </div>
                <div class="overlay-panel overlay-right">
                    <div class="circle-icon"><img src="logo.jpg" alt="alumni logo"></div>
                    <h2>Hello, Welcome!</h2>
                    <p>Don't have an account yet? Enter your personal details and start your journey</p>
                    <button class="ghost-btn" id="signUp">Register</button>
                </div>
            </div>
        </div>
    </div>
    <script>
        const signUpButton = document.getElementById('signUp');
        const signInButton = document.getElementById('signIn');
        const container = document.getElementById('container');
        signUpButton.addEventListener('click', () => container.classList.add("right-panel-active"));
        signInButton.addEventListener('click', () => container.classList.remove("right-panel-active"));
    </script>
    <?php if($swal_script): ?>
    <script><?php echo $swal_script; ?></script>
    <?php endif; ?>
    </body>
    </html>