<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');  // Workflow Notification 
include_once('../../../approvalmatrixfunction.php'); /// dynamic approve_status
require_once('../../../new_header.php'); //-  for header
?>
<title>View Supplier Overall Credit Limit : Suryam Group</title>
<?php
$id = $_GET['id'];

$menulink_url = 'finance/Supplier_CreditLimit/Supplier_Cr_Limit/suplr_overall_apvrlist.php';
$menuid = getMenuById($con, $menulink_url); // provide menu id
$sessionid = $_SESSION['ERP_SESS_ID'];

/************fetch all data**********/
$query = mysqli_query($con, "SELECT x.`id`,x.`unique_id`,x.`suplr_id`,x.`fromdt`,x.`todt_Expdt`,x.`suplr_amount`, x.`created_on`,x.`created_by`,x.`approve_status`,x.`stage_no`, x.`mymessage`,s.`contact_person`,s.`cstmrtype`, s.`supplier_name`, s.`supplier_mail`,s.`gsttreat`,s.`sup_tin_no`, s.`supplier_pan`, s.`supplier_tan`, s.`bilattn`, s.`bilcntry`, s.`supplier_address`, s.`bilcity`, s.`suplr_pincode`, s.`bilphone`, s.`bilfax`,s.`bilstate`,s.`supplyplace`,m.`fullname` AS created_byName FROM `prj_credit_lmt_suplr` x  
        LEFT JOIN `prj_supplier` s ON x.`suplr_id` = s.`id`
        LEFT JOIN `mstr_emp` m ON x.`created_by`=m.id 
        WHERE x.`status`='1' AND x.`credit_type`='Overalllimt' AND x.id ='$id'");
$fetchp = $query->fetch_object();
$main_id = $fetchp->id;
$unique_id = $fetchp->unique_id;
$supplier_name = $fetchp->supplier_name;
$fromdt = ($fetchp->fromdt != '') ? date('d-m-Y', strtotime($fetchp->fromdt)) : '';
$todt_Expdt = ($fetchp->todt_Expdt != '') ? date('d-m-Y', strtotime($fetchp->todt_Expdt)) : '';
$suplr_amount = $fetchp->suplr_amount;
$mymessage = $fetchp->mymessage;
$created_byName = $fetchp->created_byName;
$created_by = $fetchp->created_by;
$approve_status = $fetchp->approve_status;
$stage_no = $fetchp->stage_no;
$stid = $fetchp->supplyplace;

$created_on = date('d-m-Y H:i:s A', strtotime($fetchp->created_on));
$deptid = getdeptid($con, $created_by);

$splyqr = mysqli_query($con, "SELECT `id`,`sname` FROM `prj_state` WHERE `id`='$stid'");
$fthst = mysqli_fetch_object($splyqr);


?>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 text-center">Supplier Overall Credit Limit Details
                    <span class="float-right list_icon mt-1">
                        <a href="#" onclick="javascript:location.href = document.referrer; return false;"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>

        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h5 class="fw-bolder border-bottom" style="color: #148c98;">Details</h5>
            <div class="row">
                <div class="col-lg-3">
                        <label for="serial">Supplier Name:</label>
                        <?php echo $supplier_name; ?>
                </div>
                <div class="col-lg-3">
                        <label for="serial">From Date:</label>
                        <?php echo $fromdt; ?>
                </div>
                <div class="col-lg-3">
                        <label for="serial">To Date (Expiry Date):</label>
                        <?php echo $todt_Expdt; ?>
                </div>
                <div class="col-lg-3">
                        <label for="serial">Amount:</label>
                        <?php echo $suplr_amount; ?>
                </div>
                <div class="col-lg-3">
                        <label for="serial">Created Date:</label>
                        <?php echo $created_on; ?>
                </div>
                <div class="col-lg-3">
                        <label for="serial">Created By:</label>
                        <?php echo $created_byName; ?>
                </div>
                <div class="col-lg-3">
                    <label>GST Treatment: </label>
                    <?php echo $fetchp->gsttreat; ?>
                </div>
                <div class="col-lg-3">
                    <label>GSTIN / UIN: </label>
                    <?php echo $fetchp->sup_tin_no; ?>
                </div>
                <div class="col-lg-3">
                    <label>PAN: </label>
                    <?php echo $fetchp->supplier_pan; ?>
                </div>
                <div class="col-lg-3">
                    <label>TAN: </label>
                    <?php echo $fetchp->supplier_tan; ?>
                </div>
                <div class="col-lg-3">
                    <label>Customer Type: </label>
                    <?php echo $fetchp->cstmrtype; ?>
                </div>
                <div class="col-lg-3">
                    <label>Primary Contact Name: </label>
                    <?php echo $fetchp->contact_person; ?>
                </div>
                <div class="col-lg-3">
                    <label>Company Name: </label>
                    <?php echo $fetchp->supplier_name; ?>
                </div>
                <div class="col-lg-3">
                    <label>Customer Email ID: </label>
                    <?php echo $fetchp->supplier_mail; ?>
                </div>
                <div class="col-lg-4">
                    <label for="serial">Message:</label>
                    <?php echo $mymessage; ?>
                </div>

            </div>
        </div>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h5 class="fw-bolder border-bottom" style="color: #148c98;">ADDRESS</h5>
            <div class="row">
                <div class="col-lg-3">
                    <label>Attention: </label>
                    <?php echo $fetchp->bilattn; ?>
                </div>
                <div class="col-lg-3">
                    <label>Country: </label>
                    <?php echo $fetchp->bilcntry; ?>
                </div>
                <div class="col-lg-3">
                    <label>Address: </label>
                    <?php echo $fetchp->supplier_address; ?>
                </div>
                <div class="col-lg-3">
                    <label>City: </label>
                    <?php echo $fetchp->bilcity; ?>
                </div>
                <div class="col-lg-3">
                    <label>State: </label>
                    <?php echo $fthst->sname; ?>

                </div>
                <div class="col-lg-3">
                    <label>Zip Code: </label>
                    <?php echo $fetchp->suplr_pincode; ?>
                </div>
                <div class="col-lg-3">
                    <label>Phone: </label>
                    <?php echo $fetchp->bilphone; ?>
                </div>
                <div class="col-lg-3">
                    <label>Fax: </label>
                    <?php echo $fetchp->bilfax; ?>
                </div>
            </div>
        </div>
        <!-- Approval Section start  -->
        <?php
        //- status with
        $histrytable = "prj_credit_lmt_suplr_approve"; //- history table 
        $history_fornid = "prjm_id";
        $main_id = 'id'; // - main table id
        $histry_apvlid = "approve_by"; //= history table approval by id
        $histry_act_status = 'status'; //= history table where approval status store
        $histry_remrk = "remark"; //history table 
        $stagenocol = "apvl_stage"; //- history table stage no

        $request_amount = '';
        $project_id = '';
        $subprj_id = '';
        $approver_dtls = checkbutton($con, $menuid, $stage_no, $approve_status, $project_id, $subprj_id, $deptid, $request_amount, $histrytable, $history_fornid, $main_id, $histry_apvlid, $histry_act_status, $created_by);
        $approver = explode(",", $approver_dtls);
        //print_r($approver);
        $cntapprvrs = count($approver);
        if ($approve_status == 1) {
            $appr_code = "post";
        } else {
            $appr_code = "during";
        }

        $qry = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name");

        $tab_query = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout ORDER BY layout.id ASC LIMIT 1");
        ?>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="loading">
                <div class="panel panel-default">
                    <?php if (in_array($sessionid, $approver) && ($approve_status == 0 || $approve_status == 2 || $approve_status == 4)) { ?>
                        <div class="panel-heading clearfix p-1 bg-dark">
                            <div class="pull-left">
                                <div class="nav nav-pills">
                                    <?php
                                    while ($fetch = mysqli_fetch_array($qry)) {
                                        if ($approve_status != 4 && $fetch['name'] != "Release") {

                                    ?>
                                            <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                                data-toggle="tab" aria-expanded="false"
                                                style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                        <?php } else if ($fetch['name'] == "Release" && $approve_status == 4) { ?>
                                            <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                                data-toggle="tab" aria-expanded="false"
                                                style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                    <?php
                                        }
                                    }
                                    ?>

                                </div>
                            </div>
                        </div>
                        <div class="panel-body p-1">
                            <div class="tab-content p-0">
                                <?php
                                $qry2 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name");
                                while ($fetch1 = mysqli_fetch_array($qry2)) {

                                ?>
                                    <div class="tab-pane fade <?php if ($act_rels != '') {
                                                                    echo $act_rels;
                                                                } else {
                                                                    $act_rels == '';
                                                                } ?>"
                                        id="tab_<?php echo $fetch1['name']; ?>">
                                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data"
                                            id="submit<?php echo $fetch1['name']; ?>Form">
                                            <div class="row">
                                                <?php if ($fetch1['name'] == "Hold") { ?>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                        <div class="form-group">
                                                            <label>Hold Days</label>
                                                            <input type="number" class="form-control" name="hold_days"
                                                                id="hold_days">
                                                            <div class="error-message" id="hold_days_error"
                                                                style="color: red; display: none;">Please enter a valid number
                                                                of days.</div>
                                                        </div>
                                                    </div>
                                                <?php }
                                                if ($fetch['name'] != "Release") {

                                                    $act_rels = "";
                                                }
                                                ?>
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <label for="cancel_rf">
                                                                <h5 class="fw-bolder m-0"><?php echo $fetch1['name']; ?>
                                                                    Reason</h5>
                                                            </label>

                                                            <textarea class="form-control"
                                                                name="<?php echo $fetch1['name']; ?>"
                                                                id="<?php echo $fetch1['name']; ?>" rows="3"
                                                                style="resize: none;" required=""
                                                                placeholder="Mention briefly why you want to <?php echo $fetch1['name']; ?> it"></textarea>
                                                            <div class="error-message"
                                                                id="<?php echo $fetch1['name']; ?>_error"
                                                                style="color: red; display: none;">Please enter a message.
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" value="<?php echo $_GET['id']; ?>" name="main_id"
                                                        id="main_id">
                                                    <input type="hidden" name="menuid" value="<?= $menuid; ?>"
                                                        id="menuid">
                                                    <input type="hidden" name="apval_status" value="<?= $approve_status; ?>"
                                                        id="apval_status">
                                                    <input type="hidden" name="creator" value="<?= $created_by; ?>"
                                                        id="creator">
                                                    <input type="hidden" name="stage_no" value="<?= $stage_no; ?>"
                                                        id="stage_no">

                                                    <?php while ($fetch_button = mysqli_fetch_array($tab_query)) {
                                                        $button_active = $fetch_button['name'];
                                                    } ?>
                                                    <input type="hidden" name="dynamic_button"
                                                        value="<?= $button_active; ?>" id="dynamic_button">
                                                    <button type="button" name="<?php echo $fetch1['name']; ?>_Submit"
                                                        id="<?php echo $fetch1['name']; ?>_Submit" value="Submit"
                                                        class="btn mr-2 mt-4" style="background-color: <?php echo $fetch1['color']; ?>;color:white"
                                                        onclick="tab_submit('<?php echo $fetch1['name']; ?>')">Submit
                                                    </button>

                                                </div>
                                            </div>
                                        </form>
                                    </div>

                                <?php
                                }
                                ?>
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                </div>
            </div>
        </div>
        <!-- Approval Section end  -->
        <!--action history start--->
        <?php
        $resultapp = mysqli_query($con, "SELECT x.*,m.`fullname` FROM `prj_credit_lmt_suplr_approve` x LEFT JOIN `mstr_emp` m ON x.`approve_by`= m.`id` WHERE x.`prjm_id` ='$id' ORDER BY `id` DESC");
        if ($resultapp->num_rows > 0) {
        ?>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                        <div class="panel-heading bg-dark">
                            <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved Trail:-</h5>
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body scrollable-msg">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr class="bg-success" id="disp1">
                                            <th style="width: 73px;">Sl.NO</th>
                                            <th>Status</th>
                                            <th>Action By</th>
                                            <th>IP Address</th>
                                            <th>Date Time</th>
                                            <th>Message</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php

                                        $a = 0;
                                        while ($ftchappv = $resultapp->fetch_object()) {
                                            $a++;
                                            $emp_name =  $ftchappv->fullname;
                                            $stats = $ftchappv->status;
                                            $remark = $ftchappv->remark;
                                            $ip_address = $ftchappv->ip_address;
                                            $message_all = $ftchappv->dtlmsg;
                                            if ($remark != '') {
                                                $remark_stat = $remark;
                                            } else {
                                                //status ==0 Raised,status ==2 Approved,status ==3 Recheck,status ==1 Passed,status ==4 Rejected
                                                if ($ftchappv->status == '0') {
                                                    $remark_stat = "<b style='color:orange;'>Raised</b>";
                                                }
                                                if ($ftchappv->status == '2') {
                                                    $remark_stat = "<b style='color:green;'>Approve</b>";
                                                }
                                                if ($ftchappv->status == '3') {
                                                    $remark_stat = "<b style='color:red;'>Recheck</b>";
                                                }
                                                if ($ftchappv->status == '1') {
                                                    $remark_stat = "<b style='color:blue;'>Passed</b>";
                                                }
                                                if ($ftchappv->status == '4') {
                                                    $remark_stat = "<b style='color:red;'>Rejected</b>";
                                                }
                                            }
                                        ?>
                                            <tr>
                                                <td><?php echo $a; ?></td>
                                                <td><b><i><?php echo $remark_stat; ?></i></b></td>
                                                <td><?php echo $emp_name; ?></td>
                                                <td><?php echo $ip_address; ?></td>
                                                <td><?php echo date('d-m-Y h:i:s A', strtotime($ftchappv->approve_date)); ?></td>
                                                <td><?php echo $message_all; ?></td>
                                            </tr>
                                        <?php
                                        }
                                        ?>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php
        }
        ?>
        <!--action history end --->
    </section>
</div>
<!-- /#page-wrapper -->
<script>
    function tab_submit(tab_name) {
        var msg = $('#' + tab_name).val();
        var errorDiv = $('#' + tab_name + '_error');
        var rejform = $('#submit' + tab_name + 'Form');

        if (tab_name == "Hold") {
            var holdDays = $('#hold_days').val();

            if (holdDays === '' || isNaN(holdDays) || parseInt(holdDays) <=
                0) {
                $('#hold_days').css("border", "2px solid #ec1313");
                $('#hold_days').focus();
                $('#hold_days_error').text(
                    "Please enter a valid number of days.").show();
                return false;
            }
        }

        if (msg == '') {
            $('#' + tab_name).css("border",
                "2px solid #ec1313");
            $('#' + tab_name).focus();
            errorDiv.text("Please enter a message.").show();
            return false;
        }

        $.ajax({
            url: "suplr_overall_Aproval_ajax.php",
            data: rejform.serialize() +
                "&action=" + tab_name,
            type: 'POST',
            beforeSend: function() {
                $('#loading').html(
                    '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                );
            },
            success: function(data) {
                if (data == 1) {
                    swal({
                        title: 'Supplier Overall Credit Limit ' + tab_name,
                        text: 'Successfully ' + tab_name + '!',
                        type: 'success',
                        confirmButtonColor: '#5bc0de'
                    }, function() {
                        //window.history.back();
                        <?php
                        if (isset($_GET['types']) && $_GET['types'] == 'pending') {
                            echo 'window.location.href="../../../approvals/pendingapprovals.php";';
                        } else {
                            echo 'window.location.href="suplr_overall_apvrlist.php";';
                        }
                        ?>
                    });
                } else {
                    setTimeout(function() {
                        swal({
                            icon: "error",
                            title: "Oops...",
                            text: "Something went wrong!",
                        }, function() {
                            location.reload(); // this is your location reload.
                        });
                    }, 800000);

                }
            }
        });


    }
</script>
<?php require_once('../../../new_footer.php'); ?>