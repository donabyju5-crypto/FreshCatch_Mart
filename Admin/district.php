<?php include_once('header.php'); ?>
<!-- <div class="main-panel"> -->
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">District Registration</h4>
                        
                        <form class="forms-sample" action="districtaction.php" method="post" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="exampleInputName1"> District Name</label>
                                <input type="text" class="form-control" id="exampleInputName1" name="districtname" placeholder="District Name">
                            </div>
                            
                            <button type="submit" name="submit" class="btn btn-primary mr-2">Submit</button>
                            <button class="btn btn-light">Cancel</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
<!-- </div> -->
<?php include_once('footer.php'); ?>