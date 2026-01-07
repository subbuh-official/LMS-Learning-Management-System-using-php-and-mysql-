<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login - Unique Academy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --primary-color: #10b981;
            --primary-dark: #059669;
            --secondary-color: #3b82f6;
            --accent-color: #f59e0b;
            --text-dark: #1f2937;
            --text-light: #6b7280;
            --bg-light: #f8fafc;
            --white: #ffffff;
            --shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        body {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            overflow-x: hidden;
        }

        /* Background Animation */
        .background-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }

        .floating-shape {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            animation: float 20s infinite linear;
        }

        .shape-1 {
            width: 120px;
            height: 120px;
            top: 10%;
            left: 5%;
            animation-duration: 25s;
            background: rgba(16, 185, 129, 0.2);
        }

        .shape-2 {
            width: 80px;
            height: 80px;
            top: 70%;
            left: 90%;
            animation-duration: 30s;
            background: rgba(59, 130, 246, 0.2);
        }

        .shape-3 {
            width: 60px;
            height: 60px;
            top: 20%;
            left: 85%;
            animation-duration: 20s;
            background: rgba(245, 158, 11, 0.2);
        }

        .shape-4 {
            width: 100px;
            height: 100px;
            top: 80%;
            left: 10%;
            animation-duration: 35s;
            background: rgba(139, 92, 246, 0.2);
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px) rotate(0deg) scale(1);
            }
            25% {
                transform: translateY(-20px) rotate(90deg) scale(1.1);
            }
            50% {
                transform: translateY(0px) rotate(180deg) scale(1);
            }
            75% {
                transform: translateY(20px) rotate(270deg) scale(0.9);
            }
        }

        /* Main Container */
        .login-container {
            width: 100%;
            max-width: 420px;
            animation: containerEntrance 0.8s cubic-bezier(0.4, 0, 0.2, 1) forwards;
            opacity: 0;
            transform: translateY(30px) scale(0.95);
        }

        @keyframes containerEntrance {
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* Login Card */
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 40px 35px;
            box-shadow: var(--shadow);
            border: 1px solid rgba(255, 255, 255, 0.3);
            position: relative;
            overflow: hidden;
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color), var(--accent-color));
        }

        /* Header Section */
        .header-section {
            text-align: center;
            margin-bottom: 35px;
            animation: fadeInUp 0.8s ease 0.2s both;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .logo-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 1.5rem;
            animation: bounce 3s infinite;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-8px);
            }
            60% {
                transform: translateY(-4px);
            }
        }

        .logo-text h1 {
            font-size: 1.8rem;
            color: var(--text-dark);
            font-weight: 700;
            margin-bottom: 4px;
        }

        .logo-text p {
            font-size: 0.9rem;
            color: var(--text-light);
            font-weight: 500;
        }

        .welcome-text h2 {
            font-size: 1.5rem;
            color: var(--text-dark);
            margin-bottom: 8px;
            font-weight: 600;
        }

        .welcome-text p {
            color: var(--text-light);
            font-size: 0.95rem;
        }

        /* Login Form */
        .login-form {
            animation: fadeInUp 0.8s ease 0.4s both;
        }

        .form-group {
            margin-bottom: 20px;
            animation: inputSlideIn 0.6s ease both;
        }

        .form-group:nth-child(1) { animation-delay: 0.6s; }
        .form-group:nth-child(2) { animation-delay: 0.8s; }

        @keyframes inputSlideIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .input-wrapper {
            position: relative;
        }

        .input-field {
            width: 100%;
            padding: 16px 50px 16px 45px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 1rem;
            background: var(--white);
            transition: var(--transition);
            outline: none;
            color: var(--text-dark);
        }

        .input-field:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
            transform: translateY(-2px);
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
            transition: var(--transition);
            font-size: 1.1rem;
        }

        .input-field:focus + .input-icon {
            color: var(--primary-color);
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-light);
            cursor: pointer;
            transition: var(--transition);
            padding: 6px;
            border-radius: 6px;
            font-size: 1rem;
        }

        .password-toggle:hover {
            color: var(--primary-color);
            background: rgba(16, 185, 129, 0.1);
        }

        /* Form Options */
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            animation: fadeInUp 0.8s ease 1s both;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .remember-me input {
            display: none;
        }

        .checkmark {
            width: 18px;
            height: 18px;
            border: 2px solid #d1d5db;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .remember-me input:checked + .checkmark {
            background: var(--primary-color);
            border-color: var(--primary-color);
        }

        .remember-me input:checked + .checkmark::after {
            content: '✓';
            color: var(--white);
            font-size: 12px;
            font-weight: bold;
        }

        .remember-me span {
            font-size: 0.9rem;
            color: var(--text-dark);
            font-weight: 500;
        }

        .forgot-password {
            color: var(--secondary-color);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: var(--transition);
        }

        .forgot-password:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        /* Login Button */
        .login-button {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: var(--white);
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            animation: fadeInUp 0.8s ease 1.2s both;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
        }

        .button-icon {
            transition: var(--transition);
        }

        .login-button:hover .button-icon {
            transform: translateX(4px);
        }

        /* Alternative Login Options */
        .alternative-login {
            margin: 25px 0;
            text-align: center;
            position: relative;
            animation: fadeInUp 0.8s ease 1.4s both;
        }

        .alternative-login::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #e5e7eb;
        }

        .alternative-login span {
            background: var(--white);
            padding: 0 15px;
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .social-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 25px;
            animation: fadeInUp 0.8s ease 1.6s both;
        }

        .social-button {
            padding: 12px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            background: var(--white);
            color: var(--text-dark);
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 0.9rem;
        }

        .social-button:hover {
            border-color: var(--primary-color);
            transform: translateY(-1px);
        }

        .social-button.google i {
            color: #db4437;
        }

        .social-button.microsoft i {
            color: #0078d4;
        }

        /* Footer */
        .login-footer {
            text-align: center;
            animation: fadeInUp 0.8s ease 1.8s both;
        }

        .login-footer p {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .signup-link {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
        }

        .signup-link:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        /* Mobile First Responsive Design */
        
        /* Tablets (768px and up) */
        @media (min-width: 768px) {
            .login-container {
                max-width: 450px;
            }
            
            .login-card {
                padding: 45px 40px;
            }
            
            .logo-text h1 {
                font-size: 2rem;
            }
            
            .welcome-text h2 {
                font-size: 1.7rem;
            }
        }

        /* Laptops (1024px and up) */
        @media (min-width: 1024px) {
            .login-container {
                max-width: 480px;
            }
            
            .login-card {
                padding: 50px 45px;
            }
            
            .input-field {
                padding: 18px 50px 18px 50px;
            }
            
            .login-button {
                padding: 18px;
            }
        }

        /* Large Screens (1440px and up) */
        @media (min-width: 1440px) {
            .login-container {
                max-width: 500px;
            }
        }

        /* Small Mobile Devices (480px and below) */
        @media (max-width: 480px) {
            body {
                padding: 15px;
            }
            
            .login-card {
                padding: 30px 25px;
                border-radius: 16px;
            }
            
            .logo {
                flex-direction: column;
                gap: 8px;
            }
            
            .logo-text {
                text-align: center;
            }
            
            .logo-text h1 {
                font-size: 1.6rem;
            }
            
            .welcome-text h2 {
                font-size: 1.3rem;
            }
            
            .input-field {
                padding: 14px 45px 14px 40px;
                font-size: 0.95rem;
            }
            
            .form-options {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
            
            .social-buttons {
                grid-template-columns: 1fr;
            }
        }

        /* Very Small Devices (360px and below) */
        @media (max-width: 360px) {
            .login-card {
                padding: 25px 20px;
            }
            
            .logo-icon {
                width: 45px;
                height: 45px;
                font-size: 1.3rem;
            }
            
            .logo-text h1 {
                font-size: 1.4rem;
            }
            
            .input-field {
                padding: 12px 40px 12px 35px;
            }
        }

        /* Landscape Mode for Mobile */
        @media (max-height: 600px) and (orientation: landscape) {
            body {
                padding: 10px;
            }
            
            .login-container {
                max-width: 90%;
            }
            
            .login-card {
                padding: 25px 30px;
            }
            
            .header-section {
                margin-bottom: 20px;
            }
            
            .form-group {
                margin-bottom: 15px;
            }
        }

        /* Dark Mode Support */
        @media (prefers-color-scheme: dark) {
            :root {
                --text-dark: #f9fafb;
                --text-light: #d1d5db;
                --bg-light: #1f2937;
                --white: #374151;
            }
            
            .login-card {
                background: rgba(55, 65, 81, 0.95);
                border-color: rgba(255, 255, 255, 0.1);
            }
            
            .input-field {
                background: #4b5563;
                border-color: #6b7280;
                color: var(--text-dark);
            }
            
            .input-field:focus {
                border-color: var(--primary-color);
            }
            
            .social-button {
                background: #4b5563;
                border-color: #6b7280;
                color: var(--text-dark);
            }
        }

        /* High Contrast Mode Support */
        @media (prefers-contrast: high) {
            .input-field {
                border-width: 3px;
            }
            
            .login-button {
                border: 2px solid var(--white);
            }
        }

        /* Reduced Motion Support */
        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body>
    <div class="background-animation">
        <div class="floating-shape shape-1"></div>
        <div class="floating-shape shape-2"></div>
        <div class="floating-shape shape-3"></div>
        <div class="floating-shape shape-4"></div>
    </div>

    <div class="login-container">
        <div class="login-card">
            <!-- Header Section -->
            <div class="header-section">
                <div class="logo">
                    <div class="logo-icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div class="logo-text">
                        <h1>UNIQUE ACADEMY</h1>
                        <p>Student Portal</p>
                    </div>
                </div>

                <div class="welcome-text">
                    <h2>Welcome Back!</h2>
                    <p>Sign in to access your student dashboard</p>
                </div>
            </div>

            <!-- Login Form -->
            <form class="login-form">
                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="text" class="input-field" id="username" placeholder="Student ID or Email" required>
                        <i class="fas fa-user input-icon"></i>
                    </div>
                </div>

                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="password" class="input-field" id="password" placeholder="Password" required>
                        <i class="fas fa-lock input-icon"></i>
                        <button type="button" class="password-toggle" id="passwordToggle">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>


                <button type="button" class="login-button" id="loginButton">
                    <span>Sign In</span>
                    <i class="fas fa-arrow-right button-icon"></i>
                </button>
            </form>

          

            <!-- Footer -->
            <div class="login-footer">
                <p>Don't have an account? <a class="signup-link">Go to admin ofiice.</a></p>
            </div>
        </div>
    </div>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="./js/animation.js"></script>
    <script>
        $(document).ready(function(){
      $("#loginButton").click(function(e){
          e.preventDefault();
          $.ajax({
             type:"POST",
             url:"./php/process-login.php",
             data:{
                email:$("#username").val(),
                password:$("#password").val()
             },
             success:function(res){
                if(res.trim()=="success"){
                    window.location="./dashboard.php";
                }
                else{
                    alert(res);
                }
             }
          });
      });
        });
    </script>
</body>
</html>