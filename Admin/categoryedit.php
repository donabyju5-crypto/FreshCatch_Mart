<?php include_once('header.php'); 
include_once('../dboperation.php');
$obj=new dboperation();

if(isset($_GET["catid"]))
{
    echo $cid=$_GET["catid"];
    $sql="select * from tbl_category where category_id='$cid'";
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
                        <h4 class="card-title">Category Updation</h4>
                        
                        <form class="forms-sample" action="categoryedit_action.php" method="post" enctype="multipart/form-data">
                            
                            <div class="form-group">
                                <label for="exampleInputName1"> Category Name</label>
                                <input type="text" class="form-control" id="catname" name="categoryname" value="<?php echo $display["category_name"];?>">
                            </div>
                            <div class="form-group">
                                <label for="exampleTextarea1">Description</label>
                                <textarea class="form-control" name="description" id="dis" rows="4"><?php echo $display["description"];?></textarea>
                            </div>
                             <div class="form-group">
                                <label for="customFile">Category Image</label>
                                 <img src="../uploads/<?php echo $display['category_image']; ?>" alt="image" style="width: 120px height:80px">
                                <input type="file" class="form-control" name="category_image" id="category_image" >
                               
                            </div>
                            <input type="hidden" name="category_id"  value="<?php echo $display["category_id"];?>">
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