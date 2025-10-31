<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Benjamin Portfolio - Full Stack Developer</title>
  <meta name="description" content="Benjamin - Full Stack Developer specializing in React, Node.js, and modern web technologies. View my projects and experience.">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    :root {
      --primary-color: #00d8ff;
      --secondary-color: #ff3333;
      --bg-dark: #111;
      --bg-card: #1a1a1a;
      --text-light: #ccc;
      --text-white: #fff;
      --border-color: #444;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: var(--bg-dark);
      color: var(--text-white);
      line-height: 1.6;
      padding-top: 70px;
    }

    /* Header & Navigation */
    header {
      background-color: #000;
      color: var(--text-white);
      text-align: center;
    }

    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 30px;
      border-bottom: 1px solid var(--border-color);
      max-width: 1200px;
      margin: 0 auto;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      background-color: #000;
      z-index: 1000;
      transition: all 0.3s ease;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 10px;
      font-weight: bold;
      font-size: 1.2em;
      z-index: 1001;
    }

    .nav-pic {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid white;
      background-color: #333;
    }

    .nav-pic img {
      width: 100%;
      height: 100%;
      border-radius: 50%;
      display: block;
    }

    .nav-links {
      list-style: none;
      display: flex;
      gap: 30px;
      align-items: center;
      transition: all 0.3s ease;
    }

    .nav-links li a {
      color: var(--text-white);
      text-decoration: none;
      font-weight: 500;
      transition: color 0.3s ease;
    }

    .nav-links li a:hover {
      color: var(--primary-color);
    }

    .resume-button {
      background: var(--secondary-color);
      color: #000;
      padding: 8px 15px;
      border-radius: 10px;
      font-weight: bold;
      text-decoration: none;
      transition: background 0.3s ease;
    }

    .resume-button:hover {
      background: #ff5555;
    }

    /* Mobile Menu Toggle */
    .menu-toggle {
      display: none;
      flex-direction: column;
      cursor: pointer;
      z-index: 1001;
    }

    .menu-toggle span {
      height: 3px;
      width: 25px;
      background: var(--text-white);
      margin-bottom: 5px;
      border-radius: 2px;
      transition: all 0.3s ease;
    }

    /* Hero Section */
    .hero {
      padding: 40px 20px;
      text-align: center;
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
      max-width: 90%;
      height: 300px;
      border-radius: 20px;
      object-fit: cover;
      box-shadow: 0 0 20px rgba(255, 255, 255, 0.1);
      transition: transform 0.3s ease;
    }

    .hero-img:hover {
      transform: scale(1.05);
    }

    /* Sections */
    section {
      padding: 60px 20px;
      max-width: 1200px;
      margin: auto;
    }

    h2 {
      text-align: center;
      font-size: 2em;
      margin-bottom: 20px;
      color: var(--text-white);
    }

    p {
      font-size: 1.1em;
      color: var(--text-light);
    }

    ul {
      padding-left: 20px;
    }

    li {
      color: var(--text-light);
      margin-bottom: 10px;
    }

    a {
      color: var(--primary-color);
      text-decoration: none;
    }

    /* Tools Section */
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
      color: var(--text-light);
    }

    /* Projects Section */
    .projects-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 20px;
    }

    .project-card {
      background: var(--bg-card);
      border-radius: 16px;
      overflow: hidden;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      cursor: pointer;
    }

    .project-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 10px 20px rgba(255, 255, 255, 0.1);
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
      color: var(--text-light);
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

    .project-links {
      display: flex;
      gap: 10px;
      margin-top: 15px;
    }

    .project-link {
      background: var(--primary-color);
      color: #000;
      padding: 8px 15px;
      border-radius: 5px;
      font-size: 0.9em;
      font-weight: bold;
      transition: background 0.3s ease;
    }

    .project-link:hover {
      background: #00b8e6;
    }

    /* Experience Section */
    .experience-card {
      background: var(--bg-card);
      border-radius: 12px;
      padding: 20px;
      margin-bottom: 20px;
      transition: transform 0.3s ease;
    }

    .experience-card:hover {
      transform: translateY(-5px);
    }

    .experience-header {
      display: flex;
      align-items: center;
      margin-bottom: 10px;
    }

    .experience-header h3 {
      margin: 0;
    }

    .experience-header h3 a {
      color: var(--primary-color);
      text-decoration: none;
    }

    .role {
      color: #aaa;
      font-style: italic;
      margin-left: 10px;
    }

    .location-date {
      color: var(--text-light);
      margin-bottom: 15px;
    }

    .bullet {
      display: flex;
      align-items: flex-start;
      margin-bottom: 8px;
    }

    .bullet-icon {
      margin-right: 10px;
      color: var(--primary-color);
    }

    .pp {
      text-align: center;
      margin-bottom: 30px;
    }

    .containerx p {
      font-size: 1.2rem;
      max-width: 700px;
      margin: 0 auto;
      line-height: 1.6;
      text-align: center;
    }

    .about p {
      text-align: center;
      max-width: 700px;
      margin: 0 auto;
    }

    /* World Map Section */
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
      transform: scale(1.02);
    }

    /* Contact Section */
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
      color: var(--text-white);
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
      color: var(--primary-color);
      transition: color 0.3s ease, transform 0.3s ease;
    }

    .contact i:hover {
      color: var(--secondary-color);
      transform: scale(1.2);
    }

    .contact a {
      display: inline-block;
      text-decoration: none;
    }

    /* Footer */
    footer {
      text-align: center;
      padding: 20px 0;
      background: #000;
      margin-top: 40px;
    }

    /* Dark/Light Mode Toggle */
    .theme-toggle {
      position: fixed;
      bottom: 20px;
      right: 20px;
      background: var(--primary-color);
      color: #000;
      border: none;
      border-radius: 50%;
      width: 50px;
      height: 50px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.2rem;
      z-index: 1000;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    }

    /* 404 Page Styles */
    .error-page {
      display: none;
      text-align: center;
      padding: 100px 20px;
      max-width: 800px;
      margin: 0 auto;
    }

    .error-page h1 {
      font-size: 8em;
      margin: 0;
      color: var(--secondary-color);
    }

    .error-page h2 {
      font-size: 2em;
      margin: 20px 0;
    }

    .error-page p {
      font-size: 1.2em;
      margin-bottom: 30px;
    }

    .back-home {
      display: inline-block;
      background: var(--primary-color);
      color: #000;
      padding: 12px 25px;
      border-radius: 8px;
      font-weight: bold;
      text-decoration: none;
      transition: background 0.3s ease;
    }

    .back-home:hover {
      background: #00b8e6;
    }

  /* Skills Section with Animations */
