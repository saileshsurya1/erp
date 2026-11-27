<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../new_header.php');
include('../../../approvalmatrixfunction.php');
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
?>
<title> Internal Fund Transfer</title>
<link rel="stylesheet" href="inf.css">
<?php
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id > 0) {
    // Fetch main record
    $main_q = mysqli_query($con, "SELECT * FROM internal_fund_transfer WHERE id = '$id'");
    $main_data = mysqli_fetch_object($main_q);

    // Fetch FROM details
    $from_q = mysqli_query($con, "SELECT * FROM internal_fund_transfer_details WHERE parent_id = '$id' AND `type` = 'FROM'");
    $from_data = mysqli_fetch_object($from_q);
    $acccountTypeFrom = $from_data->account_type;
    if ($acccountTypeFrom == '1') {
        $acccountTypeFrom = 'Bank Account';
    } else if ($acccountTypeFrom == '2') {
        $acccountTypeFrom = 'Working Captial Account';
    }


    // Fetch TO details
    $to_q = mysqli_query($con, "SELECT * FROM internal_fund_transfer_details WHERE parent_id = '$id' AND `type` = 'TO'");
    $to_data = mysqli_fetch_object($to_q);
    $date_only = date('Y-m-d', strtotime($main_data->created_at));
    $acccountTypeTo = $to_data->account_type;
    if ($acccountTypeTo == '2') {
        $acccountTypeTo = 'Working Captial Account';
    } else if ($acccountTypeTo == '1') {
        $acccountTypeTo = 'Bank Account';
    }
}
function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
    $sqlqry = mysqli_query($con, "select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
    while ($fetchs = mysqli_fetch_object($sqlqry)) {
        $returnfld = $fetchs->$scrchfld;
    }
    return $returnfld;
}
$main_table_id = $main_data->id;
//For request Approval
$url = 'finance/payment/inbnk_fund_transefer/payapproval_internal_fund_transfer.php';
$menuid = getMenuById($con, $url);
$total_aprv_stage = getTotalapprovalstage($con, $menuid);
$parallel_stage =  $main_data->parallel_stage;
$parallel_approver_id =  $main_data->parallel_approver_id;
$stage = $main_data->current_aprvl_stage;
$status_ap = $main_data->approval_status;
$request_amount = $main_data->transfer_amt;
$gettable = 'internal_fund_aprvl_msg';
$colfield1 = 'request_id';
$colfield2 = 'stat_msg_by';
$colfield3 = 'req_status';
$project_id = $from_data->prjId;
$subproj_id = $from_data->subprjId;
$stageColumnHistory = "reqaprvstg";
$created_by = $main_data->created_by;
$dept_id = getdeptid($con, $created_by);
$refdata1 = $main_data->id;
$approver_query = mysqli_query($con, "SELECT `stat_msg_by` FROM internal_fund_aprvl_msg WHERE  request_id = '$main_table_id' AND req_status = '4' ORDER BY `created_on` DESC LIMIT 1");
$approver = mysqli_fetch_object($approver_query);
$hold_byid = $approver->stat_msg_by;
$orgn_id = $from_data->org_id;
$action_button_show = checkbutton($con, $menuid, $stage, $status_ap, $project_id, $subproj_id, $dept_id, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, $orgn_id);
$empdtls = explode(',', $action_button_show);

$tblid = "id"; // primary key of main table
$refid = $main_data->id;
if ($status_ap == 0 || $status_ap == 2) {
    $data =  payliststatuswith($con, $menuid, $stage, $status_ap, $project_id, $subproj_id, $dept_id, $request_amount, $created_by, $gettable, $colfield1, $colfield2, $colfield3, $tblid, $refid, $stageColumnHistory, $orgn_id);
} else {
    $data = statuswithother($con, 'internal_fund_aprvl_msg', 'request_id', $main_data->id, $status_ap, 'stat_msg_by');
}
if ($status_ap == '0') {
    $status = 'Request Raised';
    $color = 'color: Orange';
} elseif ($status_ap != '1') {
    $status = getstatus($con, 'internal_fund_aprvl_msg', 'request_id', $main_data->id, 'stage_remark', 'req_status');
    $color = 'color: Red';
    $status = $status;
} elseif ($status_ap == '1') {
    $status = 'Approved';
    $color = 'color: green';
}
//end request Approval
//Start banking approval
$bnk_url = 'finance/payment/inbnk_fund_transefer/banking_approval_list.php';
$bnk_menuid = getMenuById($con, $bnk_url);
$bnk_total_aprv_stage = getTotalapprovalstage($con, $bnk_menuid);
// $bnk_parallel_stage =  $main_data->parallel_stage;
// $bnk_parallel_approver_id =  $main_data->parallel_approver_id;
$bnk_stage = $main_data->banking_approval_stage;
$bnk_status_ap = $main_data->banking_status;
$bnk_request_amount = $main_data->transfer_amt;
$bnk_gettable = 'internal_fund_bnk_aprvl_msg';
$bnk_colfield1 = 'request_id';
$bnk_colfield2 = 'stat_msg_by';
$bnk_colfield3 = 'req_status';
$bnk_project_id = $from_data->prjId;
$bnk_subproj_id = $from_data->subprjId;
$bnk_stageColumnHistory = "reqaprvstg";
$bnk_created_by = $main_data->created_by;
$bnk_dept_id = getdeptid($con, $created_by);
$bnk_refdata1 = $main_data->id;
$bnk_approver_query = mysqli_query($con, "SELECT `stat_msg_by` FROM internal_fund_bnk_aprvl_msg WHERE  request_id = '$main_table_id' AND req_status = '4' ORDER BY `created_on` DESC LIMIT 1");
$bnk_approver = mysqli_fetch_object($approver_query);
$bnk_orgn_id = $from_data->org_id;
$bnk_action_button_show = checkbutton($con, $bnk_menuid, $bnk_stage, $bnk_status_ap, $bnk_project_id, $bnk_subproj_id, $bnk_dept_id, $bnk_request_amount, $bnk_gettable, $bnk_colfield1, $bnk_refdata1, $bnk_colfield2, $bnk_colfield3, $bnk_created_by, $bnk_stageColumnHistory, $bnk_orgn_id);
$bnk_empdtls = explode(',', $bnk_action_button_show);

