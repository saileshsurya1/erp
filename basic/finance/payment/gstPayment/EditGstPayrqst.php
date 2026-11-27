<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');
require_once('../../../new_header.php');
?>
<?php
if (isset($_POST['uppaysbmt'])) {
    $gst_id = $_GET['id'];
    $reqbyid = $_SESSION['ERP_SESS_ID'];
    $reqby = $_SESSION['ERP_SESS_FULLNAME'];
    $empcode = mysqli_real_escape_string($con, $_POST['empcode']);
    $payreqdt = date('Y-m-d H:i:s');
    $payreqfor = mysqli_real_escape_string($con, $_POST['payreqfor']);

    $update = mysqli_query($con, "UPDATE `fin_payment_request` SET `payreqfor`='$payreqfor' WHERE `id`='$gst_id'");
    if ($update) {
        $orgnstn = mysqli_real_escape_string($con, $_POST['orgnstn']);
        $statenm = mysqli_real_escape_string($con, $_POST['statenm']);
        $prjid = mysqli_real_escape_string($con, $_POST['prjid']);
        $subprj_id = mysqli_real_escape_string($con, $_POST['subprj_id']);
        $gstin = mysqli_real_escape_string($con, $_POST['gstin']);
        $amnt = mysqli_real_escape_string($con, $_POST['amnt']);
        $fromdt = mysqli_real_escape_string($con, $_POST['fromdt']);
        $todt = mysqli_real_escape_string($con, $_POST['todt']);
        $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
        $ipaddress = $_SERVER['REMOTE_ADDR'];
        $prqry = mysqli_query($con,"SELECT id,pr_num FROM fin_all_pay_request WHERE `pay_request_id`='$gst_id'");
        $prfetch = mysqli_fetch_object($prqry);
        $gstreqnum = $prfetch->pr_num;
        $allpayid = $prfetch->id;
        $delete_supplier_allPayreq = mysqli_query($con, "DELETE FROM `fin_all_pay_request` WHERE `pay_request_id`='$gst_id'");
        $updateqry = mysqli_query($con,"UPDATE `fin_payment_request_gst` SET `orgnstn`='$orgnstn',`statenm`='$statenm',`gstin`='$gstin',`amnt`='$amnt',`fromdt`='$fromdt',`todt`='$todt',`reqmsg`='$reqmsg',`status`='1' WHERE `payreq_id`='$gst_id'");
       
        if($updateqry){
            $amt_range = 0;

            $updateaprvlqr = mysqli_query($con, "INSERT INTO `fin_all_pay_request` (`id`,`pay_request_id`, `organisation_id`, `payreq_by_id`, `is_multiple_prnum`, `pr_num`, `payreq_dt`, `request_for`, `rqst_for_form_id`,`project_id`, `sub_prj`, `payreq_amt`, `amt_range_id`, `amt_type`, `payreq_status`, `payment_status`, `current_aprvl_stage`, `status`) VALUES ('$allpayid','$gst_id', '$orgnstn', '$reqbyid', '0', '$gstreqnum', '$payreqdt', '$payreqfor', '$transport_id','$prjid', '$subprj_id', '$amnt', '$amt_range', 'Credit', '0', '0', '0', '1')");

            $last_all_pay_id = mysqli_insert_id($con);

            $msg_gst = "GST: $gstreqnum Has Been Updated Successfully.";

            $insertAprvlQry = "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`, `payreq_status`, `stat_msg_by`, `created_on`, `ipaddress`) VALUES ('$gst_id', '$last_all_pay_id', '$msg_gst', '0', 'Update and Raised', '0', '$reqbyid', '$payreqdt', '$ipaddress')";
            $insertAprvl = mysqli_query($con, $insertAprvlQry);
            
            $expnmsg_sql=  "UPDATE fin_payreq_aprvl_msg SET payreq_status ='94'  WHERE payreqid = '".$transport_id."'";
            $sql_query5 = mysqli_query($con, $expnmsg_sql);

            if ($insertAprvl) {
                //echo "1";
                /* Notification */
                $deptid = getdeptid($con, $reqbyid);
                $url = 'finance/Pending_apvl_payReq/Gst_pending_apvl/Gst_payRequest.php';
                $menuid = getMenuById($con, $url);
                $stage_no = 0;
                $status = 0;
                $employeeid = getapprover($con, $menuid, $stage_no, $status, $prjid, $subprj_id, $deptid, $amnt, $reqbyid);
                $last_id = $gst_id;
                $notificationmsg = "Payment Request for GST having Request Amount: RS $amnt Update By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
                sendWfnotification($con, $notificationmsg, $last_id, "Supplier", '', '', $employeeid, "finance/Pending_apvl_payReq/Gst_pending_apvl/Gst_payRequest.php", '');
                /* Notification */

                $msg = "Payment Request for GST Update Successfully";
                echo "<script>";
                echo "window.location.href = '../mngmypayreq.php';";
                echo "</script>";

            }
        }
    }
}
?>
<?php
if (isset($_GET['id'])) 
{
    $id = $_GET['id'];
    $fetch = mysqli_query($con, "SELECT * FROM `fin_payment_request` WHERE `id`='$id'");
    $row = mysqli_fetch_object($fetch);
}
?>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 fw-bolder text-center">Update Payment Request Details
               <span class="float-right list_icon mt-1">
                   <a onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                </span>
            </h4>
          </div>
       </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <?php if (isset($msg)) {
                                echo "<i style=color:#33D15B;>" . $msg . "</i>";
                            } ?>
                            <?php if (!isset($_GET['id'])) { ?>
                                <span style="font-size: 11px; font-weight: bolder; color: #8e7038;">*Payment Request Number Will Be
                                    Generated Automatically</span>
                            <?php } ?>
                            <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <fieldset disabled>
                                        <div class="form-group">
                                            <label for="disabledSelect">Request Date</label>
                                            <input type="text" name="payreqdt" id="payreqdt" class="form-control" value="<?php if (isset($_GET['id'])) {
                                                                                                                                echo $row->payreqdt;
                                                                                                                            } else {
                                                                                                                                echo date('Y-m-d');
                                                                                                                            } ?>" disabled>
                                        </div>
                                    </fieldset>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <fieldset disabled>
                                        <div class="form-group">
                                            <label for="reqby">Request By</label>
                                            <?php
                                            if (isset($_GET['id'])) {
                                                $empid = $row->reqbyid;
                                                $empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empid'");
                                                $fthempnm = mysqli_fetch_object($empqr);
                                            }
                                            ?>
                                            <input type="text" class="form-control" name="reqby" id="reqby" value="<?php if (isset($_GET['id'])) {
                                                                                                                        echo $fthempnm->fullname;
                                                                                                                    } else {
                                                                                                                        echo $_SESSION['ERP_SESS_FULLNAME'];
                                                                                                                    } ?>" readonly>
                                        </div>
                                    </fieldset>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <fieldset disabled>
                                        <div class="form-group">
                                            <label for="empcode">Employee Code</label>
                                            <?php
                                            $eqr = mysqli_query($con, "SELECT `emp_cre_id` FROM `hr_assign_department` WHERE `empname_id`='$_SESSION[ERP_SESS_ID]'");
                                            if (mysqli_num_rows($eqr) > 0) {
                                                $fthecd = mysqli_fetch_object($eqr);
                                            } 
                                            ?>
                                            <input type="text" class="form-control" name="empcode" id="empcode" value="<?php if (isset($_GET['id'])) {
                                                    echo $ecd = $fthecd->emp_cre_id ? $fthecd->emp_cre_id : 'NA';
                                                    } 
                                                     ?>" readonly>
                                        </div>
                                    </fieldset>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="payreqfor">Payment Request For</label>
                                        <select class="form-control" name="payreqfor" id="payreqfor">
                                            <?php
                                            if (isset($_GET['id'])) {
                                                echo "<option value='$row->payreqfor'>" . $row->payreqfor . "</option>";
                                            } else {
                                            ?>
                                                <option value="">--- Select Payment Request For ---</option>
                                                <?php
                                                // $transporter = getDtls($con, 'employees', 'fin_payment_access', 'payment', 'Transporter'); // get supplier id
                                                // $str = str_replace(' ', '', $transporter);
                                                // $array = explode(',', $str);
                                                // $supID = array_map('trim', $array);

                                                // if (in_array($_SESSION['ERP_SESS_ID'], $supID)) { ?>
                                                    <!-- <option value="Transporter">Transporter</option> -->
                                                <?php //} ?>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="col-md-12" id="errorpayreqfor" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 12px;" id="payreqformsg"></strong>
                                    </div>
                                </div>
                                <input type="hidden" id="reqbyid" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>" />
                                <input type="hidden" id="hidrid" value="<?php if (isset($_GET['id'])) {
                                                                            echo $_GET['id'];
                                                                        } ?>" readonly />
                                <div id="showForm"></div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <input type="submit" name="<?php if (isset($_GET['id'])) {
                                                                            echo "uppaysbmt";
                                                                        } else {
                                                                            echo "paysbmt";
                                                                        } ?>" id="paysbmt" value="<?php if (isset($_GET['id'])) {
                                                                                                        echo "UPDATE";
                                                                                                    } else {
                                                                                                        echo "ADD";
                                                                                                    } ?>" class="btn btn-success mr-2" style="margin-top: 15px; float: right;display:none">
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php'); ?>
<script src="<?php echo SITE_URL; ?>/basic/finance/js/finance_splr_pymnt.js"></script>
<!-- Form fetching according to the dropdown selection -->
<script>
    function showPayReqForms() {
        var trnsctyp = $("#payreqfor").val();
         if (trnsctyp == 'GST') { //-added by puja 02-08-2024 start

            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/gstPayment/gstpayreq.php",
                <?php if (isset($_GET['id'])) { ?>
                    data: {
                        prid: <?php echo $_GET['id']; ?>,
                        type: trnsctyp
                    },
                    type: 'GET',
                <?php } else { ?>
                    data: {
                        type: trnsctyp
                    },
                <?php } ?>
                success: function(response) {
                    var resp = $.trim(response);
                    $("#showForm").html(resp);
                    $("#paysbmt").css('display', 'block');
                }
            });

        } //-added by puja 02-08-2024 end

    }
</script>
<?php if (isset($_GET['id'])) { ?>
    <script type="text/javascript">
        $(document).ready(function() {
            showPayReqForms();
        });
    </script>
<?php } ?>
<!-- End of form fetching according to the dropdown selection -->