#skills {
  padding: 80px 20px;
  background: linear-gradient(135deg, #111 0%, #1a1a1a 100%);
  text-align: center;
  position: relative;
  overflow: hidden;
}

#skills::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 2px;
  background: linear-gradient(90deg, transparent, var(--primary-color), transparent);
  animation: shimmer 3s infinite;
}

@keyframes shimmer {
  0%, 100% { opacity: 0.5; }
  50% { opacity: 1; }
}

.skills-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 30px;
  margin-top: 50px;
  perspective: 1000px;
}

.skill-category {
  background: linear-gradient(145deg, #1a1a1a, #222);
  padding: 30px 25px;
  border-radius: 20px;
  box-shadow: 
    0 10px 30px rgba(0, 0, 0, 0.3),
    0 0 0 1px rgba(255, 255, 255, 0.05);
  transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
  position: relative;
  overflow: hidden;
  opacity: 0;
  transform: translateY(50px) rotateX(10deg);
  animation: skillCardEntrance 0.8s ease forwards;
}

.skill-category:nth-child(1) { animation-delay: 0.1s; }
.skill-category:nth-child(2) { animation-delay: 0.2s; }
.skill-category:nth-child(3) { animation-delay: 0.3s; }
.skill-category:nth-child(4) { animation-delay: 0.4s; }

@keyframes skillCardEntrance {
  to {
    opacity: 1;
    transform: translateY(0) rotateX(0);
  }
}

.skill-category::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(0, 216, 255, 0.1), transparent);
  transition: left 0.6s ease;
}

.skill-category:hover::before {
  left: 100%;
}

.skill-category:hover {
  transform: translateY(-10px) scale(1.02);
  box-shadow: 
    0 20px 40px rgba(0, 0, 0, 0.4),
    0 0 0 1px var(--primary-color),
    0 0 20px rgba(0, 216, 255, 0.2);
}

.skill-category h3 {
  margin-bottom: 20px;
  color: var(--primary-color);
  font-size: 1.4em;
  position: relative;
  display: inline-block;
}

.skill-category h3::after {
  content: '';
  position: absolute;
  bottom: -8px;
  left: 50%;
  transform: translateX(-50%);
  width: 40px;
  height: 2px;
  background: var(--primary-color);
  transition: width 0.3s ease;
}

.skill-category:hover h3::after {
  width: 80px;
}

.skill-items {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
  justify-content: center;
}

.skill-item {
  background: linear-gradient(135deg, #333, #444);
  padding: 10px 18px;
  border-radius: 25px;
  font-size: 0.9em;
  font-weight: 500;
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
  border: 1px solid transparent;
  animation: skillItemPop 0.6s ease-out backwards;
}

.skill-item:nth-child(1) { animation-delay: 0.5s; }
.skill-item:nth-child(2) { animation-delay: 0.6s; }
.skill-item:nth-child(3) { animation-delay: 0.7s; }
.skill-item:nth-child(4) { animation-delay: 0.8s; }
.skill-item:nth-child(5) { animation-delay: 0.9s; }
.skill-item:nth-child(6) { animation-delay: 1.0s; }

@keyframes skillItemPop {
  0% {
    opacity: 0;
    transform: scale(0.8) translateY(20px);
  }
  70% {
    transform: scale(1.05);
  }
  100% {
    opacity: 1;
    transform: scale(1) translateY(0);
  }
}

.skill-item:hover {
  background: linear-gradient(135deg, var(--primary-color), #00b8e6);
  color: #000;
  transform: translateY(-3px) scale(1.05);
  box-shadow: 0 8px 20px rgba(0, 216, 255, 0.3);
  border-color: var(--primary-color);
}

.skill-item::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
  transition: left 0.5s ease;
}

.skill-item:hover::before {
  left: 100%;
}

/* Blog Section Styles */
#blog {
  padding: 80px 20px;
  background: var(--bg-dark);
  position: relative;
}

#blog::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 1px;
  background: linear-gradient(90deg, transparent, var(--border-color), transparent);
}

.blog-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
  gap: 30px;
  margin-top: 50px;
}

