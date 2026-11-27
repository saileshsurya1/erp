<?php 
require_once('../../auth.php'); 
require_once('../../config.php');
require_once('../../approvalmatrixfunction.php');
require_once('../../new_header.php'); 
?>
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
        <div class="col-lg-12">
            <!-- Body Starts Here -->
            <h3 style="text-decoration: underline; color: #ad381d;">Loan Limit Sanction</h3><br>
            <ul>
                <li>After Login, We have various forms to use for Loan Details.</br>
                    <strong>
                        <p>"Menu ⇒ Finance ⇒ Loan Details ⇒ Limit Sanction" [For Limit Sanction Listing]</p>
                        <p><span><a href="user_dev_attachment/loan_limit_sanction.pptx" class="btn btn-success btn-xs">Download Limit Sanction PPT</a></span></p>
                        <?php if($dept_id == '1'){ ?><p><span><a href="user_dev_attachment/loan_limit_sanction_devloper.pptx" class="btn btn-success btn-xs">Download Limit Sanction Devloper PPT</a></span></p> <?php }?>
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