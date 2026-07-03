<?php
// ✅ Must be the very first line — no space or blank line before this
session_start();
include_once("../dboperation.php");
$obj = new dboperation();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT s.*, l.location_name, d.district_name 
            FROM tbl_shopowner s 
            JOIN tbl_location l ON s.location_id=l.location_id 
            JOIN tbl_district d ON l.district_id=d.district_id 
            WHERE s.shopowner_id='$id'";
    $res = $obj->executequery($sql);
    $shop = mysqli_fetch_array($res);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($shop['shopowner_name']) ?> - Shop Details</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #0077b6, #00b4d8, #90e0ef);
      min-height: 100vh;
      font-family: 'Poppins', sans-serif;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 15px;
    }

    .shop-card {
      display: flex;
      flex-wrap: wrap;
      align-items: stretch;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
      overflow: hidden;
      animation: fadeIn 0.8s ease;
      max-width: 950px;
      width: 100%;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .shop-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 16px 40px rgba(0, 0, 0, 0.2);
    }

    .shop-image-wrapper {
      flex: 1 1 45%;
      overflow: hidden;
      position: relative;
      background: #004f6e;
    }

    .shop-image {
      width: 100%;
      height: 100%;
      min-height: 360px;
      object-fit: cover;
      transition: transform 0.5s ease;
    }

    .shop-image-wrapper:hover .shop-image {
      transform: scale(1.08);
    }

    .card-body {
      flex: 1 1 55%;
      padding: 40px 35px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      text-align: left;
    }

    .card-title {
      font-weight: 700;
      font-size: 30px;
      color: #004f6e;
      margin-bottom: 20px;
      border-bottom: 3px solid #00b4d8;
      display: inline-block;
      padding-bottom: 5px;
    }

    .info-item {
      font-size: 16px;
      color: #333;
      margin-bottom: 15px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .info-item i {
      color: #00b4d8;
      font-size: 20px;
    }

    .btn-view {
      align-self: flex-start;
      background: linear-gradient(135deg, #00b4d8, #0077b6);
      color: #fff;
      border-radius: 50px;
      padding: 12px 30px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      transition: all 0.3s ease;
      border: none;
      margin-top: 15px;
    }

    .btn-view:hover {
      background: linear-gradient(135deg, #0077b6, #00b4d8);
      transform: translateY(-3px);
      box-shadow: 0 6px 15px rgba(0,119,182,0.3);
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 768px) {
      .shop-card {
        flex-direction: column;
      }
      .shop-image {
        min-height: 250px;
      }
      .card-body {
        padding: 25px;
        text-align: center;
      }
      .btn-view {
        align-self: center;
      }
    }
  </style>
</head>

<body>
  <div class="shop-card">
    <!-- Left: Image -->
    <div class="shop-image-wrapper">
      <img src="../uploads/<?= htmlspecialchars($shop['shop_image']) ?>" alt="Shop Image" class="shop-image">
    </div>

    <!-- Right: Details -->
    <div class="card-body">
      <h3 class="card-title"><?= htmlspecialchars($shop['shopowner_name']) ?></h3>

      <div class="info-item"><i class="bi bi-envelope-fill"></i><?= htmlspecialchars($shop['email']) ?></div>
      <div class="info-item"><i class="bi bi-telephone-fill"></i><?= htmlspecialchars($shop['contact_no']) ?></div>
      <div class="info-item"><i class="bi bi-geo-alt-fill"></i><?= htmlspecialchars($shop['district_name']) ?>, <?= htmlspecialchars($shop['location_name']) ?></div>

      <button class="btn btn-view" id="viewCategoryBtn">
        <i class="bi bi-eye-fill me-1"></i> View Categories
      </button>
    </div>
  </div>

  <!-- Hidden login status -->
  <input type="hidden" id="isLoggedIn" value="<?= isset($_SESSION['customer_id']) ? '1' : '0' ?>">

  <script>
    document.getElementById('viewCategoryBtn').addEventListener('click', function() {
      const isLoggedIn = document.getElementById('isLoggedIn').value;
      if (isLoggedIn === '1') {
        // Logged in → go to categories
        window.location.href = "categorydisplay.php?shopowner_id=<?= $shop['shopowner_id'] ?>";
      } else {
        // Not logged in → show alert then redirect
        alert("Please log in to continue.");
        window.location.href = "../Guest/login.php";
      }
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>