<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Unique Academy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
            position: relative;
            padding: 20px;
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

        .floating-circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            animation: float 20s infinite linear;
        }

        .circle-1 {
            width: 120px;
            height: 120px;
            top: 15%;
            left: 8%;
            animation-duration: 25s;
        }

        .circle-2 {
            width: 80px;
            height: 80px;
            top: 70%;
            left: 85%;
            animation-duration: 30s;
        }

        .circle-3 {
            width: 60px;
            height: 60px;
            top: 25%;
            left: 90%;
            animation-duration: 20s;
        }

        .circle-4 {
            width: 100px;
            height: 100px;
            top: 75%;
            left: 12%;
            animation-duration: 35s;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px) rotate(0deg) scale(1);
            }
            25% {
                transform: translateY(-15px) rotate(90deg) scale(1.1);
            }
            50% {
                transform: translateY(0px) rotate(180deg) scale(1);
            }
            75% {
                transform: translateY(15px) rotate(270deg) scale(0.9);
            }
        }

        /* Login Container - Height Adjusted */
        .login-container {
            width: 100%;
            max-width: 900px;
            animation: containerEntrance 1s cubic-bezier(0.4, 0, 0.2, 1) forwards;
            opacity: 0;
            transform: translateY(30px) scale(0.95);
        }

        @keyframes containerEntrance {
            0% {
                opacity: 0;
                transform: translateY(30px) scale(0.95);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
            display: grid;
            grid-template-columns: 1fr 1fr;
            height: 520px; /* Perfect laptop height */
            overflow: hidden;
            position: relative;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        /* Brand Section - Compact */
        .brand-section {
            background: linear-gradient(145deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 35px 30px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
            animation: slideInLeft 0.8s ease 0.2s both;
        }

        @keyframes slideInLeft {
            0% {
                opacity: 0;
                transform: translateX(-30px);
            }
            100% {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .logo-icon {
            font-size: 2.2rem;
            color: #ffd700;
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

        .logo-text h2 {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .logo-text p {
            font-size: 0.8rem;
            opacity: 0.9;
        }

        .welcome-content {
            animation: slideInLeft 0.8s ease 0.4s both;
        }

        .welcome-content h1 {
            font-size: 2rem;
            margin-bottom: 12px;
            font-weight: 700;
            line-height: 1.2;
        }

        .welcome-message {
            font-size: 0.95rem;
            opacity: 0.95;
            margin-bottom: 25px;
            line-height: 1.5;
        }

        .features-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            animation: featureSlideIn 0.6s ease both;
            transition: all 0.3s ease;
        }

        .feature-item:hover {
            transform: translateX(8px);
            background: rgba(255, 255, 255, 0.2);
        }

        .feature-item:nth-child(1) { animation-delay: 0.6s; }
        .feature-item:nth-child(2) { animation-delay: 0.8s; }
        .feature-item:nth-child(3) { animation-delay: 1s; }
        .feature-item:nth-child(4) { animation-delay: 1.2s; }

        @keyframes featureSlideIn {
            0% {
                opacity: 0;
                transform: translateX(-25px);
            }
            100% {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .feature-item i {
            font-size: 1rem;
            color: #ffd700;
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
        }

        .feature-item span {
            font-weight: 600;
            font-size: 0.9rem;
        }

        /* Login Section - Compact */
        .login-section {
            padding: 35px 30px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: linear-gradient(145deg, #ffffff 0%, #f8f9fa 100%);
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
            animation: fadeInUp 0.8s ease 0.6s both;
        }

        @keyframes fadeInUp {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-header h2 {
            font-size: 1.8rem;
            color: #764ba2;
            margin-bottom: 8px;
            font-weight: 700;
        }

        .login-header p {
            color: #667eea;
            font-size: 0.95rem;
            font-weight: 500;
        }

        /* Compact Login Form */
        .login-form {
            animation: fadeInUp 0.8s ease 0.8s both;
        }

        .input-group {
            margin-bottom: 20px;
            animation: inputSlideIn 0.6s ease both;
        }

        .input-group:nth-child(1) { animation-delay: 1s; }
        .input-group:nth-child(2) { animation-delay: 1.2s; }

        @keyframes inputSlideIn {
            0% {
                opacity: 0;
                transform: translateY(15px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .input-field {
            position: relative;
        }

        .input-field input {
            width: 100%;
            padding: 14px 50px 14px 45px;
            border: 2px solid #e8ecef;
            border-radius: 12px;
            font-size: 0.95rem;
            background: white;
            transition: all 0.3s ease;
            outline: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .input-field input:focus {
            border-color: #764ba2;
            box-shadow: 0 6px 18px rgba(118, 75, 162, 0.15);
            transform: translateY(-2px);
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .input-field input:focus + .input-icon {
            color: #764ba2;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #a0aec0;
            cursor: pointer;
            transition: all 0.3s ease;
            padding: 6px;
            border-radius: 6px;
        }

        .password-toggle:hover {
            color: #764ba2;
            background: rgba(118, 75, 162, 0.1);
        }

        /* Form Options */
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            animation: fadeInUp 0.8s ease 1.4s both;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-size: 0.85rem;
            color: #4a5568;
            font-weight: 500;
        }

        .remember-me input {
            display: none;
        }

        .checkmark {
            width: 16px;
            height: 16px;
            border: 2px solid #cbd5e0;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .remember-me input:checked + .checkmark {
            background: #764ba2;
            border-color: #764ba2;
        }

        .remember-me input:checked + .checkmark::after {
            content: '✓';
            color: white;
            font-size: 10px;
            font-weight: bold;
        }

        .forgot-password {
            color: #667eea;
            text-decoration: none;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .forgot-password:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        /* Login Button */
        .login-button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(145deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            animation: fadeInUp 0.8s ease 1.6s both;
            box-shadow: 0 6px 18px rgba(102, 126, 234, 0.3);
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(102, 126, 234, 0.4);
        }

        .button-icon {
            transition: all 0.3s ease;
        }

        .login-button:hover .button-icon {
            transform: translateX(4px);
        }

        /* Login Footer */
        .login-footer {
            text-align: center;
            margin-top: 20px;
            animation: fadeInUp 0.8s ease 1.8s both;
        }

        .login-footer p {
            color: #718096;
            font-size: 0.85rem;
        }

        .back-link {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .back-link:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .login-card {
                grid-template-columns: 1fr;
                height: auto;
                max-height: 90vh;
                overflow-y: auto;
            }
            
            .brand-section {
                padding: 25px 20px;
            }
            
            .login-section {
                padding: 25px 20px;
            }
            
            .feature-item:hover {
                transform: translateX(0);
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 10px;
            }
            
            .login-container {
                max-width: 100%;
            }
            
            .welcome-content h1 {
                font-size: 1.6rem;
            }
            
            .login-header h2 {
                font-size: 1.4rem;
            }
            
            .form-options {
                flex-direction: column;
                gap: 12px;
                align-items: flex-start;
            }
        }

        /* Laptop Specific Optimization */
        @media (min-width: 769px) and (max-width: 1366px) {
            .login-card {
                height: 500px;
                max-height: 85vh;
            }
            
            .brand-section {
                padding: 30px 25px;
            }
            
            .login-section {
                padding: 30px 25px;
            }
        }
    </style>
</head>
<body>
    <div class="background-animation">
        <div class="floating-circle circle-1"></div>
        <div class="floating-circle circle-2"></div>
        <div class="floating-circle circle-3"></div>
        <div class="floating-circle circle-4"></div>
    </div>

    <div class="login-container">
        <div class="login-card">
            <!-- Left Side - Branding -->
            <div class="brand-section">
                <div class="logo">
                    <div class="logo-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="logo-text">
                        <h2>UNIQUE ACADEMY</h2>
                        <p>of Science and Arts</p>
                    </div>
                </div>

                <div class="welcome-content">
                    <h1>Admin Portal</h1>
                    <p class="welcome-message">Manage your academy with powerful administrative tools</p>
                    
                    <div class="features-list">
                        <div class="feature-item">
                            <i class="fas fa-rocket"></i>
                            <span>Test Management</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-chart-line"></i>
                            <span>Progress Analytics</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-users"></i>
                            <span>Student Management</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-file-alt"></i>
                            <span>Report Generation</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Login Form -->
            <div class="login-section">
                <div class="login-header">
                    <h2>Admin Access</h2>
                    <p>Enter your credentials to continue</p>
                </div>

                <form class="login-form">
                    <div class="input-group">
                        <div class="input-field">
                            <input type="text" id="username" placeholder="Admin Email" required>
                            <i class="fas fa-user input-icon"></i>
                        </div>
                    </div>

                    <div class="input-group">
                        <div class="input-field">
                            <input type="password" id="password" placeholder="Password" required>
                            <i class="fas fa-lock input-icon"></i>
                            <button type="button" class="password-toggle" id="passwordToggle">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="button" class="login-button">
                        <span class="button-text">Sign In</span>
                        <i class="fas fa-arrow-right button-icon"></i>
                    </button>
                </form>

                <div class="login-footer">
                    <p>Return to <a href="../index.php" class="back-link">Homepage</a></p>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="./js/animation.js"></script>
<script>
    $(document).ready(function(){
         $(".login-button").click(function(e){
                e.preventDefault();
                 var email = document.getElementById('username').value;
            var password = document.getElementById('password').value;
                 if(email === "" || password === "") {
                alert("Please enter both email and password.");
                return;
            }
                $.ajax({
                    type:"POST",
                    url:"./php/admin-login-res.php",
                    data:{
                        email:$("#username").val(),
                        password:$("#password").val()
                    },
                    success:function(res){
                        if(res.trim() == "success"){
                            window.location="./dashboard.php";
                        }
                        else{
                            alert(res);
                        }
                    }
                })
         })
    })
</script>
</body>
</html>