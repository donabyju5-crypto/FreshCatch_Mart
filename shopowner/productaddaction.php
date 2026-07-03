<?php
session_start();
include_once("../dboperation.php");
$obj = new dboperation();

if (isset($_POST['submit'])) {
    $n   = trim($_POST['product_name']);
    $s   = intval($_POST['stock']);
    $sh  = intval($_SESSION['shopowner_id']);
    $sub = intval($_POST['subcategory_id']);
    $a   = floatval($_POST['amount']);

    // Stock date (today)
    $date = date("Y-m-d");

    // File upload
    $p      = $_FILES['product_image']['name'];
    $tmp    = $_FILES['product_image']['tmp_name'];
    $ext    = pathinfo($p, PATHINFO_EXTENSION);
    $newname = uniqid("prod_", true) . "." . strtolower($ext);
    $target  = "../uploads/" . $newname;

    $allowed_ext = ['jpg','jpeg','png','gif','webp'];
    if (!in_array(strtolower($ext), $allowed_ext)) {
        echo "<script>alert('Invalid file type!');window.location='productadd.php'</script>";
        exit;
    }

    if (!move_uploaded_file($tmp, $target)) {
        echo "<script>alert('Image upload failed!');window.location='productadd.php'</script>";
        exit;
    }

    // Duplicate check
    $sql = "SELECT * FROM tbl_product WHERE product_name='$n' AND shopowner_id='$sh'";
    $res = $obj->executequery($sql);

    if (mysqli_num_rows($res) > 0) {
        echo "<script>alert('Product already exists!');window.location='productadd.php'</script>";
    } else {
        // INSERT with stock_date included
        $sql = "INSERT INTO tbl_product 
                (product_name, product_image, stock, amount, shopowner_id, subcategory_id, stock_date) 
                VALUES ('$n', '$newname', '$s', '$a', '$sh', '$sub', '$date')";

        $result = $obj->executequery($sql);

        if ($result == 1) {
            echo "<script>alert('Product added successfully!');window.location='productadd.php'</script>";
        } else {
            echo "<script>alert('Product registration failed!');window.location='productadd.php'</script>";
        }
    }
}
?>
