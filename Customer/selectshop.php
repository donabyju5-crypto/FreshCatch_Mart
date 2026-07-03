<?php
session_start();

if (!isset($_GET['shopowner_id'])) {
    echo "<script>alert('Invalid Shop'); window.location='shopdetails.php';</script>";
    exit;
}

$shop_id = intval($_GET['shopowner_id']);
$_SESSION['selected_shop'] = $shop_id;

echo "<script>
        alert('Shop Selected Successfully!');
        window.location='categorydisplay.php';
      </script>";
?>
