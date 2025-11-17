<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const paymentMethodSelect = document.getElementById("payment_method");
            const creditCardSection = document.getElementById("credit-card-details");
            const paypalSection = document.getElementById("paypal-details");
            const bankTransferSection = document.getElementById("bank-transfer-details");

            // Hide all payment method details initially
            creditCardSection.style.display = "none";
            paypalSection.style.display = "none";
            bankTransferSection.style.display = "none";

            // Event listener for the payment method selection
            paymentMethodSelect.addEventListener("change", function() {
                // Hide all sections first
                creditCardSection.style.display = "none";
                paypalSection.style.display = "none";
                bankTransferSection.style.display = "none";

                // Show the relevant section based on selected payment method
                const selectedMethod = paymentMethodSelect.value;

                if (selectedMethod === "credit_card") {
                    creditCardSection.style.display = "block";
                } else if (selectedMethod === "paypal") {
                    paypalSection.style.display = "block";
                } else if (selectedMethod === "bank_transfer") {
                    bankTransferSection.style.display = "block";
                }
            });
        });
    </script>
</head>
<body>
    <div class="container">
        <h1 class="my-4">Make Payment</h1>

        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @elseif (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <!-- Payment Form -->
        <form method="POST" action="{{ route('payment.process') }}">
            @csrf
            <div class="mb-3">
                <label for="amount" class="form-label">Amount to Pay:</label>
                <input type="text" class="form-control" id="amount" name="amount" value="1500" readonly>
            </div>

            <div class="mb-3">
                <label for="payment_method" class="form-label">Payment Method:</label>
                <select class="form-control" id="payment_method" name="payment_method">
                    <option value="credit_card">Credit Card</option>
                    <option value="paypal">PayPal</option>
                    <option value="bank_transfer">Bank Transfer</option>
                </select>
            </div>

            <!-- Credit Card Payment Section -->
            <div id="credit-card-details" style="display: none;">
                <h4>Credit Card Details</h4>
                <div class="mb-3">
                    <label for="card_number" class="form-label">Card Number</label>
                    <input type="text" class="form-control" id="card_number" name="card_number">
                </div>
                <div class="mb-3">
                    <label for="expiration_date" class="form-label">Expiration Date</label>
                    <input type="text" class="form-control" id="expiration_date" name="expiration_date">
                </div>
                <div class="mb-3">
                    <label for="cvv" class="form-label">CVV</label>
                    <input type="text" class="form-control" id="cvv" name="cvv">
                </div>
            </div>

            <!-- PayPal Payment Section -->
            <div id="paypal-details" style="display: none;">
                <h4>PayPal Details</h4>
                <div class="mb-3">
                    <label for="paypal_email" class="form-label">PayPal Email</label>
                    <input type="email" class="form-control" id="paypal_email" name="paypal_email">
                </div>
            </div>

            <!-- Bank Transfer Payment Section -->
            <div id="bank-transfer-details" style="display: none;">
                <h4>Bank Transfer Details</h4>
                <div class="mb-3">
                    <label for="bank_name" class="form-label">Bank Name</label>
                    <input type="text" class="form-control" id="bank_name" name="bank_name">
                </div>
                <div class="mb-3">
                    <label for="account_number" class="form-label">Account Number</label>
                    <input type="text" class="form-control" id="account_number" name="account_number">
                </div>
                <div class="mb-3">
                    <label for="reference" class="form-label">Transfer Reference</label>
                    <input type="text" class="form-control" id="reference" name="reference">
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Proceed to Pay</button>
        </form>
    </div>
</body>
</html>
