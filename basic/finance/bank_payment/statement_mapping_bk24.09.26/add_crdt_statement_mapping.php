<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');
require_once('../../../new_header.php');
include('../../../approvalmatrixfunction.php');
include_once('functions.php');
$created_by      = $_SESSION['ERP_SESS_ID'];
$created_by_name = $_SESSION['ERP_SESS_FULLNAME'];

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // ==============================
    // Main Query
    // ==============================
    $sql = mysqli_query($con, "SELECT sub_type, beneficiary_id, account_num, org_id, prj_id, subprj_id, txn_id, txn_date, pstd_date, txn_type, cheque_no, credit_amt, debit_amt, txn_balance, txn_desc, attmt, created_by FROM fin_coll_stmt_map WHERE id='$id' LIMIT 1");
    $row_main = mysqli_fetch_object($sql);

    if (!$row_main) {
        echo "<script>
        alert('Mapping record not found.');
        window.location.href = 'my_statement.php';
        </script>";
        exit;
    }

    if ((int)$row_main->created_by !== (int)$created_by) {
        echo "<script>
        alert('Something went wrong. Please try again later.');
        window.location.href = 'my_statement.php';
        </script>";
        exit;
    }

    // ==============================
    // Title
    // ==============================
    $title    = "Update Bank Statement Mapping ";
} else {
    $title = "Bank Statement Mapping ";

    $map_id     = $_GET['map_id'] ?? '';
    $txnId      = $_GET['txnId'] ?? '';
    $txnDate    = $_GET['txnDate'] ?? '';

    $pstdDate   = $_GET['pstdDate'] ?? '';
    $txnDesc    = $_GET['txnDesc'] ?? '';
    $chequeNo   = $_GET['chequeNo'] ?? '';

    $txnType    = $_GET['txnType'] ?? '';
    $sielzCode  = $_GET['sielzCode'] ?? '';
    $txntypeCode= $_GET['txntypeCode'] ?? '';
    $dmt_acunt  = $_GET['dmt_acunt'] ?? '';
    $creditAmt  = $_GET['creditAmt'] ?? '0.00';
    $debitAmt   = $_GET['debitAmt'] ?? '0.00';
    $txnBalance = $_GET['txnBalance'] ?? '0.00';
    if(!empty($sielzCode) && $txntypeCode=='C'){
        $get_dtls = mysqli_query($con, "SELECT x.*, y.`subtypenm` FROM `fin_beneficiary_virtual_accuntdtls` x INNER JOIN `fin_grouping_subtype` y ON x.subtype=y.`id` WHERE x.`account_no` = '$sielzCode' AND x.`apvl_status`='1' AND x.`entry_stats`='1'");
        // $ftch_dtls = mysqli_fetch_object($get_dtls);
        // $credit_subtypId = $ftch_dtls->subtype;
        // $credit_subtypNm = $ftch_dtls->subtypenm;
        // $beneficiaryId   = $ftch_dtls->beneficiary_id;
        if ($get_dtls && mysqli_num_rows($get_dtls) > 0) {
            $found_in_table  = true;
            $ftch_dtls = mysqli_fetch_object($get_dtls);
            $credit_subtypId = $ftch_dtls->subtype;
            $credit_subtypNm = $ftch_dtls->subtypenm;
            $beneficiaryId   = $ftch_dtls->beneficiary_id;
            $beneficiary_nm  = $ftch_dtls->beneficiary_nm;
            $banknm          = $ftch_dtls->banknm;
            $account_no      = $ftch_dtls->account_no;
            $org_id          = $ftch_dtls->org_id;
            $prj_id          = $ftch_dtls->prj_id;
            $subprj_id       = $ftch_dtls->subprj_id;

            // Resolve display names for Organisation / Project / Sub Project
            if (!empty($org_id)) {
                $org_q = mysqli_query($con, "SELECT organisation FROM prj_organisation WHERE id='" . mysqli_real_escape_string($con, $org_id) . "' LIMIT 1");
                if ($org_q && mysqli_num_rows($org_q) > 0) {
                    $org_name = mysqli_fetch_object($org_q)->organisation;
                }
            }
            if (!empty($prj_id)) {
                $prj_q = mysqli_query($con, "SELECT pname FROM prj_project WHERE id='" . mysqli_real_escape_string($con, $prj_id) . "' LIMIT 1");
                if ($prj_q && mysqli_num_rows($prj_q) > 0) {
                    $prj_name = mysqli_fetch_object($prj_q)->pname;
                }
            }
            if (!empty($subprj_id)) {
                $subprj_q = mysqli_query($con, "SELECT spname FROM prj_subproject WHERE id='" . mysqli_real_escape_string($con, $subprj_id) . "' LIMIT 1");
                if ($subprj_q && mysqli_num_rows($subprj_q) > 0) {
                    $subprj_name = mysqli_fetch_object($subprj_q)->spname;
                }
            }
        }
    }
}

