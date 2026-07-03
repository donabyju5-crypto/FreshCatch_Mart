<?php
include("../dboperation.php");
$obj = new dboperation();

// ✅ Show errors during development
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_GET["lid"])) {
    $location_id = intval($_GET["lid"]); // sanitize

    // ✅ Delete query
    $sql = "DELETE FROM tbl_location WHERE location_id = '$location_id'";
    $res = $obj->executequery($sql);

    if ($res) {
        echo "<script>alert('Deleted Successfully!!'); window.location='location_view.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error deleting record!'); window.location='location_view.php';</script>";
        exit();
    }
} else {
    echo "<script>alert('No location ID provided!'); window.location='location_view.php';</script>";
    exit();
}
?>
