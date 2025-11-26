<?php // dashboard.php ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UI Dashboard System — Portfolio</title>
    <link rel="stylesheet" href="style.css">

    <style>
        /* WRAPPER KONTEN */
        .section-container {
            max-width: 1100px;
            margin: 130px auto;
            padding: 40px;
            background: rgba(255,255,255,0.06);
            border-radius: 22px;
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.15);
            box-shadow: 0 0 40px rgba(0,0,0,0.35);
            animation: fadeIn 0.8s ease-out;
            position: relative;
            z-index: 5;
        }

        .section-container h1 {
            text-align: center;
            font-size: 2.7rem;
            margin-bottom: 10px;
        }

        .section-container h3 {
            text-align: center;
            opacity: 0.8;
            font-weight: 400;
            margin-bottom: 45px;
        }

        .dashboard-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .dash-card {
            background: rgba(255,255,255,0.08);
            padding: 18px;
            border-radius: 18px;
            border: 1px solid rgba(255,255,255,0.12);
            backdrop-filter: blur(6px);
            transition: 0.3s;
        }

        .dash-card img {
            width: 100%;
            border-radius: 15px;
            margin-bottom: 12px;
        }

        .dash-card:hover {
            transform: translateY(-6px);
            background: rgba(255,255,255,0.18);
        }

        .back-btn {
            display: block;
            width: fit-content;
            margin: 40px auto 0;
            padding: 12px 28px;
            border-radius: 50px;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.2);
            color: white;
            text-decoration: none;
            transition: 0.3s;
        }

        .back-btn:hover {
            background: rgba(255,255,255,0.18);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 10;
            padding: 25px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>
</head>

<body>

    <!-- BACKGROUND SAMA -->
    <canvas id="bg"></canvas>

    <!-- HEADER SAMA -->
    <header>
        <div class="logo">ME</div>
        <div class="top-right">
            <span>EN</span>
            <button id="themeToggle">☀️</button>
        </div>
    </header>


    <!-- DASHBOARD SECTION -->
    <div class="section-container">

        <h1>UI Dashboard Design</h1>
        <h3>Modern dashboard layouts with clean visual systems</h3>

        <div class="dashboard-gallery">

            <div class="dash-card">
                <img src="uploads/dashboard1.png" alt="">
                <p>Admin Dashboard — Analytics Overview</p>
            </div>

            <div class="dash-card">
                <img src="uploads/dashboard2.png" alt="">
                <p>Statistics Panel — Minimal UI</p>
            </div>

            <div class="dash-card">
                <img src="uploads/dashboard3.png" alt="">
                <p>Finance Monitoring — Dark Mode UI</p>
            </div>

            <div class="dash-card">
                <img src="uploads/dashboard4.png" alt="">
                <p>User Management Interface — Clean Layout</p>
            </div>

        </div>

        <a href="index.php#projects" class="back-btn">← Back to Projects</a>

    </div>

    <!-- BACKGROUND SCRIPT -->
    <script src="script.js"></script>
</body>
</html>
