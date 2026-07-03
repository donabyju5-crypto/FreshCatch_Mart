<?php
include_once("../dboperation.php");
$obj = new dboperation();

if (isset($_POST['submit'])) {
    $id = intval($_POST['location_id']);   // ✅ match hidden input field
    $location_name = trim($_POST['location_name']); // ✅ match text input field

    if ($location_name != '') {
        // 🔹 Update query
        $sql = "UPDATE tbl_location 
                SET location_name = '$location_name' 
                WHERE location_id = '$id'";
        $result = $obj->executequery($sql);

        if ($result) {
            echo "<script>
                alert('Location updated successfully!');
                window.location='location_view.php';
            </script>";
        } else {
            echo "<script>
                alert('Update failed!');
                window.location='location_view.php';
            </script>";
        }
    } else {
        echo "<script>
            alert('Location name cannot be empty!');
            window.location='locationedit.php?lid=$id';
        </script>";
    }
}
?>
