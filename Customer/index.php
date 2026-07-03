<?php 
include('header.php'); 
include('../dboperation.php');
$obj = new dboperation();
?>

<!-- ===== Global Styles ===== -->
<style>
:root {
  --brand-deep: #004f6e;
  --brand-accent: #d62828;
  --brand-bg: #f6fbfd;
  --ink: #1d2939;
  --light-gray: #e4e7eb;
}

body {
  background: var(--brand-bg);
  font-family: 'Segoe UI', sans-serif;
  color: var(--ink);
  scroll-behavior: smooth;
}

a, a:hover {
  text-decoration: none;
  color: inherit;
}

/* ===== General Headings ===== */
h1, h2, h3, h4, h5 {
  font-weight: 700;
  letter-spacing: 0.3px;
}

/* ===== Buttons ===== */
.btn.hvr-hover {
  background: var(--brand-accent);
  color: #fff !important;
  border-radius: 999px;
  padding: 10px 25px;
  font-weight: 600;
  border: none;
  transition: 0.3s ease;
}
.btn.hvr-hover:hover {
  filter: brightness(0.9);
}

.cover-slides {
  position: relative;
  overflow: hidden;
  width: 100%;
  height: 450px;
}

.cover-slides ul {
  list-style: none;
  margin: 0;
  padding: 0;
  position: relative;
  width: 100%;
  height: 100%;
}

.cover-slides li {
  position: absolute;
  width: 100%;
  height: 100%;
  opacity: 0;
  transition: opacity 1s ease-in-out;
}

.cover-slides li.active {
  opacity: 1;
  z-index: 2;
}

.cover-slides img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  filter: brightness(0.75);
}

.cover-slides .container {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  text-align: center;
  color: #fff;
  z-index: 3;
}

.cover-slides h1 {
  font-size: 2.8rem;
  font-weight: 800;
  text-shadow: 0 4px 8px rgba(0,0,0,0.4);
}

.cover-slides p {
  font-size: 1.2rem;
  color: #f1f5f9;
  margin-top: 10px;
  margin-bottom: 25px;
}

