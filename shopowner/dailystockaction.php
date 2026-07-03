<?php
session_start();
include_once("../dboperation.php");
$obj = new dboperation();

if (isset($_POST['submit'])) {

    // Sanitize inputs
    $product_id   = intval($_POST['product_id']);
    $stock        = intval($_POST['stock']);
    $amount       = floatval($_POST['amount']);
    $shopowner_id = intval($_SESSION['shopowner_id']);

    // Correct PHP date
    $stock_date = date('Y-m-d');


    // ===========================================
    // 1️⃣ Insert new daily stock entry
    // ===========================================
    $sql = "INSERT INTO tbl_dailystock (shopowner_id, product_id, stock, stock_date, amount) 
            VALUES ('$shopowner_id', '$product_id', '$stock', '$stock_date', '$amount')";
    $result = $obj->executequery($sql);


    // ===========================================
    // 2️⃣ Update tbl_product (stock + amount)
    // ===========================================
    if ($result == 1) {

        // Add new stock and update amount/price
        $sql_update = "
            UPDATE tbl_product 
            SET 
                stock = stock + $stock,
                amount = '$amount'
            WHERE product_id = '$product_id' 
              AND shopowner_id = '$shopowner_id'
        ";
        
        $obj->executequery($sql_update);

        echo "<script>alert('Stock & Price Updated Successfully');window.location='dailystock.php'</script>";
    } else {
        echo "<script>alert('Failed to Add Stock!');window.location='dailystock.php'</script>";
    }
}
?>
