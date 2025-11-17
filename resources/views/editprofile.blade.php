<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Profile</title>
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

    .form-group {
      margin-bottom: 1.5rem;
    }

    .form-group label {
      font-weight: 500;
      color: #555;
      margin-bottom: 0.5rem;
      display: block;
    }

    .form-group input {
      width: 100%;
      padding: 0.75rem;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 16px;
      background-color: #f9f9f9;
    }

    .form-group input:focus {
      border-color: var(--primary-color);
      background-color: #fff;
      outline: none;
    }

    .btn-primary {
      background-color: var(--primary-color);
      border-color: var(--primary-color);
      width: 100%;
    }

    .btn-primary:hover {
      background-color: var(--primary-hover);
      border-color: var(--primary-hover);
    }

    .alert-success {
      background-color: #d4edda;
      color: #155724;
      border: 1px solid #c3e6cb;
      border-radius: 6px;
      padding: 10px;
      margin-bottom: 15px;
      text-align: center;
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
      <i class="fas fa-user-edit me-2"></i> Edit Your Profile
    </div>

    {{-- Success Message --}}
    @if(session('success'))
      <div class="alert alert-success">
        {{ session('success') }}
      </div>
    @endif

    <div class="card">
      <div class="card-body">
        <form id="profileForm" action="{{ route('profile.update.submit') }}" method="POST">
          @csrf
          <div class="form-group">
            <label for="first_name">First Name</label>
            <input type="text" id="first_name" name="first_name" value="{{ old('first_name', Auth::user()->first_name) }}" required>
          </div>

          <div class="form-group">
            <label for="last_name">Last Name</label>
            <input type="text" id="last_name" name="last_name" value="{{ old('last_name', Auth::user()->last_name) }}" required>
          </div>

          <div class="form-group">
            <label for="password">New Password</label>
            <input type="password" id="password" name="password" placeholder="Enter new password">
          </div>

          <div class="form-group">
            <label for="password_confirmation">Confirm New Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm new password">
          </div>

          <div class="form-group">
            <label for="is_active">Account Status</label>
            <input type="text" id="is_active" name="is_active" value="{{ Auth::user()->is_active ? 'Active' : 'Inactive' }}" disabled>
          </div>

          <button type="submit" class="btn btn-primary">Update Profile</button>
        </form>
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
