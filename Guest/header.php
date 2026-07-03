<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>Fish & Meat Mart - Online Fresh Store</title>
  <meta name="keywords" content="fish, meat, seafood, online store, mart">
  <meta name="description" content="Fresh Fish and Meat Mart - Order Fresh, Hygienic, and High-Quality Products Online.">

  <link rel="shortcut icon" href="images/fish-icon.png" type="image/x-icon">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f9fbfd;
      margin: 0;
      overflow-x: hidden;
    }

    /* ===== Top Header ===== */
    .main-top {
      background: linear-gradient(90deg, #003366, #005f73);
      color: #fff;
      font-size: 14px;
      position: relative;
      z-index: 5;
      padding: 6px 0;
    }

    .main-top a {
      color: #ffdf40;
      text-decoration: none;
      transition: color 0.3s ease;
    }

    .main-top a:hover {
      color: #fff;
    }

    .our-link ul {
      list-style: none;
      margin: 0;
      padding: 0;
      display: flex;
      gap: 20px;
      align-items: center;
    }

    .our-link ul li a {
      color: #fff;
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: 6px;
      transition: all 0.3s ease;
    }

    .our-link ul li a:hover {
      color: #ffdf40;
      transform: translateY(-1px);
    }

    /* ===== Navbar ===== */
    .navbar {
      background: #fff;
      box-shadow: 0 2px 10px rgba(0,0,0,0.08);
      padding: 10px 0;
      transition: all 0.3s ease;
      position: relative;
      z-index: 10;
    }

    .navbar-brand {
      display: flex;
      align-items: center;
    }

    .navbar-brand img.logo {
      height: 65px;
    }

    .sitename {
      font-size: 28px;
      font-weight: 700;
      color: #003366;
      margin-left: 10px;
      letter-spacing: 0.5px;
    }

    .navbar-nav .nav-link {
      font-weight: 600;
      color: #003366 !important;
      padding: 10px 18px;
      transition: color 0.3s ease;
    }

    .navbar-nav .nav-link:hover {
      color: #00a859 !important;
    }

    /* ===== Inline Search Box ===== */
    .search-form {
      display: flex;
      align-items: center;
      max-width: 400px;
      width: 100%;
      margin-left: 20px;
    }

    .search-form input {
      width: 100%;
      padding: 8px 15px;
      border: 2px solid #00a859;
      border-right: none;
      border-radius: 25px 0 0 25px;
      outline: none;
    }

    .search-form button {
      background: #00a859;
      border: 2px solid #00a859;
      color: #fff;
      padding: 8px 15px;
      border-radius: 0 25px 25px 0;
      transition: 0.3s;
    }

    .search-form button:hover {
      background: #007b4f;
    }

    /* ===== Cart & Icons ===== */
    .attr-nav ul {
      list-style: none;
      margin: 0;
      display: flex;
      align-items: center;
      gap: 18px;
    }

    .attr-nav ul li {
      position: relative;
    }

    .attr-nav a {
      color: #003366;
      font-size: 1.4rem;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease;
    }

    .attr-nav a:hover {
      color: #00a859;
      transform: scale(1.1);
    }

    .attr-nav .badge {
      position: absolute;
      top: 3px;
      right: 3px;
      background: #e63946;
      color: #fff;
      font-size: 11px;
      border-radius: 50%;
      padding: 3px 6px;
      font-weight: 600;
      box-shadow: 0 0 8px rgba(230,57,70,0.6);
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0% { box-shadow: 0 0 0 rgba(230,57,70,0.6); }
      70% { box-shadow: 0 0 8px rgba(230,57,70,0); }
      100% { box-shadow: 0 0 0 rgba(230,57,70,0); }
    }

    /* ===== Cart Panel ===== */
    .cart-panel {
      position: fixed;
      top: 0;
      right: -400px;
      width: 350px;
      height: 100%;
      background: #fff;
      box-shadow: -3px 0 15px rgba(0,0,0,0.15);
      transition: right 0.4s ease;
      z-index: 10000;
      padding: 20px;
    }

    .cart-panel.open { right: 0; }

    .cart-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 1px solid #ddd;
      padding-bottom: 10px;
      margin-bottom: 15px;
    }

    .cart-header h5 {
      margin: 0;
      color: #003366;
      font-weight: 700;
    }

    .cart-header button {
      border: none;
      background: transparent;
      font-size: 1.5rem;
      color: #666;
      cursor: pointer;
    }

    .cart-item {
      display: flex;
      align-items: center;
      margin-bottom: 12px;
    }

    .cart-item img {
      width: 55px;
      height: 55px;
      object-fit: cover;
      margin-right: 12px;
      border-radius: 8px;
    }

    .cart-item p {
      margin: 0;
      font-weight: 600;
    }

    .cart-footer {
      border-top: 1px solid #ddd;
      padding-top: 10px;
    }

    .cart-footer .btn {
      background: #00a859;
      border: none;
      width: 100%;
      font-weight: 600;
      border-radius: 30px;
      transition: 0.3s;
    }

    .cart-footer .btn:hover {
      background: #007b4f;
    }

    @media (max-width: 768px) {
      .sitename { font-size: 22px; }
      .navbar-brand img.logo { height: 55px; }
      .search-form { margin-top: 10px; max-width: 100%; }
    }
  </style>
