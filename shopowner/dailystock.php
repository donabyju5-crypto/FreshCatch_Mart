<?php  
session_start();
include('header.php');
include_once("../dboperation.php");
$obj = new dboperation();

$sql = "SELECT * FROM tbl_product";
$res = $obj->executequery($sql);

if (isset($_SESSION['shopowner_id'])) {
    $shopowner_id = $_SESSION['shopowner_id'];
} else {
    echo "<script>alert('Please login first!'); window.location.href='../login.php';</script>";
    exit();
}

?>

<!-- Spacer to push below fixed header -->
<div style="height: 140px;"></div>

<style>
/* ===== Form Styling ===== */
.stock-form-container {
  max-width: 700px;
  margin: 0 auto 80px auto;
  padding: 60px 40px;
  background: linear-gradient(135deg, #f6fbfd, #ffffff);
  border-radius: 15px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.08);
  text-align: center;
  min-height: 600px; /* 👈 Makes the form visually longer */
}

.stock-form-container h2 {
  font-size: 28px;
  font-weight: 700;
  color: #004f6e;
  margin-bottom: 10px;
}

.stock-form-container p {
  color: #555;
  font-size: 15px;
  margin-bottom: 30px;
}

.form-group {
  margin-bottom: 30px; /* More space between fields */
  text-align: left;
}

.form-group label {
  font-weight: 600;
  font-size: 14px;
  margin-bottom: 6px;
  display: block;
  color: #333;
}

.form-control, .form-select {
  height: 50px;
  border-radius: 8px;
  border: 1px solid #ccc;
  padding: 0 15px;
  transition: 0.3s;
}

.form-control:focus, .form-select:focus {
  border-color: #004f6e;
  box-shadow: 0 0 6px rgba(0,79,110,0.2);
}

/* ===== Themed button ===== */
.btn-theme {
  background: linear-gradient(135deg, #004f6e, #007b9e);
  border: none;
  color: #fff !important;
  padding: 14px 0;
  border-radius: 40px;
  font-weight: 600;
  letter-spacing: 0.5px;
  transition: all 0.3s;
  display: block;
  width: 100%;
  cursor: pointer;
}

.btn-theme:hover {
  background: linear-gradient(135deg, #007b9e, #004f6e);
  transform: translateY(-3px) scale(1.02);
  box-shadow: 0 8px 18px rgba(0,0,0,0.25);
}
</style>

<!-- ===== Stock Form Section ===== -->
<div class="stock-form-container">
    <h2>📦 Daily Stock Update</h2>
    <p>Add or update stock and pricing for your products.</p>

    <form method="post" action="dailystockaction.php">
        
        <!-- Product Dropdown -->
        <div class="form-group">
            <label for="product_id">Select Product</label>
            <select class="form-control" name="product_id" id="selproduct_id" required>
                <option value="" disabled selected hidden>-- Select a Product --</option>
                <?php while($display = mysqli_fetch_array($res)) { ?>
                    <option value="<?php echo $display["product_id"]; ?>">
                        <?php echo $display["product_name"]; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <!-- Stock Quantity -->
        <div class="form-group">
            <label for="stock">Stock Quantity</label>
            <input type="number" class="form-control" id="stock" name="stock" placeholder="Enter stock quantity" required>
        </div>

        <!-- Amount -->
        <div class="form-group">
            <label for="amount">Amount (₹)</label>
            <input type="number" class="form-control" id="amount" name="amount" placeholder="Enter price (₹)" required>
        </div>

        <!-- Submit Button -->
        <button type="submit" name="submit"class="btn-theme">
          <i class="bi bi-save"></i> Save Product Details
        </button>
    </form>
</div>

<?php include('footer.php'); ?>