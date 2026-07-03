<?php include_once('header.php'); ?>
<!-- <div class="main-panel"> -->
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Plan Registration</h4>
                        
                        <form class="forms-sample" action="planaction.php" method="post">
                            <div class="form-group">
                                <label for="exampleInputName1"> Plan Name</label>
                                <input type="text" class="form-control" id="planname" name="planname" placeholder="Plan Name">
                            </div>

                            <div>
                              <label class="form-label" for="customfile">Plan Amount</label>
                              <input type="number" class="form-control" id="amount" name="amount" placeholder="Plan Amount">
                            </div><br>

                            <div class="form-group">
                                <label for="exampleInputName1"> Plan Days</label>
                                <input type="text" class="form-control" id="days" name="days" placeholder="Plan Days">
                            </div><br>


                            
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