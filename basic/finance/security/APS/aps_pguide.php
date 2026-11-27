<?php require_once('../../../auth.php'); ?>
<?php require_once('../../../config.php'); ?>
<?php require_once('../../../new_header.php'); 
require_once('../../../approvalmatrixfunction.php');?>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h4 class="page-header">Process Guide</h4>
        </div>
      
    </div>
    <?php 
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $dept_id = getdeptid($con,$sessionid);
    ?>
    <div class="row">
        <div class="col-lg-6">
 
            <h3 style="text-decoration: underline; color: #ad381d;">APS Processing</h3><br>
            <ul>
                <li>After Login, We have to follow the bellow path to use APS.</br>
                    <strong>
                        <p>Menu ⇒ Finance ⇒ All Security Type=> [For APS Approval Listing]</p>
                       
                            <p><span><a href="documents/APS_User_Manual.pptx" class="btn btn-success btn-xs">Download APS User Manual PPT</a></span></p>
                            <?php if($dept_id == '1'){ ?> 
                            <p><span><a href="documents/APS.pptx" class="btn btn-success btn-xs">Download APS  Approval Devloper PPT</a></span></p>
                        <?php }?>
                    </strong>
                </li>
            </ul>
          
        </div>
   

    </div>
 
</div>

<?php
  require_once('../../../new_footer.php');
?>