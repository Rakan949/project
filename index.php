<?php include "db.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Rakan Portfolio</title>
<link rel="stylesheet" href="stayle.css">
</head>

<body>

<header class="header">
<nav class="navbar">
<img src="logo.svg" class="logo" alt="Logo">

<div class="menu-btn" onclick="toggleMenu()">☰</div>

<ul class="nav-links" id="menu">
<li><a href="#home">Home</a></li>
<li><a href="#about">About</a></li>
<li><a href="#skills">Skills</a></li>
<li><a href="#projects">Projects</a></li>
<li><a href="#contact">Contact Me</a></li>
</ul>
</nav>
</header>

<section class="hero" id="home">
<div class="hero-text">
<h2>Hello, I'm</h2>
<h1>Rakan Alhudaires</h1>
<h3>Software Engineering Student</h3>

<p>
I am a Software Engineering student with a strong interest in technology,
software development, and building creative digital solutions.
</p>

<div class="hero-buttons">
<a href="#projects" class="btn primary">Hire Me</a>
<a href="#projects" class="btn secondary">View Projects</a>
</div>
</div>

<div class="hero-image">
<img src="myphoto.jbg.jpeg" alt="Rakan Photo">
</div>
</section>

<section class="section" id="about">
<h2 class="section-title">About Me</h2>

<div class="about-box">
<?php
$query = mysqli_query($conn, "SELECT * FROM about");

if($query && mysqli_num_rows($query) > 0)
{
while($row = mysqli_fetch_assoc($query))
{
echo "<p>" . $row['description'] . "</p>";
}
}
?>
</div>
</section>

<section class="section" id="skills">
<h2 class="section-title">My Skills</h2>

<div class="cards">
<?php
$query = mysqli_query($conn, "SELECT * FROM skills");

if($query && mysqli_num_rows($query) > 0)
{
while($row = mysqli_fetch_assoc($query))
{
?>
<div class="card">
<h3><?php echo $row['skill_name']; ?></h3>
<p><?php echo $row['skill_desc']; ?></p>
</div>
<?php
}
}
?>
</div>
</section>

<section class="section" id="projects">
<h2 class="section-title">My Projects</h2>

<div class="cards">
<?php
$query = mysqli_query($conn, "SELECT * FROM projects");

if($query && mysqli_num_rows($query) > 0)
{
while($row = mysqli_fetch_assoc($query))
{
?>
<div class="card">
<h3><?php echo $row['project_name']; ?></h3>
<p><?php echo $row['project_desc']; ?></p>
</div>
<?php
}
}
?>
</div>
</section>

<section class="section" id="contact">
<h2 class="section-title">Contact Me</h2>

<div class="contact-box">
<?php
if(isset($_GET['success']))
{
echo "<p class='success-msg'>Message Sent Successfully</p>";
}

if(isset($_GET['error']))
{
echo "<p class='error-msg'>Message Failed. Please Try Again</p>";
}
?>

<form action="contact.php" method="POST">

<input type="text" name="name" placeholder="Your Name" required>

<input type="email" name="email" placeholder="Your Email" required>

<textarea name="message" rows="5" placeholder="Your Message" required></textarea>

<button type="submit" name="send" class="btn primary">Send Message</button>

</form>
</div>
</section>

<script src="script.js"></script>

</body>
</html>