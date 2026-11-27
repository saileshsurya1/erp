<?php require_once('../../config.php'); ?>
<?php require_once('../../auth.php'); ?>
<?php require_once '../../new_header.php' ?>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />
<style type="text/css">
    .iti {
        position: relative;
        display: block;
    }
</style>
<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
$sessionidnm = $_SESSION['ERP_SESS_FULLNAME'];
$createdDt = date('Y-m-d H:i:s');


error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_POST['submit_tds']) && !empty($_POST['ref_id_Tds_ID'])) {
    $selected_ids = $_POST['ref_id_Tds_ID'];
    $createdBy = $sessionid;


    mysqli_begin_transaction($con);
    $error = false;

    foreach ($selected_ids as $ref_id) {
        $ref_id = mysqli_real_escape_string($con, $ref_id);
        $check = mysqli_query($con, "SELECT id FROM fin_tds_master WHERE ref_id_Tds_ID = '$ref_id' AND createdBy = '$createdBy'");
        if (mysqli_num_rows($check) == 0) {
            $insert = mysqli_query($con, "INSERT INTO fin_tds_master (ref_id_Tds_ID, createdBy, createdDt) VALUES ('$ref_id', '$createdBy', '$createdDt')");
            if (!$insert) {
                $error = true;
                break;
            }
        }
    }

    if (!$error) {
        mysqli_commit($con);
        echo "<script>
            alert('TDS Master saved successfully!');
            window.opener.location.reload();
            window.close();
        </script>";
        exit;
    } else {
        mysqli_rollback($con);
        echo "<script>alert('Error occurred while saving data.');</script>";
    }
}

?>
<title>Add New TDS Master</title>



<div id="wrapper">


    <div id="page-wrapper">

        <!-- Header -->
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success p-3 fw-bolder text-center"> TDS Master Entry <span class="float-right list_icon mt-1">
                        <a href="" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>

        <!-- Payment Request Panel -->
        <div class="row mb-3">
            <div class="panel panel-default" style="margin-bottom: 8px;">
                <div class="panel-heading bg-dark text-white py-2 px-3">
                    <h5 class="fw-bold m-0">
                        <i class="fa-duotone fa-rectangle-list fa-beat"></i> Request Details
                    </h5>
                </div>

                <div class="panel-body" style="padding:8px !important">
                    <form method="post" action="">
                        <div class="row mb-3">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6 mb-2">
                                <strong>Created By:</strong> <?php echo $sessionidnm; ?>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6 mb-2">
                                <strong>Created On:</strong> <?php echo date('d-m-Y H:i:s'); ?>
                            </div>


                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2">
                                    <label for="subTypeId"><strong>Select Sub Type(s)</strong></label>
                                    <select class="form-control select2" name="ref_id_Tds_ID[]" id="subTypeId" multiple required>
                                        <?php
                                        $qry = mysqli_query($con, "SELECT id, subtypenm FROM fin_grouping_subtype WHERE status='1' ORDER BY subtypenm ASC");
                                        while ($sub = mysqli_fetch_assoc($qry)) {
                                            echo "<option value='{$sub['id']}'>{$sub['subtypenm']}</option>";
                                        }
                                        ?>
                                    </select>
                                    <small class="text-muted" style="color:red">Hold Ctrl (Cmd on Mac) to select multiple options</small>
                                </div>
                                <div class="col-lg-9 col-md-6 col-sm-6 col-xs-12 mb-2" style="margin-top:22px ;">
                                    <button type="submit" name="submit_tds" class="btn btn-success">Save</button>
                                    <button type="button" class="btn btn-secondary" onclick="window.close();">Cancel</button>
                                </div>
                            </div>
                    </form>
                </div>

            </div>
        </div>
    </div>



</div>
</div>


<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>

<script>
  // Disable right-click
  document.addEventListener('contextmenu', function(e) {
    e.preventDefault();
  });

  // Disable F12, Ctrl+Shift+I, Ctrl+Shift+J, Ctrl+U, etc.
  document.addEventListener('keydown', function(e) {
    if (
      e.key === "F12" ||
      (e.ctrlKey && e.shiftKey && (e.key === "I" || e.key === "J")) ||
      (e.ctrlKey && e.key === "U")
    ) {
      e.preventDefault();
    }
  });

  // Extra: prevent drag/select to inspect
  document.addEventListener('dragstart', function(e) {
    e.preventDefault();
  });

  document.addEventListener('selectstart', function(e) {
    e.preventDefault();
  });
</script>
