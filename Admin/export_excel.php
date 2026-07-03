<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include("../dboperation.php");
$obj = new dboperation();

if (isset($_POST['fromdate']) && isset($_POST['todate'])) {
    $from = $_POST['fromdate'];
    $to   = $_POST['todate'];

    // ✅ Fetch orders within date range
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

    // Set headers for Excel download
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=FreshCatch_PaidOrders_Report.xls");
    header("Pragma: no-cache");
    header("Expires: 0");

    echo "<table border='1'>";
    echo "<thead>
            <tr style='background:#d9edf7;'>
                <th>Payment ID</th>
                <th>Customer Name</th>
                <th>Product Name</th>
                <th>Payment Date</th>
                <th>Status</th>
            </tr>
          </thead>";
    echo "<tbody>";

    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            echo "<tr>";
            echo "<td>" . $row['payment_id'] . "</td>";
            echo "<td>" . $row['customer_name'] . "</td>";
            echo "<td>" . $row['product_name'] . "</td>";
            echo "<td>" . $row['payment_date'] . "</td>";
            echo "<td>" . ucfirst($row['status']) . "</td>";
            echo "</tr>";
        }
    }

    echo "</tbody></table>";
    exit;
} else {
    echo "❌ Invalid request. Please filter by date first.";
}
