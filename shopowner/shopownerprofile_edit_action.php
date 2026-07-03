<?php
session_start();
include_once('../dboperation.php');

$obj = new dboperation();

// Helper: escape input using dboperation connection if available
function db_escape($obj, $value) {
    if (is_object($obj) && isset($obj->conn) && $obj->conn) {
        return mysqli_real_escape_string($obj->conn, $value);
    }
    return addslashes($value);
}

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['shopowner_id'])) {
    echo "<script>alert('Invalid request.'); window.location='shopowner_list.php';</script>";
    exit;
}

$shopowner_id = intval($_POST['shopowner_id']);
$shopowner_name = trim($_POST['shopowner_name'] ?? '');
$licence_no = trim($_POST['licence_no'] ?? '');
$email = trim($_POST['email'] ?? '');
$contact_no = trim($_POST['contact_no'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

// Basic validation
if ($shopowner_name === '' || $licence_no === '' || $email === '' || $contact_no === '' || $username === '') {
    echo "<script>alert('Please fill all required fields.'); window.history.back();</script>";
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('Invalid email address.'); window.history.back();</script>";
    exit;
}

// Check for duplicate email or username (exclude current shopowner)
$dupSql = "SELECT shopowner_id FROM tbl_shopowner 
           WHERE (email = '" . db_escape($obj, $email) . "' OR username = '" . db_escape($obj, $username) . "')
             AND shopowner_id <> '{$shopowner_id}' LIMIT 1";
$dupRes = $obj->executequery($dupSql);
if ($dupRes && mysqli_num_rows($dupRes) > 0) {
    echo "<script>alert('Email or username already in use by another account.'); window.history.back();</script>";
    exit;
}

// Fetch current image name to remove if replaced
$select_sql = "SELECT shop_image FROM tbl_shopowner WHERE shopowner_id = '{$shopowner_id}' LIMIT 1";
$select_res = $obj->executequery($select_sql);
$current_image = '';
if ($select_res && mysqli_num_rows($select_res) > 0) {
    $row = mysqli_fetch_assoc($select_res);
    $current_image = $row['shop_image'] ?? '';
}

// Handle image upload if present
$image_sql_fragment = '';
if (isset($_FILES['shop_image']) && $_FILES['shop_image']['error'] !== UPLOAD_ERR_NO_FILE) {
    $file = $_FILES['shop_image'];
    if ($file['error'] === UPLOAD_ERR_OK) {
        $orig_name = $file['name'];
        $tmp_path = $file['tmp_name'];
        $ext = strtolower(pathinfo($orig_name, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif','webp'];

        if (!in_array($ext, $allowed)) {
            echo "<script>alert('Invalid image type. Allowed: jpg, jpeg, png, gif, webp.'); window.history.back();</script>";
            exit;
        }

        // generate unique name and move
        $new_image_name = uniqid('shop_', true) . '.' . $ext;
        $target_dir = __DIR__ . '/../uploads/';
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }
        $target = $target_dir . $new_image_name;

        if (!move_uploaded_file($tmp_path, $target)) {
            echo "<script>alert('Failed to upload image.'); window.history.back();</script>";
            exit;
        }

        // delete old file if exists and not empty
        if (!empty($current_image)) {
            $old_path = __DIR__ . '/../uploads/' . $current_image;
            if (file_exists($old_path)) {
                @unlink($old_path);
            }
        }

        $image_sql_fragment = ", shop_image = '" . db_escape($obj, $new_image_name) . "'";
    } else {
        echo "<script>alert('Image upload error.'); window.history.back();</script>";
        exit;
    }
}

// Password fragment (update only if provided)
$password_sql_fragment = '';
if ($password !== '') {
    // NOTE: current DB seems to store plaintext (varchar(8)). If possible migrate to password_hash later.
    $password_sql_fragment = ", password = '" . db_escape($obj, $password) . "'";
}

// Escape other inputs
$shopowner_name_e = db_escape($obj, $shopowner_name);
$licence_no_e     = db_escape($obj, $licence_no);
$email_e          = db_escape($obj, $email);
$contact_no_e     = db_escape($obj, $contact_no);
$username_e       = db_escape($obj, $username);

// Build and execute update
$update_sql = "
    UPDATE tbl_shopowner SET
      shopowner_name = '{$shopowner_name_e}',
      licence_no = '{$licence_no_e}',
      email = '{$email_e}',
      contact_no = '{$contact_no_e}',
      username = '{$username_e}'
      {$password_sql_fragment}
      {$image_sql_fragment}
    WHERE shopowner_id = '{$shopowner_id}'
";

$result = $obj->executequery($update_sql);

if ($result) {
    echo "<script>alert('Shopowner updated successfully.'); window.location='shopownerprofile.php';</script>";
    exit;
} else {
    echo "<script>alert('Failed to update shopowner.'); window.history.back();</script>";
    exit;
}
