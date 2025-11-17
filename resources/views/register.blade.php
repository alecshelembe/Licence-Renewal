<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    :root {
      --primary-color: #4CAF50;
      --primary-hover: #45a049;
      --background-overlay: rgba(0, 128, 0, 0.75);
      --form-bg: white;
    }

    body {
      margin: 0;
      padding: 0;
      height: 100vh;
      font-family: 'Segoe UI', Arial, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      background: url('{{ asset('south-african-motor-vehicle-car-licence-document.jpg') }}') no-repeat center center fixed;
      background-size: cover;
    }

    .register-container {
      background: var(--background-overlay);
      padding: 40px;
      border-radius: 12px;
      width: 100%;
      max-width: 400px;
      box-shadow: 0 4px 30px rgba(0, 0, 0, 0.5);
      color: white;
    }

    .register-container h1 {
      text-align: center;
      margin-bottom: 20px;
      font-weight: 600;
    }

    .form-control {
      margin-bottom: 15px;
      border-radius: 8px;
      font-size: 16px;
    }

    .btn-primary {
      background-color: var(--primary-color);
      border: none;
      width: 100%;
      padding: 12px;
      border-radius: 25px;
      font-weight: 600;
      transition: background-color 0.3s ease;
    }

    .btn-primary:hover {
      background-color: var(--primary-hover);
    }

    .text-link {
      color: white;
      display: block;
      margin-top: 10px;
      text-align: center;
      font-size: 14px;
    }

    .text-link:hover {
      text-decoration: underline;
    }

    .footer {
      margin-top: 20px;
      text-align: center;
      font-size: 12px;
      color: white;
    }

    #about-us {
      display: none;
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      background: rgba(0, 0, 0, 0.8);
      padding: 30px;
      color: white;
      font-size: 16px;
      text-align: center;
      border-radius: 10px 10px 0 0;
    }

    #about-us h2 {
      font-size: 22px;
      margin-bottom: 10px;
    }

    #about-us p {
      margin-bottom: 10px;
    }

    #about-us button {
      margin-top: 15px;
      background-color: #ffc107;
      color: black;
      border: none;
      padding: 10px 20px;
      border-radius: 8px;
      cursor: pointer;
    }
  </style>
</head>
<body>
  <div class="register-container">
    <h1>Create Account</h1>

    @if ($errors->any())
    <div class="alert alert-danger">
      <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
    @endif

    <form action="{{ route('register.submit') }}" method="POST">
      @csrf
      <input type="text" class="form-control" name="first_name" placeholder="First Name" value="{{ old('first_name') }}" required>
      <input type="text" class="form-control" name="last_name" placeholder="Last Name" value="{{ old('last_name') }}" required>
      <input type="email" class="form-control" name="email" placeholder="Email Address" value="{{ old('email') }}" required>
      <input type="tel" class="form-control" name="phone_number" placeholder="Phone Number" value="{{ old('phone_number') }}" required>
      <input type="password" class="form-control" name="password" placeholder="Password" required>
      <input type="password" class="form-control" name="password_confirmation" placeholder="Confirm Password" required>
      <button type="submit" class="btn btn-primary">Register</button>
    </form>

    <a href="{{ route('login') }}" class="text-link">Already have an account? Login</a>
    <a href="#" class="text-link" onclick="scrollToAboutUs()">About Us</a>

    <div class="footer">
      &copy; 2025 License Renewal System. Powered by Novalndaco and FineTrades.
    </div>
  </div>

  <div id="about-us">
    <h2>About Us</h2>
    <p>Welcome to our vehicle license renewal website! Our mission is to simplify the process of renewing your vehicle's license, saving you time and effort.</p>
    <p>We provide an easy-to-use platform that helps you complete your renewal efficiently and with confidence.</p>
    <p>Our team is dedicated to ensuring that every customer has a seamless experience with the services we offer.</p>
    <button onclick="closeAboutUs()">Close</button>
  </div>

  <script>
    function scrollToAboutUs() {
      const about = document.getElementById('about-us');
      about.style.display = 'block';
      window.scrollTo({ top: about.offsetTop, behavior: 'smooth' });
    }

    function closeAboutUs() {
      document.getElementById('about-us').style.display = 'none';
    }
  </script>
</body>
</html>
