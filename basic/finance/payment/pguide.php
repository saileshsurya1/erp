<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); 
require_once('../../approvalmatrixfunction.php');
?>
<?php require_once('../../new_header.php'); ?>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h4 class="page-header">Process Guide</h4>
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->
<?php 
$sessionid = $_SESSION['ERP_SESS_ID'];
$dept_id = getdeptid($con,$sessionid);
?>
    <div class="row">
        <div class="col-lg-6">
            <!-- Body Starts Here -->
            <h3 style="text-decoration: underline; color: #ad381d;">Payment</h3><br>
            <ul>
                <li>After Login, We have various forms to use for Payment.</br>
                    <strong>
                        <?php if($dept_id == '1'){ ?><p><span><a href="<?php echo SITE_URL; ?>/basic/finance/payment/document/payment_asignment.xlsx" class="btn btn-success btn-xs">Download Excel For Payment</a></span></p> <?php }?>
                    </strong>
                </li>
            </ul>
            <!-- //Body Ends Here -->
        </div>
    </div>
    <!-- /.row -->
</div>
<!-- /#page-wrapper -->
<?php
  require_once('../../new_footer.php');
?>