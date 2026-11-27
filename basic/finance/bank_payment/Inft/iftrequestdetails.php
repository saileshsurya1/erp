<?php
require_once('../../../config.php');
include('payfunction.php');
global $con;

// error_reporting(E_ALL);
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
$reqid = $_POST['reqid'];
$reqfor = $_POST['reqfor'];
$mode = $_POST['mode'];

$paybutton = "Click For payment";

// Sql Query and Fetch information for IFT-------------------------------------------------
$sqlquery = "SELECT x.id,x.request_num,x.transfer_amt,x.respose_person,x.created_by,x.created_at,x.approval_status,x.status,x.current_aprvl_stage,x.banking_status,x.banking_approval_stage,fromd.prjId AS from_project_id,fromd.subprjId AS from_sub_project_id,fromd.org_id  AS from_org_id,fromd.bank_id AS from_bank_id,fromd.acc_number AS from_acc_number,fromd.avail_bal  AS from_avail_bal, fromd.acc_name_id AS from_acc_name_id,fromd.bank_name_id AS from_bank_name_id,fromd.account_type AS fromaccount_type,tod.prjId AS to_project_id,tod.subprjId AS to_sub_project_id,tod.org_id AS to_org_id,tod.bank_id AS to_bank_id,tod.acc_number AS to_acc_number,tod.account_type AS toaccount_type,tod.avail_bal AS to_avail_bal,tod.acc_name_id AS to_acc_name_id,tod.bank_name_id AS to_bank_name_id,x.payment_type FROM internal_fund_transfer x LEFT JOIN internal_fund_transfer_details fromd ON fromd.parent_id = x.id AND fromd.type = 'FROM' LEFT JOIN internal_fund_transfer_details tod ON tod.parent_id = x.id AND tod.type = 'TO' WHERE `status` = '1' AND x.approval_status = '1' AND x.payment_status=0 AND x.id='$reqid'";

$querydetails = mysqli_query($con, $sqlquery);
$fetch = mysqli_fetch_object($querydetails);
$from_project = !empty($fetch->from_project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $fetch->from_project_id) : 'Not Available';
$to_project = !empty($fetch->to_project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $fetch->to_project_id) : 'Not Available';
$from_subproject = !empty($fetch->from_sub_project_id) ? getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->from_sub_project_id) : 'Not Available';
$to_subproject = !empty($fetch->to_sub_project_id) ? getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->to_sub_project_id) : 'Not Available';
$from_organ_name = !empty($fetch->from_org_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->from_org_id) : 'Not Available';
$to_organ_name = !empty($fetch->to_org_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->to_org_id) : 'Not Available';


$from_acc_name_id = $fetch->from_acc_name_id;
$to_acc_name_id  = $fetch->to_acc_name_id;
$from_acc_number = !empty($fetch->from_acc_number) ? $fetch->from_acc_number : 'Not Available';
$to_acc_number   = !empty($fetch->to_acc_number) ? $fetch->to_acc_number : 'Not Available';


$defaultType = '<span style="color:red;">Not Available</span>';

$from_type = $accountTypes[$fetch->fromaccount_type] ?? $defaultType;
$to_type   = $accountTypes[$fetch->toaccount_type] ?? $defaultType;
$org_id = !empty($fetch->to_org_id) ? $fetch->to_org_id : '';


// 1. Initialize all variables with defaults to eliminate redundant 'else' blocks
$from_bnk = $from_mainBnkNm = $from_bnk_acc = 'Not Available';
$to_bnk = $to_ifsc = $to_branch = $to_mainBnkNm = $to_bnk_acc = 'Not Available';

