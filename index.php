<?php
    $name      = "Sumit";
    $title     = "Web Developer";
    $city      = "Kathmandu, Nepal";
    $about     = "I am a passionate developer who loves building websites!";
    $skills    = ["PHP", "HTML", "CSS", "Python", "Flask"];
    $projects  = [
        ["name" => "Login System",    "desc" => "Built with Flask & Python"],
        ["name" => "Personal Website","desc" => "Built with PHP"],
        ["name" => "Todo App",        "desc" => "Simple task manager"],
    ];
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $name; ?>'s Website</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <h2><?php echo $name; ?></h2>
        <ul>
            <li><a href="#about">About</a></li>
            <li><a href="#skills">Skills</a></li>
            <li><a href="#projects">Projects</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </nav>

    <!-- HERO -->
    <section class="hero">
        <h1>Hi, I'm <?php echo $name; ?> 👋</h1>
        <p><?php echo $title; ?></p>
        <p>📍 <?php echo $city; ?></p>
        <a href="#contact" class="btn">Hire Me</a>
    </section>

    <!-- ABOUT -->
    <section id="about" class="section">
        <h2>About Me</h2>
        <p><?php echo $about; ?></p>
    </section>

    <!-- SKILLS -->
    <section id="skills" class="section gray">
        <h2>My Skills</h2>
        <div class="skills-grid">
            <?php foreach ($skills as $skill): ?>
                <div class="skill-card"><?php echo $skill; ?></div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- PROJECTS -->
    <section id="projects" class="section">
        <h2>My Projects</h2>
        <div class="projects-grid">
            <?php foreach ($projects as $project): ?>
                <div class="project-card">
                    <h3><?php echo $project['name']; ?></h3>
                    <p><?php echo $project['desc']; ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- CONTACT -->
    <section id="contact" class="section gray">
        <h2>Contact Me</h2>
        <form method="POST" action="contact.php">
            <input type="text"  name="name"    placeholder="Your Name"    required>
            <input type="email" name="email"   placeholder="Your Email"   required>
            <textarea           name="message" placeholder="Your Message" required></textarea>
            <button type="submit">Send Message</button>
        </form>
    </section>

    <!-- FOOTER -->
    <footer>
        <p>© 2026 <?php echo $name; ?>. All rights reserved.</p>
    </footer>

</body>
</html>