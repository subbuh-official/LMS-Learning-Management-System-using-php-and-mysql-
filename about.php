<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Unique Academy of Science and Arts</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #1a2a6c, #b21f1f, #fdbb2d);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            color: white;
            overflow-x: hidden;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Header Styles */
        header {
            padding: 20px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            animation: fadeInDown 1s ease;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo-icon {
            font-size: 2.5rem;
            color: #ffcc00;
            animation: pulse 2s infinite;
        }

        .logo-text {
            font-size: 1.8rem;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .academy-name {
            font-size: 1rem;
            opacity: 0.9;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 25px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 8px 15px;
            border-radius: 20px;
        }

        nav a:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-3px);
        }

        nav a.active {
            background: rgba(255, 255, 255, 0.2);
            font-weight: 600;
        }

        /* Page Header */
        .page-header {
            text-align: center;
            padding: 60px 20px 40px;
            animation: fadeInUp 1s ease;
        }

        .page-header h1 {
            font-size: 3rem;
            margin-bottom: 15px;
            text-shadow: 3px 3px 6px rgba(0,0,0,0.3);
        }

        .page-header p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto;
            opacity: 0.9;
        }

        .highlight {
            color: #ffcc00;
            position: relative;
            display: inline-block;
        }

        .highlight::after {
            content: '';
            position: absolute;
            bottom: 5px;
            left: 0;
            width: 100%;
            height: 8px;
            background: rgba(255, 204, 0, 0.3);
            z-index: -1;
            border-radius: 4px;
            animation: underline 2s infinite;
        }

        @keyframes underline {
            0%, 100% { transform: scaleX(1); }
            50% { transform: scaleX(0.9); }
        }

        /* About Content */
        .about-content {
            display: flex;
            flex-direction: column;
            gap: 60px;
            padding: 40px 0;
        }

        .section {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.4s ease;
        }

        .section:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .section-icon {
            font-size: 2.5rem;
            color: #ffcc00;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 700;
        }

        .section-content {
            font-size: 1.1rem;
            line-height: 1.7;
            opacity: 0.9;
        }

        /* Mission & Vision */
        .mission-vision {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .mission, .vision {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.4s ease;
        }

        .mission:hover, .vision:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }

        .mission h3, .vision h3 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: #ffcc00;
        }

        /* Values */
        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }

        .value-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .value-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.15);
        }

        .value-icon {
            font-size: 2.5rem;
            color: #ffcc00;
            margin-bottom: 15px;
        }

        .value-title {
            font-size: 1.3rem;
            margin-bottom: 10px;
            font-weight: 600;
        }

        /* Stats */
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .stat-card {
            text-align: center;
            padding: 25px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.15);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #ffcc00;
            margin-bottom: 10px;
        }

        .stat-text {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Team */
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }

        .team-member {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .team-member:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.15);
        }

        .member-photo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            margin: 0 auto 20px;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: #ffcc00;
        }

        .member-name {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .member-role {
            font-size: 1rem;
            color: #ffcc00;
            margin-bottom: 15px;
        }

        .member-desc {
            font-size: 0.95rem;
            opacity: 0.8;
        }

        /* Floating Elements */
        .floating-elements {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            overflow: hidden;
            z-index: -1;
        }

        .floating-element {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 15s infinite linear;
        }

        .floating-element:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 10%;
            left: 10%;
            animation-duration: 20s;
        }

        .floating-element:nth-child(2) {
            width: 120px;
            height: 120px;
            top: 70%;
            left: 80%;
            animation-duration: 25s;
        }

        .floating-element:nth-child(3) {
            width: 60px;
            height: 60px;
            top: 20%;
            left: 85%;
            animation-duration: 15s;
        }

        .floating-element:nth-child(4) {
            width: 100px;
            height: 100px;
            top: 80%;
            left: 15%;
            animation-duration: 30s;
        }

        @keyframes float {
            0% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
            100% { transform: translateY(0) rotate(360deg); }
        }

        /* Animations */
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }

        /* Footer */
        footer {
            margin-top: auto;
            text-align: center;
            padding: 20px;
            font-size: 0.9rem;
            opacity: 0.8;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 2.5rem;
            }
            
            .section {
                padding: 25px;
            }
            
            nav ul {
                gap: 15px;
            }
            
            header {
                flex-direction: column;
                gap: 20px;
            }
            
            .mission-vision {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="floating-elements">
        <div class="floating-element"></div>
        <div class="floating-element"></div>
        <div class="floating-element"></div>
        <div class="floating-element"></div>
    </div>

    <div class="container">
        <header>
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div>
                    <div class="logo-text">UNIQUE ACADEMY</div>
                    <div class="academy-name">of Science and Arts</div>
                </div>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php" class="active">About</a></li>
                    <li><a href="#">Courses</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </nav>
        </header>

        <section class="page-header">
            <h1>About <span class="highlight">Unique Academy</span></h1>
            <p>Discover our story, mission, and the dedicated team behind our educational excellence</p>
        </section>

        <section class="about-content">
            <div class="section">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="fas fa-history"></i>
                    </div>
                    <h2 class="section-title">Our Story</h2>
                </div>
                <div class="section-content">
                    <p>Founded in 1993, Unique Academy of Science and Arts began as a small institution with a big vision: to transform education by bridging the gap between scientific inquiry and artistic expression. Over the years, we've grown into a premier educational institution known for our innovative approach to learning.</p>
                    <p>Our journey started with just 50 students and 5 faculty members. Today, we have served over thousands students with a dedicated team of educators and staff members who are passionate about nurturing the next generation of thinkers, creators, and leaders.</p>
                </div>
            </div>

            <div class="mission-vision">
                <div class="mission">
                    <h3>Our Mission</h3>
                    <p>To provide a transformative educational experience that empowers students with knowledge, creativity, and critical thinking skills necessary to excel in both scientific and artistic disciplines, fostering innovation and personal growth.</p>
                </div>
                <div class="vision">
                    <h3>Our Vision</h3>
                    <p>To be a globally recognized institution where science and arts converge to create a holistic learning environment that prepares students to become compassionate leaders and innovative problem-solvers in an ever-changing world.</p>
                </div>
            </div>

            <div class="section">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h2 class="section-title">Our Values</h2>
                </div>
                <div class="values-grid">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h3 class="value-title">Innovation</h3>
                        <p>We embrace creative thinking and novel approaches to education.</p>
                    </div>
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3 class="value-title">Collaboration</h3>
                        <p>We believe in the power of teamwork and shared knowledge.</p>
                    </div>
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-gem"></i>
                        </div>
                        <h3 class="value-title">Excellence</h3>
                        <p>We strive for the highest standards in all our endeavors.</p>
                    </div>
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <h3 class="value-title">Compassion</h3>
                        <p>We foster a caring and inclusive community for all.</p>
                    </div>
                </div>
            </div>

            <div class="section">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h2 class="section-title">By The Numbers</h2>
                </div>
                <div class="stats">
                    <div class="stat-card">
                        <div class="stat-number">Over thousands of</div>
                        <div class="stat-text">Students have passed</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">Qualified</div>
                        <div class="stat-text">Faculty Members</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">All type of</div>
                        <div class="stat-text">Courses Offered</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">90%</div>
                        <div class="stat-text">Passing Rate</div>
                    </div>
                </div>
            </div>

            <div class="section">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h2 class="section-title">Our Leadership Team</h2>
                </div>
                <div class="team-grid">
                    <div class="team-member">
                        <div class="member-photo">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <h3 class="member-name">Muhammad Muzammil</h3>
                        <div class="member-role">Founder & Director</div>
                        <p class="member-desc">With over 33 years in education, Sir Muzammil leads our institution with vision and dedication.</p>
                    </div>
                    <div class="team-member">
                        <div class="member-photo">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <h3 class="member-name">Muhammad Bassam</h3>
                        <div class="member-role">Wise Principal</div>
                        <p class="member-desc">Sir Bassam oversees our curriculum development and academic excellence initiatives.</p>
                    </div>
                    <div class="team-member">
                        <div class="member-photo">
                            <i class="fas fa-user"></i>
                        </div>
                        <h3 class="member-name">Muhammad Madih</h3>
                        <div class="member-role">Coordinator</div>
                        <p class="member-desc">An accomplished artist, Muhammad Madih brings creative vision to our programs.</p>
                    </div>
                    <div class="team-member">
                        <div class="member-photo">
                            <i class="fas fa-user"></i>
                        </div>
                        <h3 class="member-name">Muhammad Subbuh</h3>
                        <div class="member-role">IT Coordinator</div>
                        <p class="member-desc">Muhammad Subbuh leads our Computer science programs with expertise and innovation.</p>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <footer>
        <p>&copy; 2023 Unique Academy of Science and Arts. All rights reserved.</p>
    </footer>
</body>
</html>