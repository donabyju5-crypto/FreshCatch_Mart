<?php
session_start();
include_once("../dboperation.php");

$obj = new dboperation();

if (isset($_POST['submit'])) {

    if (!isset($_SESSION['customer_id'])) {
        echo "<script>alert('Please login first!');window.location='login.php';</script>";
        exit;
    }

    $customer_id = intval($_SESSION['customer_id']);
    $today = date('Y-m-d');
    $status = 'paid';

    // 🌟 STEP 1 — CHECK STOCK BEFORE ORDER CONFIRMATION
    $sql_items = "SELECT cd.product_id, cd.quantity, p.stock, p.product_name
                  FROM tbl_cartdetails cd
                  INNER JOIN tbl_product p ON cd.product_id = p.product_id
                  WHERE cd.customer_id = '$customer_id' AND cd.cart_id = 0";

    $res_stock = $obj->executequery($sql_items);

    while ($row = mysqli_fetch_assoc($res_stock)) {
        if ($row['stock'] < $row['quantity']) {

            $productName = $row['product_name'];
            $available   = $row['stock'];
            $needed      = $row['quantity'];

            echo "<script>
                    alert('❌ Out of stock! $productName has only $available left but you ordered $needed.');
                    window.location='cart.php';
                  </script>";
            exit;
        }
    }


    // 🌟 STEP 2 — INSERT NEW CART (ORDER)
    $insert_cart = "INSERT INTO tbl_cart (date, grand_total, status) 
                    VALUES ('$today', '0', '$status')";
    $result_cart = $obj->executequery($insert_cart);

    if ($result_cart) {

        $cart_id = mysqli_insert_id($obj->con);

        // Attach all current cartdetails to this order
        $update_cartdetails = "UPDATE tbl_cartdetails 
                               SET cart_id = '$cart_id' 
                               WHERE cart_id = 0 AND customer_id = '$customer_id'";
        $obj->executequery($update_cartdetails);


        // 🌟 STEP 3 — CALCULATE FINAL TOTAL
        $sql_total = "SELECT SUM(amount) AS total FROM tbl_cartdetails WHERE cart_id = '$cart_id'";
        $res_total = $obj->executequery($sql_total);
        $total_row = mysqli_fetch_assoc($res_total);
        $totalamount = $total_row['total'];

        // Update final total
        $obj->executequery("UPDATE tbl_cart SET grand_total = '$totalamount' WHERE cart_id = '$cart_id'");


        // 🌟 STEP 4 — REDUCE STOCK SAFELY (stock already validated)
        $sql_items = "SELECT product_id, quantity FROM tbl_cartdetails WHERE cart_id = '$cart_id'";
        $res_items = $obj->executequery($sql_items);

        while ($row = mysqli_fetch_assoc($res_items)) {
            $product_id = $row['product_id'];
            $qty = $row['quantity'];

            $update_stock = "UPDATE tbl_product 
                             SET stock = stock - $qty 
                             WHERE product_id = $product_id";
            $obj->executequery($update_stock);
        }


        // 🌟 STEP 5 — INSERT PAYMENT
        $insert_payment = "INSERT INTO tbl_payment (cart_id, totalamount, customer_id, date, status) 
                           VALUES ('$cart_id', '$totalamount', '$customer_id', '$today', '$status')";
        $obj->executequery($insert_payment);


        echo "<script>alert('✔ Payment successful!');window.location='paymentview.php';</script>";
    }
}
?>
