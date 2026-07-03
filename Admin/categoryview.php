    <?php include_once('header.php'); 
    include_once("../dboperation.php");
    $obj=new dboperation();
    $s=1;
    $sql="select * from tbl_category";
    $res=$obj->executequery($sql);   
     ?>
    <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Category View</h4>
                  <!-- <p class="card-description">
                    Add class <code>.table</code>
                  </p> -->
                  <div class="table-responsive">
                   <table class="table" >
                      <thead>
                        <tr>
                          <th>Sl no</th>
                          <th>Category Name </th>
                          <th>Description</th>
                          <th>images</th>
                          <th>Action</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>

                      <?php
                      while($display=mysqli_fetch_array($res)){
                      ?> 
                        <tr>
                          <td class="py-1"><?php echo $s++;?></td>
                          <td><?php echo $display["category_name"];?></td>
                          <td><?php echo $display["description"];?></td>
                        <td><img src="../uploads/<?php echo $display['category_image']; ?>" alt="image" style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;"></td>

                          <td>
                            <a href="categoryedit.php?catid=<?php echo $display["category_id"];?>" class="btn btn-primary" >Edit</a>
                          </td>
                          <td> 
                            <a href="categorydelete.php?catid=<?php echo $display["category_id"];?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to Delete?')">Delete</a>
                          </td>
                        </tr>
                        <?php
                         }
                        ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
            <?php include_once('footer.php'); ?> 