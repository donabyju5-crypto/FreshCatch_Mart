<?php
include_once("../dboperation.php");
$obj = new dboperation();

// ✅ Get Paid Orders Count per Product
$sql = "SELECT p.product_name, COUNT(cd.product_id) AS paid_orders
        FROM tbl_product p
        JOIN tbl_cartdetails cd ON p.product_id = cd.product_id
        JOIN tbl_cart c ON cd.cart_id = c.cart_id
        JOIN tbl_payment pay ON c.cart_id = pay.cart_id
        WHERE pay.status = 'paid'
        GROUP BY p.product_id";

$result = $obj->executequery($sql);

$labels = [];
$counts = [];
while ($row = mysqli_fetch_assoc($result)) {
    $labels[] = $row['product_name'];
    $counts[] = $row['paid_orders'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>FreshCatch Paid Orders Report</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <h2 align="center">FreshCatch Paid Orders (Product-wise)</h2>
    <div style="width:60%; margin:auto;">
        <canvas id="paidOrdersChart"></canvas>
    </div>

    <script>
        new Chart(document.getElementById("paidOrdersChart"), {
            type: "pie",
            data: {
                labels: <?php echo json_encode($labels); ?>,
                datasets: [{
                    data: <?php echo json_encode($counts); ?>,
                    backgroundColor: [
                        '#FF6384','#36A2EB','#FFCE56','#4BC0C0',
                        '#9966FF','#FF9F40','#2ECC71','#8E44AD'
                    ]
                }]
            },
            options: {
                plugins: {
                    legend: { position: "bottom" }
                }
            }
        });
    </script>
</body>
</html>
