<?php 
   require_once('../../auth.php'); 
   require_once('../../config.php');
   require_once '../../new_header.php';
   include_once('../../approvalmatrixfunction.php');
   include_once('../../workflownotif.php');
?> 
<?php
    $sessionid=$_SESSION['ERP_SESS_ID'];
    $id=$_GET['id'];            
    $query = mysqli_query($con,"SELECT * FROM `fin_payment_reqst_aprv` WHERE id='".$id."'");
    $fetch = mysqli_fetch_object($query); 
    $sql = "SELECT x.*, m.fullname FROM `fin_payment_reqst_aprv` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id`";
    $result = mysqli_query($con, $sql);
    $apprvchk1 = mysqli_query($con,"SELECT GROUP_CONCAT(fullname) AS frstemp from mstr_emp where id IN($fetch->first_approver)");
    $frstapprvdata=mysqli_fetch_object($apprvchk1);
    $apprvchk2 = mysqli_query($con,"SELECT GROUP_CONCAT(fullname) AS frstemp from mstr_emp where id IN($fetch->sec_approver)");
    $secapprvdata=mysqli_fetch_object($apprvchk2);
    
    $apprvchk3 = mysqli_query($con,"SELECT GROUP_CONCAT(fullname) AS frstemp from mstr_emp where id IN($fetch->third_approver)");
    $thirdapprvdata=mysqli_fetch_object($apprvchk3);
?>
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                    <h4 class="m-1 text-center">Payment Access :</h4>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                    <div class="list_icon text-right mt-1">
                        <a href="javascript:history.back(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h5 class="fw-bolder border-bottom">Payment Access Info:-</h5>
                    <div class="form-row mt-1">
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>First Approver: </label>
                                <?php echo $frstapprvdata->frstemp; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Second Approver : </label>
                                <?php echo $secapprvdata->frstemp; ?>
                            </div>
                        </div>
                    

                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Third Approver : </label>
                                <?php echo $thirdapprvdata->frstemp; ?>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Created By :</label>
                                <?php echo ($fetch->created_by != '' && ($result = $con->query("SELECT fullname FROM mstr_emp WHERE id = '".$fetch->created_by."'")->fetch_assoc())) ? $result['fullname'] : "Not Available"; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <?php require_once('../../new_footer.php');?>

