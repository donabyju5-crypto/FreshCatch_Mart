<?php include_once('header.php'); 
include_once('../dboperation.php');
$obj = new dboperation();

if (isset($_GET["customer_id"])) {
    $scid = $_GET["customer_id"];
    $sql = "SELECT * FROM tbl_customer WHERE customer_id = '$scid'";
    $res = $obj->executequery($sql);
    $display = mysqli_fetch_array($res);
}
?>

<!-- <div class="main-panel"> -->
<div class="content-wrapper">
    <div class="row">
        <div class="col-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Edit</h4>

                    <form class="forms-sample" action="profileedit_action.php" method="post" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="exampleInputName1">Customer Name</label>
                            <input type="text" class="form-control" id="cname" name="customer_name" value="<?php echo $display["customer_name"]; ?>">
                        </div>
                        <div class="form-group">
                            <label for="exampleTextarea1">Email</label>
                            <textarea class="form-control" name="email" id="email" rows="4"><?php echo $display["email"]; ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="exampleTextarea1">Phone Number</label>
                            <textarea class="form-control" name="contact_no" id="num" rows="4"><?php echo $display["contact_no"]; ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="exampleTextarea1">Username</label>
                            <textarea class="form-control" name="username" id="uname" rows="4"><?php echo $display["username"]; ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="exampleTextarea1">Password</label>
                            <textarea class="form-control" name="password" id="pass" rows="4" placeholder="Enter new password if changing"></textarea>
                        </div>

                        <input type="hidden" name="customer_id" value="<?php echo $display["customer_id"]; ?>">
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