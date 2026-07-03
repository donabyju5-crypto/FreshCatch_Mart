<?php
session_start();
include("header.php");
include("../dboperation.php");

$obj = new dboperation();
$customer_id = $_SESSION['customer_id'];

// Fetch only items NOT purchased yet (cart_id = 0)
$s = "SELECT 
        b.cartdetails_id,
        b.product_id,
        b.date, 
        b.amount, 
        b.quantity,
        p.product_name, 
        p.product_image,
        p.stock
      FROM tbl_cartdetails b 
      JOIN tbl_product p ON b.product_id = p.product_id 
      WHERE b.customer_id = '$customer_id' AND b.cart_id = 0";

$res = $obj->executequery($s);

$grand_total = 0;
$cart_ids = [];
$out_of_stock_message = "";
?>

<div class="container py-5">
  <div class="card shadow-lg border-0 rounded-3">
    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
      <h4 class="mb-0"><i class="bi bi-cart-check-fill"></i> Your Cart</h4>
      <span class="badge bg-light text-dark fs-6">Cart Summary</span>
    </div>
    
    <div class="card-body">

      <?php
      // -------------------- STOCK CHECK --------------------
      mysqli_data_seek($res, 0); // Reset pointer
      while ($r = mysqli_fetch_assoc($res)) {
          if ($r['stock'] < $r['quantity']) {
              $out_of_stock_message = "❌ <b>{$r['product_name']}</b> has only <b>{$r['stock']}</b> left but you added <b>{$r['quantity']}</b>.";
              break;
          }
      }
      mysqli_data_seek($res, 0);
      // -----------------------------------------------------
      ?>

      <?php if ($out_of_stock_message): ?>
      <div class="alert alert-danger fw-bold">
        <?= $out_of_stock_message ?><br>
        Please remove or reduce quantity to continue.
      </div>
      <?php endif; ?>

      <div class="table-responsive">
        <table class="table align-middle table-striped table-hover">
          <thead class="table-dark">
            <tr>
              <th>Product</th>
              <th>Image</th>
              <th>Quantity</th>
              <th>Booked Date</th>
              <th>Amount</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>

            <?php while ($r = mysqli_fetch_array($res)) { 
              $grand_total += $r["amount"];
              $cart_ids[] = $r["cartdetails_id"];
            ?>
            <tr>
              <td><?php echo $r["product_name"]; ?></td>

              <td>
                <img src="../uploads/<?php echo $r['product_image']; ?>" 
                     class="img-thumbnail rounded shadow-sm"
                     style="width:80px; height:80px; object-fit:cover;">
              </td>

              <td>
                <?php echo $r["quantity"]; ?>

                <?php if ($r["stock"] < $r["quantity"]) { ?>
                    <span class="badge bg-danger ms-2">Low Stock</span>
                <?php } ?>
              </td>

              <td><?php echo date("d M Y", strtotime($r["date"])); ?></td>

              <td class="text-success fw-bold">₹<?php echo number_format($r["amount"], 2); ?></td>

              <td>
                <a href="cartremove.php?id=<?php echo $r['cartdetails_id']; ?>" 
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('Are you sure you want to remove this item?');">
                  <i class="bi bi-trash-fill"></i> Remove
                </a>
              </td>
            </tr>
            <?php } ?>

            <tr class="table-success fw-bold fs-5">
              <td colspan="4" class="text-end">Grand Total</td>
              <td>₹<?php echo number_format($grand_total, 2); ?></td>
              <td></td>
            </tr>

          </tbody>
        </table>
      </div>

      <?php 
      if (!empty($cart_ids) && !$out_of_stock_message) { 
        $cart_id_string = implode(",", $cart_ids);
      ?>
      <div class="d-flex justify-content-end mt-4">
        <a href="delivery.php?grand_total=<?php echo $grand_total; ?>&cart_id=<?php echo $cart_id_string; ?>" 
           class="btn btn-lg btn-success px-4 shadow-sm">
          <i class="bi bi-credit-card-fill"></i> Proceed to Payment
        </a>
      </div>
      <?php } ?>

    </div>
  </div>
</div>

<?php include("footer.php"); ?>
