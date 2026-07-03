<?php
include_once("../dboperation.php");
session_start();

$obj = new dboperation();

if (isset($_POST['submit'])) {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    $amount = $_POST['amount'];

    // Clean amount just in case
   

    // Get customer ID from session
    if (isset($_SESSION['customer_id'])) {
        $customer_id = $_SESSION['customer_id'];
    } else {
        echo "<script>alert('Please login first.'); window.location='login.php';</script>";
        exit();
    }

    $cartid = '0';
    $date = date('Y-m-d');
   

    $sqlquery1 = "INSERT INTO tbl_cartdetails (cart_id, amount, product_id, quantity, customer_id,date) 
                  VALUES ('$cartid', '$amount', '$product_id', '$quantity', '$customer_id', '$date')";

    $result1 = $obj->executequery($sqlquery1);

    if ($result1 == 1) {
        echo "<script>alert('Booking successful!'); window.location='cart.php';</script>";
    } else {
        echo "<script>alert('Booking failed!'); window.location='productview.php';</script>";
}
}
?>