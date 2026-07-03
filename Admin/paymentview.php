<?php

include("header.php");
include("../dboperation.php");

$obj = new dboperation();

// ✅ Ensure customer is logged in



// ✅ Fetch only logged-in customer's payments
$s = "SELECT 
        p.payment_id,
        c.customer_name,
        pr.product_name,
        pr.product_image,
        p.totalamount,
        p.date
      FROM tbl_payment p
      LEFT JOIN tbl_cartdetails b ON p.cart_id = b.cart_id
      LEFT JOIN tbl_customer c ON b.customer_id = c.customer_id
      LEFT JOIN tbl_product pr ON b.product_id = pr.product_id
      ORDER BY p.date DESC";

$res = $obj->executequery($s);
?>

<div class="container mt-5">
  <div class="card shadow-lg rounded">
    <div class="card-header bg-success text-white">
      <h4 class="mb-0">💳 My Payment History</h4>
    </div>
    
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered table-hover text-center align-middle">
          <thead class="table-dark">
            <tr>
              <th scope="col">Payment ID</th>
              <th scope="col">Customer Name</th>
              <th scope="col">Product Name</th>
               <th scope="col">Product Image</th>
              <th scope="col">Payment Date</th>
              <th scope="col">Total Amount</th>
            </tr>
          </thead>
          <tbody>
            <?php 
            if (mysqli_num_rows($res) > 0) {
              while ($r = mysqli_fetch_assoc($res)) { ?>
                <tr>
                  <td><?php echo $r["payment_id"]; ?></td>
                  <td><?php echo $r["customer_name"]; ?></td>
                  <td><?php echo $r["product_name"]; ?></td>
                    <td><img src="../uploads/<?php echo $r['product_image']; ?>" alt="image" style="width: 120px; height: 80px; "></td>
                  <td><?php echo date('d M Y', strtotime($r["date"])); ?></td>
                  <td>₹<?php echo number_format($r["totalamount"], 2); ?></td>
                </tr>
              <?php } 
            } else { ?>
              <tr>
                <td colspan="5" class="text-center text-muted">
                  <i class="bi bi-info-circle"></i> No payment records found
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div> 
  </div>
</div>

<?php
include("footer.php");
?>
