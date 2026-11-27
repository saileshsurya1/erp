<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');

date_default_timezone_set("Asia/Kolkata");

include_once('../../../corporate_sales/commonFunction.php');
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
<title>Add Outcome: Suryam Group</title>
<?php
if(isset($_GET['mastocid'])){
    $mastocid = $_GET['mastocid'];
    $datapositsql = mysqli_query($con,"SELECT * FROM bidder_outcomemaster  WHERE id = '$mastocid'");
    $fetch = mysqli_fetch_object($datapositsql);
}
?>
<?php
    if(isset($_POST['saveOutcome'])){
        // print_r($_POST);
        // echo "string"; die;

        $outcomeNametxt = $_POST['outcomeNametxt'];


        $chk_sql = "SELECT * FROM bidder_outcomemaster WHERE `outcome_name`='$outcomeNametxt'";
        $chk_qry =  mysqli_query($con, $chk_sql);
        if(mysqli_num_rows($chk_qry)> 0){
            echo '<script>alert("Outcome Already Exists...."); 
              location.href="master_outcome_add.php";</script>';
            exit;
        }else{
            $sql = "INSERT INTO bidder_outcomemaster(`outcome_name`,`created_by`,`created_date`)VALUES('$outcomeNametxt','$sessionid','$created_on')";
            $sql_qry = mysqli_query($con,$sql);

            if ($sql_qry) {
                
                echo '<script>  alert("Outcome Added successfully ");
                location.href="master_outcome_manage.php" </script>';
            } else {
                echo '<script>  alert("Outcome Added Unsuccessful... Try again");
                location.href="master_outcome_add.php" </script>';
            }
        }
        
    }
?>
<?php
    if(isset($_POST['updateOutcome'])){
        $mastocid = $_POST['mastocid'];
        $outcomeNametxt = $_POST['outcomeNametxt'];
        

        $chk_sql = "SELECT * FROM bidder_outcomemaster WHERE `outcome_name`='$outcomeNametxt' AND `id`!='$mastocid'"; 
        $chk_qry =  mysqli_query($con, $chk_sql);
        if(mysqli_num_rows($chk_qry)> 0){
            echo '<script>alert("Outcome Already Exists...."); 
                location.href="master_outcome_add.php?mastocid='.$mastocid.'";</script>';
            exit;
        }else{
            $upd_qry = mysqli_query($con,"UPDATE bidder_outcomemaster SET `outcome_name`='$outcomeNametxt', `updated_by`='$sessionid' WHERE `id` = '$mastocid'");

            if ($upd_qry) {
                
                echo '<script>  alert(" Outcome Updated successfully ");
                location.href="master_outcome_manage.php" </script>';
            } else {
                echo '<script>  alert("Unsuccessful in Updating Outcome ...Try Again");
                location.href="master_outcome_add.php" </script>';
            }
        }

        
    }
?>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12">
                <h4 class="alert-success my-1 p-1 text-center"><?php if (isset($_GET['mastocid'])) { echo " Edit";} else { echo " Add";} ?> Outcome
                    <span class="pull-right">
                        <a href="master_outcome_manage.php"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                    </span>
                </h4>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <form id="outcomeMasterForm" action="" method="POST" autocomplete="off">
                    <div class="form-section">
                        <div class="row">
                            <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="form-group">
                                    <label class="control-label">
                                        Outcome Name
                                        <span class="required">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="outcomeName" name="outcomeNametxt" placeholder="Enter Outcome Name" required value="<?php echo $fetch->outcome_name;?>">
                                </div>
                            </div>
                            <div class="col-lg-8 col-md-8 col-sm-6 col-12">
                                <div class="float-right mt-3">
                                    <a href="#" onclick="location.reload(); return false;" class="btn btn-default btn-sm">
                                        <i class="fa-solid fa-xmark"></i> Cancel
                                    </a>
                                    <input type="hidden" name="mastocid" value="<?=$mastocid;?>">
                                    <button type="submit" class="btn-success btn btn-sm" id="saveOutcome" name="<?php if (isset($_GET['mastocid'])) { echo "updateOutcome"; } else { echo "saveOutcome";} ?>" value="<?php if (isset($_GET['mastocid'])) { echo "Update";} else { echo "Save";} ?>">
                                        <i class="fa-solid fa-floppy-disk"></i><?php if (isset($_GET['mastocid'])) { echo " Update";} else { echo " Submit";} ?>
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
        const outcomeCSS = `

        .form-section {
            background: #fff;
            border: 1px solid #ddd;
            margin-bottom: 15px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .04);
            padding: 6px;
        }
            
                `;

        $("<style>", {
            type: "text/css",
            text: outcomeCSS
        }).appendTo("head");

    });
</script>