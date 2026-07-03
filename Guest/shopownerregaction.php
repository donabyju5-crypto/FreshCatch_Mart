<?php
include_once("../dboperation.php");
$obj = new dboperation();

if (isset($_POST['submit'])) {

    // Collect form data safely
    $n   = $_POST['name'];
    $c   = $_POST['cont'];
    $e   = $_POST['email'];
    $l   = $_POST['licence'];
    $lid = $_POST['location_id'];
    $u   = $_POST['username'];
    $p   = $_POST['password'];

    // Handle shop image upload
    $si = $_FILES['shopimage']['name'];
    $tmp = $_FILES['shopimage']['tmp_name'];

    if (!empty($si)) {
        move_uploaded_file($tmp, "../uploads/" . $si);
    } else {
        $si = "default.jpg"; // fallback if no image
    }

    $status  = "registered";
    $planid  = "NULL"; // default for plan (if needed later)
    $regdate = date('Y-m-d');

    // Check if licence already exists
    $sql = "SELECT * FROM tbl_shopowner WHERE licence_no = '$l'";
    $res = $obj->executequery($sql);
    $rows = mysqli_num_rows($res);

    if ($rows > 0) {
        echo "<script>
                alert('Shopowner already exists with this licence number!');
                window.location='shopownerreg.php';
              </script>";
    } else {
        // Insert new shopowner
        $sql = "INSERT INTO tbl_shopowner 
                (shopowner_name, location_id, licence_no, shop_image, contact_no, email, registration_date, username, password, status)
                VALUES
                ('$n', '$lid', '$l', '$si', '$c', '$e', '$regdate', '$u', '$p', '$status')";
        
        $result = $obj->executequery($sql);

        if ($result) {
            // Get the last inserted shopowner ID
            $shopownerid = mysqli_insert_id($obj->con);

            echo "<script>
                    alert('Registration successful!');
                    window.location='viewplan.php?shopowner_id=$shopownerid';
                  </script>";
        } else {
            echo "<script>
                    alert('Registration failed! Please try again.');
                    window.location='shopownerreg.php';
                  </script>";
        }
    }
}
?>
