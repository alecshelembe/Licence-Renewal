<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>License Renewal</title>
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
    .form-control, .form-select {
      border-radius: 8px;
    }
    .btn-primary, .btn-success {
      background-color: var(--primary-color);
      border-color: var(--primary-color);
    }
    .btn-primary:hover, .btn-success:hover {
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
    .alert-small {
      margin-top: 0.5rem;
      padding: 0.5rem 1rem;
      border-radius: 8px;
    }
  </style>
</head>

<body>

<nav class="navbar navbar-expand-lg">
  <div class="container-fluid px-4">
    <a href="/dashboard">Dashboard</a>
    <a href="/renew-license">Renew License</a>
    <a href="/history">History</a>
    <a href="/profile">Profile</a>
    <a href="/logout">Logout</a>
  </div>
</nav>

<div class="container">
  <div class="header">
    <i class="fas fa-id-card me-2"></i> License Renewal
  </div>

  <div class="card">
    <div class="card-body">
      <form id="renewal-form" method="POST" action="/renew-license">
        <input type="hidden" name="_token" value="{{ csrf_token() }}">

        <div class="mb-3">
          <label for="vehicleNumber" class="form-label">Vehicle Registration Number</label>
          <input type="text" id="vehicleNumber" class="form-control" maxlength="10" required>
          <small class="form-text text-muted">* 3–10 characters, no spaces. Example: CA123456 or GP456789.</small>
        </div>

        <div class="mb-3">
          <label for="province" class="form-label">Province</label>
          <select id="province" class="form-select" required>
            <option value="" disabled selected>Select province</option>
            <option value="GP">Gauteng</option>
            <option value="WC">Western Cape</option>
            <option value="KZN">KwaZulu-Natal</option>
            <option value="EC">Eastern Cape</option>
            <option value="FS">Free State</option>
            <option value="MP">Mpumalanga</option>
            <option value="NW">North West</option>
            <option value="NC">Northern Cape</option>
            <option value="LP">Limpopo</option>
          </select>
        </div>

        <div id="vehicle-validation" class="form-text mt-2"></div>

        <button type="button" id="validate-btn" class="btn btn-primary w-100 mb-3">Validate Vehicle</button>
        <button type="submit" id="submit-btn" class="btn btn-success w-100" disabled>Proceed with Renewal</button>
      </form>
    </div>
  </div>
</div>

<footer>
  <div class="container text-center">
    <p>&copy; 2025 License Renewal System. All Rights Reserved.</p>
  </div>
</footer>

<script>
const form = document.getElementById('renewal-form');
const validateBtn = document.getElementById('validate-btn');
const submitBtn = document.getElementById('submit-btn');
const validationMsg = document.getElementById('vehicle-validation');

validateBtn.addEventListener('click', function() {
  validateVehicle();
});

function validateVehicle() {
  const vehicleField = document.getElementById('vehicleNumber');
  const provinceField = document.getElementById('province');

  let vehicleNumber = vehicleField.value.trim().toUpperCase().replace(/\s+/g, '');
  let province = provinceField.value;

  const regex = /^[A-Z0-9]{3,10}$/;

  if (!regex.test(vehicleNumber) || !province) {
    validationMsg.innerHTML = '<div class="alert alert-warning alert-small">❗ Vehicle number must be 3–10 letters/numbers. Province must be selected.</div>';
    submitBtn.disabled = true;
    return;
  }

  validationMsg.innerHTML = '<div class="spinner-border spinner-border-sm text-success" role="status"></div> Validating vehicle...';
  submitBtn.disabled = true;

  fetch('/api/standardbank/quote', { // 🚀 Call to your Laravel server, NOT direct to Mock API
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
    },
    body: JSON.stringify({
      vehicleRegistrationNumber: vehicleNumber,
      provinceCode: province
    })
  })
  .then(res => {
    if (!res.ok) throw new Error('API request failed with status ' + res.status);
    return res.json();
  })
  .then(data => {
    console.log('✅ Response:', data);
    if (data.error) {
      validationMsg.innerHTML = '<div class="alert alert-danger alert-small">❌ ' + data.error + '</div>';
      submitBtn.disabled = true;
    } else {
      validationMsg.innerHTML = '<div class="alert alert-success alert-small">✅ Vehicle validated successfully.</div>';
      submitBtn.disabled = false;
    }
  })
  .catch(error => {
    console.error('❌ API Error:', error);
    validationMsg.innerHTML = '<div class="alert alert-danger alert-small">❌ Could not validate vehicle. Try again later.</div>';
    submitBtn.disabled = true;
  });
}
</script>

</body>
</html>
