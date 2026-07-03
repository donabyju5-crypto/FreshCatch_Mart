<?php
include_once("../dboperation.php");
$obj = new dboperation();
$districts = $obj->executequery("SELECT * FROM tbl_district");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Find Shops | Fresh Catch</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <!-- jQuery -->
  <script src="../jquery-3.6.0.min.js"></script>

  <style>
    /* ===== Base Styling ===== */
    body {
      background: linear-gradient(135deg, #0077b6, #00b4d8, #90e0ef);
      min-height: 100vh;
      font-family: 'Poppins', sans-serif;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: start;
      padding-top: 80px;
      color: #333;
    }

    h2 {
      color: #fff;
      font-weight: 700;
      text-shadow: 0 3px 8px rgba(0,0,0,0.3);
      margin-bottom: 40px;
    }

    /* ===== Search Box ===== */
    .search-box {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 25px;
      padding: 40px;
      box-shadow: 0 10px 35px rgba(0, 0, 0, 0.15);
      width: 100%;
      max-width: 1000px;
      margin-bottom: 60px;
      animation: fadeIn 0.8s ease;
      backdrop-filter: blur(10px);
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    select.form-select {
      border-radius: 12px;
      padding: 14px;
      font-size: 15px;
      border: 1px solid #dce6ea;
      box-shadow: 0 3px 6px rgba(0,0,0,0.05);
      transition: all 0.2s ease;
    }

    select.form-select:focus {
      border-color: #0077b6;
      box-shadow: 0 0 8px rgba(0,119,182,0.3);
    }

    .btn-primary {
      background: linear-gradient(135deg, #00a859, #0077b6);
      border: none;
      font-weight: 600;
      border-radius: 12px;
      padding: 12px 0;
      transition: all 0.3s ease;
      box-shadow: 0 5px 15px rgba(0, 119, 182, 0.3);
    }

    .btn-primary:hover {
      background: linear-gradient(135deg, #0077b6, #00a859);
      transform: translateY(-2px);
      box-shadow: 0 8px 18px rgba(0,119,182,0.4);
    }

    /* ===== Shop Cards ===== */
    #shopResults {
      width: 100%;
      max-width: 1200px;
    }

    .shop-card {
      background: #fff;
      border-radius: 20px;
      padding: 20px;
      text-align: center;
      transition: 0.3s ease;
      box-shadow: 0 5px 20px rgba(0,0,0,0.08);
      border: 1px solid rgba(0,0,0,0.05);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      height: 100%;
    }

    .shop-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 25px rgba(0,0,0,0.15);
    }

    .shop-card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
      border-radius: 12px;
      margin-bottom: 15px;
    }

    .shop-card h5 {
      color: #004f6e;
      font-weight: 600;
      margin-bottom: 8px;
    }

    .shop-card p {
      color: #666;
      font-size: 14px;
      margin-bottom: 0;
    }

    /* Make all cards equal height */
    .equal-row {
      display: flex;
      flex-wrap: wrap;
    }
    .equal-row > div {
      display: flex;
    }

    footer {
      margin-top: 80px;
      color: rgba(255,255,255,0.9);
      font-size: 14px;
      text-align: center;
    }

    /* ===== Responsive ===== */
    @media (max-width: 768px) {
      body { padding-top: 60px; }
      .search-box { padding: 25px; }
    }
  </style>
</head>

<body>
  <div class="container text-center">
    <h2><i class="bi bi-shop-window me-2"></i>Find Shops Near You</h2>

    <!-- Search Box -->
    <div class="search-box mx-auto">
      <form id="shopFilter" class="row g-3 justify-content-center">
        <div class="col-md-4">
          <select id="district" name="district" class="form-select" required>
            <option value="">-- Select District --</option>
            <?php while($d = mysqli_fetch_array($districts)) { ?>
              <option value="<?= $d['district_id'] ?>"><?= $d['district_name'] ?></option>
            <?php } ?>
          </select>
        </div>

        <div class="col-md-4">
          <select id="location" name="location" class="form-select" required>
            <option value="">-- Select Location --</option>
          </select>
        </div>

        <div class="col-md-2">
          <button type="button" id="searchBtn" class="btn btn-primary w-100">
            <i class="bi bi-search"></i> Search
          </button>
        </div>
      </form>
    </div>

    <!-- Results -->
    <div class="row g-4 justify-content-center equal-row" id="shopResults">
      <!-- Dynamic shop cards will appear here -->
    </div>

    <!-- Footer -->
    <footer>© 2025 Fresh Catch. All rights reserved.</footer>
  </div>

  <script>
  $(document).ready(function(){
    // Load locations dynamically
    $('#district').change(function(){
      let did = $(this).val();
      if(did){
        $.post("getloc.php", { district_id: did }, function(data){
          $('#location').html(data);
        });
      } else {
        $('#location').html('<option value="">-- Select Location --</option>');
      }
    });

    // Fetch shops dynamically
    $('#searchBtn').click(function(){
      let locid = $('#location').val();
      if(!locid){
        alert("Please select a location!");
        return;
      }
      $.post("getshop.php", { location_id: locid }, function(response){
        $('#shopResults').hide().html(response).fadeIn(400);
      });
    });
  });
  </script>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