.blog-card {
  background: linear-gradient(145deg, #1a1a1a, #222);
  border-radius: 16px;
  padding: 30px;
  transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
  position: relative;
  overflow: hidden;
  border: 1px solid transparent;
  opacity: 0;
  transform: translateY(30px);
  animation: blogCardEntrance 0.8s ease forwards;
}

.blog-card:nth-child(1) { animation-delay: 0.1s; }
.blog-card:nth-child(2) { animation-delay: 0.2s; }
.blog-card:nth-child(3) { animation-delay: 0.3s; }

@keyframes blogCardEntrance {
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.blog-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 4px;
  height: 100%;
  background: linear-gradient(180deg, var(--primary-color), var(--secondary-color));
  transform: scaleY(0);
  transition: transform 0.4s ease;
}

.blog-card:hover::before {
  transform: scaleY(1);
}

.blog-card:hover {
  transform: translateY(-10px);
  border-color: rgba(0, 216, 255, 0.2);
  box-shadow: 
    0 20px 40px rgba(0, 0, 0, 0.3),
    0 0 30px rgba(0, 216, 255, 0.1);
}

.blog-card h3 {
  margin-bottom: 15px;
  color: var(--text-white);
  font-size: 1.3em;
  line-height: 1.4;
  position: relative;
  z-index: 1;
}

.date {
  color: var(--primary-color);
  font-size: 0.9em;
  font-weight: 600;
  margin-bottom: 15px;
  display: block;
  position: relative;
  z-index: 1;
}

.blog-card p {
  color: var(--text-light);
  margin-bottom: 20px;
  line-height: 1.6;
  position: relative;
  z-index: 1;
}

.blog-link {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  color: var(--primary-color);
  font-weight: 600;
  text-decoration: none;
  transition: all 0.3s ease;
  position: relative;
  z-index: 1;
}

.blog-link::after {
  content: '→';
  transition: transform 0.3s ease;
}

.blog-link:hover {
  color: var(--secondary-color);
  gap: 12px;
}

.blog-link:hover::after {
  transform: translateX(5px);
}

/* Testimonials Section */
#testimonials {
  padding: 80px 20px;
  background: linear-gradient(135deg, #1a1a1a 0%, #111 100%);
  position: relative;
}

.testimonials-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
  gap: 30px;
  margin-top: 50px;
  position: relative;
}