</head>
<body>

  <!-- Top Header -->
  <div class="main-top">
    <div class="container-fluid d-flex justify-content-between align-items-center flex-wrap">
      <div>
        <p class="mb-0">📞 Order Now: <a href="tel:+919876543210">+91 98765 43210</a></p>
      </div>
      <div class="our-link">
        <ul class="mb-0">
          <li><a href="login.php"><i class="fa fa-user-circle"></i> My Account</a></li>
          <li><a href="shopownerreg.php"><i class="fas fa-store"></i> Sell With Us</a></li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Navbar -->
  <header class="main-header sticky-top">
    <nav class="navbar navbar-expand-lg navbar-light">
      <div class="container-fluid">
        <a class="navbar-brand" href="#">
          <img src="images/logo1.png" class="logo" alt="Fish & Meat Mart">
          <span class="sitename">Fresh Catch</span>
        </a>

        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar-menu">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-center" id="navbar-menu">
          <ul class="navbar-nav">
            <li class="nav-item active"><a class="nav-link" href="guestindex.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="../Customer/locationwiseshopsearch.php">Shops Near You</a></li>
            <li class="nav-item"><a class="nav-link" href="login.php">Login/Sign Up</a></li>
            <li class="nav-item"><a class="nav-link" href="guest_aboutus.php">About Us</a></li>
          </ul>

          <!-- Inline Search Form -->
          <form class="search-form" action="guestsearch.php" method="GET">
            <input type="text" name="q" placeholder="Search fresh fish, meat, seafood..." required>
            <button type="submit"><i class="fa fa-search"></i></button>
          </form>
        </div>

        <!-- Cart -->
        <div class="attr-nav">
          <ul>
            <li>
              <a href="javascript:void(0)" onclick="toggleCart()">
                <i class="fa fa-shopping-bag"></i>
                <span class="badge" id="cart-count"></span>
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <!-- Cart Panel -->
  <!-- <div id="cart-panel" class="cart-panel">
    <div class="cart-header">
      <h5>🛒 My Cart</h5>
      <button onclick="toggleCart()">&times;</button>
    </div>
    <div class="cart-body">
      <div class="cart-item">
        <img src="images/fish-sample.jpg" alt="Fish">
        <div>
          <p>Fresh Salmon - 1kg</p>
          <small>₹799</small>
        </div>
      </div>
      <div class="cart-item">
        <img src="images/meat-sample.jpg" alt="Meat">
        <div>
          <p>Chicken Breast - 1kg</p>
          <small>₹199</small>
        </div>
      </div>
    </div>
    <div class="cart-footer">
      <a href="checkout.html" class="btn btn-primary btn-block">Proceed to Checkout</a>
    </div>
  </div> -->

  <script>
    function toggleCart() {
      document.getElementById('cart-panel').classList.toggle('open');
    }
  </script>

</body>
</html>
