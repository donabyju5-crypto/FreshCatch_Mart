<?php 
include_once('header.php'); 
include_once("../dboperation.php");

$obj = new dboperation();
$s = 1;

$sql = "SELECT * FROM tbl_plan";
$res = $obj->executequery($sql);
?>
<div class="main-panel">
  <div class="content-wrapper">
    <div class="row">
      <div class="col-lg-10 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <h4 class="card-title">Plan Table</h4>
            <div class="table-responsive">
              <table class="table">
                <thead>
                  <tr>
                    <th>Sl No</th>
                    <th>Plan Name</th>
                    <th>Plan Amount</th>
                    <th>Plan Days</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  if ($res && mysqli_num_rows($res) > 0) {
                    while ($display = mysqli_fetch_array($res)) {
                  ?>
                    <tr>
                      <td class="py-1"><?php echo $s++; ?></td>
                      <td><?php echo $display["plan_name"]; ?></td>
                      <td><?php echo $display["amount"]; ?></td>
                      <td><?php echo $display["days"]; ?></td>
                      <td>
                        <a href="planedit.php?planid=<?php echo $display["plan_id"]; ?>" 
                           class="btn btn-primary" 
                           onclick="return confirm('Are you sure you want to edit?')">Edit</a>
                        <a href="plandelete.php?planid=<?php echo $display["plan_id"]; ?>" 
                           class="btn btn-danger" 
                           onclick="return confirm('Are you sure you want to delete?')">Delete</a>
                      </td>
                    </tr>
                  <?php
                    }
                  } else {
                    echo "<tr><td colspan='5' class='text-center'>No Plans Found</td></tr>";
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <?php include_once('footer.php'); ?>
