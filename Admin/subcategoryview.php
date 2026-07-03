


<?php
  include("header.php");
  ?>
	<script src="../jquery-3.6.0.min.js"></script>
	<script>
		$(document).ready(function() {
            //alert("a")
			$("#categoryid").change(function() {
               // alert("a")
				var category_id = $(this).val();

                // alert(district_id)

                
				$.ajax({
					url: "getsubcategory.php",
					method: "POST",
					data: { categoryid: category_id },
					success: function(response) 
                    {
						$("#subcategory").html(response);
					},
					error: function() 
                    {
						$("#subcategory").html("Error occurred while getting sub-category!");
					}
				});
			});
		});
	</script>






</head>
<body>
   
        <?php
        include_once("../dboperation.php");
        $sql="select * from tbl_category";
        $obj=new dboperation();
        $result=$obj->executequery($sql);
        ?>


<div class="col-md-6 grid-margin stretch-card">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title">Sub-category View</h4>
      <p class="card-description">Select a Category to view Sub-category's</p>
     
        <div class="form-group">
          <label>Select a Category</label>
          <select class="form-control" name="categoryid" id="categoryid" onchange="this.form.submit()">
            <option value="">--------Select Category-----------</option>
            <?php
            while ($r = mysqli_fetch_array($result)) 
            { ?>
              <option value="<?php echo $r["category_id"]; ?>">
                <?php echo $r["category_name"]; ?>
              </option>
            <?php } ?>


          </select>
        </div>
      
   

  <table class="table table-striped">
    <thead>
      <tr>
        <th>Sl.No</th>
        <th>Sub-category Name</th>
        <th>Description</th>
        <th>Sub-category Image</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody id="subcategory">
     
      
     
    </tbody>
  </table>




  </div>
  
  </div>
  
</body>

</html>


