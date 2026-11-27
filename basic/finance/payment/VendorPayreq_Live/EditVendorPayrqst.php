<?php
require_once('../../../auth.php');
require_once('../../../config.php');
setlocale(LC_MONETARY, 'en_IN');
include('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');
include('../../../new_header.php');
require_once("vndpayEditScript.php");
include("popupfordetilsview.php");
$sessionid = $_SESSION['ERP_SESS_ID'];
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<title>Vendor Payment Request Edit</title>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


<style>
    /* Ensure table body has a defined height for scrolling */
    @media screen and (max-width: 430px) {
        #wrapper {
            padding-top: 67px;
        }
    }

    #getdetails thead {
        background-color: #337ab7 !important;
        /* Bootstrap primary color */
        color: white;
        /* Ensure text is visible */
    }

    #getdetails thead tr th {
        text-align: center;
    }
    .pointer-cursor {
        cursor: pointer !important;
    }
</style>


<div id="wrapper">
    <?php
    if (isset($_GET['id'])) {
        $prid = $_GET['id'];
        $getpr = mysqli_query($con, "SELECT x.*, y.fullname,y.id as CrbyId FROM `fin_payment_request` x, `mstr_emp` y WHERE x.`reqbyid`=y.`id` AND x.`status`='1' AND x.`id`='$prid'");
        $fthpr = mysqli_fetch_object($getpr);
    }
    ?>
    <?php
    $prid = $_GET['id'];    //fin_all_pay_request tables foregn key column (fin_payment_request -- id)
    $previous = $_GET['prv'];
    $getjobordertypeid = mysqli_query($con, "SELECT jobodrnum FROM `fin_payment_request_vendor` WHERE `payreq_id`='$prid'");
    $joborerid = mysqli_fetch_object($getjobordertypeid); // get job order id from request page
    $getjoborderdetails = mysqli_query($con, "SELECT joborder_type FROM `prj_joborder_req` WHERE `jon`='$joborerid->jobodrnum'");
    $joborerdtls = mysqli_fetch_object($getjoborderdetails); // check job order type
    if ($joborerdtls->joborder_type == '3' || $joborerdtls->joborder_type == '2' || $joborerdtls->joborder_type == '6') {
        $subbmstable = 'prj_sub_bms_rate';
    } else {
        $subbmstable = 'prj_sub_bms';
    }
    $vnqr = mysqli_query($con, "SELECT x.*,y.*,t.payreq_status,t.id as AllpayreTblId,t.organisation_id,t.current_aprvl_stage,t.request_for,t.emergency_pay,z.vendor_name,a.pname,a.ptype,b.spname,c.sub_bms,u.organisation, y.vndr_req_id FROM `fin_payment_request_vendor` x, `fin_payment_request_vendor_subprj` y, `prj_vendor` z, `prj_project` a, `prj_subproject` b, `fin_all_pay_request` t, `prj_organisation` u, `" . $subbmstable . "` c WHERE x.`id`=y.`vndr_req_id` AND x.`vendornm`=z.`id` AND x.`prjnm`=a.`id` AND y.`subprjid`=b.`id` AND y.`bmsid`=c.`id` AND t.pay_request_id =x.payreq_id  AND t.organisation_id = u.id AND x.`payreq_id`='$prid'");

    while ($fthvndrs = mysqli_fetch_object($vnqr)) {
        $AllpayreTblId = $fthvndrs->AllpayreTblId;
        $payreq_id = $fthvndrs->payreq_id;
        $vndr_req_id = $fthvndrs->vndr_req_id;
        $payreqfor = $fthvndrs->request_for;
        $emergency_pay = $fthvndrs->emergency_pay;
        $vreqnum = $fthvndrs->vreqnum;

        $organisation_id = $fthvndrs->organisation_id;
        $organisationNm = $fthvndrs->organisation;
        $vendornm = $fthvndrs->vendornm; // Vendor id
        $VndCrlimit = $fthvndrs->VndCrlimit;
        $VndDrCrbal = $fthvndrs->VndDrCrbal;
        $VendImpsBal = $fthvndrs->VendImpsBal;
        $VendClosingBal = $fthvndrs->VendClosingBal;
        $prjnm = $fthvndrs->prjnm; //project id
        $jobodrnum = $fthvndrs->jobodrnum;  // Job order number : JON not the ID 
        $jobodrval = $fthvndrs->jobodrval;
        $JoCrLimit = $fthvndrs->JoCrLimit;
        $JoImpsBal = $fthvndrs->JoImpsBal;
        $workval = $fthvndrs->workval;
        $invcval = $fthvndrs->invcval;
        $paidamt = $fthvndrs->paidamt;
        $JoClosingBal = $fthvndrs->JoClosingBal;
        $beneficiary_details = $fthvndrs->beneficiary_details;
        $vreqnum = $fthvndrs->vreqnum;
        $subprjid = $fthvndrs->subprjid;
        $sprjImpBlnc = $fthvndrs->sprjImpBlnc;
        $sprjDrCrBlnc = $fthvndrs->sprjDrCrBlnc;
        $sprjCrLimit = $fthvndrs->sprjCrLimit;
        $sprjClosingBlnc = $fthvndrs->sprjClosingBlnc;
        // BMS wise value
        $bmsidedit = $fthvndrs->bmsid;
        $work_desc = $fthvndrs->work_desc;
        $bmsValue = $fthvndrs->subprj_val;  // Hear it stored as column name subprj val but this is bms value
        $amt_paid = $fthvndrs->amt_paid; // BMS Wise paid amount  (Which is we consider as once payment request final approved)
        $remain_bal = $fthvndrs->remain_bal; // BMS Wise balance amount  (Which is we consider as once payment request final approved)
        $req_amt = $fthvndrs->req_amt;
    }


    function formatBalance($balance)
    {
        $balance = trim($balance);

        if (strpos($balance, 'Dr') !== false) {
            $numericValue = str_replace('Dr', '', $balance);
        } elseif (strpos($balance, 'Cr') !== false) {
            $numericValue = str_replace('Cr', '', $balance);
        } else {
            $numericValue = $balance;
        }

        $numericValue = trim($numericValue);
        $finalValue = (float)$numericValue;

        return number_format($finalValue, 2, '.', ','); // Format with two decimal places
    }
    ?>

    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success p-3 fw-bolder text-center">View Payment Request Details
                    <span class="float-right list_icon mt-1">
                        <a href="" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>

            </div>
        </div>
        <form name="form" method="post" class="forms-sample" onkeydown="return event.key != 'Enter';" enctype="multipart/form-data">
            <input type="hidden" id="EditpageId" name="EditpageId" value="<?php echo $prid; ?>">
            <input type="hidden" id="AllpayreTblId" name="AllpayreTblId" value="<?php echo $AllpayreTblId; ?>">
            <input type="hidden" id="vndr_req_id" name="vndr_req_id" value="<?php echo $vndr_req_id; ?>">
            <input type="hidden" id="payreqfor" name="payreqfor" value="<?php echo $payreqfor; ?>">
            <input type="hidden" id="vreqnum" name="vreqnum" value="<?php echo $vreqnum; ?>">
            <div class="row">
                <div class="panel panel-default" style="margin-bottom: 8px;"> <!-- /.Request Details -->
                    <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0">
                            <i class="fa-duotone fa-rectangle-list fa-beat"></i> Request Details
                        </h5>
                    </div>
                    <div class="panel-body" style="padding:12px 0px 0px 0px !important">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="vendornm">Vendor Name <span class="field_mandatory">*</span></label>
                                    <select class="form-control select2" name="vendornm" id="vendornm">
                                        <option value="">--- Select Vendor Name ---</option>
                                        <?php
                                        $vndrqr = mysqli_query($con, "SELECT id, vendor_name FROM `prj_vendor` WHERE `status`='1' ORDER BY `vendor_name` ASC");
                                        while ($fthvndr = mysqli_fetch_object($vndrqr)) {
                                            $selected = ($fthvndr->id == $vendornm) ? 'selected' : '';
                                            echo "<option value='" . $fthvndr->id . "' " . $selected . ">" . $fthvndr->vendor_name . "</option>";
                                        }
                                        ?>
                                    </select>
                                    <div class="col-md-12" id="errorvendornm" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="vendornmmsg"></strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="vndCrlimitValue">Vendor Credit Limit</label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                        <input type="text" name="vndCrlimitValue" id="vndCrlimitValue" class="form-control" onclick="extractDetails(1, 'Vcrlimit')" placeholder="Vendor Credit limit" data-toggle="modal" data-target="#myModal2" readonly>
                                        <input type="hidden" name="VendorcrlimitID" id="VendorcrlimitID">
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="dtcrbal">Vendor Debit/Credit Balance</label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                        <input type="text" name="dt_cr_bal" id="dt_cr_bal" class="form-control" data-toggle="modal" data-target="#myModal2" placeholder="0.00" readonly onclick="showvendorledger()">
                                        <input type="hidden" name="dtcrbal" id="vdt_cr_bal">
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="totvendorpaid">Inprocess Amount (Vendor) </label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                        <input type="text" class="form-control" name="totIn-processVend" id="totInprocessVend" onclick="ImpsDetailsModal('', 'vendorWiseDetails')" data-toggle="modal" data-target="#myModal2" placeholder="0.00" readonly>
                                        <input type="hidden" class="form-control" name="pendingtoApprove" id="pendingtoApprove" placeholder="Raised  but not approved" readonly>
                                        <input type="hidden" class="form-control" name="pendingtoAsign" id="pendingtoAsign" placeholder="apprv but not paied" readonly>
                                        <input type="hidden" name="bankimport" id="bankimport" value="">
                                        <input type="hidden" name="AdjPending" id="AdjPending" value="">
                                        <input type="hidden" name="JrnlExpPending" id="JrnlExpPending" value="">
                                        <input type="hidden" name="directDbitJoL" id="directDbitJoL">
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12"> <!--Vendor Overall balance after calculation --->
                                <div class="form-group">
                                    <label for="totvendorpaid">Balance (Vendor) </label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                        <input type="hidden" class="form-control" name="balance_vend" id="balance_vend" placeholder="0.00" readonly>
                                        <input type="text" class="form-control" name="balance_vend_Sw" id="balance_vend_Sw" placeholder="0.00" readonly>
                                    </div>
                                    <div class="col-md-12" id="errorvendbal" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="vendbalmmsg"></strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12"> <!--Vendor Overall balance after calculation --->
                                <div class="form-group">
                                    <label for="paymentype">Payment Type</label>
                                        <?php
                                        if ($emergency_pay == '1') {
                                            $emergency = "Urgent Payment (Urgent Payment without Credit Limit.)";
                                        } else {
                                            $emergency = "Normal";
                                        }
                                        ?>
                                        <input type="text" class="form-control" value="<?php echo $emergency; ?>" readonly>
                                        <input type="hidden" class="form-control" name="emergency" id="emergency" value="<?php echo $emergency_pay; ?>" readonly>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12"> <!--Vendor Overall balance after calculation --->
                                <div class="form-group">
                                    <label for="orgname">Organisation Name</label>
                                    <input type="text" class="form-control" value="<?php echo $organisationNm; ?>" readonly>
                                    <input type="hidden" class="form-control" name="org_name_id" id="org_name_id" value="<?php echo $organisation_id; ?>" readonly>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" style="padding-top: 10px;">
                                <label for="note" style="color:red"> ** Note :</label>
                                <label for=""> Vendor Balance = </label> <label style="color:darkred"> ( </label> <label style="color: #1cbb0e;"> ( </label> Vendor_Credit_Limit <label style="color:red"> + </label> Dr/Cr_Balance <label style="color: #1cbb0e;"> ) </label> <label style="color:red"> - </label> <label style="color: #1cbb0e;"> ( </label> Vendor_inprocess_Amount <label style="color: #1cbb0e;"> ) </label> <label style="color:darkred"> ) </label>
                            </div>

                        </div>

                        <div class="getdetails p-3" id="getdetails"></div>

                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="prjnm">Project Name <span class="field_mandatory">*</span></label>
                                    <select class="form-control select2" name="prjnm" id="prjnm">
                                        <?php
                                        $prjqr = mysqli_query($con, "SELECT y.pname, y.id AS pid FROM `prj_joborder_req` x, `prj_project` y WHERE x.`proj_id` = y.`id` AND x.`vendor` = '$vendornm' GROUP BY y.id");
                                        if (mysqli_num_rows($prjqr) > 0) {
                                            echo "<option value=''>--- Pick A Project ---</option>";
                                            while ($fthprj = mysqli_fetch_object($prjqr)) {
                                                $selectedp = ($fthprj->pid == $prjnm) ? 'selected' : '';
                                                echo "<option value='" . $fthprj->pid . "' " . $selectedp . ">" . $fthprj->pname . "</option>";
                                            }
                                        } else {
                                            echo "<option value=''>No Project Found</option>";
                                        }

                                        ?>
                                    </select>
                                    <div class="col-md-12" id="errorprjnm" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="prjnmmsg"></strong>
                                    </div>
                                    <input type="hidden" name="ptype" id="ptype" readonly>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="SubProject">Sub-Project Name <span class="field_mandatory">*</span></label>
                                    <select class="form-control select2" name="subPrj" id="subPrj" onchange="">
                                        <?php
                                        $squery = mysqli_query($con, "SELECT id, spname FROM `prj_subproject` WHERE pid = '$prjnm' ORDER BY spname ASC");
                                        $row = mysqli_num_rows($squery);
                                        echo "<option value=''> --- Select Sub-Project --- </option>";
                                        if ($row > 0) {
                                            while ($res = mysqli_fetch_object($squery)) {
                                                $id = $res->id;
                                                $spname = $res->spname;
                                                $selected = ($subprjid == $id) ? 'selected' : '';
                                                echo "<option value='$id' $selected>$spname</option>";
                                            }
                                        } else {
                                            echo "<option value=''>No sub-projects available</option>";
                                        }
                                        ?>
                                    </select>
                                    <div class="col-md-12" id="errorSubPrjNm" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="SubPrjNmmsg"></strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="totvendorpaid">Project Value </label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                        <input type="text" class="form-control" name="subprj_value" id="subprj_value" placeholder="0.00" readonly>
                                    </div>
                                    <div class="col-md-12" id="errorsubprjVal" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="subprjValmmsg"></strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <label for="prjnm">Project Credit Limit <span class="field_mandatory">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control" name="SprjCrL" id="SprjCrL" onclick="extractDetails('creditLimitview', 'SubPrjCrlView')" data-toggle="modal" data-target="#myModal2" readonly>
                                    <input type="hidden" class="form-control" name="SprjCrLId" id="SprjCrLId" readonly>
                                    <div class="col-md-12" id="errorprjcrl" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="prjcrlmsg"></strong>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="totvendorpaid">Project Debit/Credit Balance </label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                        <input type="text" class="form-control" name="sprjDRCRbalance_sw" id="sprjDRCRbalance_sw" onclick="extractDetails('', 'sprjDRCRDtlsview')" data-toggle="modal" data-target="#myModal2" readonly>
                                        <input type="hidden" class="form-control" name="sprjDRCRbalance" id="sprjDRCRbalance" readonly> <!----Subproject wise total Collection Amount--->
                                        <input type="hidden" class="form-control" name="sprjOveralCollection" id="sprjOveralCollection" readonly> <!----Subproject wise total Collection Amount--->
                                        <input type="hidden" class="form-control" name="sprjOveralPaidAmount" id="sprjOveralPaidAmount" readonly> <!---- Subproject Wise total paid Amount ='2' --->
                                    </div>
                                    <div class="col-md-12" id="errorsubprjValInc" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="subprjIncValmmsg"></strong>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <label for="prjnm">Inprocess Amount (Project Wise) <span class="field_mandatory">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control" name="totInprcesAmntSubprjwise" id="totInprcesAmntSubprjwise" onclick="extractDetails('', 'sprjDtlsview')" data-toggle="modal" data-target="#myModal2" readonly>
                                    <input type="hidden" class="form-control" name="totPenPayreqSubprjWise" id="totPenPayreqSubprjWise" readonly> <!----Payment Request Pending Sub-project Wise--->
                                    <input type="hidden" class="form-control" name="H_PendingChequeEntry" id="H_PendingChequeEntry" readonly> <!----Cheque Entry Pending Project  Wise //Newly did 16-04-2026--->
                                    <input type="hidden" class="form-control" name="I_ApprovedChequeEntryNotIssued" id="I_ApprovedChequeEntryNotIssued" readonly> <!----Cheque Entry aprpoved but not Issued Project  Wise //Newly did 16-04-2026--->
                                    <input type="hidden" class="form-control" name="totPenPayAsignSubprjWise" id="totPenPayAsignSubprjWise" readonly> <!----Payment Request Approve but not Asssign--->
                                    <input type="hidden" class="form-control" name="totPenBankImpSubprjWise" id="totPenBankImpSubprjWise" readonly> <!----Payment Request Approve but not Asssign--->
                                    <div class="col-md-12" id="errorprjInpAmnt" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="prjInpAmntmsg"></strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <label for="sprjnmb">Project Balance <span class="field_mandatory">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="hidden" class="form-control" name="subprj_Incvalue" id="subprj_Incvalue" placeholder="0.00" readonly>
                                    <input type="text" class="form-control" name="subprj_Incvalue_SW" id="subprj_Incvalue_SW" placeholder="0.00" readonly>
                                    <div class="col-md-12" id="errorsprjBamount" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="sprjBamountmsg"></strong>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="jobodrnum">Job Order Number <span class="field_mandatory">*</span></label>
                                    <select class="form-control select2" name="jobodrnum" id="jobodrnum" onchange="gtinamnt()"> <!--Sreedhar update for Workupdate venodr / 8-11-2023 --->
                                        <?php
                                        $joquery = mysqli_query($con, "SELECT a.jon FROM `prj_joborder_req` a INNER JOIN `prj_joborder_req_dtls` b ON (a.uniqval = b.uniqcode) WHERE a.vendor='$vendornm' AND a.proj_id='$prjnm' AND b.sub_proj_id='$subprjid'  AND a.jon !=''  AND a.app_status='1' AND a.block_req_raise !='1' AND a.raise_reqs!='1'  GROUP BY a.jon ");
                                        echo "<option value=''> --- Select Job Order --- </option>";
                                        if (mysqli_num_rows($joquery) > 0) {
                                            while ($res = mysqli_fetch_object($joquery)) {
                                                $jon = $res->jon;
                                                $selected = ($jon == $jobodrnum) ? 'selected' : '';
                                                echo "<option value='$jon' $selected>JO- $jon</option>";
                                            }
                                        } else {
                                            echo "<option value=''> --- No Job-Order available --- </option>";
                                        }
                                        ?>
                                    </select>
                                    <div class="col-md-12" id="errorjobodrnum" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="jobodrnummsg"></strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="jobodrval">Job Order Value</label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                        <?php
                                        $jobalanceQ = mysqli_query($con, "SELECT a.id, a.proj_id, a.vendor, a.uniqval, a.jon,a.joborder_type, a.second_stage_approve, b.id, b.sub_proj_id, b.work_descp, SUM(b.total) AS Joval FROM `prj_joborder_req` a INNER JOIN `prj_joborder_req_dtls` b ON (a.uniqval = b.uniqcode) WHERE a.vendor='$vendornm' AND a.proj_id='$prjnm' AND b.sub_proj_id='$subprjid' AND a.jon='$jobodrnum' GROUP BY a.jon");

                                        $result = mysqli_fetch_object($jobalanceQ);
                                        if ($result) {
                                            $jobOrderValue = $result->Joval ?: '0.00';
                                            $uniCode = $result->uniqval;
                                            $joborder_type = $result->joborder_type;
                                        } else {
                                            $jobOrderValue = '0.00';
                                            $uniCode = 0;
                                            $joborder_type = 0;
                                        }
                                        ?>
                                        <input type="text" class="form-control" name="jobodrval" id="jobodrval" value="<?php echo $jobOrderValue; ?>" placeholder="Job Order Amount" data-toggle="modal" data-target="#myModal2" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="joCashValue">Job Order Cash Value <span class="text-danger">(Click On value for More Details)</span></label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                        <?php
                                        $joVlueDif = mysqli_query($con, "SELECT x.lc_amnt, x.trade_amnt,x.chque_amnt,x.crdt_amnt,x.advnc_amt,x.intrm_amt,x.final_amt,x.total_amnt FROM `prj_joborder_lc` x INNER JOIN prj_joborder_req y ON x.uniqcode = y.uniqval WHERE  y.jon='$jobodrnum' ");

                                        $result2 = mysqli_fetch_object($joVlueDif);
                                        if ($result2) {
                                            $lc_amnt = $result2->lc_amnt ?: '0.00';
                                            $trade_amnt = $result2->trade_amnt ?: '0.00';
                                            $chque_amnt = $result2->chque_amnt ?: '0.00';
                                            $crdt_amnt = $result2->crdt_amnt ?: '0.00';
                                            $advnc_amt = $result2->advnc_amt ?: '0.00';
                                            $intrm_amt = $result2->intrm_amt ?: '0.00';
                                            $final_amt = $result2->final_amt ?: '0.00';
                                            $total_amnt = $result2->total_amnt ?: '0.00';

                                            $jobOrderCashValue = $crdt_amnt + $advnc_amt + $intrm_amt + $final_amt;
                                        } else {
                                            $lc_amnt = 0.00;
                                            $trade_amnt = 0.00;
                                            $chque_amnt = 0.00;
                                            $crdt_amnt = 0.00;
                                            $advnc_amt = 0.000;
                                            $intrm_amt = 0.000;
                                            $final_amt = 0.000;
                                            $total_amnt = 0.000;

                                            $jobOrderCashValue = 0.000;
                                        }
                                        ?>
                                        <input type="text" class="form-control pointer-cursor" name="joCashValue" id="joCashValue" value="<?php echo $jobOrderCashValue;?>" placeholder="Job Order Cash Amount" data-toggle="modal" data-target="#myModal2" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12"><!-- Sreedhar added this one new part as per requirent modification -->
                                <div class="form-group">
                                    <label for="jobCrlimit">Job Order Credit Limit :</label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                        <input type="text" class="form-control" name="jobCrlimit" id="jobCrlimit" onclick="extractDetails(2, 'jobCrlimit')" value="" data-toggle="modal" data-target="#myModal2" readonly>
                                        <input type="hidden" name="jocrlimid" id="jocrlimid">
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="workval">Work Value</label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                        <input type="text" name="workval" id="workval" class="form-control" placeholder="0.00" value="" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="invcval">Invoice Value</label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                        <input type="text" name="invcval" id="invcval" class="form-control" placeholder="Invoice Value" onclick="extractDetails(2, 'invcval')" value="" data-toggle="modal" data-target="#myModal2" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="prosAmnt">Inprocess Amount (Job Order)</label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                        <input type="text" name="prosAmnt" id="prosAmnt" class="form-control" placeholder="Payment Processed" onclick="ImpsDetailsModal('', 'JoWiseDetailsView')" value="" data-toggle="modal" data-target="#myModal2" placeholder="0.00" readonly>
                                        <input type="hidden" name="JoWisPayrqPen" id="JoWisPayrqPen">
                                        <input type="hidden" name="directDbitJo" id="directDbitJo">
                                        <input type="hidden" name="discountingJo" id="discountingJo">
                                        <input type="hidden" name="bnkingImpPending" id="bnkingImpPending">
                                        <input type="hidden" name="JoWisPayAssignPen" id="JoWisPayAssignPen">
                        
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="paidamt">Paid amount against(Job Order)</label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                        <input type="text" name="paidamt" id="paidamt" class="form-control" value="" placeholder="0.00" readonly>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="amtpend">Balance (Job Order)</label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                        <input type="text" name="amtpend_Sw" id="amtpend_Sw" class="form-control" value="" placeholder="0.00" readonly>
                                        <input type="hidden" name="amtpend" id="amtpend">
                                    </div>
                                    <div class="col-md-12" id="errorjobl" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="jobalnmmsg"></strong>
                                    </div>
                                </div>
                            </div>
                            <?php if ($emergency_pay == '1') { ?>
                                <div class="col-lg-9 col-md-6 col-sm-6 col-xs-12" id="urgent">
                                    <label for="note" style="color:red"> ** Note :</label>
                                    <label for=""> Job Order Balance = </label> <label style="color:darkred"> ( </label>Job Order Value <label style="color:red"> - </label> <label style="color: #1cbb0e;"> ( </label> JO_Inprocess_Amount <label style="color:red"> + </label> JO_Paid_Amount <label style="color: #1cbb0e;"> ) </label> <label style="color:darkred"> ) </label>
                                </div>
                            <?php } else { ?>
                                <div class="col-lg-9 col-md-6 col-sm-6 col-xs-12">
                                    <label for="note" style="color:red"> ** Note :</label>
                                    <label for=""> Job Order Balance = </label> <label style="color:darkred"> ( </label> <label style="color: #1cbb0e;"> ( </label> JO_Credit_Limit <label style="color:red"> + </label> Invoice_Value <label style="color: #1cbb0e;"> ) </label> <label style="color:red"> - </label> <label style="color: #1cbb0e;"> ( </label> JO_Inprocess_Amount <label style="color:red"> + </label> JO_Paid_Amount <label style="color: #1cbb0e;"> ) </label> <label style="color:darkred"> ) </label>
                                </div>
                            <?php } ?>
                        </div>
                        <!-- BMS Wise payment details code started hear this only for Page 1st time loade after jo change it will came from get_subproj.php -->
                        <div class="p-3" id="showSubPrj">
                            <div class="col-lg-12 pb-0">
                                <h6><strong style="color: #2bc59b;">BMS Detials Sub Project Wise : </strong></h6>
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="bg-primary">
                                            <tr>
                                                <th class="text-center">Sub Project <span class="field_mandatory">*</span></th>
                                                <th class="text-center">BMS <span class="field_mandatory">*</span></th>
                                                <th class="text-center">Work Desc (Alias)</th>
                                                <th class="text-center">BMS Value</th>
                                                <th class="text-center">Inprocess Amount</th>
                                                <th class="text-center">Paid</th>
                                                <th class="text-center">Balance</th>
                                                <th class="text-center">Request Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <select class="form-control" name="subprjid" id="subprjid">
                                                        <option value="">-Sub-Project-</option>
                                                        <?php
                                                        $squery = mysqli_query($con, "SELECT id, spname FROM `prj_subproject` WHERE pid = '$prjnm' ORDER BY spname ASC");
                                                        $row = mysqli_num_rows($squery);
                                                        echo "<option value=''> --- Select Sub-Project --- </option>";
                                                        if ($row > 0) {
                                                            while ($res = mysqli_fetch_object($squery)) {
                                                                $id = $res->id;
                                                                $spname = $res->spname;
                                                                $selected = ($subprjid == $id) ? 'selected' : '';
                                                                echo "<option value='$id' $selected>$spname</option>";
                                                            }
                                                        } else {
                                                            echo "<option value=''>No sub-projects available</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                    <div class="col-md-12" id="errorsubprjid" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 11px;" id="subprjidmsg"></strong>
                                                    </div>
                                                </td>
                                                <td>
                                                    <select class="form-control" name="bmsid" id="bmsid">
                                                        <?php
                                                        $bmsqr = mysqli_query($con, "SELECT bm FROM `prj_joborder_req_dtls` WHERE `sub_proj_id`='$subprjid' AND `uniqcode`='$uniCode'");

                                                        if (mysqli_num_rows($bmsqr) > 0) {
                                                            echo "<option value=''>--- Pick A BMS ---</option>";

                                                            while ($fthbms = mysqli_fetch_object($bmsqr)) {
                                                                $tablename = ($joborder_type == 2 || $joborder_type == 3 || $joborder_type == 6) ? 'prj_sub_bms_rate' : 'prj_sub_bms';
                                                                $bmsid = $fthbms->bm;

                                                                $bmsnmqr = mysqli_query($con, "SELECT sub_bms FROM `$tablename` WHERE `id`='$bmsid'");
                                                                if ($bmsnmqr && mysqli_num_rows($bmsnmqr) > 0) {
                                                                    $bmsnm = mysqli_fetch_object($bmsnmqr);
                                                                    $selected = ($bmsid == $bmsidedit) ? 'selected' : ''; // Fixed selected attribute
                                                                    echo "<option value='$bmsid' $selected>";
                                                                    echo !empty($bmsnm->sub_bms) ? $bmsnm->sub_bms : "Name Not Available";
                                                                    echo "</option>";
                                                                }
                                                            }
                                                        } else {
                                                            echo "<option value=''>No BMS Found</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                    <div class="col-md-12" id="errorbmsid" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 11px;" id="bmsidmsg"></strong>
                                                    </div>
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control" name="work_desc" id="work_desc" placeholder="Work Description" value="<?php echo $work_desc; ?>" readonly>
                                                </td>
                                                <td>
                                                    <div class="input-group">
                                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                        <input type="text" class="form-control" name="bmsValue" id="bmsValue" value="<?php echo $bmsValue; ?>" placeholder="Sub-Project Value" readonly>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="input-group">
                                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                                                        <input type="text" class="form-control" name="inprocess_amount" id="inprocess_amount" placeholder="Inprocess Amount" onclick="ImpsDetailsModal('', 'bmsWiseDetails')" data-toggle="modal" data-target="#myModal2" value="" readonly>
                                                        <input type="hidden" class="form-control" name="totalPendingAmount" id="totalPendingAmount" value="" readonly>
                                                        <input type="hidden" class="form-control" name="AssignPendingAmount" id="AssignPendingAmount" value="" readonly>
                                                        <input type="hidden" class="form-control" name="bankingImportPending" id="bankingImportPending" value="" readonly>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="input-group">
                                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                        <input type="text" class="form-control" name="amt_paid" id="amt_paid" placeholder="Total Amount paid" value="<?php echo $amt_paid; ?>" readonly>
                                                    </div>
                                                </td>

                                                <td>
                                                    <div class="input-group">
                                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                        <input type="text" class="form-control" name="remain_bal" id="remain_bal" placeholder="Remaining Balance" value="<?php echo $remain_bal; ?>" readonly>
                                                    </div>
                                                </td>
                                                <?php if ($joborder_type != '2') { ?>
                                                    <td>
                                                        <div class="input-group">
                                                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                            <input type="text" class="form-control" name="req_amt" id="req_amt" value="<?php echo $req_amt; ?>" placeholder="Request Amount" onblur="getvendorrequest(), validateNumber()" autocomplete="off">
                                                        </div>
                                                        <div class="col-md-12" id="errorreq_amt" style="display:none;" align="center">
                                                            <strong style="color:red;font-size: 11px;" id="req_amtmsg"></strong>
                                                        </div>
                                                    </td>
                                                <?php } else { ?>
                                                    <td>
                                                        <div class="input-group">
                                                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                            <input type="text" class="form-control" name="req_amt" id="req_amt" value="<?php echo $req_amt; ?>" placeholder="Request Amount" autocomplete="off" onblur="validateNumber()">
                                                        </div>
                                                        <div class="col-md-12" id="errorreq_amt" style="display:none;" align="center">
                                                            <strong style="color:red;font-size: 11px;" id="req_amtmsg"></strong>
                                                        </div>
                                                    </td>
                                                <?php } ?>
                                            </tr>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label for="reqmsg" style="color: #d78b01;">Message <span class="field_mandatory">*</span></label>
                                    <textarea class="form-control" name="reqmsg" id="reqmsg" placeholder="Any Message" autocomplete="off" rows="3" style="resize: none;"></textarea>
                                </div>
                                <div class="col-md-12" id="errorreqmsg" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 10px;" id="reqmsgmsg"></strong>
                                </div>
                            </div>


                        </div>
                        <div class="col-lg-12 mb-2">
                            <div class="form-group">
                                <input type="submit" name="paysbmt" id="paysbmt" value="Update" class="btn btn-success mr-2" disabled style="margin-top: 15px; float: right; display: block;">
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </form>

        <!-- approval history taril  -->

        <div class="row">
            <div class="panel panel-default" style="margin-bottom: 8px;">
                <div class="panel-heading bg-dark"><strong>Approval Trail</strong></div>
                <div class="panel-body" id="table-container" style="padding: 5px;">
                    <table class="table table-bordered table-fixed thead" id="example2" style="margin-bottom: 0px;">
                        <thead>
                            <tr>
                                <th class="bg-dark">Sl.NO</th>
                                <th class="bg-dark">Stage Remark</th>
                                <th class="bg-dark">Action By</th>
                                <th class="bg-dark">Message/Instructions</th>
                                <th class="bg-dark">Date</th>
                                <th class="bg-dark">Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            $msgqr = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$payreq_id' ORDER BY x.id ASC");
                            while ($getmsg = mysqli_fetch_object($msgqr)) {
                                $approveTime = $getmsg->created_on;
                                $newapproveTime = date('h:i A', strtotime($approveTime));
                                $newdate = date('Y-m-d', strtotime($approveTime)); // Correct date format
                            ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $getmsg->stage_remark ? $getmsg->stage_remark : 'Not Available'; ?></td>
                                    <td><?php echo $getmsg->fullname; ?></td>
                                    <td><?php echo $getmsg->reqaprvlmsg; ?></td>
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
        <!-- End of histtory trail code -->
        <div id="loader" style="display:none">
            <div id="preloader-background">
                <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in">
                    <image x="0px" y="0px" width="70px" height="70px" xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" />
                </svg>
            </div>
        </div>
    </div>

</div>



<?php include("popupfordetilsview.php"); // new code by Sreedhar start form hear for work update realted work 9-11-23 
?>
<!-- /#wrapper -->
<?php include('../../../new_footer.php'); ?>

<!--paymnt Details Script New (Sreedhar)-->
<script>
    var count = 0;
    $(document).ready(function() {
        startclock();
        $("#loader").css('display', 'block');
        var vndrid = "<?php echo $vendornm; ?>"
        var Suproject_id = "<?php echo $subprjid; ?>";
        var project_id = "<?php echo $prjnm; ?>";
        var Jo_id = "<?php echo $jobodrnum; ?>";

        var blngmsid = $("#bmsid").val();
        var jobodrnum = $("#jobodrnum").val();

        $('.openjobordermodal').on('click', function() {
            var jobid = $(this).data("jobid");
            $.ajax({
                type: 'POST',
                url: "<?php echo SITE_URL; ?>/basic/finance/payment_includes/joborder_details.php",
                data: {
                    jobid: jobid
                },
                cache: false,
                beforeSend: function() {
                    $('.loader').show(); // Assuming that you have some loader defined
                },
                success: function(html) {
                    $("#JoModalHead").html('Job Order Details');
                    $("#joborderopenmodal").find(".jobodermodal").empty();
                    $("#joborderopenmodal").find(".jobodermodal").append(html);
                },
            });
        });

        FetchVendorDetailsVw(vndrid);
        prjChnageFunVw(project_id);
        subprjChangeFunVw(Suproject_id, project_id, vndrid);
        fetchJoBasisVw(Jo_id, project_id, Suproject_id, vndrid);
        fetchBMSVw(Suproject_id, blngmsid, Jo_id);
    });

    function FetchVendorDetailsVw(vndrid) {
        if (vndrid != "") {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                data: {
                    action: 'getProject&value',
                    vendornm: vndrid,
                    pageType: $("#EditpageId").val(),
                },
                type: 'POST',
                success: function(response) {
                    var resp = JSON.parse(response);
                    var crditl = resp.crdtlmt;
                    if (crditl == 'NA') crditl = 0;
                    if (parseFloat(crditl) > 0) {
                        crditl = parseFloat(crditl).toFixed(2);
                        crditl += ' Cr';
                    }
                    $("#vndCrlimitValue").val(crditl);
                    $("#VendorcrlimitID").val(resp.crdtlmtid);

                    $('.getdetails').load('<?php echo SITE_URL; ?>/basic/finance/payment_request/vendor/getbeneficiary_details.php?requesttype=' + "vendor" + '&id=' + vndrid + '&subtype=' + 2).fadeIn('fast');
                }
            });
            $.ajax({ // This part will return you the Inpgoregss amount vendor basis and Debit credit balance
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                data: {
                    action: 'totalamtreqVendorBasis',
                    vnd_id: vndrid,
                    pageType: $("#EditpageId").val(),
                },
                type: 'POST',
                success: function(response) {
                    var parsedResponse = JSON.parse(response);
                    var DirectDebitPendingPay = parsedResponse.DirectDebitPendingPay; // Direct Debit Payment JO with Ledger & Ledger
                    var ReqPendingAmountAdj = parsedResponse.ReqPendingAmountAdj; // Adjustment Entry Pending (Work Vendor)
                    var ReqPendingAmountJrnlExp = parsedResponse.ReqPendingAmountJrnlExp; // Journal Expense Payment Pending (Work Vendor)
                    var TotPendingPayReq = parsedResponse.TotPendingPayReq; // Payment request pending (Vendor & Work Vendor)
                    var TotPendingPayAssign = parsedResponse.TotPendingPayAssign; // Payment Assignment Pending (Vendor & Work Vendor)
                    var TotPending4BankImport = parsedResponse.TotPending4BankImport; // Pending for banking Import (Approved PayReq - Assign Approved Payments)
                    var debitCrdit = parsedResponse.debitCrdit; // Overall Debit Credit balance (payments & Invoices for the Vendor)
                    var TotInprocss4Vendor = parsedResponse.TotInprocss4Vendor; // (PaymentReq Pending + Assignment Pending)
                    var VendBalance = parsedResponse.VendBalance; // (PaymentReq Pending + Assignment Pending)

                    var vnd_cr_limit = $("#vndCrlimitValue").val();
                    var vnd_cr_limit = extractInteger(vnd_cr_limit);

                    vend_balance = Number(vnd_cr_limit) + Number(VendBalance);
                    if (debitCrdit == 0) {
                        debitCreditFrmted = parseFloat(debitCrdit).toFixed(2); // No prefix for 0
                    } else if (debitCrdit > 0) {

                        debitCrdit = parseFloat(debitCrdit).toFixed(2); // Format to 2 decimal places
                        debitCreditFrmted = debitCrdit + ' Cr'; // Append 'Cr' for positive balance
                    } else {
                        debitCreditFrmted = Math.abs(debitCrdit); // Absolute value for negative numbers
                        debitCreditFrmted = parseFloat(debitCreditFrmted).toFixed(2); // Format to 2 decimal places
                        debitCreditFrmted += ' Dr'; // Append 'Dr' for negative balance
                    }

                    if (TotInprocss4Vendor == 0) {
                        TotInprocss4Vendor = parseFloat(TotInprocss4Vendor).toFixed(2);
                    } else {
                        let suffix2 = ' Dr';
                        TotInprocss4Vendor = parseFloat(TotInprocss4Vendor).toFixed(2) + suffix2;
                    }

                    $("#dt_cr_bal").val(debitCreditFrmted);
                    $("#vdt_cr_bal").val(debitCrdit);
                    $("#totInprocessVend").val(TotInprocss4Vendor);
                    $("#pendingtoApprove").val(TotPendingPayReq);
                    $("#pendingtoAsign").val(TotPendingPayAssign);
                    $("#bankimport").val(TotPending4BankImport);
                    $("#AdjPending").val(ReqPendingAmountAdj);
                    $("#JrnlExpPending").val(ReqPendingAmountJrnlExp);
                    $("#directDbitJoL").val(DirectDebitPendingPay);

                    $("#balance_vend").val(vend_balance);
                    let formattedBalance = Math.abs(vend_balance); // Absolute value for balance
                    formattedBalance = parseFloat(formattedBalance).toFixed(2); // Format to 2 decimal places
                    let suffix = vend_balance < 0 ? ' Dr' : ' Cr'; // Add suffix based on balance
                    formattedBalance += vend_balance === 0 ? '' : suffix; // No suffix if balance is 0
                    $("#balance_vend_Sw").val(formattedBalance);
                    LoaderCloseOf();
                }
            })
        }
    }

    function prjChnageFunVw(prjid) {
        if (prjid != "") {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                data: {
                    action: 'Get_Subprojects',
                    prjnm: prjid,
                    pageType: $("#EditpageId").val(),
                },
                type: 'POST',
                success: function(response) {
                    var data = JSON.parse(response);
                    $("#ptype").val(data.ptype);
                    // $("#org_name_id").val(data.OrgId);
                    LoaderCloseOf();
                }
            });
        }
    }

    function subprjChangeFunVw(Suproject_id, project_id, vndrid) {
        if (project_id != "") {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                data: {
                    action: 'getProjectReportValueNew',
                    Sp_id: Suproject_id,
                    p_id: project_id,
                    pageType: $("#EditpageId").val(),
                    requestType: 'Vendor'
                },
                type: 'POST',
                success: function(response) {
                    $("#Loader").html('');

                    // Parse the JSON response
                    var parsedResponse = JSON.parse(response);

                    // ==========================================
                    // 1. PROJECT DETAILS (From ProjectDtls array)
                    // ==========================================
                    $("#subprj_value").val(parsedResponse.ProjectDtls.project_value);
                    $("#SprjCrL").val(parsedResponse.ProjectDtls.credit_amount);
                    $("#SprjCrLId").val(parsedResponse.ProjectDtls.CrLimitID);
                    $("#sprjOveralCollection").val(parsedResponse.ProjectDtls.totalCollAmt);

                    // ==========================================
                    // 2. THE MAIN TOTALS (From totals array)
                    // ==========================================
                    // Your A, B, C, D metrics
                    $("#totInprcesAmntSubprjwise").val(parsedResponse.totals.A_GrandTotalPending);
                    $("#totPenPayreqSubprjWise").val(parsedResponse.totals.B_PendingRequests);
                    $("#H_PendingChequeEntry").val(parsedResponse.totals.H_PendingChequeEntry); //Newly did 16-04-2026
                    $("#I_ApprovedChequeEntryNotIssued").val(parsedResponse.totals.I_ApprovedChequeEntryNotIssued); //Newly did 16-04-2026
                    $("#totPenBankImpSubprjWise").val(parsedResponse.totals.C_PendingBankingImport);
                    $("#totPenPayAsignSubprjWise").val(parsedResponse.totals.D_PendingAssignment);

                    // The Overall Balances
                    $("#subprj_Incvalue").val(parsedResponse.totals.GrandTotSuprjBalance);
                    $("#subprj_Incvalue_SW").val(parsedResponse.totals.GrandTotSuprjBalance_SW);

                    // The Dr/Cr Balances
                    $("#sprjDRCRbalance").val(parsedResponse.totals.sprjWiseDRCRBalance);
                    $("#sprjDRCRbalance_sw").val(parsedResponse.totals.sprjWiseDRCRBalance_sw);

                    // Total Paid Amount (Mapped to our new G_ApprovedAssignment variable)
                    $("#sprjOveralPaidAmount").val(parsedResponse.totals.G_ApprovedAssignment);

                    // ==========================================
                    // 3. DEBUG LEDGER SAVING (For Note 2!)
                    // ==========================================

                    sessionStorage.setItem("financial_debug_ledger", JSON.stringify(parsedResponse.debug_ledger));
                    LoaderCloseOf();
                }
            });
        }
    }

    function fetchJoBasisVw(j_o_no, p_no, Suproject_id, vnd_id) {
        // alert(vnd_id);
        var type = $('#emergency').val();
        if (j_o_no != '') {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                data: {
                    action: 'inv_amnt',
                    j_o_no: j_o_no,
                    p_no: p_no,
                    vnd_id: vnd_id,
                    pageType: $("#EditpageId").val(),
                },
                type: 'POST',
                success: function(response) {
                    var parsedResponse = JSON.parse(response);

                    // Assigning parsed values and ensuring default values for null cases
                    var value1 = parsedResponse.value1 || 0; // Default to 0 if null
                    var value3 = parseFloat(parsedResponse.value3) || 0; // Ensure value is a number, default to 0
                    var value4 = parsedResponse.value4; // JO Credit limit ID
                    var value5 = parseFloat(parsedResponse.value5) || 0; // Default to 0 if null
                    var value6 = parseFloat(parsedResponse.value6) || 0; // Default to 0 if null
                    var value7 = parseFloat(parsedResponse.value7) || 0; // Default to 0 if null
                    var value8 = parseFloat(parsedResponse.value8) || 0; // Default to 0 if null
                    var value90 = parseFloat(parsedResponse.value90) || 0; // Ensure it's a number
                    
                    var directDbitJo = parseFloat(parsedResponse.directDbitJo) || 0; // Ensure it's a number
                    var AssignPendingAmountVenJob = parseFloat(parsedResponse.AssignPendingAmountVenJob) || 0;
                    var JObReqPendingAmountV = parseFloat(parsedResponse.JObReqPendingAmountV) || 0;
                    var disReqPending = parseFloat(parsedResponse.DisCounintgReqPending)
                    
                    
                    var AlertType = parsedResponse.JoCreditLimitAlert;
                    
                    if(AlertType =='1'){
                        alert('This Job Order Number is already canceled or a cancellation has been requested. In this case, the job order credit limit will automatically be considered as zero (0).');
                    }

                    // Setting values in the input fields
                    $("#invcval").val(value1); // Vendor invoice value based on JO
                    $("#jobCrlimit").val(value3.toFixed(2)); // Job order credit limit
                    $("#jocrlimid").val(value4); // Jo Crlimit id
                    $("#workval").val(value5.toFixed(2)); // Job work value
                    $("#JoWisPayrqPen").val(JObReqPendingAmountV.toFixed(2)); // Total Payment request pending Jo wise
                    $("#JoWisPayAssignPen").val(AssignPendingAmountVenJob.toFixed(2)); // Total amount Assignment Pending Jo wise
                    $("#prosAmnt").val(value6.toFixed(2)); // Total in-process amount Job order wise
                    $("#paidamt").val(value7.toFixed(2)); // Total paid amount Job order wise
                    $("#directDbitJo").val(directDbitJo.toFixed(2)); // Total paid amount Job order wise
                    $("#bnkingImpPending").val(value90.toFixed(2)); // Banking import pending JO basis
                    
                    $("#discountingJo").val(disReqPending.toFixed(2)); // Total Discounting  request pending Jo wise

                    var JOValue = parseFloat($("#jobodrval").val()) || 0; // Ensure JOValue is a number
                    var joCashValue = parseFloat($("#joCashValue").val()) || 0; // Ensure JO Cash value is a number
                    // Calculating balance
                    var joCrvalueAndInvValue = (value1 + value3)
                    if (type == '1') {
                        var jobalance = joCashValue - (value6 + value7);
                        $("#amtpend").val(jobalance.toFixed(2)); // Balance amount Job Order wise (#Eligible Amount to raise)
                        if (jobalance < 0) {
                            jobalance = Math.abs(jobalance).toFixed(2); // Format to 2 decimal places
                            jobalance += ' Dr'; // Append Dr for negative values
                        } else if (jobalance > 0) {
                            jobalance = jobalance.toFixed(2); // Format to 2 decimal places
                            jobalance += ' Cr'; // Append Cr for positive values
                        } else {
                            jobalance = jobalance.toFixed(2); // Format to 2 decimal places if zero
                        }
                        // Setting formatted jobalance
                        $("#amtpend_Sw").val(jobalance); // Balance amount Job Order wise (#Eligible Amount to raise)
                    } else if (type != '1' && joCashValue < joCrvalueAndInvValue) {
                        var jobalance = joCashValue - (value6 + value7);
                        $("#amtpend").val(jobalance.toFixed(2)); // Balance amount Job Order wise (#Eligible Amount to raise)
                        if (jobalance < 0) {
                            jobalance = Math.abs(jobalance).toFixed(2); // Format to 2 decimal places
                            jobalance += ' Dr'; // Append Dr for negative values
                        } else if (jobalance > 0) {
                            jobalance = jobalance.toFixed(2); // Format to 2 decimal places
                            jobalance += ' Cr'; // Append Cr for positive values
                        } else {
                            jobalance = jobalance.toFixed(2); // Format to 2 decimal places if zero
                        }
                        // Setting formatted jobalance
                        $("#amtpend_Sw").val(jobalance); // Balance amount Job Order wise (#Eligible Amount to raise)
                    } else {
                        $("#amtpend").val(value8.toFixed(2)); // Balance amount Job Order wise (#Eligible Amount to raise)

                        if (value8 < 0) {
                            value8 = Math.abs(value8).toFixed(2); // Format to 2 decimal places
                            value8 += ' Dr'; // Append Dr for negative values
                        } else if (value8 > 0) {
                            value8 = value8.toFixed(2); // Format to 2 decimal places
                            value8 += ' Cr'; // Append Cr for positive values
                        } else {
                            value8 = value8.toFixed(2); // Format to 2 decimal places if zero
                        }
                        // Setting formatted value8
                        $("#amtpend_Sw").val(value8); // Balance amount Job Order wise (#Eligible Amount to raise)
                    }
                    
                    LoaderCloseOf();
                }
            })
        } else {
            $("#loader").css('display', 'block');
            alert('Something went wrong');
        }
    }

    function fetchBMSVw(subprj, blngmsid, jobodrnum) {
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
            data: {
                action: 'BMSvalueWithDetils',
                subprjid: subprj,
                bmsid: blngmsid,
                jobodrnum: jobodrnum,
                joucd: '<?php echo $uniCode; ?>',
                pageType: '<?php echo $prid; ?>',
            },

            type: 'POST',
            success: function(response) {
                var resp = $.trim(response);
                var workval = resp.split("#");
                $("#work_desc").val(workval[0]);
                $("#bmsValue").val(workval[1]);
                $("#inprocess_amount").val(workval[2]);
                $("#amt_paid").val(workval[3]);
                $("#remain_bal").val(workval[4]);
                //   for the Modal View 
                $("#totalPendingAmount").val(workval[5]);
                $("#AssignPendingAmount").val(workval[6]);
                $("#bankingImportPending").val(workval[7]);
            }
        });
    }

    function LoaderCloseOf() {
        count++;
        if (count == 4) {
            $("#paysbmt").prop("disabled", false);
            setTimeout(function() {
                $("#loader").css('display', 'none');
            }, 4000);

        }
    }
