<?php  
include('header.php');  
$subcategory_id = isset($_GET['subcategory_id']) ? intval($_GET['subcategory_id']) : 0;
?>

<!-- External Styles -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
  body {
    background: linear-gradient(135deg, #e6f9f6, #ffffff, #fdfdfd);
    font-family: 'Segoe UI', sans-serif;
  }
  .form-wrapper {
    padding-top: 140px; /* Adjust if your header is taller */
    min-height: 100vh;
  }
  .card {
    background: #ffffff;
    border-radius: 20px;
    box-shadow: 0 6px 25px rgba(0,0,0,0.15);
    max-width: 700px;
    width: 100%;
    border: none;
  }
  .card-body {
    padding: 2.5rem;
  }
  .form-control {
    border-radius: 12px;
    padding: 14px 16px;
    font-size: 16px;
  }
  .form-section-title {
    font-weight: 600;
    color: #0f4c75;
    display: flex;
    align-items: center;
    margin-bottom: 8px;
    font-size: 16px;
  }
  .form-section-title i {
    margin-right: 8px;
    color: #00b09b;
  }
  .btn-custom {
    background: linear-gradient(135deg, #00b09b, #96c93d);
    border: none;
    border-radius: 50px;
    padding: 14px 36px;
    font-size: 18px;
    transition: all 0.3s ease;
    color: white;
    box-shadow: 0 4px 12px rgba(0,0,0,0.25);
  }
  .btn-custom:hover {
    background: linear-gradient(135deg, #96c93d, #00b09b);
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(0,0,0,0.35);
  }
  .custom-file-upload {
    border: 2px dashed #00b09b;
    padding: 18px;
    width: 100%;
    text-align: center;
    border-radius: 12px;
    background: #f8f9fa;
    cursor: pointer;
    transition: background 0.3s ease;
  }
  .custom-file-upload:hover {
    background: #e6fff9;
  }
  .custom-file-upload i {
    font-size: 26px;
    color: #00b09b;
    margin-bottom: 6px;
  }
  #file-input {
    display: none;
  }
  #preview-img {
    margin-top: 15px;
    max-height: 200px;
    border-radius: 12px;
    display: none;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    opacity: 0;
    transition: opacity 0.5s ease;
  }
  h1 {
    font-weight: bold;
    color: #0f4c75;
    text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    position: relative;
    display: inline-block;
    padding-bottom: 8px;
  }
  h1::after {
    content: "";
    position: absolute;
    width: 80px;
    height: 3px;
    background-color: #00b09b;
    left: 50%;
    transform: translateX(-50%);
    bottom: 0;
  }
</style>

<!-- Centered Form Section -->
<section class="form-wrapper">
  <div class="container">
    <div class="d-flex justify-content-center align-items-center flex-column">

      <h1 class="text-center mb-5" style="color: #004f6e;">
      <i class="fas fa-fish"></i> Add New Product
      </h1>

      <div class="card">
        <div class="card-body">
          <form action="productaddaction.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="subcategory_id" value="<?php echo $subcategory_id; ?>">

            <!-- Product Name -->
            <div class="form-group">
              <label class="form-section-title"><i class="fas fa-tag"></i> Product Name</label>
              <input type="text" name="product_name" class="form-control" placeholder="Enter product name" required />
            </div>

            <!-- Image Upload -->
            <div class="form-group">
              <label class="form-section-title"><i class="fas fa-image"></i> Product Image</label>
              <label class="custom-file-upload">
                <i class="fas fa-cloud-upload-alt"></i><br>
                <span>Click to Upload Product Image</span>
                <input id="file-input" type="file" name="product_image" accept="image/*" onchange="previewImage(event)" required />
              </label>
              <img id="preview-img" src="#" alt="Preview">
            </div>

            <!-- Stock -->
            <div class="form-group">
              <label class="form-section-title"><i class="fas fa-boxes"></i> Stock</label>
              <input type="number" name="stock" class="form-control" min="0" placeholder="Enter stock quantity" required />
            </div>

            <!-- Amount -->
            <div class="form-group">
              <label class="form-section-title"><i class="fas fa-dollar-sign"></i> Amount</label>
              <input type="number" step="0.01" name="amount" class="form-control" placeholder="Enter price" required />
            </div>

            <!-- Date -->
            <div class="form-group">
              <label class="form-section-title"><i class=></i> Date</label>
              <input type="date" step="0.01" name="stock_date" class="form-control"required />
            </div>

             

            <!-- Submit -->
            <div class="text-center mt-4">
              <button type="submit" name="submit" class="btn btn-custom">
                <i class="fas fa-plus-circle"></i> Add Product
              </button>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Image Preview Script -->
<script>
  function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function() {
      const output = document.getElementById('preview-img');
      output.src = reader.result;
      output.style.display = 'block';
      output.style.opacity = '1';
    }
    reader.readAsDataURL(event.target.files[0]);
  }
</script>

<?php include('footer.php'); ?>  