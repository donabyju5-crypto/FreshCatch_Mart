<?php
session_start();
include_once("../dboperation.php");
$obj = new dboperation();

// Check login (optional)
if (!isset($_SESSION['customer_id'])) {
  $_SESSION['customer_id'] = 1; // For testing only — replace with actual login logic
}

$customer_id = $_SESSION['customer_id'];

// ✅ Add to Cart logic
if (isset($_GET['add_to_cart'])) {
  $product_id = intval($_GET['add_to_cart']);
  
  // Fetch product details
  $product = mysqli_fetch_assoc($obj->executequery("SELECT * FROM tbl_product WHERE product_id=$product_id"));
  if ($product) {
    $amount = $product['amount'];
    $today = date('Y-m-d');

    // Check if product already in cart for this customer
    $check = $obj->executequery("SELECT * FROM tbl_cartdetails WHERE customer_id=$customer_id AND product_id=$product_id");
    if (mysqli_num_rows($check) > 0) {
      // Update quantity + amount
      $obj->executequery("UPDATE tbl_cartdetails SET quantity = quantity + 1, amount = amount + $amount WHERE customer_id=$customer_id AND product_id=$product_id");
    } else {
      // Insert new product into cart
      $obj->executequery("INSERT INTO tbl_cartdetails (customer_id, product_id, date, quantity, amount) VALUES ($customer_id, $product_id, '$today', 1, $amount)");
    }

    // Redirect to cart page
    header("Location: cart.php");
    exit();
  }
}

// ✅ Search display logic
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Search Results | Fresh Catch</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      background: #f9fbfd;
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
    }

    .search-header {
      background: linear-gradient(90deg, #003366, #005f73);
      color: #fff;
      text-align: center;
      padding: 20px 10px;
      margin-bottom: 30px;
    }

    .search-header h3 {
      margin: 0;
      font-weight: 700;
      font-size: 1.8rem;
    }

    .search-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 25px;
      padding: 20px;
    }

    .product-card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      overflow: hidden;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      width: 220px;
      text-align: center;
    }

    .product-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .product-card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
      background: #f2f2f2;
    }

    .product-info {
      padding: 12px;
    }

    .product-info h5 {
      font-size: 1rem;
      color: #003366;
      margin-bottom: 5px;
    }

    .product-info p {
      font-size: 0.95rem;
      color: #00a859;
      font-weight: 600;
      margin-bottom: 10px;
    }

    .add-btn {
      background: #00a859;
      color: #fff;
      border: none;
      border-radius: 25px;
      padding: 8px 15px;
      font-size: 0.9rem;
      transition: background 0.3s ease;
      text-decoration: none;
      display: inline-block;
    }

    .add-btn:hover {
      background: #007b4f;
      color: #fff;
    }

    .no-results {
      text-align: center;
      font-size: 1.2rem;
      color: #777;
      margin-top: 50px;
    }
  </style>
</head>
<body>

<?php
if (isset($_GET['q'])) {
  $query = trim($_GET['q']);
  $safe_query = mysqli_real_escape_string($obj->con, $query);
  $sql = "SELECT * FROM tbl_product WHERE product_name LIKE '%$safe_query%'";
  $res = $obj->executequery($sql);
  ?>

  <div class="search-header">
    <h3>Search Results for “<?= htmlspecialchars($query) ?>”</h3>
  </div>

  <div class="search-container">
  <?php
  $hasResults = false;
  while ($row = mysqli_fetch_assoc($res)) {
    $hasResults = true;
    $imagePath = "../uploads/" . $row['product_image'];

    // ✅ Image fallback
    if (!file_exists($imagePath) || empty($row['product_image'])) {
      $imagePath = "images/no-image.png";
    }

    echo "
      <div class='product-card'>
        <img src='{$imagePath}' alt='{$row['product_name']}'>
        <div class='product-info'>
          <h5>{$row['product_name']}</h5>
          <p>₹{$row['amount']}</p>
          <a href='login.php?add_to_cart={$row['product_id']}' class='add-btn'>
            <i class='fa fa-cart-plus'></i> Add to Cart
          </a>
        </div>
      </div>
    ";
  }

  if (!$hasResults) {
    echo "<div class='no-results'><i class='fa fa-search'></i> No products found for “" . htmlspecialchars($query) . "”.</div>";
  }
  ?>
  </div>

  <?php
} else {
  echo "<div class='no-results'><i class='fa fa-info-circle'></i> Please enter a search term.</div>";
}
?>

</body>
</html>
