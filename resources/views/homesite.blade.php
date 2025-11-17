<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>License Renewal | Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  <style>
    :root {
      --primary-color: #4CAF50;
      --primary-hover: #45a049;
      --highlight-color: #ffc107;
    }

    body {
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Arial, sans-serif;
      background: url("{{ asset('south-african-motor-vehicle-car-licence-document.jpg') }}") no-repeat center center fixed;
      background-size: cover;
      color: #fff;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .navbar {
      background-color: rgba(0, 128, 0, 0.85);
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: fixed;
      width: 100%;
      z-index: 1000;
    }

    .navbar a {
      color: white;
      margin-left: 1rem;
      text-decoration: none;
      font-weight: 500;
    }

    .navbar a:hover {
      color: var(--highlight-color);
    }

    .hero {
      padding: 8rem 2rem 4rem;
      background: rgba(0, 128, 0, 0.7);
      text-align: center;
      color: white;
      border-radius: 10px;
      margin: 6rem 2rem 2rem;
    }

    .hero h1 {
      font-size: 2.5rem;
      margin-bottom: 1rem;
    }

    .hero p {
      font-size: 1.2rem;
    }

    .cta-buttons {
      margin-top: 2rem;
      display: flex;
      justify-content: center;
      gap: 1rem;
    }

    .cta-buttons a {
      text-decoration: none;
      padding: 0.75rem 1.5rem;
      font-size: 1rem;
      border-radius: 25px;
      transition: background-color 0.3s ease;
    }

    .login {
      background-color: var(--highlight-color);
      color: #000;
    }

    .register {
      background-color: var(--primary-color);
      color: white;
    }

    .cta-buttons a:hover {
      background-color: var(--primary-hover);
      color: white;
    }

    .section {
      background-color: rgba(255, 255, 255, 0.9);
      color: #000;
      margin: 2rem;
      padding: 2rem;
      border-radius: 10px;
      display: none;
    }

    .section h2 {
      font-size: 1.8rem;
      margin-bottom: 1rem;
    }

    .footer {
      background-color: rgba(0, 128, 0, 0.85);
      padding: 1rem;
      color: white;
      text-align: center;
      margin-top: auto;
    }

    @media (max-width: 768px) {
      .hero h1 {
        font-size: 2rem;
      }

      .cta-buttons {
        flex-direction: column;
        align-items: center;
      }

      .cta-buttons a {
        width: 80%;
        text-align: center;
      }
    }
  </style>
</head>
<body>

  <div class="navbar">
    <div class="d-flex">
      <a href="#about" onclick="showSection('about')">About Us</a>
      <a href="#how-it-works" onclick="showSection('how-it-works')">How It Works</a>
      <a href="#contact" onclick="showSection('contact')">Contact</a>
      <a href="#registration" onclick="showSection('registration')">Registration</a>
    </div>
  </div>

  <div class="hero">
    <h1>Renew Your License Disc Easily</h1>
    <p>Fast, secure, and hassle-free vehicle license renewal and fine payments.</p>
    <div class="cta-buttons">
      <a href="{{ route('login') }}" class="login">Login</a>
      <a href="{{ route('register') }}" class="register">Sign Up</a>
    </div>
  </div>

  <div id="about" class="section">
    <h2>About Us</h2>
    <p>We offer fast, secure, and hassle-free vehicle license renewal services, making it easy for drivers to renew their licenses and pay fines online.</p>
  </div>

  <div id="how-it-works" class="section">
    <h2>How It Works</h2>
    <p>Step 1: Confirm Vehicle Details<br>
       Step 2: Review Fees<br>
       Step 3: Make Payment<br>
       Step 4: Confirm Renewal<br>
       Step 5: Track Progress<br>
       Step 6: Receive Disk</p>
  </div>

  <div id="contact" class="section">
    <h2>Contact Us</h2>
    <p>Email: support@licenserenewal.com<br>Phone: +27 123 456 7890</p>
  </div>

  <div id="registration" class="section">
    <h2>Registration Requirements</h2>
    <p>Vehicle Registration Number<br>South African ID or Passport</p>
  </div>

  <div class="footer">
    &copy; 2025 License Renewal | Powered by Novalndaco and FineTrades
  </div>

  <script>
    function showSection(id) {
      document.querySelectorAll('.section').forEach(el => el.style.display = 'none');
      document.getElementById(id).style.display = 'block';
    }
  </script>
</body>
</html>
