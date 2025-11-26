<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio Website</title>
    <link rel="stylesheet" href="style.css">

    <style>
        /* ===== Tambahan agar cocok dengan halaman utama ===== */
        body {
            background: #0f1117;
            color: #cfd5ff;
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }

        canvas#bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw !important;
            height: 100vh !important;
            pointer-events: none;
            z-index: -1;
        }

        /* ====== HERO SECTION ====== */
        .portfolio-hero {
            width: 100%;
            min-height: 60vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            margin-top: 150px;
            animation: fadeIn 1s ease;
            padding: 0 20px;
        }

        .portfolio-hero h1 {
            font-size: 55px;
            color: #8ea2ff;
            margin-bottom: 10px;
            letter-spacing: 2px;
        }

        .portfolio-hero p {
            font-size: 20px;
            opacity: 0.8;
            max-width: 700px;
            line-height: 1.6;
        }

        /* ====== SHOWCASE ====== */
        .showcase {
            width: 100%;
            max-width: 1100px;
            margin: 80px auto;
            padding: 40px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            animation: fadeUp 1.2s ease;
        }

        .showcase-title {
            font-size: 28px;
            margin-bottom: 20px;
            opacity: 0.9;
        }

        .mockup-box {
            width: 100%;
            height: 380px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            display: flex;
            justify-content: center;
            align-items: center;
            opacity: 0.8;
            font-size: 20px;
            animation: float 6s ease-in-out infinite;
        }

        /* ===== DETAILS ===== */
        .details {
            max-width: 1100px;
            margin: 50px auto;
            padding: 20px 40px;
            text-align: center;
            animation: fadeUp 1.4s ease;
        }

        .details h2 {
            font-size: 34px;
            margin-bottom: 15px;
            color: #8ea2ff;
        }

        .details p {
            font-size: 18px;
            opacity: 0.8;
            max-width: 850px;
            margin: auto;
            line-height: 1.7;
        }

        /* ===== TOOLS ===== */
        .tools-box {
            max-width: 1100px;
            margin: 60px auto;
            padding: 40px;
            border-radius: 18px;
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.08);
            backdrop-filter: blur(10px);
            animation: fadeUp 1.6s ease;
            text-align: center;
        }

        .tools-title {
            font-size: 30px;
            margin-bottom: 20px;
            color: #8ea2ff;
        }

        .tools-list {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .tool-pill {
            padding: 12px 26px;
            background: rgba(255,255,255,0.05);
            border-radius: 40px;
            border: 1px solid rgba(255,255,255,0.12);
            font-size: 16px;
            opacity: 0.9;
            transition: 0.25s;
        }
        .tool-pill:hover {
            background: rgba(255,255,255,0.12);
            letter-spacing: 1px;
        }

        /* BACK BUTTON */
        .back-btn {
            margin: 80px auto;
            display: block;
            width: fit-content;
            padding: 12px 30px;
            text-decoration: none;
            color: #cfd5ff;
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 12px;
            transition: 0.3s;
        }

        .back-btn:hover {
            background: rgba(255,255,255,0.08);
            letter-spacing: 1px;
        }

        /* ANIMASI */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(60px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes float {
            0%,100% { transform: translateY(0); }
            50%     { transform: translateY(-12px); }
        }
    </style>
</head>
<body>

    <!-- BACKGROUND SAMA DENGAN HALAMAN UTAMA -->
    <canvas id="bg"></canvas>
    <script src="script.js"></script>

    <div class="portfolio-hero">
        <h1>Portfolio Website</h1>
        <p>
            This page showcases the visual concept, structure, and futuristic interactive 
            design of my personal portfolio website.
        </p>
    </div>

    <div class="showcase">
        <div class="showcase-title">Live Preview (Mockup)</div>
        <div class="mockup-box">
            Add a screenshot or mockup here
        </div>
    </div>

    <div class="details">
        <h2>Project Details</h2>
        <p>
            This portfolio website is built with a modern clean structure, combined with 
            custom WebGL animation to produce a smooth, futuristic user experience.  
            It features clean typography, smooth transitions, consistent spacing, and 
            minimal futuristic UI.
        </p>
    </div>

    <div class="tools-box">
        <div class="tools-title">Tools Used</div>

        <div class="tools-list">
            <div class="tool-pill">HTML</div>
            <div class="tool-pill">CSS</div>
            <div class="tool-pill">JavaScript</div>
            <div class="tool-pill">WebGL Shader</div>
            <div class="tool-pill">PHP</div>
            <div class="tool-pill">Figma (UI/UX)</div>
        </div>
    </div>

    <a href="index.php" class="back-btn">← Back to Home</a>

</body>
</html>
