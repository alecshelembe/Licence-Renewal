<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Track My Orders</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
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

    .table {
      margin-bottom: 0;
      vertical-align: middle;
    }

    .table th {
      background-color: #f8f9fa;
      font-weight: 600;
      text-transform: uppercase;
      font-size: 0.85rem;
      letter-spacing: 0.5px;
      padding: 1rem;
      border-top: none;
    }

    .table td {
      padding: 1rem;
      vertical-align: middle;
    }

    .badge {
      padding: 0.5rem 1rem;
      font-weight: 500;
      border-radius: 50px;
    }

    .badge.bg-warning {
      background-color: #fff3cd !important;
      color: #856404;
    }

    .badge.bg-primary {
      background-color: #cce5ff !important;
      color: #004085;
    }

    .badge.bg-success {
      background-color: #d4edda !important;
      color: #155724;
    }

    .btn-info {
      background-color: var(--primary-color);
      color: white;
      border: none;
      padding: 0.5rem 1.5rem;
      border-radius: 50px;
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .btn-info:hover {
      background-color: var(--primary-hover);
      color: white;
      transform: translateY(-1px);
    }

    .text-success {
      color: #28a745 !important;
    }

    .text-muted {
      color: #6c757d !important;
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

    /* Responsive adjustments */
    @media (max-width: 768px) {
      .navbar {
        padding: 0.5rem;
      }

      .navbar a {
        margin: 0.2rem;
        font-size: 0.9rem;
      }

      .header {
        font-size: 1.5rem;
        padding: 1.5rem;
      }

      .card-body {
        padding: 1rem;
      }

      .table {
        font-size: 0.9rem;
      }

      .badge {
        padding: 0.4rem 0.8rem;
      }
    }

    .table-responsive {
      border-radius: 12px;
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
    }

    .table tbody tr {
      transition: all 0.3s ease;
    }

    .table tbody tr:hover {
      background-color: #f8f9fa;
      transform: scale(1.01);
    }
  </style>
</head>
<body>
  <!-- Navigation -->
  <nav class="navbar navbar-expand-lg">
    <div class="container-fluid px-4">
      <a href="{{ route('dashboard') }}">Dashboard</a>
      <a href="{{ route('renew_license') }}">Renew License</a>
      <a href="{{ route('history') }}">History</a>
      <a href="{{ route('profile') }}">Profile</a>
      <a href="{{ route('logout') }}">Logout</a>
    </div>
  </nav>

  <!-- Main content -->
  <div class="container">
    <div class="header">
      <i class="fas fa-box-open me-2"></i> Track My Orders
    </div>

    <div class="card">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>Order #</th>
                <th>Status</th>
                <th>Type</th>
                <th>Expected Date</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><strong>ORD123</strong></td>
                <td><span class="badge bg-warning">Processing</span></td>
                <td>Delivery</td>
                <td>2025-02-05</td>
                <td><span class="text-muted">N/A</span></td>
              </tr>
              <tr>
                <td><strong>ORD124</strong></td>
                <td><span class="badge bg-primary">Dispatched</span></td>
                <td>Collection</td>
                <td>2025-02-06</td>
                <td><span class="text-success">Ready for Pickup</span></td>
              </tr>
              <tr>
                <td><strong>ORD125</strong></td>
                <td><span class="badge bg-success">Delivered</span></td>
                <td>Delivery</td>
                <td>2025-02-02</td>
                <td><span class="text-muted">N/A</span></td>
              </tr>
              <tr>
                <td><strong>ORD126</strong></td>
                <td><span class="badge bg-primary">Dispatched</span></td>
                <td>Delivery</td>
                <td>2025-02-07</td>
                <td>
                  <a href="track-map.html?order_id=ORD126" class="btn btn-sm btn-info">
                    <i class="fas fa-map-marker-alt me-2"></i>View on Map
                  </a>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer>
    <div class="container text-center">
      <p>&copy; 2025 License Renewal System. All Rights Reserved.</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
