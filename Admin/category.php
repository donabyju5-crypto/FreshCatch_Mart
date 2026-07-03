<?php include_once('header.php'); ?>
<!-- <div class="main-panel"> -->
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Category Registration</h4>
                        
                        <form class="forms-sample" action="categoryaction.php" method="post" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="exampleInputName1"> Category Name</label>
                                <input type="text" class="form-control" id="exampleInputName1" name="categoryname" placeholder="Category Name">
                            </div>
                            <div class="form-group">
                                <label for="exampleTextarea1">Description</label>
                                <textarea class="form-control" name="description" id="exampleTextarea1" rows="4"></textarea>
                            </div>
                             <div class="form-group">
                                <label for="customFile">Category Image</label>
                                <input type="file" class="form-control" name="photo" id="photo" >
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