<?php
$grand_total = isset($_GET['grand_total']) ? (float)$_GET['grand_total'] : 0;
$upi_id = "merchant@upi"; // change this to your real UPI ID
$upi_url = urlencode("upi://pay?pa=$upi_id&pn=MyShop&am=$grand_total&cu=INR");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Secure Payment | Checkout</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<style>
body {
  background: linear-gradient(135deg, #e0f7fa, #b2ebf2);
  font-family: 'Poppins', sans-serif;
  display: flex;
  justify-content: center;
  align-items: flex-start;
  min-height: 100vh;
  padding: 50px 15px;
}

.payment-card {
  background: #ffffffcc;
  backdrop-filter: blur(10px);
  border-radius: 20px;
  box-shadow: 0 12px 30px rgba(0,0,0,0.15);
  width: 100%;
  max-width: 480px;
  padding: 35px 30px;
}

.payment-card h4 {
  text-align: center;
  font-weight: 700;
  color: #004d61;
  margin-bottom: 25px;
}

.grand-total {
  background: linear-gradient(135deg, #a7ff83, #17b978);
  color: #004d61;
  text-align: center;
  font-size: 20px;
  font-weight: 600;
  padding: 14px;
  border-radius: 12px;
  margin-bottom: 25px;
}

.payment-methods {
  display: flex;
  justify-content: space-around;
  flex-wrap: wrap;
  gap: 10px;
  margin-bottom: 20px;
}
.payment-methods input { display: none; }
.payment-methods label {
  border-radius: 10px;
  background: #e0f2f1;
  border: 2px solid transparent;
  cursor: pointer;
  padding: 8px;
  transition: all 0.3s ease;
}
.payment-methods label:hover { background: #c8e6c9; }
.payment-methods input:checked + label {
  border: 2px solid #17b978;
  box-shadow: 0 0 10px rgba(23,185,120,0.4);
}
.payment-methods label img { width: 55px; }

.hidden { display: none; }

.instructions {
  background: #f1f8e9;
  border-radius: 10px;
  text-align: center;
  padding: 15px;
  color: #004d40;
}
.instructions img {
  margin-top: 10px;
  width: 180px;
  border-radius: 10px;
  border: 1px solid #ccc;
}

.form-control {
  background: #ffffffaa;
  border: 1px solid #ccc;
  border-radius: 10px;
  color: #333;
}
.form-control:focus {
  border-color: #17b978;
  box-shadow: 0 0 8px rgba(23,185,120,0.5);
}

.btn-pay {
  background: linear-gradient(135deg, #17b978, #00e676);
  border: none;
  color: white;
  border-radius: 10px;
  padding: 14px;
  font-size: 18px;
  font-weight: 600;
  transition: 0.3s ease;
}
.btn-pay:hover {
  transform: scale(1.05);
  box-shadow: 0 8px 20px rgba(23,185,120,0.4);
}
</style>
</head>
<body>

<div class="payment-card">
  <h4><i class="fas fa-lock me-2"></i> Secure Payment</h4>

  <div class="grand-total">
    Total Payable: ₹<?php echo number_format($grand_total, 2); ?>
  </div>

  <!-- Payment Method Selector -->
    <div class="payment-methods">
        <input type="radio" id="visa" name="payment_method" value="Visa" checked>
        <label for="visa"><img src="https://img.icons8.com/color/48/000000/visa.png" alt="Visa"></label>

        <input type="radio" id="mastercard" name="payment_method" value="MasterCard">
        <label for="mastercard"><img src="https://img.icons8.com/color/48/000000/mastercard.png" alt="MasterCard"></label>

        <input type="radio" id="paypal" name="payment_method" value="PayPal">
        <label for="paypal"><img src="https://img.icons8.com/color/48/000000/paypal.png" alt="PayPal"></label>

        <input type="radio" id="upi" name="payment_method" value="UPI">
        <label for="upi"><img src="images/upi.webp" alt="UPI"></label>
    </div>

    <!-- Payment Form -->
    <form method="POST" action="paymentaction.php">
        <input type="hidden" name="totalamount" value="<?php echo $grand_total; ?>">

        <!-- Card Fields -->
        <div id="cardFields" class="card-fields">
            <div class="mb-3 position-relative">
                <label for="cardNumber" class="form-label">Card Number</label>
                <input type="text" id="cardNumber" class="form-control form-control-lg" placeholder="1234 5678 9012 3456" minlength="16" maxlength="19" required>
                <img id="dynamicCardIcon" src="https://img.icons8.com/color/48/000000/visa.png" class="card-icon" width="45" alt="Card Icon">
            </div>

            <div class="mb-3">
                <label for="cardHolder" class="form-label">Cardholder Name</label>
                <input type="text" id="cardHolder" class="form-control form-control-lg" placeholder="John Doe" required>
            </div>

            <div class="row">
                <div class="col-6 mb-3">
                    <label for="expDate" class="form-label">Expiration</label>
                    <input type="text" id="expDate" class="form-control form-control-lg" placeholder="MM/YYYY" minlength="6" maxlength="7" required>
                </div>
                <div class="col-6 mb-3">
                    <label for="cvv" class="form-label">CVV</label>
                    <input type="password" id="cvv" class="form-control form-control-lg" placeholder="•••" minlength="3" maxlength="4" required>
                </div>
            </div>
        </div>

        <!-- Instructions for PayPal/UPI -->
        <div id="instructions" class="instructions hidden">
            <strong>Instructions:</strong>
            <p id="instructionsText">Follow the steps for your selected payment method.</p>
            <img id="upiQR" src="" alt="UPI QR" class="hidden">
        </div>

        <div class="d-grid mt-4">
            <button type="submit" name="submit" class="btn btn-pay btn-lg">
                <i class="fas fa-lock me-2"></i> Pay ₹<?php echo number_format($grand_total, 2); ?>
            </button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const cardFields = document.getElementById('cardFields');
const dynamicIcon = document.getElementById('dynamicCardIcon');
const instructions = document.getElementById('instructions');
const instructionsText = document.getElementById('instructionsText');
const upiQR = document.getElementById('upiQR');
const paymentMethods = document.querySelectorAll('input[name="payment_method"]');

paymentMethods.forEach(method => {
    method.addEventListener('change', () => {
        if (method.value === 'Visa' || method.value === 'MasterCard') {
            cardFields.classList.remove('hidden');
            instructions.classList.add('hidden');
            upiQR.classList.add('hidden');
            cardFields.querySelectorAll('input').forEach(inp => inp.required = true);

            dynamicIcon.src = method.value === 'Visa' 
                ? 'https://img.icons8.com/color/48/000000/visa.png'
                : 'https://img.icons8.com/color/48/000000/mastercard.png';
        } else {
            cardFields.classList.add('hidden');
            instructions.classList.remove('hidden');
            cardFields.querySelectorAll('input').forEach(inp => inp.required = false);

            if(method.value === 'PayPal') {
                instructionsText.innerHTML = 'You will be redirected to PayPal to complete your payment securely.';
                upiQR.classList.add('hidden');
            } else if(method.value === 'UPI') {
                instructionsText.innerHTML = 'Scan this QR code with your UPI app to pay:';
                upiQR.src = 'https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=upi://pay?pa=example@upi&pn=Demo&am=<?php echo $grand_total; ?>';
                upiQR.classList.remove('hidden');
            }
        }
    });
});

// Trigger initial change
document.querySelector('input[name="payment_method"]:checked').dispatchEvent(new Event('change'));
</script>

</body>
</html>