</script>
<!-- end of Payment details script -->

<!--  Script section -->
<script>
    $(document).ready(function() {
        $('.select2').select2();
        $('#backButton').on('click', navigateBack);
        ezoom.onInit($('#imgDiv img'), {
            hideControlBtn: false,
            onClose: function(result) {
                console.log(result);
            },
            onRotate: function(result) {
                console.log(result);
            },
        });
        document.addEventListener('contextmenu', function(e) {
            // alert('Right Cliks Not Allowed')
            e.preventDefault();
        });
    });

    function navigateBack(event) {
        event.preventDefault();
        var previousPageURLs = sessionStorage.getItem('previousPageURLPmtV');
        if (previousPageURLs) {
            window.location.href = previousPageURLs;
        } else {
            <?php
            $redirectUrl = '';
            if ($previous == 'lst1') {
                $redirectUrl = '../mngmypayreq.php';
            } else if ($previous == 'lst2') {
                $redirectUrl = '../mngpayrequest.php';
            } else if ($previous == 'lst3') {
                $redirectUrl = SITE_URL . "/basic/finance/Pending_apvl_payReq/Vendor_payRequest.php";
            } else if ($previous == 'lst4') {
                $redirectUrl = SITE_URL . "/basic/approvals/pendingapprovals.php";
            } else {
                $redirectUrl = SITE_URL . "/basic/index.php";
            }
            echo "window.location.href = '" . addslashes($redirectUrl) . "';";
            ?>
        }
    }
