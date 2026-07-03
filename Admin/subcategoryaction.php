<?php
    include_once("../dboperation.php");
    $obj=new dboperation();
    if(isset($_POST['submit']))
    {
    $subcategoryname=$_POST['subcategoryname'];
    $categoryid=$_POST['categoryid'];
    $sqlquery="SELECT * FROM tbl_subcategory where subcategory_name='$subcategoryname'";
    $image=$_FILES['photo']['name'];
    move_uploaded_file($_FILES['photo']["tmp_name"],"../uploads/".$image);
    $d=$_POST['description'];
    $photo=$_FILES['photo']['name'];
    move_uploaded_file($_FILES["photo"]["tmp_name"],"../uploads/" . $photo);

    $result=$obj->executequery($sqlquery);
    $rows=mysqli_num_rows($result);
    if($rows==1)
    {
          echo "<script>alert('Already Exist!!');window.location='subcategory.php'</script>";
    
    }
    else
    {
       $sqlquery1="INSERT INTO tbl_subcategory (subcategory_name,category_id,description,subcategory_image) VALUES('$subcategoryname','$categoryid','$d','$photo')";
        $result1=$obj->executequery($sqlquery1);
        if($result1==1)
        {
          echo "<script>alert('Registration Succesfully!!');window.location='subcategory.php'</script>";
    
        }
        else
        {
        echo "<script>alert('Registration Failed!!');window.location='subcategory.php'</script>";
}
}
}
?>