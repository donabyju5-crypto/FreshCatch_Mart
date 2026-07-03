<?php  
session_start();
include('header.php');
include_once("../dboperation.php");

$obj = new dboperation();
$shopowner_id = $_SESSION['shopowner_id'];

$sql = "SELECT * FROM tbl_category";
$res = $obj->executequery($sql);
?>

<!-- Start Categories -->
<div class="categories-shop py-5" id="category-section">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold" style="color: #004f6e;">Select Category</h2>
        <div class="row justify-content-center">
            <?php if(mysqli_num_rows($res) > 0) {  
                while($display = mysqli_fetch_array($res)) { ?> 

                <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">
                    <a href="viewsubcategory.php?category_id=<?php echo $display['category_id']; ?>" 
                       class="text-decoration-none">
                        <div class="category-card shadow-sm rounded bg-white h-100 text-center category-card-modern">

                            <!-- Category Image -->
                            <div class="category-img">
                                <?php if(!empty($display['category_image'])) { ?>
                                    <img src="../uploads/<?php echo htmlspecialchars($display['category_image']); ?>" 
                                         alt="<?php echo htmlspecialchars($display['category_name']); ?>" 
                                         class="img-fluid" />
                                <?php } else { ?>
                                    <img src="images/default-category.jpg" 
                                         alt="Default Category" 
                                         class="img-fluid" />
                                <?php } ?>
                            </div>

                            <!-- Category Name -->
                            <div class="category-name py-3">
                                <h5 class="mb-0 category-title">
                                    <?php echo htmlspecialchars($display['category_name']); ?>
                                </h5>
                            </div>

                        </div>
                    </a>
                </div>

            <?php }  
            } else { ?>
                <p class="text-center w-100 text-muted">No categories available.</p>
            <?php } ?>
        </div>
    </div>
</div>
<!-- End Categories -->

<!-- Custom Styles -->
<style>
/* Ensure visibility below fixed header */
.categories-shop {
    margin-top: 120px; /* Adjust based on your header height */
    scroll-margin-top: 120px;
}

/* Card Base & Hover Effect */
.category-card-modern {
    transition: all 0.4s ease;
    border-radius: 15px;
    overflow: hidden;
    cursor: pointer;
}
.category-card-modern:hover {
    transform: translateY(-8px) scale(1.03);
    box-shadow: 0 12px 28px rgba(0,0,0,0.25);
}

/* Image Styling */
.category-img {
    height: 200px;
    overflow: hidden;
    border-radius: 15px 15px 0 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #f8f9fa;
}

.category-img img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain; /* prevents enlargement */
    transition: transform 0.5s ease, opacity 0.4s ease;
}

.category-card-modern:hover img {
    transform: scale(1.05);
    opacity: 0.9;
}

/* Title Styling */
.category-title {
    font-size: 18px;
    font-weight: 600;
    color: #004f6e;
    transition: color 0.3s ease, transform 0.3s;
}
.category-card-modern:hover .category-title {
    color: #d62828;
    transform: scale(1.05);
}

/* Responsive tweaks */
@media (max-width: 767px) {
    .category-card-modern {
        margin-bottom: 20px;
    }
}
</style>

<?php include('footer.php'); ?>