// ==========================================
// FROM ACCOUNT DETAILS
// ==========================================
if ($fetch->fromaccount_type == '1') {
   // Standard Bank Details
   $from_bnk       = !empty($fetch->from_bank_name_id) ? getDtls($con, 'bnkname', 'fin_bank', 'id', $fetch->from_bank_name_id) : 'Not Available';
   $from_mainBnkNm = !empty($fetch->from_bank_id)      ? getDtls($con, 'bankname', 'fin_bankname', 'id', $fetch->from_bank_id) : 'Not Available';
   $from_bnk_acc   = !empty($from_acc_name_id)         ? getDtls($con, 'accnm', 'fin_bankaccount', 'id', $from_acc_name_id) : 'Not Available';
} elseif ($fetch->fromaccount_type == '2') {
   // Working Capital Details
   if (!empty($fetch->from_bank_name_id)) {
      $sql_wc = mysqli_query($con, "SELECT x.bnkname FROM fin_work_capital x INNER JOIN fin_bankaccount y ON (x.id = y.bnkname) WHERE y.acc_type ='2' AND x.scndstg_apv='1' AND x.id = '{$fetch->from_bank_name_id}' LIMIT 1");
      if ($sql_wc && mysqli_num_rows($sql_wc) > 0) {
         $from_bnk = mysqli_fetch_object($sql_wc)->bnkname;
      }
   }
   if (!empty($fetch->from_bank_id)) {
      $main_banknm_q = mysqli_query($con, "SELECT alies_name FROM fin_work_capital WHERE scndstg_apv='1' AND id ='{$fetch->from_bank_id}' LIMIT 1");
      if ($main_banknm_q && mysqli_num_rows($main_banknm_q) > 0) {
         $from_mainBnkNm = mysqli_fetch_object($main_banknm_q)->alies_name;
      }
   }
   if (!empty($from_acc_name_id)) {
      $acno_sql = mysqli_query($con, "SELECT alies_name FROM fin_work_capital WHERE scndstg_apv='1' AND id ='{$from_acc_name_id}' LIMIT 1");
      if ($acno_sql && mysqli_num_rows($acno_sql) > 0) {
         $from_bnk_acc = mysqli_fetch_object($acno_sql)->alies_name;
      }
   }
}

// ==========================================
// TO ACCOUNT DETAILS
// ==========================================
if ($fetch->toaccount_type == '1') {
   // Standard Bank Details - OPTIMIZED: Fetching Bank Name, IFSC, and Branch in a single query
   if (!empty($fetch->to_bank_name_id)) {
      $to_bank_q = mysqli_query($con, "SELECT bnkname, ifsc, branch FROM fin_bank WHERE id = '{$fetch->to_bank_name_id}' LIMIT 1");
      if ($to_bank_q && mysqli_num_rows($to_bank_q) > 0) {
         $row = mysqli_fetch_object($to_bank_q);
         $to_bnk    = $row->bnkname ?: 'Not Available';
         $to_ifsc   = $row->ifsc ?: 'Not Available';
         $to_branch = $row->branch ?: 'Not Available';
      }
   }

   $to_mainBnkNm = !empty($fetch->to_bank_id) ? getDtls($con, 'bankname', 'fin_bankname', 'id', $fetch->to_bank_id) : 'Not Available';
   $to_bnk_acc   = !empty($to_acc_name_id)    ? getDtls($con, 'accnm', 'fin_bankaccount', 'id', $to_acc_name_id) : 'Not Available';
} elseif ($fetch->toaccount_type == '2') {
   // Working Capital Details
   if (!empty($fetch->to_bank_name_id)) {
      $sql_wc = mysqli_query($con, "SELECT x.bnkname, x.bnkbranchnm, x.ifsc FROM fin_work_capital x INNER JOIN fin_bankaccount y ON (x.id = y.bnkname) WHERE y.acc_type ='2' AND x.scndstg_apv='1' AND x.id = '{$fetch->to_bank_name_id}' LIMIT 1");
      if ($sql_wc && mysqli_num_rows($sql_wc) > 0) {
         $row = mysqli_fetch_object($sql_wc);
         $to_bnk    = $row->bnkname ?: 'Not Available';
         $to_ifsc   = $row->ifsc ?: 'Not Available';
         $to_branch = $row->bnkbranchnm ?: 'Not Available';
      }
   }
   if (!empty($fetch->to_bank_id)) {
      $main_banknm_q = mysqli_query($con, "SELECT alies_name FROM fin_work_capital WHERE scndstg_apv='1' AND id ='{$fetch->to_bank_id}' LIMIT 1");
      if ($main_banknm_q && mysqli_num_rows($main_banknm_q) > 0) {
         $to_mainBnkNm = mysqli_fetch_object($main_banknm_q)->alies_name;
      }
   }
   if (!empty($to_acc_name_id)) {
      $acno_sql = mysqli_query($con, "SELECT alies_name FROM fin_work_capital WHERE scndstg_apv='1' AND id ='{$to_acc_name_id}' LIMIT 1");
      if ($acno_sql && mysqli_num_rows($acno_sql) > 0) {
         $to_bnk_acc = mysqli_fetch_object($acno_sql)->alies_name;
      }
   }
}

$req_no = $fetch->request_num;
$transfer_amt = $fetch->transfer_amt;

// Sql Query and Fetch information for IFT End Here-------------------------------------------------