// ==============================
// Get Beneficiary Name By Account Number
// ==============================
?>
<title><?php echo $title; ?> : Suryam Group</title>
<link rel="stylesheet" href="styles.css">
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center"><?php echo $title; ?>
                    <span class="float-right list_icon mt-1">
                        <?php 
                        if (!empty($map_id)) { $backUrl = SITE_URL."/basic/finance/bank_payment/statement_mapping/statement_credit_map_list.php" ;
                        ?>

                            <a href="<?php echo $backUrl; ?>">
                                <i class="fa-duotone fa-square-left fa-xl"></i>
                            </a>

                        <?php } else { $backUrl = SITE_URL."/basic/finance/bank_payment/statement_mapping/my_statement.php" ; ?>

                            <a href="#" onclick="history.back(); return false;">
                                <i class="fa-duotone fa-square-left fa-xl"></i>
                            </a>

                        <?php } ?>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel-body p-1">
                    <form id="form_submit" class="form-row" method="post" enctype="multipart/form-data">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="row mt-2 mb-2">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="row">
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="demat_acuntNo">Demat Account Numbers</label><span class="span"> *</span>
                                                <input type="text" name="demat_acuntNo" id="demat_acuntNo" class="form-control" placeholder="Demat Account Number" readonly="" value="<?php echo $dmt_acunt;?>">
                                                <input type="hidden" name="demat_acuntNo_hid" id="demat_acuntNo_hid" value="<?php echo htmlspecialchars($dmt_acunt); ?>">
                                                <small id="demat_acuntNo_error" class="modal_error"></small>
                                            </div>
                                        </div>
                                        <!-- <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="virtul_acuntNo">Virtual Account Numbers</label><span class="span"> *</span>
                                                <input type="text" name="virtul_acuntNo" id="virtul_acuntNo" class="form-control" placeholder="Virtual Account Numbers" readonly="" value="<?php echo $sielzCode;?>">
                                                <small id="virtul_acuntNo_error" class="modal_error"></small>
                                            </div>
                                        </div> -->
                                    </div>
                                    
                                    <div class="row">

                                        <!-- Subtype -->
                                        <?php /*?>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="subtype">SubType <span style="color:red">*</span></label>
                                                <select class="form-control select2" name="subtype" id="subtype">
                                                    <?php
                                                    if (isset($_GET['prid'])) {
                                                        $hdid = $other->othrhead;
                                                        $gethdqr = mysqli_query($con, "SELECT id,subtypenm FROM fin_grouping_subtype WHERE id='$hdid' AND lnkwith!='Indivisual' AND lnkwith!=''");
                                                        $fchhd = mysqli_fetch_object($gethdqr);
                                                        echo "<option value='" . $fchhd->id . "'>" . $fchhd->subtypenm . "</option>";
                                                    }
                                                    ?>
                                                    <option value="">-- Select SubType --</option>
                                                    <?php
                                                    $getheadqr = mysqli_query($con, "SELECT id,subtypenm FROM fin_grouping_subtype WHERE status='1' AND id!='$hdid' AND lnkwith!='Indivisual' AND lnkwith!=''");
                                                    while ($fthhd = mysqli_fetch_object($getheadqr)) {
                                                        echo "<option value='" . $fthhd->id . "'>" . $fthhd->subtypenm . "</option>";
                                                    }
                                                    ?>
                                                </select>
                                                <small id="subtype_error" class="modal_error"></small>
                                            </div>
                                        </div>
                                        <!-- Beneficiary Name -->
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="beneficiary">Beneficiary <span style="color:red">*</span></label>
                                                <div class="accunt-wrapper">
                                                    <select class="form-control select2" name="beneficiary" id="beneficiary" required>
                                                        <?php
                                                        if (isset($_GET['prid'])) {
                                                            $sql = mysqli_query($con, "SELECT lnkwith, col_nm FROM fin_grouping_subtype WHERE id='$other->othrhead'");
                                                            $res = mysqli_fetch_object($sql);
                                                            $lnkwith = $res->lnkwith;
                                                            $col_nm = $res->col_nm;
                                                            $prclrid = $other->prtclr;
                                                            $gtprtclr = mysqli_query($con, "SELECT id, $col_nm FROM $lnkwith WHERE id='$prclrid'");
                                                            $fthprtclr = mysqli_fetch_object($gtprtclr);
                                                            echo "<option value='" . $fthprtclr->id . "'>" . $fthprtclr->$col_nm . "</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                    <div id="bene_loader" class="spinner"></div>
                                                </div>
                                                    <small id="beneficiary_error" class="modal_error"></small>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="org">Organisation Name</label><span class="span"> *</span>
                                                <select name="org" id="org" class="form-control select2" <?php //echo isset($id) ? '' : 'disabled'; ?>>
                                                    <option value="">Select Organisation</option>
                                                    <?php
                                                    $query_type = "SELECT id, organisation FROM `prj_organisation` WHERE status='1'";
                                                    $res = mysqli_query($con, $query_type);
                                                    while ($row = mysqli_fetch_object($res)) {
                                                        $selected = ($row_main->org_id == $row->id) ? 'selected' : '';
                                                        echo "<option value='{$row->id}' $selected>{$row->organisation}</option>";
                                                    }
                                                    ?>
                                                </select>
                                                <small id="org_error" class="modal_error"></small>
                                            </div>
                                        </div>
                                        <!-- Account Number -->
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Beneficiary Account Number <span class="modal_error"> *</span></label>
                                                <input type="text" class="form-control" name="accunt_num" id="accunt_num" placeholder="Account Number" readonly value="<?php echo ($id) ? htmlspecialchars($row_main->account_num) : ''; ?>">
                                                <small id="accunt_num_error" class="modal_error"></small>
                                            </div>
                                        </div>
                                        <?php */?>
                                        <!-- Subtype -->
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="subtype">
                                                SubType <span style="color:red">*</span>
                                            </label>
                                            <?php if ($found_in_table) { ?>
                                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($credit_subtypNm); ?>" readonly>
                                            <input type="hidden" name="subtype" id="subtype" value="<?php echo htmlspecialchars($credit_subtypId); ?>">
                                            <?php } else { ?>
                                                <select class="form-control select2" name="subtype" id="subtype">
                                                    <?php
                                                    if (isset($_GET['prid'])) { $hdid = $other->othrhead;
                                                        $gethdqr = mysqli_query($con, "SELECT id,subtypenm FROM fin_grouping_subtype WHERE id='$hdid' AND lnkwith!='Indivisual' AND lnkwith!=''");
                                                        $fchhd = mysqli_fetch_object($gethdqr);
                                                        echo "<option value='".$fchhd->id."'>".$fchhd->subtypenm."</option>";
                                                    }
                                                    ?>
                                                    <option value="">-- Select SubType --</option>
                                                    <?php
                                                    $getheadqr = mysqli_query($con,"SELECT id,subtypenm FROM fin_grouping_subtype WHERE status='1' AND id!='$hdid' AND lnkwith!='Indivisual' AND lnkwith!=''"
                                                    );
                                                    while ($fthhd = mysqli_fetch_object($getheadqr)) {
                                                        echo "<option value='".$fthhd->id."'>".$fthhd->subtypenm."</option>";
                                                    }
                                                    ?>
                                                </select>
                                            <?php } ?>
                                            <small id="subtype_error" class="modal_error"></small>
                                        </div>
                                    </div>
                                        <!-- Beneficiary Name -->
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="beneficiary">
                                            Beneficiary <span style="color:red">*</span>
                                        </label>
                                        <div class="accunt-wrapper">
                                            <?php if ($found_in_table) { ?>
                                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($beneficiary_nm); ?>" readonly>
                                        <input type="hidden" name="beneficiary" id="beneficiary" value="<?php echo htmlspecialchars($beneficiaryId); ?>">
                                        <?php } else { ?>
                                        <select class="form-control select2" name="beneficiary" id="beneficiary" required>
                                            <?php
                                            if (isset($_GET['prid'])) {
                                                $sql = mysqli_query($con, "SELECT lnkwith, col_nm FROM fin_grouping_subtype WHERE id='$other->othrhead'");

                                                $res = mysqli_fetch_object($sql);
                                                $lnkwith = $res->lnkwith;
                                                $col_nm  = $res->col_nm;
                                                $prclrid = $other->prtclr;
                                                $gtprtclr = mysqli_query($con,"SELECT id, $col_nm FROM $lnkwith WHERE id='$prclrid'");
                                                $fthprtclr = mysqli_fetch_object($gtprtclr);
                                                echo "<option value='".$fthprtclr->id."'>".$fthprtclr->$col_nm."</option>";
                                            }
                                            ?>
                                                </select>
                                                <div id="bene_loader" class="spinner"></div>
                                            <?php } ?>
                                        </div>
                                        <small id="beneficiary_error" class="modal_error"></small>
                                    </div>
                                </div>
                                        <!-- bf Account Number -->
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Beneficiary Account Number <span class="modal_error"> *</span></label>
                                                <input type="text" class="form-control" name="bf_accunt_num" id="bf_accunt_num" placeholder="Account Number" readonly value="<?php echo ($id) ? htmlspecialchars($row_main->account_num) : ''; ?>">
                                                <input type="hidden" name="bf_accunt_num_hidd" id="bf_accunt_num_hidd" value="<?php echo htmlspecialchars($row_main->account_num); ?>">
                                                <small id="accunt_num_error" class="modal_error"></small>
                                            </div>
                                        </div>


                                        <!-- organisation -->
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="org">Organisation Name</label><span class="span"> *</span>
                                                <?php if ($found_in_table) { ?>
                                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($org_name); ?>" readonly>
                                                <input type="hidden" name="org" id="org" value="<?php echo htmlspecialchars($org_id); ?>">
                                                <?php } else { ?>
                                                <select name="org" id="org" class="form-control select2" <?php //echo isset($id) ? '' : 'disabled'; ?>>
                                                    <option value="">Select Organisation</option>
                                                    <?php
                                                    $query_type = "SELECT id, organisation FROM `prj_organisation` WHERE status='1'";
                                                    $res = mysqli_query($con, $query_type);
                                                    while ($row = mysqli_fetch_object($res)) {
                                                        $selected = ($row_main->org_id == $row->id) ? 'selected' : '';
                                                        echo "<option value='{$row->id}' $selected>{$row->organisation}</option>";
                                                    }
                                                    ?>
                                                </select>
                                                <?php } ?>
                                                <small id="org_error" class="modal_error"></small>
                                            </div>
                                        </div>
                                        
                                    </div>

                                    <div class="row">

                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="prj">Project Name</label><span class="span"> *</span>

                                                <div class="accunt-wrapper">

                                                    <select name="prj" id="prj" class="form-control select2">
                                                        <?php
                                                            $project_data = getProjectRecords($con, $org_id);
                                                            foreach ($project_data as $prj) {
                                                                $selected = ($prj['id'] == $row_main->prj_id) ? 'selected' : '';
                                                                echo "<option value='{$prj['id']}' $selected>" . $prj['name'] . "</option>";
                                                            }
                                                        ?>
                                                    </select>
                                                    <small id="prj_error" class="modal_error"></small>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="subprj">Sub Project</label><span class="span"> *</span>
                                                <select name="subprj" id="subprj" class="form-control select2" <?php echo isset($id) ? '' : 'disabled'; ?>>
                                                    <?php
                                                    if (isset($id)) {
                                                        $subproject_data = getSubprojectRecords($con, $row_main->prj_id);
                                                        foreach ($subproject_data as $subprj) {
                                                            $selected = ($subprj['id'] == $row_main->subprj_id) ? 'selected' : '';
                                                            echo "<option value='{$subprj['id']}' $selected>" . $subprj['name'] . "</option>";
                                                        }
                                                    } else {
                                                        echo "<option value=''>--Select Sub Project--</option>";
                                                    }
                                                    ?>
                                                </select>
                                                <small id="subprj_error" class="modal_error"></small>
                                            </div>
                                        </div>

                                        <!-- Transaction ID -->
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Customer Reference No. <span class="modal_error">*</span></label>

                                                <input type="text" class="form-control" name="txn_id" id="txn_id" placeholder="<?php empty($txnId) ? 'Not Available' : 'Customer Reference No.'; ?>" value="<?php echo $id ? $row_main->txn_id : htmlspecialchars($txnId ?? '', ENT_QUOTES, 'UTF-8'); ?>" readonly>
                                                <small id="txn_id_error" class="modal_error"></small>
                                            </div>
                                        </div>

                                        <!-- Transaction Date -->
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Transaction Date <span class="modal_error">*</span></label>

                                                <input type="text" class="form-control" name="txn_date" id="txn_date" placeholder="<?php empty($txnDate) ? 'Not Available' : 'Transaction Date'; ?>" value="<?php echo $id ? $row_main->txn_date : htmlspecialchars($txnDate ?? '', ENT_QUOTES, 'UTF-8'); ?>" readonly>
                                                <small id="txn_date_error" class="modal_error"></small>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="row">

                                        <!-- Payment Date -->
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Payment Date <span class="modal_error">*</span></label>

                                                <input type="text" class="form-control" name="pstd_date" id="pstd_date" placeholder="<?php empty($pstdDate) ? 'Not Available' : 'Payment Date'; ?>" value="<?php echo $id ? $row_main->pstd_date : htmlspecialchars($pstdDate ?? '', ENT_QUOTES, 'UTF-8'); ?>" readonly>
                                                <small id="pstd_date_error" class="modal_error"></small>
                                            </div>
                                        </div>

                                        <!-- Transaction Type -->
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Transaction Type <span class="modal_error">*</span></label>

                                                <input type="text" class="form-control" name="txn_type" id="txn_type" placeholder="<?php empty($txnType) ? 'Not Available' : 'Transaction Type'; ?>" value="<?php echo $id ? $row_main->txn_type : htmlspecialchars($txnType ?? '', ENT_QUOTES, 'UTF-8'); ?>" readonly>
                                                <small id="txn_type_error" class="modal_error"></small>
                                            </div>
                                        </div>

                                        <!-- Cheque Number -->
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Cheque Number </label>

                                                <input type="text" class="form-control" name="cheque_no" id="cheque_no" placeholder="<?php empty($chequeNo) ? 'Not Available' : 'Cheque Number'; ?>" value="<?php echo $id ? $row_main->cheque_no : htmlspecialchars($chequeNo ?? '', ENT_QUOTES, 'UTF-8'); ?>" readonly>
                                            </div>
                                        </div>

                                        <!-- Credit Amount -->
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Credit Amount </label>

                                                <input type="text" class="form-control" name="credit_amt" id="credit_amt" placeholder="<?php empty($creditAmt) ? 'Not Available' : 'Credit Amount'; ?>" value="<?php echo $id ? $row_main->credit_amt : htmlspecialchars($creditAmt ?? '0.00', ENT_QUOTES, 'UTF-8'); ?>" readonly>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="row">

                                        <!-- Debit Amount -->
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Debit Amount </label>

                                                <input type="text" class="form-control" name="debit_amt" id="debit_amt" placeholder="<?php empty($debitAmt) ? 'Not Available' : 'Debit Amount'; ?>" value="<?php echo $id ? $row_main->debit_amt : htmlspecialchars($debitAmt ?? '0.00', ENT_QUOTES, 'UTF-8'); ?>" readonly>
                                            </div>
                                        </div>

                                        <!-- Running Balance -->
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Running Balance</label>

                                                <input type="text" class="form-control" name="txn_balance" id="txn_balance" placeholder="<?php empty($txnBalance) ? 'Not Available' : 'Running Balance'; ?>" value="<?php echo $id ? $row_main->txn_balance : htmlspecialchars($txnBalance ?? '0.00', ENT_QUOTES, 'UTF-8'); ?>" readonly>
                                            </div>
                                        </div>

                                        <!-- Narrative -->
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Narrative</label>

                                                <textarea class="form-control" class="form-control" name="txn_desc" id="txn_desc" placeholder="<?php empty($txnDesc) ? 'Not Available' : 'Narrative'; ?>" readonly><?php echo $id ? $row_main->txn_desc : htmlspecialchars($txnDesc ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="row">

                                        <!-- Attchment -->
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="attmt">Attachment</label><span class="span"> *</span>
                                                <input type="file" class="form-control" id="attmt" name="attmt" accept=".jpg,.jpeg,.png">
                                                <small class="form-text text-muted">
                                                    Allowed file types: JPG, JPEG, PNG.
                                                </small>
                                                <input type="hidden" name="old_attmt" id="old_attmt" value="<?= $row_main->attmt; ?>">
                                                <?php if (isset($_GET['id']) && !empty($row_main->attmt)) { ?>
                                                    <div style="margin-top:5px;">
                                                        <a href="images/<?= $row_main->attmt; ?>" target="_blank">View Current File</a>
                                                    </div>
                                                    <!-- For Download -->
                                                    <a href="images/<?= $row_main->attmt; ?>" download>Download</a>
                                                <?php  } ?>
                                                <small id="attmt_error" class="modal_error"></small>
                                            </div>
                                        </div>

                                        <!-- Message -->
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="reqmsg" class="required">Message/Remarks</label><span class="span"> *</span>
                                                <textarea class="form-control" name="reqmsg" id="reqmsg" rows="2" placeholder="Any Remarks or Message" autocomplete="off"></textarea>
                                                <small id="reqmsg_error" class="modal_error"></small>
                                            </div>
                                        </div>

                                        <div class="col-sm-3">
                                            <div class="form-group mt-3">
                                                <button type="submit" class="form-control btn btn-success" id="submit"><?= isset($id) ? 'Update' : 'Submit';  ?></button>
                                            </div>
                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 erp-loader"></div>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script src="<?php echo SITE_URL; ?>/basic/finance/bank_payment/statement_mapping/Common_JS/validation.js"></script>
<script>
    const map_id = "<?php echo $map_id; ?>";
    const SITE_URL = "<?= SITE_URL; ?>/basic/finance/bank_payment/statement_mapping/submit_form.php";
    const id = "<?php echo isset($_GET['id']) ? $_GET['id'] : ''; ?>";
    const created_by = "<?php echo $created_by; ?>";
    const created_by_name = "<?php echo $created_by_name; ?>";
    const return_url = "<?php echo $backUrl; ?>";
    $(document).ready(function() {

        // ===================================================
        // Validate file input for bank details and BHIM screenshot
        // ===================================================
        $('.attmt').on('change', function() {
            const file = this.files[0];

            if (!file) return;

            const validTypes = ['image/jpeg', 'image/png', 'image/jpg'];
            const fileName = file.name.toLowerCase();
            const validExtensions = ['.jpg', '.jpeg', '.png'];

            const isValidType = validTypes.includes(file.type);
            const isValidExtension = validExtensions.some(ext => fileName.endsWith(ext));

            if (!isValidType || !isValidExtension) {
                alert('Only JPG, JPEG, and PNG files are allowed.');

                $(this).val(''); // reset input
            }
        });

        // ===================================================
        // On Change Of Subtype Get Beneficiary Names
        // =================================================== 
        /*$(document).ready(function() {

            const beneficiaryId = '<?php echo !empty($beneficiaryId) ? $beneficiaryId : ''; ?>';
        
            if (beneficiaryId !== '') {
                $('#subtype').trigger('change');
            }
        
        });*/
        $('#subtype').on('change', function() {

            const subtypeId = $(this).val();
            const beneficiaryId = '<?php echo !empty($beneficiaryId) ? $beneficiaryId : ''; ?>';

            // Reset dropdown
            $('#beneficiary')
                .empty()
                .append('<option value="">Loading...</option>')
                .prop('readonly', true);

            // Show spinner
            $('#bene_loader').show();

            $.ajax({
                type: 'POST',
                url: '<?php echo SITE_URL; ?>/basic/finance/bank_payment/statement_mapping/fetch_beneficiary.php',
                data: {
                    subtype_id: subtypeId,
                    beneficiaryId:beneficiaryId,
                    action: "actionSubtype"
                },
                dataType: 'json',
                beforeSend: function() {
                    $(".erp-loader").html(`
                        <div id="preloader-background">
                            <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                            <svg id="centre-logo" width="0.833in" height="0.931in">
                                <image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />
                            </svg>
                            
                        </div>
                    `);
                },
                success: function(data) {
                    if (
                        (typeof data === 'object' && data.status == 'session_expired') ||
                        (typeof data === 'string' && data.indexOf('"status":"session_expired"') !== -1)
                    ) {
                        window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                        return;
                    }
                    $('#beneficiary')
                        .empty()
                        .append('<option value="">--Select Beneficiary--</option>');

                    if (Array.isArray(data) && data.length > 0) {

                        //---old 
                        $.each(data, function(i, item) {
                            $('#beneficiary').append(`<option value="${item.id}">${item.name}</option>`);
                            
                        });

                    } else {
                        $('#beneficiary').append('<option value="">No beneficiary found</option>');
                    }
                    // $('#phone_no,#pan_card,#gstin,#email').val('').prop('readonly', true);
                    $('#beneficiary').prop('disabled', false);
                    //$('#beneficiary').trigger('change');
                },

                error: function(xhr) {
                    console.log("Error:", xhr.responseText);

                    $('#beneficiary')
                        .empty()
                        .append('<option value="">Error fetching beneficiaries</option>')
                        .prop('disabled', false);
                },

                complete: function() {
                    // ✅ ALWAYS hide spinner
                    $('#bene_loader').hide();
                    $('.erp-loader').html('');
                }
            });
        });

        // ===================================================
        // On Change Of Beneficiary Get Account Number
        // ===================================================
        $('#beneficiary').on('change', function() {

            const beneId = $(this).val();
            const subtype = $('#subtype').val();

            $('#accunt_loader').show();
            //$('#org').prop('disabled', true);
            $('#prj').prop('disabled', true);
            $('#subprj').prop('disabled', true);

            $.ajax({
                type: 'POST',
                url: '<?php echo SITE_URL; ?>/basic/finance/bank_payment/statement_mapping/fetch_beneficiary.php',
                data: {
                    subtype: subtype,
                    beneficiary_id: beneId,
                    action: "actionBeneficiary"
                },
                dataType: 'json',
                beforeSend: function() {
                    $(".erp-loader").html(`
                        <div id="preloader-background">
                            <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                            <svg id="centre-logo" width="0.833in" height="0.931in">
                                <image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />
                            </svg>
                        </div>
                    `);
                },
                success: function(data) {

                    if (
                        (typeof data === 'object' && data.status == 'session_expired') ||
                        (typeof data === 'string' && data.indexOf('"status":"session_expired"') !== -1)
                    ) {
                        window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                        return;
                    }

                    if (data.status === "success") {
                        $("#bf_accunt_num").val(data.account_no || "");
                        $("#bf_accunt_num_hidd").val(data.account_no || "");
                        $('#org').prop('disabled', false);
                    } else {
                        $("#bf_accunt_num").val("");
                        $("#bf_accunt_num_hidd").val("");
                    }
                },

                complete: function() {
                    $('#accunt_loader').hide();
                    $('.erp-loader').html('');
                }
            });
        });

        // ===================================================
        // On Change Of Organisation Get Project
        // ===================================================
        $('#org').on('change', function() {

            const org_id = $(this).val();

            // Reset Project
            $('#prj').empty().append('<option value="">--Select Project--</option>').prop('disabled', true).trigger('change.select2');

            // Reset Sub Project
            $('#subprj').empty().append('<option value="">--Select Sub Project--</option>').prop('disabled', true).trigger('change.select2');

            if (!org_id) {
                return;
            }

            $.ajax({
                type: 'POST',
                url: '<?php echo SITE_URL; ?>/basic/finance/bank_payment/statement_mapping/fetch_beneficiary.php',

                data: {
                    org_id: org_id,
                    action: 'actionOrganisation'
                },

                dataType: 'json',

                beforeSend: function() {
                    $(".erp-loader").html(`
                        <div id="preloader-background">
                            <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                            <svg id="centre-logo" width="0.833in" height="0.931in">
                                <image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />
                            </svg>
                        </div>
                    `);
                },

                success: function(data) {
                    if (data.status === 'session_expired') {
                        window.location.href =
                            '<?php echo SITE_URL; ?>/index.php?msg=3';
                        return;
                    }

                    $('#prj').empty().append('<option value="">--Select Project--</option>');

                    if (data.status === 'success' && Array.isArray(data.data) && data.data.length > 0) {
                        $.each(data.data, function(index, item) {
                            $('#prj').append($('<option>', {
                                value: item.id,
                                text: item.name
                            }));
                        });
                        $('#prj').prop('disabled', false);
                    } else {
                        $('#prj').append('<option value="">No Project Found</option>').prop('disabled', true);
                    }

                    $('#prj').trigger('change.select2');
                },

                error: function(xhr) {
                    console.log('Organisation AJAX Error:', xhr.responseText);

                    $('#prj').empty().append('<option value="">Error Loading Projects</option>').prop('disabled', true).trigger('change.select2');
                },

                complete: function() {
                    $('#org_loader').hide();
                    $('.erp-loader').html('');
                }
            });

        });

        // ===================================================
        // On Change Of Project Get Sub Project
        // ===================================================
        $('#prj').on('change', function() {

            const prj_id = $(this).val();

            // Reset Sub Project
            $('#subprj')
                .empty()
                .append('<option value="">--Select Sub Project--</option>')
                .prop('disabled', true)
                .trigger('change.select2');

            if (!prj_id) {
                return;
            }

            $.ajax({
                type: 'POST',
                url: '<?php echo SITE_URL; ?>/basic/finance/bank_payment/statement_mapping/fetch_beneficiary.php',

                data: {
                    prj_id: prj_id,
                    action: 'actionProject'
                },

                dataType: 'json',

                beforeSend: function() {
                    $(".erp-loader").html(`
                        <div id="preloader-background">
                            <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                            <svg id="centre-logo" width="0.833in" height="0.931in">
                                <image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />
                            </svg>
                        </div>
                    `);
                },

                success: function(data) {
                    if (data.status === 'session_expired') {
                        window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                        return;
                    }

                    $('#subprj').empty().append('<option value="">--Select Sub Project--</option>');

                    if (data.status === 'success' && Array.isArray(data.data) && data.data.length > 0) {
                        $.each(data.data, function(index, item) {
                            $('#subprj').append(
                                $('<option>', {
                                    value: item.id,
                                    text: item.name
                                })
                            );
                        });
                        $('#subprj').prop('disabled', false);

                    } else {

                        $('#subprj').append('<option value="">No Sub Project Found</option>').prop('disabled', true);
                    }

                    $('#subprj').trigger('change.select2');
                },

                error: function(xhr) {

                    console.log('Project AJAX Error:', xhr.responseText);

                    $('#subprj').empty().append('<option value="">Error Loading Sub Projects</option>').prop('disabled', true).trigger('change.select2');
                },

                complete: function() {
                    $('#subprj_loader').hide();
                    $('.erp-loader').html('');
                }
            });

        });
    });
</script>