</script>
<!-- Validation sccript with the submision -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $("#paysbmt").click(function(event) {
            event.preventDefault(); // Prevent default form submission

            var vendornm = $("#vendornm").val().trim();
            var prjnm = $("#prjnm").val().trim();
            var subPrj = $("#subPrj").val().trim();
            var subprj_Incvalue = parseFloat($("#subprj_Incvalue").val()) || 0;
            var jobodrnum = $("#jobodrnum").val().trim();
            var subprjid = $("#subprjid").val().trim();
            var bmsid = $("#bmsid").val().trim();
            var reqmsg = $("#reqmsg").val().trim();
            var reqamnt = parseFloat($("#req_amt").val()) || 0;
            var ptype = $("#ptype").val();
            var jobal = parseFloat($("#amtpend").val()) || 0;
            var vendbal = parseFloat($("#balance_vend").val()) || 0;
            var request_type_value = $('#emergency').val();

            var org_name_id = $("#org_name_id").val();
            // Reset error messages
            $(".error-message").hide();
            $("input, select, textarea").css("border", "");

            // Validation
            if (vendornm === '') return showError("#vendornm", "#vendornmmsg", "! Pick The Vendor Name");
            if (org_name_id == '' || org_name_id == '0') return showError("#req_amt", "#req_amtmsg", "! Organisation Name Required ! Organisation Id is Zero");

            if (prjnm === '') return showError("#prjnm", "#prjnmmsg", "! Pick A Project Name");
            if (subPrj === '') return showError("#subPrj", "#SubPrjNmmsg", "! Pick The Sub-Project Name");
            if (jobodrnum === '') return showError("#jobodrnum", "#jobodrnummsg", "! Pick A Job Order Number");
            if (subprjid === '') return showError("#subprjid", "#subprjidmsg", "! Pick A Sub Project");
            if (bmsid === '') return showError("#bmsid", "#bmsidmsg", "! Pick A BMS");

            if (reqamnt == 0 || reqamnt < 0) return showError("#req_amt", "#req_amtmsg", "! Request amount Can not be Zero ! ");
            if (reqamnt > jobal) return showError("#req_amt", "#req_amtmsg", "! Request amount is greater than Job Order Balance");
            if (request_type_value != '1' && reqamnt > vendbal) return showError("#req_amt", "#req_amtmsg", "! Request amount is greater than Vendor Balance");

            // This is Project Balance Checking validation doing Comment as per the Susnat sir on 20-05-2025     //# The Corportae type project there is no validation as per Gayatri mam instrustion removed on 21-04-2026
            if (request_type_value != '1' && reqamnt >= subprj_Incvalue ) { //&& ptype != 'Corporate' is removed  as all project Creidt limit is created 02-03-2026
                return showError("#req_amt", "#req_amtmsg", "! Request amount is greater than Project Balance");
            }





            if (reqmsg === '') return showError("#reqmsg", "#req_vendormsg", "! Message Required");

            $("#paysbmt").prop("disabled", true).text("Submitting...");

            var formData = new FormData(document.forms['form']); // Use named form reference
            $.ajax({
                url: "VendorPayreq_Update_handling.php",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $("#loader").html(`
                        <div id="preloader-background">
                            <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                            <svg id="centre-logo" width="0.833in" height="0.931in">
                                <image x="0px" y="0px" width="70px" height="70px" xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" />
                            </svg>
                        </div>
                    `);
                },
                success: function(response) {
                    setTimeout(function() {
                        $("#Loader").html('');
                    }, 1500);

                    try {
                        response = JSON.parse(response); // Parse JSON response safely
                    } catch (e) {
                        console.error("Invalid JSON response:", response);
                        Swal.fire({
                            position: "top-center",
                            icon: "error",
                            title: "Unexpected response from server",
                            showConfirmButton: true
                        }).then(() => location.reload()); // Refresh on invalid response
                        return;
                    }

                    var msg = response.message;
                    // alert(msg);
                    if (response.status === 'success') {
                        $("form[name='form']")[0].reset();
                        Swal.fire({
                            position: "top-center",
                            icon: "success",
                            title: msg,
                            showConfirmButton: true,
                            timer: 5000
                        }).then(() => window.location.href = "../mngmypayreq.php"); // Redirect on success

                    } else if (response.status === 'error') {
                        console.error("Server Error Message:", response.errLog);
                        Swal.fire({
                            position: "top-center",
                            icon: "warning",
                            title: msg,
                            showConfirmButton: true,
                            timer: 5000
                        }).then(() => location.reload()); // Refresh on error

                    }

                    setTimeout(() => {
                        window.location.href = "../mngmypayreq.php"
                    }, 3000);
                },
                error: function(xhr, status, error) {
                    console.error("Error submitting form:", xhr.responseText);
                    Swal.fire({
                        position: "top-center",
                        icon: "error",
                        title: "There was an error submitting the form. Please try again.",
                        showConfirmButton: true
                    }).then(() => location.reload()); // Refresh on AJAX error
                }
            });

        });

        // Function to display error messages
        function showError(inputSelector, msgSelector, msg) {
            $(msgSelector).html(msg).parent().show().delay(6000).fadeOut();
            $(inputSelector).css("border", "1px solid #ec1313").focus();
            $("#paysbmt").prop("disabled", false); // Re-enable button on validation failure
            return false;
        }
    });
