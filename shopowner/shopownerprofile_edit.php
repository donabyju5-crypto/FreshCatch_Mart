<?php
include_once('header.php');
include_once('../dboperation.php');

$obj = new dboperation();

// Initialize display array to avoid undefined index warnings
$display = [
    'shopowner_id' => '',
    'shopowner_name' => '',
    'shop_image' => '',
    'licence_no' => '',
    'contact_no' => '',
    'email' => '',
    'location_id' => '',
    'plan_id' => '',
    'username' => '',
    'status' => '',
    'registration_date' => '',
    'renewdate' => ''
];

if (isset($_GET["shopowner_id"])) {
    $sid = intval($_GET["shopowner_id"]);
    $sql = "SELECT * FROM tbl_shopowner WHERE shopowner_id = '$sid'";
    $res = $obj->executequery($sql);
    if ($res && mysqli_num_rows($res) > 0) {
        $display = mysqli_fetch_assoc($res);
    }
}
?>

<!-- FIX: Add spacing so content is visible -->
<style>
.content-wrapper {
    margin-top: 130px; /* adjust if needed */
}
</style>

<div class="content-wrapper">
    <div class="row">
        <div class="col-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Edit Shopowner</h4>

                    <form class="forms-sample" action="shopownerprofile_edit_action.php" method="post" enctype="multipart/form-data">

                        <!-- Shopowner Name -->
                        <div class="form-group">
                            <label for="shopowner_name">Shopowner Name</label>
                            <input type="text" class="form-control" id="shopowner_name" name="shopowner_name"
                                   value="<?php echo htmlspecialchars($display['shopowner_name']); ?>" required>
                        </div>

                        <!-- Existing Image -->
                        <div class="form-group">
                            <label>Current Shop Image</label><br>
                            <?php if (!empty($display['shop_image']) && file_exists('../uploads/' . $display['shop_image'])): ?>
                                <img src="<?php echo '../uploads/' . htmlspecialchars($display['shop_image']); ?>" 
                                     alt="shop image" style="width:120px;height:120px;object-fit:cover;border-radius:8px;">
                            <?php else: ?>
                                <img src="../assets/no-image.png" alt="no image" style="width:120px;height:120px;object-fit:cover;border-radius:8px;">
                            <?php endif; ?>
                        </div>

                        <!-- Upload New Image -->
                        <div class="form-group">
                            <label for="shop_image">Change Shop Image (optional)</label>
                            <input type="file" class="form-control" id="shop_image" name="shop_image" accept="image/*">
                            <small class="form-text text-muted">Leave empty to keep existing image.</small>
                        </div>

                        <!-- Licence No -->
                        <div class="form-group">
                            <label for="licence_no">Licence No</label>
                            <input type="text" class="form-control" id="licence_no" name="licence_no"
                                   value="<?php echo htmlspecialchars($display['licence_no']); ?>" required>
                        </div>

                        <!-- Email -->
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" class="form-control" id="email" name="email"
                                   value="<?php echo htmlspecialchars($display['email']); ?>" required>
                        </div>

                        <!-- Contact Number -->
                        <div class="form-group">
                            <label for="contact_no">Contact Number</label>
                            <input type="tel" class="form-control" id="contact_no" name="contact_no"
                                   value="<?php echo htmlspecialchars($display['contact_no']); ?>" required>
                        </div>

                        <!-- Username -->
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" class="form-control" id="username" name="username"
                                   value="<?php echo htmlspecialchars($display['username']); ?>" required>
                        </div>

                        <!-- Password (optional) -->
                        <div class="form-group">
                            <label for="password">Password (leave empty to keep current)</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Enter a new password if you want to change">
                        </div>

                        <input type="hidden" name="shopowner_id" value="<?php echo htmlspecialchars($display['shopowner_id']); ?>">

                        <button type="submit" name="submit" class="btn btn-primary mr-2">Submit</button>
                        <a href="shopowner_list.php" class="btn btn-light">Cancel</a>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once('footer.php'); ?>
