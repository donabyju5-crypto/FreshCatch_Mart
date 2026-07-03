<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Index - Fresh Catch</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&family=Montserrat:wght@500;700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">

  <style>
    /* ── Brand palette + gradient (reuse everywhere) ───────────────────────── */
    :root{
      --brand-grad: linear-gradient(90deg, #0077b6 0%, #00b4d8 50%, #90e0ef 100%);
      --brand-accent: #ffd60a;
    }

    /* === Header (nav bar) === */
    #header {
      background: var(--brand-grad);
      box-shadow: 0 3px 15px rgba(0, 0, 0, 0.1);
    }

    #header .sitename {
      font-family: 'Montserrat', sans-serif;
      font-weight: 700;
      font-size: 30px;
      color: #fff;
    }

    #header .sitename span { color: var(--brand-accent); }

    #navmenu ul li a {
      color: #fff;
      font-weight: 500;
      transition: all 0.3s ease;
    }
    #navmenu ul li a:hover,
    #navmenu ul li a.active { color: var(--brand-accent); }

    /* === Topbar: force same gradient as header (override theme CSS) === */
    #header .topbar {
      background: var(--brand-grad) !important;   /* <- this line makes it stick */
      color: #fff;
      font-size: 14px;
      border: 0;                                  /* remove any theme borders */
    }
    #header .topbar a { color: #fff; transition: .3s; }
    #header .topbar a:hover { color: var(--brand-accent); }

    /* Bigger Logo Styling */
    .logo img {
      max-height: 70px;
      margin-right: 12px;
      transition: transform 0.3s ease;
    }
    .logo img:hover { transform: scale(1.05); }

    
  </style>
  
</head>

<body class="index-page">

  <header id="header" class="header fixed-top">

    <!-- Top Bar -->
    <div class="topbar d-flex align-items-center">
      <div class="container d-flex justify-content-center justify-content-md-between">
        <div class="contact-info d-flex align-items-center text-white">
          <i class="bi bi-envelope d-flex align-items-center">
            <a href="mailto:contact@example.com"> info@freshcatch.com</a>
          </i>
          <i class="bi bi-phone d-flex align-items-center ms-4">
            <span>+91 8075290167</span>
          </i>
        </div>
        <div class="social-links d-none d-md-flex align-items-center">
          <a href="#" class="twitter"><i class="bi bi-twitter-x"></i></a>
          <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
          <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
          <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
        </div>
      </div>
    </div>
    <!-- End Top Bar -->

    <div class="branding d-flex align-items-center">
      <div class="container position-relative d-flex align-items-center justify-content-between">
        <a href="shopownerindex.php" class="logo d-flex align-items-center text-white">
          <img src="images/logo.png" alt="logo">
          <h1 class="sitename">Fresh Catch<span>.</span></h1>
        </a>

       <nav id="navmenu" class="navmenu d-flex align-items-center">
  <ul class="d-flex align-items-center mb-0">
    <li><a href="shopownerindex.php" class="nav-link active">Home</a></li>
    <li><a href="#contact" class="nav-link">Contact</a></li>
    <li><a href="../logout.php" class="nav-link text-danger fw-semibold">Logout</a></li>
  </ul>
  <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
</nav>


      </div>
    </div>

  </header>

</body>
</html>
