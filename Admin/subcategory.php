<?php
include_once('header.php');

?>

<?php
include_once("../dboperation.php");
$obj=new dboperation();
$sql="select * from tbl_category";
$res = $obj->executequery($sql);

?>





<div class="main-panel">        
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-6 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Sub-category Registration</h4>
                  <p class="card-description">
                    
                  </p>
                        <form class="forms-sample" action="subcategoryaction.php" method="post" enctype="multipart/form-data">
                 
                    <div class="form-group">


                    <label>select a Category</label>

                    <select class="form-control" name="categoryid"
                    id="selcategoryid" onchange="this.form.submit()">

                    <option>--------Select Category-----------</option>
                  <?php
while($display= mysqli_fetch_array($res))
{ ?>


<option value="<?php echo $display["category_id"]?>"> <?php echo $display["category_name"]?> </option> <?php
}
?>
</select>

<br>
                      <label for="exampleInputUsername1">Sub-category name</label>
                      <input type="text" class="form-control"  name="subcategoryname" id="subcategoryname" placeholder="Sub-category name">
                    </div>
                    <div class="form-group">
                                <label for="exampleTextarea1">Description</label>
                                <textarea class="form-control" name="description" id="exampleTextarea1" rows="4"></textarea>
                            </div>
                             <div class="form-group">
                                <label for="customFile">Sub-category Image</label>
                                <input type="file" class="form-control" name="photo" id="photo" >
                            </div>
                   
                    <button type="submit"  name="submit" class="btn btn-primary mr-2">Submit</button>
                    <button class="btn btn-light">Cancel</button>



                  </form>
                </div>
              </div>
            </div>
            </div>
              
<br><br><br><br><br><br><br><br><br>



               
        <!-- content-wrapper ends -->
      <?php
      include_once('footer.php');
      ?>