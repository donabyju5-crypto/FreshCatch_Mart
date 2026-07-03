<?php
session_start();
include_once("../dboperation.php");
$obj = new dboperation();
if (isset($_POST["submit"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $sqlquery = "select * from tbl_adminlogin where username='$username' and password='$password'";
    $result = $obj->executequery($sqlquery);
    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_array($result);
        $_SESSION["username"] = $username;
        $_SESSION["login_id"] = $row["login_id"];
        header("location:../Admin/adminhome.php");
}
else  {
     $query = "SELECT * FROM tbl_shopowner WHERE username='$username' AND password='$password' AND status='paid'";
$result1 = $obj->executequery($query);

if (mysqli_num_rows($result1) == 1) {
    $row = mysqli_fetch_array($result1);
    
    // Get renewal date from DB
    $renewalDate = $row['renewdate']; // Format should be YYYY-MM-DD
    $today = date('Y-m-d'); // Get current date

    // Compare dates
    if (strtotime($renewalDate) >= strtotime($today)) {
        // Login allowed
        $_SESSION["username"] = $username;
        $_SESSION["shopowner_id"] = $row["shopowner_id"];
        header("location:../shopowner/shopownerindex.php");
        exit();
    } else {
        // Renewal expired
        echo "<script>alert('Your plan has expired. Please renew to continue.'); window.location.href='login.php';</script>";
    }
    
   }
else {
      echo  $query = "SELECT * FROM tbl_customer where username='$username' and password='$password'";
        $result1 = $obj->executequery($query);

        if (mysqli_num_rows($result1) == 1) {
            $row = mysqli_fetch_array($result1);
            $_SESSION["username"] = $username;
            $_SESSION["customer_id"] = $row["customer_id"];
            header("location:../Customer/index.php");
            exit(); // Exit after redirection
        } 
       
            else {
                echo "<script>alert('Invalid Username/Password!!');window.location='login.php'</script>";
                exit(); // Exit after redirection
            }
        }
    }
}

?>