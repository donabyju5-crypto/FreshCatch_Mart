<!doctype html>
<html lang="en">
<head>
  <title>Fish & Meat Mart - Login</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    body {
      margin: 0;
      min-height: 100vh;
      background: linear-gradient(135deg, #00394f, #007b9e, #00a859);
      background-size: 300% 300%;
      animation: gradientMove 8s ease infinite;
      font-family: 'Poppins', sans-serif;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
    }

    @keyframes gradientMove {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }
    

    .login-card {
      background: #ffffffee;
      backdrop-filter: blur(12px);
      border-radius: 20px;
      box-shadow: 0 10px 35px rgba(0, 0, 0, 0.25);
      padding: 40px 35px;
      width: 100%;
      max-width: 420px;
      text-align: center;
      animation: fadeIn 0.9s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(25px); }
      to { opacity: 1; transform: translateY(0); }
    }

   .brand-logo {
  width: 180px;      /* increased from 130px */
  height: 180px;     /* increased from 130px */
  object-fit: contain;
  margin-bottom: 10px;  /* slightly reduced margin to keep spacing balanced */
  transition: transform 0.3s ease;
}

    .brand-logo:hover {
      transform: scale(1.05);
    }

    .login-card h3 {
      color: #00394f;
      font-weight: 700;
      margin-bottom: 25px;
    }

    .input-group-text {
      background: #eaf7fb;
      border: 1px solid #cfe4ea;
      border-right: none;
      color: #004f6e;
    }

    .form-control {
      border: 1px solid #cfe4ea;
      border-left: none;
      border-radius: 0 8px 8px 0;
      background: #f8fdff;
      padding: 12px;
      font-size: 15px;
    }

    .form-control:focus {
      border-color: #00a859;
      box-shadow: 0 0 0 0.15rem rgba(0, 168, 89, 0.25);
    }

    .btn-theme {
      background: linear-gradient(135deg, #007b9e, #00a859);
      border: none;
      color: #fff;
      padding: 12px;
      border-radius: 8px;
      font-weight: 600;
      font-size: 16px;
      transition: all 0.3s ease;
      width: 100%;
      box-shadow: 0 4px 10px rgba(0, 168, 89, 0.25);
    }
    .btn-theme:hover {
      background: linear-gradient(135deg, #00a859, #007b9e);
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(0, 168, 89, 0.3);
    }

    .forgot-link {
      margin-top: 15px;
      font-size: 14px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .forgot-link a {
      text-decoration: none;
      color: #007b9e;
      font-weight: 500;
    }

    .forgot-link a:hover {
      text-decoration: underline;
      color: #00a859;
    }

    .signup-link {
      margin-top: 25px;
      font-size: 15px;
      color: #333;
    }

    .signup-link a {
      color: #00a859;
      font-weight: 600;
      text-decoration: none;
      transition: 0.3s;
    }

    .signup-link a:hover {
      text-decoration: underline;
      color: #007b9e;
    }

    .error-msg {
      color: #d62828;
      font-size: 14px;
      margin-bottom: 15px;
    }

    footer {
      text-align: center;
      color: #f8f9fa;
      font-size: 13px;
      margin-top: 30px;
      opacity: 0.8;
    }
  </style>
</head>

<body>

  <div class="login-card">
    <img src="images/logo1.png" alt="Fish & Meat Mart Logo" class="brand-logo">
    <h3>Login</h3>

    <?php if (isset($_GET['error'])) { ?>
      <p class="error-msg"><?php echo htmlspecialchars($_GET['error']); ?></p>
    <?php } ?>

    <form action="loginaction.php" method="post">
      <div class="input-group mb-3">
        <span class="input-group-text"><i class="fa fa-user"></i></span>
        <input type="text" class="form-control" placeholder="Username" name="username" required>
      </div>

      <div class="input-group mb-3">
        <span class="input-group-text"><i class="fa fa-lock"></i></span>
        <input type="password" class="form-control" placeholder="Password" name="password" required>
      </div>

      <div class="mb-3">
        <button type="submit" name="submit" class="btn-theme">Login</button>
      </div>

      <div class="forgot-link">
        <div>
          <input type="checkbox" id="remember" checked>
          <label for="remember"> Remember Me</label>
        </div>
        <a href="#">Forgot Password?</a>
      </div>
    </form>

    <div class="signup-link">
      Don’t have an account? <a href="customerreg.php">Create one now</a>
    </div>
  </div>

  <footer>
    © 2025 Fish & Meat Mart. All rights reserved.
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
