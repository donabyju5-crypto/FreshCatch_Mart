<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Create Your Customer Account</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap 5 CSS & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #f0f9ff, #e0f7fa, #fef9f9);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .registration-form {
      max-width: 650px;
      margin: 60px auto;
      padding: 45px;
      background: #ffffff;
      border-radius: 20px;
      box-shadow: 0 12px 35px rgba(0, 0, 0, 0.12);
      animation: fadeIn 0.7s ease-in-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(25px); }
      to { opacity: 1; transform: translateY(0); }
    }

    h2 {
      font-weight: 600;
      color: #0d6efd;
    }

    .form-floating > label {
      color: #6c757d;
    }

    .form-select:focus,
    .form-control:focus {
      border-color: #0d6efd;
      box-shadow: 0 0 0 0.2rem rgba(13,110,253,.15);
    }

    .input-group-text {
      cursor: pointer;
      background: #f8f9fa;
    }

    .bi:hover {
      color: #0d6efd;
      transform: scale(1.1);
      transition: all 0.3s ease;
    }

    #passwordStrength {
      font-size: 0.9rem;
      margin-top: 5px;
    }

    .btn-custom {
      background: linear-gradient(to right, #0d6efd, #00bcd4);
      color: #fff;
      font-weight: 600;
      border: none;
      transition: all 0.4s ease;
    }

    .btn-custom:hover {
      background: linear-gradient(to right, #00bcd4, #0d6efd);
      transform: translateY(-2px);
    }
  </style>
</head>
<body>

<?php 
include('header.php'); 
include_once("../dboperation.php");
$obj = new dboperation();
$sql = "SELECT * FROM tbl_district";
$res = $obj->executequery($sql);
?>

<script src="../jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function () {
    $("#district_id").change(function () {
      var district_id = $(this).val();
      if (!district_id) {
        $("#location_id").html('<option value="">Select Location</option>');
        return;
      }
      $.post("getdis.php", { district_id: district_id }, function (response) {
        $("#location_id").html(response);
      }).fail(function () {
        $("#location_id").html('<option value="">Error loading locations</option>');
      });
    });
  });
</script>

<div class="registration-form">
  <h2 class="text-center mb-4">
    <i class="bi bi-people-fill me-2"></i>Create Your Customer Account
  </h2>
  <p class="text-center text-muted mb-4">Join our <strong>Fresh catch</strong> family and enjoy the best quality products delivered to your doorstep.</p>

  <form class="needs-validation" action="customerregaction.php" method="post" novalidate>

    <div class="form-floating mb-3">
      <input type="text" class="form-control" id="name" name="name" placeholder="Full Name" required>
      <label for="name"><i class="bi bi-person-fill me-2"></i>Full Name</label>
      <div class="invalid-feedback">Please enter your name.</div>
    </div>

    <div class="form-floating mb-3">
      <input type="text" class="form-control" id="cont" name="cont" placeholder="Contact" required pattern="\d{10}">
      <label for="cont"><i class="bi bi-telephone-fill me-2"></i>Contact Number</label>
      <div class="invalid-feedback">Enter a valid 10-digit mobile number.</div>
    </div>

    <div class="form-floating mb-3">
      <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
      <label for="email"><i class="bi bi-envelope-fill me-2"></i>Email Address</label>
      <div class="invalid-feedback">Enter a valid email address.</div>
    </div>

    <div class="form-floating mb-3">
      <select class="form-select" name="district_id" id="district_id" required>
        <option value="">-- Choose District --</option>
        <?php while ($display = mysqli_fetch_array($res)) { ?>
          <option value="<?= htmlspecialchars($display['district_id']) ?>">
            <?= htmlspecialchars($display['district_name']) ?>
          </option>
        <?php } ?>
      </select>
      <label for="district_id"><i class="bi bi-geo-alt-fill me-2"></i>District</label>
      <div class="invalid-feedback">Please select a district.</div>
    </div>

    <div class="form-floating mb-3">
      <select class="form-select" id="location_id" name="location_id" required>
        <option value="">-- Choose Location --</option>
      </select>
      <label for="location_id"><i class="bi bi-pin-map-fill me-2"></i>Location</label>
      <div class="invalid-feedback">Please select a location.</div>
    </div>

    <div class="form-floating mb-3">
      <input type="text" class="form-control" id="username" name="username" placeholder="Username" required>
      <label for="username"><i class="bi bi-person-badge-fill me-2"></i>Username</label>
      <div class="invalid-feedback">Please choose a username.</div>
    </div>

    <div class="mb-3">
      <label for="password" class="form-label"><i class="bi bi-lock-fill me-2"></i>Password</label>
      <div class="input-group">
        <input type="password" class="form-control" id="password" name="password" minlength="6" required>
        <span class="input-group-text" onclick="togglePassword()" title="Show/Hide Password">
          <i class="bi bi-eye" id="toggleIcon"></i>
        </span>
      </div>
      <small id="passwordStrength" class="text-muted ms-1"></small>
      <div class="invalid-feedback">Password must be at least 6 characters.</div>
    </div>

    <button type="submit" name="submit" class="btn btn-custom mt-3 w-100">
      <i class="bi bi-person-check-fill me-2"></i>Register Now
    </button>

    <p class="text-center mt-4 mb-0">Already have an account? 
      <a href="login.php" class="text-decoration-none fw-semibold">Login here</a>
    </p>
  </form>
</div>

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
  // Form validation
  (function () {
    'use strict';
    const forms = document.querySelectorAll('.needs-validation');
    forms.forEach(form => {
      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
        }
        form.classList.add('was-validated');
      });
    });
  })();

  // Toggle password visibility
  function togglePassword() {
    const password = document.getElementById("password");
    const icon = document.getElementById("toggleIcon");
    if (password.type === "password") {
      password.type = "text";
      icon.classList.replace("bi-eye", "bi-eye-slash");
    } else {
      password.type = "password";
      icon.classList.replace("bi-eye-slash", "bi-eye");
    }
  }

  // Password strength indicator
  document.getElementById("password").addEventListener("input", function () {
    const val = this.value;
    const strength = document.getElementById("passwordStrength");
    if (val.length < 6) {
      strength.textContent = "Weak";
      strength.style.color = "red";
    } else if (val.match(/[A-Z]/) && val.match(/[0-9]/)) {
      strength.textContent = "Strong";
      strength.style.color = "green";
    } else {
      strength.textContent = "Medium";
      strength.style.color = "orange";
    }
  });
</script>

<?php include('footer.php'); ?>
