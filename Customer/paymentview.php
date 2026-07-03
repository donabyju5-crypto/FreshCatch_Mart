<?php
session_start();
include_once("../dboperation.php");

$obj = new dboperation();

if (!isset($_SESSION['customer_id'])) {
    echo "<script>alert('Please login first');window.location='login.php';</script>";
    exit;
}

$customer_id = $_SESSION['customer_id'];

$sql = "SELECT 
            p.payment_id,
            c.customer_name,
            pr.product_name,
            pr.product_image,
            b.quantity,
            p.totalamount,
            p.date,
            p.status
        FROM tbl_payment p
        LEFT JOIN tbl_cartdetails b ON p.cart_id = b.cart_id
        LEFT JOIN tbl_customer c ON p.customer_id = c.customer_id
        LEFT JOIN tbl_product pr ON b.product_id = pr.product_id
        WHERE p.customer_id = '$customer_id'
        ORDER BY p.date DESC";

$res = $obj->executequery($sql);
?>

<?php include("header.php"); ?>

<div class='container py-5'>
  <h2 class='text-center mb-4'>My Orders</h2>

  <div class='table-responsive'>
    <table class='table table-bordered table-striped text-center align-middle'>
      <thead class='table-dark'>
        <tr>
          <th>Customer Name</th>
          <th>Product</th>
          <th>Image</th>
          <th>Quantity</th>
          <th>Total Amount</th>
          <th>Status</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if ($res && mysqli_num_rows($res) > 0) {
          while ($row = mysqli_fetch_assoc($res)) {

            $imagePath = "../uploads/" . $row['product_image'];
            if (!file_exists($imagePath)) $imagePath = "../assets/no-image.png";

            echo "<tr>";
            echo "<td>{$row['customer_name']}</td>";
            echo "<td>{$row['product_name']}</td>";
            echo "<td><img src='{$imagePath}' width='70' height='70' style='object-fit:cover;border-radius:10px;'></td>";
            echo "<td>{$row['quantity']}</td>";
            echo "<td>₹{$row['totalamount']}</td>";

            $statusClass = strtolower($row['status']) == 'paid' ? "badge bg-success" : "badge bg-warning text-dark";
            echo "<td><span class='{$statusClass}'>" . strtoupper($row['status']) . "</span></td>";
            echo "<td>{$row['date']}</td>";
            echo "</tr>";
          }
        } else {
          echo "<tr><td colspan='8'>No orders found.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

<?php include("footer.php"); ?>