.testimonial-card {
  background: linear-gradient(145deg, #222, #1a1a1a);
  border-radius: 20px;
  padding: 40px 30px 30px;
  position: relative;
  transition: all 0.4s ease;
  border: 1px solid transparent;
  opacity: 0;
  transform: translateY(30px) scale(0.95);
  animation: testimonialEntrance 0.8s ease forwards;
}

.testimonial-card:nth-child(1) { animation-delay: 0.1s; }
.testimonial-card:nth-child(2) { animation-delay: 0.2s; }
.testimonial-card:nth-child(3) { animation-delay: 0.3s; }

@keyframes testimonialEntrance {
  to {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}

.testimonial-card::before {
  content: """;
  font-size: 120px;
  color: var(--primary-color);
  position: absolute;
  top: -20px;
  left: 20px;
  opacity: 0.1;
  font-family: serif;
  line-height: 1;
  transition: all 0.4s ease;
}

.testimonial-card:hover::before {
  opacity: 0.2;
  transform: scale(1.1);
}

.testimonial-card::after {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  border-radius: 20px;
  background: linear-gradient(135deg, transparent, rgba(0, 216, 255, 0.05), transparent);
  opacity: 0;
  transition: opacity 0.4s ease;
}

.testimonial-card:hover::after {
  opacity: 1;
}

.testimonial-card:hover {
  transform: translateY(-8px) scale(1.02);
  border-color: rgba(0, 216, 255, 0.3);
  box-shadow: 
    0 20px 40px rgba(0, 0, 0, 0.4),
    0 0 30px rgba(0, 216, 255, 0.1);
}

.testimonial-text {
  font-style: italic;
  margin-bottom: 25px;
  color: var(--text-light);
  line-height: 1.7;
  font-size: 1.05em;
  position: relative;
  z-index: 1;
}

.testimonial-author {
  font-weight: bold;
  color: var(--text-white);
  font-size: 1.1em;
  margin-bottom: 5px;
  position: relative;
  z-index: 1;
}

.testimonial-role {
  color: var(--primary-color);
  font-size: 0.9em;
  position: relative;
  z-index: 1;
}

/* Dark/Light Mode Toggle Styles */
:root {
  --primary-color: #00d8ff;
  --secondary-color: #ff3333;
  --bg-dark: #111;
  --bg-card: #1a1a1a;
  --text-light: #ccc;
  --text-white: #fff;
  --border-color: #444;
}

body.light-theme {
  --bg-dark: #f8f9fa;
  --bg-card: #ffffff;
  --text-white: #2d3748;
  --text-light: #4a5568;
  --border-color: #e2e8f0;
  background-color: var(--bg-dark);
}

body.light-theme .navbar {
  background: #ffffff;
  border-bottom-color: var(--border-color);
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

body.light-theme .nav-links li a {
  color: var(--text-white);
}

body.light-theme .skill-category,
body.light-theme .blog-card,
body.light-theme .testimonial-card,
body.light-theme .experience-card,
body.light-theme .project-card {
  background: linear-gradient(145deg, #ffffff, #f8f9fa);
  box-shadow: 
    0 10px 30px rgba(0, 0, 0, 0.1),
    0 0 0 1px rgba(0, 0, 0, 0.05);
}

body.light-theme .skill-category:hover,
body.light-theme .blog-card:hover,
body.light-theme .testimonial-card:hover,
body.light-theme .experience-card:hover,
body.light-theme .project-card:hover {
  box-shadow: 
    0 20px 40px rgba(0, 0, 0, 0.15),
    0 0 0 1px var(--primary-color),
    0 0 20px rgba(0, 216, 255, 0.1);
}

body.light-theme .skill-item {
  background: linear-gradient(135deg, #e2e8f0, #f7fafc);
  color: var(--text-white);
}

body.light-theme .skill-item:hover {
  background: linear-gradient(135deg, var(--primary-color), #00b8e6);
  color: #000;
}

body.light-theme #skills,
body.light-theme #testimonials {
  background: linear-gradient(135deg, #f8f9fa 0%, #e2e8f0 100%);
}

body.light-theme #blog {
  background: var(--bg-dark);
}

body.light-theme #blog::before {
  background: linear-gradient(90deg, transparent, var(--border-color), transparent);
}

.theme-toggle {
  position: fixed;
  bottom: 25px;
  right: 25px;
  background: var(--primary-color);
  color: #000;
  border: none;
  border-radius: 50%;
  width: 55px;
  height: 55px;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.3rem;
  z-index: 1000;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
  transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.theme-toggle:hover {
  transform: scale(1.1) rotate(15deg);
  box-shadow: 0 6px 25px rgba(0, 216, 255, 0.4);
}

.theme-toggle:active {
  transform: scale(0.95);
}

/* Mobile Responsive for New Sections */
@media (max-width: 768px) {
  .skills-grid {
    grid-template-columns: 1fr;
    gap: 20px;
  }
  
  .blog-grid {
    grid-template-columns: 1fr;
    gap: 20px;
  }
  
  .testimonials-grid {
    grid-template-columns: 1fr;
    gap: 20px;
  }
  
  .skill-category,
  .blog-card,
  .testimonial-card {
    padding: 25px 20px;
  }
  
  .theme-toggle {
    bottom: 20px;
    right: 20px;
    width: 50px;
    height: 50px;
    font-size: 1.2rem;
  }
}

@media (max-width: 480px) {
  #skills,
  #blog,
  #testimonials {
    padding: 60px 15px;
  }
  
  .skill-category,
  .blog-card,
  .testimonial-card {
    padding: 20px 15px;
  }
  
  .skill-items {
    gap: 8px;
  }
  
  .skill-item {
    padding: 8px 15px;
    font-size: 0.85em;
  }
}
    /* Filter buttons for projects */
    .filter-buttons {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 10px;
      margin-bottom: 30px;
    }

    .filter-btn {
      background: #333;
      color: var(--text-white);
      border: none;
      padding: 8px 15px;
      border-radius: 20px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .filter-btn.active {
      background: var(--primary-color);
      color: #000;
    }

    /* Mobile Responsive Styles */
    @media (max-width: 768px) {
      .navbar {
        padding: 15px 20px;
        flex-wrap: wrap;
      }

      .menu-toggle {
        display: flex;
      }

      .nav-links {
        position: fixed;
        top: 70px;
        left: 0;
        width: 100%;
        background: #000;
        flex-direction: column;
        padding: 20px;
        gap: 15px;
        transform: translateY(-100%);
        opacity: 0;
        visibility: hidden;
        border-bottom: 1px solid var(--border-color);
      }

      .nav-links.active {
        transform: translateY(0);
        opacity: 1;
        visibility: visible;
      }

      .nav-links li {
        width: 100%;
        text-align: center;
      }

      .nav-links li a {
        display: block;
        padding: 10px;
      }

      .hero-img {
        width: 280px;
        height: 220px;
      }

      .projects-grid {
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      }

      body {
        padding-top: 70px;
      }
      
      .experience-header {
        flex-direction: column;
        align-items: flex-start;
      }
      
      .role {
        margin-left: 0;
        margin-top: 5px;
      }
      
      .error-page h1 {
        font-size: 5em;
      }

      .tools-grid {
        gap: 20px;
      }

      .tool-item {
        width: 100px;
      }

      .hero h1 {
        font-size: 2em;
      }

      .hero h2 {
        font-size: 1.5em;
      }

      section {
        padding: 40px 15px;
      }
    }

    @media (max-width: 480px) {
      .hero h1 {
        font-size: 1.8em;
      }

      .hero h2 {
        font-size: 1.3em;
      }

      .hero-img {
        width: 250px;
        height: 200px;
      }

      .project-card .info {
        padding: 15px;
      }

      .filter-buttons {
        gap: 5px;
      }

      .filter-btn {
        padding: 6px 12px;
        font-size: 0.9em;
      }
    }
  </style>
</head>

<body>
  <header>
    <nav class="navbar">
      <div class="brand">
        <div class="nav-pic">
          <img src="https://via.placeholder.com/40?text=Avatar" alt="Benjamin" onerror="this.src='mb.jpg'">
        </div>
        <span>MANZIBENJAMIN</span>
      </div>
      
      <div class="menu-toggle" id="mobile-menu">
        <span></span>
        <span></span>
        <span></span>
      </div>
      
      <ul class="nav-links" id="nav-links">
        <li><a href="#about">Home</a></li>
        <li><a href="#skills">Skills</a></li>
        <li><a href="#projects">Projects</a></li>
        <li><a href="#experience">Experience</a></li>
        <li><a href="#blog">Blog</a></li>
        <li><a href="#testimonials">Testimonials</a></li>
        <li><a href="#contact">Contact</a></li>
        <li><a href="Benjamin-CV.pdf" class="resume-button" download>Resume</a></li>
      </ul>
    </nav>
    <div class="hero">
      <h1>Hello <span>👋</span>, I'm <strong>Benjamin</strong></h1>
      <h2>Full Stack Developer & Problem Solver</h2>
      <img src="mb.jpg" alt="Benjamin - Full Stack Developer" class="hero-img">
    </div>
  </header>

  <section class="about" id="about">
    <h2>About Me</h2>
    <p>I'm a passionate Full Stack Developer with a strong foundation in both front-end and back-end development. I specialize in creating efficient, scalable web applications using modern technologies. With experience across multiple frameworks and a commitment to clean code, I enjoy solving complex problems and building user-friendly solutions.</p>
    <p>When I'm not coding, you can find me contributing to open-source projects, writing technical blogs, or exploring new technologies in the ever-evolving web development landscape.</p>
  </section>

  <section id="skills">
    <h2>Skills & Technologies</h2>
    <div class="skills-grid">
      <div class="skill-category">
        <h3>Frontend</h3>
        <div class="skill-items">
          <span class="skill-item">HTML5</span>
          <span class="skill-item">CSS3</span>
          <span class="skill-item">JavaScript</span>
          <span class="skill-item">TypeScript</span>
          <span class="skill-item">React</span>
          <span class="skill-item">Responsive Design</span>
        </div>
      </div>
      <div class="skill-category">
        <h3>Backend</h3>
        <div class="skill-items">
          <span class="skill-item">Node.js</span>
          <span class="skill-item">PHP</span>
          <span class="skill-item">Python</span>
          <span class="skill-item">Express</span>
          <span class="skill-item">REST APIs</span>
          <span class="skill-item">GraphQL</span>
        </div>
      </div>
      <div class="skill-category">
        <h3>Databases</h3>
        <div class="skill-items">
          <span class="skill-item">MySQL</span>
          <span class="skill-item">PostgreSQL</span>
          <span class="skill-item">MongoDB</span>
          <span class="skill-item">Redis</span>
        </div>
      </div>
      <div class="skill-category">
        <h3>Tools & Others</h3>
        <div class="skill-items">
          <span class="skill-item">Git</span>
          <span class="skill-item">Docker</span>
          <span class="skill-item">Linux</span>
          <span class="skill-item">AWS</span>
          <span class="skill-item">Jest</span>
          <span class="skill-item">Webpack</span>
        </div>
      </div>
    </div>
  </section>

  <section id="projects">
    <h2>Projects</h2>
    <p style="text-align: center; font-size: 1.2em;">Below are some of the projects I have worked on.</p>
    
    <div class="filter-buttons">
      <button class="filter-btn active" data-filter="all">All</button>
      <button class="filter-btn" data-filter="frontend">Frontend</button>
      <button class="filter-btn" data-filter="backend">Backend</button>
      <button class="filter-btn" data-filter="fullstack">Full Stack</button>
    </div>
    
    <div class="projects-grid">
      <div class="project-card" data-category="fullstack">
        <img src="2.jpg" alt="Farmer to Client Website">
        <div class="info">
          <h3>Farmer to Client Website</h3>
          <p>Website that connects Farmers directly to Clients, eliminating middlemen and improving market access for local farmers.</p>
          <div class="tags">
            <span>HTML</span><span>CSS</span><span>PHP</span><span>MySQL</span>
          </div>
          <div class="project-links">
            <a href="http://localhost/farmer-client/" class="project-link" target="_blank">Live Demo</a>
            <a href="https://github.com/benjamin1000135/farmer-client" class="project-link" target="_blank">Source Code</a>
          </div>
        </div>
      </div>

      <div class="project-card" data-category="fullstack">
        <img src="ecom.png" alt="E-commerce Website">
        <div class="info">
          <h3>E-commerce Website</h3>
          <p>Full-featured e-commerce platform with product catalog, shopping cart, user authentication, and payment integration.</p>
          <div class="tags">
            <span>React</span><span>Node.js</span><span>MongoDB</span><span>Stripe API</span>
          </div>
          <div class="project-links">
            <a href="http://localhost/Angle/" class="project-link" target="_blank">Live Demo</a>
            <a href="https://github.com/benjamin1000135/ecommerce" class="project-link" target="_blank">Source Code</a>
          </div>
        </div>
      </div>

      <div class="project-card" data-category="fullstack">
        <img src="xx.png" alt="Student Dashboard">
        <div class="info">
          <h3>Student Dashboard</h3>
          <p>Comprehensive dashboard for event management students with course tracking, assignment submission, and progress monitoring.</p>
          <div class="tags">
            <span>HTML</span><span>CSS</span><span>PHP</span><span>JavaScript</span>
          </div>
          <div class="project-links">
            <a href="http://localhost/student-dashboard/" class="project-link" target="_blank">Live Demo</a>
            <a href="https://github.com/benjamin1000135/student-dashboard" class="project-link" target="_blank">Source Code</a>
          </div>
        </div>
      </div>

      <div class="project-card" data-category="frontend">
        <img src="psn.png" alt="Personal Portfolio">
        <div class="info">
          <h3>Personal Portfolio</h3>
          <p>Responsive portfolio website showcasing my projects, skills, and experience with modern design and smooth animations.</p>
          <div class="tags">
            <span>HTML</span><span>CSS</span><span>JavaScript</span><span>Responsive Design</span>
          </div>
          <div class="project-links">
            <a href="http://localhost/portfolio/" class="project-link" target="_blank">Live Demo</a>
            <a href="https://github.com/benjamin1000135/portfolio" class="project-link" target="_blank">Source Code</a>
          </div>
        </div>
      </div>

      <div class="project-card" data-category="fullstack">
        <img src="mkm.png" alt="Weather Dashboard">
        <div class="info">
          <h3>Weather Dashboard</h3>
          <p>Real-time weather analysis dashboard with data visualization, forecasts, and historical weather patterns.</p>
          <div class="tags">
            <span>React</span><span>Node.js</span><span>API Integration</span><span>Chart.js</span>
          </div>
          <div class="project-links">
            <a href="http://localhost/manzi1benjamin/saltel/weather-dashboard.php" class="project-link" target="_blank">Live Demo</a>
            <a href="https://github.com/benjamin1000135/weather-dashboard" class="project-link" target="_blank">Source Code</a>
          </div>
        </div>
      </div>

      <div class="project-card" data-category="backend">
        <img src="bt1.png" alt="Bet Application">
        <div class="info">
          <h3>Bet Application</h3>
          <p>Backend system for a betting application with user management, transaction processing, and real-time updates.</p>
          <div class="tags">
            <span>Node.js</span><span>Express</span><span>MongoDB</span><span>Socket.io</span>
          </div>
          <div class="project-links">
            <a href="http://localhost/benjamin/" class="project-link" target="_blank">Live Demo</a>
            <a href="https://github.com/benjamin1000135/bet-app" class="project-link" target="_blank">Source Code</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="tools">
    <h2>Tools and Platforms</h2>
    <div class="tools-grid">
      <div class="tool-item"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg" alt="HTML5"><span>HTML5</span></div>
      <div class="tool-item"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg" alt="CSS3"><span>CSS3</span></div>
      <div class="tool-item"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/javascript/javascript-original.svg" alt="JavaScript"><span>JavaScript</span></div>
      <div class="tool-item"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/typescript/typescript-original.svg" alt="TypeScript"><span>TypeScript</span></div>
      <div class="tool-item"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/react/react-original.svg" alt="React"><span>React</span></div>
      <div class="tool-item"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/nodejs/nodejs-original.svg" alt="Node.js"><span>Node.js</span></div>
      <div class="tool-item"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg" alt="PHP"><span>PHP</span></div>
      <div class="tool-item"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mysql/mysql-original.svg" alt="MySQL"><span>MySQL</span></div>
      <div class="tool-item"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/postgresql/postgresql-original.svg" alt="PostgreSQL"><span>PostgreSQL</span></div>
      <div class="tool-item"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mongodb/mongodb-original.svg" alt="MongoDB"><span>MongoDB</span></div>
      <div class="tool-item"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/git/git-original.svg" alt="Git"><span>Git</span></div>
      <div class="tool-item"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/linux/linux-original.svg" alt="Linux"><span>Linux</span></div>
      <div class="tool-item"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/docker/docker-original.svg" alt="Docker"><span>Docker</span></div>
      <div class="tool-item"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/aws/aws-original.svg" alt="AWS"><span>AWS</span></div>
    </div>
  </section>

  <section class="section" id="experience">
    <h2>Experience</h2>
    <div class="pp">
      <p>Below is a summary of my recent relevant technical experience.</p>
    </div>

    <div class="experience-card">
      <div class="experience-header">
        <div class="div">
          <h3><a href="https://codeofafrica.com" target="_blank" rel="noopener noreferrer">Code of Africa</a></h3>
          <div class="role">Full-stack Engineer</div>
        </div>
      </div>
      <div class="location-date">Kigali, Rwanda – Onsite [June 2021 – PRESENT]</div>
      <div class="bullet"><span class="bullet-icon">✔️</span>Written unit tests to ensure seamless and reliable functionality of the frontend, enhancing overall application stability</div>
      <div class="bullet"><span class="bullet-icon">✔️</span>Ensured uniform code standards across various website templates, enhancing maintainability</div>
      <div class="bullet"><span class="bullet-icon">✔️</span>Resolved backend issues and bugs, significantly enhancing user experience by improving system reliability and performance</div>
      <div class="bullet"><span class="bullet-icon">✔️</span>Optimized frontend performance for superior user interaction</div>
    </div>
    
    <div class="experience-card">
      <div class="experience-header">
        <div class="div">
          <h3><a href="https://codeofafrica.com" target="_blank" rel="noopener noreferrer">Sinc today</a></h3>
          <div class="role">Full-stack Engineer</div>
        </div>
      </div>
      <div class="location-date">Kigali, Rwanda – Onsite [Oct 2024 – PRESENT]</div>
      <div class="bullet"><span class="bullet-icon">✔️</span>Collaborated with a team of professionals to develop modern day software that largely improved my overall technical skills</div>
      <div class="bullet"><span class="bullet-icon">✔️</span>Collaborated on developing a user-friendly organizer dashboard for effective event management.</div>
      <div class="bullet"><span class="bullet-icon">✔️</span>Collaborated on developing an event explore page enabling users to discover events and make reservations</div>
    </div>

    <div class="experience-card">
      <div class="experience-header">
        <div class="div">
          <h3><a href="https://codeofafrica.com" target="_blank" rel="noopener noreferrer">Andela Technical Leadership Program</a></h3>
          <div class="role">Full-stack Engineer</div>
        </div>
      </div>
      <div class="location-date">Kigali, Rwanda – Onsite [March 2023 – PRESENT]</div>
      <div class="bullet"><span class="bullet-icon">✔️</span>Written unit and integration tests for both Frontend and Backend</div>
      <div class="bullet"><span class="bullet-icon">✔️</span>Developed my first full-stack personal portfolio as a web developer</div>
      <div class="bullet"><span class="bullet-icon">✔️</span>Participated in weekly team project presentations to technical managers.</div>
      <div class="bullet"><span class="bullet-icon">✔️</span>Made research on world-class technologies used in web development</div>
    </div>

    <div class="experience-card">
      <div class="experience-header">
        <div class="div">
          <h3><a href="https://codeofafrica.com" target="_blank" rel="noopener noreferrer">Consumatech</a></h3>
          <div class="role">Front-end Engineer</div>
        </div>
      </div>
      <div class="location-date">Kigali, Rwanda – Onsite [Oct 2023 – PRESENT]</div>
      <div class="bullet"><span class="bullet-icon">✔️</span>Written unit tests to ensure seamless and reliable functionality of the frontend, enhancing overall application stability</div>
      <div class="bullet"><span class="bullet-icon">✔️</span>Ensured uniform code standards across various website templates, enhancing maintainability</div>
      <div class="bullet"><span class="bullet-icon">✔️</span>Resolved backend issues and bugs, significantly enhancing user experience by improving system reliability and performance</div>
      <div class="bullet"><span class="bullet-icon">✔️</span>Optimized frontend performance for superior user interaction</div>
    </div>

    <div class="experience-card">
      <div class="experience-header">
        <div class="div">
          <h3><a href="https://codeofafrica.com" target="_blank" rel="noopener noreferrer">Saltel Training Centre</a></h3>
          <div class="role">Technical skills</div>
        </div>
      </div>
      <div class="location-date">Kigali, Rwanda – Onsite [April 2025 – PRESENT]</div>
      <div class="bullet"><span class="bullet-icon">✔️</span>Written unit tests to ensure seamless and reliable functionality of the frontend, enhancing overall application stability</div>
      <div class="bullet"><span class="bullet-icon">✔️</span>Help in training for student in intergrated assessment</div>
      <div class="bullet"><span class="bullet-icon">✔️</span>Resolved backend issues and bugs, significantly enhancing user experience by improving system reliability and performance</div>
      <div class="bullet"><span class="bullet-icon">✔️</span>Optimized frontend performance for superior user interaction</div>
    </div>
  </section>

  <section id="blog">
    <h2>Blog & Technical Writing</h2>
    <div class="blog-grid">
      <div class="blog-card">
        <h3>Building Scalable React Applications</h3>
        <div class="date">March 15, 2025</div>
        <p>Best practices for structuring large React applications with maintainable code architecture and performance optimization techniques.</p>
        <a href="#" class="blog-link">Read More →</a>
      </div>
      <div class="blog-card">
        <h3>REST API Design Principles</h3>
        <div class="date">February 28, 2025</div>
        <p>Comprehensive guide to designing clean, efficient RESTful APIs with proper status codes, error handling, and versioning strategies.</p>
        <a href="#" class="blog-link">Read More →</a>
      </div>
      <div class="blog-card">
        <h3>Database Optimization Techniques</h3>
        <div class="date">January 12, 2025</div>
        <p>Exploring indexing, query optimization, and database design patterns to improve application performance and scalability.</p>
        <a href="#" class="blog-link">Read More →</a>
      </div>
    </div>
  </section>

  <section id="testimonials">
    <h2>Testimonials</h2>
    <div class="testimonials-grid">
      <div class="testimonial-card">
        <div class="testimonial-text">
          "Benjamin demonstrated exceptional problem-solving skills and delivered high-quality code ahead of schedule. His attention to detail and commitment to best practices made him a valuable asset to our team."
        </div>
        <div class="testimonial-author">John Doe</div>
        <div class="testimonial-role">CTO, Code of Africa</div>
      </div>
      <div class="testimonial-card">
        <div class="testimonial-text">
          "Working with Benjamin was a pleasure. He quickly understood our requirements and implemented solutions that exceeded our expectations. His full-stack expertise helped us build a robust application."
        </div>
        <div class="testimonial-author">Jane Smith</div>
        <div class="testimonial-role">Product Manager, Sinc Today</div>
      </div>
      <div class="testimonial-card">
        <div class="testimonial-text">
          "Benjamin's ability to tackle complex technical challenges and his dedication to writing clean, maintainable code makes him an outstanding developer. He would be an excellent addition to any engineering team."
        </div>
        <div class="testimonial-author">Robert Johnson</div>
        <div class="testimonial-role">Senior Developer, Andela</div>
      </div>
    </div>
  </section>

  <section class="containerx">
    <h2>Global Access</h2>
    <p>For inquiries or whether it's feedback, collaboration, or just a hello—I'm one click away! Feel free to contact me using the different methods below.</p>
    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/8/80/World_map_-_low_resolution.svg/1024px-World_map_-_low_resolution.svg.png" alt="World Map" class="world-map">
  </section>

  <section id="contact">
    <h2>Get in Touch</h2>
    <div class="contact">
      <p><a href="mailto:manzibenjamin09@gmail.com" target="_blank" aria-label="Email"><i class="fas fa-envelope"></i></a></p>
      <p><a href="https://www.linkedin.com/in/manzibenjamin" target="_blank" aria-label="LinkedIn"><i class="fab fa-linkedin"></i></a></p>
      <p><a href="https://github.com/benjamin1000135" target="_blank" aria-label="GitHub"><i class="fab fa-github"></i></a></p>
      <p><a href="https://instagram.com/benjamin_1_manzi" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a></p>
      <p><a href="https://twitter.com/benjamin_manzi" target="_blank" aria-label="Twitter"><i class="fab fa-x-twitter"></i></a></p>
      <p><a href="https://facebook.com/Benjamin's Dollar" target="_blank" aria-label="Facebook"><i class="fab fa-facebook"></i></a></p>
      <p><a href="https://wa.me/+250798452955" target="_blank" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a></p>
    </div>
  </section>

  <footer>
    <p>© 2025 Benjamin. All rights reserved. | <a href="sitemap.html">Sitemap</a> | <a href="privacy.html">Privacy Policy</a></p>
  </footer>

  <!-- Theme Toggle Button -->
  <button class="theme-toggle" id="theme-toggle" aria-label="Toggle dark/light mode">
    <i class="fas fa-moon"></i>
  </button>

  <!-- 404 Error Page (hidden by default) -->
  <div id="error-page" class="error-page">
    <h1>404</h1>
    <h2>Page Not Found</h2>
    <p>The page you are looking for doesn't exist or has been moved.</p>
    <a href="#" class="back-home" onclick="hideErrorPage()">Back to Home</a>
  </div>

  <script>
    // Mobile Menu Toggle
    const mobileMenu = document.getElementById('mobile-menu');
    const navLinks = document.getElementById('nav-links');

    mobileMenu.addEventListener('click', function() {
      navLinks.classList.toggle('active');
      mobileMenu.classList.toggle('active');
    });

    // Close mobile menu when clicking on a link
    document.querySelectorAll('.nav-links a').forEach(link => {
      link.addEventListener('click', () => {
        navLinks.classList.remove('active');
        mobileMenu.classList.remove('active');
      });
    });

    // Project Filtering
    const filterButtons = document.querySelectorAll('.filter-btn');
    const projectCards = document.querySelectorAll('.project-card');

    filterButtons.forEach(button => {
      button.addEventListener('click', () => {
        // Remove active class from all buttons
        filterButtons.forEach(btn => btn.classList.remove('active'));
        // Add active class to clicked button
        button.classList.add('active');
        
        const filterValue = button.getAttribute('data-filter');
        
        projectCards.forEach(card => {
          if (filterValue === 'all' || card.getAttribute('data-category') === filterValue) {
            card.style.display = 'block';
          } else {
            card.style.display = 'none';
          }
        });
      });
    });

    // Theme Toggle
    const themeToggle = document.getElementById('theme-toggle');
    const themeIcon = themeToggle.querySelector('i');

    themeToggle.addEventListener('click', () => {
      document.body.classList.toggle('light-theme');
      
      if (document.body.classList.contains('light-theme')) {
        themeIcon.classList.remove('fa-moon');
        themeIcon.classList.add('fa-sun');
        document.documentElement.style.setProperty('--bg-dark', '#f5f5f5');
        document.documentElement.style.setProperty('--bg-card', '#ffffff');
        document.documentElement.style.setProperty('--text-white', '#333');
        document.documentElement.style.setProperty('--text-light', '#666');
      } else {
        themeIcon.classList.remove('fa-sun');
        themeIcon.classList.add('fa-moon');
        document.documentElement.style.setProperty('--bg-dark', '#111');
        document.documentElement.style.setProperty('--bg-card', '#1a1a1a');
        document.documentElement.style.setProperty('--text-white', '#fff');
        document.documentElement.style.setProperty('--text-light', '#ccc');
      }
    });

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      });
    });

    // Function to check if a URL exists
    async function checkURL(url) {
      try {
        const response = await fetch(url, { method: 'HEAD' });
        return response.ok;
      } catch (error) {
        return false;
      }
    }

    // Function to show error page
    function showErrorPage() {
      document.getElementById('error-page').style.display = 'block';
      document.querySelector('header').style.display = 'none';
      document.querySelectorAll('section').forEach(section => {
        section.style.display = 'none';
      });
      document.querySelector('footer').style.display = 'none';
      document.querySelector('.theme-toggle').style.display = 'none';
    }

    // Function to hide error page
    function hideErrorPage() {
      document.getElementById('error-page').style.display = 'none';
      document.querySelector('header').style.display = 'block';
      document.querySelectorAll('section').forEach(section => {
        section.style.display = 'block';
      });
      document.querySelector('footer').style.display = 'block';
      document.querySelector('.theme-toggle').style.display = 'flex';
      window.location.href = '#';
    }

    // Function to handle navigation to external pages
    async function navigateToPage(url) {
      const exists = await checkURL(url);
      if (exists) {
        window.location.href = url;
      } else {
        showErrorPage();
      }
    }

    // Add event listeners to project cards
    document.addEventListener('DOMContentLoaded', function() {
      const projectCards = document.querySelectorAll('.project-card');
      projectCards.forEach(card => {
        card.addEventListener('click', function(e) {
          if (!e.target.classList.contains('project-link')) {
            const url = this.querySelector('.project-link').getAttribute('href');
            if (url) {
              e.preventDefault();
              navigateToPage(url);
            }
          }
        });
      });

      // Add event listeners to navigation links
      const navLinks = document.querySelectorAll('.nav-links a');
      navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
          const href = this.getAttribute('href');
          // Only check external links (not anchor links)
          if (href && !href.startsWith('#') && !href.startsWith('mailto:') && !href.startsWith('tel:')) {
            e.preventDefault();
            navigateToPage(href);
          }
        });
      });
    });

    // Handle browser back/forward buttons
    window.addEventListener('popstate', function() {
      hideErrorPage();
    });

    // Add scroll effect to navbar
    window.addEventListener('scroll', function() {
      const navbar = document.querySelector('.navbar');
      if (window.scrollY > 100) {
        navbar.style.padding = '10px 30px';
        navbar.style.boxShadow = '0 2px 10px rgba(0, 0, 0, 0.3)';
      } else {
        navbar.style.padding = '15px 30px';
        navbar.style.boxShadow = 'none';
      }
    });
  </script>
</body>

</html>