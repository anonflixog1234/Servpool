<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Servpool Technologies | Next-Gen Cloud & Hosting</title>

<!-- FontAwesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

<style>
:root {
  --bg-main: #0b0b0b;
  --bg-secondary: #141414;
  --text-main: #ffffff;
  --text-muted: #b5b5b5;
  --accent: #ff0000;
  --glass: rgba(255, 255, 255, 0.08);
  --blur: blur(12px);
}

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  scroll-behavior: smooth;
  font-family: "Segoe UI", sans-serif;
}

body {
  background: var(--bg-main);
  color: var(--text-main);
}

/* ================= NAVBAR ================= */
nav {
  position: fixed;
  top: 0;
  width: 100%;
  z-index: 999;
  background: var(--glass);
  backdrop-filter: var(--blur);
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15px 6%;
}

nav .logo {
  font-size: 1.4rem;
  font-weight: 700;
  color: var(--accent);
}

nav ul {
  display: flex;
  list-style: none;
  gap: 30px;
}

nav ul li a {
  text-decoration: none;
  color: var(--text-main);
  font-weight: 500;
  transition: 0.3s;
}

nav ul li a:hover {
  color: var(--accent);
}

.menu-toggle {
  display: none;
  font-size: 1.6rem;
  cursor: pointer;
}

/* ================= HERO ================= */
.hero {
  height: 90vh;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  padding: 0 6%;
  background: linear-gradient(135deg, #000000, #111111);
}

.hero-content h1 {
  font-size: 3rem;
  margin-bottom: 15px;
}

.hero-content h1 span {
  color: var(--accent);
}

.hero-content p {
  color: var(--text-muted);
  max-width: 700px;
  margin: 0 auto 30px;
  line-height: 1.6;
}

.hero-buttons {
  display: flex;
  justify-content: center;
  gap: 20px;
  flex-wrap: wrap;
}

.btn {
  padding: 14px 28px;
  border-radius: 30px;
  border: none;
  font-weight: 600;
  cursor: pointer;
  transition: transform 0.3s, box-shadow 0.3s;
}

.btn-primary {
  background: var(--accent);
  color: #fff;
}

.btn-secondary {
  background: transparent;
  color: #fff;
  border: 2px solid var(--accent);
}

.btn:hover {
  transform: scale(1.08);
  box-shadow: 0 0 20px rgba(255, 0, 0, 0.4);
}

/* ================= SECTIONS ================= */
section {
  padding: 90px 6%;
}

.section-title {
  text-align: center;
  margin-bottom: 60px;
}

.section-title h2 {
  font-size: 2.2rem;
  margin-bottom: 10px;
}

.section-title span {
  color: var(--accent);
}

.section-title p {
  color: var(--text-muted);
}

/* ================= ABOUT ================= */
.about {
  background: var(--bg-secondary);
}

.about-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 40px;
  align-items: center;
}

.about-text p {
  color: var(--text-muted);
  line-height: 1.7;
  margin-bottom: 20px;
}

.stats {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
  gap: 20px;
}

.stat-box {
  background: var(--glass);
  backdrop-filter: var(--blur);
  padding: 25px;
  border-radius: 14px;
  text-align: center;
  transition: transform 0.3s;
}

.stat-box:hover {
  transform: translateY(-8px);
}

.stat-box h3 {
  font-size: 2rem;
  color: var(--accent);
}

.stat-box p {
  color: var(--text-muted);
}

/* ================= CONTACT ================= */
.contact-form {
  max-width: 700px;
  margin: auto;
  background: var(--glass);
  backdrop-filter: var(--blur);
  padding: 40px;
  border-radius: 16px;
}

.contact-form input,
.contact-form textarea {
  width: 100%;
  padding: 14px;
  margin-bottom: 15px;
  border-radius: 10px;
  border: none;
  outline: none;
  background: #1c1c1c;
  color: #fff;
}

.contact-form button {
  width: 100%;
}

/* ================= FOOTER ================= */
footer {
  background: #050505;
  padding: 40px 6%;
  text-align: center;
}

.socials {
  margin-bottom: 15px;
}

