<?php
session_start();
include("../dboperation.php");
include("header.php");

$obj = new dboperation();

// Ensure login
if (!isset($_SESSION['shopowner_id'])) {
    echo "<script>alert('Please login first');window.location='login.php';</script>";
    exit;
}

$shopowner_id = $_SESSION['shopowner_id'];

// Fetch shopowner details
$sql = "SELECT * 
        FROM tbl_shopowner s
        INNER JOIN tbl_location l ON l.location_id = s.location_id
        INNER JOIN tbl_district d ON d.district_id = l.district_id
        WHERE s.shopowner_id = '$shopowner_id'";

$res = $obj->executequery($sql);
$r = mysqli_fetch_array($res);

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Shopowner Profile</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    /* 🌟 Synced background color with header & footer */
    body {
      background: linear-gradient(135deg, #3d85a4ff, #4f8c9aff);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      padding-bottom: 40px;
    }

    .profile-card {
      border: none;
      border-radius: 20px;
      overflow: hidden;
      background: #ffffffee; /* slight transparency */
      backdrop-filter: blur(5px);
      box-shadow: 0 10px 35px rgba(0, 0, 0, 0.15);
      transition: all .3s ease;
    }

    .profile-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
    }

    .profile-img {
      width: 150px;
      height: 150px;
      object-fit: cover;
      border-radius: 50%;
      border: 5px solid white;
      margin-top: -80px;
    }

    .info-label {
      font-weight: 600;
      color: #c0392b;
    }

    .info-row {
      padding: 12px 0;
      border-bottom: 1px solid #f2c7c7;
    }
    .info-row:last-child {
      border-bottom: none;
    }
  </style>

</head>
<body>

<div class="container my-5 d-flex justify-content-center">
  <div class="card profile-card text-center w-75">

    <!-- Header background block -->
    <div style="background: #39b0a2ff; height: 160px;"></div>

    <!-- Shop Image -->
    <img src="../uploads/<?php echo $r['shop_image']; ?>" 
         class="profile-img shadow"
         onerror="this.src='../assets/no-image.png'">

    <div class="card-body">

      <h3 class="mt-3 mb-0"><?php echo $r['shopowner_name']; ?></h3>
      <p class="text-muted mb-3"><i class="fa-solid fa-store"></i> Shop Owner</p>

      <!-- Action Buttons -->
      <div class="d-flex justify-content-center mb-4">
        <a href="shopownerprofile_edit.php?shopowner_id=<?php echo $r['shopowner_id']; ?>" 
           class="btn btn-primary mx-2">
            <i class="fa-solid fa-pen-to-square"></i> Edit Profile
        </a>

        <a href="../logout.php" class="btn btn-danger mx-2">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>
      </div>

      <h5 class="mb-3 text-start">📌 Shopowner Information</h5>

      <div class="row text-start info-row">
        <div class="col-sm-4 info-label"><i class="fa-solid fa-id-card"></i> Licence No:</div>
        <div class="col-sm-8"><?php echo $r['licence_no']; ?></div>
      </div>

      <div class="row text-start info-row">
        <div class="col-sm-4 info-label"><i class="fa-solid fa-envelope"></i> Email:</div>
        <div class="col-sm-8"><?php echo $r['email']; ?></div>
      </div>

      <div class="row text-start info-row">
        <div class="col-sm-4 info-label"><i class="fa-solid fa-phone"></i> Contact:</div>
        <div class="col-sm-8"><?php echo $r['contact_no']; ?></div>
      </div>

      <div class="row text-start info-row">
        <div class="col-sm-4 info-label"><i class="fa-solid fa-location-dot"></i> Location:</div>
        <div class="col-sm-8">
          <?php echo $r['location_name']; ?>,
          <?php echo $r['district_name']; ?>
        </div>
      </div>

      <div class="row text-start info-row">
        <div class="col-sm-4 info-label"><i class="fa-solid fa-calendar-days"></i> Registered:</div>
        <div class="col-sm-8">
          <?php echo date("F Y", strtotime($r['registration_date'])); ?>
        </div>
      </div>

      <div class="row text-start info-row">
        <div class="col-sm-4 info-label"><i class="fa-solid fa-user-check"></i> Status:</div>
        <div class="col-sm-8">
          <span class="badge 
            <?php echo strtolower($r['status']) == 'active' ? 'bg-success' : 'bg-danger'; ?>">
            <?php echo ucfirst($r['status']); ?>
          </span>
        </div>
      </div>

      <?php if (!empty($r['renewdate'])) { ?>
      <div class="row text-start info-row">
        <div class="col-sm-4 info-label"><i class="fa-solid fa-rotate"></i> Renew Date:</div>
        <div class="col-sm-8"><?php echo date("d M Y", strtotime($r['renewdate'])); ?></div>
      </div>
      <?php } ?>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include("footer.php"); ?>
