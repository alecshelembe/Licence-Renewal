<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    :root {
      --primary-color: #4CAF50;
      --primary-hover: #45a049;
      --background-overlay: rgba(0, 128, 0, 0.75);
    }

    body {
      margin: 0;
      padding: 0;
      height: 100vh;
      font-family: 'Segoe UI', Arial, sans-serif;
      background: url('{{ asset('south-african-motor-vehicle-car-licence-document.jpg') }}') no-repeat center center fixed;
      background-size: cover;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .login-container {
      background: var(--background-overlay);
      padding: 40px;
      border-radius: 12px;
      width: 100%;
      max-width: 400px;
      box-shadow: 0 4px 30px rgba(0, 0, 0, 0.5);
      color: white;
    }

    .login-container h1 {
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
  <div class="login-container">
    <h1>Welcome</h1>

    @if ($errors->any())
    <div class="alert alert-danger">
      <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
    @endif

    <form action="{{ route('login.post') }}" method="POST">
      @csrf
      <input type="email" class="form-control" name="email" placeholder="Email Address" value="{{ old('email') }}" required>
      <input type="password" class="form-control" name="password" placeholder="Password" required>
      <button type="submit" class="btn btn-primary">Login</button>
    </form>

    <a href="{{ route('register') }}" class="text-link">Create an Account</a>
    <a href="{{ route('password.request') }}" class="text-link">Forgot Password?</a>
    <a href="#" class="text-link" onclick="scrollToAboutUs()">About Us</a>

    <div class="footer">
      Empowered by Novalndaco and FineTrades
    </div>
  </div>

  <div id="about-us">
    <h2>About Us</h2>
    <p>Welcome to our vehicle license renewal website! Our mission is to simplify the process of renewing your vehicle's license, saving you time and effort.</p>
    <p>We provide an easy-to-use platform that helps you complete your renewal efficiently. Our team is committed to providing an exceptional user experience and ongoing support.</p>
    <button onclick="closeAboutUs()">Close</button>
  </div>

  <script>
    function scrollToAboutUs() {
      const aboutUs = document.getElementById('about-us');
      aboutUs.style.display = 'block';
      window.scrollTo({ top: aboutUs.offsetTop, behavior: 'smooth' });
    }

    function closeAboutUs() {
      document.getElementById('about-us').style.display = 'none';
    }
  </script>
</body>
</html>
