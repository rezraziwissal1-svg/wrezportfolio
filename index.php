<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wissal Rezrazi Portfolio</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>

<header>

    <header>

    <div class="top-bar">

        <a href="login.php" class="admin-btn">
            Admin Login
        </a>

    </div>

    <h1>Hey I'm Wissal Rezrazi</h1>

    <p class="subtitle">
        Web Developer • Computer Science Student • ML Enthusiast
    </p>

    <div class="socials">
    <a href="https://github.com/" target="_blank">
        <i class="fa-brands fa-github"></i> GitHub
    </a>

    <a href="https://linkedin.com/" target="_blank">
        <i class="fa-brands fa-linkedin"></i> LinkedIn
    </a>
</div>

</header>
</header>

<section id="about">

    <h2>About Me</h2>

    <p>
        I am a computer science student passionate about web development,
        databases, machine learning, and building modern full-stack applications.
    </p>

</section>

<section id="skills">

    <h2>Technical Skills</h2>

    <div class="skills-grid">

        <div class="skill-card">HTML5</div>

        <div class="skill-card">CSS3</div>

        <div class="skill-card">JavaScript</div>

        <div class="skill-card">PHP</div>

        <div class="skill-card">MySQL</div>

        <div class="skill-card">Git & GitHub</div>

    </div>

</section>

<section class="projects">

    <h2>Projects</h2>

    <div class="projects-grid">
    <?php include "fetch_projects.php"; ?>

</section>

<section id="contact">

    <h2>Contact Me</h2>

    <form action="submit.php" method="POST">

        <input type="text" name="name" placeholder="Your Name">

        <input type="email" name="email" placeholder="Your Email">

        <textarea name="message" placeholder="Your Message"></textarea>

        <button type="submit">Send Message</button>

    </form>

</section>
<footer>
    <p>© 2026 Wissal Rezrazi — All Rights Reserved</p>
</footer>
<script src="script.js"></script>

</body>
</html>