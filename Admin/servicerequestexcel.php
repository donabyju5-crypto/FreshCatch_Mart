<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include("../dboperation.php"); 
$obj = new dboperation();

$orders = [];
$from = $to = '';

if (isset($_POST['filter'])) {
    $from = $_POST['fromdate'];
    $to   = $_POST['todate'];

    // ✅ Query: Fetch paid orders between dates
    $sql = "SELECT pay.payment_id, pay.date AS payment_date, pay.status,
                   c.customer_name,
                   p.product_name
            FROM tbl_payment pay
            INNER JOIN tbl_cart cart ON pay.cart_id = cart.cart_id
            INNER JOIN tbl_cartdetails cd ON cart.cart_id = cd.cart_id
            INNER JOIN tbl_product p ON cd.product_id = p.product_id
            INNER JOIN tbl_customer c ON cd.customer_id = c.customer_id
            WHERE DATE(pay.date) BETWEEN '$from' AND '$to'
            ORDER BY pay.date ASC";

    $res = $obj->executequery($sql);

    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $orders[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>FreshCatch Paid Orders Report</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <h2 class="mb-4 text-center">FreshCatch Paid Orders Report</h2>

  <!-- Filter Form -->
  <form method="post" class="row g-3 mb-4">
    <div class="col-md-4">
      <label class="form-label">From Date</label>
      <input type="date" name="fromdate" class="form-control" value="<?php echo $from; ?>" required>
    </div>
    <div class="col-md-4">
      <label class="form-label">To Date</label>
      <input type="date" name="todate" class="form-control" value="<?php echo $to; ?>" required>
    </div>
    <div class="col-md-4 d-flex align-items-end">
      <button type="submit" name="filter" class="btn btn-primary w-100">Filter</button>
    </div>
  </form>

  <?php if (!empty($orders)) { ?>
    <!-- Export to Excel Button -->
    <form method="post" action="export_excel.php">
      <input type="hidden" name="fromdate" value="<?php echo $from; ?>">
      <input type="hidden" name="todate" value="<?php echo $to; ?>">
      <button type="submit" class="btn btn-success mb-4">Export to Excel</button>
    </form>

    <!-- Results Table -->
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>Payment ID</th>
          <th>Customer Name</th>
          <th>Product Name</th>
          <th>Payment Date</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($orders as $ord) { ?>
          <tr>
            <td><?php echo $ord['payment_id']; ?></td>
            <td><?php echo $ord['customer_name']; ?></td>
            <td><?php echo $ord['product_name']; ?></td>
            <td><?php echo $ord['payment_date']; ?></td>
            <td><?php echo ucfirst($ord['status']); ?></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  <?php } elseif (isset($_POST['filter'])) { ?>
    <p class="text-center text-danger">No paid orders found in this date range.</p>
  <?php } ?>
</div>

</body>
</html>
