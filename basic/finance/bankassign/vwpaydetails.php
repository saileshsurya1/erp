<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../new_header.php');
require_once('../../workflownotif.php');
require_once('../../approvalmatrixfunction.php');

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

require_once('../dbFun.php');
$db = new Dbfun($con);

$sessionid = $_SESSION['ERP_SESS_ID'];
$history = "-1";
function getHeadName($con, $head_id)
{
    if (empty($head_id)) return '';
    $query = mysqli_query($con, "SELECT subtypenm FROM fin_grouping_subtype WHERE id='$head_id' LIMIT 1");
    if ($row = mysqli_fetch_assoc($query)) {
        return $row['subtypenm'];
    }
    return '';
}

?>
<title>View Payment Overview: Suryam Group</title>
<style>
    /* Ensure table body has a defined height for scrolling */
    @media screen and (max-width: 430px) {
        #wrapper {
            padding-top: 67px;
        }
    }


    .fixed-table-container {
        max-height: 550px;
        overflow-y: auto;
        border: 1px solid #ccc;
    }

    .fixed-table-container table {
        width: 100%;
        border-collapse: collapse;
    }

    .fixed-table-container thead {
        position: sticky;
        top: 0;
        z-index: 1;
    }

    .fixed-table-container th,
    .fixed-table-container td {
        text-align: center;
        /* Horizontal center alignment */
        vertical-align: middle !important;
        /* Vertical center alignment */
        padding: 5px !important;
        /* Adds spacing */
        border: 1px solid #ddd;
        /* Optional: Adds border */
    }

    .required-label::after {
        content: " *";
        color: red;
        font-weight: bold;
    }

    .divFildPCl {
        padding-left: 0px !important;
        padding-bottom: 5px;
    }

    .is-invalid {
        border-color: #dc3545 !important;
        background-color: #f8d7da !important;
    }

    .select2-selection.is-invalid {
        border-color: #dc3545 !important;
        background-color: #f8d7da !important;
    }
</style>

<link rel="stylesheet" href="custome_sty_Srp.css">

