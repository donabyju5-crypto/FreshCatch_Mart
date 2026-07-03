<?php
include_once("header.php");
include_once("../dboperation.php");

if (isset($_GET['shopowner_id']) && isset($_GET['plan_id'])) {
    $shopowner_id = $_GET['shopowner_id'];
    $plan_id = $_GET['plan_id'];
    $obj = new dboperation();
    $sql = "SELECT * FROM tbl_plan WHERE plan_id = '$plan_id'";
    $res = $obj->executequery($sql);
    $plan = mysqli_fetch_assoc($res);

    $days = $plan['days'];
    $renewdate = date('Y-m-d', strtotime("+$days days"));
} else {
    echo "<script>alert('Invalid access.'); window.location.href='viewplan.php';</script>";
    exit();
}
?>

<div class="content-wrapper d-flex justify-content-center align-items-center" style="min-height:100vh; background: linear-gradient(to right, #f0f4f8, #d9e2ec); padding-top: 120px; font-family: 'Segoe UI', sans-serif;">
  <div class="card shadow-lg" style="max-width: 600px; width: 100%; margin: auto; border-radius: 15px; background-color: #ffffff;">
    <div class="card-body p-4">
      <div class="card-title text-center" style="font-size: 26px; font-weight: bold; color: #0d3b66;">Plan Payment</div>
      <hr style="border: 1px solid #0d3b66;">
      <div class="text-center mb-4">
        <img src="images/Google_Pay.png" alt="Google Pay" class="mx-2" style="width: 80px; object-fit: contain;">
        <img src="images/visa.png" alt="Visa" class="mx-2" style="width: 80px; object-fit: contain;">
        <img src="images/mastercard.png" alt="MasterCard" class="mx-2" style="width: 80px; object-fit: contain;">
      </div>

      <form action="planpaymentaction.php" method="POST">
        <input type="hidden" name="shopowner_id" value="<?php echo $shopowner_id; ?>">
        <input type="hidden" name="plan_id" value="<?php echo $plan_id; ?>">
        <input type="hidden" name="days" value="<?php echo $plan['days']; ?>">

        <div class="form-group mb-3">
          <label class="fw-bold" style="color: #0d3b66;">Payment Name</label>
          <input type="text" class="form-control" name="paymentname" value="<?php echo $plan['plan_name']; ?>" readonly style="border: 1px solid #0d3b66;">
        </div>

        <div class="form-group mb-3">
          <label class="fw-bold" style="color: #0d3b66;">Amount</label>
          <input type="number" class="form-control" name="amount" value="<?php echo $plan['amount']; ?>" readonly style="border: 1px solid #0d3b66;">
        </div>

        <div class="form-group mb-3">
          <label class="fw-bold" style="color: #0d3b66;">Renewal Date</label>
          <input type="date" class="form-control" name="renewdate" value="<?php echo $renewdate; ?>" readonly style="border: 1px solid #0d3b66;">
        </div>

        <div class="form-group mb-3">
          <label class="fw-bold" style="color: #0d3b66;">Payment Method</label>
          <select class="form-control" name="Payment_Method" required onchange="updatePaymentFields()" style="border: 1px solid #0d3b66;">
            <option value="Credit Card">Credit Card</option>
            <option value="Debit Card">Debit Card</option>
            <option value="Net Banking">Net Banking</option>
            <option value="UPI">UPI</option>
          </select>
        </div>

        <div id="payment-fields">
          <div class="form-group mb-3">
            <label class="fw-bold" style="color: #0d3b66;">Card Number</label>
            <input type="text" class="form-control" name="cardnumber" placeholder="Enter your card number"minlength="16" maxlength="19" required style="border: 1px solid #0d3b66;">
          </div>
          <div class="form-group mb-3">
            <label class="fw-bold" style="color: #0d3b66;">CVV</label>
            <input type="text" class="form-control" name="cvv" placeholder="Enter CVV"minlength="3" maxlength="4" required style="border: 1px solid #0d3b66;">
          </div>
          <div class="form-group mb-3">
            <label class="fw-bold" style="color: #0d3b66;">Expiry Date</label>
            <input type="month" class="form-control" name="expirydate" required style="border: 1px solid #0d3b66; color: #000;">
          </div>
        </div>

        <div class="form-group text-center mt-4">
          <button type="submit" name="submit" class="btn px-5 fw-bold text-white" style="background-color: #0d3b66; border: none; border-radius: 8px;">Pay Now</button>
          <a href="plan.php" class="btn px-5 fw-bold text-white" style="background-color: #6c757d; border: none; border-radius: 8px;">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  function updatePaymentFields() {
    const method = document.querySelector('[name="Payment_Method"]').value;
    const fields = document.getElementById('payment-fields');
    fields.innerHTML = '';

    if (method === 'Credit Card' || method === 'Debit Card') {
      fields.innerHTML = `
        <div class="form-group mb-3">
          <label class="fw-bold" style="color: #0d3b66;">Card Number</label>
          <input type="text" class="form-control" name="cardnumber" placeholder="Enter your card number" required style="border: 1px solid #0d3b66;">
        </div>
        <div class="form-group mb-3">
          <label class="fw-bold" style="color: #0d3b66;">CVV</label>
          <input type="text" class="form-control" name="cvv" placeholder="Enter CVV" required style="border: 1px solid #0d3b66;">
        </div>
        <div class="form-group mb-3">
          <label class="fw-bold" style="color: #0d3b66;">Expiry Date</label>
          <input type="month" class="form-control" name="expirydate" required style="border: 1px solid #0d3b66; color: #000;">
        </div>
      `;
    } else if (method === 'Net Banking') {
      fields.innerHTML = `
        <div class="form-group mb-3">
          <label class="fw-bold" style="color: #0d3b66;">Bank Name</label>
          <input type="text" class="form-control" name="bankname" placeholder="Enter your bank name" required style="border: 1px solid #0d3b66;">
        </div>
      `;
    } else if (method === 'UPI') {
      fields.innerHTML = `
        <div class="form-group mb-3">
          <label class="fw-bold" style="color: #0d3b66;">UPI ID</label>
          <input type="text" class="form-control" name="upiid" placeholder="Enter your UPI ID" required style="border: 1px solid #0d3b66;">
        </div>
      `;
    }
  }
</script>

<?php include_once("footer.php"); ?>