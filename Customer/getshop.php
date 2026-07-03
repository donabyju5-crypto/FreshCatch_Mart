<?php
include_once("../dboperation.php");
$obj = new dboperation();

if(isset($_POST['location_id'])){
    $locid = $_POST['location_id'];

    $sql = "SELECT * FROM tbl_shopowner WHERE location_id='$locid' AND status='paid'";
    $res = $obj->executequery($sql);

    if(mysqli_num_rows($res) > 0){
        while($row = mysqli_fetch_array($res)){
            echo '
            <div class="col-md-3 mb-4">
              <div class="card shop-card">
                <img src="../uploads/'.htmlspecialchars($row['shop_image']).'" class="card-img-top" alt="Shop Image" style="height:180px;object-fit:cover;">
                <div class="card-body text-center">
                  <h5 class="card-title">'.htmlspecialchars($row['shopowner_name']).'</h5>
                  <p class="text-muted">'.htmlspecialchars($row['email']).'</p>
                  <a href="shopdetails.php?id='.$row['shopowner_id'].'" class="btn btn-sm btn-outline-primary">View Details</a>
                </div>
              </div>
            </div>';
        }
    } else {
        echo "<p class='text-center text-danger'>No shops found in this location.</p>";
    }
}
?>