<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Portfolio</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <canvas id="bg"></canvas>

    <header>
        <div class="logo">ME</div>
        <div class="top-right">
            <span>EN</span>
            <button id="themeToggle">☀️</button>
        </div>
    </header>

    <!-- HERO SECTION DIPUSATKAN -->
    <section class="hero hero-center">
        <h2>HEY, I'M <span>MUHAMMAD ERFAN </span></h2>
        <h3>BUT YOU CAN CALL ME <span>ERFAN</span></h3>

        <p>I'm a graphic designer, UX/UI designer<br>
           & front-end web developer</p>

        <div class="buttons">
            <a href="#projects">→ see my projects</a>
            <a href="about.php" class="project-link">→ read about me</a>
        </div>
    </section>

    <!-- ABOUT (DISIMPAN & DISEMBUNYIKAN AWALNYA) -->
    <section id="about" class="about reveal hide-about">
        <h1>About Me</h1>
        <p>
            I am Muhammad Erfan, a creative digital designer and front-end developer who 
            focuses on modern UI, smooth animation, and futuristic web experiences.
            I enjoy building aesthetic, minimalistic, and visually engaging digital interfaces.
        </p>
    </section>

    <!-- PROJECT SECTION -->
    <section id="projects" class="projects reveal">
        <h1>My Projects</h1>

        <div class="project-grid">
            <div class="project-card">
                <h3>About Me</h3>
                <p>Learn more about my background, experience, and journey in digital design.</p>
                <a href="about.php">→ more about me</a>
            </div>  

            <div class="project-card">
                <h3>Portfolio Website</h3>
                <p>A modern personal website with WebGL animated background.</p>
                <a href="portofolio.php" class="project-link">→ view project</a>
            </div>

            <div class="project-card">
                <h3>UI Dashboard Design</h3>
                <p>Minimal dashboard + clean component system.</p>
                <a href="dashboard.php" class="project-link">→ open dashboard</a>
            </div>


            <div class="project-card">
                <h3>Branding Exploration</h3>
                <p>Typography, color palette, and brand identity system.</p>
                <a href="branding-exploration.php" class="project-link">→ view branding</a>
            </div>
        </div>
    </section>

    <footer class="footer">
        <p>© 2025 Muhammad Erfan — All Rights Reserved.</p>
    </footer>

    <script src="script.js"></script>

    <!-- SCRIPT UNTUK MEMUNCULKAN ABOUT -->
    <script>
        const aboutSection = document.getElementById("about");

        function showAbout() {
            aboutSection.classList.remove("hide-about");
            aboutSection.scrollIntoView({ behavior: "smooth" });
        }

        document.getElementById("aboutBtn").addEventListener("click", showAbout);
        document.getElementById("aboutBtn2").addEventListener("click", showAbout);
    </script>

</body>
</html>
