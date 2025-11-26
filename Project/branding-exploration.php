<?php // branding-exploration.php ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Branding Exploration — Portfolio</title>
    <link rel="stylesheet" href="style.css">

    <style>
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

        .branding-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 25px;
        }

        .branding-card {
            background: rgba(255,255,255,0.08);
            padding: 20px;
            border-radius: 18px;
            border: 1px solid rgba(255,255,255,0.12);
            backdrop-filter: blur(6px);
            transition: 0.3s;
        }

        .branding-card:hover {
            transform: translateY(-6px);
            background: rgba(255,255,255,0.18);
        }

        .branding-card img {
            width: 100%;
            border-radius: 12px;
            margin-bottom: 15px;
        }

        .branding-card p {
            font-size: 15px;
            opacity: 0.85;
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

    <!-- HEADER -->
    <header>
        <div class="logo">ME</div>
        <div class="top-right">
            <span>EN</span>
            <button id="themeToggle">☀️</button>
        </div>
    </header>

    <!-- MAIN SECTION -->
    <div class="section-container">

        <h1>Branding Exploration</h1>
        <h3>Typography • Color Palette • Logo Development • Visual Identity</h3>

        <div class="branding-gallery">

            <div class="branding-card">
                <img src="uploads/brand1.png" alt="">
                <p>Logo mark exploration — geometric minimalist symbol</p>
            </div>

            <div class="branding-card">
                <img src="uploads/brand2.png" alt="">
                <p>Brand color palette system — modern neon & dark mode</p>
            </div>

            <div class="branding-card">
                <img src="uploads/brand3.png" alt="">
                <p>Typography pairing: Sans + Display type combination</p>
            </div>

            <div class="branding-card">
                <img src="uploads/brand4.png" alt="">
                <p>Mockup branding package — cards, posters, and digital use</p>
            </div>

        </div>

        <a href="index.php#projects" class="back-btn">← Back to Projects</a>

    </div>

    <script src="script.js"></script>
</body>
</html>
