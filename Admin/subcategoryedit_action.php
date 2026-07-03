<?php
include_once("../dboperation.php");
$obj=new dboperation();
if (isset($_POST['submit']))
{
    $id=$_POST['subcategory_id'];
    $subCategory_name=$_POST['subcategoryname'];
    $subCategory_description=$_POST['description'];
    $subCategoryimg=$_FILES["subcategory_image"]["name"];
    move_uploaded_file($_FILES["subcategory_image"]["tmp_name"], "../uploads/".$subCategoryimg);
    if($subCategoryimg=='')
    {
    $sql1="UPDATE tbl_subcategory set subcategory_name='$subCategory_name',description='$subCategory_description' where subcategory_id='$id'";
    $result=$obj->executequery($sql1);
    }
    else{
        $sql="UPDATE tbl_subcategory set subcategory_name='$subCategory_name', subcategory_image='$subCategoryimg',description='$subCategory_description' where subcategory_id='$id'";
    $result=$obj->executequery($sql);
    }
    if ($result == 1){
     echo "<script>alert('Saved Succesfully');window.location='subcategoryview.php' </script>";
    }
    else{
     echo "<script>alert('Registration failed');window.location='subcategoryview.php' </script>";
    }
}
?>
