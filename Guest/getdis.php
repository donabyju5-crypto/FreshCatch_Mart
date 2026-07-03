<?php
if (isset($_POST["district_id"])) {
    $district_id = intval($_POST["district_id"]); // safer

    include_once("../dboperation.php");
    $obj = new dboperation();
    $sql = "SELECT * FROM tbl_location WHERE district_id = $district_id";
    $result = $obj->executequery($sql);
?>
    <option value="">----Choose Location---</option>
<?php
    while ($row = mysqli_fetch_array($result)) {
        echo "<option value='{$row['location_id']}'>{$row['location_name']}</option>";
    }
}
?>
