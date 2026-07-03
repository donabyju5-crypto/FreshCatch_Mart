<?php 
include_once('header.php');
include_once('../dboperation.php');
$obj = new dboperation();

// ✅ Get the location id from URL (parameter name must match getlocation.php)
if (isset($_GET["lid"])) {
    $lid = intval($_GET["lid"]);

    $sql = "SELECT * FROM tbl_location WHERE location_id = '$lid'";
    $res = $obj->executequery($sql);
    $display = mysqli_fetch_array($res);
}
?>
<div class="content-wrapper">
    <div class="row">
        <div class="col-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Edit Location</h4>
                    
                    <form class="forms-sample" action="locationedit_action.php" method="post">
                        <div class="form-group">
                            <label for="location_name">Location Name</label>
                            <input type="text" 
                                   class="form-control" 
                                   id="location_name"  
                                   name="location_name" 
                                   value="<?php echo htmlspecialchars($display['location_name']); ?>"> 
                        </div>

                        <!-- Hidden field with correct ID -->
                        <input type="hidden" name="location_id" value="<?php echo $display['location_id']; ?>">

                        <button type="submit" name="submit" class="btn btn-primary mr-2">Update</button>
                        <a href="location_view.php" class="btn btn-light">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include_once('footer.php'); ?>
