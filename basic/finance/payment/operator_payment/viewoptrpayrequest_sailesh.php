<?php
require_once('../../../auth.php');
require_once('../../../config.php');
setlocale(LC_MONETARY, 'en_IN');
$history = "-1";
include('../../../approvalmatrixfunction.php');
include('../../../workflownotif.php');
require_once '../../../new_header.php';
include "clsOperatorPayment.php";
$objOptrPayment = new clsOperatorPayment($con);

?>

<!-- Payable Amount Calculation -->
<script type="text/javascript">
    function calc() {
        var ttl_tds = 0;
        var fnl_payamt = 0;

        var subprj_val = $("#spval").val();
        var reqamt = $("#reqamt").val();
        var tds_cent = $("#tds_cent").val();

        ttl_tds = ((reqamt * tds_cent) / 100).toFixed(2);
        fnl_payamt = (reqamt - ttl_tds).toFixed(2);

        if (parseInt(fnl_payamt) > parseInt(reqamt)) {
            alert('Enter Valid TDS Deduction Percentage');
            $("#tds_cent").val('');
            $("#tds_val").val('');
            $("#payable_amt").val('');
        } else {
            $("#tds_val").val(ttl_tds);
            $("#payable_amt").val(fnl_payamt);
        }
    }
</script>
<!-- End of Payable Amount Calculation -->
<title>Operator Payment : Suryam Group</title>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
            <h4 class="alert-success fw-bolder p-3 text-center" style="text-transform: uppercase;">View Operator Payment
                Request Details
                <span class="float-right list_icon mt-1">
                    <a href="javascript:history.go(-1)"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                </span>
            </h4>
        </div>
    </div>
    <?php
    $type = $_GET['type'];
    if (isset($_GET['id'])) {
        $prid = $_GET['id'];

        $getpr = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payment_request` x, `mstr_emp` y WHERE x.`reqbyid`=y.`id` AND x.`status`='1' AND x.`id`='$prid'");
        $fthpr = mysqli_fetch_object($getpr);

        $getDetails = mysqli_query($con, "SELECT * FROM fin_all_pay_request WHERE pay_request_id='$prid' AND request_for='Operator'");
        $arrData = mysqli_fetch_object($getDetails);

        $get_opt_Details = mysqli_query($con, "SELECT * FROM prj_optr_payrqst WHERE pay_request_id='$prid' AND rqstfor='Operator'");
        $arr_optr_Data = mysqli_fetch_object($get_opt_Details);
    }
    ?>
    <div class="row">
        <?php if (isset($msg)) {
            echo "<i style=color:#33D15B;>" . "<strong>" . $msg . "</strong>" . "</i>";
        } ?>
        <br>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h5 class="fw-bolder border-bottom">Basic:</h5>

                <div class="row col-md-12">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Request Date: </label> <?php echo $fthpr->payreqdt; ?>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Request By: </label> <?php echo $fthpr->fullname; ?>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Employee Code of Request By: </label> <?php echo $fthpr->empcode; ?>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Payment Request For: </label> <?php echo $fthpr->payreqfor; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Created On: </label>
                            <?php
                            $creat_on = $fthpr->created_on;
                            $con_datefomat = getdateformat($con); //D-M-Y
                            $cons_dt = date($con_datefomat, strtotime($creat_on));
                            $your_array = explode(" ", $created_on);
                            $newaprvlTime = date('h:i A', strtotime($creat_on));
                            ?>
                            <?php echo $cons_dt . " " . $newaprvlTime; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h5 class="fw-bolder border-bottom">Operator Payment Request Details:</h5>

                <div class="col-lg-12">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Organisation Name : </label>
                            <?php
                            if ($arrData->organisation_id == '0' || $arrData->organisation_id == 'NULl') {
                            } else {
                            }
                            if ($arrData->organisation_id == '0' || $arrData->organisation_id == '') {
                                $organisation = mysqli_query($con, "SELECT ptype_org FROM `prj_project` WHERE id ='" . $arr_optr_Data->projectid . "'");
                                $organisadt = mysqli_fetch_object($organisation);
                                $organisation_id = $organisadt->ptype_org;
                            } else {
                                $organisation_id = $arrData->organisation_id;
                            }
                            $organisationss = mysqli_query($con, "SELECT organisation FROM `prj_organisation` WHERE id ='" . $organisation_id . "'");
                            $organisadts = mysqli_fetch_object($organisationss);
                            echo $organisadts->organisation;
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Project Name : </label>
                            <?php
                            $prjqry = mysqli_query($con, "SELECT pname FROM `prj_project` WHERE id ='$arr_optr_Data->projectid'");
                            $fthtrns = mysqli_fetch_object($prjqry);
                            echo $prjname = $fthtrns->pname;
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Sub Project Name : </label>
                            <?php
                            $prjqry = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE id ='$arrData->sub_prj'");
                            $fthtrns = mysqli_fetch_object($prjqry);
                            echo $prjname = $fthtrns->spname;
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>State Name : </label>
                            <?php
                            $sql1 = "SELECT sname FROM  prj_state
                              WHERE id='$arr_optr_Data->states_id'";
                            $result1 = mysqli_query($con, $sql1);
                            $fthtrns = mysqli_fetch_object($result1);
                            if ($fthtrns != '' && $fthtrns != 0) {
                                echo $fthtrns->sname;
                            } else {
                                echo "Not Available.";
                            }
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>District Name : </label>
                            <?php
                            $sql2 = "SELECT distname FROM  prj_district
                              WHERE id='$arr_optr_Data->districts_id'";
                            $result2 = mysqli_query($con, $sql2);
                            $fthtrns = mysqli_fetch_object($result2);
                            if ($fthtrns != '' && $fthtrns != '0') {
                                echo $fthtrns->distname;
                            } else {
                                echo "Not Available.";
                            }
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Block Name : </label>
                            <?php
                            $sql3 = "SELECT blockname FROM  prj_block
                              WHERE id='$arr_optr_Data->blocks_id'";
                            $result3 = mysqli_query($con, $sql3);
                            $fthtrns = mysqli_fetch_object($result3);
                            if ($fthtrns != '' && $fthtrns != 0) {
                                echo $fthtrns->blockname;
                            } else {
                                echo "Not Available.";
                            }
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>GP Name : </label>
                            <?php
                            $sql4 = "SELECT gpname FROM  prj_gpanchayat
                              WHERE id='$arr_optr_Data->grmps_id'";
                            $result4 = mysqli_query($con, $sql4);
                            $fthtrns = mysqli_fetch_object($result4);
                            if ($fthtrns != '' && $fthtrns != 0) {
                                echo $fthtrns->gpname;
                            } else {
                                echo "Not Available.";
                            }
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Total Operator's Amount : </label>
                            <?php echo $prjname = $arrData->payreq_amt; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Operator's Message : </label>
                            <?php echo $arr_optr_Data->optr_msg; ?>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="well well-sm" data-toggle="collapse" data-target="#paymentdiv">
                            <span style="color:#0000FF; text-decoration:none; cursor:pointer; font-size:12px">
                                <i class="fa fa-eye" aria-hidden="true"></i> Operators Payment Request Details
                            </span>
                        </div>
                    </div>
                </div>

                <div id="paymentdiv" class="col-lg-12 collapse">
                    <div class="table-responsive" style="overflow-y:scroll; height:200px;">
                        <table class="table table-bordered table-condensed table-striped">
                            <?php
                            if (isset($_GET['id'])) {
                                $pay_req_id = $_GET['id'];
                                $sql = mysqli_query($con, "SELECT * FROM `prj_optr_payrqst` WHERE `pay_request_id`='$pay_req_id'");
                                $numrows = mysqli_num_rows($sql);
                                if ($numrows > 0) {
                                    $i = 1;
                                    $TotalAmount = 0;

                                    echo '<thead>
                      <tr class="bg-info">
                        <th>Sl No</th>
                        <th>Operator Name</th>
                        <th>Registration No</th>
                        <th>Request No</th>
                        <th>Account No</th>
                        <th>IFSC</th>
                        <th>No. of Month</th>
                        <th>Amount</th>
                        <th>Total</th>
                      </tr>
                    </thead>';
                                    echo "<tbody>";
                                    while ($data = mysqli_fetch_object($sql)) {
                                        $optrname = $objOptrPayment->fetchOperatorNameById($data->operatorid);
                                        $optrifsc = $objOptrPayment->BankIFSCByOptrId($data->operatorid);
                                        echo "<tr>
                              <td>$i</td>
                              <td>$optrname</td>
                              <td>$data->operatorid</td>
                              <td>$data->rqstno</td>
                              <td>$data->optr_acntno</td>
                              <td>$optrifsc</td>
                              <td>$data->noofmonth</td>
                              <td>$data->optramount</td>
                              <td>$data->totalamnt</td>
                            </tr>";
                                        $i++;
                                        $TotalAmount = $TotalAmount + $data->totalamnt;
                                        $TotalAmount = sprintf('%.2f', $TotalAmount);
                                    }
                                    echo "<tr>
                          <td colspan='7'></td>
                          <td class='text-primary'> <b>Total (Rs.)</b></td>
                          <td class='text-primary'> <b>$TotalAmount</b></td>
                        </tr>";
                                    echo "</tbody>";
                                } else {
                                    echo "<tbody><tr><td colspan='9' class='text-danger text-center'> No Record Found </td></tr></tbody>";
                                }
                            } ?>
                        </table>
                    </div>
                </div>
            </div>
            <hr />

            <!------- dynamic btn and approval start------------>
            <?php
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $menuurl = 'finance/Pending_apvl_payReq/Operator_payRequest.php';
            $menuid = getMenuById($con, $menuurl);
            $total_aprv_stage = getTotalapprovalstage($con, $menuid);
            $optr_docs = mysqli_query($con, "SELECT `current_aprvl_stage`,`payreq_status`,`payreq_by_id`,`payreq_amt` FROM fin_all_pay_request WHERE  pay_request_id = '$prid' ");
            $optr_data = mysqli_fetch_object($optr_docs);
            $stage_no =  $optr_data->current_aprvl_stage;
            $created_by = $optr_data->payreq_by_id;
            $apval_status = $optr_data->payreq_status;
            $gettable = 'fin_payreq_aprvl_msg';
            $colfield1 = 'allpayreqid';
            $colfield2 = 'stat_msg_by';
            $colfield3 = 'payreq_status';
            $refdata1 = '';
            $dept_id = getdeptid($con, $created_by);
            $project_id = '';
            $subproj_id = '';
            $request_amount = $optr_data->payreq_amt;
            $appfirstid = checkbutton($con, $menuid, $stage_no, $apval_status, $project_id, $subproj_id, $dept_id, $request_amount, $gettable, $colfield1, $colfield2, $colfield3, $created_by);
            $approver = explode(',', $appfirstid);
            $cntapprvrs = count($approver);
            $appr_code = "";
            if ($apval_status == 1) {
                $appr_code = "post";
            } else {
                $appr_code = "during";
            }

            $qry = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name");

            $tab_query = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout ORDER BY layout.id ASC LIMIT 1");
            ?>

            <!-- Approval Section -->
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="loading">
                <div class="panel panel-default">
                    <?php if (in_array($sessionid, $approver) && ($apval_status == 0 || $apval_status == 2 || $apval_status == 4)) { ?>
                        <div class="panel-heading clearfix p-1 bg-dark">
                            <div class="pull-left">

                                <div class="nav nav-pills">
                                    <?php while ($fetch = mysqli_fetch_array($qry)) {
                                        if ($apval_status != 4 && $fetch['name'] != "Release") {

                                    ?>

                                            <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                                data-toggle="tab" aria-expanded="false"
                                                style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                        <?php } else if ($fetch['name'] == "Release" && $apval_status == 4) { ?>
                                            <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                                data-toggle="tab" aria-expanded="false"
                                                style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                    <?php
                                        }
                                    } ?>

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
                                                } ?>
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <label for="cancel_rf">
                                                                <h5 class="fw-bolder m-0"><?php echo $fetch1['name']; ?>
                                                                    Reason</h5>
                                                            </label>

                                                            <textarea class="form-control" name="<?php echo $fetch1['name']; ?>"
                                                                id="<?php echo $fetch1['name']; ?>" rows="3"
                                                                style="resize: none;" required=""
                                                                placeholder="Mention briefly why you want to <?php echo $fetch1['name']; ?> it"></textarea>
                                                            <div class="error-message" id="<?php echo $fetch1['name']; ?>_error"
                                                                style="color: red; display: none;">Please enter a message.
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" value="<?php echo $arrData->id; ?>" name="all_pay_id"
                                                        id="all_pay_id">
                                                    <input type="hidden" value="<?php echo $_GET['id']; ?>" name="parent_id"
                                                        id="parent_id">
                                                    <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                    <input type="hidden" name="apval_status" value="<?= $apval_status; ?>"
                                                        id="apval_status">
                                                    <input type="hidden" name="created_by" value="<?= $created_by; ?>"
                                                        id="created_by">
                                                    <input type="hidden" name="stage_no" value="<?= $stage_no; ?>"
                                                        id="stage_no">

                                                    <?php while ($fetch_button = mysqli_fetch_array($tab_query)) {
                                                        $button_active = $fetch_button[name];
                                                    } ?>
                                                    <input type="hidden" name="dynamic_button" value="<?= $button_active; ?>"
                                                        id="dynamic_button">
                                                    <button type="button" name="<?php echo $fetch1['name']; ?>_Submit"
                                                        id="<?php echo $fetch1['name']; ?>_Submit" value="Submit"
                                                        class="btn btn-success mr-2 mt-4"
                                                        onclick="tab_submit('<?php echo $fetch1['name']; ?>')">Submit
                                                    </button>

                                                </div>
                                            </div>
                                        </form>
                                    </div>

                                <?php }
                                ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
            <!------- dynamic btn and approval end------------>

            <!-- Approval Trail -->
            <?php

            if (isset($_GET['id']) && $_GET['id'] != "") {
                $rqstid = $_GET['id'];
                $msgqr = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$rqstid' ORDER BY x.id ASC");
            }

            if (mysqli_num_rows($msgqr) > 0) {
            ?>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                        <div class="panel-heading bg-dark">
                            <h5 class="fw-bolder m-0">Approval Trail:</h5>
                        </div>
                        <div class="panel-body">
                            <div class="panel-group" id="accordion">
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        <h4 class="panel-title">
                                            <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne"
                                                class="text-decoration-none"> <i
                                                    class="fa-duotone fa-rectangle-list fa-beat"></i> Message / Instructions
                                                During Approval
                                                :</a>
                                        </h4>
                                    </div>
                                    <div id="collapseOne" class="panel-collapse collapse in">
                                        <div class="panel-body">
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                <div class="table-responsive">
                                                    <table class="table table-striped table-bordered table-hover">
                                                        <thead class="bg-success">
                                                            <th style="width: 73px;" class="text-center">Sl.NO</th>
                                                            <th class="text-center">Status</th>
                                                            <th class="text-center">Action By</th>
                                                            <th class="text-center">Message</th>
                                                            <th class="text-center">Trail Date</th>
                                                            <th class="text-center">IP Address</th>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $i = 1;
                                                            while ($row = mysqli_fetch_object($msgqr)) {
                                                                $employeeQuery = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $row->stat_msg_by");
                                                                $employee = mysqli_fetch_object($employeeQuery);

                                                                $approveTime = $row->created_on;
                                                                $newapproveTime = date('h:i A', strtotime($approveTime));
                                                            ?>
                                                                <tr>
                                                                    <td class="text-center"><?php echo $i; ?></td>
                                                                    <td class="text-center"><?php echo $row->stage_remark; ?>
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <?php echo $employee->fullname; ?></td>
                                                                    <td class="text-center"><?php echo $row->reqaprvlmsg; ?>
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <?php
                                                                        $created_on = $row->created_on;
                                                                        $con_datefomat = getdateformat($con); //D-M-Y
                                                                        $con_dt = date($con_datefomat, strtotime($created_on));
                                                                        $your_array = explode(" ", $created_on);
                                                                        ?>
                                                                        <?php echo $con_dt . " " . $newapproveTime; ?></td>
                                                                    <td class="text-center">
                                                                        <?php echo $row->ipaddress; ?></td>
                                                                </tr>
                                                            <?php
                                                                $i++;
                                                            }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
            <?php
            $req_id = $_GET['id'];
            $gstqr = mysqli_query($con, "SELECT `id` FROM `fin_all_pay_request`  WHERE `pay_request_id`='$req_id'");
            $fthgst = mysqli_fetch_object($gstqr);
            $msgqr = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_all_payment_finapprv` x, `mstr_emp` y WHERE x.`apprv_by`=y.`id` AND x.`payreq_id`='$fthgst->id'");
            $msgqr1 = mysqli_query($con, "SELECT x.`id`,x.`payreq_id`,x.`bank_id`,y.`nickname`,y.accnum,z.bankname FROM `fin_all_payment_finapprv` x, `fin_bank` y,`fin_bankname` z WHERE x.`payreq_id`='$fthgst->id' AND y.`nickname` = z.id AND y.id = x.bank_id");
            $getbank = mysqli_fetch_object($msgqr1);
            if (mysqli_num_rows($msgqr) > 0) { ?>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                        <div class="panel-heading bg-dark">
                            <h5 class="fw-bolder m-0">Bank Approval Trail:</h5>
                        </div>
                        <!-- /.panel-heading -->

                        <div class="panel-body">
                            <div class="panel-group" id="accordion">
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        <h4 class="panel-title">
                                            <a data-toggle="collapse" data-parent="#accordion" href="#collapseTWO"
                                                class="text-decoration-none"> <i
                                                    class="fa-duotone fa-rectangle-list fa-beat"></i> Message / Instructions
                                                During Bank Approval
                                                :</a>
                                        </h4>
                                    </div>
                                    <div id="collapseTWO" class="panel-collapse collapse in">
                                        <div class="panel-body">
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                <div class="table-responsive">
                                                    <table class="table table-striped table-bordered table-hover">
                                                        <thead class="bg-success">
                                                            <th style="width: 73px;">Sl.NO</th>
                                                            <th>Action By</th>
                                                            <th>Bank Name / Account Number</th>
                                                            <th>Message/Instructions</th>
                                                            <th>Date</th>
                                                            <th>Time</th>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $i = 1;
                                                            while ($getmsg = mysqli_fetch_object($msgqr)) {
                                                                $approveTime = $getmsg->created_on;
                                                                $newapproveTime = date('h:i A', strtotime($approveTime));
                                                                $newdate = date('Y:m:d', strtotime($approveTime));
                                                                if ($getbank->bankname == "" || $getbank->bankname == "0") {
                                                                    $banknm = "NA";
                                                                } else {
                                                                    $banknm = $getbank->bankname . ' / ' . $getbank->accnum;
                                                                }
                                                            ?>
                                                                <tr>
                                                                    <td><?php echo $i; ?></td>
                                                                    <td><?php echo $getmsg->fullname; ?></td>
                                                                    <td><?php echo $banknm; ?></td>
                                                                    <td><?php echo $getmsg->apprv_msg; ?></td>
                                                                    <td><?php echo $newdate; ?></td>
                                                                    <td><?php echo $newapproveTime; ?></td>
                                                                </tr>
                                                            <?php $i++;
                                                            } ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
            <!-- Approval Trail End -->
            <!-- Banking Approval starts -->
            <?php
            if (isset($_GET['id'])) {
                $prid = $_GET['id'];
                $getpr = mysqli_query($con, "SELECT x.payreqdt,x.empcode,x.payreqfor,x.created_on, y.fullname,z.id AS payid,z.organisation_id,z.bank_payment_sts,p.projectid,a.ptype_org ,b.id as oid,b.organisation FROM `fin_payment_request` x JOIN `mstr_emp` y ON x.reqbyid = y.id JOIN fin_all_pay_request z ON x.id = z.pay_request_id JOIN prj_optr_payrqst p ON p.pay_request_id = x.id JOIN prj_project a ON a.id = p.projectid JOIN prj_organisation b ON b.id = a.ptype_org Where x.`status`='1' AND x.`id`='$prid'");
                $fthpr = mysqli_fetch_object($getpr);
                if ($fthpr->organisation_id != '' && $fthpr->organisation_id != '0') {
                    $organisation_name = $fthpr->organisation;
                    $bankorg = $fthpr->organisation_id;
                } else {
                    $organisation_name = $fthpr->organisation;
                    $bankorg = $fthpr->oid;
                }
            }
            ?>
            <input type="hidden" name="" id="apprvid" value="<?php echo $sessionid; ?>">
            <input type="hidden" name="" id="payment_req_id" value="<?php echo $fthpr->payid; ?>">
            <?php
            $sql1 = mysqli_query($con, "SELECT `first_approver`,`sec_approver`,`third_approver`,`repayment_apprv` FROM`fin_payment_reqst_aprv` WHERE id='1'");
            $fetchqapprv1 = mysqli_fetch_object($sql1);
            $fetchqapprv1->first_approver;
            $first = explode(",", $fetchqapprv1->first_approver);
            $fetchqapprv1->sec_approver;
            $second = explode(",", $fetchqapprv1->sec_approver);
            $fetchqapprv1->third_approver;
            $third = explode(",", $fetchqapprv1->third_approver);
            $show = "0";
            if (in_array($sessionid, $first) && $fthpr->bank_payment_sts == "0") {
                $show = '1';
                $frstappvid = $sessionid;
                $apprvstg = "2";
                $rejstg = "4";
            }
            if (in_array($sessionid, $second) && $fthpr->bank_payment_sts == "2" && $fthpr->bank_payment_sts != "3") {
                $show = '1';
                $secondappvid = $sessionid;
                $apprvstg = "3";
                $rejstg = "5";
            }
            if (in_array($sessionid, $third) && $fthpr->bank_payment_sts == "3") {
                $show = '1';
                $secondappvid = $sessionid;
                $apprvstg = "1";
                $rejstg = "6";
            }
            ?>
            <?php
            if ($show == "1") {
            ?>
                <div class="col-lg-12">
                    <legend>
                        <center>
                            <h5 style="font-weight: bolder; color: #bf5306;">Banking Review Section</h5>
                        </center>
                    </legend>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="col-lg-12">
                                <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                            </div>
                            <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">

                                <div class="col-lg-4" style="margin-top: 10px; margin-bottom: 20px;"></div>
                                <div class="col-lg-4" style="margin-top: 10px; margin-bottom: 20px;">
                                    <div>
                                        <button type="button" class="btn btn-success mr-2 approvalbtn" data-toggle="modal"
                                            data-target="#apprvbtn"> Approve</button>
                                        <button class="btn btn-danger mr-2 approvalbtn" data-toggle="modal"
                                            data-target="#rejbtn">Reject</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal" id="apprvbtn">
                        <div class="modal-dialog modal-lg" style="width: 600px;">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <form name="form" id="newModalForm" method="POST" class="forms-sample" action=""
                                        enctype="multipart/form-data">
                                        <div class="form-row">
                                            <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="pymnt_dt">Bank Account</label>
                                                    <?php if (in_array($sessionid, $first) && $fthpr->bank_payment_sts == "0") { ?>
                                                        <select class="form-control select2" name="bankacc_id" id="bankacc_id">
                                                            <option value="">--- Select Bank ---</option>
                                                            <?php
                                                            /* 25 june 2024 = $banksnqr = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE `orgid`='$bankorg' AND `status`='1'");*/
                                                            $banksnqr = mysqli_query($con, "SELECT x.id,x.nickname,x.`orgname`,x.accnum,x.bnkname as alias,y.bankname FROM fin_bank x INNER JOIN fin_bankname y ON x.nickname=y.id WHERE x.`orgname`='" . $bankorg . "' AND x.`status`='1'");
                                                            while ($fthbanksn = mysqli_fetch_object($banksnqr)) {
                                                                echo "<option value='" . $fthbanksn->id . "'>" . $fthbanksn->bankname . ' / ' . $fthbanksn->accnum . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    <?php } else {
                                                        $gstqr = mysqli_query($con, "SELECT `id` FROM `fin_all_pay_request`  WHERE `pay_request_id`='$req_id'");
                                                        $fthgst = mysqli_fetch_object($gstqr);
                                                        $msgqr1 = mysqli_query($con, "SELECT x.`id`,x.`payreq_id`,x.`bank_id`,y.`nickname`,y.accnum,z.bankname FROM `fin_all_payment_finapprv` x, `fin_bank` y,`fin_bankname` z WHERE x.`payreq_id`='$fthgst->id' AND y.`nickname` = z.id AND y.id = x.bank_id");
                                                        $getbank = mysqli_fetch_object($msgqr1);
                                                    ?>
                                                        <?php
                                                        if ($getbank->bankname == "") {
                                                            $bnk = "NA";
                                                        } else {
                                                            $bnk = $getbank->bankname . ' / ' . $getbank->accnum;
                                                        }
                                                        if ($getbank->bank_id == "") {
                                                            $bnkid = "0";
                                                        } else {
                                                            $bnkid = $getbank->bank_id;
                                                        }
                                                        ?>
                                                        <input type="hidden" name="bankacc_id" id="bankacc_id"
                                                            value="<?php echo $bnkid; ?>">
                                                        <input type="" readonly class="form-control" value="<?php echo $bnk; ?>">
                                                    <?php } ?>
                                                    <div class="col-md-12" id="errorpymnt_dt" style="display:none;"
                                                        align="center">
                                                        <strong style="color:red;font-size: 12px;"
                                                            id="pymnt_dtmsg"></strong>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="pymnt_dt">Approve Message</label>
                                                    <textarea name="apprvmesg" id="apprvmesg"
                                                        class="form-control"></textarea>
                                                    <div class="col-md-12" id="errorpymnt_dt" style="display:none;"
                                                        align="center">
                                                        <strong style="color:red;font-size: 12px;"
                                                            id="pymnt_dtmsg"></strong>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class=" table-responsive">
                                        </div>
                                        <div class="modal-footer">
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                <input type="hidden" id="reqtype" value="1">
                                                <input type="hidden" name="" id="appstg" value="<?php echo $apprvstg; ?>">
                                                <button type="button" onclick="updtsts(1)"
                                                    class="btn btn-danger submitBtn">Approve</button>
                                                <button type="button" class="btn btn-default"
                                                    data-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal" id="rejbtn">
                        <div class="modal-dialog modal-lg" style="width: 600px;">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <form name="form" id="newModalForm" method="POST" class="forms-sample" action=""
                                        enctype="multipart/form-data">
                                        <div class="form-row">
                                            <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="pymnt_dt">Reject Message</label>
                                                    <input type="hidden" id="reqtype" value="1">
                                                    <textarea name="rejmesg" id="rejmesg" class="form-control"></textarea>
                                                    <div class="col-md-12" id="errorpymnt_dt" style="display:none;"
                                                        align="center">
                                                        <strong style="color:red;font-size: 12px;"
                                                            id="pymnt_dtmsg"></strong>
                                                    </div>
                                                    <input type="hidden" name="" id="rejappstg"
                                                        value="<?php echo $rejstg; ?>">
                                                </div>
                                            </div>
                                        </div>
                                        <div class=" table-responsive">
                                        </div>
                                        <div class="modal-footer">
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                <button type="button" onclick="updtsts(2)"
                                                    class="btn btn-danger submitBtn">Reject</button>
                                                <button type="button" class="btn btn-danger"
                                                    data-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
            <?php
            if (($fthpr->bank_payment_sts == "4" || $fthpr->bank_payment_sts == "5" || $fthpr->bank_payment_sts == "6")  && $fetchqapprv1->repayment_apprv == $sessionid) {
            ?>
                <div class="col-lg-12">
                    <legend>
                        <center>
                            <h5 style="font-weight: bolder; color: #bf5306;">Repayment Review Section</h5>
                        </center>
                    </legend>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="col-lg-12">
                                <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                            </div>
                            <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">

                                <div class="col-lg-4" style="margin-top: 10px; margin-bottom: 20px;"></div>
                                <div class="col-lg-4" style="margin-top: 10px; margin-bottom: 20px;">
                                    <div>
                                        <button type="button" onclick="Repayment()" class="btn btn-success mr-2 approvalbtn"
                                            data-toggle="modal" data-target="#repapprvbtn"> Approve</button>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal" id="repapprvbtn">
                        <div class="modal-dialog modal-lg" style="width: 600px;">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <form name="form" id="newModalForm" method="POST" class="forms-sample" action=""
                                        enctype="multipart/form-data">
                                        <div class="form-row">
                                            <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="pymnt_dt">Repayment Approve Message</label>
                                                    <input type="hidden" id="reqtype" value="1">
                                                    <textarea name="rep_apprvmesg" id="rep_apprvmesg"
                                                        class="form-control"></textarea>
                                                    <div class="col-md-12" id="errorpymnt_dt" style="display:none;"
                                                        align="center">
                                                        <strong style="color:red;font-size: 12px;"
                                                            id="pymnt_dtmsg"></strong>
                                                    </div>
                                                    <input type="hidden" name="" id="rep_appstg" value="0">
                                                </div>
                                            </div>
                                        </div>
                                        <div class=" table-responsive">
                                        </div>
                                        <div class="modal-footer">
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                <button type="button" onclick="updtsts(3)" class="btn btn-danger"
                                                    data-dismiss="modal">Approve</button>
                                                <button type="button" class="btn btn-danger"
                                                    data-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>

            <!-- Banking Approval end -->
        </div>
    </div>
</div>

<!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php'); ?>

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
            url: "submit_optr_dtls.php",
            data: rejform.serialize() +
                "&action=" + tab_name,
            type: 'POST',
            beforeSend: function() {
                $('#loading').html(
                    '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                );
            },
            success: function(data) {
                if (data == 1) {
                    swal({
                        title: 'Operator ' + tab_name,
                        text: 'Successfully ' + tab_name + '!',
                        type: 'success',
                        confirmButtonColor: '#DD6B55'
                    }, function() {
                        <?php
                        $redirectUrl = '';
                        if ($type == 'listing') {
                            $redirectUrl = SITE_URL . "/basic/finance/payment/mngpayrequest.php";
                        } else if ($type == 'mylisting') {
                            $redirectUrl = SITE_URL . "/basic/finance/payment/mngmypayreq.php";
                        } else if ($type == 'pending_listing') {
                            $redirectUrl = SITE_URL . "/basic/approvals/pendingapprovals.php";
                        } else {
                            $redirectUrl = SITE_URL . "/basic/index.php";
                        }
                        echo "window.location.href = '" . addslashes($redirectUrl) . "';";
                        ?>

                    });
                }
            }
        });


    }

    function updtsts(val) {
        if (val == "1") {
            var apprvmesg = $('#apprvmesg').val();
            var app_bank = $('#bankacc_id').val();
            var apprvstg = $('#appstg').val();
        }
        if (val == "2") {
            var apprvmesg = $('#rejmesg').val();
            var apprvstg = $('#rejappstg').val();
        }
        if (val == "3") {
            var apprvmesg = $('#rep_apprvmesg').val();
            var apprvstg = "0";
        }

        if (app_bank == "") {
            alert('Select Bank can not be empty.');
            $('#bankacc_id').focus();
        } else if (val == "1" && apprvmesg == "") {
            alert('Message can not be empty.');
            $('#apprvmesg').focus();
        } else if (val == "2" && apprvmesg == "") {
            alert('Message can not be empty.');
            $('#rejmesg').focus();
        } else if (val == "3" && apprvmesg == "") {
            alert('Message can not be empty.');
            $('#rep_apprvmesg').focus();
        } else {
            var stsval = val;
            var apprvr = $('#apprvid').val();
            var reqid = $('#payment_req_id').val();
            var bankid = $('#bankacc_id').val();
            var req_type = "1";
            var redireurl = 'payment/finalrequest.php';
            $.ajax({
                url: "update_status.php",
                method: "POST",
                data: {
                    stsval: stsval,
                    apprvmesg: apprvmesg,
                    reqid: reqid,
                    apprvr: apprvr,
                    bankid: bankid,
                    apprvstg: apprvstg,
                    req_type: req_type,
                },
                success: function(data) {
                    alert("Sucessfull!");
                    window.location.href = "<?php echo SITE_URL; ?>/basic/finance/" + redireurl;
                }
            })
        }
    }
</script>