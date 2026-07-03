<?php 
include_once('header.php');
include_once('../dboperation.php');
$obj = new dboperation();

// Check if planid is provided
if(isset($_GET["planid"])) {
    $pid = intval($_GET["planid"]); // ensure it's a number

    $sql = "SELECT * FROM tbl_plan WHERE plan_id='$pid'";
    $res = $obj->executequery($sql);

    if($res && mysqli_num_rows($res) > 0) {
        $display = mysqli_fetch_array($res);
    } else {
        echo "<div class='alert alert-danger'>Plan not found!</div>";
        exit;
    }
} else {
    echo "<div class='alert alert-warning'>No Plan ID provided!</div>";
    exit;
}
?>

<div class="content-wrapper">
    <div class="row">
        <div class="col-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Plan Updation</h4>
                    <form class="forms-sample" action="planedit_action.php" method="post" enctype="multipart/form-data">
                        
                        <div class="form-group">
                            <label for="planname">Plan Name</label>
                            <input type="text" class="form-control" id="planname" name="Plan_Name" value="<?php echo htmlspecialchars($display['plan_name']); ?>" required> 
                        </div>
                        
                        <div class="form-group">
                            <label for="planamount">Plan Amount</label>
                            <input type="text" class="form-control" id="planamount" name="Plan_Amount" value="<?php echo htmlspecialchars($display['amount']); ?>" required> 
                        </div>
                        
                        <div class="form-group">
                            <label for="days">Days</label>
                            <textarea class="form-control" name="Plan_Days" id="days" rows="4" required><?php echo htmlspecialchars($display['days']); ?></textarea>
                        </div>

                        <input type="hidden" name="Plan_Id" value="<?php echo $display['plan_id']; ?>">
                        
                        <button type="submit" name="submit" class="btn btn-primary mr-2">Submit</button>
                        <button type="button" class="btn btn-light" onclick="window.history.back()">Cancel</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once('footer.php'); ?>
