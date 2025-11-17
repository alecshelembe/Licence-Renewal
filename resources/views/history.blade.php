<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>License History</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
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
      background: white;
      margin-bottom: 2rem;
    }

    .card-body {
      padding: 2rem;
    }

    .history-item {
      margin-bottom: 1.5rem;
      padding: 1rem;
      border-radius: 10px;
      background-color: #f9f9f9;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .history-item p {
      margin: 0.5rem 0;
    }

    .history-item strong {
      color: var(--primary-color);
    }

    .btn-primary {
      background-color: var(--primary-color);
      border-color: var(--primary-color);
    }

    .btn-primary:hover {
      background-color: var(--primary-hover);
      border-color: var(--primary-hover);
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
      <i class="fas fa-clock me-2"></i> License Renewal History
    </div>

    <div class="card">
      <div class="card-body">
        <h4 class="mb-4">Recent License Renewals</h4>
        @foreach($licenses as $license)
          <div class="history-item">
            <p><strong>Renewal Date:</strong> {{ $license['renewal_date'] }}</p>
            <p><strong>Vehicle Plate:</strong> {{ $license['vehicle_plate'] }}</p>
            <p><strong>Amount Paid:</strong> R{{ number_format((float)$license['amount'], 2) }}</p>
            <p><strong>Payment Method:</strong> {{ ucfirst($license['payment_method']) }}</p>
          </div>
        @endforeach
        <a href="{{ route('dashboard') }}" class="btn btn-primary w-100">Back to Dashboard</a>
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
