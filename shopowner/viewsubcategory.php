<?php  
session_start();
include('header.php');
include_once("../dboperation.php");

$obj = new dboperation();
$shopowner_id = $_SESSION['shopowner_id'];

// ✅ Safe check for numeric category_id
$category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : null;

if ($category_id) {
    $sql = "SELECT * FROM tbl_subcategory WHERE category_id='$category_id'";
    $res = $obj->executequery($sql);
} else {
    $res = false;
}
?>

<!-- Load Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<!-- Start Subcategories -->
<div class="categories-shop py-5" id="subcategory-section" style="background-color:#f6fcff;">
    <div class="container">
        <div class="text-center">
            <h2 class="subcategory-title mb-5">Choose Subcategory</h2>
        </div>
        
        <div class="row justify-content-center">
            <?php if ($res && mysqli_num_rows($res) > 0) { ?>
                <?php while($display = mysqli_fetch_array($res)) { ?> 
                    <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">
                        <div class="subcategory-card shadow rounded bg-white overflow-hidden h-100 d-flex flex-column">

                            <!-- Image as Link -->
                            <a href="productadd.php?subcategory_id=<?php echo $display['subcategory_id']; ?>">
                                <div class="subcategory-img">
                                    <?php if (!empty($display['subcategory_image'])) { ?>
                                        <img src="../uploads/<?php echo htmlspecialchars($display['subcategory_image']);?>" 
                                             alt="<?php echo htmlspecialchars($display['subcategory_name']); ?>" 
                                             class="img-fluid w-100 h-100" />
                                    <?php } else { ?>
                                        <img src="images/default-subcategory.jpg" 
                                             alt="Default Subcategory" 
                                             class="img-fluid w-100 h-100" />
                                    <?php } ?>
                                </div>
                            </a>

                            <!-- Name + Button -->
                            <div class="subcategory-info p-3 text-center">

                                <h4 class="subcategory-name mb-3 text-center">
                                    <?php echo htmlspecialchars($display['subcategory_name']); ?>
                                </h4>

                                <a class="btn btn-header-theme btn-sm d-flex align-items-center justify-content-center gap-2 mx-auto" 
                                   href="productadd.php?subcategory_id=<?php echo $display['subcategory_id'];?>"
                                   style="max-width:180px;">
                                   <i class="bi bi-plus-circle-fill"></i> Add Product
                                </a>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <div class="col-12 text-center">
                    <h4 class="text-danger">No category selected or no subcategories found!</h4>
                    <a href="viewcategory.php" class="btn btn-primary mt-3">Go Back</a>
                </div>
            <?php } ?>
        </div>
    </div>
</div>
<!-- End Subcategories -->

<!-- Custom Styles -->
<style>
.categories-shop {
    margin-top: 120px; 
    scroll-margin-top: 120px;
}

.subcategory-title {
    font-size: 2.2rem;
    font-weight: 700;
    color: #004f6e;
    position: relative;
    display: inline-block;
    padding-bottom: 8px;
}
.subcategory-title::after {
    content: "";
    position: absolute;
    width: 80px;
    height: 3px;
    background-color: #d62828;
    left: 50%;
    transform: translateX(-50%);
    bottom: 0;
}

.subcategory-card {
    border: 1px solid #e6f0f5;
    transition: all 0.3s ease;
}
.subcategory-card:hover {
    transform: translateY(-6px);
    box-shadow: 0px 8px 20px rgba(0,0,0,0.2);
}
.subcategory-card {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}
.subcategory-info {
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.subcategory-img {
    height: 180px;
    overflow: hidden;
    flex-shrink: 0;
}
.subcategory-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.subcategory-card:hover img {
    transform: scale(1.05);
}

.subcategory-name {
    font-size: 1.35rem;
    font-weight: 600;
    color: #d62828;
    text-transform: capitalize;
}

.btn-header-theme {
    background-color: #004f6e;
    border: none;
    border-radius: 30px;
    color: #fff !important;
    font-weight: 500;
    padding: 8px 20px;
    transition: all 0.3s ease;
    position: relative;
    z-index: 10;
}
.btn-header-theme:hover {
    background-color: #0a6f90;
    transform: translateY(-2px);
    color: #fff !important;
}
</style>

<?php include('footer.php'); ?>