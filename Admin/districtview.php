    <?php include_once('header.php'); 
    include_once("../dboperation.php");
    $obj=new dboperation();
    $s=1;
    $sql="select * from tbl_district";
    $res=$obj->executequery($sql);   
     ?>
    <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-lg-7 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">District view</h4>
                  <!-- <p class="card-description">
                    Add class <code>.table</code>
                  </p> -->
                  <div class="table-responsive">
                   <table class="table" >
                      <thead>
                        <tr>
                          <th>Sl no</th>
                          <th>District Name </th>
                        </tr>
                      </thead>
                      <tbody>

                      <?php
                      while($display=mysqli_fetch_array($res)){
                      ?> 
                        <tr>
                          <td class="py-1"><?php echo $s++;?></td>
                          <td><?php echo $display["district_name"];?></td>
                          
                          
                          <td>
                            <a href="districtedit.php?disid=<?php echo $display["district_id"];?>" class="btn btn-primary" >Edit</a>
                          </td>
                          <td> 
                            <a href="districtdelete.php?disid=<?php echo $display["district_id"];?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to Delete?')">Delete</a>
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
          </div>
        </div>
      </div>
            <?php include_once('footer.php'); ?> 