<?php  
session_start(); 
include('header.php'); 
include_once("../dboperation.php");  

$obj = new dboperation(); 
$customer_id = $_SESSION['customer_id'];  

// ✅ Safe check for product_id
$product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;

$sql = "SELECT * FROM tbl_product WHERE product_id='$product_id' LIMIT 1"; 
$res = $obj->executequery($sql);  
$display = mysqli_fetch_array($res);  
?>  

<!-- ===== Single Product View ===== -->
<style>
    .product-view {
        padding: 60px 0;
        background: #f6fbfd;
    }
    .product-card {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.12);
        overflow: hidden;
        display: flex;
        flex-wrap: wrap;
        align-items: stretch;
    }
    .product-card img {
        width: 100%;
        height: 450px;
        object-fit: cover;
        border-radius: 20px 0 0 20px;
    }
    .product-details {
        padding: 30px;
        flex: 1;
    }
    .product-details h1 {
        font-size: 26px;
        font-weight: bold;
        color: #004f6e;
        margin-bottom: 15px;
    }
    .product-details p {
        font-size: 16px;
        color: #444;
        margin-bottom: 12px;
    }
    .price-tag {
        font-size: 22px;
        font-weight: bold;
        color: #d62828;
        margin-bottom: 20px;
    }
    .stock-tag {
        font-size: 16px;
        color: green;
        margin-bottom: 20px;
    }
    .btn-order {
        background: #d62828;
        color: #fff;
        padding: 12px 25px;
        border-radius: 30px;
        border: none;
        font-size: 16px;
        transition: 0.3s;
    }
    .btn-order:hover {
        background: #004f6e;
        color: #fff;
    }
</style>

<div class="product-view">
    <div class="container">
        <?php if($display) { ?>
        <div class="product-card row">
            <div class="col-lg-6 col-md-12">
                <img src="../uploads/<?php echo $display['product_image'];?>" alt="image">
            </div>
            <div class="col-lg-6 col-md-12 product-details">
                <h1><?php echo $display['product_name']; ?></h1>

                <!-- Base price (hidden for calculation) -->
                <p class="price-tag">Price: ₹<span id="price"><?php echo $display['amount']; ?></span></p>
                <p class="stock-tag">Stock: <?php echo $display['stock']; ?></p>

                <!-- Quantity Input -->
                <div class="mb-3">
                    <label for="quantity">Kg:</label>
                    <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?php echo $display['stock']; ?>" onchange="calculateTotal()" class="form-control" style="width:120px;">
                </div>

                <!-- Total Price -->
                <div class="mb-3">
                    <label>Total:</label>
                    <input type="text" id="totalDisplay" value="₹<?php echo $display['amount']; ?>" readonly class="form-control" style="width:150px;">
                </div>

                <!-- Add to Cart -->
                <form action="viewmoreaction.php" method="POST">
                    <input type="hidden" name="product_id" value="<?php echo $display['product_id']; ?>">
                    <input type="hidden" id="amountHidden" name="amount" value="<?php echo $display['amount']; ?>">
                    <input type="hidden" id="quantityHidden" name="quantity" value="1">
                    <button type="submit" name="submit" class="btn-order">Add to Cart</button>
                </form>
            </div>
        </div>
        <?php } else { ?>
            <p class="text-center">Product not found.</p>
        <?php } ?>
    </div>
</div>

<script>
function calculateTotal() {
    const price = parseFloat(document.getElementById("price").innerText.replace(/,/g, ''));
    const quantity = parseInt(document.getElementById("quantity").value) || 1;
    const total = price * quantity;

    document.getElementById("totalDisplay").value = "₹" + total.toFixed(2);
    document.getElementById("amountHidden").value = total.toFixed(2);
    document.getElementById("quantityHidden").value = quantity;
}

// Run on page load
document.addEventListener("DOMContentLoaded", calculateTotal);
</script>

<?php include('footer.php'); ?>
