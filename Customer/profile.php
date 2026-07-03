<?php
session_start();
include("../dboperation.php");
include("header.php");

$obj = new dboperation();
$customer_id = $_SESSION['customer_id'];

// Fetch customer details
$sql = "SELECT * 
        FROM tbl_customer c 
        INNER JOIN tbl_location l ON l.location_id = c.location_id 
        INNER JOIN tbl_district d ON d.district_id = l.district_id 
        WHERE c.customer_id = '$customer_id'";

$res = $obj->executequery($sql);
$r = mysqli_fetch_array($res);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Profile View</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #a2d9ff, #d6f0ff);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .profile-card {
      border: none;
      border-radius: 20px;
      overflow: hidden;
      background: #ffffff;
      box-shadow: 0 10px 35px rgba(0, 0, 0, 0.15);
      transition: all 0.3s ease;
    }
    .profile-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
    }

    /* .cover-img {
      height: 220px;
      object-fit: cover;
      width: 100%;
    } */

    /* .profile-img {
      width: 150px;
      height: 150px;
      object-fit: cover;
      border-radius: 50%;
      border: 6px solid #fff;
      margin-top: -75px;
      transition: transform 0.3s ease;
    } */
    /* .profile-img:hover {
      transform: scale(1.08);
    } */

    .info-label {
      font-weight: 600;
      color: #0077b6;
    }

    .btn-custom {
      border-radius: 30px;
      padding: 8px 20px;
      font-size: 0.9rem;
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
      transition: all 0.3s ease;
    }
    .btn-custom:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 16px rgba(0,0,0,0.3);
    }

    .info-row {
      padding: 10px 0;
      border-bottom: 1px black #06103dff;
    }
    .info-row:last-child {
      border-bottom: none;
    }
  </style>
</head>
<body>

<div class="container my-5 d-flex justify-content-center">
  <div class="card profile-card text-center w-75">
    <!-- Cover Image -->
    <!-- <img src="aqua.jpg" class="cover-img" alt="Cover Image"> -->

    <!-- Profile Picture -->
    <div class="card-body">
      <!-- <img src="profile.webp" alt="Profile" class="profile-img shadow"> -->
      <h3 class="mt-3 mb-0"><?php echo $r['customer_name'] ; ?></h3>
      <p class="text-muted mb-3"><i class="fa-solid fa-user"></i> Customer</p>

      <!-- Action Buttons -->
      <div class="d-flex justify-content-center mb-4">
       <a href="profileedit.php?customer_id=<?php echo $r['customer_id']; ?>" class="btn btn-primary">
          <i class="fa-solid fa-pen-to-square"></i> Edit Profile
        </a>
        <a href="../logout.php" class="btn btn-danger">
          <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>
      </div>

      <!-- Info Section -->
      <h5 class="mb-3 text-start">📌 Profile Information</h5>
      <div class="row text-start info-row">
        <div class="col-sm-4 info-label"><i class="fa-solid fa-envelope"></i> Email:</div>
        <div class="col-sm-8"><?php echo $r['email']; ?></div>
      </div>
      <div class="row text-start info-row">
        <div class="col-sm-4 info-label"><i class="fa-solid fa-phone"></i> Phone:</div>
        <div class="col-sm-8"><?php echo $r['contact_no']; ?></div>
      </div>
      <div class="row text-start info-row">
        <div class="col-sm-4 info-label"><i class="fa-solid fa-location-dot"></i> Location:</div>
        <div class="col-sm-8"><?php echo $r['location_name']; ?>, <?php echo $r['district_name']; ?></div>
      </div>
      <div class="row text-start info-row">
        <div class="col-sm-4 info-label"><i class="fa-solid fa-calendar-days"></i> Joined:</div>
        <div class="col-sm-8">
          <?php 
            if (!empty($r['reg_date'])) {
              echo date("F Y", strtotime($r['reg_date']));
            } else {
              echo "March 2023"; 
            }
          ?>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
include("footer.php");
?>
