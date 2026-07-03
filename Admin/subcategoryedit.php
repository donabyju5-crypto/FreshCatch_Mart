<?php include_once('header.php'); 
include_once('../dboperation.php');
$obj=new dboperation();

if(isset($_GET["subcatid"]))
{
    echo $scid=$_GET["subcatid"];
    $sql="select * from tbl_subcategory where subcategory_id='$scid'";
    $res=$obj->executequery($sql);
    $display=mysqli_fetch_array($res);
}
?>

<!-- <div class="main-panel"> -->
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Sub-Category Updation</h4>
                        
                        <form class="forms-sample" action="subcategoryedit_action.php" method="post" enctype="multipart/form-data">
                            
                            <div class="form-group">
                                <label for="exampleInputName1"> Sub-category Name</label>
                                <input type="text" class="form-control" id="subcatname" name="subcategoryname" value="<?php echo $display["subcategory_name"];?>">
                            </div>
                            <div class="form-group">
                                <label for="exampleTextarea1">Description</label>
                                <textarea class="form-control" name="description" id="dis" rows="4"><?php echo $display["description"];?></textarea>
                            </div>
                             <div class="form-group">
                                <label for="customFile">Sub category Image</label><br><br>
                                 <img src="../uploads/<?php echo $display['subcategory_image']; ?>" alt="image" style="width: 120px height:80px">
                                <input type="file" class="form-control" name="subcategory_image" id="subcategory_image" >
                               
                            </div>
                            <input type="hidden" name="subcategory_id"  value="<?php echo $display["subcategory_id"];?>">
                            <button type="submit" name="submit" class="btn btn-primary mr-2">Submit</button>
                            <button class="btn btn-light">Cancel</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
<!-- </div> -->
<?php include_once('footer.php'); ?>