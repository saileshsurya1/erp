<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');

date_default_timezone_set("Asia/Kolkata");

include_once('../../../telecalling_tender/commonFunction.php');
include_once('../../../approvalmatrixfunction.php');
require_once '../../../new_header.php';
// require_once('dbFun.php'); 
// $db = new Dbfun($con);


$sessionid = $_SESSION['ERP_SESS_ID'];
$ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
$deptid = getdeptid($con, $sessionid); //- department id
$created_on = date('Y-m-d H:i:s');
// echo "ip_address-----".$ip_address; die; 

?>
<title>Add Position: Suryam Group</title>
<?php
   if(isset($_GET['mastpositid'])){
    $mastpositid = $_GET['mastpositid'];
    $datapositsql = mysqli_query($con,"SELECT * FROM bidder_positionmaster  WHERE id = '$mastpositid'");
    $fetch = mysqli_fetch_object($datapositsql);
}
?>
<?php
    if(isset($_POST['savePosition'])){
        // print_r($_POST);
        // echo "string"; die;

        $positionNametxt = $_POST['positionNametxt'];


        $chk_sql = "SELECT * FROM bidder_positionmaster WHERE `posmast_name`='$positionNametxt'";
        $chk_qry =  mysqli_query($con, $chk_sql);
        if(mysqli_num_rows($chk_qry)> 0){
            echo '<script>alert("Position Already Exists...."); 
              location.href="master_position_add.php";</script>';
            exit;
        }else{
            $sql = "INSERT INTO bidder_positionmaster(`posmast_name`,`created_by`,`created_date`)VALUES('$positionNametxt','$sessionid','$created_on')";
            $sql_qry = mysqli_query($con,$sql);

            if ($sql_qry) {
                
                echo '<script>  alert("Position Added successfully ");
                location.href="master_position_manage.php" </script>';
            } else {
                echo '<script>  alert("Position Added Unsuccessful... Try again");
                location.href="master_position_add.php" </script>';
            }
        }
        
    }
?>
<?php
    if(isset($_POST['updatePosition'])){
        $mastpositid = $_POST['mastpositid'];
        $positionNametxt = $_POST['positionNametxt'];
        

        $chk_sql = "SELECT * FROM bidder_positionmaster WHERE `posmast_name`='$positionNametxt' AND `id`!='$mastpositid'"; 
        $chk_qry =  mysqli_query($con, $chk_sql);
        if(mysqli_num_rows($chk_qry)> 0){
            echo '<script>alert("Position Already Exists...."); 
                location.href="master_position_add.php?mastpositid='.$mastpositid.'";</script>';
            exit;
        }else{
            $upd_qry = mysqli_query($con,"UPDATE bidder_positionmaster SET `posmast_name`='$positionNametxt' WHERE `id` = '$mastpositid'");

            if ($upd_qry) {
                
                echo '<script>  alert(" Position Updated successfully ");
                location.href="master_position_manage.php" </script>';
            } else {
                echo '<script>  alert("Unsuccessful in Updating Position ...Try Again");
                location.href="master_position_add.php" </script>';
            }
        }

        
    }
