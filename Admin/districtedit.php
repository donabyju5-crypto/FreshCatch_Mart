<?php include_once('header.php'); 
include_once('../dboperation.php');
$obj=new dboperation();

if(isset($_GET["disid"]))
{
    echo $did=$_GET["disid"];
    $sql="select * from tbl_district where district_id='$did'";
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
                        <h4 class="card-title">District Updation</h4>
                        
                        <form class="forms-sample" action="districtedit_action.php" method="post" enctype="multipart/form-data">
                            
                            <div class="form-group">
                                <label for="exampleInputName1"> district Name</label>
                                <input type="text" class="form-control" id="disname" name="districtname" value="<?php echo $display["district_name"];?>">
                            </div>
                           
                            <input type="hidden" name="district_id"  value="<?php echo $display["district_id"];?>">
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