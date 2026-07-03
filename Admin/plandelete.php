<?php
include("../dboperation.php");
$obj=new dboperation();

if(isset($_GET["planid"])) {
  $plan_id=$_GET["planid"];

   $sql="select * from tbl_plan where plan_id=$plan_id";
  $res=$obj->executequery($sql);
  $display=mysqli_fetch_array($res);


  
  
  
  $sql="delete from tbl_plan where plan_id=$plan_id";
  $res=$obj->executequery($sql);
 
  
  }

  echo "<script>alert('Deleted Successfully!!');window.location='planview.php'</script>";

?>