<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Benjamin Portfolio</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
  body {
    margin: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #111;
    color: #fff;
    line-height: 1.6;
    padding-top: 70px; /* Offset for fixed navbar height (approx. 60px + padding) */
  }

  header {
    background-color: #000;
    color: #fff;
    text-align: center;
  }

  .navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    border-bottom: 1px solid #444;
    max-width: 1200px;
    margin: 0 auto;
    flex-wrap: wrap;
    position: fixed; /* Make only navbar fixed */
    top: 0;
    left: 0;
    width: 100%;
    background-color: #000; /* Ensure background covers content underneath */
    z-index: 1000; /* Keep it above other content */
  }

  .brand {
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: bold;
    font-size: 1.2em;
  }

  .nav-pic {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid white;
    /* Fallback if image fails to load */
    background-color: #333; /* Default background if image is unavailable */
  }

  .nav-pic img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    /* Handle image loading error with a fallback */
    display: block;
  }

  .nav-pic img[src=""] {
    content: url("https://via.placeholder.com/40?text=Avatar"); /* Fallback CDN image */
  }

  .nav-links {
    list-style: none;
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    align-items: center;
  }

  .nav-links li a {
    color: #fff;
    text-decoration: none;
    font-weight: 500;
  }

  .resume-button {
    background: red;
    color: #000;
    padding: 8px 15px;
    border-radius: 10px;
    font-weight: bold;
    text-decoration: none;
  }

  .hero {
    padding: 40px 20px;
  }

  .hero h1 {
    font-size: 2.5em;
    margin: 30px 0 10px;
  }

  .hero h2 {
    font-size: 1.8em;
    color: #aaa;
    margin-bottom: 30px;
  }

  .hero-img {
    width: 400px;
    height: 300px;
    border-radius: 20px;
    object-fit: cover;
    box-shadow: 0 0 20px rgba(255, 255, 255, 0.1);
    transition: transform 0.3s ease;
  }

  .hero-img:hover {
    transform: scale(1.09);
  }

  section {
    padding: 60px 20px;
    max-width: 1000px;
    margin: auto;
  }

  h2 {
    text-align: center;
    font-size: 2em;
    margin-bottom: 20px;
    color: #fff;
  }

  p {
    font-size: 1.1em;
    color: #ccc;
  }

  ul {
    padding-left: 20px;
  }

  li {
    color: #ccc;
    margin-bottom: 10px;
  }

  a {
    color: #00d8ff;
    text-decoration: none;
  }

  #tools {
    padding: 50px 20px;
    background-color: #111;
    text-align: center;
  }

  .tools-grid {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 30px;
    margin-top: 30px;
  }

  .tool-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 120px;
    transition: transform 0.3s ease;
  }

  .tool-item:hover {
    transform: scale(1.1);
  }

  .tool-item img {
    width: 60px;
    height: 60px;
    object-fit: contain;
    margin-bottom: 10px;
  }

  .tool-item span {
    font-size: 1em;
    color: #ccc;
  }

  .projects-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
  }

  .project-card {
    background: #1a1a1a;
    border-radius: 16px;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .project-card:hover {
    transform: scale(1.05);
  }

  .project-card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
  }

  .project-card .info {
    padding: 20px;
  }

  .project-card .info h3 {
    margin: 0 0 10px;
  }

  .project-card .info p {
    color: #ccc;
  }

  .project-card .tags {
    margin-top: 10px;
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
  }

  .project-card .tags span {
    background: #333;
    padding: 5px 10px;
    border-radius: 10px;
    font-size: 0.9em;
  }

  .world-map {
    display: block;
    max-width: 100%;
    height: 400px;
    margin: 30px auto 0;
    border-radius: 12px;
    box-shadow: 0 0 20px rgba(255, 255, 255, 0.05);
    object-fit: contain;
    transition: transform 0.3s ease;
  }

  .world-map:hover {
    transform: scale(1.05);
  }

  #contact {
    padding: 2rem;
    border-radius: 1rem;
    max-width: 800px;
    margin: 2rem auto;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    background-color: #111;
    padding-left: 20px;
  }

  #contact h2 {
    text-align: center;
    margin-bottom: 1.5rem;
    font-size: 2rem;
    color: #fff;
  }

  .contact {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 1.5rem;
  }

  .contact p {
    margin: 0;
  }

  .contact i {
    font-size: 1.5rem;
    color: #0d6efd;
    transition: color 0.3s ease, transform 0.3s ease;
  }

  .contact i:hover {
    color: red;
    transform: scale(1.2);
  }

  .contact a {
    display: inline-block;
    text-decoration: none;
  }

  @media (max-width: 768px) {
    .navbar {
      flex-direction: column;
      align-items: flex-start;
    }

    .nav-links {
      flex-direction: column;
      align-items: flex-start;
      gap: 10px;
      margin-top: 10px;
      text-align: left;
    }

    .hero-img {
      width: 180px;
      height: 220px;
    }

    .projects-grid {
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    }

    body {
      padding-top: 90px; /* Adjusted for smaller navbar on mobile */
    }
  }

  .containerx p {
    padding-left: 50px;
    font-size: 1.2rem;
    max-width: 700px;
    margin: 0 auto;
    line-height: 1.6;
    text-align: center;
  }

  .about p {
    padding-left: 5rem;
  }

  footer p {
    padding-left: 30rem;
  }

  .location-date {
    padding-left: 2.5rem;
  }

  .bullet {
    padding-left: 3rem;
  }

  .role {
    padding-left: 2.5rem;
  }

  .div h3 a {
    padding-left: 2.5rem;
  }

  .pp {
    padding-left: 17rem;
  }

  .experience-header img {
    padding-left: 2.5rem;
  }
  </style>
</head>
<body>
  <header>
    <nav class="navbar">
      <div class="brand">
        <div class="nav-pic">
           <img src="mb.jpg" alt="Benjamin" class="hero-img">
        </div>
        <span>MANZIBENJAMIN</span>
      </div>
      <ul class="nav-links">
        <li><a href="#about">Home</a></li>
        <li><a href="work1.php">Projects</a></li>
        <li><a href="Experience.php">Experience</a></li>
        <li><a href="ok1.php">Get in touch</a></li>
        <li><a href="Benjamin-CV.pdf" class="resume-button"download>Resume</a></li>
      </ul>
    </nav>
    <div class="hero">
      <h1>Hello <span>👋</span>, I'm <strong>Benjamin</strong></h1>
      <h2>and I'm a Full Stack Developer</h2>
      
    </div>
  </header>

   

  <section id="contact">
    <h2>Get in Touch</h2>
    <div class="contact">
      <p><a href="mailto:manzibenjamin09@gmail.com" target="_blank"><i class="fas fa-envelope"></i></a></p>
      <p><a href="https://www.linkedin.com/in/manzibenjamin" target="_blank"><i class="fab fa-linkedin"></i></a></p>
      <p><a href="https://github.com/benjamin1000135" target="_blank"><i class="fab fa-github"></i></a></p>
      <p><a href="https://instagram.com/benjamin_1_manzi" target="_blank"><i class="fab fa-instagram"></i></a></p>
      <p><a href="https://twitter.com/benjamin_manzi" target="_blank"><i class="fab fa-x-twitter"></i></a></p>
      <p><a href="https://facebook.com/Benjamin's Dollar" target="_blank"><i class="fab fa-facebook"></i></a></p>
      <p><a href="https://wa.me/+250798452955" target="_blank"><i class="fab fa-whatsapp"></i></a></p>
    </div>
  </section>

  <footer>
    <p>© 2025 Benjamin. All rights reserved.</p>
  </footer>
</body>
</html>