<div id="wrapper">
    <?php
    if (isset($_GET['bimpid'])) {
        $bimpid = $_GET['bimpid'];
        $entry_table_id = $_GET['peid'];

        $url = 'finance/bankassign/confirmation_approval.php';
        $menuid = getMenuById($con, $url);
        $total_aprv_stage = getTotalapprovalstage($con, $menuid);
    } else {
        echo "<script>alert('Something Went Wrong please try after Some time or Contact Support Team !') history.back()</script>";
    }



    $getimps = mysqli_query($con, "SELECT x.*, x.`id` as bnkimpid, c.statement_id, c.id as PayentId, c.payment_mode, z.accnm, a.organisation,c.trnscto,c.preqnum,c.confirmation_stage,c.confirmation_status,c.pay_approval_stat FROM `fin_banking_imports` x INNER JOIN `fin_payment_entry` c ON (c.`bnkimprt_id`= x.`id`) LEFT JOIN `fin_bankaccount` z ON (c.`bankacc_id`=z.`id` ) LEFT JOIN `prj_organisation` a ON (c.`orgnsn_name`=a.`id`) WHERE x.`id`='" . $bimpid . "'");
    $fetchimps = mysqli_fetch_object($getimps);

    // $display_trnscto = ($fetchimps->trnscto == 'Bank Transfer') ? 'Bank Transfer / Internal Fund Transfer': ($fetchimps->trnscto ?: 'Not Given');
    if ($fetchimps->trnscto == 'Bank Transfer') {
        $display_trnscto = 'Bank Transfer / Internal Fund Transfer';
    } elseif ($fetchimps->trnscto == 'Patty_Cash') {
        $display_trnscto = 'Petty Cash';
    } //1-10-26 start
    elseif ($fetchimps->trnscto == 'FD') {
        $display_trnscto = 'FD';
    }
    //1-10-26 end 
    elseif (empty($fetchimps->trnscto)) {
        $display_trnscto = 'Not Given';
    } else {
        $display_trnscto = $fetchimps->trnscto;
    }

    $stage = $fetchimps->confirmation_stage;
    $confirmation_status = $fetchimps->confirmation_status;
    $payment_mode = $fetchimps->payment_mode;
    $request_amount = '';
    $gettable = 'payment_assign_cnfm_htry';
    $colfield1 = 'parent_id';
    $colfield2 = 'stat_msg_by';
    $colfield3 = 'status';
    $project_id = '';
    $subproj_id = '';
    $stageColumnHistory = "aprvstg";
    $created_by = $fetchimps->frst_apprv;
    $dept_id = getdeptid($con, $created_by);
    $refdata1 = $entry_table_id;
    $approver_query = mysqli_query($con, "SELECT `stat_msg_by` FROM payment_assign_cnfm_htry WHERE  parent_id = '$entry_table_id' AND `status` = '4' ORDER BY `created_on` DESC LIMIT 1");
    $approver = mysqli_fetch_object($approver_query);
    $hold_byid = $approver->stat_msg_by;
    $orgn_id = '';
    $action_button_show = checkbutton($con, $menuid, $stage, $confirmation_status, $project_id, $subproj_id, $dept_id, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, $orgn_id);
    $empdtls = explode(',', $action_button_show);

    $tblid = "id"; // primary key of main table
    $refid = $entry_table_id;
    if ($confirmation_status == 0 && $fetchimps->pay_approval_stat == 2) {
        $Statusdetils = 'Approved';
    } elseif ($confirmation_status == 0 || $confirmation_status == 2) {
        $Statusdetils =  payliststatuswith($con, $menuid, $stage, $confirmation_status, $project_id, $subproj_id, $dept_id, $request_amount, $created_by, $gettable, $colfield1, $colfield2, $colfield3, $tblid, $refid, $stageColumnHistory, $orgn_id);
    } else {
        $Statusdetils = statuswithother($con, 'payment_assign_cnfm_htry', 'parent_id', $entry_table_id, $confirmation_status, 'stat_msg_by');
    }
    if ($confirmation_status == 0 && $fetchimps->pay_approval_stat == 2) {
        $status = 'Approved';
        $color = 'color: green';
    } elseif ($confirmation_status == '0') {
        $status = 'Request Raised';
        $color = 'color: Orange';
    } elseif ($confirmation_status != '1') {
        $status = getstatus($con, 'payment_assign_cnfm_htry', 'parent_id', $entry_table_id, 'stage_remark', 'status');
        $color = 'color: Red';
        $status = $status;
    } elseif ($confirmation_status == '1') {
        $status = 'Approved';
        $color = 'color: green';
    }
    ?>


    <div id="page-wrapper" style="overflow: hidden;">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success p-3 fw-bolder text-center"> View Payment Overview
                    <span class="float-right list_icon mt-1">
                        <!--1= pdf download & 2= Excel-->
                        <!-- <a href="journalExpenseVwPDFdown.php?id=<?Php echo $jrnlExpentryId; ?>" id="downBtn" target="_blank"><i class="fa-solid fa-file-pdf fa-lg" style="color: #9d0202;"></i></a>
                        <a href="journalExpenseVwEXLdown.php?id=<?Php echo $jrnlExpentryId; ?>" id="downBtn" target="_blank"><i class="fa-solid fa-file-csv fa-lg" style="color: #1e0080;"></i></a> -->
                        <a href="" id="backButton" onclick="history.back();"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
                <?php if (isset($msg)) {
                    echo "<i style=color:#33D15B;>" . "<strong>" . $msg . "</strong>" . "</i>";
                } ?>
            </div>
        </div>
        <!-- Payement Uploaded Details -->
        <div class="row">
            <div class="panel panel-default" style="margin-bottom: 8px;">
                <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0">
                        <i class="fa-duotone fa-rectangle-list fa-beat"></i> Uploaded Payment Details
                    </h5>
                </div>
                <div class="panel-body">
                    <div class="row" style="padding-bottom:3px">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="row">
                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                    <label for="Reference" class="text-danger">Request For : <?php echo $display_trnscto; ?> </label>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                    <label for="reqnumber" class="text-danger">Request Number : <?php echo $fetchimps->preqnum; ?> </label>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 ">
                                    <label for="crbyOrg">Payment Under Organisation : </label> <?php echo $fetchimps->organisation; ?>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 ">
                                    <label for="paymode">Payment Mode : </label> <?php echo $fetchimps->payment_mode; ?>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 ">
                                    <label for="expfor">Payment Under Bank Account Name : </label> <?php echo $fetchimps->accnm; ?>
                                </div>


                                <?php
                                if ($fetchimps->payment_mode == 'offline') {

                                    // Fetch statement upload details
                                    $sq34 = mysqli_query($con, " SELECT x.upload_by, x.upload_dt, y.fullname  FROM fin_statement_preview x  INNER JOIN mstr_emp y ON x.upload_by = y.id  WHERE x.id = '{$fetchimps->statement_id}' ");

                                    $stm = mysqli_fetch_object($sq34);

                                    // Fallback values if not found
                                    $upload_by_name = $stm->fullname ?? "Not Available";
                                    $upload_dt      = $stm->upload_dt ?? null; ?>
                                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 ">
                                        <label for="expforemp">Statement Uploaded By :</label>
                                        <?php echo $upload_by_name; ?>
                                    </div>

                                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 ">
                                        <label for="Created3">Statement Uploaded On :</label>
                                        <?php
                                        echo $upload_dt ? date('d-m-Y h:i:s A', strtotime($upload_dt)) : "Not Available";
                                        ?>
                                    </div>

                                <?php } else if ($fetchimps->payment_mode == 'online') {

                                    $sqlOn = mysqli_query($con, "SELECT `id`, `makerid`, `checkid`, `payment_by` FROM `fin_online_payment_details` WHERE request_number = '$fetchimps->preqnum' ORDER BY `fin_online_payment_details`.`id` DESC");
                                    $rowC = mysqli_num_rows($sqlOn);
                                    if ($rowC > 0) {
                                        while ($fetchOn = mysqli_fetch_object($sqlOn)) {

                                            $id = $fetchOn->id ? $fetchOn->id : '';  // Default to empty string if NULL
                                            $makerid = $fetchOn->makerid ? $fetchOn->makerid : '<font color="red">Not Available</font>';
                                            $checkid = $fetchOn->checkid ? $fetchOn->checkid : '<font color="red">Not Available</font>';
                                            $payment_by = $fetchOn->payment_by ? $fetchOn->payment_by : '';
                                            $payment_by = $db->shownamefromidAlt('fullname', 'mstr_emp', "id=$payment_by");
                                        }
                                    }

                                ?>

                                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 ">
                                        <label for="expforemp">Payment By :</label> <?php echo $payment_by; ?>
                                    </div>

                                <?php } ?>

                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 ">
                                    <label for="Employeetype">Payment Transaction Date : </label> <?php echo date('d-m-Y', strtotime($fetchimps->transac_dt)); ?>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 ">
                                    <label for="prjCord">Payment Request(PR) Number : </label> <?php echo $fetchimps->pr_num; ?>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 ">
                                    <label for="dpthd">Account Number : <?php echo $fetchimps->account_num; ?> </label>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 ">
                                    <label for="orgnm">Transaction Type : <?php echo $fetchimps->transac_type; ?> </label>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 ">
                                    <label for="pname" class="text-danger">Transaction Amount : <?php echo $db->formatIndianCurrencySP($fetchimps->transac_amt, '1');
                                                                                                ?> </label>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 ">
                                    <label for="spname">Payee Name : <?php echo $fetchimps->payee_name; ?>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 ">
                                    <label for="bmsnm">Description : </label> <?php echo $fetchimps->dscrptn; ?> </label>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                    <label for="descp"> Reference : </label> <?php echo $fetchimps->reference; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End of Payment Uploaded Details -->

        <!-- starting of Payment Assignemnt Details -->
        <?php if (isset($_GET['peid'])) {
            $pechkqr = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `bnkimprt_id`='$fetchimps->bnkimpid' AND `id`='$fetchimps->PayentId'");
            $fthpes = mysqli_fetch_object($pechkqr); ?>
            <div class="row">
                <div class="panel panel-default" style="margin-bottom: 8px;">
                    <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0">
                            <i class="fa-duotone fa-rectangle-list fa-beat"></i> Assigned Payment Details
                        </h5>
                    </div>
                    <div class="panel-body">
                        <div class="row" style="padding-bottom:3px">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="row">
                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                        <label for="Reference" class="text-danger">Assigned For : <?php echo $display_trnscto; ?> Details</label>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                        <label for="Created2">Request Number : <?php echo $fthpes->preqnum ? $fthpes->preqnum : "Not Given"; ?></label>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                        <label for="Reference">Organisation Name : </label>
                                        <?php if ($fthpes->orgnsn_name != 0) {
                                            echo $db->shownamefromidAlt('organisation', "prj_organisation", "id='$fthpes->orgnsn_name'");
                                        } else echo "Not Available"; ?>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="row" style="padding-bottom:3px">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="row">
                                    <?php if ($fthpes->trnscto == "Vendor") {    // Vendor Payment Etnry Details form Payment entry table

                                        $vnqr = mysqli_query($con, "SELECT x.prjct_name,x.jobodr_num,x.subprjct_nm,x.wrk_dscrptn, y.vendor_name FROM `fin_payment_entry_vendor` x, `prj_vendor` y WHERE x.`vndrnm`=y.`id` AND x.`payent_id`='$fthpes->id'");
                                        $fthvndrs = mysqli_fetch_object($vnqr); ?>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="Created2">Vendor Name : </label> <?php echo $fthvndrs->vendor_name; ?>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="Created2">Job Order Number : </label> <?php echo $fthvndrs->jobodr_num; ?>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="pname"> Project Name : </label>
                                            <?php if (empty($fthvndrs->prjct_name) || $fthvndrs->prjct_name == '0') {
                                                echo '<span style="color:red;">Not Available</span>';
                                            } else {
                                                echo htmlspecialchars($db->shownamefromidAlt('pname', "prj_project", "id='$fthvndrs->prjct_name'"));
                                            } ?>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="spname"> Sub-Project Name : </label>
                                            <?php if (empty($fthvndrs->subprjct_nm) || $fthvndrs->subprjct_nm == '0') {
                                                echo '<span style="color:red;">Not Available</span>';
                                            } else {
                                                echo htmlspecialchars($db->shownamefromidAlt('spname', "prj_subproject", "id='$fthvndrs->subprjct_nm'"));
                                            } ?>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="Created2">Work Discription : </label> <?php echo $fthvndrs->wrk_dscrptn; ?>
                                        </div>

                                    <?php } else if ($fthpes->trnscto == "Supplier") { // Supplier Payment Etnry Details form Payment entry table

                                        $supqr = mysqli_query($con, "SELECT x.prj_name,x.other_currency,x.is_usd_payment,x.exchange_rate,x.subprjid,x.ponum,x.poamnt, y.supplier_name FROM `fin_payment_entry_supplier` x, `prj_supplier` y WHERE x.`suplrnm`=y.`id` AND x.`payent_id`='$fthpes->id'");
                                        $fthsups = mysqli_fetch_object($supqr); ?>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Supplier Name: </label> <?php echo $fthsups->supplier_name; ?>
                                        </div>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>PO Number: </label>
                                            <?php if (!empty($fthsups->ponum)) {
                                                echo htmlspecialchars($fthsups->ponum);
                                            } else {
                                                echo "<span style='color:red;'>NA</span>";
                                            } ?>
                                        </div>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>PO Amount: </label>
                                            <?php if (!empty($fthsups->poamnt)) {
                                                echo $db->formatIndianCurrencySP($fthsups->poamnt, '1');
                                            } else {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } ?>
                                        </div>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Project Name: </label>
                                            <?php if (empty($fthsups->prj_name) || $fthsups->prj_name == '0') {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo htmlspecialchars($db->shownamefromidAlt('pname', "prj_project", "id='$fthsups->prj_name'"));
                                            } ?>
                                        </div>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Sub-Project Name: </label>
                                            <?php if (empty($fthsups->subprjid) || $fthsups->subprjid == '0') {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo htmlspecialchars($db->shownamefromidAlt('spname', "prj_subproject", "id='$fthsups->subprjid'"));
                                            } ?>
                                        </div>
                                        
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Is It pay in other currency : </label>
                                            <?php
                                            echo htmlspecialchars($fthsups->is_usd_payment ?? 'Not Available');
                                            ?>
                                        </div>
                                        
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Currency : </label>
                                            <?php
                                            echo htmlspecialchars($fthsups->other_currency ?? 'Not Available');
                                            ?>
                                        </div>
                                        
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Exchange Rate : </label>
                                            <?php
                                            echo htmlspecialchars($fthsups->exchange_rate ?? 'Not Available');
                                            ?>
                                        </div>

                                    <?php } else  if ($fthpes->trnscto == "Transporter") { // Transporter Payment Etnry Details form Payment entry table

                                        $trnqr = mysqli_query($con, "SELECT x.prjctnm, x.subprjnm, x.place_from, x.place_to, x.material_nm, y.transport_name  FROM `fin_payment_entry_transporter` x, `prj_transport` y  WHERE x.`trnsprtr_name` = y.`id` AND x.`payent_id` = '$fthpes->id'");
                                        $fthtrns = mysqli_fetch_object($trnqr); ?>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Transporter Name : </label>
                                            <?php echo htmlspecialchars($fthtrns->transport_name); ?>
                                        </div>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Material Name : </label>
                                            <?php if (empty($fthtrns->material_nm)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo htmlspecialchars($fthtrns->material_nm);
                                            } ?>
                                        </div>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Place From : </label>
                                            <?php if (empty($fthtrns->place_from)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo htmlspecialchars($fthtrns->place_from);
                                            } ?>
                                        </div>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Place To : </label>
                                            <?php if (empty($fthtrns->place_to)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo htmlspecialchars($fthtrns->place_to);
                                            } ?>
                                        </div>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Project Name : </label>
                                            <?php if (empty($fthtrns->prjctnm) || $fthtrns->prjctnm == '0') {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo htmlspecialchars($db->shownamefromidAlt('pname', "prj_project", "id='$fthtrns->prjctnm'"));
                                            } ?>
                                        </div>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Sub-Project Name : </label>
                                            <?php if (empty($fthtrns->subprjnm) || $fthtrns->subprjnm == '0') {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo htmlspecialchars($db->shownamefromidAlt('spname', "prj_subproject", "id='$fthtrns->subprjnm'"));
                                            } ?>
                                        </div>

                                    <?php } else if ($fthpes->trnscto == "Owner Withdraw") { // Owner Withdraw Payment Etnry Details form Payment entry table
                                        $ownrwdqr = mysqli_query($con, "SELECT x.withdraw_amount,x.withdraw_date, y.fullname  FROM `fin_payment_entry_owner_withdraw` x, `mstr_emp` y  WHERE x.`owname` = y.`id`  AND x.`payent_id` = '$fthpes->id'");
                                        $fthowdtls = mysqli_fetch_object($ownrwdqr); ?>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Name : </label>
                                            <?php if (empty($fthowdtls->fullname)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo htmlspecialchars($fthowdtls->fullname);
                                            } ?>
                                        </div>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Withdraw Amount : </label>
                                            <?php if (empty($fthowdtls->withdraw_amount)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo $db->formatIndianCurrencySP($fthowdtls->withdraw_amount, '1');
                                            } ?>
                                        </div>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Withdraw Date : </label>
                                            <?php if (empty($fthowdtls->withdraw_date)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo htmlspecialchars(date('d-m-Y', strtotime($fthowdtls->withdraw_date)));
                                            } ?>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="pname"> Project Name : </label> <span style="color:red;">Not Available</span>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="spname"> Sub-Project Name : </label> <span style="color:red;">Not Available</span>
                                        </div>

                                    <?php } else if ($fthpes->trnscto == "EMI") { // EMI Payment Etnry Details form Payment entry table
                                        $emiqr = mysqli_query($con, "SELECT x.bnknbfco, x.emiamt, x.emidt, y.laccn  FROM `fin_payment_entry_emi` x, `fin_loan` y  WHERE x.`loanaccno` = y.`id`  AND x.`payent_id` = '$fthpes->id'");
                                        $fthemidtls = mysqli_fetch_object($emiqr); ?>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Loan Account Number : </label>
                                            <?php if (empty($fthemidtls->laccn)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo htmlspecialchars($fthemidtls->laccn);
                                            } ?>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Issuing Bank / NBFC / Others : </label>
                                            <?php if (empty($fthemidtls->bnknbfco)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo htmlspecialchars($fthemidtls->bnknbfco);
                                            } ?>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>EMI Amount : </label>
                                            <?php if (empty($fthemidtls->emiamt)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo $db->formatIndianCurrencySP($fthemidtls->emiamt, '1');
                                            } ?>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>EMI Date : </label>
                                            <?php if (empty($fthemidtls->emidt)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo htmlspecialchars(date('d-m-Y', strtotime($fthemidtls->emidt)));
                                            } ?>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="pname"> Project Name : </label> <span style="color:red;">Not Available</span>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="spname"> Sub-Project Name : </label> <span style="color:red;">Not Available</span>
                                        </div>

                                    <?php } else if ($fthpes->trnscto == "GST") { // GST Payment Etnry Details form Payment entry table
                                        $gstdqr = mysqli_query($con, "SELECT x.gstnum,, y.sname FROM `fin_payment_entry_gst` x, `prj_state` y WHERE x.`state_nm`=y.`id`  AND x.`payent_id`='$fthpes->id'");
                                        $fthgstdtls = mysqli_fetch_object($gstdqr); ?>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>State : </label>
                                            <?php if (empty($fthgstdtls->sname) || $fthgstdtls->sname == '0') {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo htmlspecialchars($fthgstdtls->sname);
                                            } ?>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>GSTIN No. : </label>
                                            <?php if (empty($fthgstdtls->gstnum) || $fthgstdtls->gstnum == '0') {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo htmlspecialchars($fthgstdtls->gstnum);
                                            } ?>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="pname"> Project Name : </label> <span style="color:red;">Not Available</span>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="spname"> Sub-Project Name : </label> <span style="color:red;">Not Available</span>
                                        </div>

                                    <?php } else if ($fthpes->trnscto == "DD") { // DD Payment Etnry Details form Payment entry table
                                        $pechkqrdd = mysqli_query($con, "SELECT * FROM `fin_payment_entry_dd` WHERE `payent_id`='$fthpes->id'");
                                        $fthpesdd = mysqli_fetch_object($pechkqrdd); ?>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>DD No. : </label>
                                            <?php $ddno_out = '';
                                            if (!empty($fthpesdd->ddno)) {
                                                $ddid = $fthpesdd->ddno;
                                                $orgdd = mysqli_query($con, "SELECT dd_no FROM `fin_ddtls` WHERE `id`='$ddid' LIMIT 1");
                                                if ($orgdd && mysqli_num_rows($orgdd) > 0) {
                                                    $fthodd = mysqli_fetch_object($orgdd);
                                                    $ddno_out = $fthodd->dd_no;
                                                }
                                            }
                                            if (empty($ddno_out)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo htmlspecialchars($ddno_out);
                                            } ?>
                                        </div>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Purpose : </label>
                                            <?php if (empty($fthpesdd->purpose)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo htmlspecialchars($fthpesdd->purpose);
                                            } ?>
                                        </div>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Expense Reasons : </label>
                                            <?php
                                            $exprsnid = !empty($fthpesdd->exprsn) ? $fthpesdd->exprsn : '';
                                            $exp_label = '';
                                            if ($exprsnid) {
                                                $getbmsqr = mysqli_query($con, "SELECT id,subtypenm FROM `fin_grouping_subtype` WHERE `id`='$exprsnid' LIMIT 1");
                                                if ($getbmsqr && mysqli_num_rows($getbmsqr) > 0) {
                                                    $fthbms = mysqli_fetch_object($getbmsqr);
                                                    $exp_label = $fthbms->subtypenm;
                                                }
                                            }
                                            if (empty($exp_label)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo htmlspecialchars($exp_label);
                                            } ?>
                                        </div>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Beneficiary : </label>
                                            <?php
                                            $benific_label = '';
                                            $benificid = !empty($fthpesdd->benificiary) ? $fthpesdd->benificiary : '';
                                            if (!empty($exprsnid)) {
                                                $sql = mysqli_query($con, "SELECT lnkwith,col_nm FROM fin_grouping_subtype WHERE `id`='$exprsnid' LIMIT 1");
                                                if ($sql && mysqli_num_rows($sql) > 0) {
                                                    $res = mysqli_fetch_object($sql);
                                                    $lnkwith = $res->lnkwith;
                                                    $col_nm = $res->col_nm;
                                                    if (!empty($col_nm) && !empty($lnkwith) && !empty($benificid)) {
                                                        $qury = mysqli_query($con, "SELECT `$col_nm` FROM $lnkwith WHERE `id` = '$benificid' LIMIT 1");
                                                        if ($qury && mysqli_num_rows($qury) > 0) {
                                                            $row = mysqli_fetch_object($qury);
                                                            $benific_label = $row->$col_nm;
                                                        }
                                                    }
                                                }
                                            }
                                            if (empty($benific_label)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo htmlspecialchars($benific_label);
                                            }
                                            ?>
                                        </div>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="pname"> Project Name : </label>
                                            <?php if (empty($fthpesdd->prj_id) || $fthpesdd->prj_id == '0') {
                                                echo '<span style="color:red;">Not Available</span>';
                                            } else {
                                                echo htmlspecialchars($db->shownamefromidAlt('pname', "prj_project", "id='$fthpesdd->prj_id'"));
                                            } ?>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="spname"> Sub-Project Name : </label>
                                            <?php if (empty($fthpesdd->sprj_id) || $fthpesdd->sprj_id == '0') {
                                                echo '<span style="color:red;">Not Available</span>';
                                            } else {
                                                echo htmlspecialchars($db->shownamefromidAlt('spname', "prj_subproject", "id='$fthpesdd->sprj_id'"));
                                            } ?>
                                        </div>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Message : </label>
                                            <?php if (empty($fthpesdd->dd_message)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo htmlspecialchars($fthpesdd->dd_message);
                                            } ?>
                                        </div>

                                    <?php } else if ($fthpes->trnscto == "FD") { // FD Payment Etnry Details form Payment entry table
                                        $pechkqrfd = mysqli_query($con, "SELECT * FROM `fin_payment_entry_fd` WHERE `payent_id`='$fthpes->id'");
                                        $fthpesfd = mysqli_fetch_object($pechkqrfd); ?>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>FD No. : </label>
                                            <?php
                                            $fdno_out = '';
                                            if (!empty($fthpesfd->fdno)) {
                                                $fdid = $fthpesfd->fdno;
                                                $orgfd = mysqli_query($con, "SELECT fd_no FROM `fin_fddtls` WHERE `id`='$fdid' LIMIT 1");
                                                if ($orgfd && mysqli_num_rows($orgfd) > 0) {
                                                    $fthofd = mysqli_fetch_object($orgfd);
                                                    $fdno_out = $fthofd->fd_no;
                                                }
                                            }
                                            if (empty($fdno_out)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo htmlspecialchars($fdno_out);
                                            }
                                            ?>
                                        </div>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Purpose : </label>
                                            <?php if (empty($fthpesfd->fdpurpose)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo htmlspecialchars($fthpesfd->fdpurpose);
                                            } ?>
                                        </div>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="pname"> Project Name : </label>
                                            <?php if (empty($fthpesfd->prj_name) || $fthpesfd->prj_name == '0') {
                                                echo '<span style="color:red;">Not Available</span>';
                                            } else {
                                                echo htmlspecialchars($db->shownamefromidAlt('pname', "prj_project", "id='$fthpesfd->prj_name'"));
                                            } ?>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="spname"> Sub-Project Name : </label>
                                            <?php if (empty($fthpesfd->sprj_name) || $fthpesfd->sprj_name == '0') {
                                                echo '<span style="color:red;">Not Available</span>';
                                            } else {
                                                echo htmlspecialchars($db->shownamefromidAlt('spname', "prj_subproject", "id='$fthpesfd->sprj_name'"));
                                            } ?>
                                        </div>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Message : </label>
                                            <?php if (empty($fthpesfd->fd_message)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo htmlspecialchars($fthpesfd->fd_message);
                                            } ?>
                                        </div>
                                        <!-- //15-9-26 start -->
                                        <?php if ($fetchimps->transac_type == "Credit") { ?>
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                <div class="form-group">
                                                    <label for=""> Multiple Cancellation/Encashment<span
                                                            style="color:red">*</span></label>
                                                    <table class="table table-bordered table-striped">
                                                        <thead>
                                                            <tr>
                                                                <th>SL No.</th>
                                                                <th>Request No.</th>
                                                                <th>Type</th>
                                                                <th>Available Principal</th>
                                                                <th>Requested Principal</th>
                                                                <th>Interest Received</th>
                                                                <th>Interest Adjustment</th>
                                                                <th>Total Settlement Amt</th>
                                                                <th>Balance After Approval</th>
                                                            </tr>
                                                        </thead>
                                                        <?php

                                                        $mul_can_en = mysqli_query($con, "SELECT a.*,b.* FROM `fin_fd_transactions` a,fin_payment_entry_fd b where a.parent_fd_id=$fthpesfd->fdno and a.id= b.fd_transactions_id AND b.payent_id=$fthpesfd->payent_id");
                                                        if (mysqli_num_rows($mul_can_en) > 0) {
                                                            $sl = 1;
                                                            while ($mul_can_fds = mysqli_fetch_assoc($mul_can_en)) {
                                                        ?>
                                                                <tbody>
                                                                    <tr>
                                                                        <td><?= $sl ?></td>
                                                                        <td><?= $mul_can_fds['trans_code'] ?></td>
                                                                        <td><?= $mul_can_fds['trans_type'] ?></td>
                                                                        <td><?= $mul_can_fds['available_principal'] ?></td>
                                                                        <td><?= $mul_can_fds['requested_principal'] ?></td>
                                                                        <td><?= $mul_can_fds['interest_received'] ?></td>
                                                                        <td><?= $mul_can_fds['interest_adjustment'] ?></td>
                                                                        <td><?= $mul_can_fds['total_settlement_amt'] ?></td>
                                                                        <td><?= $mul_can_fds['balance_after_approval'] ?></td>


                                                                    </tr>
                                                                </tbody>
                                                        <?php $sl++;
                                                            }
                                                        } else {
                                                            echo "<tr><td colspan='6' class='text-danger text-center'>No Record Found</td></tr>";
                                                        }
                                                        ?>

                                                    </table>

                                                </div>
                                            </div>
                                        <?php } ?>
                                        <!-- //15-9-26 end -->
                                    <?php } else if ($fthpes->trnscto == "Cheque") { // Cheque Payment Etnry Details form Payment entry table
                                        $pechkqrch = mysqli_query($con, "SELECT * FROM `fin_payment_entry_chq` WHERE `payent_id`='$fthpes->id'");
                                        $fthpesch = mysqli_fetch_object($pechkqrch); ?>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Cheque No. : </label>
                                            <?php
                                            $chqno_out = '';
                                            if (!empty($fthpesch->chqno)) {
                                                $chqid = $fthpesch->chqno;
                                                $orgchq = mysqli_query($con, "SELECT chqno FROM `chqissueentry` WHERE `id`='$chqid' LIMIT 1");
                                                if ($orgchq && mysqli_num_rows($orgchq) > 0) {
                                                    $fthodd = mysqli_fetch_object($orgchq);
                                                    $chqno_out = $fthodd->chqno;
                                                }
                                            }
                                            if (empty($chqno_out)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo htmlspecialchars($chqno_out);
                                            }
                                            ?>
                                        </div>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Purpose : </label>
                                            <?php if (empty($fthpesch->purpose)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo htmlspecialchars($fthpesch->purpose);
                                            } ?>
                                        </div>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Client : </label>
                                            <?php
                                            $chqclientid = !empty($fthpesch->chqclient) ? $fthpesch->chqclient : '';
                                            $client_label = '';
                                            if ($chqclientid) {
                                                $getbmsqr = mysqli_query($con, "SELECT id,subtypenm FROM `fin_grouping_subtype` WHERE `id`='$chqclientid' LIMIT 1");
                                                if ($getbmsqr && mysqli_num_rows($getbmsqr) > 0) {
                                                    $fthbms = mysqli_fetch_object($getbmsqr);
                                                    $client_label = $fthbms->subtypenm;
                                                }
                                            }
                                            if (empty($client_label)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo htmlspecialchars($client_label);
                                            }
                                            ?>
                                        </div>
                                        <!--  added shiva -->
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="pname"> Project Name : </label>
                                            <?php
                                            if (empty($fthpesch->prj_id)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                $projectid = $fthpesch->prj_id;
                                                $projectquery = "SELECT pname FROM `prj_project` WHERE `id` = '$projectid'";
                                                $projectresult = mysqli_query($con, $projectquery);
                                                $projectdata = mysqli_fetch_assoc($projectresult);
                                                $projectname = $projectdata['pname'] ?? '';
                                                echo !empty($projectname) ? htmlspecialchars($projectname) : "<span style='color:red;'>Not Available</span>";
                                            }
                                            ?>
                                        </div>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="spname"> Sub-Project Name : </label>
                                            <?php
                                            if (empty($fthpesch->subprj_id)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                $subprojectid = $fthpesch->subprj_id;
                                                $subprojectquery = "SELECT spname FROM `prj_subproject` WHERE `id` = '$subprojectid'";
                                                $subprojectresult = mysqli_query($con, $subprojectquery);
                                                $subprojectdata = mysqli_fetch_assoc($subprojectresult);
                                                $subprojectname = $subprojectdata['spname'] ?? '';
                                                echo !empty($subprojectname) ? htmlspecialchars($subprojectname) : "<span style='color:red;'>Not Available</span>";
                                            }
                                            ?>
                                        </div>

                                        <!-- end -->

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Message : </label>
                                            <?php if (empty($fthpesch->chqmessage)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo htmlspecialchars($fthpesch->chqmessage);
                                            } ?>
                                        </div>

                                    <?php } else if ($fthpes->trnscto == "Salary Advance") { // Salary Advance Payment Etnry Details form Payment entry table
                                        $pechkqrsa = mysqli_query($con, "SELECT * FROM `fin_payment_entry_sal_adv` WHERE `payent_id`='$fthpes->id'");
                                        $fthpessa = mysqli_fetch_object($pechkqrsa); ?>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Amount : </label>
                                            <?php if (empty($fetchimps->transac_amt)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo $db->formatIndianCurrencySP($fetchimps->transac_amt, '1');
                                            } ?>
                                        </div>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Beneficiary A/c : </label>
                                            <?php $beneficiary_name = '';
                                            if (!empty($fthpessa->fullname_id)) {
                                                $beneficiary_name = $db->shownamefromidAlt("fullname", 'mstr_emp', "id='$fthpessa->fullname_id'");
                                            }
                                            echo empty($beneficiary_name) ? "<span style='color:red;'>Not Available</span>" : htmlspecialchars($beneficiary_name);
                                            ?>
                                        </div>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Remarks : </label>
                                            <?php if (empty($fthpessa->message)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo htmlspecialchars($fthpessa->message);
                                            }
                                            ?>
                                        </div>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>ESA ID : </label>
                                            <?php if (empty($fthpessa->esadv_id)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo htmlspecialchars($fthpessa->esadv_id);
                                            }
                                            ?>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="pname"> Project Name : </label> <span style="color:red;">Not Available</span>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="spname"> Sub-Project Name : </label> <span style="color:red;">Not Available</span>
                                        </div>
                                    <?php } else if ($fthpes->trnscto == "Loan Advance") { // Loan Advance Payment Etnry Details form Payment entry table
                                        $pechkqrsa = mysqli_query($con, "SELECT * FROM `fin_payment_entry_loan_adv` WHERE `payent_id`='$fthpes->id'");
                                        $fthpessa = mysqli_fetch_object($pechkqrsa); ?>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Amount : </label>
                                            <?php if (empty($fthpessa->l_amount)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo $db->formatIndianCurrencySP($fthpessa->l_amount, '1');
                                            } ?>
                                        </div>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Beneficiary A/c : </label>
                                            <?php $beneficiary_name = '';
                                            if (!empty($fthpessa->fullname_id)) {
                                                $beneficiary_name = $db->shownamefromidAlt("fullname", 'mstr_emp', "id='$fthpessa->fullname_id'");
                                            }
                                            echo empty($beneficiary_name) ? "<span style='color:red;'>Not Available</span>" : htmlspecialchars($beneficiary_name);
                                            ?>
                                        </div>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Loan ID : </label>
                                            <?php if (empty($fthpessa->loan_id)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo htmlspecialchars($fthpessa->loan_id);
                                            } ?>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="pname"> Project Name : </label> <span style="color:red;">Not Available</span>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="spname"> Sub-Project Name : </label> <span style="color:red;">Not Available</span>
                                        </div>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Remarks : </label>
                                            <?php if (empty($fthpessa->message)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo htmlspecialchars($fthpessa->message);
                                            } ?>
                                        </div>
                                    <?php } else if ($fthpes->trnscto == "Asset Finance") { // Asset Finance Payment Etnry Details form Payment entry table
                                        $pechkqrsa = mysqli_query($con, "SELECT * FROM `fin_payment_entry_asset_fin` WHERE `payent_id`='$fthpes->id'");
                                        $fthpessa = mysqli_fetch_object($pechkqrsa); ?>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Amount : </label>
                                            <?php if (empty($fetchimps->transac_amt)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo $db->formatIndianCurrencySP($fetchimps->transac_amt, '1');
                                            } ?>
                                        </div>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Beneficiary A/c : </label>
                                            <?php $beneficiary_name = '';
                                            if (!empty($fthpessa->name_id)) {
                                                $beneficiary_name = $db->shownamefromidAlt("fullname", 'mstr_emp', "id='$fthpessa->name_id'");
                                            }
                                            echo empty($beneficiary_name) ? "<span style='color:red;'>Not Available</span>" : htmlspecialchars($beneficiary_name);
                                            ?>
                                        </div>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>AF ID : </label>
                                            <?php if (empty($fthpessa->astfinl_id)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo htmlspecialchars($fthpessa->astfinl_id);
                                            } ?>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="pname"> Project Name : </label> <span style="color:red;">Not Available</span>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="spname"> Sub-Project Name : </label> <span style="color:red;">Not Available</span>
                                        </div>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Remarks : </label>
                                            <?php if (empty($fthpessa->message)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo htmlspecialchars($fthpessa->message);
                                            } ?>
                                        </div>
                                    <?php } else if ($fthpes->trnscto == "LC_Processing") { // LC Processing Finance Payment Etnry Details form Payment entry table

                                        $peid = $_GET['peid'];
                                        $fthlc = mysqli_query($con, "SELECT * FROM `fin_payment_entry_lc` WHERE `payent_id`='$peid'");
                                        $salc = mysqli_fetch_object($fthlc);

                                        $query = mysqli_query($con, "SELECT x.*,c.lcnum,c.amnt,y.organisation,
                                            CASE
                                                WHEN x.purpose = 'vendor' THEN v.vendor_name
                                                WHEN x.purpose = 'supplier' THEN s.supplier_name
                                            END AS party_name,
                                            b.fullname
                                        FROM fin_lcasgn x LEFT JOIN prj_organisation y ON x.orgid = y.id
                                        LEFT JOIN prj_supplier s ON x.splrid = s.id AND x.purpose = 'supplier'
                                        LEFT JOIN prj_vendor v ON x.splrid = v.id AND x.purpose = 'vendor' LEFT JOIN mstr_emp b ON x.created_by = b.id LEFT JOIN fin_lce c ON x.lcnumid = c.id WHERE x.status = '1' AND x.lcnumid = '$salc->lc_id' ORDER BY x.id DESC;");
                                        $fetcheddata = mysqli_fetch_object($query); ?>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="Created2">LC No. : </label> <?php echo $fetcheddata->lcnum; ?>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="Created2">Client : </label> <?php echo $fetcheddata->party_name; ?>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>LC Amount : </label>
                                            <?php if (empty($fetcheddata->amnt)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo $db->formatIndianCurrencySP($fetcheddata->amnt, '1');
                                            } ?>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="Created2">Transaction Dt : </label>
                                            <?php
                                            if (!empty($fetcheddata->dt) && strtotime($fetcheddata->dt) !== false) {
                                                echo date('d-m-Y', strtotime($fetcheddata->dt));
                                            } else {
                                                echo 'Not Available';
                                            }
                                            ?>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label>Is the PO is in USD and you want to assign it in Indian Rupees (INR):</label>
                                                <span>
                                                    <?php echo (isset($salc->do_assign) && $salc->do_assign == 'yes') ? 'Yes' : 'No'; ?>
                                                </span>
                                            </div>
                                        </div>
                                        <!--- rani 24-10-2026 start ---->
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <table class="table table-bordered w-100" id="dynamic_field">
                                                <thead class="thead-dark">
                                                    <tr>
                                                        <th>Sl. No.</th>
                                                        <th>Invoice No.</th>
                                                        <th>Invoice Dt</th>
                                                        <th>Currency</th>
                                                        <th>Rate</th>
                                                        <th>Amount</th>
                                                        <th>Total Amount</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="input_fields_wrap" id="tableresult">
                                                    <?php
                                                    $sqlquery = mysqli_query($con, "SELECT u.*, b.* FROM fin_lcasgn_dtls u, fin_payment_entry_lc_inv_charg b WHERE u.invcno = b.inv_no AND b.lcp_id='$salc->id' order by b.`id` desc");

                                                    if ($sqlquery->num_rows > 0) {
                                                        $sl = 1;
                                                        while ($data = mysqli_fetch_object($sqlquery)) {
                                                            $purpose = $data->purpose;
                                                            if ($purpose == "Vendor") {
                                                                $invc_no = mysqli_query($con, "SELECT x.invno as inv_no,x.cdt as invc_dte,x.totalamount as invcamnt FROM fin_voucher x INNER JOIN prj_joborder_req y ON y.job_req_no = x.joborder WHERE y.uniqval = '" . $data->PO_uniq_id . "' order by x.`id` desc");
                                                            } else {
                                                                $invc_no = mysqli_query($con, "SELECT * FROM prj_dispatch WHERE unique_id = '" . $data->PO_uniq_id . "' order by `id` desc");
                                                            }

                                                            $data_invc_no = mysqli_fetch_object($invc_no); ?>
                                                            <tr>
                                                                <td><?php echo $sl++; ?></td>
                                                                <td><?php echo $data_invc_no->inv_no; ?></td>
                                                                <td><?php
                                                                    if (!empty($data_invc_no->invc_dte) && $data_invc_no->invc_dte != '0000-00-00') {
                                                                        echo date('d-m-Y', strtotime($data_invc_no->invc_dte));
                                                                    } else {
                                                                        echo 'Not Available';
                                                                    }
                                                                    ?></td>
                                                                <td><?php echo $data->currency; ?></td>
                                                                <td><?php echo $data->rate; ?></td>
                                                                <td><?php echo $data->inv_amnt; ?></td>
                                                                <td><?php echo $data->total_amount_inv; ?></td>
                                                            </tr>
                                                    <?php
                                                        }
                                                    }
                                                    ?>

                                                </tbody>
                                                <tfoot>
                                                    <?php
                                                    $sqlqueryothr = mysqli_query($con, "SELECT o.*, s.subtypenm FROM `fin_payment_entry_lc_oth_charg` o
                                                        LEFT JOIN fin_grouping_subtype s ON s.id = o.other_crg
                                                        WHERE o.lcp_id='$salc->id' ORDER BY o.id DESC");
                                                    $cntdtothr = mysqli_num_rows($sqlqueryothr);
                                                    if ($cntdtothr > 0) {
                                                        $sl = 1;
                                                        while ($dataothr = mysqli_fetch_object($sqlqueryothr)) { ?>
                                                            <tr>
                                                                <td style="color:blue;" align="right" colspan="5">
                                                                    <label for="ltr_ctg_nm">Other :</label>
                                                                </td>
                                                                <td style="color:blue;" align="right">
                                                                    <input type="text" class="form-control persum" value="<?php echo $dataothr->subtypenm; ?>" readonly>
                                                                </td>
                                                                <td style="color:blue;" align="right">
                                                                    <input type="text" class="form-control persum" value="<?php echo $dataothr->other_amt; ?>" readonly>
                                                                </td>

                                                            </tr>
                                                    <?php }
                                                    } ?>
                                                    <tr>
                                                        <td></td>
                                                        <td style="color:blue;" align="right" colspan="5">
                                                            <label for="ltr_ctg_nm">Total :</label>
                                                        </td>
                                                        <td style="color:blue;" align="center">
                                                            <input type="text" class="form-control" name="total_amt" id="total_amt" value="<?php echo $salc->total_amt ?>" readonly>
                                                        </td>

                                                    </tr>
                                                </tfoot>
                                                <!--- rani 24-10-2026 end ---->
                                            </table>
                                        </div>
                                        <div class="col-lg-12" id="rent_bind"> </div>




                                    <?php } else if ($fthpes->trnscto == "Salary Processing") {
                                        $pechkqrsa = mysqli_query($con, "SELECT * FROM `fin_payment_entry_sal_pro` WHERE `payent_id`='$fthpes->id'");
                                        $fthpessa = mysqli_fetch_object($pechkqrsa); ?>

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Amount : </label>
                                            <?php if (empty($fetchimps->transac_amt)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo $db->formatIndianCurrencySP($fetchimps->transac_amt, '1');
                                            } ?>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Beneficiary A/c : </label>
                                            <?php if (empty($fthpessa->benif_acc)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo $db->shownamefromidAlt("fullname", 'mstr_emp', "id='$fthpessa->benif_acc'");
                                            } ?>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Month : </label>
                                            <?php if (empty($fthpessa->month)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo htmlspecialchars($fthpessa->month);
                                            } ?>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Location : </label>
                                            <?php if (empty($fthpessa->location)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo $db->shownamefromidAlt("lname", 'hr_location', "id='$fthpessa->location'");
                                            } ?>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="pname"> Project Name : </label> <span style="color:red;">Not Available</span>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="spname"> Sub-Project Name : </label> <span style="color:red;">Not Available</span>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label>Remarks : </label>
                                            <?php if (empty($fthpessa->sp_remarks)) {
                                                echo "<span style='color:red;'>Not Available</span>";
                                            } else {
                                                echo htmlspecialchars($fthpessa->sp_remarks);
                                            } ?>
                                        </div>

                                    <?php } else  if ($fthpes->trnscto == "Expense") {
                                        $pechkqrsa = mysqli_query($con, "SELECT e.*, gs.subtypenm AS other_charge_name FROM fin_payment_entry_expense e LEFT JOIN fin_grouping_subtype gs ON e.other_charge = gs.id WHERE e.payent_id ='$fthpes->id'");
                                        $fthpessa = mysqli_fetch_object($pechkqrsa);
                                        $count  = mysqli_num_rows($pechkqrsa); ?>

                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                                            <div class="form-group">
                                                <label>Expense For:</label>
                                                <?php echo  $db->shownamefromidAlt("fullname", 'mstr_emp', "id='$fthpessa->expns_for'"); ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="pname"> Project Name : </label>
                                            <?php if (empty($fthpessa->prjct) || $fthpessa->prjct == '0') {
                                                echo '<span style="color:red;">Not Available</span>';
                                            } else {
                                                echo htmlspecialchars($db->shownamefromidAlt('pname', "prj_project", "id='$fthpessa->prjct'"));
                                            } ?>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="spname"> Sub-Project Name : </label>
                                            <?php if (empty($fthpessa->sub_prjct) || $fthpessa->sub_prjct == '0') {
                                                echo '<span style="color:red;">Not Available</span>';
                                            } else {
                                                echo htmlspecialchars($db->shownamefromidAlt('spname', "prj_subproject", "id='$fthpessa->sub_prjct'"));
                                            } ?>
                                        </div>

                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                                            <div class="form-group">
                                                <label>Employee Code:</label>
                                                <?php echo $fthpessa->exp_for_empcode; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                                            <div class="form-group">
                                                <label>Request No:</label>
                                                <?php echo $fthpessa->expreqno; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                                            <div class="form-group">
                                                <label>Request Amount:</label>
                                                <?php echo  $db->formatIndianCurrencySP($fthpessa->paid_exp_amt, '1'); ?>
                                            </div>
                                        </div>
                                        <!------------------rani added ------------>
                                        <?php if (!empty($fthpessa->other_charge)) { ?>
                                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                                                <div class="form-group">
                                                    <label>Other Charges:</label>
                                                    <?php echo $fthpessa->other_charge_name; ?>
                                                </div>
                                            </div>
                                        <?php } ?>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                                            <div class="form-group">
                                                <label>Other Amount:</label>
                                                <?php echo $db->formatIndianCurrencySP($fthpessa->other_charge_amnt, '1'); ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                                            <div class="form-group">
                                                <label>Total Amount:</label>
                                                <?php echo $db->formatIndianCurrencySP($fthpessa->total_amnt, '1');  ?>
                                            </div>
                                        </div>
                                        
                                        <!-- Remark  rani added -->
                                        <?php if (!empty($fthpessa->remark)) { ?>
                                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                                                <div class="form-group">
                                                    <label>Remark</label>
                                                    <?php echo htmlspecialchars($fthpessa->remark); ?>
                                                </div>
                                            </div>
                                        <?php } ?>

                                        <!-- Attachment rani added -->
                                        <?php if (!empty($fthpessa->attachment)) { ?>
                                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                                                <div class="form-group">
                                                    <label>Attachment</label>
                                                    <a href="<?php echo SITE_URL; ?>/basic/finance/payment_assign/exp_pay_assign/uploads/<?php echo rawurlencode(basename($fthpessa->attachment)); ?>"
                                                    target="_blank" rel="noopener noreferrer">
                                                        View Attachment
                                                    </a>
                                                </div>
                                            </div>
                                        <?php } ?>

                                    <?php } else if ($fthpes->trnscto == "Direct_Customer") {
                                        $pechkqrsa = mysqli_query($con, "SELECT * FROM `fin_payment_entry_dir_cstmr` WHERE `payent_id`='$fthpes->id'");
                                        $fthpessa = mysqli_fetch_object($pechkqrsa);
                                        $count  = mysqli_num_rows($pechkqrsa); ?>

                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                                            <div class="form-group">
                                                <label>Customer Name:</label>
                                                <?php echo $db->shownamefromidAlt("pri_cnt_name", 'tbl_dc_customer', "id='$fthpessa->expns_for'"); ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                                            <div class="form-group">
                                                <label>Customer Code:</label>
                                                <?php echo $fthpessa->exp_for_empcode; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="pname"> Project Name : </label>
                                            <?php if (empty($fthpessa->prjct) || $fthpessa->prjct == '0') {
                                                echo '<span style="color:red;">Not Available</span>';
                                            } else {
                                                echo htmlspecialchars($db->shownamefromidAlt('pname', "prj_project", "id='$fthpessa->prjct'"));
                                            } ?>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="spname"> Sub-Project Name : </label>
                                            <?php if (empty($fthpessa->sub_prjct) || $fthpessa->sub_prjct == '0') {
                                                echo '<span style="color:red;">Not Available</span>';
                                            } else {
                                                echo htmlspecialchars($db->shownamefromidAlt('spname', "prj_subproject", "id='$fthpessa->sub_prjct'"));
                                            } ?>
                                        </div>

                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                                            <div class="form-group">
                                                <label>Billing Milestone:</label>
                                                <?php if (empty($fthpessa->bmsnm) || $fthpessa->bmsnm == '0') {
                                                    echo '<span style="color:red;">Not Available</span>';
                                                } else {
                                                    echo htmlspecialchars($db->shownamefromidAlt('sub_bms', "prj_sub_bms", "id='$fthpessa->bmsnm'"));
                                                } ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                                            <div class="form-group">
                                                <label>Payment Preference:</label>
                                                <?php echo $fthpessa->taxprefer; ?>
                                            </div>
                                        </div>

                                        <?php if ($fthpessa->taxprefer == 'Bank Fatching') { ?>
                                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                                                <div class="form-group">
                                                    <label>Financer Bank Name:</label>
                                                    <?php echo !empty($fthpessa->fn_bnkr_name) ? $fthpessa->fn_bnkr_name : '<span style="color:red;">Not Available</span>'; ?>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                                                <div class="form-group">
                                                    <label>Reference No:</label>
                                                    <?php echo !empty($fthpessa->ref_no) ? $fthpessa->ref_no : '<span style="color:red;">Not Available</span>'; ?>
                                                </div>
                                            </div>
                                        <?php } ?>

                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                                            <div class="form-group">
                                                <label>Credited Amount:</label>
                                                <?php //echo $db->formatIndianCurrencySP($fthpessa->crd_amnt, '1'); 
                                                ?>
                                            </div>
                                        </div>

                                        <?php
                                        $docqrsa = mysqli_query($con, "SELECT * FROM `fin_dir_cstmr_attachments` WHERE `par_id`='$fthpessa->id'");
                                        if (mysqli_num_rows($docqrsa) > 0) { ?>
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                <div class="form-group">
                                                    <label>Supporting Documents:</label>
                                                    <ul style="padding-left: 18px; margin-bottom: 0;">
                                                        <?php while ($fthdoc = mysqli_fetch_object($docqrsa)) { ?>
                                                            <li>
                                                                <?php echo htmlspecialchars($fthdoc->attachment_name); ?> -
                                                                <a href="<?php echo SITE_URL; ?>/basic/finance/payment_assign/dir_cstmr_assign/uploads/<?php echo $fthdoc->attachment_file; ?>" target="_blank">View</a>
                                                            </li>
                                                        <?php } ?>
                                                    </ul>
                                                </div>
                                            </div>
                                        <?php } ?>

                                    <?php } else if ($fthpes->trnscto == "Loan Assignment") {
                                        $pechkqrsa = mysqli_query($con, "SELECT fo.*, prj_project.pname, prj_subproject.spname FROM fin_payment_entry_term_loan_oth fo LEFT JOIN prj_project ON fo.prj_id = prj_project.id LEFT JOIN prj_subproject ON fo.subprj_id = prj_subproject.id WHERE fo.payent_id='$fthpes->id'");
                                        $fthpessa = mysqli_fetch_object($pechkqrsa);
                                        $getheadqr = mysqli_query($con, "SELECT `subtypenm` FROM `fin_grouping_subtype` WHERE `id`='$fthpessa->oth_char'");
                                        $othr = mysqli_fetch_object($getheadqr); ?>

                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                                            <div class="form-group">
                                                <label>Loan No. :</label>
                                                <?php echo $fthpessa->loan_id; ?>
                                            </div>
                                        </div>

                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                                            <div class="form-group">
                                                <label>Institution Name :</label>
                                                <?php $res = mysqli_query($con, "SELECT `inst_type` FROM `fin_loan_master` WHERE `reffno`='$fthpessa->loan_id'");
                                                $row = mysqli_fetch_object($res);
                                                echo $row ? $row->inst_type : '-';
                                                ?>
                                            </div>
                                        </div>

                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                                            <div class="form-group">
                                                <label>Payment Type :</label>
                                                <?php echo $fthpessa->pay_type; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="pname"> Project Name : </label> <span style="color:red;"><?php echo !empty($fthpessa->pname) ? htmlspecialchars($fthpessa->pname) : 'Not Available'; ?></span>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="spname"> Sub-Project Name : </label> <span style="color:red;"><?php echo !empty($fthpessa->spname) ? htmlspecialchars($fthpessa->spname) : 'Not Available'; ?></span>
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <?php if ($fthpessa->pay_type == "EMI") { ?>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-striped table-condensed">
                                                        <thead>
                                                            <tr style="background-color:#00CC99; color:#FFF">
                                                                <th colspan="3" class="text-center">EMI Details</th>
                                                            </tr>
                                                            <tr>
                                                                <th class="text-center">Sl No</th>
                                                                <th class="text-center">EMI Date</th>
                                                                <th class="text-center">Amount</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $peid = $_GET['peid'];
                                                            $result = mysqli_query($con, "SELECT * FROM `fin_payment_entry_term_loan` WHERE `payent_id`='$peid'");
                                                            $i = 1;
                                                            while ($fetch = mysqli_fetch_object($result)) { ?>
                                                                <tr>
                                                                    <td class="text-center"><?php echo $i++; ?></td>
                                                                    <td class="text-center"><?php echo $fetch->emi_dt; ?></td>
                                                                    <td class="text-center"><?php echo $fetch->emi_amt; ?></td>
                                                                </tr>
                                                            <?php } ?>
                                                            <tr>
                                                                <td class="text-center">Other :</td>
                                                                <td class="text-center">
                                                                    <input type="text" class="form-control persum" value="<?php echo $othr->subtypenm; ?>" readonly>
                                                                </td>
                                                                <td class="text-center">
                                                                    <input type="text" class="form-control persum" value="<?php echo $fthpessa->othr_amt; ?>" readonly>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="text-center">Total :</td>
                                                                <td colspan="2" class="text-center">
                                                                    <input type="text" class="form-control persum" value="<?php echo $fthpessa->tot_amt; ?>" readonly>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>

                                            <?php } elseif ($fthpessa->pay_type == "Cash") { ?>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-striped table-condensed">
                                                        <tbody>
                                                            <tr>
                                                                <td class="text-center">Amount :</td>
                                                                <td class="text-center">
                                                                    <input type="text" class="form-control" value="<?php echo $fthpessa->cash_amt; ?>" readonly>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="text-center">Other :</td>
                                                                <td class="text-center">
                                                                    <input type="text" class="form-control persum" value="<?php echo $othr->subtypenm; ?>" readonly>
                                                                </td>
                                                                <td class="text-center">
                                                                    <input type="text" class="form-control persum" value="<?php echo $fthpessa->othr_amt; ?>" readonly>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="text-center">Total :</td>
                                                                <td colspan="2" class="text-center">
                                                                    <input type="text" class="form-control persum" value="<?php echo $fthpessa->tot_amt; ?>" readonly>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>

                                            <?php } elseif ($fthpessa->pay_type == "Others") { ?>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-striped table-condensed">
                                                        <tbody>
                                                            <tr>
                                                                <td class="text-center">Other :</td>
                                                                <td class="text-center">
                                                                    <input type="text" class="form-control persum" value="<?php echo $othr->subtypenm; ?>" readonly>
                                                                </td>
                                                                <td class="text-center">
                                                                    <input type="text" class="form-control persum" value="<?php echo $fthpessa->othr_amt; ?>" readonly>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="text-center">Total :</td>
                                                                <td colspan="2" class="text-center">
                                                                    <input type="text" class="form-control persum" value="<?php echo $fthpessa->tot_amt; ?>" readonly>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            <?php } ?>
                                        </div>

                                    <?php } else if ($fthpes->trnscto == "Bank Transfer") {
                                        //rani code
                                        $pechkqrbt = mysqli_query($con, "SELECT * FROM `fin_payment_entry_bank_trans` WHERE `payent_id`='$fthpes->id' AND `type`='$fthpes->trnsc_type'");
                                        $fthpesbt = mysqli_fetch_object($pechkqrbt);

                                        $orgrow = mysqli_fetch_object(mysqli_query($con, "SELECT organisation FROM `prj_organisation` WHERE `id`='$fthpesbt->org_nm'"));

                                        //echo"SELECT pname FROM `prj_project` WHERE `id`='$fthpesbt->project'";exit;

                                        $prjrow = mysqli_fetch_object(mysqli_query($con, "SELECT pname FROM `prj_project` WHERE `id`='$fthpesbt->project'"));

                                        $subprjrow = mysqli_fetch_object(mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE `id`='$fthpesbt->sub_project'"));

                                        $bankrow = mysqli_fetch_object(mysqli_query($con, "SELECT bnkname FROM `fin_bank` WHERE `id`='$fthpesbt->bankname'"));

                                        $otherchrgerow = mysqli_fetch_object(mysqli_query($con, "SELECT subtypenm FROM `fin_grouping_subtype` WHERE `id`='$fthpesbt->other_charges_reason'"));

                                        $bnkaccrow = mysqli_fetch_object(mysqli_query($con, "SELECT bnkname, accnm, accntnum FROM `fin_bankaccount` WHERE `id`='$fthpesbt->bnkaccnt'"));
                                        // $bnkaccrow = mysqli_fetch_object(mysqli_query($con, "SELECT location, branch, ifsc, cifno FROM `fin_bank` WHERE `id`='$bnkrow->bnkname'"));
                                        // $getloc = mysqli_fetch_object(mysqli_query($con, "SELECT lname FROM `fin_location` WHERE `id`='$bnkaccrow->location'")); 

                                    ?>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <h5 class="fw-bolder border-bottom" style="color:#148c98;"> Bank Transfer / Internal Fund Transfer Details</h5>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                            <label>Project: </label> <?php echo !empty($prjrow->pname) ? htmlspecialchars($prjrow->pname) : 'Not Available'; ?>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                            <label>Sub Project: </label> <?php echo !empty($subprjrow->spname) ? htmlspecialchars($subprjrow->spname) : 'Not Available'; ?>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                            <label>Bank: </label> <?php echo !empty($bankrow->bnkname) ? htmlspecialchars($bankrow->bnkname) : 'Not Available'; ?>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                            <label>Bank Account: </label> <?php echo !empty($bnkaccrow->accnm) ? htmlspecialchars($bnkaccrow->accnm) : 'Not Available'; ?>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                            <label>Transfer Amount: </label> <?php echo !empty($fthpesbt->transfer_amt) ? htmlspecialchars($fthpesbt->transfer_amt) : 'Not Available'; ?>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                            <label>Attachment: </label>
                                            <?php if (!empty($fthpesbt->attch)) {
                                                $filePath = SITE_URL . "/basic/finance/payment_assign/banktr_pay_assign/uploads/" . rawurlencode($fthpesbt->attch);
                                            ?>
                                                <a href="<?php echo $filePath; ?>" target="_blank" class="text-primary fw-bold" style="font-size: 11px;">
                                                    <i class="fa-duotone fa-file-image"></i>View Attachment
                                                </a>
                                            <?php } else {
                                                echo "<span class='text-muted'>No File</span>";
                                            } ?>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                            <label>Remarks:</label> <?php echo !empty($fthpesbt->bnktrn_remarks) ? htmlspecialchars($fthpesbt->bnktrn_remarks) : 'Not Available'; ?>
                                            <?php echo $fetchimps->bnktrn_remarks; ?>
                                        </div>

                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                            <label>Other Charges Reason:</label> <?php echo !empty($otherchrgerow->subtypenm) ? htmlspecialchars($otherchrgerow->subtypenm) : 'Not Available'; ?>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                            <label>Other Charges Amount:</label> <?php echo !empty($fthpesbt->othercharge) ? htmlspecialchars($fthpesbt->othercharge) : 'Not Available'; ?>

                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                            <label>Total Requested Amount:</label> <?php echo !empty($fthpesbt->paid_amnt) ? htmlspecialchars($fthpesbt->paid_amnt) : 'Not Available'; ?>

                                        </div> <!---rani end---------> 
                                    <?php } else  if ($fthpes->trnscto == "Bill_Discounting") {

                                        // before the total amount column not added so i add || santosh 
                                        // $biidiscqry = mysqli_query($con, "SELECT x.`id`, x.`financer_id`, x.`prj_id`, x.`subprj_id`, m.`fullname` FROM `fin_payment_entry_rxil` x INNER JOIN `mstr_emp` m ON x.`created_by`=m.`id` WHERE x.`status` = '1' AND x.`payent_id` = '$fthpes->id'");

                                        // santosh 
                                        $biidiscqry = mysqli_query($con, "SELECT x.`id`, x.`financer_id`, x.`prj_id`, x.`subprj_id`, m.`fullname`, x.`total_amount` FROM `fin_payment_entry_rxil` x INNER JOIN `mstr_emp` m ON x.`created_by`=m.`id` WHERE x.`status` = '1' AND x.`payent_id` = '$fthpes->id'");
                                        $fetch = mysqli_fetch_object($biidiscqry);

                                    ?>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mb-2">
                                            <div class="border rounded bg-light shadow-sm p-2">
                                                <label for="Financer Name"> Financer Name : </label>
                                                <?php if (!empty($fetch->financer_id)) {
                                                    echo htmlspecialchars($db->shownamefromidAlt('companynm', "prj_creditor", "id='$fetch->financer_id'"));
                                                } else {
                                                    echo '<span style="color:red;">Not Available</span>';
                                                } ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="pname"> Project Name : </label>
                                            <?php if (empty($fetch->prj_id) || $fetch->prj_id == '0') {
                                                echo '<span style="color:red;">Not Available</span>';
                                            } else {
                                                echo htmlspecialchars($db->shownamefromidAlt('pname', "prj_project", "id='$fetch->prj_id'"));
                                            } ?>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <label for="spname"> Sub-Project Name : </label>
                                            <?php if (empty($fetch->subprj_id) || $fetch->subprj_id == '0') {
                                                echo '<span style="color:red;">Not Available</span>';
                                            } else {
                                                echo htmlspecialchars($db->shownamefromidAlt('spname', "prj_subproject", "id='$fetch->subprj_id'"));
                                            } ?>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mb-2">
                                            <div class="border rounded bg-light shadow-sm p-2">
                                                <strong>Created By:</strong> <?php echo $fthname->fullname; ?>
                                            </div>
                                        </div>

                                        <div class="table-responsive col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <table class="table table-bordered w-100">
                                                <thead class="thead-dark">
                                                    <tr>
                                                        <th>SL.no</th>
                                                        <th>Invoice Type</th>
                                                        <th>Invoice Name</th>
                                                        <th>Invoice No</th>
                                                        <!-- santosh -->
                                        <?php $typeRow = mysqli_fetch_object(mysqli_query($con, "SELECT inv_type FROM fin_payment_entry_rxil_dtls WHERE payEntRxil_id = '$fetch->id' AND payent_id = '$fthpes->id' LIMIT 1"));
                                        $hdr_inv_type = $typeRow->inv_type ?? '';
                                        if ($hdr_inv_type == 1) { ?>
                                            <th>Currency</th>
                                            <th>Exchange Rate</th>
                                        <?php } ?>
                                        <th>Amount</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $sqlquery = mysqli_query($con, "SELECT * FROM fin_payment_entry_rxil_dtls WHERE payEntRxil_id = '$fetch->id' AND payent_id = '$fthpes->id'");
                                            if (mysqli_num_rows($sqlquery) > 0) {
                                                $sl = 1;
                                                while ($ftch = mysqli_fetch_object($sqlquery)) {

                                                    $invoice_type    = $fetch->inv_type;  //-1 supplier , 2-vendor, 3- transporter

                                                    switch ($invoice_type) {
                                                        case '1':
                                                            $Type = "Supplier";
                                                            break;
                                                        case '2':
                                                            $Type = "Vendor";
                                                            break;
                                                        case '3':
                                                            $Type = "Transporter";
                                                            break;
                                                        default:
                                                            $Type = "";
                                                    }

                                                    $invoice_type = ($ftch->inv_type == 1) ? 'Supplier' : (($ftch->inv_type == 2) ? 'Vendor' : 'Transporter');

                                                    if ($ftch->inv_type == 1) {
                                                        $row = mysqli_fetch_object(mysqli_query($con, "SELECT supplier_name FROM prj_supplier WHERE id = '$ftch->inv_name'"));
                                                        $invoice_name = $row->supplier_name;
                                                    } elseif ($ftch->inv_type == 2) {
                                                        $row = mysqli_fetch_object(mysqli_query($con, "SELECT vendor_name FROM prj_vendor WHERE id = '$ftch->inv_name'"));
                                                        $invoice_name = $row->vendor_name;
                                                    } else {
                                                        $row = mysqli_fetch_object(mysqli_query($con, "SELECT transport_name FROM prj_transport WHERE id = '$ftch->inv_name'"));
                                                        $invoice_name = $row->transport_name;
                                                    }

                                                    if ($ftch->inv_type == 1) {
                                                        $row = mysqli_fetch_object(mysqli_query($con, "SELECT challan_no FROM fin_inv_proc_supplier WHERE id = '$ftch->inv_no'"));
                                                        $invoice_no = $row->challan_no;
                                                    } elseif ($ftch->inv_type == 2) {
                                                        $row = mysqli_fetch_object(mysqli_query($con, "SELECT invno FROM fin_voucher WHERE id = '$ftch->inv_no'"));
                                                        $invoice_no = $row->invno;
                                                    } else {
                                                        $row = mysqli_fetch_object(mysqli_query($con, "SELECT invno FROM transport_entry WHERE id = '$ftch->inv_no'"));
                                                        $invoice_no = $row->invno;
                                                    } ?>
                                                    <tr>
                                                        <td><?php echo $sl++; ?></td>
                                                        <td><?php echo $invoice_type; ?></td>
                                                        <td><?php echo $invoice_name; ?></td>
                                                        <td><?php echo $invoice_no; ?></td>
                                                        <!-- santosh -->
                                                        <?php if ($ftch->inv_type == 1) {
                                                            // empty currency means INR
                                                            $row_currency = strtoupper(trim((string) ($ftch->currency ?? '')));
                                                            if ($row_currency === '') {
                                                                $row_currency = 'INR';
                                                            }

                                                            // empty exchange rate: 1.00 for INR, otherwise blank
                                                            $row_rate = (isset($ftch->ex_rate) && (float) $ftch->ex_rate > 0)
                                                                ? number_format((float) $ftch->ex_rate, 2, '.', '')
                                                                : (($row_currency === 'INR') ? '1.00' : '');
                                                        ?>
                                                            <td><?php echo htmlspecialchars($row_currency); ?></td>
                                                            <td><?php echo htmlspecialchars($row_rate); ?></td>
                                                        <?php } ?>
                                                        <td><?php echo $ftch->amount; ?></td>
                                                    </tr>
                                            <?php
                                                }
                                            }
                                            ?>
                                        </tbody>
                                        <tfoot>
                                            <?php
                                            $sqlqueryothr = mysqli_query($con, "SELECT DISTINCT id, subtypenm FROM fin_grouping_subtype WHERE id = '$fetch->other_reason'");
                                            if (mysqli_num_rows($sqlqueryothr) > 0) {
                                                $dataothr = mysqli_fetch_object($sqlqueryothr);
                                            ?>
                                                <tr>
                                                    <td colspan="2" align="right" style="color:blue;">Other Reason:</td>
                                                    <td colspan="2"><?php echo $dataothr->subtypenm; ?></td>
                                                    <td style="color:blue;"><?php echo number_format($fetch->other_charge, 2); ?></td>
                                                </tr>
                                            <?php } ?>
                                            <tr>
                                                <!-- santosh -->
                                                <?php if ($hdr_inv_type == 1) { ?>
                                                    <td colspan="6" align="right" style="color:blue;"><b>Total :</b></td>
                                                <?php } else { ?>
                                                    <td colspan="4" align="right" style="color:blue;"><b>Total :</b></td>
                                                <?php } ?>
                                                <td style="color:blue;"><b><?php echo number_format($fetch->total_amount, 2); ?></b></td>
                                            </tr>
                                        </tfoot>
                                        </table>
                                </div>


                            <?php } else if ($fthpes->trnscto == "Others") {

                                    $othrqr = mysqli_query($con, "SELECT o.othrhd, o.particlr,o.prj_name,o.sprj_name, o.othr_req_amt, o.is_usd_payment,o.other_currency,o.exchange_rate, s.subtypenm
                                    FROM fin_payment_entry_others o LEFT JOIN fin_grouping_subtype s ON s.id = o.other_charges_id WHERE o.payent_id = '$fthpes->id'");
                                    $fthothrs = mysqli_fetch_object($othrqr);

                                    $othrhd   = $fthothrs->othrhd;
                                    $particlr = $fthothrs->particlr;
                                    $prj_name = $fthothrs->prj_name;
                                    $sprj_name = $fthothrs->sprj_name; ?>

                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Head:</label>
                                        <?php
                                        $HeadName = '';
                                        if (!empty($othrhd)) {
                                            $HeadName = $db->shownamefromidAlt('subtypenm', 'fin_grouping_subtype', "id='$othrhd'");
                                        }
                                        echo !empty($HeadName) ? htmlspecialchars($HeadName) : '<span style="color:red;">Not Available</span>';
                                        ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Particular:</label>
                                        <?php
                                        $particularNm = '';
                                        if (!empty($othrhd) && !empty($particlr)) {
                                            $sql = mysqli_query($con, "SELECT lnkwith, col_nm FROM fin_grouping_subtype WHERE id='$othrhd' LIMIT 1");
                                            if ($sql && mysqli_num_rows($sql) > 0) {
                                                $res = mysqli_fetch_object($sql);
                                                $lnkwith = $res->lnkwith;
                                                $col_nm  = $res->col_nm;
                                                if (!empty($lnkwith) && !empty($col_nm)) {
                                                    $qury = mysqli_query($con, "SELECT `$col_nm` FROM $lnkwith WHERE id='$particlr' LIMIT 1");
                                                    if ($qury && mysqli_num_rows($qury) > 0) {
                                                        $row = mysqli_fetch_object($qury);
                                                        $particularNm = $row->$col_nm;
                                                    }
                                                }
                                            }
                                        }
                                        echo !empty($particularNm) ? htmlspecialchars($particularNm) : '<span style="color:red;">Not Available</span>';
                                        ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Project Name:</label>
                                        <?php
                                        echo (!empty($prj_name) && $prj_name != '0')
                                            ? htmlspecialchars($db->shownamefromidAlt('pname', 'prj_project', "id='$prj_name'"))
                                            : '<span style="color:red;">Not Available</span>';
                                        ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Sub-Project Name:</label>
                                        <?php
                                        echo (!empty($sprj_name) && $sprj_name != '0')
                                            ? htmlspecialchars($db->shownamefromidAlt('spname', 'prj_subproject', "id='$sprj_name'"))
                                            : '<span style="color:red;">Not Available</span>';
                                        ?>
                                    </div>
                                </div>
                                
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label>Request Amount : </label>
                                    <?php echo htmlspecialchars($fthothrs->othr_req_amt ?? 'Not Available'); ?>
                                </div>
                                
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label>Is It Paid In USD : </label>
                                    <?php echo htmlspecialchars($fthothrs->is_usd_payment ?? 'Not Available'); ?>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label>Currency : </label>
                                    <?php echo htmlspecialchars($fthothrs->other_currency ?? 'Not Available');?>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label>Exchange Rate : </label>
                                    <?php echo htmlspecialchars($fthothrs->exchange_rate ?? 'Not Available'); ?>
                                </div>
                                
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label>Other Charges Reason : </label>
                                    <?php echo htmlspecialchars($fthothrs->subtypenm ?? 'Not Available'); ?>
                                </div>

                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label>Other Charges Amount : </label>
                                    <?php echo htmlspecialchars($fthothrs->othr_req_amt ?? 'Not Available'); ?>
                                </div>

                                <?php } else if ($fthpes->trnscto == "Collection") {
                                        $collQry = mysqli_query($con, "SELECT * FROM `fin_payment_entry_collection` WHERE `payent_id` = '{$fthpes->id}'");
                                        $firstRow = mysqli_fetch_object($collQry);
                                        if ($firstRow) {
                                            $debtor = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM fin_grouping_subtype WHERE id = '{$firstRow->debtor_typ}'"));
                                            $project = mysqli_fetch_object(mysqli_query($con, "SELECT pname FROM prj_project WHERE id = '{$firstRow->prj_id}'"));
                                            if (!empty($debtor->lnkwith) && $debtor->lnkwith != 'Indivisual') {
                                                $clientQry = mysqli_query($con, "SELECT {$debtor->col_nm} FROM {$debtor->lnkwith} WHERE id = '{$firstRow->clientnm}'");
                                                $client = mysqli_fetch_object($clientQry);
                                                $clientName = !empty($client->{$debtor->col_nm}) ? $client->{$debtor->col_nm} : 'Not Available';
                                            } else {
                                                $clientName = 'Indivisual';
                                            } ?>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <h5 class="fw-bolder border-bottom" style="color:#148c98;">Collection Payment Details</h5>
                                    </div>
                                    <!-- Common Details -->

                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mb-2">
                                        <label>Debtor Type:</label>
                                        <?php echo !empty($debtor->subtypenm) ? $debtor->subtypenm : 'Not Available'; ?>
                                    </div>
                                    <!-- <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mb-2">
                                                <label>Project:</label>
                                                <?php // echo !empty($project->pname) ? $project->pname : 'Not Available'; 
                                                ?>
                                            </div> -->
                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mb-2">
                                        <label>Client Name:</label>
                                        <?php echo !empty($clientName) ? $clientName : 'Not Available'; ?>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mb-2">
                                        <label>Transaction For:</label>
                                        <?php echo !empty($firstRow->transaction_for) ? $firstRow->transaction_for : 'Not Available'; ?>
                                    </div>
                                    <?php if (!empty($firstRow->transaction_for) && $firstRow->transaction_for == 'RESCO') {
                                                $un_nm = mysqli_fetch_object(mysqli_query($con, "SELECT unitname FROM resco_unitbill WHERE id = '{$firstRow->unit_nmid}'")); ?>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mb-2">
                                            <label>UNIT Name:</label>
                                            <?php echo !empty($un_nm->unitname) ? $un_nm->unitname : 'Not Available'; ?>
                                        </div>
                                    <?php } ?>

                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mb-2">
                                        <label>Remarks:</label>
                                        <?php echo !empty($firstRow->remarks) ? $firstRow->remarks : 'Not Available'; ?>
                                    </div>

                                    <!-- ================= PROJECT / SUB PROJECT DETAILS by rani ================= -->
                                    <?php
                                            mysqli_data_seek($collQry, 0);
                                            $projectData = [];
                                            while ($row = mysqli_fetch_object($collQry)) {
                                                $projectId = $row->prj_id;

                                                if (!isset($projectData[$projectId])) {
                                                    $projectData[$projectId] = [
                                                        'project_name' => 'Not Available',
                                                        'subprojects' => [],
                                                        'project_total' => 0
                                                    ];

                                                    $projectQry = mysqli_query($con, "SELECT pname FROM prj_project WHERE id = '{$row->prj_id}'");
                                                    $projectObj = mysqli_fetch_object($projectQry);
                                                    if (!empty($projectObj->pname)) {
                                                        $projectData[$projectId]['project_name'] = $projectObj->pname;
                                                    }
                                                }
                                                // Get Sub Project Name
                                                $subproject = mysqli_fetch_object(
                                                    mysqli_query($con, "SELECT spname FROM prj_subproject WHERE id = '{$row->subprj_id}'")
                                                );

                                                $amount = (float)$row->paid_col_amt;
                                                $projectData[$projectId]['subprojects'][] = [
                                                    'subproject_name' => !empty($subproject->spname) ? $subproject->spname : 'Not Available',
                                                    'amount' => $amount
                                                ];
                                                $projectData[$projectId]['project_total'] += $amount;
                                            }
                                    ?>

                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <h5 class="fw-bolder border-bottom" style="color:#148c98;">Project / Sub Project Details</h5>
                                    </div>
                                    <?php if (!empty($projectData)) { ?>
                                        <?php foreach ($projectData as $project) { ?>
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-1">
                                                <label>Project Name:</label>
                                                <strong><?php echo htmlspecialchars($project['project_name']); ?></strong>
                                            </div>
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-3">
                                                <table class="table table-bordered table-sm">
                                                    <thead>
                                                        <tr>
                                                            <th style="width:60px;">#</th>
                                                            <th>Sub Project</th>
                                                            <th style="width:180px;">Amount</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $i = 1;
                                                        foreach ($project['subprojects'] as $subproject) {
                                                        ?>
                                                            <tr>
                                                                <td><?php echo $i++; ?></td>
                                                                <td><?php echo htmlspecialchars($subproject['subproject_name']); ?></td>
                                                                <td class="text-end"><?php echo number_format($subproject['amount'], 2); ?></td>
                                                            </tr>
                                                        <?php } ?>
                                                        <!-- ================= PROJECT TOTAL ================= -->
                                                        <tr>
                                                            <th colspan="2" class="text-end">Project Total:</th>
                                                            <th class="text-end">
                                                                <?php echo number_format($project['project_total'], 2); ?>
                                                            </th>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        <?php } ?>
                                    <?php } else { ?>
                                        <div class="col-lg-12">
                                            <span class="text-muted">No Project / Sub Project Details Available</span>
                                        </div>
                                    <?php } ?>

                                    <!---rani end -------------->
                                    <!-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                <table class="table table-bordered table-sm">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Sub Project</th>
                                                            <th>Amount</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        //query for subprojects
                                                        mysqli_data_seek($collQry, 0);
                                                        $i = 1;
                                                        while ($row = mysqli_fetch_object($collQry)) {
                                                            $subproject = mysqli_fetch_object(mysqli_query($con, "SELECT spname FROM prj_subproject WHERE id = '{$row->subprj_id}'"));
                                                        ?>
                                                            <tr>
                                                                <td><?php echo $i++; ?></td>
                                                                <td><?php echo !empty($subproject->spname) ? $subproject->spname : 'Not Available'; ?></td>
                                                                <td><?php echo !empty($row->paid_col_amt) ? number_format($row->paid_col_amt, 2) : 'Not Available'; ?></td>
                                                            </tr>
                                                        <?php } ?>
                                                    </tbody>
                                                </table>
                                            </div> -->
                                <?php } ?>
                            <?php } else if ($fthpes->trnscto == "Bonus") {
                                        $get_bonusdtls = mysqli_query($con, "SELECT x.`benif_acc`,x.`location_id`,x.`totl_bonus_paid_amount`,x.`other_charges_id`, x.`other_charge_amt`,x.`sp_remarks`,x.`month`, m.`fullname`,l.`lname`,x.`prjId`, x.`subprjId`, p.`pname`, s.`spname` FROM `fin_payment_entry_bonus` x 
                                        LEFT JOIN `fin_grouping_subtype` y ON x.`other_charges_id`=y.id 
                                        LEFT JOIN `mstr_emp` m ON x.`benif_acc`=m.id 
                                        LEFT JOIN `hr_location` l ON x.`location_id`=l.id
                                        LEFT JOIN prj_project p ON x.prjId = p.id 
                                        LEFT JOIN prj_subproject s ON x.subprjId = s.id WHERE x.`payent_id`='$fthpes->id'");
                                        $fthch_dtls = mysqli_fetch_object($get_bonusdtls);
                                        $prjNm          = ($fthch_dtls->prjId != '0') ? $fthch_dtls->pname : "<span style='color:red;'>Not Available</span>";
                                        $subprjNm       = ($fthch_dtls->subprjId != '0') ? $fthch_dtls->spname   : "<span style='color:red;'>Not Available</span>";
                            ?>

                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label>Amount : </label>
                                    <?php if (empty($fthch_dtls->totl_bonus_paid_amount)) {
                                            echo "<span style='color:red;'>Not Available</span>";
                                        } else {
                                            echo $db->formatIndianCurrencySP($fthch_dtls->totl_bonus_paid_amount, '1');
                                        } ?>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label>Beneficiary A/c : </label>
                                    <?php if (empty($fthch_dtls->benif_acc)) {
                                            echo "<span style='color:red;'>Not Available</span>";
                                        } else {
                                            echo $fthch_dtls->fullname;
                                        } ?>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label>Month : </label>
                                    <?php if (empty($fthch_dtls->month)) {
                                            echo "<span style='color:red;'>Not Available</span>";
                                        } else {
                                            echo htmlspecialchars($fthch_dtls->month);
                                        } ?>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label>Location : </label>
                                    <?php if (empty($fthch_dtls->location_id)) {
                                            echo "<span style='color:red;'>Not Available</span>";
                                        } else {
                                            echo $fthch_dtls->lname;
                                        } ?>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label for="pname"> Project Name : </label> <?php echo $prjNm; ?>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label for="spname"> Sub-Project Name : </label> <?php echo $subprjNm; ?>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label>Remarks : </label>
                                    <?php if (empty($fthch_dtls->sp_remarks)) {
                                            echo "<span style='color:red;'>Not Available</span>";
                                        } else {
                                            echo htmlspecialchars($fthch_dtls->sp_remarks);
                                        } ?>
                                </div>
                            <?php } else if ($fthpes->trnscto == "Patty_Cash") {
                                        $pc_detail_qr = mysqli_query($con, "SELECT x.*, y.unique_id, y.req_amount, y.patty_acc_number,p.pname,sp.spname
                                                                            FROM fin_payment_entry_patty_cash x
                                                                            LEFT JOIN fin_patty_cash_request y ON x.pc_req_id = y.id 
                                                                            LEFT JOIN prj_project p ON x.prj_id = p.id
                                                                            LEFT JOIN prj_subproject sp ON x.subprj_id = sp.id
                                                                            WHERE x.parent_id = '$entry_table_id'");
                                        $pc_data = mysqli_fetch_object($pc_detail_qr);
                                        $head_name = getHeadName($con, $pc_data->head_id);
                                        if ($pc_data) {
                                        }
                            ?>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 ">
                                    <label>Patty Request ID:</label> <?php echo htmlspecialchars($pc_data->unique_id); ?>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 ">
                                    <label>Requested Amount:</label> <?php echo $pc_data->request_amount; ?>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 ">
                                    <label>Head:</label>
                                    <?php echo htmlspecialchars($head_name); ?>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 ">
                                    <label>Patty Account No:</label> <?php echo htmlspecialchars($pc_data->patty_acc_number); ?>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 ">
                                    <label>Assigner Remark:</label> <span class="text-primary fw-bold"><?php echo htmlspecialchars($pc_data->remark); ?></span>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 ">
                                    <label>Attachment:</label>
                                    <?php if (!empty($pc_data->attachment)) {
                                            $filePath = "<?php echo SITE_URL; ?>/basic/finance/payment_assign/pattycash_pay_assign/uploads/" . htmlspecialchars($pc_data->attachment);
                                    ?>
                                        <a href="<?php echo $filePath; ?>" target="_blank" class="text-primary fw-bold" style="font-size: 11px;">
                                            <i class="fa-duotone fa-file-image"></i> View Attachment
                                        </a>
                                    <?php } else {
                                            echo "<span class='text-muted'>No File</span>";
                                        } ?>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 ">
                                    <label>Project:</label> <?php echo htmlspecialchars($pc_data->pname); ?>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 ">
                                    <label>Sub Project:</label> <?php echo htmlspecialchars($pc_data->spname); ?>
                                </div>


                            <?php } ?>



                            <!-- End of Transction types -->
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <h5 style="color: #148c98;">Assignemnt Approval Details</h5>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Status: </label>
                                        <span style="<?php echo $color; ?>"><?php echo $status; ?></span>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Status Details: </label>
                                        <?php echo $Statusdetils; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
    </div>
<?php } ?>
<!-- End of Payment Assignemnt Details -->


<!-- start of Review Section -->
<?php

// if (isset($_GET['rvw']) && isset($_GET['pndcnf']))   // comment 
if (isset($_GET['bimpid']) && isset($_GET['peid'])) { ?>
    <div class="row">
        <?php if ($fetchimps->pay_approval_stat == '1' && $confirmation_status != '4' && $confirmation_status != '6' && $confirmation_status != '3' && in_array($sessionid, $empdtls)) { ?>
            <div class="panel panel-default" style="margin-bottom: 8px;">
                <div class="panel-heading clearfix p-1 bg-dark">
                    <div class="pull-left">
                        <div class="nav nav-pills">
                            <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false" name="approve" id="<?= $id; ?>">Approval</a>
                            <!--<a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false" name="recheck" id="<?php //echo  $id; 
                                                                                                                                                        ?>">Recheck</a>-->
                            <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false" name="cancel" id="<?= $id; ?>">Reject</a>
                            <a class="btn btn-warning" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false" name="hold " id="<?= $id; ?>">Hold</a>
                        </div>
                    </div>
                </div>
                <!-- /.panel-heading -->
                <div class="panel-body p-1">
                    <div class="tab-content p-0">
                        <div class="tab-pane fade active in" id="approvel-pills">
                            <div class="row" id="approveform">
                                <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="cancel_rf">
                                                <h5 class="fw-bolder m-0">Approver Reason</h5>
                                            </label>
                                            <textarea class="form-control" name="message" id="message" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                            <strong style="color:red;font-size: 10px;" id="emessage"></strong>
                                        </div>
                                    </div>
                                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                        <input type="button" class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','approved','<?php echo $entry_table_id; ?>','<?php echo $confirmation_status; ?>','<?php echo $stage; ?>','<?php echo $_GET['accid']; ?>','<?php echo $_GET['peid'] ?>')" value="SUBMIT">
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="recheck-pills">
                            <div class="row">
                                <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">

                                        <div class="form-group">
                                            <label for="cancel_rf">
                                                <h5 class="fw-bolder m-0">Recheck Reason</h5>
                                            </label>
                                            <textarea class="form-control" name="msg" id="recheckmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                            <strong style="color:red;font-size: 10px;" id="recheckemessage"></strong>
                                        </div>
                                    </div>
                                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                        <input type="button" class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','recheck','<?php echo $entry_table_id; ?>','<?php echo $confirmation_status; ?>','<?php echo $stage; ?>','<?php echo $_GET['accid']; ?>','<?php echo $_GET['peid'] ?>')" value="SUBMIT">
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="reject-pills">
                            <div class="row">
                                <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="cancel_rf">
                                                <h5 class="fw-bolder m-0">Cancel Reason</h5>
                                            </label>
                                            <textarea class="form-control" name="message" id="cancelmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                            <strong style="color:red;font-size: 10px;" id="cancelemessage"></strong>
                                        </div>
                                    </div>
                                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                        <input type="button" class="btn btn-danger mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','reject','<?php echo $entry_table_id; ?>','<?php echo $confirmation_status; ?>','<?php echo $stage; ?>','<?php echo $_GET['accid']; ?>','<?php echo $_GET['peid'] ?>')" value="SUBMIT">
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="hold-pills">
                            <div class="row">
                                <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                    <div class="col-lg-5 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label>Hold Days</label>
                                            <input type="number" class="form-control" name="hold_days"
                                                id="hold_days">
                                            <div class="error-message" id="hold_days_error"
                                                style="color: red; display: none;">Please enter a valid number
                                                of days.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="cancel_rf">
                                                <h5 class="fw-bolder m-0">Hold Reason</h5>
                                            </label>
                                            <textarea class="form-control" name="message" id="holdmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                            <strong style="color:red;font-size: 10px;" id="holdemessage"></strong>
                                        </div>
                                    </div>
                                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                        <input type="button" class="btn btn-warning mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','hold','<?php echo $entry_table_id; ?>','<?php echo $confirmation_status; ?>','<?php echo $stage; ?>','<?php echo $_GET['accid']; ?>','<?php echo $_GET['peid'] ?>'" value="SUBMIT">
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.panel-body -->
            </div>
        <?php } else if ($fetchimps->pay_approval_stat == '1' && $confirmation_status == '4' && in_array($sessionid, $empdtls)  && $hold_byid == $sessionid) { ?>
            <div class="panel panel-default">
                <div class="panel-heading clearfix p-1 bg-dark">
                    <div class="pull-left">
                        <div class="nav nav-pills">
                            <a class="btn btn-success" href="#release-pills" role="button" data-toggle="tab" aria-expanded="false" name="release" id="<?= $id; ?>">Release</a>
                            <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false" name="cancel" id="<?= $id; ?>">Reject</a>
                        </div>
                    </div>
                </div>
                <!-- /.panel-heading -->
                <div class="panel-body p-1">
                    <div class="tab-content p-0">
                        <div class="tab-pane fade active in" id="release-pills">
                            <div class="row" id="approveform">
                                <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">

                                        <div class="form-group">
                                            <label for="cancel_rf">
                                                <h5 class="fw-bolder m-0">Release Reason</h5>
                                            </label>
                                            <textarea class="form-control" name="message" id="releasemessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                            <strong style="color:red;font-size: 10px;" id="releaseemessage"></strong>
                                        </div>
                                    </div>
                                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                        <input type="button" class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','release','<?php echo $entry_table_id; ?>','<?php echo $confirmation_status; ?>','<?php echo $stage; ?>','<?php echo $_GET['accid']; ?>','<?php echo $_GET['peid'] ?>')" value="SUBMIT">
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="reject-pills">
                            <div class="row">
                                <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">

                                        <div class="form-group">
                                            <label for="cancel_rf">
                                                <h5 class="fw-bolder m-0">Reject Reason</h5>
                                            </label>
                                            <textarea class="form-control" name="msg" id="cancelmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                            <strong style="color:red;font-size: 10px;" id="cancelemessage"></strong>
                                        </div>
                                    </div>
                                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                        <input type="button" class="btn btn-danger mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','reject','<?php echo $entry_table_id; ?>','<?php echo $confirmation_status; ?>','<?php echo $stage; ?>','<?php echo $_GET['accid']; ?>','<?php echo $_GET['peid'] ?>')" value="SUBMIT">
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
<?php } ?>
<!-- End of Review Section -->

<!--  history taril  -->
<div class="row">
    <div class="panel panel-default" style="margin-bottom: 8px;">
        <div class="panel-heading bg-dark">
            <h5 class="fw-bolder m-0">
                <i class="fa-duotone fa-rectangle-list fa-beat"></i> Approval Trail
            </h5>
        </div>
        <div class="panel-body" style="padding: 5px;">
            <div class="table-responsive fixed-table-container">

                <table class="table table-bordered table-fixed thead" id="example235" style="margin-bottom: 0px;">
                    <thead>
                        <tr>
                            <th class="bg-dark">Sl.NO</th>
                            <th class="bg-dark">Status</th>
                            <th class="bg-dark">Action By</th>
                            <th class="bg-dark">Message</th>
                            <th class="bg-dark">Trail Date</th>
                            <th class="bg-dark">IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $rqstid = $_GET['peid'];
                        $msgqr = mysqli_query($con, "SELECT x.*, y.fullname  FROM `payment_assign_cnfm_htry` x INNER JOIN `mstr_emp` y ON x.`stat_msg_by` = y.`id` WHERE x.`parent_id`='$rqstid'  ORDER BY x.id ASC");
                        $i = 1;

                        if ($msgqr && mysqli_num_rows($msgqr) > 0) {
                            while ($row = mysqli_fetch_object($msgqr)) {

                                $approveTime = $row->created_on;
                                $newapproveTime = date('h:i A', strtotime($approveTime));

                                // Format date
                                $created_on = $row->created_on;
                                $con_datefomat = getdateformat($con); // e.g., D-M-Y
                                $con_dt = date($con_datefomat, strtotime($created_on)); ?>
                                <tr>
                                    <td class="text-center"><?php echo $i; ?></td>
                                    <td class="text-center"><?php echo $row->stage_remark; ?></td>
                                    <td class="text-center">
                                        <?php echo htmlspecialchars($row->fullname); ?>
                                    </td>
                                    <td class="text-center"><?php echo htmlspecialchars($row->aprvlmsg); ?></td>
                                    <td class="text-center"><?php echo $con_dt . " " . $newapproveTime; ?></td>
                                    <td class="text-center"><?php echo htmlspecialchars($row->ipaddress); ?></td>
                                </tr>
                        <?php $i++;
                            }
                        } else {
                            echo "<tr><td colspan='6' class='text-danger text-center'>There is no Record present at this Time</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>

<!-- End of  histtory trail code -->


</div>

<div id="Loader"></div>

<!-- End of modal -->
</div>
<?php include('../../new_footer.php'); ?>
<!--<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>-->
<script src="https://unpkg.com/sweetalert@1.1.3/dist/sweetalert.min.js"></script>
<link rel="stylesheet" href="https://unpkg.com/sweetalert@1.1.3/dist/sweetalert.css">

<script>
    function togglePreview(btn) {
        const container = document.getElementById('statementTableContainer');
        container.classList.toggle('expanded');

        const icon = btn.querySelector('i');
        if (container.classList.contains('expanded')) {
            icon.classList.remove('fa-expand');
            icon.classList.add('fa-compress');
            btn.title = "Collapse Full Statement";
        } else {
            icon.classList.remove('fa-compress');
            icon.classList.add('fa-expand');
            btn.title = "Preview Full Statement";
        }
    }

    function actionfunction(menuid, action, rowid, status, stageno, accid, peid) {
        let message = '';
        let holdDays = '';
        let errorMessageElement = '';
        let buttonSelector = '';
        switch (action) {
            case 'approved':
                message = $('#message').val();
                errorMessageElement = '#emessage';
                buttonSelector = ".approvalbtn.btn-success";
                break;
            case 'recheck':
                message = $('#recheckmessage').val();
                errorMessageElement = '#recheckemessage';
                buttonSelector = ".approvalbtn.btn-success";
                break;
            case 'reject':
                message = $('#cancelmessage').val();
                errorMessageElement = '#cancelemessage';
                buttonSelector = ".approvalbtn.btn-danger";
                break;
            case 'release':
                message = $('#releasemessage').val();
                errorMessageElement = '#releaseemessage';
                buttonSelector = ".approvalbtn.btn-success";
                break;
            case 'hold':
                message = $('#holdmessage').val();
                holdDays = $('#hold_days').val();
                errorMessageElement = '#holdemessage';
                buttonSelector = ".approvalbtn.btn-warning";

                if (holdDays.trim() === '' || isNaN(holdDays) || parseInt(holdDays) <= 0) {
                    $('#hold_days').css('border', '2px solid #ec1313');
                    $('#hold_days_error').text('Please enter a valid number of days.').show().delay(4000).fadeOut();
                    $('#hold_days').focus();
                    return false;
                }
                break;
        }

        if (message.trim() === '') {
            $(errorMessageElement).html('! Kindly provide your desired instructions or message').show().delay(4000).fadeOut();
            $(`${errorMessageElement.replace('message', '')}`).css('border', '1px solid #ec1313').focus();
            return false;
        }
        var $textmessage, $actionmessage;

        if (action == 'approved') {
            $textmessage = 'Successfully Approved !';
            $actionmessage = "Do you want to approve the Payment Request!";
        } else if (action == 'hold') {
            $textmessage = 'Successfully Hold !';
            $actionmessage = "Do you want to hold the Payment Request!";
        } else if (action == 'reject') {
            $textmessage = 'Successfully Rejected !';
            $actionmessage = "Do you want to reject the Payment Request!";
        } else if (action == 'release') {
            $textmessage = 'Successfully Released !';
            $actionmessage = "Do you want to release the Payment Request!";
        } else if (action == 'recheck') {
            $textmessage = 'Successfully Rechecked !';
            $actionmessage = "Do you want to recheck the Payment Request!";
        }

        //var redireurl = (gettypes == 'pendings') ? '../approvals/pendingapprovals.php' : redirecturl;
        var confirmation = confirm($actionmessage);
        let clickedBtn = $(buttonSelector).filter(function() {
            return $(this).val().toUpperCase() === "SUBMIT";
        });
        clickedBtn.prop('disabled', true).val('Submitting...');
        if (confirmation == true) {
            $(".approvalbtn").attr('disabled', 'disabled'); // Disable the button immediately
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/bankassign/cnf_approval_submit.php",
                data: {
                    'reqaprvlmsg': message,
                    'menuid': menuid,
                    'action': action,
                    'rowid': rowid,
                    'status': status,
                    'stageno': stageno,
                    'holdDays': holdDays,
                    'accid': accid,
                    'peid': peid
                },
                type: 'POST',
                success: function(data) {
                    if (data == 1) {
                        swal({
                            title: 'Payment Confirmation!',
                            text: $textmessage,
                            type: 'success',
                            confirmButtonText: 'Ok'
                        }, function() {
                            window.location.href = "<?php echo SITE_URL; ?>/basic/finance/bankassign/confirmation_approval.php";
                        });
                    } else if (data == 2) {
                        swal({
                            title: 'Payment Confirmation!',
                            text: $textmessage,
                            type: 'error',
                            confirmButtonText: 'Ok'
                        }, function() {
                            location.reload(); // Reload page
                        });
                    } else {
                        swal({
                            title: 'Payment Confirmation!',
                            text: data || 'Unknown error occurred.',
                            type: 'error',
                            confirmButtonText: 'Ok'
                        }, function() {
                            location.reload();
                        });
                        // Fallback to reset button state
                        clickedBtn.prop('disabled', false).val('Submit');
                    }
                },
                error: function() {
                    swal("Error", "There was an issue with your request. Please try again.", "error");
                    // Reset button state in case of AJAX error
                    clickedBtn.prop('disabled', false).val('Submit');
                }

            });
        } else {
            $(".approvalbtn").removeAttr('disabled'); // Re-enable button if the action is canceled
            return false;
        }
        //}
    }
</script>

<!-- Sreedhar Custome style of Dynamic back and Image modal view -->
<script>
    $(document).ready(function() {
        //$('#backButton').on('click', navigateBack);
        $('.imgDiv').each(function() {
            let $imgs = $(this).find('img');
            ezoom.onInit($imgs, {
                hideControlBtn: false,
                onClose: function(result) {
                    console.log('Closed from', this, result);
                },
                onRotate: function(result) {
                    console.log('Rotated from', this, result);
                },
            });
        });

    });

    function navigateBack(event) {
        if (event) event.preventDefault();
        var previousPageURLs = sessionStorage.getItem('previousPageURLJrnlPay');
        if (previousPageURLs) {
            window.location.href = previousPageURLs;
        } else {
            <?php
            $redirectUrl = '';
            if ($previous == 'lst1') {
                $redirectUrl = '../panel/journallistbyme.php';
            } else if ($previous == 'lst2') {
                $redirectUrl = '../panel/journallistforme.php';
            } else if ($previous == 'lst3') {
                $redirectUrl = '../panel/journalrequest.php';
            } else if ($previous == 'lst4') {
                $redirectUrl = '../panel/canceljournallist.php';
            } else {
                $redirectUrl = 'index.php';
            }
            echo "window.location.href = '" . addslashes($redirectUrl) . "';";
            ?>
        }
    }
</script>