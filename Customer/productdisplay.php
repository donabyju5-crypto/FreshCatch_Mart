<?php  
session_start(); 
include('header.php'); 
include_once("../dboperation.php");  

$obj = new dboperation(); 

// ------------------------------
// GET CUSTOMER & PARAMETERS SAFELY
// ------------------------------
$customer_id     = $_SESSION['customer_id'] ?? null;
$subcategory_id  = $_GET['subcategory_id'] ?? null;
$shopowner_id    = $_GET['shopowner_id'] ?? null;

// Prevent PHP errors
if (!$subcategory_id || !$shopowner_id) {
    die("<h3 class='text-center text-danger mt-5'>
            Error: Required parameters missing (subcategory_id / shopowner_id).
         </h3>");
}

// ------------------------------
// FETCH PRODUCTS FOR THIS SHOP OWNER + SUBCATEGORY
// ------------------------------
$sql = "
    SELECT 
        p.product_id,
        p.product_name,
        p.product_image,
        p.amount,
        p.stock,
        p.subcategory_id
    FROM tbl_product p
    WHERE p.shopowner_id   = '$shopowner_id'
    AND   p.subcategory_id = '$subcategory_id'
";

$res = $obj->executequery($sql);
?>  


<!-- ===== Products Section ===== -->
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #e3f2fd 0%, #fefefe 100%);
        overflow-x: hidden;
    }

    .categories-shop {
        padding: 80px 0;
        position: relative;
    }

    .categories-shop::before {
        content: "";
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 180px;
        background: url('https://svgshare.com/i/14Lz.svg') no-repeat center bottom / cover;
        opacity: 0.25;
    }

    .section-title {
        text-align: center;
        margin-bottom: 50px;
    }

    .section-title h2 {
        font-size: 34px;
        font-weight: 700;
        color: #004f6e;
        text-transform: uppercase;
        display: inline-block;
        position: relative;
    }

    .section-title h2::after {
        content: "";
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, #d62828, #ff5959);
        border-radius: 3px;
    }

    .shop-cat-box {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(8px);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        transition: 0.4s;
        text-align: center;
    }

    .shop-cat-box:hover {
        transform: translateY(-8px);
    }

    .shop-cat-box img {
        width: 100%;
        height: 240px;
        object-fit: contain;
        background: #f8f9fa;
        padding: 15px;
        border-radius: 20px 20px 0 0;
        transition: 0.4s;
    }

    .shop-cat-box:hover img {
        transform: scale(1.07);
    }

    .shop-cat-box h1 {
        font-size: 20px;
        color: #004f6e;
        font-weight: 700;
        margin-top: 15px;
    }

    .price {
        font-size: 18px;
        font-weight: 600;
        color: #d62828;
        margin-bottom: 20px;
    }

    .shop-cat-box a.btn {
        background: linear-gradient(135deg, #d62828, #ff5959);
        padding: 10px 25px;
        border-radius: 50px;
        color: white;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: 0.3s;
        margin-bottom: 20px;
    }

    .shop-cat-box a.btn:hover {
        background: linear-gradient(135deg, #004f6e, #0277bd);
        transform: scale(1.08);
    }
</style>


<div class="categories-shop">
    <div class="container">
        <div class="section-title">
            <h2>Explore Our Fresh Products</h2>
            <p>Quality you can see – handpicked and packed with care.</p>
        </div>

        <div class="row g-4">
            <?php 
            if (mysqli_num_rows($res) > 0) {
                while ($display = mysqli_fetch_array($res)) { ?>
                    
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="shop-cat-box">
                            <img src="../uploads/<?php echo $display['product_image']; ?>" alt="Product Image">
                            
                            <h1><?php echo $display['product_name']; ?></h1>
                            
                            <p class="price">₹<?php echo number_format($display['amount'], 2); ?></p>
                            
                            <a class="btn" 
                               href="viewmore.php?product_id=<?php echo $display['product_id']; ?>&shopowner_id=<?php echo $shopowner_id; ?>">
                                View More
                            </a>
                        </div>
                    </div>

            <?php 
                } 
            } else {
                echo "<h4 class='text-center text-muted'>No products available in this subcategory.</h4>";
            }
            ?>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>
