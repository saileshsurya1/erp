<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    require_once('../../new_header.php');
    include('../../approvalmatrixfunction.php');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $dept = getdeptid($con,$sessionid);
?>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h4 class="page-header">Process Guide</h4>
        </div>
    </div>
    <div class="row">
        <h3 style="text-decoration: underline; color: #ad381d;">Finance Module System</h3><br>
        <ul>
            <li>After Login, </br>
                <strong>
                    <p>"Menu ⇒ Master Data ⇒ Finance ⇒ Manage Opening Balance ⇒ My Opening Balance" [For My Opening Balance Listing]</p>
                    <p><span><a href="manage_opening_balance_ppt.pptx" class="btn btn-success btn-xs">Download Manage Opening Balance PPT</a></span></p>
                    <?php if($dept == 1){?>
                    <p><span><a href="manage_opening_balance_approver_ppt.pptx" class="btn btn-success btn-xs">Download Manage Opening Balance Developer PPT</a></span></p>
                        <?php } ?>
                </strong>
            </li>
        </ul>
    </div>
</div>
<?php require_once('../../new_footer.php'); ?>