<?php  
session_start(); 
include('header.php'); 
include_once("../dboperation.php");  

$obj = new dboperation(); 
$customer_id = $_SESSION['customer_id'];  
$shopowner_id = $_GET['shopowner_id'];  

// ✅ Fetch only the categories that this shop owner has products in
$sql = "
    SELECT DISTINCT c.category_id, c.category_name, c.description, c.category_image
    FROM tbl_category c
    INNER JOIN tbl_subcategory s ON c.category_id = s.category_id
    INNER JOIN tbl_product p ON s.subcategory_id = p.subcategory_id
    WHERE p.shopowner_id = '$shopowner_id'
";
$res = $obj->executequery($sql);  
?>  

<!-- ===== Categories Section ===== -->
<style>
    body {
        background: linear-gradient(135deg, #d9f3f8, #ffffff);
        font-family: 'Poppins', sans-serif;
    }

    .categories-shop {
        padding: 70px 0;
        position: relative;
    }

    .section-title {
        text-align: center;
        margin-bottom: 50px;
    }

    .section-title h2 {
        font-weight: 700;
        font-size: 32px;
        color: #004f6e;
        margin-bottom: 10px;
        letter-spacing: 1px;
    }

    .section-title p {
        color: #555;
        font-size: 16px;
    }

    /* ====== Category Card ====== */
    .shop-cat-box {
    position: relative;
    overflow: hidden;
    border-radius: 18px;
    background: #fff;
    box-shadow: 0 6px 18px rgba(0,0,0,0.12);
    transition: all 0.4s ease;
    text-align: center;
    border: 1px solid #e8f0f2;
    height: 100%;
}

.shop-cat-box:hover {
    transform: translateY(-8px);
    box-shadow: 0 10px 25px rgba(0, 168, 150, 0.25);
}

/* 🖼 Fixed image size */
.shop-cat-box img {
  width: 100%;
  height: 230px;
  object-fit: contain;    /* show full image */
  background: #f8f9fa;    /* subtle light background behind smaller images */
  border-radius: 18px 18px 0 0;
  padding: 8px;           /* adds breathing space */
  transition: transform 0.4s ease, opacity 0.4s ease;
}

.shop-cat-box:hover img {
    transform: scale(1.05);
    opacity: 0.95;
}

.shop-cat-box .content {
    padding: 20px 15px 25px;
    height: auto;
}

.shop-cat-box h1 {
    font-size: 20px;
    font-weight: 700;
    color: #004f6e;
    margin-bottom: 10px;
}

.shop-cat-box p {
    color: #555;
    font-size: 14px;
    margin-bottom: 20px;
    min-height: 50px;
}

.shop-cat-box a.btn {
    background: linear-gradient(135deg, #007b9e, #00a859);
    border: none;
    padding: 9px 22px;
    border-radius: 30px;
    color: #fff;
    font-weight: 600;
    text-transform: uppercase;
    transition: all 0.3s;
}

.shop-cat-box a.btn:hover {
    background: linear-gradient(135deg, #00a859, #007b9e);
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(0,168,89,0.25);
}

/* 📱 Responsive adjustments */
@media (max-width: 768px) {
    .shop-cat-box img {
        height: 200px;
    }
    .shop-cat-box h1 {
        font-size: 18px;
    }
    .shop-cat-box p {
        font-size: 13px;
    }
}

</style>

<div class="categories-shop">
    <div class="container">
        <div class="section-title">
            <h2>Explore Our Categories</h2>
            <p>Select a category to explore the products offered by this shop</p>
        </div>

        <div class="row g-4">
            <?php 
            if (mysqli_num_rows($res) > 0) {
                while($display = mysqli_fetch_array($res)) { ?>
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="shop-cat-box">
                            <img src="../uploads/<?php echo $display['category_image'];?>" alt="Category Image">
                            <div class="content">
                                <h1><?php echo $display['category_name']; ?></h1>
                                <p><?php echo $display['description']; ?></p>
                                <a class="btn" 
                                   href="subcategorydisplay.php?category_id=<?php echo $display['category_id']; ?>&shopowner_id=<?php echo $shopowner_id; ?>">
                                    View Subcategories
                                </a>
                            </div>
                        </div>
                    </div>
            <?php 
                } 
            } else {
                echo "<h3 class='text-center text-muted'>No categories found for this shop.</h3>";
            }
            ?>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>
