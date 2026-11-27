<?php
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php'); /// dynamic approve_status
    require_once('../../../new_header.php'); //-  for header
?>
<title>View Tender Score </title>
<?php
    
    $id = $_GET['id'];
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $test = "SELECT x.id,x.tender_score,x.created_by,x.created_on FROM mstr_tender_scoring x WHERE x.id = '$id'"; 
    $result = mysqli_query($con, $test);
    $fetch = mysqli_fetch_object($result);
    $main_id = $fetch->id;
    $tender_score = $fetch->tender_score;
    $created_by = $fetch->created_by;
    $created_bynm = getAllemployeedetails($con, $created_by);
    $created_on = date('d-m-Y H:i:s ', strtotime($fetch->created_on));
?>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-2 text-center">View Tender Score Details
                    <span class="pull-right">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF" onclick="download_excelpdf(1,<?= $id ?>);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excelpdf(2,<?= $id ?>)" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a href="#" onclick="javascript:location.href = document.referrer; return false;"><i class="fa-solid fa-square-left fa-lg"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <legend style="color: #5bc0de; ">
                    <h5><b>Tender Score Info :</b></h5>
                </legend>
                <div class="col-lg-4">
                    <div class="form-group">
                        <label><strong>Tender Score:</strong></label>
                        <?php echo $tender_score; ?>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="form-group">
                        <label><strong>Created By :</strong></label>
                        <?php echo $created_bynm; ?>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="form-group">
                        <label><strong>Created On :</strong></label>
                        <?php echo $created_on; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script>
    function download_excelpdf(option) {
        if (option == 1) {
            var tend_score = "<?= $id; ?>";
            window.location.replace("view_tend_score_pdf.php?tend_score=" + tend_score);
        }
        if (option == 2) {
            var tend_score = "<?= $id; ?>";
            window.location.replace("view_tend_score_excel.php?tend_score=" + tend_score);
        }
    }
</script>