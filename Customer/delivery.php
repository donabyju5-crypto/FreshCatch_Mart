<?php 
include_once('header.php'); 

// ✅ Retrieve cart_id and grand_total from URL
$cart_id = isset($_GET['cart_id']) ? $_GET['cart_id'] : '';
$grand_total = isset($_GET['grand_total']) ? $_GET['grand_total'] : '';
?>

<div class="content-wrapper">
  <div class="row">
    <div class="col-12 grid-margin stretch-card">
      <div class="card">
        <div class="card-body">
          <h4 class="card-title">Delivery Address</h4>

          <form class="forms-sample" action="deliveryaction.php" method="post">
            <!-- Hidden fields to pass cart_id and grand_total -->
            <input type="hidden" name="cart_id" value="<?php echo htmlspecialchars($cart_id); ?>">
            <input type="hidden" name="grand_total" value="<?php echo htmlspecialchars($grand_total); ?>">

            <div class="form-group">
              <label for="contact_no">Contact Number</label>
              <input type="text" class="form-control" id="contact_no" name="contact_no" required>
            </div>

            <div class="form-group">
              <label for="address">Address</label>
              <textarea class="form-control" name="address" id="address" rows="4" required></textarea>
            </div>

            <div class="form-group">
              <label for="pincode">Pin Code</label>
              <input type="text" class="form-control" name="pincode" id="pincode"pattern="^\d{6}$" title="Enter exactly 6 digits" maxlength="6"  required>
            </div>

            <div class="form-group">
              <label for="landmark">Landmark</label>
              <textarea class="form-control" name="landmark" id="landmark" rows="2"></textarea>
            </div>

            <button type="submit" name="submit" class="btn btn-primary mr-2">Submit</button>
            <button type="reset" class="btn btn-light">Cancel</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include_once('footer.php'); ?>
