<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Placement Portal- Home</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .hero {
            /* background: linear-gradient(135deg, rgba(0, 0, 0, 0.8) 0%, rgba(26, 26, 26, 0.8) 100%); */
            background: transparent;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            color: white;
            padding-top: 12rem ;
            padding-bottom: 6rem ;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            overflow: hidden;
            height:100%;
        }
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 50% 50%, rgba(255, 255, 255, 0.05) 0%, transparent 50%);
            pointer-events: none;
        }
        .hero h1 {
            font-size: 3.5rem;
            font-weight:700;
            margin-bottom: 1rem;
            animation: fadeInDown 1s ease;
            color: #000;
        }
        .hero p {
            font-size: 1.5rem;
            margin-bottom: 2rem;
            animation: fadeInUp 1s ease;
            color: #000;
        }
        .features {
            padding: 4rem 0;
        }
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }
        .feature-card {
            text-align: center;
            padding: 2rem;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.37);
            transition: all 0.3s ease;
            color: #ffffff;
        }
        .feature-card:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-10px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.5);
        }
        .feature-card h3 {
            color: #000000;
        }
        .feature-card p {
            color: rgba(0, 0, 0, 0.8);
        }
        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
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
    </style>
</head>
<body>
    <!-- navbar -->
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="navbar-brand">
                Placement Portal
            </a>
            <ul class="navbar-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a href="student/register.php">Student Register</a></li>
                <li><a href="company/register.php">Company Register</a></li>
            </ul>
        </div>
    </nav>

    <!-- Front page-->
    <section class="hero">
        <div class="container">
            <h1>Welcome to College Placement Portal</h1>
            <p>Connecting Students with Career Opportunities</p>
            <p></p>
            <a href="login.php" class="btn btn-primary" style="box-shadow: 0 12px 40px rgba(0, 0.2, 0, 0.3); background: rgba(0, 0, 0, 0.85); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); color: #ffffff; font-size: 1.2rem; padding: 1rem 2rem; border: 1px solid rgba(255, 255, 255, 0.3);">Get Started</a>
        </div>
    </section>

    <!-- our featurs ya offerings -->
    <section class="features">
        <div class="container"><div class="card" style="margin-top: 0rem;">
                <h3 class="text-center">Quick Access</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem; margin-top: 2rem;">
                    <a href="login.php?role=admin" class="btn btn-primary">Admin Login</a>
                    <a href="login.php?role=student" class="btn btn-success">Student Login</a>
                    <a href="login.php?role=company" class="btn btn-warning">Company Login</a>
                </div>
            </div>
            <h2 class="text-center" style="color: #000000;">Our Features</h2> <!--faltu ki information-->
            <div class="feature-grid">
                <div class="feature-card">
                    <h3>For Students</h3>
                    <p>Create profile, upload resume, apply for jobs, and track application status in real-time.</p>
                </div>
                <div class="feature-card">
                    <h3>For Companies</h3>
                    <p>Post job openings, view eligible students, and manage recruitment drives efficiently.</p>
                </div>
                <div class="feature-card">
                    <h3>For Administrators</h3>
                    <p>Manage students, companies, drives, and generate comprehensive placement reports.</p>
                </div>
            </div>

            
        </div>
    </section>

    <!-- Footer -->
    <footer style="background: rgba(0, 0, 0, 0.7); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border-top: 1px solid rgba(255, 255, 255, 0.1); color: white; padding: 2rem 0; text-align: center; margin-top: 4rem;">
        <div class="container">
            <p>Developed by Ansh Tyagi, Ansh Kumar, Anshita Dubey</p>
            <p style="margin-top: 0.5rem; opacity: 0.8;">For our Web Tech Project under Supervision of Faizan Sir .</p>
        </div>
    </footer>
    <script src="assets/js/script.js"></script>
</body>
</html>
