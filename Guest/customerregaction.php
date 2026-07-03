<?php
include_once("../dboperation.php");
$obj=new dboperation();
if(isset($_POST['submit']))
{
$n=$_POST['name'];
$c=$_POST['cont'];
$e=$_POST['email'];

$lid=$_POST['location_id'];
$u=$_POST['username'];
$p=$_POST['password'];


$regdate = date(format: 'Y-m-d');
$sql= "select * from  tbl_customer where contact_no='$c'";
$res=$obj-> executequery($sql);
$rows=mysqli_num_rows($res);
if($rows > 0){
     echo"<script>alert('Already Exists');window.location='customerreg.php'</script>";
}else{
       $sql="INSERT INTO tbl_customer (customer_name,location_id,contact_no,email,reg_date,username,password) VALUES('$n','$lid','$c','$e','$regdate','$u','$p')";
    $result=$obj->executequery($sql);
    
            $bodyContent = "Dear $n, Your registration is approved.";
            $mailtoaddress = $e;
            require('phpmailer.php');
    
    if($result==1){

           

     $shopownerid = mysqli_insert_id($obj->con);
        
          echo "<script>alert(' Registration succesfully!!');window.location='../Customer/index.php?customer_id=$customerid'</script>";
}
else{
     echo "<script>alert('Registration failed!');window.location='customerreg.php' </script>";
}

}
}
?>