$bnk_tblid = "id"; // primary key of main table
$bnk_refid = $main_data->id;
if ($bnk_status_ap == 0 || $bnk_status_ap == 2) {
    $bnk_data =  payliststatuswith($con, $bnk_menuid, $bnk_stage, $bnk_status_ap, $bnk_project_id, $bnk_subproj_id, $bnk_dept_id, $bnk_request_amount, $bnk_created_by, $bnk_gettable, $bnk_colfield1, $bnk_colfield2, $bnk_colfield3, $bnk_tblid, $bnk_refid, $bnk_stageColumnHistory, $bnk_orgn_id);
} else {
    $bnk_data = statuswithother($con, 'internal_fund_bnk_aprvl_msg', 'request_id', $main_data->id, $bnk_status_ap, 'stat_msg_by');
}
if ($bnk_status_ap == '0') {
    $bnk_status = 'Banking approval pending';
    $bnk_color = 'color: Orange';
} elseif ($bnk_status_ap != '1') {
    $bnk_status = getstatus($con, 'internal_fund_bnk_aprvl_msg', 'request_id', $main_data->id, 'stage_remark', 'req_status');
    $bnk_color = 'color: Red';
    $bnk_status = $bnk_status;
} elseif ($bnk_status_ap == '1') {
    $bnk_status = 'Approved';
    $bnk_color = 'color: green';
}
//End Banking approval
?>
<div id="wrapper">
    <div id="page-wrapper" style="font-size: 1.15rem;">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <div class="alert-success p-3 fw-bolder d-flex align-items-center position-relative mt-1 mb-2">

                    <!-- Title (centered absolutely) -->
                    <div class="position-absolute w-100 text-center">
                        <h4 class="m-0">Internal Fund Transfer</h4>
                    </div>

                    <!-- Right-aligned buttons -->
                    <div class="ml-auto d-flex gap-2">
                        <a href="internalfund_pdf.php?id=<?= $main_data->id ?>"
                            class="btn btn-light" data-toggle="tooltip" data-placement="top"
                            title="Download PDF with all fields" target="_blank">
                            <i class="fa-sharp fa-solid fa-file-pdf fa-lg" style="color:#f33c09ff;"></i>
                        </a>
                        <a onclick="downloadexcel()"
                            class="btn btn-light" data-toggle="tooltip" data-placement="top"
                            title="Download Excel with all fields">
                            <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color:#28c76f;"></i>
                        </a>
                        <a href="javascript:history.back()"
                            id="backButton" class="btn btn-light" data-toggle="tooltip"
                            data-placement="top" title="Go Back">
                            <i class="fa-duotone fa-square-left fa-xl"></i>
                        </a>
                    </div>

                </div>
            </div>
        </div>


        <!-- Payement REquest Details -->
        <div class="row">
            <?php if ($main_data->payment_type == '1') { ?>
                <div class="panel panel-default shadow-sm rounded" style="margin-bottom: 8px;background-color: #00e5ff !important;">
                <?php } else { ?>
                    <div class="panel panel-default shadow-sm rounded" style="margin-bottom: 8px;">
                    <?php } ?>
                    <!-- Panel Heading -->
                    <div class="panel-heading bg-dark text-white p-3 rounded-top">
                        <h5 class="fw-bold m-0">
                            <i class="fa-duotone fa-rectangle-list fa-beat"></i> Details
                        </h5>
                    </div>
                    <div class="panel-body bg-light p-4 rounded-bottom">
                        <!-- FROM Section -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-3 border-bottom pb-2">
                                <i class="fa fa-arrow-circle-left me-1"></i> <b>From</b>
                            </h6>
                            <div class="row gy-4">
                                <div class="col-sm-6 col-md-3"><strong>Organization:</strong> <span><?php echo !empty($from_data->org_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $from_data->org_id) : 'Not Available'; ?></span></div>
                                <div class="col-sm-6 col-md-3"><strong>Project:</strong> <span><?php echo !empty($from_data->subprjId) ? getDtls($con, 'pname', 'prj_project', 'id', $from_data->prjId) : 'Not Available'; ?></span></div>
                                <div class="col-sm-6 col-md-3"><strong>Sub Project:</strong> <?php echo !empty($from_data->subprjId) ? getDtls($con, 'spname', 'prj_subproject', 'id', $from_data->subprjId) : 'Not Available'; ?></div>
                                <div class="col-sm-6 col-md-3"><strong>Account Type:</strong> <?php echo !empty($from_data->account_type) ? $acccountTypeFrom : 'Not Available'; ?></div>
                                <div class="col-sm-6 col-md-3">
                                    <strong>Bank Name:</strong>
                                    <?php
                                    $actypeId = $from_data->account_type;
                                    if ($actypeId == '2') {
                                        $sql = mysqli_query($con, "SELECT x.id, x.bnkname FROM fin_work_capital x INNER JOIN fin_bankaccount y ON (x.id = y.bnkname) WHERE y.acc_type ='2' AND x.id='$from_data->bank_name_id' AND x.scndstg_apv='1'");
                                        if (mysqli_num_rows($sql) > 0) {
                                            while ($row = mysqli_fetch_object($sql)) {
                                                echo $row->bnkname;
                                            }
                                        } else {
                                            echo "No Record Found";
                                        }
                                    } else if ($actypeId == '1') {
                                        $bnk_details_id = mysqli_query($con, "SELECT `id`, `bnkname` FROM `fin_bank` WHERE id = '$from_data->bank_name_id'");
                                        while ($fth_bnk_details = mysqli_fetch_object($bnk_details_id)) {
                                            echo "$fth_bnk_details->bnkname";
                                        }
                                    } else {
                                        echo "In-Valid Request";
                                    }
                                    ?>
                                </div>

                                <div class="col-sm-6 col-md-3">
                                    <strong>Main Bank Name:</strong>
                                    <?php
                                    if ($actypeId == '1') {
                                        $bank_name_q = mysqli_query($con, "SELECT id,bankname FROM fin_bankname WHERE `status`='1' AND id = '$from_data->bank_id'");
                                        if (mysqli_num_rows($bank_name_q) > 0) {
                                            while ($bank_name = mysqli_fetch_object($bank_name_q)) {
                                                echo $bank_name->bankname;
                                            }
                                        } else {
                                            echo "No Bank Found";
                                        }
                                    } else if ($actypeId == '2') {
                                        $sql = mysqli_query($con, "SELECT x.id, x.bnkname FROM fin_work_capital x  WHERE  x.scndstg_apv='1' AND x.id ='$from_data->bank_id' ");
                                        if (mysqli_num_rows($sql) > 0) {
                                            while ($row = mysqli_fetch_object($sql)) {
                                                echo  $row->bnkname;
                                            }
                                        } else {
                                            echo "No Record Found";
                                        }
                                    }
                                    ?>
                                </div>
                                <div class="col-sm-6 col-md-3">
                                    <strong>Account Name:</strong>
                                    <?php
                                    if ($actypeId == '1') {
                                        $acc_nm = mysqli_query($con, "SELECT `id`, `accnm` FROM `fin_bankaccount` WHERE id = '$from_data->acc_name_id'");
                                        $fth_acc_nm = mysqli_fetch_object($acc_nm);
                                        echo  $fth_acc_nm->accnm;
                                    } else if ($actypeId == '2') {
                                        $sql = mysqli_query($con, "SELECT x.id, x.alies_name FROM fin_work_capital x  WHERE  x.scndstg_apv='1' AND x.id ='$from_data->bank_id' ");
                                        if (mysqli_num_rows($sql) > 0) {
                                            while ($row = mysqli_fetch_object($sql)) {
                                                echo $row->alies_name;
                                            }
                                        }
                                    }
                                    ?>
                                </div>
                                <div class="col-sm-6 col-md-3"><strong>Account Number:</strong> <?php echo !empty($from_data->acc_number) ? $from_data->acc_number : 'Not Available'; ?></div>
                                <div class="col-sm-6 col-md-3"><strong>Available Balance:</strong> <span class="text-success fw-bold"><?php echo !empty($from_data->avail_bal) ? number_format($from_data->avail_bal, 2) : 'Not Available'; ?></span></div>
                                <div class="col-sm-6 col-md-3">
                                    <strong>From Type:</strong>
                                    <?php
                                    // --- From Account Type Logic ---
                                    if ($actypeId == '1') {
                                        echo $from_type = '<span style="color:blue;">Bank</span>';
                                    } else if ($actypeId == '2') {
                                        echo $from_type = '<span style="color:blue;">Working Capital</span>';
                                    } else {
                                        echo $from_type = '<span style="color:red;">Not Available</span>';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>

                        <!-- TO Section -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-3 border-bottom pb-2">
                                <i class="fa fa-arrow-circle-right me-1"></i> <b>To</b>
                            </h6>
                            <div class="row gy-4">
                                <div class="col-sm-6 col-md-3"><strong>Organization:</strong> <span><?php echo !empty($to_data->org_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $to_data->org_id) : 'Not Available'; ?></span></div>
                                <div class="col-sm-6 col-md-3"><strong>Project:</strong> <span><?php echo !empty($to_data->subprjId) ? getDtls($con, 'pname', 'prj_project', 'id', $to_data->prjId) : 'Not Available'; ?></span></div>
                                <div class="col-sm-6 col-md-3"><strong>Sub Project:</strong> <?php echo !empty($to_data->subprjId) ? getDtls($con, 'spname', 'prj_subproject', 'id', $to_data->subprjId) : 'Not Available'; ?></div>
                                <div class="col-sm-6 col-md-3"><strong>Account Type:</strong> <?php echo !empty($to_data->account_type) ? $acccountTypeTo : 'Not Available'; ?></div>
                                <div class="col-sm-6 col-md-3">
                                    <strong>Account Name:</strong>
                                    <?php
                                    $actypeId_to = $to_data->account_type;
                                    if ($actypeId_to == '2') {
                                        $sql = mysqli_query($con, "SELECT x.id, x.bnkname FROM fin_work_capital x INNER JOIN fin_bankaccount y ON (x.id = y.bnkname) WHERE y.acc_type ='2' AND x.id='$to_data->bank_name_id' AND x.scndstg_apv='1' limit 1");
                                        if (mysqli_num_rows($sql) > 0) {
                                            while ($row = mysqli_fetch_object($sql)) {
                                                echo $row->bnkname;// alies_name is used to store bank name
                                            }
                                        } else {
                                            echo "No Record Found";
                                        }
                                    } else if ($actypeId_to == '1') {
                                        $bnk_details_id = mysqli_query($con, "SELECT `id`, `bnkname` FROM `fin_bank` WHERE id = '$to_data->bank_name_id'");
                                        while ($fth_bnk_details = mysqli_fetch_object($bnk_details_id)) {
                                            echo "$fth_bnk_details->bnkname";
                                        }
                                    } else {
                                        echo "In-Valid Request";
                                    }
                                    ?>
                                </div>
                                <div class="col-sm-6 col-md-3">
                                    <strong>Main Bank Name:</strong>
                                    <?php
                                    if ($actypeId_to == '1') {
                                        $bank_name_q = mysqli_query($con, "SELECT id,bankname FROM fin_bankname WHERE `status`='1' AND id = '$to_data->bank_id'");
                                        if (mysqli_num_rows($bank_name_q) > 0) {
                                            while ($bank_name = mysqli_fetch_object($bank_name_q)) {
                                                echo $bank_name->bankname;
                                            }
                                        } else {
                                            echo "No Bank Found";
                                        }
                                    } else if ($actypeId_to == '2') {
                                        $sql = mysqli_query($con, "SELECT x.id, x.alies_name FROM fin_work_capital x  WHERE x.scndstg_apv='1' AND x.id ='$to_data->bank_id' ");
                                        if (mysqli_num_rows($sql) > 0) {
                                            while ($row = mysqli_fetch_object($sql)) {
                                                echo  $row->alies_name;// Alias Name 
                                            }
                                        } else {
                                            echo "No Record Found";
                                        }
                                    }
                                    ?>
                                </div>
                                <div class="col-sm-6 col-md-3">
                                    <strong>Account Name:</strong>
                                    <?php
                                    if ($actypeId_to == '2') {
                                        $sql = mysqli_query($con, "SELECT x.id, x.alies_name FROM fin_work_capital x INNER JOIN fin_bankaccount y ON (x.id = y.bnkname) WHERE y.acc_type ='2' AND x.id='$to_data->acc_name_id' AND x.scndstg_apv='1' limit 1");
                                        if (mysqli_num_rows($sql) > 0) {
                                            $row = mysqli_fetch_object($sql);
                                            echo $row->alies_name;// alies_name is used to store bank name
                                            
                                        } else {
                                            echo "No Record Found";
                                        }
                                    } else if ($actypeId_to == '1') {
                                        //--old
                                        /* $bnk_details_id = mysqli_query($con, "SELECT `id`, `bnkname` FROM `fin_bank` WHERE id = '$to_data->acc_name_id'");
                                        $fth_bnk_details = mysqli_fetch_object($bnk_details_id);
                                        echo "$fth_bnk_details->bnkname"; */
                                        //--New
                                        $bnk_details_id = mysqli_query($con, "SELECT `id`, `accnm` FROM `fin_bankaccount` WHERE id = '$to_data->acc_name_id'");
                                        $fth_bnk_details = mysqli_fetch_object($bnk_details_id);
                                        echo "$fth_bnk_details->accnm";
                                    } else {
                                        echo "In-Valid Request";
                                    }
                                    ?>
                                </div>
                                <div class="col-sm-6 col-md-3">
                                    <strong>Branch Name:</strong>
                                    <?php
                                    if ($actypeId_to == '1') {
                                        $acc_nm = mysqli_query($con, "SELECT `id`, `accnm` FROM `fin_bankaccount` WHERE id = '$to_data->acc_name_id'");
                                        $fth_acc_nm = mysqli_fetch_object($acc_nm);
                                        echo  $fth_acc_nm->accnm;
                                    } else if ($actypeId_to == '2') {
                                        $sql = mysqli_query($con, "SELECT x.id, x.bnkbranchnm FROM fin_work_capital x  WHERE x.scndstg_apv='1' AND x.id ='$to_data->acc_name_id' ");
                                        if (mysqli_num_rows($sql) > 0) {
                                            while ($row = mysqli_fetch_object($sql)) {
                                                echo $row->bnkbranchnm;
                                            }
                                        }
                                    } 
                                    ?>
                                </div>
                                <div class="col-sm-6 col-md-3"><strong>Account Number:</strong> <?php echo !empty($to_data->acc_number) ? $to_data->acc_number : 'Not Available'; ?></div>
                                <div class="col-sm-6 col-md-3"><strong>Available Balance:</strong> <span class="text-success fw-bold"><?php echo !empty($to_data->avail_bal) ? number_format($to_data->avail_bal, 2) : 'Not Available'; ?></span></div>
                                <div class="col-sm-6 col-md-3">
                                    <strong>To Type:</strong>
                                    <?php
                                    // --- To Account Type Logic ---
                                    if ($actypeId_to == '1') {
                                        echo $to_type = '<span style="color:blue;">Bank</span>';
                                    } else if ($actypeId_to == '2') {
                                        echo $to_type = '<span style="color:blue;">Working Capital</span>';
                                    } else {
                                        echo $to_type = '<span style="color:red;">Not Available</span>';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <!-- Transaction Details -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-3 border-bottom pb-2">
                                <i class="fa fa-info-circle me-1"></i> <b>Transaction Details</b>
                            </h6>
                            <div class="row gy-4">
                                <div class="col-md-3">
                                    <strong>Transfer Amount:</strong>
                                    <span class="badge tbc bg-success">
                                        <?php echo !empty($main_data->transfer_amt) ? number_format($main_data->transfer_amt, 2) : 'Not Available'; ?>
                                    </span>
                                </div>
                                <?php
                                function convertNumberToWords($number)
                                {
                                    $words = array(
                                        '0' => '',
                                        '1' => 'One',
                                        '2' => 'Two',
                                        '3' => 'Three',
                                        '4' => 'Four',
                                        '5' => 'Five',
                                        '6' => 'Six',
                                        '7' => 'Seven',
                                        '8' => 'Eight',
                                        '9' => 'Nine',
                                        '10' => 'Ten',
                                        '11' => 'Eleven',
                                        '12' => 'Twelve',
                                        '13' => 'Thirteen',
                                        '14' => 'Fourteen',
                                        '15' => 'Fifteen',
                                        '16' => 'Sixteen',
                                        '17' => 'Seventeen',
                                        '18' => 'Eighteen',
                                        '19' => 'Nineteen',
                                        '20' => 'Twenty',
                                        '30' => 'Thirty',
                                        '40' => 'Forty',
                                        '50' => 'Fifty',
                                        '60' => 'Sixty',
                                        '70' => 'Seventy',
                                        '80' => 'Eighty',
                                        '90' => 'Ninety'
                                    );

                                    $digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');
                                    $number = (int)$number;
                                    if ($number == 0) return 'Zero';

                                    $str = '';
                                    $i = 0;
                                    $divider = array(100, 10, 100, 100, 100);

                                    while ($number > 0 && $i < count($divider)) {
                                        $rem = $number % $divider[$i];
                                        $number = (int)($number / $divider[$i]);

                                        if ($rem > 0) {
                                            $plural = ($rem > 9) ? '' : '';
                                            $str = (($rem < 21) ? $words[$rem] :
                                                $words[floor($rem / 10) * 10] . ' ' . $words[$rem % 10]) . ' ' .
                                                $digits[$i] . ' ' . $str;
                                        }
                                        $i++;
                                    }

                                    return trim($str) . ' Only';
                                }
                                ?>
                                <div class="col-md-3">
                                    <strong>Amount In Words:</strong>
                                    <?php echo !empty($main_data->transfer_amt) ? convertNumberToWords($main_data->transfer_amt) : 'Not Available'; ?>
                                </div>
                                <div class="col-md-3">
                                    <strong>Responsible Person:</strong>
                                    <?php
                                    if (!empty($main_data->respose_person)) {
                                        $empId = $main_data->respose_person;
                                        $sqlEmp = "SELECT x.id AS empID, x.position AS desig, y.fullname AS name,d.dept_name, x.employee_id, y.status FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND y.id = '" . $empId . "' UNION  SELECT x.id AS empID,x.position AS desig, x.emp_name AS name,d.dept_name,x.employee_id,y.status FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.id = '" . $empId . "'";
                                        $empRes = mysqli_query($con, $sqlEmp);
                                        if ($empData = mysqli_fetch_object($empRes)) {
                                            echo $empData->name . " (" . (!empty($empData->dept_name) ? $empData->dept_name : 'NA') . ", " . (!empty($empData->desig) ? $empData->desig : 'NA') . ", " . (!empty($empData->employee_id) ? $empData->employee_id : 'NA') . ")";
                                        } else {
                                            echo "Not Available";
                                        }
                                    } else {
                                        echo "Not Available";
                                    }
                                    ?>
                                </div>
                                <div class="col-md-3">
                                    <strong>Created By:</strong>
                                    <?php
                                    if (!empty($main_data->created_by)) {
                                        $empId = $main_data->created_by;
                                        $sqlEmp = "SELECT x.id AS empID, x.position AS desig, y.fullname AS name,d.dept_name, x.employee_id, y.status FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND y.id = '" . $empId . "' UNION  SELECT x.id AS empID,x.position AS desig, x.emp_name AS name,d.dept_name,x.employee_id,y.status FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.id = '" . $empId . "'";
                                        $empRes = mysqli_query($con, $sqlEmp);
                                        if ($empData = mysqli_fetch_object($empRes)) {
                                            echo $empData->name . " (" . (!empty($empData->dept_name) ? $empData->dept_name : 'NA') . ", " . (!empty($empData->desig) ? $empData->desig : 'NA') . ", " . (!empty($empData->employee_id) ? $empData->employee_id : 'NA') . ")";
                                        } else {
                                            echo "Not Available";
                                        }
                                    } else {
                                        echo "Not Available";
                                    }
                                    ?>

                                </div>
                                <div class="col-md-3">
                                    <strong>Creation Date:</strong>
                                    <?php echo !empty($main_data->created_at) ? date('d-M-Y', strtotime($main_data->created_at)) : 'Not Available'; ?>
                                </div>
                                <div class="col-md-3">
                                    <strong>Purpose:</strong>
                                    <?php echo !empty($main_data->purpose_desc) ? nl2br(htmlspecialchars($main_data->purpose_desc)) : 'Not Available'; ?>
                                </div>
                                <div class="col-md-3">
                                    <strong>Remarks:</strong>
                                    <?php echo !empty($main_data->remark) ? nl2br(htmlspecialchars($main_data->remark)) : 'Not Available'; ?>
                                </div>

                                <?php if (!empty($main_data->attachments)) {
                                    $attachment_files = explode('#', $main_data->attachments);
                                ?>
                                    <div class="col-md-6 mb-2">
                                        <strong>Uploaded File:</strong><br>
                                        <?php
                                        foreach ($attachment_files as $filename) {
                                            $file_path = 'uploads/' . $filename;
                                            $file_ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                                        ?>
                                            <?php if (in_array(strtolower($file_ext), ['jpg', 'jpeg', 'png', 'gif'])) { ?>
                                                <a href="<?= htmlspecialchars($file_path) ?>" target="_blank">
                                                    <i class="fa-solid fa-image fa-lg me-1"></i>
                                                    <?= basename($file_path) ?>
                                                </a>
                                            <?php } elseif ($file_ext == 'pdf') { ?>
                                                <a href="<?php echo $file_path ?>" target="_blank">
                                                    <i class="fa-solid fa-file-pdf fa-lg text-danger me-1"></i> View PDF
                                                </a>
                                            <?php } elseif (in_array($file_ext, ['xls', 'xlsx', 'csv'])) { ?>
                                                <a href="<?php echo $file_path ?>" target="_blank">
                                                    <i class="fa-solid fa-file-excel fa-lg text-success me-1"></i> Download Excel
                                                </a>
                                            <?php } else { ?>
                                                <a href="<?php echo $file_path ?>" target="_blank">
                                                    <i class="fa-solid fa-file fa-lg me-1"></i> Download File
                                                </a>
                                        <?php }
                                        } ?>
                                    </div>
                                <?php
                                }
                                ?>

                            </div>
                        </div>


                        <!-- Approval Details -->
                        <div>
                            <h6 class="fw-bold text-warning mb-3 border-bottom pb-2"><i class="fa-solid fa-file-signature me-1"></i> <b>Approval Details</b></h6>
                            <div class="row gy-4">
                                <div class="col-md-3"><strong>Status:</strong> <span class="badge tbc <?php echo ($status_ap == 1) ? 'bg-success' : (($status_ap == 0) ? 'bg-warning text-dark' : 'bg-danger'); ?>"><?php echo !empty($status) ? $status : 'Not Available'; ?></span></div>
                                <div class="col-md-9"><strong>Status Details:</strong> <?php echo !empty($data) ? $data : 'Not Available'; ?></div>
                            </div>
                        </div>
                        <!-- Banking Approval -->
                        <?php if ($status_ap == '1') { ?>
                            <div>
                                <h6 class="fw-bold text-warning mb-3 border-bottom pb-2"><i class="fa-solid fa-building-columns me-1"></i> <b>Banking Approval Details</b></h6>
                                <div class="row gy-4">
                                    <div class="col-md-3"><strong>Status:</strong> <span class="badge tbc <?php echo ($bnk_status_ap == 1) ? 'bg-success' : (($bnk_status_ap == 0) ? 'bg-warning text-dark' : 'bg-danger'); ?>"><?php echo !empty($bnk_status) ? $bnk_status : 'Not Available'; ?></span></div>
                                    <div class="col-md-9"><strong>Status Details:</strong> <?php echo !empty($bnk_data) ? $bnk_data : 'Not Available'; ?></div>
                                </div>
                            </div>
                        <?php } ?>

                        <!-- End Banking Approval -->

                    </div>

                    </div>
                </div>
                <!-- Approval Section -->
                <?php if ($status_ap != '4' && $status_ap != '6' && $status_ap != '3' && in_array($sessionid, $empdtls)) { ?>
                    <div class="row">
                        <div class="panel panel-default">
                            <div class="panel-heading clearfix p-1 bg-dark">
                                <div class="pull-left">
                                    <div class="nav nav-pills">

                                        <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false" name="approve" id="<?= $id; ?>">Approval</a>
                                        <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false" name="recheck" id="<?= $id; ?>">Recheck</a>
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
                                                    <input type="button" class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','approved','<?php echo $main_table_id; ?>','<?php echo $status_ap; ?>','<?php echo $stage; ?>')" value="SUBMIT">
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
                                                    <input type="button" class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','recheck','<?php echo $main_table_id; ?>','<?php echo $status_ap; ?>','<?php echo $stage; ?>')" value="SUBMIT">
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
                                                    <input type="button" class="btn btn-danger mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','reject','<?php echo $main_table_id; ?>','<?php echo $status_ap; ?>','<?php echo $stage; ?>')" value="SUBMIT">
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
                                                    <input type="button" class="btn btn-warning mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','hold','<?php echo $main_table_id; ?>','<?php echo $status_ap; ?>','<?php echo $stage; ?>')" value="SUBMIT">
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /.panel-body -->
                        </div>
                    </div>
                <?php } else if ($status_ap == '4' && in_array($sessionid, $empdtls)  && $hold_byid == $sessionid) { ?>
                    <div class="row">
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
                                                    <input type="button" class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','release','<?php echo $main_table_id; ?>','<?php echo $status_ap; ?>','<?php echo $stage; ?>')" value="SUBMIT">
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
                                                    <input type="button" class="btn btn-danger mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','reject','<?php echo $main_table_id; ?>','<?php echo $status_ap; ?>','<?php echo $stage; ?>')" value="SUBMIT">
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>

                <!------- dynamic btn and approval end------------>



                <!-- Approval Trail -->
                <?php
                if (isset($_GET['id']) && $_GET['id'] != "") {
                    $rqstid = $_GET['id'];
                    $msgqr = mysqli_query($con, "SELECT x.*, y.fullname FROM `internal_fund_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`request_id`='$rqstid' ORDER BY x.id ASC");
                }
                if (mysqli_num_rows($msgqr) > 0) { ?>

                    <div class="row">
                        <div class="panel panel-default" style="margin-bottom: 8px;">
                            <div class="panel-heading bg-dark">
                                <h5 class="fw-bolder m-0">
                                    <i class="fa-duotone fa-rectangle-list fa-beat"></i> Approval Trail
                                </h5>
                            </div>
                            <div class="panel-body" style="padding: 5px;">
                                <div class="table-responsive fixed-table-container ">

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
                                                $newapproveTime = date('h:i A', strtotime($approveTime)); ?>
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

                <?php } ?>
                <!-- Approval Trail End-->
                <!-- Banking Approval -->
                <?php
                $bnk_his = mysqli_query($con, "SELECT bank_id FROM internal_fund_bnk_aprvl_msg WHERE request_id = '$id' ORDER BY id DESC LIMIT 1");
                $count_bnk_his = mysqli_num_rows($bnk_his);
                $fth_bnk_his = mysqli_fetch_object($bnk_his);
                if ($main_data->approval_status == '1') {
                    if ($bnk_status_ap != '4' && $bnk_status_ap != '6' && $bnk_status_ap != '3' && in_array($sessionid, $bnk_empdtls)) {
                ?>
                        <div class="row">
                            <h4>Banking Approval</h4>
                        </div>
                        <div class="row">
                            <div class="panel panel-default">
                                <div class="panel-heading clearfix p-1 bg-dark">
                                    <div class="pull-left">
                                        <div class="nav nav-pills">
                                            <a class="btn btn-success" href="#bnk_approvel-pills" role="button" data-toggle="tab" aria-expanded="false" name="approve" id="<?= $id; ?>">Approval</a>
                                            <a class="btn btn-danger" href="#bnk_reject-pills" role="button" data-toggle="tab" aria-expanded="false" name="cancel" id="<?= $id; ?>">Reject</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body p-1">
                                    <div class="tab-content p-0">
                                        <div class="tab-pane fade active in" id="bnk_approvel-pills">
                                            <div class="row" id="approveform">
                                                <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                        <div class="form-group">
                                                            <label for="cancel_rf">
                                                                <h5 class="fw-bolder m-0">Bank</h5>
                                                            </label>
                                                            <?php if ($count_bnk_his > 0) {
                                                                $bnk_dtl = mysqli_query($con, "SELECT `id`,`accnm` FROM `fin_bankaccount` WHERE id ='$fth_bnk_his->bank_id'");
                                                                $getbank = mysqli_fetch_object($bnk_dtl);
                                                            ?>
                                                                <input type="hidden" name="bankacc_id" id="bankacc_id" value="<?php echo $getbank->id; ?>">
                                                                <input type="" readonly class="form-control" value="<?php echo $getbank->accnm; ?>">
                                                            <?php } else { ?>
                                                                <select class="form-control select2" name="bankacc_id" id="bankacc_id">
                                                                    <option value="">--- Select Bank ---</option>
                                                                    <?php
                                                                    if ($fetch->ptype == "Corporate") {
                                                                        $banksnqr = mysqli_query($con, "SELECT id,accnm FROM `fin_bankaccount` WHERE `status`='1'");
                                                                    } else {
                                                                        $banksnqr = mysqli_query($con, "SELECT id,accnm FROM `fin_bankaccount` WHERE `orgid`='$from_data->org_id' AND `status`='1'");
                                                                    }
                                                                    while ($fthbanksn = mysqli_fetch_object($banksnqr)) {
                                                                        echo "<option value='" . $fthbanksn->id . "'>" . $fthbanksn->accnm . "</option>";
                                                                    }
                                                                    ?>
                                                                </select>
                                                            <?php } ?>
                                                            <strong style="color:red;font-size: 10px;" id="bnk_id"></strong>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                        <div class="form-group">
                                                            <label for="cancel_rf">
                                                                <h5 class="fw-bolder m-0">Approver Reason</h5>
                                                            </label>
                                                            <textarea class="form-control" name="bnk_message" id="bnk_message" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                                            <strong style="color:red;font-size: 10px;" id="bnk_emessage"></strong>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                                        <input type="button" class="btn btn-success mr-2 bnk_approvalbtn" onclick="actionfunction_bnk('<?php echo $bnk_menuid ?>','approved','<?php echo $main_table_id; ?>','<?php echo $bnk_status_ap; ?>','<?php echo $bnk_stage; ?>','')" value="SUBMIT">
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="bnk_reject-pills">
                                            <div class="row">
                                                <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                                    <?php if ($count_bnk_his > 0) {
                                                        $bnk_dtl = mysqli_query($con, "SELECT `id`,`accnm` FROM `fin_bankaccount` WHERE id ='$fth_bnk_his->bank_id'");
                                                        $getbank = mysqli_fetch_object($bnk_dtl);
                                                    ?>
                                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                <label for="cancel_rf">
                                                                    <h5 class="fw-bolder m-0">Bank</h5>
                                                                </label>
                                                                <input type="hidden" name="bankacc_id" id="bankacc_id" value="<?php echo $getbank->id; ?>">
                                                                <input type="" readonly class="form-control" value="<?php echo $getbank->accnm; ?>">
                                                                <strong style="color:red;font-size: 10px;" id="bnk_id"></strong>
                                                            </div>
                                                        </div>
                                                    <?php } ?>
                                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                        <div class="form-group">
                                                            <label for="cancel_rf">
                                                                <h5 class="fw-bolder m-0">Cancel Reason</h5>
                                                            </label>
                                                            <textarea class="form-control" name="bnk_message" id="bnk_cancelmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                                            <strong style="color:red;font-size: 10px;" id="bnk_cancelemessage"></strong>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                                        <input type="button" class="btn btn-danger mr-2 bnk_approvalbtn" onclick="actionfunction_bnk('<?php echo $bnk_menuid ?>','reject','<?php echo $main_table_id; ?>','<?php echo $bnk_status_ap; ?>','<?php echo $bnk_stage; ?>')" value="SUBMIT">
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- /.panel-body -->
                            </div>
                        </div>
                <?php }
                } ?>
                <!------- dynamic btn and approval end------------>



                <!-- Approval Trail -->
                <?php
                if (isset($_GET['id']) && $_GET['id'] != "") {
                    $rqstid = $_GET['id'];
                    $msgqr = mysqli_query($con, "SELECT x.*, y.fullname FROM `internal_fund_bnk_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`request_id`='$rqstid' ORDER BY x.id ASC");
                }
                if (mysqli_num_rows($msgqr) > 0) { ?>

                    <div class="row">
                        <div class="panel panel-default" style="margin-bottom: 8px;">
                            <div class="panel-heading bg-dark">
                                <h5 class="fw-bolder m-0">
                                    <i class="fa-duotone fa-rectangle-list fa-beat"></i>Banking Approval Trail
                                </h5>
                            </div>
                            <div class="panel-body" style="padding: 5px;">
                                <div class="table-responsive fixed-table-container ">

                                    <table class="table table-striped table-bordered table-hover">
                                        <thead class="bg-success">
                                            <th style="width: 73px;" class="text-center">Sl.NO</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-center">Bank Details</th>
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
                                                $bnk_dtl = mysqli_query($con, "SELECT `accnm` FROM `fin_bankaccount` WHERE id ='$row->bank_id'");
                                                $getbank = mysqli_fetch_object($bnk_dtl);
                                            ?>
                                                <tr>
                                                    <td class="text-center"><?php echo $i; ?></td>
                                                    <td class="text-center"><?php echo $row->stage_remark; ?>
                                                    </td>
                                                    <td class="text-center"><?php echo !empty($getbank->accnm) ? $getbank->accnm : ''; ?>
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

                <?php } ?>
                <!-- Approval Trail End-->
                <!-- End Banking Approval -->

        </div>

        <div id="Loader"></div>
    </div>
    <?php include('../../../new_footer.php'); ?>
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

        function actionfunction(menuid, action, rowid, status, stageno) {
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
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/inbnk_fund_transefer/approval_submit.php",
                    data: {
                        'reqaprvlmsg': message,
                        'menuid': menuid,
                        'action': action,
                        'rowid': rowid,
                        'status': status,
                        'stageno': stageno,
                        'holdDays': holdDays,
                        'project_id': <?php echo $from_data->prjId; ?>,
                        'sub_prid': <?php echo $from_data->subprjId; ?>,
                        'org_id': <?php echo $from_data->org_id; ?>,
                        'transfer_amt': <?php echo $main_data->transfer_amt; ?>,
                        'req_number': '<?php echo $main_data->request_num; ?>'
                    },
                    type: 'POST',
                    success: function(data) {
                        if (data == 1) {
                            swal({
                                title: 'Internal Fund Transfer!',
                                text: $textmessage,
                                type: 'success',
                                confirmButtonText: 'Ok'
                            }, function() {
                                window.location.href = "<?php echo SITE_URL; ?>/basic/finance/payment/inbnk_fund_transefer/payapproval_internal_fund_transfer.php";
                            });
                        } else if (data == 2) {
                            swal({
                                title: 'Internal Fund Transfer!',
                                text: $textmessage,
                                type: 'error',
                                confirmButtonText: 'Ok'
                            }, function() { // This is the callback function
                                location.reload(); // Refreshes the page
                            });
                        } else {
                            swal({
                                title: 'Internal Fund Transfer!',
                                text: data,
                                type: 'error',
                                confirmButtonText: 'Ok'
                            }, function() { // This is the callback function
                                location.reload(); // Refreshes the page
                            });
                        }
                    },
                    error: function() {
                        swal("Error", "There was an issue with your request. Please try again.", "error");
                    }
                });
            } else {
                $(".approvalbtn").removeAttr('disabled'); // Re-enable button if the action is canceled
                return false;
            }
            //}
        }

        function actionfunction_bnk(menuid, action, rowid, status, stageno) {
            let message = '';
            let bank_id = '';
            let errorMessageElement = '';
            let errmsg_bnk = '';
            let buttonSelector = '';
            switch (action) {
                case 'approved':
                    message = $('#bnk_message').val();
                    bank_id = $('#bankacc_id').val();
                    errmsg_bnk = '#bnk_id';
                    errorMessageElement = '#bnk_emessage';
                    buttonSelector = ".bnk_approvalbtn.btn-success";
                    break;
                case 'reject':
                    message = $('#bnk_cancelmessage').val();
                    errorMessageElement = '#bnk_cancelemessage';
                    buttonSelector = ".bnk_approvalbtn.btn-danger";
                    break;

            }
            if (bank_id.trim() === '') {
                $(errmsg_bnk).html('! Kindly select bank').show().delay(4000).fadeOut();
                $(`${errmsg_bnk.replace('bank_id', '')}`).focus();
                return false;
            }
            if (message.trim() === '') {
                $(errorMessageElement).html('! Kindly provide your desired instructions or message').show().delay(4000).fadeOut();
                $(`${errorMessageElement.replace('message', '')}`).css('border', '1px solid #ec1313').focus();
                return false;
            }

            var $textmessage, $actionmessage;

            if (action == 'approved') {
                $textmessage = 'Successfully Approved !';
                $actionmessage = "Do you want to approve!";
            } else if (action == 'reject') {
                $textmessage = 'Successfully Rejected !';
                $actionmessage = "Do you want to reject!";
            }

            //var redireurl = (gettypes == 'pendings') ? '../approvals/pendingapprovals.php' : redirecturl;
            var confirmation = confirm($actionmessage);
            let clickedBtn = $(buttonSelector).filter(function() {
                return $(this).val().toUpperCase() === "SUBMIT";
            });
            clickedBtn.prop('disabled', true).val('Submitting...');
            if (confirmation == true) {
                $(".bnk_approvalbtn").attr('disabled', 'disabled'); // Disable the button immediately
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/inbnk_fund_transefer/bnk_approval_submit.php",
                    data: {
                        'reqaprvlmsg': message,
                        'menuid': menuid,
                        'action': action,
                        'rowid': rowid,
                        'status': status,
                        'stageno': stageno,
                        'bank_id': bank_id,
                        'project_id': <?php echo $from_data->prjId; ?>,
                        'sub_prid': <?php echo $from_data->subprjId; ?>,
                        'org_id': <?php echo $from_data->org_id; ?>,
                        'transfer_amt': <?php echo $main_data->transfer_amt; ?>,
                        'req_number': '<?php echo $main_data->request_num; ?>'
                    },
                    type: 'POST',
                    success: function(data) {
                        if (data == 1) {
                            swal({
                                title: 'Internal Fund Transfer!',
                                text: $textmessage,
                                type: 'success',
                                confirmButtonText: 'Ok'
                            }, function() {
                                window.location.href = "<?php echo SITE_URL; ?>/basic/finance/payment/inbnk_fund_transefer/banking_approval_list.php";
                            });
                        } else if (data == 2) {
                            swal({
                                title: 'Internal Fund Transfer!',
                                text: $textmessage,
                                type: 'error',
                                confirmButtonText: 'Ok'
                            }, function() { // This is the callback function
                                location.reload(); // Refreshes the page
                            });
                        } else {
                            swal({
                                title: 'Internal Fund Transfer!',
                                text: data,
                                type: 'error',
                                confirmButtonText: 'Ok'
                            }, function() { // This is the callback function
                                location.reload(); // Refreshes the page
                            });
                        }
                    },
                    error: function() {
                        swal("Error", "There was an issue with your request. Please try again.", "error");
                    }
                });
            } else {
                $(".bnk_approvalbtn").removeAttr('disabled'); // Re-enable button if the action is canceled
                return false;
            }
            //}
        }

        function downloadexcel() {
            var pgNm = "InternalFundTransfer";
            var id = "<?php echo $id; ?>";
            /** ---------- FILTERS ---------- **/
            $.ajax({
                url: "view_excel.php",
                method: "POST",
                data: {
                    id: id,
                    pageName: pgNm
                },
                success: function(data) {
                    var blob = new Blob([data], {
                        type: 'text/csv'
                    });
                    var link = document.createElement('a');
                    link.href = window.URL.createObjectURL(blob);
                    link.download = 'internalFundTransfer.csv';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                }
            })
        }
    </script>