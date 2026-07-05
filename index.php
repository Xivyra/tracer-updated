<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumni Tracer Management System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            line-height: 1.6;
            color: #333;
            background-color: #f4f7f6;
        }

        /* Navigation Bar - Matching the Reference Image */
        nav {
            background-color: transparent; /* Transparent to show the background image */
            height: 90px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 8%;
            position: absolute; /* Overlays the nav on the hero section */
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        .logo {
            color: white;
            font-size: 26px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .nav-links {
            display: flex;
            list-style: none;
            align-items: center;
        }

        .nav-links li {
            margin: 0 15px;
        }

        .nav-links a {
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            font-size: 16px;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: white;
        }

        /* Register Link - Clean and Minimal */
        .register-link {
            font-weight: 500;
        }

        /* Login Button - Outlined Style from Reference */
        .login-btn {
            border: 1px solid white;
            color: white !important;
            padding: 8px 25px;
            border-radius: 8px;
            transition: all 0.3s ease !important;
        }

        .login-btn:hover {
            background-color: white !important;
            color: #1a252f !important;
        }
        .register-btn {
            border: 1px solid white;
            color: white !important;
            padding: 8px 25px;
            border-radius: 8px;
            transition: all 0.3s ease !important;
        }

        .register-btn:hover {
            background-color: white !important;
            color: #1a252f !important;
        }

        /* Hero Section - Matching the Forest Theme */
        .hero {
            height: 100vh;
            /* Using a high-quality dark forest image similar to your reference */
            background: linear-gradient(rgba(26, 37, 47, 0.4), rgba(26, 37, 47, 0.6)), 
                        url('qt.jpg') no-repeat center center/cover;
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
            padding: 0 20px;
        }

        .hero h1 { 
            font-size: 3.5rem; 
            margin-bottom: 20px; 
            text-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }

        .hero p { 
            font-size: 1.3rem; 
            max-width: 700px; 
            margin-bottom: 40px; 
            color: rgba(255, 255, 255, 0.9);
        }

        .btn-main {
            color: white;
            text-decoration: none;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 15px 40px;
            border-radius: 10px;
            font-weight: bold;
            font-size: 18px;
            transition: all 0.3s;
        }
        .logo-container {
            display: flex;
            align-items: center;
            gap: 15px;
            text-decoration: none;
        }

        .logo-circle {
            width: 60px;
            height: 60px;
            background-color: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            border: 2px solid rgba(255, 255, 255, 0.5);
            transition: transform 0.3s ease;
        }

        .logo-circle img {
            width: 80%; /* Adjust based on your image shape */
            height: auto;
        }

        .logo-text {
            color: white;
            font-size: 20px;
            font-weight: bold;
            line-height: 1.2;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .logo-container:hover .logo-circle {
            transform: scale(1.1);
        }
        .btn-main:hover {
            background: white;
            color: #1a252f;
            transform: translateY(-3px);
        }

        .container { padding: 100px 10%; text-align: center; }
        #about { background: white; }
        #contact { background: #f8f9fa; }
        footer { background: #1a252f; color: white; text-align: center; padding: 40px 0; }
    </style>
</head>
<body>

   <nav>
        <a href="index.php" class="logo-container">
            <div class="logo-circle">
                <!-- Replace 'logo-icon.png' with your actual image path -->
                <img src="logo.jpg" alt="Alumni Logo">
            </div>
            <div class="logo-text">
                Alumni Tracer
            </div>
        </a>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#contact">Services</a></li>
            <li><a href="#contact">Contact</a></li>
            <li><a href="login.php" class="login-btn">Login</a></li>
        </ul>
    </nav>
    

    <section class="hero">
        <h1>Welcome to Graystone Institute of the Philippines</h1>
        <p>A modern Alumni Tracer Management System designed to bridge the institution and its graduates for life.</p>
        <a href="register.php" class="btn-main">Join the Network</a>
    </section>

    <section id="about" class="container">
        <h2>About the Project</h2>
        <p>This system tracks the career progress of graduates to foster growth and institution-wide development.</p>
    </section>

    <section id="contact" class="container">
        <h2>Contact Us</h2>
        <p>Reach out to the alumni relations office for more information.</p>
    </section>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Alumni Tracer Management System. All Rights Reserved.</p>
    </footer>

</body>
</html>