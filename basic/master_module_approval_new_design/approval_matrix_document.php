<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('../new_header.php'); ?>
<?php include('../approvalmatrixfunction.php'); ?>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h4 class="page-header">Process Guide</h4>
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-12">
            <!-- Body Starts Here -->
            <h3 style="text-decoration: underline; color: #ad381d;">Approval Matrix Document</h3><br>
            <ul>
                <li>After Login, We have various forms to use Approval Matrix.</br>
                    <strong>
                        <p>"Menu ⇒ Master Data ⇒ Module Approval ⇒ Approval Matrix" [For Approval Matrix Listing]</p>
                        <p><span><a href="Document/Module_Approval_Matrix_Documentation.pdf" class="btn btn-success btn-xs">Download PDF</a></span></p>
                        <?php
                         $sessid = $_SESSION['ERP_SESS_ID'];
                         $dept_id = getdeptid($con, $sessid);
                         if($dept_id == 1){
                        ?>
                        <p><span><a href="Document/Module_Approval_Matrix_Documentation.docx" class="btn btn-success btn-xs">Download Module Approval Matrix Devloper Document</a></span></p>
                        <?php 
                         } ?>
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
  require_once('../new_footer.php');
?>