<?php
include_once("../dboperation.php");
$obj = new dboperation();

if (isset($_POST['submit'])) {
    $cid = $_POST['customer_id'];
    $customer_name = $_POST['customer_name'];
    $email = $_POST['email'];
    $contact_no = $_POST['contact_no'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($customer_name == '') {
        $sql1 = "UPDATE tbl_customer SET email='$email' WHERE customer_id='$cid'";
        $result = $obj->executequery($sql1);
    } else {
        $sql = "UPDATE tbl_customer SET customer_name='$customer_name', contact_no='$contact_no', username='$username', password='$password', email='$email' WHERE customer_id='$cid'";
        $result = $obj->executequery($sql);
    }

    if ($result == 1) {
        echo "<script>alert('Saved Successfully');window.location='profile.php'</script>";
    } else {
        echo "<script>alert('Registration failed');window.location='profile.php'</script>";
    }
}
?>