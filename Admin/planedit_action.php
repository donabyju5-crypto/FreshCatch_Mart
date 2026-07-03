<?php
include_once("../dboperation.php");
$obj = new dboperation();

if (isset($_POST['submit'])) {
    // Get and sanitize form data
    $pid = intval($_POST['Plan_Id']);
    $Plan_name = trim($_POST['Plan_Name']);
    $Plan_amount = trim($_POST['Plan_Amount']);
    $Plan_days = trim($_POST['Plan_Days']);

    // Check required fields
    if ($Plan_name == '') {
        echo "<script>alert('Plan Name cannot be empty');window.location='planview.php'</script>";
        exit();
    }

    // Escape inputs to prevent SQL errors
    $Plan_name = mysqli_real_escape_string($obj->con, $Plan_name);
    $Plan_amount = mysqli_real_escape_string($obj->con, $Plan_amount);
    $Plan_days = mysqli_real_escape_string($obj->con, $Plan_days);

    // Update query
    $sql = "UPDATE tbl_plan 
            SET plan_name='$Plan_name', amount='$Plan_amount', days='$Plan_days' 
            WHERE plan_id='$pid'";

    $result = $obj->executequery($sql);

    if ($result) {
        echo "<script>alert('Plan updated successfully');window.location='planview.php'</script>";
    } else {
        $error = mysqli_error($obj->con);
        echo "<script>alert('Update failed: $error');window.location='planview.php'</script>";
    }
} else {
    echo "<script>alert('Invalid request');window.location='planview.php'</script>";
}
?>