</script>
<!-- Bms wise code  -->
<style>
    .field_mandatory {
        color: red;
    }
</style>

<script type="text/javascript">
    $(document).ready(function() {
        $("#subprjid").change(function() {
            var spid = $(this).val();
            if (spid != "") {
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/get_bms_dtls.php",
                    data: {
                        subprjid: spid,
                        joucd: <?php echo $uniCode; ?>,
                        jotype: <?php echo $joborder_type; ?>,
                        pageType: $("#EditpageId").val(),
                    },

                    type: 'POST',
                    success: function(response) {
                        var resp = $.trim(response);
                        $("#bmsid").html(resp);
                    }
                });
            } else {
                $("#bmsid").html("<option value=''>-BMS-</option>");
                $("#work_desc").val('');
                $("#bmsValue").val('');
                $("#inprocess_amount").val('');
                $("#amt_paid").val('');
                $("#remain_bal").val('');
                $("#totalPendingAmount").val('');
                $("#AssignPendingAmount").val('');
                $("#bankingImportPending").val('');
            }
        });

        //Get BMS Value As Per BMS Selection 
        $("#bmsid").change(function() {
            var subprj = $("#subprjid").val();
            var blngmsid = $("#bmsid").val();
            var jobodrnum = $("#jobodrnum").val();
            if (subprj != "" && blngmsid != "") {
                $.ajax({
                    url: "getdetailsonamnt.php",
                    data: {
                        action: 'BMSvalueWithDetils',
                        subprjid: subprj,
                        bmsid: blngmsid,
                        jobodrnum: jobodrnum,
                        joucd: <?php echo $uniCode; ?>,
                        pageType: '<?php echo $prid; ?>',

                    },

                    type: 'POST',
                    success: function(response) {
                        var resp = $.trim(response);
                        var workval = resp.split("#");
                        $("#work_desc").val(workval[0]);
                        $("#bmsValue").val(workval[1]);
                        $("#inprocess_amount").val(workval[2]);
                        $("#amt_paid").val(workval[3]);
                        $("#remain_bal").val(workval[4]);

                        $("#totalPendingAmount").val(workval[5]);
                        $("#AssignPendingAmount").val(workval[6]);
                        $("#bankingImportPending").val(workval[7]);
                    }
                });
            } else {
                $("#work_desc").val('');
                $("#bmsValue").val('');
                $("#inprocess_amount").val('');
                $("#amt_paid").val('');
                $("#remain_bal").val('');
                $("#totalPendingAmount").val('');
                $("#AssignPendingAmount").val('');
                $("#bankingImportPending").val('');
            }

        });

    });

    function getvendorrequest() {
        var remain_bal = $("#remain_bal").val();
        var req_amt = $("#req_amt").val();
        if (Number(req_amt) > Number(remain_bal)) {
            $("#req_amtmsg").html("! Request Amount Should be Less Than Or Equal To Balance fees");
            $("#errorreq_amt").show().delay(6000).fadeOut();
            $('#req_amt').css("border", "1px solid #ec1313");
            $('#req_amt').focus();
            return false;
        }
    }


    function validateNumber() {
        var inputField = document.getElementById("req_amt");
        var value = inputField.value.trim();
        if (!/^\d*\.?\d+$/.test(value)) {
            inputField.value = ""; // Clear the field if it's not a valid number
        }
    }
</script>