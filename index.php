<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Portfolio - Vichet Nob</title>

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />

<style>
  body {
    font-family: 'Poppins', sans-serif;
    background: #f7f9fc;
    scroll-behavior: smooth;
    padding-top: 80px;
  }
  /* Navbar */
  .navbar {
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
  }
  .navbar-brand {
    font-weight: 700;
    color: #4a90e2;
  }
  /* Hero */
  .hero {
    background: linear-gradient(135deg, #6f42c1, #4a90e2);
    color: #fff;
    padding: 100px 0;
  }
  .hero img {
    width: 220px;
    height: 220px;
    border-radius: 50%;
    object-fit: cover;
    border: 6px solid #fff;
  }
  .btn-custom {
    padding: 10px 25px;
    border-radius: 30px;
    font-weight: 600;
  }
  /* Sections */
  section {
    padding: 80px 0;
  }
  .section-title {
    text-align: center;
    font-weight: 700;
    margin-bottom: 40px;
    color: #4a90e2;
  }
  /* Cards */
  .card-custom {
    border: none;
    border-radius: 15px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
    transition: 0.3s;
  }
  .card-custom:hover {
    transform: translateY(-8px);
  }
  /* Services */
  .services-section {
    background: #f8f9fa;
  }
  .service-card {
    background: #fff;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    transition: 0.3s;
    height: 100%;
  }
  .service-card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
  }
  .service-card:hover {
    transform: translateY(-10px);
  }
  /* Footer */
  footer {
    background: #222;
    color: #fff;
    padding: 20px 0;
    text-align: center;
  }
</style>
</head>
<body>

<?php
$name = "Nob Vichet";
$job = "IT Administrator";
?>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top">
  <div class="container">
    <a class="navbar-brand" href="#">Vichet Nob</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#projects">Projects</a></li>
        <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero -->
<section class="hero text-center" id="home">
  <div class="container">
    <h1>I am <?php echo $name; ?></h1>
    <h3><?php echo $job; ?></h3>
    <p>Support • Security • Infrastructure • Solutions</p>
    <a href="#contact" class="btn btn-light btn-custom">Hire Me</a>
    <a href="#projects" class="btn btn-outline-light btn-custom">View Projects</a>
    <br /><br />
    <img src="photo_2025-10-15_23-47-32.jpg" alt="Profile" />
  </div>
</section>

<!-- About -->
<section id="about" class="bg-white">
  <div class="container">
    <h2 class="section-title">About Me</h2>
    <div class="row align-items-center">
      <div class="col-md-6">
        <img src="photo_2025-01-20_22-48-23.jpg" class="img-fluid rounded shadow" alt="About Me" />
      </div>
      <div class="col-md-6">
        <h4>My Story</h4>
        <p>
          I am a dedicated IT Administrator with experience in system maintenance,
          network security, troubleshooting, and infrastructure management.
          Since 2024, I have been helping organizations maintain smooth and secure IT operations.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Projects -->
<section id="projects">
  <div class="container">
    <h2 class="section-title">My Projects</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card card-custom">
          <img src="logo.png" class="card-img-top" alt="Electric Payment System" />
          <div class="card-body">
            <h5>Electric Payment System</h5>
            <p>PHP billing system that calculates electricity usage and generates reports.</p>
            <a href="exercise1.php" class="btn btn-primary btn-sm">View Project</a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card card-custom">
          <img src="logo.png" class="card-img-top" alt="Guest Phone by Destination" />
          <div class="card-body">
            <h5>Guest Phone by Destination</h5>
            <p>PHP application for registering guest phone numbers by destination.</p>
            <a href="Guest number.php" class="btn btn-primary btn-sm">View Project</a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card card-custom">
          <img src="logo.png" class="card-img-top" alt="Team Assignment System" />
          <div class="card-body">
            <h5>Team Assignment System</h5>
            <p>Web application for organizing student teams and assignments.</p>
            <a href="Untitled-1.HTML" class="btn btn-primary btn-sm">View Project</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Services -->
<section id="services" class="services-section">
  <div class="container">
    <h2 class="section-title">My Services</h2>
    <p class="text-center text-muted mb-5">
      Providing reliable IT solutions and technical support.
    </p>

    <div class="row g-4">
      <!-- Existing Services -->
      <div class="col-md-4">
        <div class="service-card text-center">
          <img src="photo_2026-03-07_14-17-42.jpg" alt="Network Management" />
          <div class="p-4">
            <h5>Network Management</h5>
            <p>Installation, configuration, and maintenance of secure network systems.</p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="service-card text-center">
          <img src="photo_2026-03-02_19-44-27.jpg" alt="Cyber Security" />
          <div class="p-4">
            <h5>Networking</h5>
            <p>Protecting systems against threats and vulnerabilities.</p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="service-card text-center">
          <img src="photo_2026-03-02_19-44-28.jpg" alt="IT Support" />
          <div class="p-4">
            <h5>IT Support</h5>
            <p>Troubleshooting, system optimization, and technical assistance. Currently managing more than 100 public IPs.</p>
          </div>
        </div>
      </div>

      <!-- New Services -->
      <div class="col-md-4">
        <div class="service-card text-center">
          <img src="photo_2026-03-07_14-50-01.jpg" alt="Server Maintenance" />
          <div class="p-4">
            <h5>Server Maintenance</h5>
            <p>For Empoyee that working from other country set up remote pc nat for website to public and rent ip for also</p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="service-card text-center">
          <img src="photo_2026-03-02_19-44-27 (2).jpg" alt="Cloud Services" />
          <div class="p-4">
            <h5>My Building</h5>
            <p>Deployment and management of cloud infrastructure to improve scalability and flexibility.</p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="service-card text-center">
          <img src="photo_2026-03-07_14-17-54.jpg" alt="Helpdesk Support" />
          <div class="p-4">
            <h5>Helpdesk Support</h5>
            <p>Providing quick and effective IT support to end-users via helpdesk systems.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Contact -->
<!-- Contact -->
<section id="contact">
  <div class="container">
    <h2 class="section-title">Contact Me</h2>
    <div class="row justify-content-center">
      <div class="col-md-6">
        <form>
          <div class="mb-3">
            <input type="text" class="form-control" placeholder="Your Name" />
          </div>
          <div class="mb-3">
            <input type="email" class="form-control" placeholder="Your Email" />
          </div>
          <div class="mb-3">
            <textarea class="form-control" rows="4" placeholder="Your Message"></textarea>
          </div>
          <button class="btn btn-primary w-100 mb-3">Send Message</button>
        </form>
        <div class="text-center">
          <a href="https://t.me/Chet_support" target="_blank" class="btn btn-info">
            <i class="bi bi-telegram"></i> Contact me on Telegram
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer>
  <p>© <?php echo date("Y"); ?> Vichet Nob | All Rights Reserved</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>