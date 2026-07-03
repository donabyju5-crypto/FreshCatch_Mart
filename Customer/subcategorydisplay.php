<?php  
session_start(); 
include('header.php'); 
include_once("../dboperation.php");  

$obj = new dboperation(); 

// ------------------------------
// GET CUSTOMER & PARAMETERS SAFELY
// ------------------------------
$customer_id = $_SESSION['customer_id'] ?? null;
$category_id = $_GET['category_id'] ?? null;
$shopowner_id = $_GET['shopowner_id'] ?? null;

// Prevent errors if missing
if (!$shopowner_id) {
    die("<h3 class='text-center text-danger mt-5'>Error: shopowner_id not provided.</h3>");
}

// ------------------------------
// FETCH SUBCATEGORIES
// ------------------------------
$sql = "
    SELECT DISTINCT s.subcategory_id, s.subcategory_name, s.description, s.subcategory_image
    FROM tbl_subcategory s
    INNER JOIN tbl_product p ON s.subcategory_id = p.subcategory_id
    WHERE p.shopowner_id = '$shopowner_id'
";

if ($category_id) {
    $sql .= " AND s.category_id = '$category_id' ";
}

$res = $obj->executequery($sql);  
?>  

<!-- ===== Subcategories Section ===== -->
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #e3f2fd, #f9fafc);
        overflow-x: hidden;
    }

    .categories-shop {
        position: relative;
        padding: 80px 0;
        background: linear-gradient(135deg, #e3f2fd 0%, #fefefe 100%);
    }

    .categories-shop::before {
        content: "";
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 180px;
        background: url('https://svgshare.com/i/14Lz.svg') no-repeat center bottom / cover;
        opacity: 0.3;
    }

    .section-title {
        text-align: center;
        margin-bottom: 60px;
        position: relative;
    }

    .section-title h2 {
        font-size: 36px;
        font-weight: 700;
        color: #004f6e;
        text-transform: uppercase;
        margin-bottom: 15px;
        display: inline-block;
    }

    .section-title h2::after {
        content: "";
        position: absolute;
        left: 50%;
        bottom: -12px;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, #d62828, #ff5959);
        border-radius: 3px;
    }

    .shop-cat-box {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        overflow: hidden;
        text-align: center;
        box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        transition: all 0.4s ease;
        height: 100%;
    }

    .shop-cat-box:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.15);
    }

    .shop-cat-box img {
        width: 100%;
        height: 230px;
        object-fit: contain;
        background: #f8f9fa;
        border-radius: 20px 20px 0 0;
        padding: 15px;
        transition: transform 0.5s ease;
    }

    .shop-cat-box:hover img {
        transform: scale(1.07);
    }

    .shop-cat-box h1 {
        font-size: 22px;
        color: #004f6e;
        font-weight: 700;
        margin-top: 15px;
    }

    .shop-cat-box p {
        color: #666;
        font-size: 15px;
        padding: 10px 25px 20px;
        min-height: 70px;
    }

    .shop-cat-box a.btn {
        margin-bottom: 20px;
        background: linear-gradient(135deg, #d62828, #ff5959);
        border: none;
        padding: 12px 28px;
        border-radius: 50px;
        color: #fff;
        font-weight: 600;
        text-transform: uppercase;
        box-shadow: 0 4px 15px rgba(214, 40, 40, 0.4);
    }

    .shop-cat-box a.btn:hover {
        background: linear-gradient(135deg, #004f6e, #0277bd);
        transform: scale(1.08);
    }
</style>

<div class="categories-shop">
    <div class="container">
        <div class="section-title">
            <h2>Explore Subcategories</h2>
            <p>Select a subcategory to explore the available products</p>
        </div>

        <div class="row g-4">
            <?php 
            if (mysqli_num_rows($res) > 0) {
                while ($display = mysqli_fetch_array($res)) { ?>
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="shop-cat-box">
                            <img src="../uploads/<?php echo $display['subcategory_image']; ?>" alt="Subcategory Image">
                            <h1><?php echo $display['subcategory_name']; ?></h1>
                            <p><?php echo $display['description']; ?></p>
                            <a class="btn" href="productdisplay.php?subcategory_id=<?php echo $display['subcategory_id']; ?>&shopowner_id=<?php echo $shopowner_id; ?>">
                                View Products
                            </a>
                        </div>
                    </div>
            <?php 
                } 
            } else {
                echo "<h4 class='text-center text-muted'>No subcategories found.</h4>";
            }
            ?>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>
