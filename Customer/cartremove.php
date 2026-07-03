<?php
include("../dboperation.php");
$obj = new dboperation();

if (isset($_GET["id"])) {

    $cartdetails_id = intval($_GET["id"]);

    // Just delete the item — do NOT modify stock here
    $sql_delete = "DELETE FROM tbl_cartdetails 
                   WHERE cartdetails_id = $cartdetails_id AND cart_id = 0";
    $obj->executequery($sql_delete);

    echo "<script>alert('Item removed successfully!');window.location='cart.php';</script>";

} else {
    echo "<script>alert('Invalid request!');window.location='cart.php';</script>";
}
?>
