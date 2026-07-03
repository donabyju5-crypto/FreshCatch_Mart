<?php
include_once("../dboperation.php");
$obj = new dboperation();

if (isset($_POST['submit'])) {
    // Retrieve and sanitize inputs
    $cart_id = explode(",", $_POST['cart_id']); // array of cartdetails_id
    $grand_total = $_POST['grand_total'];
    $contact_no = trim($_POST['contact_no']);
    $address = trim($_POST['address']);
    $pincode = trim($_POST['pincode']);
    $landmark = trim($_POST['landmark']);

    // Convert cart_id array to string for storage
    $cart_id_string = implode(",", $cart_id);

    // // Check for duplicate address
    // $check_sql = "SELECT * FROM tbl_deliveryadd WHERE Address = '$address'";
    // $res = $obj->executequery($check_sql);
    // $rows = mysqli_num_rows($res);

    if ($rows > 0) {
        echo "<script>alert('Address already exists'); window.location='delivery.php';</script>";
    } else {
        // Insert delivery details
        $insert_sql = "INSERT INTO tbl_deliveryadd (contact_no, Address, pincode, landmark, cart_id) 
                       VALUES ('$contact_no', '$address', '$pincode', '$landmark', '$cart_id_string')";
        $result = $obj->executequery($insert_sql);

        if ($result == 1) {
            echo "<script>
            alert('Delivery address saved successfully');
            window.location='payment.php?grand_total=$grand_total&cart_id=$cart_id_string';
          </script>";
        } else {
            echo "<script>alert('Failed to save delivery address'); window.location='delivery.php';</script>";
        }
    }
}
?>