.socials a {
  color: #fff;
  margin: 0 10px;
  font-size: 1.4rem;
  transition: 0.3s;
}

.socials a:hover {
  color: var(--accent);
}

footer p {
  color: var(--text-muted);
  font-size: 0.9rem;
}

/* ================= RESPONSIVE ================= */
@media (max-width: 900px) {
  nav ul {
    position: absolute;
    top: 65px;
    right: 6%;
    background: var(--bg-secondary);
    flex-direction: column;
    width: 220px;
    padding: 20px;
    display: none;
    border-radius: 12px;
  }

  nav ul.active {
    display: flex;
  }

  .menu-toggle {
    display: block;
  }

  .hero-content h1 {
    font-size: 2.2rem;
  }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav>
  <div class="logo">Servpool Technologies</div>
  <i class="fas fa-bars menu-toggle"></i>
  <ul>
    <li><a href="#home">Home</a></li>
    <li><a href="#about">About</a></li>
    <li><a href="#contact">Contact</a></li>
  </ul>
</nav>

<!-- HERO -->
<section class="hero" id="home">
  <div class="hero-content">
    <h1>Powering the Future with <span>Servpool Technologies</span></h1>
    <p>
      Servpool Technologies is a next-generation technology and infrastructure company
      delivering high-performance cloud, gaming, and hosting solutions.
      Our ecosystem is built for speed, security, and scalability.
    </p>
    <div class="hero-buttons">
      <button class="btn btn-primary">Get Started</button>
      <button class="btn btn-secondary">Our Services</button>
    </div>
  </div>
</section>

<!-- ABOUT -->
<section class="about" id="about">
  <div class="section-title">
    <h2>About <span>Us</span></h2>
    <p>Who we are & what we build</p>
  </div>

  <div class="about-grid">
    <div class="about-text">
      <p>
        <strong>Servpool Technologies</strong> is a technology-driven company focused on
        building reliable, secure, and affordable digital infrastructure.
        We specialize in cloud computing, VPS hosting, game servers,
        web hosting, and enterprise-grade solutions.
      </p>
      <p>
        Our sub-company <strong>VeloNodes</strong> represents the gaming and high-performance
        hosting division of Servpool Technologies. VeloNodes is built for gamers,
        developers, and communities who demand ultra-low latency, powerful hardware,
        and DDoS-protected environments.
      </p>
      <p>
        Together, Servpool Technologies and VeloNodes aim to redefine hosting
        by combining innovation, performance, and trust.
      </p>
    </div>

    <div class="stats">
      <div class="stat-box">
        <h3>99.9%</h3>
        <p>Uptime</p>
      </div>
      <div class="stat-box">
        <h3>24/7</h3>
        <p>Support</p>
      </div>
      <div class="stat-box">
        <h3>Global</h3>
        <p>Infrastructure</p>
      </div>
      <div class="stat-box">
        <h3>VeloNodes</h3>
        <p>Gaming Division</p>
      </div>
    </div>
  </div>
</section>

<!-- CONTACT -->
<section id="contact">
  <div class="section-title">
    <h2>Contact <span>Us</span></h2>
    <p>Let’s build something powerful together</p>
  </div>

  <form class="contact-form">
    <input type="text" placeholder="Your Name" required />
    <input type="email" placeholder="Your Email" required />
    <textarea rows="5" placeholder="Your Message"></textarea>
    <button class="btn btn-primary" type="submit">Send Message</button>
  </form>
</section>

<!-- FOOTER -->
<footer>
  <div class="socials">
    <a href="#"><i class="fab fa-discord"></i></a>
    <a href="#"><i class="fab fa-github"></i></a>
    <a href="#"><i class="fab fa-twitter"></i></a>
    <a href="#"><i class="fab fa-linkedin"></i></a>
  </div>
  <p>© 2026 Servpool Technologies. All Rights Reserved.</p>
</footer>

<script>
const toggle = document.querySelector(".menu-toggle");
const navLinks = document.querySelector("nav ul");

toggle.addEventListener("click", () => {
  navLinks.classList.toggle("active");
});
</script>

</body>
</html>