// That data will be used to show in details, scroll down and find $formDataArrays in forach loop-----------
$formDataArrays = [
   'Request Number' => $req_no,
   'Transfer Amount' => $transfer_amt,
   'From Project' => $from_project,
   'To Project' => $to_project,
   'From Sub Project' => $from_subproject,
   'To Sub Project' => $to_subproject,
   'From Organization Name' => $from_organ_name,
   'To Organisation Name' => $to_organ_name,
   'From Main Bank Name' => $from_mainBnkNm,
   'To Main Bank Name' => $to_mainBnkNm,
   'From Bank Name' => $from_bnk,
   'To Bank Name' => $to_bnk,
   'From Bank Account Name' => $from_bnk_acc,
   'To Bank Account Name' => $to_bnk_acc,
   'From Bank Account No' => $from_acc_number,
   'To Bank Account No' => $to_acc_number,
];

?>
<div class="row">
   <div class="col-lg-12 col-md-12 col-sm-12">
      <div class="panel panel-default">
         <div class="panel-heading">
            <h5 class="fw-bolder m-0 text-center">Payment Modal</h5>
         </div>
         <!-- /.panel-heading -->
         <div class="panel-body">
            <!-- <fieldset> -->
            <legend>
               <h5><b style="color: #2bc59b;"><?php echo $reqfor; ?> Payment Request Details</b></h5>
            </legend>
            <!-- Internal Fund transfer Payment Request Details Section Starts Here -->
            <div class="form-row">
               <!-- That Dynamic Key and values are Mapped above  -->
               <?php foreach ($formDataArrays as $tk => $tv): ?>
                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                     <div class="mb-1">
                        <label><?= $tk; ?>: </label> <?= $tv; ?>
                     </div>
                  </div>
               <?php endforeach; ?>

               <!-- ================= TO DETAILS ================= -->
               <div class="row">
                  <div class="col-md-12">
                     <legend>
                        <h5><b style="color: #2bc59b; ">Beneficiary Details</b></h5>
                     </legend>
                  </div>
                  <div class="col-md-12">
                     <table class="table table-bordered">
                        <thead>
                           <tr>
                              <th>Project Name</th>
                              <th>Sub Project</th>
                              <th>Organization Name</th>
                              <th>Main Bank Name</th>
                              <th>Bank Name</th>
                              <th>Bank Account Name</th>
                              <th>Bank Account No</th>
                           </tr>
                        </thead>
                        <tbody>
                           <tr>
                              <td><?php echo $to_project; ?></td>
                              <td><?php echo $to_subproject; ?></td>
                              <td><?php echo $to_organ_name; ?></td>
                              <td><?php echo $to_mainBnkNm; ?></td>
                              <td><?php echo $to_bnk; ?></td>
                              <td><?php echo $to_bnk_acc; ?></td>
                              <td><?php echo $to_acc_number; ?></td>
                           </tr>
                        </tbody>
                     </table>

                  </div>

               </div>
               <!-- Internal Fund transfer Payment Request Details Section Ends Here -->
               <!-- </fieldset> -->
               <div class="clearfix"></div>

               <!-- /.panel-body -->
            </div>
            <!-- /.panel -->
            <!-- Beneficiary Details END -->
            <div class="text-center">
               <a class="btn btn-primary my-1"
                  href="javascript:void(0);"
                  id="#paymentopenmodal"
                  onclick='iftPaymentFunction(
                        <?php echo json_encode($reqid); ?>,
                        <?php echo json_encode($req_no); ?>,
                        <?php echo json_encode($to_organ_name); ?>,
                        <?php echo json_encode($transfer_amt); ?>,
                        <?php echo json_encode($to_acc_number); ?>,
                        <?php echo json_encode($to_ifsc); ?>,
                        <?php echo json_encode($to_bnk_acc); ?>,
                        <?php echo json_encode($to_branch); ?>,
                        <?php echo json_encode("internal_fund_transfer"); ?>,
                        <?php echo json_encode("IFT"); ?>,
                        <?php echo json_encode($from_acc_number); ?>,
                        <?php echo json_encode($fetch->from_org_id); ?>,
                        <?php echo json_encode($fetch->from_bank_name_id); ?>,
                        <?php echo json_encode($from_bnk_acc); ?>,
                        <?php echo json_encode($from_bnk); ?>,
                        <?php echo json_encode($fetch->from_bank_id); ?>,
                     )'>
                  <?php echo $paybutton; ?>
               </a>
               <span id='errorid' style="color: red;"></span>
            </div>
         </div>
      </div>
      <!-- Modal -->