<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  <style>
    :root {
      --primary-color: #4CAF50;
      --primary-hover: #45a049;
      --background-color: #f5f7fa;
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

    .dashboard-cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 2rem;
    }

    .card {
      background-color: #fff;
      border-radius: 12px;
      padding: 2rem;
      text-align: center;
      box-shadow: var(--card-shadow);
      transition: transform 0.3s ease;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card i {
      font-size: 40px;
      color: var(--primary-color);
      margin-bottom: 1rem;
    }

    .card h3 {
      font-size: 22px;
      margin-bottom: 1rem;
      font-weight: bold;
      color: var(--primary-color);
    }

    .card a {
      text-decoration: none;
      background-color: var(--primary-color);
      color: white;
      padding: 0.75rem 1.5rem;
      border-radius: 25px;
      font-size: 16px;
      display: inline-block;
      transition: background-color 0.3s ease;
    }

    .card a:hover {
      background-color: var(--primary-hover);
    }

    .greeting {
      font-size: 20px;
      color: var(--primary-color);
      font-weight: bold;
      text-align: center;
      margin-bottom: 2rem;
    }

    footer {
      background-color: white;
      padding: 1.5rem 0;
      margin-top: auto;
      box-shadow: 0 -2px 15px rgba(0, 0, 0, 0.05);
      text-align: center;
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
      License Renewal Dashboard
    </div>

    <div class="greeting">
      Welcome back, {{ $user->first_name ?? 'Guest' }}!
    </div>

    <div class="dashboard-cards">
      <div class="card">
        <i class="fas fa-id-card"></i>
        <h3>Renew License</h3>
        <a href="{{ route('renew_license') }}">Start Renewal</a>
      </div>
      <div class="card">
        <i class="fas fa-truck"></i>
        <h3>Track My Order</h3>
        <a href="{{ route('track.order') }}">Track Order</a>
      </div>
      <div class="card">
        <i class="fas fa-headset"></i>
        <h3>Support</h3>
        <a href="{{ route('support') }}">Contact Support</a>
      </div>
    </div>
  </div>

  <footer>
    <div class="container text-center">
      <p>&copy; 2025 License Renewal System. All Rights Reserved.</p>
    </div>
  </footer>
</body>
</html>
