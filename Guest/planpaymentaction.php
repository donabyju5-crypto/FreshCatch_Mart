<?php
    include_once("../dboperation.php");
    $obj=new dboperation();
    if(isset($_POST['submit']))
    {
    $shopowner_id=$_POST['shopowner_id'];
    $amount=$_POST['amount'];
    $plan_id=$_POST['plan_id'];
    $status="paid";
    $date = date('Y-m-d');
    $renewdate=$_POST['renewdate'];
   
        $sqlquery1 = "INSERT INTO tbl_planpayment(shopowner_id,date,amount,plan_id,status)VALUES('$shopowner_id','$date','$amount','$plan_id','$status')";
        $result1=$obj->executequery($sqlquery1);

        if($result1==1)
        {
          echo "<script>alert('Saved succesfully!!');window.location='login.php'</script>";
    
        }
        else
        {
        echo "<script>alert('Registration Failed!!');window.location='planpayment.php'</script>";
        }

    $sql="update tbl_shopowner set plan_id='$plan_id',Status='$status',renewdate='$renewdate' where shopowner_id='$shopowner_id'";
    $result=$obj->executequery($sql);

     if($result1==1)
        {
          echo "<script>alert('Saved succesfully!!');</script>";
    
        }
        else
        {
        echo "<script>alert('Registration Failed!!');</script>";
        }

    }

?>