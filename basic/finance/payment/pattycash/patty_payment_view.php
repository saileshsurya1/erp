<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php');
include_once('../../../approvalmatrixfunction.php');
date_default_timezone_set("Asia/Kolkata");
include_once('get_head.php');
include_once('fetch_payee_name.php');

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

$id           = $_GET['id'];
$pg_type      = isset($_GET['pg_type']) ? $_GET['pg_type'] : ''; 
// =================================================
$result = mysqli_query($con, "SELECT x.*, o.organisation,pr.pname,sp.spname,fp.bank_branch,fp.acc_name,fp.acc_type
                        FROM 
                            fin_patty_cash_request x  
                        LEFT JOIN 
                            fin_patty_cash fp ON fp.acc_number = x.patty_acc_number                 
                        LEFT JOIN 
                            mstr_emp y ON x.created_by = y.id
                        
                        LEFT JOIN 
                            prj_project pr ON x.prj_id = pr.id 
                        LEFT JOIN 
                            prj_subproject sp ON x.subprj_id = sp.id                       
                        LEFT JOIN 
                            prj_organisation o ON x.org_id = o.id                        
                        WHERE 
                            x.id = '$id'");

$fetch = mysqli_fetch_object($result);
$employee_code        = !empty($fetch->employee_code) ? $fetch->employee_code : 'NA';
$request_by           = !empty(getAllemployeedetails($con, $fetch->created_by)) ? getAllemployeedetails($con, $fetch->created_by) : "Not Available";
//==============================================
$patty_operator = "Not Available";
if (!empty($fetch->patty_operator)) {
  $operatorIds = explode(',', $fetch->patty_operator);
  $operatorList = [];
  foreach ($operatorIds as $index => $empId) {
    $empId = trim($empId);
    if (!empty($empId)) {
      $empDetails = getAllemployeedetails($con, $empId);
      if (!empty($empDetails)) {
          $operatorList[] = ($index + 1) . '. ' . strip_tags($empDetails);
      }
    }
  }
  if (!empty($operatorList)) {
      $patty_operator = implode('<br>', $operatorList);
  }
}
//==================================================
//================ Account Operator ==================
$account_operator_name = "Not Available";
if (!empty($fetch->acc_oper)) {
    $accountOperatorIds = explode(',', $fetch->acc_oper);
    $accountOperatorList = [];
    foreach ($accountOperatorIds as $index => $empId) {
        $empId = trim($empId);
        if (!empty($empId)) {
            $empDetails = getAllemployeedetails($con, $empId);
            if (!empty($empDetails)) {
                $accountOperatorList[] = ($index + 1) . '. ' . strip_tags($empDetails);
            }
        }
    }
    if (!empty($accountOperatorList)) {
        $account_operator_name = implode('<br>', $accountOperatorList);
    }
}
//=========================================================
//$patty_operator       = !empty(getAllemployeedetails($con, $fetch->patty_operator)) ? getAllemployeedetails($con, $fetch->patty_operator) : "Not Available";
$request_date         = ($fetch->created_on && $fetch->created_on != '0000-00-00') ? date('Y-m-d', strtotime($fetch->created_on)): 'NA';
$patty_acc_number     = !empty($fetch->patty_acc_number) ? $fetch->patty_acc_number : '';
$payment_request_for  = ($fetch->payment_request_for == '1') ? 'Petty Cash' : 'NA';
$payment_type         = ($fetch->payment_type == '1') ? 'Normal' : 'NA';
$organisation         = !empty($fetch->organisation) ? $fetch->organisation : 'NA';
$pname                = !empty($fetch->pname) ? $fetch->pname : 'NA';
$spname               = !empty($fetch->spname) ? $fetch->spname : 'NA';
$project_id           = !empty($fetch->prj_id) ? $fetch->prj_id    : 'NA';
$subproject_id        = !empty($fetch->subprj_id) ? $fetch->subprj_id : 'NA';
$bank_branch          = !empty($fetch->bank_branch) ? $fetch->bank_branch : 'NA';
$acc_name             = !empty($fetch->acc_name) ? $fetch->acc_name : 'NA';
$patty_maxlimit       = !empty($fetch->patty_maxlimit) ? $fetch->patty_maxlimit : 'NA';
$req_amount           = !empty($fetch->req_amount) ? $fetch->req_amount : 'NA';
$req_amount_words     = ($req_amount > 0) ? convertToIndianCurrency($req_amount) : 'NA';
$utr_no               = !empty($fetch->utr_no) ? $fetch->utr_no : 'NA';
$old_payment_snap     = !empty($fetch->payment_snap) ? $fetch->payment_snap : 'NA';
$old_telegram_attch   = !empty($fetch->telegram_attchment) ? $fetch->telegram_attchment : 'NA';
$old_other_attch      = !empty($fetch->other_attchmnet) ? $fetch->other_attchmnet : 'NA';
$remark               = !empty($fetch->remark) ? $fetch->remark : 'NA';
$unique_id            = !empty($fetch->unique_id) ? $fetch->unique_id : 'NA';
$available_balance    = !empty($fetch->available_balance) ? $fetch->available_balance : 'NA';
$inprocess_amount     = !empty($fetch->inprocess_amount) ? $fetch->inprocess_amount : 'NA';
$approved_amount      = !empty($fetch->approved_amount) ? $fetch->approved_amount : 'NA';
$SprjCrL              = !empty($fetch->SprjCrL) ? $fetch->SprjCrL : 'NA';
$subprj_value         = !empty($fetch->SprjCrL) ? $fetch->SprjCrL : 'NA';
$sprjDRCRbalance      = !empty($fetch->sprjDRCRbalance) ? $fetch->sprjDRCRbalance : 'NA';
$subprj_Incvalue      = !empty($fetch->subprj_Incvalue) ? $fetch->subprj_Incvalue : 'NA';
$totInprcesAmntSubprjwise = !empty($fetch->totInprcesAmntSubprjwise) ? $fetch->totInprcesAmntSubprjwise : 'NA';

$party_credit_limit    = !empty($fetch->party_credit_limit) ? $fetch->party_credit_limit : 'NA';
$party_drcr_balance    = !empty($fetch->party_drcr_balance) ? $fetch->party_drcr_balance : 'NA';
$party_inprocess_amount= !empty($fetch->party_inprocess_amount) ? $fetch->party_inprocess_amount : 'NA';
$party_balance         = !empty($fetch->party_balance) ? $fetch->party_balance : 'NA';
$expense_tgt_dt        = ($fetch->expense_tgt_dt && $fetch->expense_tgt_dt != '0000-00-00') ? date('d-m-Y', strtotime($fetch->expense_tgt_dt)): 'NA';

if ($fetch->acc_type == 1) {
    $acc_type = 'Bank';
} elseif ($fetch->acc_type == 2) {
    $acc_type = 'Working Capital';
} else {
    $acc_type = 'NA';
}

$createdby        = !empty(getAllemployeedetails($con, $fetch->created_by)) ? getAllemployeedetails($con, $fetch->created_by) : "Not Available";
$created_on       = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';
$head             =  getHeadName($con, $fetch->head);
$creditor_display = getpartynmFromotherhead($con, $fetch->head, $fetch->payment_creditor);
$transaction_date = (!empty($fetch->transaction_date) && $fetch->transaction_date != '0000-00-00 00:00:00') ? date('d-m-Y', strtotime($fetch->transaction_date)) : '0000-00-00';

// Fetch Expense Request No link to this Petty Cash Request
$getRefNo     = mysqli_query($con, "SELECT GROUP_CONCAT(DISTINCT je.ref_no ORDER BY je.id SEPARATOR ', ') AS ref_no , SUM(je.total_amount) AS total_amount FROM exp_journal_expenditure_orginal eo INNER JOIN exp_journal_entry je ON je.id = eo.journal_id LEFT  JOIN exp_jrnl_hstry jh
        ON jh.journal_id = je.id WHERE eo.patty_request_no = '".$fetch->unique_id."' AND je.finl_aprvl NOT IN ('2','3')");
        $refData      = mysqli_fetch_assoc($getRefNo);
$ref_no       = !empty($refData['ref_no']) ? $refData['ref_no'] : 'NA';
$total_amount = !empty($refData['total_amount']) ? $refData['total_amount'] : 0;

$balance_amount = $req_amount - $total_amount;
$balance_bg = ($balance_amount >= 0) ? '#d4edda' : '#f8d7da';
$balance_text = ($balance_amount >= 0) ? '#155724' : '#721c24';

?>
<title>Petty Cash Request Deatils</title>: Suryam Group</title>
<style>
  
.table td {
  background-color: #fff;
  vertical-align: middle;
}
  .form-group {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    border-radius: 4px;

  }

  .aligned-form .row {
    display: flex;
    flex-wrap: wrap;
  }

  .aligned-form .col-md-3,
  .aligned-form .col-md-6 {
    display: flex;
  }

  .heading {
    color: green;
    text-align: center;
    font-size: 15px;
    font-weight: bold;
  }

  .section-headingview {
    background: linear-gradient(90deg, #efefef 0%, #dcdcdc 100%);
    padding: 12px 18px;
    border-bottom: 2px solid #c0c0c0;
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
  }

  .section-headingview h4 {
    font-weight: 700;
    color: #333;
    letter-spacing: 0.3px;
    margin: 0;
    display: flex;
    align-items: center;
  }

  .section-headingview h4 i {
    color: #6c757d;
    margin-right: 8px;
  }

  .header-content {
    flex-grow: 1;
    text-align: center;
  }

  .header-content h4,
  .header-content h5 {
    margin: 0;
    line-height: 1.2;
  }

  .s-value {
    color: #555;
    margin-left: 5px;
  }

  .scrollable-table {
    max-height: 400px; 
    overflow-y: auto;
    display: block;
  }

  .scrollable-table thead, 
  .scrollable-table tbody tr {
    display: table;
    width: 100%;
    table-layout: fixed;
  }

  .scrollable-table thead {
    width: calc(100% - 1em); 
  }

 
.status-rect {
    background: var(--bg-clr);
    color: var(--font-clr-white-rglr);
    padding: 4px 10px;
    border-radius: 6px;
    font-weight: 600;
    display: inline-block;
    text-align: center;
}


  </style>
<!-- <link rel="stylesheet" type="text/css" href="patty.css"> -->

<div id="page-wrapper">
  <form name="form" id="formsubmit" method="post" action="" class="forms-sample" enctype="multipart/form-data"
    onsubmit="return validateForm()">
    <section class="top-sec">
      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <div
            class="alert-success p-3 fw-bolder position-relative rounded d-flex align-items-center justify-content-center">
            <div class="list_icon d-flex align-items-center" style="visibility: hidden; flex: 0 0 auto;">
              <a><i class="fa-duotone fa-square-left fa-2x"></i></a>
            </div>
            <div class="header-content text-center flex-grow-1">
              <h4 class="mb-1 fw-bolder">Petty Cash Request Details</h4>
            </div>
            <div class="list_icon d-flex align-items-center" style="flex: 0 0 auto;">
              <?php
              $id = $_GET['id'];
              ?>
              <div class="" id="down_sec">
                <a href="patty_payment_viewpdf.php?id=<?php echo htmlspecialchars($id); ?>&pg_type=<?php echo urlencode($pg_type); ?> ?>"
                  class="btn btn-light btn-sm me-2" data-bs-toggle="tooltip" data-bs-placement="bottom"
                  title="Download Patty Cash Account PDF" target="_blank" style="margin-right: 10px;" aria-label="Download Patty Cash Account PDF">
                  <i class="fa-solid fa-file-pdf fa-xl" style="color: #c12f2f;"></i>
                </a>
                <a href="patty_payment_viewexcel.php?id=<?php echo htmlspecialchars($id); ?>&pg_type=<?php echo urlencode($pg_type); ?> ?>"
                  class="btn btn-light btn-sm me-2" data-bs-toggle="tooltip" data-bs-placement="bottom"
                  title="Download Patty Cash Account Excel" target="_blank" style="margin-right: 10px;"
                  aria-label="Download Patty Cash Account Excel">
                  <i class="fa-solid fa-file-excel fa-xl" style="color: #1d6f42;"></i>
                </a>
              </div>
              <a href="#" onclick="location.href = document.referrer; return false;"
                aria-label="Go back to previous page">
                <i class="fa-duotone fa-square-left fa-2x"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

          <!-- ================= BASIC DETAILS PANEL ================= -->
          <div class="panel">
            <div class="panel-heading section-headingview">
              <h4 class="mb-0 statement-title"><i class="fa fa-info-circle"></i>Basic Details</h4>
            </div>
            <div class="panel-body aligned-form">
              <div class="row">  
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Request No:<span class="s-value"><?= $unique_id ?></span></label>
                  </div>
                </div>             
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Payment Req. For:<span class="s-value"><?= $payment_request_for ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Employee Code:<span class="s-value"><?= $employee_code ?></span></label>
                  </div>
                </div>
                
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Payment Type:<span class="s-value"><?= $payment_type ?></span></label>
                  </div>
                </div>  
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">PettyCash Account No:<span class="s-value" style="color: blue;"><?= $patty_acc_number ?></span></label>
                  </div>
                </div>           
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Account Name:<span class="s-value"><?= $acc_name ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Organisation:<span class="s-value"><?= $organisation ?></span></label>
                  </div>
                </div>
                
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Project:<span class="s-value"><?= $pname ?></span></label>
                  </div>
                </div>
                
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Sub Project:<span class="s-value"><?= $spname ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Bank & Branch:<span class="s-value"><?= $bank_branch ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Account Type:<span class="s-value"><?= $acc_type ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Expense Submission TGT Dt:<span class="s-value"><?= $expense_tgt_dt ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Expense Request No:<span class="s-value" style="color: blue;"><?= $ref_no ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Credit Limit:<span class="s-value"><?= $party_credit_limit ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Debit/Credit Balance:<span class="s-value"><?= $party_drcr_balance ?></span></label>
                  </div>
                </div>

                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Inprocess Amount:<span class="s-value"><?= $party_inprocess_amount ?></span></label>
                  </div>
                </div>

                  <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Available Balance:<span class="s-value"><?= $party_balance ?></span></label>
                  </div>
                </div>

                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Head:<span class="s-value"><?= $head ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Payment Credited To:<span class="s-value"><?= $creditor_display ?></span></label>
                  </div>
                </div>

                <!-- <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">UTR NO:<span class="s-value"><?= $utr_no ?></span></label>
                  </div>
                </div>       -->
                <!-- <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label"> Transaction Date: <span class="s-value"><?= $transaction_date ?></span></label>
                  </div>
                </div> -->
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Max Transaction Limit:<span class="s-value" style="color: blue;">₹<?= number_format($patty_maxlimit, 2) ?></span></label>
                  </div>
                </div>  
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">HOCP Name:<span class="s-value"><?= $patty_operator ?></span></label>
                  </div>
                </div>  
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Account Operator Name:<span class="s-value"><?= $account_operator_name ?></span></label>
                  </div>
                </div>             
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Request Amount:<span class="s-value" style="color: blue;">₹<?= number_format($req_amount, 2) ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Request Amount in Words:<span class="s-value" style="color: blue;"><?= $req_amount_words ?></span></label>
                  </div>
                </div>

                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Project Value:<span class="s-value">₹<?= $subprj_value ?></span></label>
                  </div>
                </div> 
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Project Credit Limit:<span class="s-value">₹<?= $SprjCrL ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Project Debit/Credit Balance:<span class="s-value">₹<?= $sprjDRCRbalance ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Project Inprocess Amount:<span class="s-value">₹<?= $totInprcesAmntSubprjwise ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Project Balance:<span class="s-value">₹<?= $subprj_Incvalue ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Total Expense Submitted:<span class="s-value">₹<?= number_format($total_amount, 2) ?>
                   </span></label>
                  </div>
                </div> 
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Expense Need To Submit:<span class="s-value" style="background-color:<?= $balance_bg ?>;color:<?= $balance_text ?>; padding:3px 8px;border-radius:4px;font-weight:bold;">₹<?= number_format($balance_amount, 2) ?></span></label>
                  </div>
                </div>     
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Created On:<span class="s-value"><?= $created_on ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Created By:<span class="s-value"><?= $createdby ?></span></label>
                  </div>
                </div>    
               
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Telegram Approval Attachment:
                    <span class="s-value">
                      <?php if (!empty($old_telegram_attch)) : ?>
                      <a href="uploads/<?php echo htmlspecialchars($old_telegram_attch); ?>" target="_blank">
                          <?php echo htmlspecialchars($old_telegram_attch); ?>
                      </a>
                      <?php else: ?> No file uploaded<?php endif; ?>
                    </span>
                    </label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Other Attachment:
                    <span class="s-value">
                      <?php if (!empty($old_other_attch)) : ?>
                      <a href="uploads/<?php echo htmlspecialchars($old_other_attch); ?>" target="_blank">
                          <?php echo htmlspecialchars($old_other_attch); ?>
                      </a>
                      <?php else: ?>No file uploaded<?php endif; ?>
                    </span>
                    </label>
                  </div>
                </div>               
                <?php
                  $parts = explode('|', $remark);
                  $remark_text   = isset($parts[0]) ? trim($parts[0]) : '';
                  $problnc_message  = isset($parts[1]) ? trim($parts[1]) : 'Not Available';
                  $debit_message = isset($parts[2]) ? trim($parts[2]) : 'Not Available';
                ?>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Remark:<span class="s-value"><?= $remark_text; ?></span></label>
                  </div>
                </div> 
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Project Balance Message:<span class="s-value"><?= $problnc_message; ?></span></label>
                  </div>
                </div> 
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Debit Balance Message:<span class="s-value"><?= $debit_message; ?></span></label>
                  </div>
                </div>               
              </div>
            </div>
          </div>

          <!-- ================= END BASIC DETAILS ================= -->
      
        </div>
      </div>
      <!------------------------------->
      <div class="row">
        <?php
        $sessionid       = $_SESSION['ERP_SESS_ID'];
        $created_by      = $fetch->created_by;
        $url             = "finance/payment/pattycash/pattycash_payment_list.php?lo_type=pending";
        $menuid          = getMenuById($con, $url);
        $stage           = $fetch->patty_pay_stageno;
        $status          = $fetch->patty_pay_appr_status;
        $project_id      = $fetch->prj_id;
        $subproj_id      = $fetch->subprj_id;
        // print_r($subproj_id);exit();
        $deptid             = getdeptid($con, $created_by);
        $request_amount     = $fetch->req_amount;
        $gettable           = "fin_patty_cash_request_approval";
        $colfield1          = "patty_pay_id";
        $refdata1           = $fetch->id;
        $colfield2          = "act_prsn";
        $colfield3          = "appr_status";
        $stageColumnHistory = "stage_no";
        $organization_id    = $fetch->org_id;

        $group_id_nm = "group_id";
        $where = "$colfield1 = '$refdata1' ORDER BY id DESC LIMIT 1";
        $group_id = getDbResult($con, $group_id_nm, $gettable, $where);

        $action_button_show = checkbutton($con, $menuid, $stage, $status, $project_id, $subproj_id, $deptid, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, $organization_id, $group_id_nm, $group_id);

        $empdtls = explode(',', $action_button_show);

        //print_r($empdtls);exit();

        // =========================================================================
        // ADDED HERE: --- FINAL APPROVER CHECK ---
        // =========================================================================
        $matrix_details = getapprovaldetails(
            $con, $menuid, $stage, $request_amount, $id, $status, 
            $gettable, $colfield1, $colfield2, $colfield3, 
            $project_id, $subproj_id, $deptid, $created_by, $organization_id, $stageColumnHistory
        );

        $next_stage_num = isset($matrix_details[4]) ? $matrix_details[4] : 0;
        $total_matrix_stages = getTotalapprovalstage($con, $menuid, $request_amount, $request_amount);

        $is_final_approver = false;
        if ($next_stage_num == 11 || $stage >= ($total_matrix_stages - 1)) {
            $is_final_approver = true;
        }
        // =========================================================================
        
        
        $hold_check = mysqli_query($con, "SELECT patty_pay_approve_by FROM fin_patty_cash_request WHERE id='$id' AND patty_pay_appr_status='4' ORDER BY id DESC LIMIT 1");
        $hold_row   = mysqli_fetch_object($hold_check);
        $hold_exists = $hold_row ? true : false;

          if (
            in_array($sessionid, $empdtls) && isset($_GET['pg_type']) && in_array($_GET['pg_type'], ['pending', 'recheck', 'hold'])){

          ?>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <div class="panel panel-default">
            <div class="panel-heading clearfix p-1 bg-dark">
              <div class="pull-left">
                  <div class="nav nav-pills">

                  
                    <?php 
                      if (in_array($sessionid, $empdtls)) {
                        if ($status == '4' && $hold_row->patty_pay_approve_by == $sessionid) {
                            ?>
                            <a class="btn btn-primary" href="javascript:void(0);" aria-expanded="true" name="release" id="<?= $id; ?>">Release</a>

                            <?php
                        } else {
                          ?>
                          <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false" name="approve" id="<?= $id; ?>">Approve</a>
                          <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false" name="recheck" id="<?= $id; ?>">Recheck</a>
                          <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false" name="cancel" id="<?= $id; ?>">Reject</a>
                          <?php
                          if ($status != '4' && $status != '3') {
                                ?>
                                <a class="btn btn-warning" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false" name="hold" id="<?= $id; ?>">Hold</a>
                                <?php
                          }
                        }
                      }
                        
                    ?>
                  </div>
              </div>
              <div class="panel-title pull-right p-0">
                  <div class="list_icon text-right">
                    <!--  <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a> -->
                  </div>
              </div>
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body p-1">
              <div class="tab-content p-0">
                  <div class="tab-pane fade <?php if ($status == '4' && $hold_row && $hold_row->patty_pay_approve_by == $sessionid) { echo ''; } else { echo 'active in'; } ?>" id="approvel-pills">
                    <div class="row" id="approveform">
                      <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                          <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                <input type="hidden" name="patty_pay_id" id="patty_pay_id" value="<?php echo $id; ?>">
                                <input type="hidden" name="menu_id" id="menu_id" value="<?php echo $menuid; ?>">
                                <input type="hidden" name="status" id="status" value="<?php echo $status; ?>">
                                <input type="hidden" name="stage" id="stage" value="<?php echo $stage; ?>">
                                <input type="hidden" name="itemmsg" id="itemmsg" value="<?php echo $itemmsg; ?>">
                                <label for="cancel_rf"><h5 class="fw-bolder m-0">Approver Reason</h5></label>
                                <textarea class="form-control" name="message" id="message" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                              </div>
                          </div>
                          <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                              <input type="button" name="approvesubmit" id="approvesubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder" >
                          </div>
                          <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="errormessage" style="display:none;" align="center">
                              <div class="" style="padding-top: 20px;text-align: left;">
                                <strong style="color:red;font-size: 14px;" id="emessage"></strong>
                              </div>
                          </div>
                      </form>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="recheck-pills">
                    <div class="row">
                      <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                          <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                <label for="cancel_rf"><h5 class="fw-bolder m-0">Recheck Reason</h5></label>
                                <textarea class="form-control" name="msg" id="recheckmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                              </div>
                          </div>
                          <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                              <input type="button" name="rechecksubmit" id="rechecksubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder">
                          </div>
                          <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="recheckerrormessage" style="display:none;" align="center">
                              <div class="" style="padding-top: 20px;text-align: left;"> 
                                <strong style="color:red;font-size: 14px;" id="recheckemessage"></strong>
                              </div>
                          </div>
                        </form>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="reject-pills">
                    <div class="row">
                      <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                          <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                <label for="cancel_rf"><h5 class="fw-bolder m-0">Cancel Reason</h5></label>
                                <textarea class="form-control" name="message" id="cancelmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                              </div>
                          </div>
                          <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                              <input type="button" name="cancelsubmit" id="cancelsubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder">
                          </div>
                          <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="cancelerrormessage" style="display:none;" align="center">
                                <div class="" style="padding-top: 20px;text-align: left;"> 
                                    <strong style="color:red;font-size: 14px;" id="cancelemessage"></strong>
                                </div>
                          </div>
                        </form>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="hold-pills">
                    <div class="row">
                        <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <!-- Hold Reason -->
                                <div class="form-group">
                                    <label for="holdmessage"><h5 class="fw-bolder m-0">Hold Reason</h5></label>
                                    <textarea class="form-control" name="message" id="holdmessage" rows="3" style="resize: none;" required placeholder="Enter your message here..."></textarea>
                                </div>
                              </div>

                              <!-- Hold Days -->
                              <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <div class="form-group">
                                    <label for="hold_days"><h5 class="fw-bolder m-0">Hold Days</h5></label>
                                    <input type="number" class="form-control" name="hold_days" id="hold_days" placeholder="Enter no. of days" min="1" required>
                                </div>
                              </div>

                              <!-- Submit Button -->
                              <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                <input type="button" name="holdsubmit" id="holdsubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder">
                              </div>

                              <!-- Error Message -->
                              <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="holderrormessage" style="display:none;" align="center">
                                <div style="padding-top: 20px;text-align: left;"> 
                                    <strong style="color:red;font-size: 14px;" id="holdemessage"></strong>
                                </div>
                              </div>
                        </form>
                    </div>
                  </div>
                  <?php if ($status == '4' && $hold_row && $hold_row->patty_pay_approve_by == $sessionid) { ?>
                    <div class="row">
                        <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                          <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                <label for="release_rf"><h5 class="fw-bolder m-0">Release Reason</h5></label>
                                <textarea class="form-control" name="release_rf" id="releasemessage" rows="3" style="resize: none;" required placeholder="Enter your message here..."></textarea>
                              </div>
                          </div>
                          <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                            <input type="button" name="releasesubmit" class="releasesubmit btn btn-warning mr-2 fw-bolder" value="SUBMIT">
                          </div>
                          <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="releaseerrormessage" style="display:none;" align="center">
                              <div class="" style="padding-top: 20px;text-align: left;">
                                <strong style="color:red;font-size: 14px;" id="releaseemessage"></strong>
                              </div>
                          </div>
                        </form>
                    </div>
                  <?php } ?>
              </div>
            </div>
            <!-- /.panel-body -->       
          </div>
        </div>
        <?php } ?>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <div class="panel">
            <div class="panel-heading section-headingview">
              <h4 class="mb-0 statement-title">
                <i class="fa-solid fa-clock fa-beat"></i> Action Trail
              </h4>
            </div>
            <div class="panel-body p-0">
              <div class="table-responsive">
                <table class="table table-bordered mb-0">
                  <thead class="bg-success text-center">
                    <tr>
                        <th style="width: 73px;">Sl.NO</th>
                        <th>Status</th>
                        <th>Action By</th>
                        <th>Date</th>
                        <th>Message</th>
                        <th>IP Address</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $pattyPay_id = $_GET['id'];

                    $resqry = "SELECT * from  fin_patty_cash_request_approval where patty_pay_id='$pattyPay_id' order by id DESC";
                    $resultapp = mysqli_query($con, $resqry);
                    
                    if (mysqli_num_rows($resultapp) == 0) {
                      echo '<tr><td colspan="7" class="text-center">No record found</td></tr>';
                    } else {
                      $i = 1;
                      while ($ftchappv = mysqli_fetch_object($resultapp)) {
                        ?>
                        <tr>
                          <td><?php echo $i; ?></td>
                          <td class="text-warning2 fw-bolder"><?php echo $ftchappv->stage_remark;?></td>
                          <td>
                            <?php
                            $action_by = !empty($ftchappv->act_prsn)? getAllemployeedetails($con, $ftchappv->act_prsn): "Not Available";
                            echo $action_by;
                            ?>
                          </td>
                          <td>
                            <?php echo (!empty($ftchappv->act_time) && $ftchappv->act_time != '0000-00-00 00:00:00')
                              ? date('d-m-Y H:i:s', strtotime($ftchappv->act_time))
                              : 'NA'; ?>
                          </td>
                          <td><?php echo $ftchappv->msg; ?></td>
                          <td><?php echo $ftchappv->ip_add; ?></td>                         

                        </tr>
                        <?php
                        $i++;
                      }
                    }
                    ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!------------------------------>

    </section>
  </form>
</div>
<!------------------------------>

<!-------------------------->
<?php require_once('../../../new_footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
var isFinalApprover = <?= json_encode((bool)$is_final_approver) ?>;
console.log("Final Approver:", isFinalApprover);
</script>

<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
$url       = "finance/payment/pattycash/pattycash_payment_list.php?lo_type=pending";
$menuid    = getMenuById($con, $url);// provide menu id   
$id        = $_GET['id'];
$sql       = mysqli_query($con, "SELECT * FROM `fin_patty_cash_request` WHERE `id`=" . $id);
$fetch     = mysqli_fetch_object($sql);
$status    = $fetch->patty_pay_appr_status;
$lo_type   = isset($_GET['pg_type']) ? $_GET['pg_type'] : '';

?>
<script>
  $(function () {
    $('[data-toggle="tooltip"]').tooltip()
  });

</script>
<script>
let utrIsUnique = true;
$('input[name="utr_no"]').on('blur', function () {
    let utr = $(this).val().trim();
    if (utr === '') {
        $(this).removeClass('is-invalid');
        utrIsUnique = true;
        return;
    }
    $.ajax({
        url: "<?php echo SITE_URL; ?>/basic/finance/payment/pattycash/fetch_payee_name.php",
        type: "POST",
        data: {
            utr_no: utr,
            patty_pay_id: $('#patty_pay_id').val()
        },
        success: function (res) {
            let data = JSON.parse(res);
            if (data.exists) {
                utrIsUnique = false;
                $('input[name="utr_no"]').addClass('is-invalid');
                Swal.fire({
                    icon: 'error',
                    title: 'Duplicate UTR',
                    text: data.message
                });
            } else {
                utrIsUnique = true;
                $('input[name="utr_no"]').removeClass('is-invalid');
            }
        }
    });

});

// Remove red border while typing
$('input[name="utr_no"]').on('keyup change', function () {
    $(this).removeClass('is-invalid');

});

</script>
<script>
  $(document).ready(function () {
    $('#approvesubmit').click(function () {
      var msg                 = $('#message').val();
      var patty_pay_id        = $('#patty_pay_id').val();
      var menu_id             = $('#menu_id').val();
      var status              = $('#status').val();
      var stageno             = $('#stage').val();
      var action              = 'approve';
      var lo_type             = "my";
      if (msg === '') {
        $('#emessage').html("Enter Message !");
        $('#errormessage').show().delay(6000).fadeOut();
        return false;
      }
      $.ajax({
        url: "pattypayment_approval.php",
        type: "POST",
        data: {msg: msg, patty_pay_id: patty_pay_id, menu_id: menu_id,action: action, status: status, stageno: stageno, lo_type: lo_type},
          success: function (response) {
            response = response.trim();   
            if (response === "APPROVED") {
              Swal.fire({
                title: "Patty Cash Request Details Approved",
                text: "Successfully Approved!",
                icon: "success",
                confirmButtonColor: "#449d44"
              }).then(() => {
                document.location.href = document.referrer;
              });
            }
            else if (response === "FAILED") {
              Swal.fire({title: "Approval Failed",text: "Something went wrong!",icon: "error"});
            }
            else {
              Swal.fire({title: "Unknown Response",text: response,icon: "warning"});
            }
          }
      });
    });
  });

  $(document).ready(function () {
    $('#rechecksubmit').click(function () {
      var msg                 = $('#recheckmessage').val();
      var patty_pay_id        = $('#patty_pay_id').val();
      var menu_id             = $('#menu_id').val();
      var status              = $('#status').val();
      var stageno             = $('#stage').val();
      var actionrecheck       = 'recheck';
      var lo_type             = "my";
      if (msg === '') {
        $('#recheckemessage').html("Enter Message !");
        $('#recheckerrormessage').show().delay(6000).fadeOut();
        return false;
      }
      $.ajax({
        url: "pattypayment_approval.php",
        type: "POST",
        data: {msg: msg, patty_pay_id: patty_pay_id, menu_id: menu_id, actionrecheck: actionrecheck, status: status, stageno: stageno, lo_type: lo_type},
          success: function (response) {
            //console.log("Response:", response);

            response = response.trim(); 
            if (response === "RECHECKED") {
              Swal.fire({
                title: "Patty Cash Request Details Recheck",
                text: "Successfully Rechecked!",
                icon: "info",
                confirmButtonColor: "#31b0d5"
              }).then(() => {
                document.location.href = document.referrer;
              });
            } 
            else if (response === "FAILED") {
              Swal.fire({ title: "Recheck Failed", text: "Something went wrong!",  icon: "error" });
            }
            else {Swal.fire({ title: "Unknown Response", text: response, icon: "warning" });}
          }
      });

    });
  });

  $(document).ready(function () {
    $('#cancelsubmit').click(function () {
      var msg                 = $('#cancelmessage').val();
      var patty_pay_id        = $('#patty_pay_id').val();
      var menu_id             = $('#menu_id').val();
      var status              = $('#status').val();
      var stageno             = $('#stage').val();
      var actioncancel        = 'cancel';
      var lo_type             = "my";

      if (msg === '') {
        $('#cancelemessage').html("Enter Message !");
        $('#cancelerrormessage').show().delay(6000).fadeOut();
        return false;
      }
      $.ajax({
        url: "pattypayment_approval.php",
        type: "POST",
        data: {msg: msg, patty_pay_id: patty_pay_id, menu_id: menu_id, actioncancel: actioncancel, status: status, stageno: stageno, lo_type: lo_type},
        success: function (response) {
          response = response.trim(); 
          if (response === "FAILED") {
            Swal.fire({
              title: "Rejection Failed",
              text: "Something went wrong!",
              icon: "error"
            });
          } 
          else if (response === "CANCELLED") {
            Swal.fire({
              title: "Patty Cash Request Details Rejected",
              text: "Successfully Rejected!",
              icon: "error",
              confirmButtonColor: "#c9302c"
            }).then(() => {
              document.location.href = document.referrer;
            });
          }
          else {
            Swal.fire({title: "Unknown Response",  text: response, icon: "warning" });
          }
        }
      });

    });

  });

  $(document).ready(function () {
    $('#holdsubmit').click(function () {
      var msg                 = $('#holdmessage').val();
      var patty_pay_id        = $('#patty_pay_id').val();
      var menu_id             = $('#menu_id').val();
      var hold_days           = $('#hold_days').val();
      var status              = $('#status').val();
      var stageno             = $('#stage').val();
      var actionhold          = 'hold';
      var lo_type             = "my";

      if (msg === '') {
        $('#holdemessage').html("Enter Message !");
        $('#holderrormessage').show().delay(6000).fadeOut();
        return false;
      } 
      if (hold_days === '' || hold_days <= 0) {
        $('#holdemessage').html("Enter valid Hold Days !");
        $('#holderrormessage').show().delay(6000).fadeOut();
        return false;
      }

      $.ajax({
        url: "pattypayment_approval.php",
        type: "POST",
        data: { msg: msg,patty_pay_id: patty_pay_id, menu_id: menu_id, actionhold: actionhold,status: status,stageno: stageno, hold_days: hold_days, lo_type: lo_type },
        success: function (response) {
          response = response.trim();
          if (response === "Hold") {
            Swal.fire({
              title: "Patty Cash Request Details Hold",
              text: "Successfully Hold!",
              icon: "success",
              confirmButtonColor: "#ec971f"
            }).then(() => {
              document.location.href = document.referrer;
            });
          } 
          else if (response === "FAILED") {
            Swal.fire({title: "Hold Failed", text: "Something went wrong!",  icon: "error" });
          } 
          else {
            Swal.fire({ title: "Unknown Response", text: response, icon: "warning"});
          }
        }
      });

    });
  });


  $(document).on('click', '.releasesubmit', function () {
    var form                = $(this).closest('form');
    var msg                 = form.find('textarea[name="release_rf"]').val();
    var patty_pay_id        = $('#patty_pay_id').val();
    var menu_id             = $('#menu_id').val();
    var status              = $('#status').val();
    var stageno             = $('#stage').val();
    var actionrelease       = 'release';
    var lo_type             = "my";
    if (msg === '') {
        form.find('#releaseemessage').html("Enter Message !");
        form.find('#releaseerrormessage').show().delay(6000).fadeOut();
        return false;
    }
    $.ajax({
      url: "pattypayment_approval.php",
      type: "POST",
      data: {msg: msg, patty_pay_id: patty_pay_id, menu_id: menu_id,actionrelease: actionrelease, status: status, stageno: stageno, lo_type: lo_type },
      success: function (response) {
        response = response.trim();
        if (response === "Release") {
          Swal.fire({
            title: "Patty Cash Request Details Released",
            text: "Successfully Released!",
            icon: "success",
            confirmButtonColor: "#337ab7"
          }).then(() => {
              document.location.href = document.referrer;
          });
        } 
        else if (response === "FAILED") {
          Swal.fire({
            title: "Release Failed",
            text: "Something went wrong!",
            icon: "error"
          });
        } 
        else {
          Swal.fire({
            title: "Unknown Response",
            text: response,
            icon: "warning"
          });
        }
      }
    });
  });

</script>

