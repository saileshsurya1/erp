<?php
require_once('../../../auth.php');
require_once('../../../config.php');
setlocale(LC_MONETARY, 'en_IN');
$history = "-1";
include('../../../approvalmatrixfunction.php');
include('../../../workflownotif.php');
include('payfunction.php');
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
        if (isset($_GET['opr_id'])) {

            $get_opt_Details = mysqli_query($con, "SELECT * FROM prj_optr_payrqst WHERE pay_request_id='$prid' AND rqstfor='Operator' AND id = '" . $_GET['opr_id'] . "'");
        } else {
            $get_opt_Details = mysqli_query($con, "SELECT * FROM prj_optr_payrqst WHERE pay_request_id='$prid' AND rqstfor='Operator'");
        }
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
                            $organisationss = mysqli_query($con, "SELECT organisation FROM `prj_organisation` WHERE id ='" . $arrData->organisation_id . "'");
                            $organisadts = mysqli_fetch_object($organisationss);
                            if ($organisadts) {
                                echo $organisadts->organisation;
                            } else {
                                echo "Not Available";
                            }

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
                    <div class="table-responsive" style="overflow-y:scroll; max-height:350px;">
                        <table class="table table-bordered table-condensed table-striped">
                            <?php
                            if (isset($_GET['id'])) {
                                $pay_req_id = $_GET['id'];
                                if (isset($_GET['opr_id'])) {
                                    $sql = mysqli_query($con, "SELECT * FROM `prj_optr_payrqst` WHERE `pay_request_id`='$pay_req_id' AND id = '" . $_GET['opr_id'] . "'");
                                } else {
                                    $sql = mysqli_query($con, "SELECT * FROM `prj_optr_payrqst` WHERE `pay_request_id`='$pay_req_id'");
                                }

                                $numrows = mysqli_num_rows($sql);
                                if ($numrows > 0) {
                                    $i = 1;
                                    $TotalAmount = 0;

                                    echo '<thead>
                      <tr class="bg-info">
                        <th class="text-center">Sl No</th>
                        <th class="text-center">Operator Name</th>
                        <th class="text-center">Registration No</th>
                        <th class="text-center">Request No</th>
                        <th class="text-center">Account No</th>
                        <th class="text-center">IFSC</th>
                        <th class="text-center">Base Rate</th>
                        <th class="text-center">Total Paid</th>
                        <th class="text-center">In-Progress</th>
                        <th class="text-center">Payment Type</th>
                        <th class="text-center">Requested Amount</th>
                      </tr>
                    </thead>';
                                    echo "<tbody>";
                                    while ($data = mysqli_fetch_object($sql)) {
                                        $optr_ID = $data->operatorid;
                                        $optrname = $objOptrPayment->fetchOperatorNameById($optr_ID);
                                        $optrifsc = $objOptrPayment->BankIFSCByOptrId($optr_ID);
                                        $banckaccount = $objOptrPayment->BankAccNoByOptrId($optr_ID);
                                        $bankaccnumber = base64_decode($banckaccount);
                                        $pmt_type = !empty($data->payment_type) ? $data->payment_type : 'Full';
                                        $base_rate = !empty($data->optramount) ? (float)$data->optramount : 0.00;
                                        $adv_adj = !empty($data->advance_adjusted) ? (float)$data->advance_adjusted : 0.00;
                                        $req_amt = !empty($data->totalamnt) ? (float)$data->totalamnt : 0.00;

                                        // Total paid & in-progress for modals (includes Full, Partial, and Advance)
                                        $optrTotals = $objOptrPayment->getOperatorPaymentTotals($optr_ID);
                                        $total_paid = $optrTotals['total_paid'];
                                        $total_inp = $optrTotals['total_inprogress'];

                                        $reqFromDt = (!empty($data->fromdate) && $data->fromdate != '0000-00-00') ? $data->fromdate : null;
                                        $reqToDt = (!empty($data->todate) && $data->todate != '0000-00-00') ? $data->todate : null;
                                        $costDetailsView = $objOptrPayment->fetchOperatorCostDetails($optr_ID, $data->projectid, $data->subprojectid, $data->states_id, $data->districts_id, $data->blocks_id, $data->grmps_id, $reqFromDt, $reqToDt);
                                        $rate_source = $costDetailsView['source'];

                                        echo "<tr>
                              <td class='text-center'>$i</td>
                              <td><strong>$optrname</strong></td>
                              <td class='text-center'>$data->operatorid</td>
                              <td class='text-center'>$data->rqstno</td>
                              <td class='text-center'>$bankaccnumber</td>
                              <td class='text-center'>$optrifsc</td>
                              <td class='text-right'>Rs. " . number_format($base_rate, 2) . "<div style='font-size:10px; color:#555; font-weight:bold;'>(" . $rate_source . ")</div></td>
                              <td class='text-center'><a href='javascript:void(0)' onclick='viewPaidDetails(\"$optr_ID\")' class='badge badge-success' style='background-color:#27ae60; font-size:12px; cursor:pointer;' title='Click to view details'>Rs. " . number_format($total_paid, 2) . "</a></td>
                              <td class='text-center'><a href='javascript:void(0)' onclick='viewInProgressDetails(\"$optr_ID\")' class='badge badge-warning' style='background-color:#f39c12; color:#fff; font-size:12px; cursor:pointer;' title='Click to view details'>Rs. " . number_format($total_inp, 2) . "</a></td>
                              <td class='text-center'><span class='label label-info'>$pmt_type</span></td>
                              <td class='text-right font-weight-bold text-primary'>Rs. " . number_format($req_amt, 2) . "</td>
                            </tr>";
                                        $i++;
                                        $TotalAmount = $TotalAmount + $req_amt;
                                    }
                                    echo "<tr>
                          <td colspan='9'></td>
                          <td class='text-primary text-right'> <b>Total (Rs.)</b></td>
                          <td class='text-primary text-right'> <b>Rs. " . number_format($TotalAmount, 2) . "</b></td>
                        </tr>";
                                    echo "</tbody>";
                                } else {
                                    echo "<tbody><tr><td colspan='11' class='text-danger text-center'> No Record Found </td></tr></tbody>";
                                }
                            } ?>
                        </table>
                    </div>
                </div></div>
                </div>
            </div>
            <hr />

            <!------- dynamic btn and approval start------------>
            <?php
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $menuurl = 'finance/Pending_apvl_payReq/Operator_payRequest.php';
            $menuid = getMenuById($con, $menuurl);
            $total_aprv_stage = getTotalapprovalstage($con, $menuid);
            $optr_docs = mysqli_query($con, "SELECT `id`,`current_aprvl_stage`,`payreq_status`,`payreq_by_id`,`payreq_amt`,`project_id`,`sub_prj`,`organisation_id` FROM fin_all_pay_request WHERE  pay_request_id = '$prid' ");
            $optr_data = mysqli_fetch_object($optr_docs);
            $stage_no =  $optr_data->current_aprvl_stage;
            $created_by = $optr_data->payreq_by_id;
            $apval_status = $optr_data->payreq_status;
            $gettable = 'fin_payreq_aprvl_msg';
            $colfield1 = 'payreqid';
            $colfield2 = 'stat_msg_by';
            $colfield3 = 'payreq_status';
            $orgn_id = $optr_data->organisation_id;
            $dept_id = getdeptid($con, $created_by);
            $project_id = $optr_data->project_id;
            $subproj_id = $optr_data->sub_prj;
            $request_amount = $optr_data->payreq_amt;

            $stageColumnHistory = "reqaprvstg";
            $refdata1 = $prid;
            $group_id_nm = "group_id";
            $tblid = 'id';
            $where = "$colfield1 = '$refdata1' ORDER BY `$tblid` DESC LIMIT 1";
            $group_id = getDbResult($con, $group_id_nm, $gettable, $where);
            $group_id = !empty($group_id) ? $group_id : '1';
            $action_button_show = checkbutton($con, $menuid, $stage_no, $apval_status, $project_id, $subproj_id, $dept_id, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, $orgn_id, $group_id_nm, $group_id);

            $approver = !empty($action_button_show) ? array_map('trim', explode(',', $action_button_show)) : [];
            $cntapprvrs = count($approver);
            $HoldByid = '';
            if ($apval_status == 4) {
                $hld_q = mysqli_query($con, "SELECT y.stat_msg_by AS HoldByid FROM fin_payreq_aprvl_msg y WHERE y.payreqid = '$prid' AND y.payreq_status = '4' ORDER BY y.id DESC LIMIT 1");
                if ($hld_q && mysqli_num_rows($hld_q) > 0) {
                    $hld_row = mysqli_fetch_assoc($hld_q);
                    $HoldByid = $hld_row['HoldByid'];
                }
            }
            $act_rels = "";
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
            <?php if (!isset($_GET['opr_id'])) { ?>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="loading">
                    <div class="panel panel-default">
                        <?php if (in_array($sessionid, $approver) && ($apval_status == 0 || $apval_status == 2 || ($apval_status == 4 && $HoldByid == $sessionid))) { ?>
                            <div class="panel-heading clearfix p-1 bg-dark">
                                <div class="pull-left">

                                    <div class="nav nav-pills">
                                        <?php while ($fetch = mysqli_fetch_array($qry)) {
                                            if ($apval_status != 4 && $fetch['name'] != "Release") {

                                        ?>

                                                <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                                    data-toggle="tab" aria-expanded="false"
                                                    style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                            <?php } else if ($fetch['name'] == "Release" && $apval_status == 4 && $HoldByid == $sessionid) { ?>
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
                                                    if ($fetch1['name'] != "Release") {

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
                                                        <input type="hidden" name="project_id" value="<?= $project_id; ?>">
                                                        <input type="hidden" name="subproj_id" value="<?= $subproj_id; ?>">
                                                        <input type="hidden" name="orgn_id" value="<?= $orgn_id; ?>">
                                                        <input type="hidden" name="request_amount" value="<?= $request_amount; ?>">
                                                        <input type="hidden" name="group_id" value="<?= $group_id; ?>">

                                                        <?php while ($fetch_button = mysqli_fetch_array($tab_query)) {
                                                            $button_active = $fetch_button['name'];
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
            <?php } ?>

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
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <?php include 'banking_payment_approval_trail.php'; ?>
            </div>
            <!-- Approval Trail End -->
            <!-- Banking Approval starts -->
            <?php
            if (isset($_GET['id'])) {
                $prid = $_GET['id'];
                $getpr = mysqli_query($con, "SELECT x.payreqdt,x.empcode,x.payreqfor,x.created_on, y.fullname,z.id AS payid,z.organisation_id,z.bank_payment_sts,p.projectid,a.ptype_org ,b.id as oid,b.organisation FROM `fin_payment_request` x JOIN `mstr_emp` y ON x.reqbyid = y.id JOIN fin_all_pay_request z ON x.id = z.pay_request_id JOIN prj_optr_payrqst p ON p.pay_request_id = x.id JOIN prj_project a ON a.id = p.projectid JOIN prj_organisation b ON b.id = a.ptype_org Where x.`status`='1' AND z.payreq_status = '1' AND x.`id`='$prid'");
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
            <input type="hidden" name="" id="payment_req_id" value="<?php echo $prid; ?>">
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
            if (isset($_GET['opr_id'])) {
                if (in_array($sessionid, $first) && $arr_optr_Data->opr_bank_payment_sts == "0") {
                    $show = '1';
                    $frstappvid = $sessionid;
                    $apprvstg = "2";
                    $rejstg = "4";
                }
                if (in_array($sessionid, $second) && $arr_optr_Data->opr_bank_payment_sts == "2" && $arr_optr_Data->opr_bank_payment_sts != "3") {
                    $show = '1';
                    $secondappvid = $sessionid;
                    $apprvstg = "3";
                    $rejstg = "5";
                }
                if (in_array($sessionid, $third) && $arr_optr_Data->opr_bank_payment_sts == "3") {
                    $show = '1';
                    $secondappvid = $sessionid;
                    $apprvstg = "1";
                    $rejstg = "6";
                }
            } else {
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
                                                <?php if (isset($_GET['opr_id'])) { ?>
                                                    <div class="form-group">
                                                        <label for="rnt_req_num">Operator request number</label>
                                                        <input type="text" class="form-control" value="<?php echo $op_req_num; ?>" readonly>
                                                    </div>
                                                <?php } ?>
                                                <div class="form-group">
                                                    <label for="pymnt_dt">Bank Account</label>
                                                    <?php if (in_array($sessionid, $first) && ($fthpr->bank_payment_sts == "0" || $arr_optr_Data->opr_bank_payment_sts == '0')) { ?>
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
                                                        if (isset($_GET['opr_id'])) {
                                                            $msgqr1 = mysqli_query($con, "SELECT x.`id`,x.`payreq_id`,x.`bank_id`,y.`nickname`,y.accnum,z.bankname FROM `fin_all_payment_finapprv` x, `fin_bank` y,`fin_bankname` z WHERE x.`payreq_id`='$req_id' AND y.`nickname` = z.id AND y.id = x.bank_id AND x.`operator_id`='" . $_GET['opr_id'] . "'");
                                                            $getbank = mysqli_fetch_object($msgqr1);
                                                        } else {
                                                            $gstqr = mysqli_query($con, "SELECT `id` FROM `fin_all_pay_request`  WHERE `pay_request_id`='$req_id'");
                                                            $fthgst = mysqli_fetch_object($gstqr);
                                                            $msgqr1 = mysqli_query($con, "SELECT x.`id`,x.`payreq_id`,x.`bank_id`,y.`nickname`,y.accnum,z.bankname FROM `fin_all_payment_finapprv` x, `fin_bank` y,`fin_bankname` z WHERE x.`payreq_id`='$req_id' AND y.`nickname` = z.id AND y.id = x.bank_id");
                                                            $getbank = mysqli_fetch_object($msgqr1);
                                                        }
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

            if (($arr_optr_Data->opr_bank_payment_sts == "4" || $arr_optr_Data->opr_bank_payment_sts == "5" || $arr_optr_Data->opr_bank_payment_sts == "6")  && $fetchqapprv1->repayment_apprv == $sessionid) {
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
                if ($.trim(data) == '1') {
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
                } else {
                    $('#preloader-background').remove();
                    swal({
                        title: 'Error',
                        text: 'Failed to process ' + tab_name + ' action. Please try again.',
                        type: 'error'
                    });
                }
            }
        });


    }

    // val == 1 used for approve
    // val == 2 used for reject
    // val == 3 used for Repayment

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
            var reqstfor = $('#request_for').val();
            var req_type = "1";
            var redireurl = 'payment/finalrequest.php';
            var oprt_id = "<?php echo isset($_GET['opr_id']) ? $_GET['opr_id'] : ''; ?>";
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/operator_payment/update_status.php",
                method: "POST",
                data: {
                    stsval: stsval,
                    apprvmesg: apprvmesg,
                    reqid: reqid,
                    apprvr: apprvr,
                    bankid: bankid,
                    opr_id: oprt_id,
                    apprvstg: apprvstg,
                    req_type: req_type,
                    reqstfor: reqstfor,
                },
                success: function(data) {
                    if (data == 'duplicate') {
                        alert('Already submitted');
                        location.reload();
                    } else {
                        alert("Sucessfull!");
                        window.location.href = "<?php echo SITE_URL; ?>/basic/finance/" + redireurl;
                    }


                }
            })
        }
    }
</script>
<!-- Paid Breakdown Modal -->
<div class="modal fade" id="paidBreakdownModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header bg-primary" style="color:#fff;">
        <h4 class="modal-title" style="display:inline-block;"><i class="fa fa-money"></i> Operator Total Paid Breakdown</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color:#fff; opacity:1;"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body" id="paidModalBody">
        <div class="text-center p-4"><i class="fa fa-spinner fa-spin fa-2x"></i><p>Loading records...</p></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- In-Progress Breakdown Modal -->
<div class="modal fade" id="inProgressBreakdownModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header bg-warning" style="color:#000;">
        <h4 class="modal-title" style="display:inline-block;"><i class="fa fa-clock-o"></i> Operator In-Progress Payment Details</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color:#000; opacity:1;"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body" id="inProgressModalBody">
        <div class="text-center p-4"><i class="fa fa-spinner fa-spin fa-2x"></i><p>Loading records...</p></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
function viewPaidDetails(optrid) {
  if (!optrid) return;
  $('#paidModalBody').html('<div class="text-center p-4"><i class="fa fa-spinner fa-spin fa-2x"></i><p>Loading records...</p></div>');
  $('#paidBreakdownModal').modal('show');
  $.ajax({
    url: "<?php echo SITE_URL; ?>/basic/finance/payment/operator_payment/ajaxprojdetails.php",
    type: 'GET',
    data: {
      get_paid_modal_details: 1,
      optrid: optrid
    },
    success: function(resp) {
      $('#paidModalBody').html(resp);
    },
    error: function() {
      $('#paidModalBody').html('<div class="alert alert-danger">Failed to load paid breakdown.</div>');
    }
  });
}

function viewInProgressDetails(optrid) {
  if (!optrid) return;
  $('#inProgressModalBody').html('<div class="text-center p-4"><i class="fa fa-spinner fa-spin fa-2x"></i><p>Loading records...</p></div>');
  $('#inProgressBreakdownModal').modal('show');
  $.ajax({
    url: "<?php echo SITE_URL; ?>/basic/finance/payment/operator_payment/ajaxprojdetails.php",
    type: 'GET',
    data: {
      get_inprogress_modal_details: 1,
      optrid: optrid
    },
    success: function(resp) {
      $('#inProgressModalBody').html(resp);
    },
    error: function() {
      $('#inProgressModalBody').html('<div class="alert alert-danger">Failed to load in-progress details.</div>');
    }
  });
}
</script>