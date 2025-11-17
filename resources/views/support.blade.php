<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Support</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet" />
  <style>
    :root {
      --primary-color: #4CAF50;
      --primary-hover: #45a049;
      --background-color: #ffffff;
      --card-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    body {
      background-color: var(--background-color);
      font-family: 'Segoe UI', Arial, sans-serif;
      color: #333;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .navbar {
      background-color: white;
      box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
      padding: 1rem 0;
    }

    .navbar a {
      color: #333;
      font-weight: 600;
      text-decoration: none;
      margin: 0 1rem;
      padding: 0.5rem 1rem;
      border-radius: 6px;
      transition: all 0.3s ease;
    }

    .navbar a:hover {
      background-color: var(--primary-color);
      color: white !important;
    }

    .container {
      margin-top: 2rem;
      margin-bottom: 4rem;
      flex: 1;
    }

    .header {
      background: linear-gradient(135deg, var(--primary-color), #2E7D32);
      padding: 2rem;
      color: white;
      text-align: center;
      font-size: 1.8rem;
      font-weight: 700;
      border-radius: 12px;
      margin-bottom: 2rem;
      box-shadow: var(--card-shadow);
    }

    .card {
      border: none;
      border-radius: 12px;
      box-shadow: var(--card-shadow);
      overflow: hidden;
      background: white;
    }

    .card-body {
      padding: 2rem;
    }

    .form-control {
      border-radius: 8px;
    }

    .btn-primary {
      background-color: var(--primary-color);
      border-color: var(--primary-color);
    }

    .btn-primary:hover {
      background-color: var(--primary-hover);
      border-color: var(--primary-hover);
    }

    .alert {
      background-color: #ffdddd;
      color: #d8000c;
      padding: 10px;
      border-radius: 5px;
      margin-bottom: 10px;
    }

    .contact-options a {
      display: inline-block;
      width: 100%;
      text-decoration: none;
      padding: 12px;
      border-radius: 5px;
      font-size: 16px;
      font-weight: bold;
      text-align: center;
      margin-top: 10px;
    }

    .whatsapp {
      background-color: #25D366;
      color: white;
    }

    .email {
      background-color: #ff5722;
      color: white;
    }

    footer {
      background-color: white;
      padding: 1.5rem 0;
      margin-top: auto;
      box-shadow: 0 -2px 15px rgba(0, 0, 0, 0.05);
    }

    footer p {
      margin: 0;
      color: #6c757d;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg">
    <div class="container-fluid px-4">
      <a href="{{ route('dashboard') }}">Dashboard</a>
      <a href="{{ route('renew_license') }}">Renew License</a>
      <a href="{{ route('history') }}">History</a>
      <a href="{{ route('profile') }}">Profile</a>
      <a href="{{ route('logout') }}">Logout</a>
    </div>
  </nav>

  <div class="container">
    <div class="header">
      <i class="fas fa-headset me-2"></i> Support
    </div>

    <div class="card">
      <div class="card-body">
        @if ($errors->any())
          <div class="alert">
            <ul>
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form action="{{ route('support.submit') }}" method="POST">
          @csrf
          <input type="text" id="name" name="name" placeholder="Your Name" value="{{ old('name') }}" class="form-control mb-3" required />
          <input type="email" id="email" name="email" placeholder="Your Email" value="{{ old('email') }}" class="form-control mb-3" required />
          <textarea id="message" name="message" placeholder="Your Message" rows="4" class="form-control mb-3" required>{{ old('message') }}</textarea>
          <button type="submit" class="btn btn-primary w-100">Send Message</button>
        </form>

        <div class="contact-options mt-4">
          <a href="https://api.whatsapp.com/send?phone=+27714519596&text=Hello,%20I%20need%20support." class="whatsapp">Contact via WhatsApp</a>
          <a href="mailto:tutulucasmolomo@gmail.com?subject=Support%20Request" class="email">Contact via Email</a>
        </div>
      </div>
    </div>
  </div>

  <footer>
    <div class="container text-center">
      <p>&copy; 2025 License Renewal System. All Rights Reserved.</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>