.cover-slides .btn.hvr-hover {
  background: linear-gradient(135deg, #00a859, #007b4f);
  color: #fff;
  border-radius: 30px;
  font-size: 1rem;
  font-weight: 600;
  padding: 10px 25px;
  box-shadow: 0 6px 20px rgba(0, 168, 89, 0.3);
  transition: all 0.3s ease;
}
.cover-slides .btn.hvr-hover:hover {
  background: linear-gradient(135deg, #00964a, #00663b);
  transform: translateY(-2px);
}

/* Slider navigation */
.slides-navigation a {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  background: rgba(255, 255, 255, 0.2);
  color: #fff;
  font-size: 1.8rem;
  width: 48px;
  height: 48px;
  display: flex;
  justify-content: center;
  align-items: center;
  border-radius: 50%;
  transition: 0.3s ease;
  z-index: 10;
}
.slides-navigation a:hover {
  background: #00a859;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}
.slides-navigation .prev { left: 25px; }
.slides-navigation .next { right: 25px; }

/* Responsive */
@media (max-width: 768px) {
  .cover-slides {
    height: 300px;
  }
  .cover-slides h1 {
    font-size: 1.8rem;
  }
  .cover-slides p {
    font-size: 0.95rem;
  }
  .slides-navigation a {
    font-size: 1.2rem;
    width: 36px;
    height: 36px;
  }
}

/* ===== Shop by Categories ===== */
.cat-card {
  background: #fff;
  border-radius: 15px;
  padding: 15px 10px;
  transition: all 0.3s ease;
  cursor: pointer;
  border: 1px solid #eaeaea;
  text-align: center;
  height: 190px; /* Slightly taller for better balance */
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}

.cat-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 6px 18px rgba(0,0,0,0.1);
  border-color: #00a859;
}

.cat-icon {
  width: 100%;
  height: 100px;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
}

.cat-icon img {
  width: 90px;
  height: 90px;
  object-fit: contain; /* show full image */
  border-radius: 10px; /* rounded corners instead of circle */
  transition: transform 0.3s ease;
  background-color: #f8f8f8; /* optional: gives clean background behind transparent images */
  padding: 5px;
}

.cat-card:hover .cat-icon img {
  transform: scale(1.05);
}

.cat-card h5 {
  color: #004f6e;
  font-size: 1rem;
  font-weight: 600;
  margin-top: 8px;
}

.cat-link {
  text-decoration: none;
  color: inherit;
}



/* ===== Products Section ===== */
.products-box {
  background: var(--brand-bg);
  padding: 80px 0;
}
.title-all h1 {
  color: var(--brand-deep);
  font-weight: 700;
}
.title-all p {
  color: #667085;
  font-size: 1rem;
}

.filter-button-group button {
  border-radius: 999px;
  border: 1px solid #d0d5dd;
  padding: 0.6rem 1.2rem;
  font-weight: 600;
  color: #344054;
  background: #fff;
  margin: 0.25rem 0.4rem;
  transition: all 0.3s ease;
  cursor: pointer;
  box-shadow: 0 2px 6px rgba(0,0,0,0.08);
}
.filter-button-group button.active,
.filter-button-group button:hover {
  background: var(--brand-deep);
  color: #fff;
  border-color: var(--brand-deep);
  box-shadow: 0 6px 14px rgba(0,0,0,0.2);
}

/* Product Cards */
/* =========================
   PRODUCT GRID + CARDS
   ========================= */

.products-box {
  background: #f8fafc;
  padding: 60px 0;
}

.title-all h1 {
  font-weight: 800;
  color: #003366;
  text-transform: capitalize;
  margin-bottom: 10px;
}
.title-all p {
  color: #6c757d;
}

/* ===== Filter Buttons ===== */
.filter-button-group button {
  border: none;
  background: #e0e7ff;
  color: #003366;
  font-weight: 600;
  margin: 0 5px;
  padding: 8px 20px;
  border-radius: 25px;
  transition: all 0.3s ease;
}
.filter-button-group button.active,
.filter-button-group button:hover {
  background: #00a859;
  color: #fff;
  transform: translateY(-2px);
  box-shadow: 0 4px 10px rgba(0,168,89,0.25);
}

/* ===== Product Card ===== */
.products-single {
  border-radius: 18px;
  overflow: hidden;
  background: #fff;
  box-shadow: 0 4px 18px rgba(0,0,0,0.08);
  transition: all 0.35s ease;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  height: 100%;
}
.products-single:hover {
  transform: translateY(-6px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.12);
}

/* ===== Product Image ===== */
.box-img-hover {
  position: relative;
  overflow: hidden;
  background: #f9fafb;
  height: 230px;
  display: flex;
  align-items: center;
  justify-content: center;
}
.box-img-hover img {
  width: 100%;
  height: 100%;
  object-fit: contain; /* ensures full image is visible */
  transition: transform 0.4s ease;
}
.products-single:hover .box-img-hover img {
  transform: scale(1.05);
}

/* ===== Mask Icon / Button ===== */
.mask-icon {
  position: absolute;
  bottom: 0;
  left: 0;
  width: 100%;
  background: rgba(0, 51, 102, 0.85);
  transform: translateY(100%);
  transition: all 0.4s ease;
}
.products-single:hover .mask-icon {
  transform: translateY(0);
}
.mask-icon .cart {
  display: inline-block;
  color: #fff;
  background: #00a859;
  padding: 8px 18px;
  border-radius: 25px;
  font-weight: 600;
  text-decoration: none;
  transition: all 0.3s ease;
}
.mask-icon .cart:hover {
  background: #007b4f;
  transform: scale(1.05);
}

/* ===== Product Info ===== */
.why-text {
  padding: 15px;
  text-align: center;
}
.why-text h4 {
  color: #003366;
  font-weight: 700;
  font-size: 1.05rem;
  margin-bottom: 5px;
  min-height: 48px; /* keeps product names aligned */
}
.why-text h5 {
  color: #00a859;
  font-weight: 800;
  font-size: 1.1rem;
}

/* ===== Responsive Adjustments ===== */
@media (max-width: 992px) {
  .box-img-hover { height: 210px; }
}
@media (max-width: 768px) {
  .box-img-hover { height: 190px; }
}
@media (max-width: 576px) {
  .box-img-hover { height: 160px; }
}

</style>

<!-- Font Awesome -->
<!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"> -->

<!-- ===== Banner Slider ===== -->
<div id="slides-shop" class="cover-slides">
    <ul class="slides-container">
        <li>
            <img src="images/banner-07.jpg" alt="">
            <!-- <div class="container">
                <h1>Fresh Fish &amp; Meat Mart</h1>
                <p>Ocean-fresh seafood and premium cuts—delivered daily.</p>
                <p><a class="btn hvr-hover" href="#">Shop Today’s Catch</a></p>
            </div> -->
        </li>
        <li>
            <img src="images/banner-04.jpg" alt="">
            <!-- <div class="container">
                <h1>From Farm &amp; Sea to Table</h1>
                <p>Hygienic sourcing • Cold-chain packed • Speedy delivery.</p>
                <p><a class="btn hvr-hover" href="#">Explore Meat Cuts</a></p>
            </div> -->
        </li>
        <li>
            <img src="images/banner-06.jpg" alt="">
            <!-- <div class="container">
                <h1>Weekend BBQ Bundles</h1>
                <p>Combo deals on chicken, mutton, and prawns.</p>
                <p><a class="btn hvr-hover" href="#">View Combos</a></p>
            </div> -->
        </li>
         <li>
            <img src="images/banner-05.jpg" alt="">
            <!-- <div class="container">
                <h1>Weekend BBQ Bundles</h1>
                <p>Combo deals on chicken, mutton, and prawns.</p>
                <p><a class="btn hvr-hover" href="#">View Combos</a></p>
            </div> -->
        </li>
         <li>
            <img src="images/banner-09.jpg" alt="">
            <!-- <div class="container">
                <h1>Weekend BBQ Bundles</h1>
                <p>Combo deals on chicken, mutton, and prawns.</p>
                <p><a class="btn hvr-hover" href="#">View Combos</a></p>
            </div> -->
        </li>
    </ul>

    <div class="slides-navigation">
        <a href="#" class="prev">&#10094;</a>
        <a href="#" class="next">&#10095;</a>
    </div>
</div>


<!-- ===== Shop by Categories ===== -->
<section class="shop-categories py-5">
  <div class="container text-center">
    <h2 class="fw-bold mb-2" style="color:#004f6e;">Shop by Categories</h2>
    <p class="mb-5 text-muted">Find your favorite cuts and catches below.</p>

    <div class="row justify-content-center g-4">
      <?php
        $sql = "SELECT * FROM tbl_category ORDER BY category_id ASC";
        $res = $obj->executequery($sql);
        if(mysqli_num_rows($res) > 0){
          while($row = mysqli_fetch_array($res)){
            $cat_id = $row['category_id'];
            $cat_name = ucwords(trim($row['category_name']));
            $cat_img = $row['category_image'];
      ?>
      <div class="col-6 col-md-3 col-lg-2 mb-4">
        <a href="locationwiseshopsearch.php?category_id=<?php echo $cat_id; ?>" class="cat-link text-decoration-none">
          <div class="cat-card shadow-sm">
            <div class="cat-icon">
              <img src="../uploads/<?php echo $cat_img; ?>" alt="<?php echo $cat_name; ?>">
            </div>
            <h5 class="mt-2"><?php echo $cat_name; ?></h5>
          </div>
        </a>
      </div>
      <?php } } else { ?>
      <div class="col-12 text-center"><p>No categories available.</p></div>
      <?php } ?>
    </div>
  </div>
</section>

<!-- ===== Products Section ===== -->
<div class="products-box">
  <div class="container">
    <div class="title-all text-center mb-5">
      <h1>Fresh Fish &amp; Meat</h1>
      <p>Quality you can taste – cleaned, cut, and packed with care.</p>
    </div>

    <div class="text-center mb-4">
      <div class="button-group filter-button-group">
        <button class="active" data-filter="*">All Product </button>
        <!-- <button data-filter=".fish">Fresh Fish</button>
        <button data-filter=".seafood">Seafood</button>
        <button data-filter=".chicken">Chicken</button>
        <button data-filter=".meat">Mutton &amp; Beef</button> -->
      </div>
    </div>

    <div class="row special-list">
      <?php
        $sql = "SELECT * FROM tbl_product";
        $res = $obj->executequery($sql);
        if(mysqli_num_rows($res) > 0){
          while($row = mysqli_fetch_array($res)){
            $id = $row['product_id'];
            $name = $row['product_name'];
            $image = $row['product_image'];
            $amount = $row['amount'];
            $subcategory = $row['subcategory_id'];
            switch($subcategory){
              case 1: $catClass = 'fish'; break;
              case 2: $catClass = 'seafood'; break;
              case 3: $catClass = 'chicken'; break;
              case 4: $catClass = 'meat'; break;
              default: $catClass = 'special';
            }
      ?>
      <div class="col-lg-3 col-md-6 special-grid <?php echo $catClass; ?>">
        <div class="products-single fix">
          <div class="box-img-hover">
            <img src="../uploads/<?php echo $image; ?>" alt="<?php echo $name; ?>">
            <div class="mask-icon text-center py-3">
              <!-- <a class="cart" href="product_detail.php?id=<?php echo $id; ?>">Select your cut</a> -->
            </div>
          </div>
          <div class="why-text text-center">
            <h4><?php echo $name; ?></h4>
            <h5>₹<?php echo number_format($amount, 2); ?></h5>
          </div>
        </div>
      </div>
      <?php } } else { ?>
      <div class="col-12 text-center"><p>No products found.</p></div>
      <?php } ?>
    </div>
  </div>
</div>

<!-- ===== Product Filter Script ===== -->
<script>
const filterButtons = document.querySelectorAll('.filter-button-group button');
const items = document.querySelectorAll('.special-list .special-grid');
filterButtons.forEach(btn=>{
  btn.addEventListener('click', ()=>{
    filterButtons.forEach(b=>b.classList.remove('active'));
    btn.classList.add('active');
    const filter = btn.getAttribute('data-filter');
    items.forEach(item=>{
      item.style.display = (filter==='*' || item.classList.contains(filter.substring(1))) ? 'block' : 'none';
    });
  });

  
});
</script>

<?php include('footer.php'); ?>
