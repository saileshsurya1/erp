<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');

date_default_timezone_set("Asia/Kolkata");

include_once('../../../corporate_sales/commonFunction.php');
include_once('../../../approvalmatrixfunction.php');
require_once '../../../new_header.php';

$sessionid = $_SESSION['ERP_SESS_ID'];
$ip_address = $_SERVER['REMOTE_ADDR'];
$deptid = getdeptid($con, $sessionid);
$created_on = date('Y-m-d H:i:s');
?>

<title>Add Position: Suryam Group</title>

<?php
if (isset($_GET['mastpositid'])) {
    $mastpositid = $_GET['mastpositid'];
    $datapositsql = mysqli_query($con, "SELECT * FROM bidder_positionmaster WHERE id = '$mastpositid'");
    $fetch = mysqli_fetch_object($datapositsql);
}
?>

<?php
if (isset($_POST['savePosition'])) {
    $positionNametxt = mysqli_real_escape_string($con, $_POST['positionNametxt']);

    $chk_sql = "SELECT * FROM bidder_positionmaster WHERE `posmast_name`='$positionNametxt'";
    $chk_qry = mysqli_query($con, $chk_sql);

    if (mysqli_num_rows($chk_qry) > 0) {
        echo '<script>alert("Position Already Exists...."); 
              location.href="master_position_add.php";</script>';
        exit;
    } else {
        $sql = "INSERT INTO bidder_positionmaster (`posmast_name`, `created_by`, `created_date`) VALUES ('$positionNametxt', '$sessionid', '$created_on')";
        $sql_qry = mysqli_query($con, $sql);

        if ($sql_qry) {
            echo '<script>alert("Position Added successfully");
                  location.href="master_position_manage.php";</script>';
        } else {
            echo '<script>alert("Position Added Unsuccessful... Try again");
                  location.href="master_position_add.php";</script>';
        }
    }
}
?>

<?php
if (isset($_POST['updatePosition'])) {
    $mastpositid = $_POST['mastpositid'];
    $positionNametxt = mysqli_real_escape_string($con, $_POST['positionNametxt']);

    $chk_sql = "SELECT * FROM bidder_positionmaster WHERE `posmast_name`='$positionNametxt' AND `id`!='$mastpositid'";
    $chk_qry = mysqli_query($con, $chk_sql);

    if (mysqli_num_rows($chk_qry) > 0) {
        echo '<script>alert("Position Already Exists...."); 
              location.href="master_position_add.php?mastpositid=' . $mastpositid . '";</script>';
        exit;
    } else {
        $upd_qry = mysqli_query($con, "UPDATE bidder_positionmaster SET `posmast_name`='$positionNametxt', `updated_by`='$sessionid' WHERE `id` = '$mastpositid'");

        if ($upd_qry) {
            echo '<script>alert("Position Updated successfully");
                  location.href="master_position_manage.php";</script>';
        } else {
            echo '<script>alert("Unsuccessful in Updating Position ...Try Again");
                  location.href="master_position_add.php";</script>';
        }
    }
}
?>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12">
                <h4 class="alert-success my-1 p-1 text-center"><?php if (isset($_GET['mastpositid'])) { echo " Edit"; } else { echo " Add"; }?> Position
                    <span class="pull-right">
                        <a href="master_position_manage.php"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                    </span>
                </h4>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <form id="positionMasterForm" action="" method="POST" autocomplete="off">
                    <div class="form-section">
                        <div class="row">
                            <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="form-group">
                                    <label class="control-label">
                                        Position Name
                                        <span class="required">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="positionName" name="positionNametxt" placeholder="Enter Position Name" required value="<?php echo isset($fetch->posmast_name) ? $fetch->posmast_name : ''; ?>">
                                </div>
                            </div>
                            <div class="col-lg-8 col-md-8 col-sm-6 col-12">
                                <div class="float-right mt-3">
                                    <a href="#" onclick="location.reload(); return false;" class="btn btn-default btn-sm">
                                        <i class="fa-solid fa-xmark"></i> Cancel
                                    </a>
                                    <input type="hidden" name="mastpositid" value="<?php echo isset($mastpositid) ? $mastpositid : ''; ?>">
                                    <button type="submit" class="btn-success btn btn-sm" id="savePosition" name="<?php if (isset($_GET['mastpositid'])) { echo "updatePosition"; } else { echo "savePosition"; } ?>" value="<?php if (isset($_GET['mastpositid'])) { echo "Update"; } else { echo "Save"; } ?>">
                                        <i class="fa-solid fa-floppy-disk"></i><?php if (isset($_GET['mastpositid'])) { echo " Update"; } else { echo " Submit"; } ?>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<?php require_once('../../../new_footer.php'); ?>

<script>
    $(function() {
        const positionCSS = `
        .form-section {
            background: #fff;
            border: 1px solid #ddd;
            margin-bottom: 15px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .04);
            padding: 6px;
        }`;

        $("<style>", {
            type: "text/css",
            text: positionCSS
        }).appendTo("head");
    });
</script>