?>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <!-- Page Header -->
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="page-header-erp">
                    <div class="row">
                        <div class="col-sm-8">
                            <h1 class="page-title">
                                <i class="fa-regular fa-building"></i>
                                Master for Position
                            </h1>
                        </div>
                        <div class="col-sm-4 text-right">
                            <a href="master_position_manage.php">
                                <button type="button"
                                    class="btn btn-default btn-sm">
                                    <i class="fa-solid fa-arrow-left"></i>
                                    Back
                                </button>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Position Form -->
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <form id="positionMasterForm" action="" method="POST" autocomplete="off">
                    
                    <div class="form-section">
                        <div class="form-section-header">
                            <i class="fa-regular fa-building"></i> Add Position Master
                        </div>
                        <div class="form-section-body">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">

                                        <label class="control-label">
                                            Position Name
                                            <span class="required">*</span>
                                        </label>
                                        <input type="text" class="form-control" id="positionName" name="positionNametxt" placeholder="Enter Position Name" required value="<?php echo $fetch->posmast_name;?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Form Actions -->
                    <div class="form-actions">
                        <a href="master_position_manage.php" class="btn btn-default btn-sm">
                            <i class="fa-solid fa-xmark"></i> Cancel
                        </a>
                        <input type="hidden" name="mastpositid" value="<?=$mastpositid;?>">
                        <button type="submit" class="btn btn-orange btn-sm" id="savePosition" name="<?php if (isset($_GET['mastpositid'])) { echo "updatePosition"; } else { echo "savePosition";} ?>" value="<?php if (isset($_GET['mastpositid'])) { echo "Update";} else { echo "Save";} ?>">
                            <i class="fa-solid fa-floppy-disk"></i><?php if (isset($_GET['mastpositid'])) { echo " Update Position";} else { echo " Save Position";} ?>
                        </button>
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
            
                    .page-header-erp {
                        background: #fff;
                        border: 1px solid #ddd;
                        padding: 14px 18px;
                        margin: 15px 0;
                        box-shadow: 0 1px 3px rgba(0,0,0,.05);
                    }
            
                    .page-title {
                        margin: 0;
                        font-size: 20px;
                        font-weight: 600;
                        color: #263238;
                    }
            
                    .page-title i {
                        color: #e66526;
                        margin-right: 8px;
                    }
            
                    .btn-orange {
                        background: #e66526;
                        border-color: #e66526;
                        color: #fff;
                    }
            
                    .btn-orange:hover,
                    .btn-orange:focus {
                        background: #cf541b;
                        border-color: #cf541b;
                        color: #fff;
                    }
            
                    .form-section {
                        background: #fff;
                        border: 1px solid #ddd;
                        margin-bottom: 15px;
                        box-shadow: 0 1px 3px rgba(0,0,0,.04);
                    }
            
                    .form-section-header {
                        display: flex;
                        align-items: center;
                        justify-content: space-between;
                        background: #386199;
                        color: #fff;
                        padding: 11px 14px;
                        font-size: 14px;
                        font-weight: 600;
                    }
            
                    .form-section-header i {
                        color: #ffff;
                        margin-right: 7px;
                    }
            
                    .form-section-body {
                        padding: 15px;
                    }
            
                    .contact-body {
                        padding: 0;
                    }
            
                    .control-label {
                        font-size: 12px;
                        font-weight: 600;
                        color: #555;
                    }
            
                    .required {
                        color: #d32f2f;
                    }
            
                    .form-control {
                        font-size: 12px;
                        border-radius: 3px;
                        box-shadow: none;
                    }
            
                    .form-group {
                        margin-bottom: 15px;
                    }
            
                    .contact-table {
                        margin-bottom: 0;
                    }
            
                    .contact-table thead th {
                        background: #ffffff;
                        color: #181818;
                        border-color: #546e7a !important;
                        font-size: 11px;
                        padding: 8px;
                        white-space: nowrap;
                    }
            
                    .contact-table tbody td {
                        padding: 5px;
                        border-color: #ddd !important;
                        vertical-align: middle;
                    }
            
                    .contact-table .form-control {
                        height: 30px;
                        font-size: 11px;
                    }
            
                    .form-actions {
                        background: #fff;
                        border: 1px solid #ddd;
                        padding: 12px 15px;
                        text-align: right;
                        margin-bottom: 20px;
                    }
            
                    .form-actions .btn {
                        margin-left: 5px;
                    }
            
                    @media (max-width: 767px) {
            
                        .page-title {
                            font-size: 17px;
                        }
            
                        .page-header-erp .text-right {
                            text-align: left;
                            margin-top: 10px;
                        }
            
                        .form-section-header {
                            font-size: 13px;
                        }
            
                        .form-actions {
                            text-align: center;
                        }
            
                        .form-actions .btn {
                            margin: 3px;
                        }
            
                    }
            
                `;

        $("<style>", {
            type: "text/css",
            text: positionCSS
        }).appendTo("head");

    });
</script>