<?php
include_once("../dboperation.php");
$obj=new dboperation();
if(isset($_POST['submit']))
{
$n=$_POST['planname'];
echo $a=$_POST['amount'];
$d=$_POST['days'];
$sql= "select * from  tbl_plan where plan_name='$n'";
$res=$obj-> executequery($sql);
$rows=mysqli_num_rows($res);
if($rows > 0){
     echo"<script>alert('Already Exists');window.location='plan.php'</script>";
}else{
      echo $sql="INSERT INTO tbl_plan (plan_name,amount,days) VALUES('$n','$a','$d')";
    $result=$obj->executequery($sql);
    
    if($result==1){
      echo "<script>alert('Registration Sucessfully');window.location='plan.php' </script>";
}
else{
     echo "<script>alert('Registration failed!');window.location='plan.php' </script)";
}

}
}
?>