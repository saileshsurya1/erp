<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
require_once('../../../new_header.php');
include_once "../../../erp_reports/all_activity/function.php";

// error_reporting(E_ALL);
// ini_set('display_errors', 1); 

//FOR COUNTING.....
$sessionid = $_SESSION['ERP_SESS_ID'];
$lo_type = isset($_GET['lo_type']) ? $_GET['lo_type'] : 'my_manual';

$my_menu       = ['my_all', 'my_approve','my_recheck','my_hold','my_reject','my_pending'];
$approval_menu = ['all_pending', 'all_recheck', 'all_hold'];
$all_menu      = ['all', 'all_approve', 'manual_all_pending', 'manual_all_recheck', 'manual_all_hold', 'all_reject'];


if (in_array($lo_type, $all_menu)) {
  $all          = mysqli_query($con, "SELECT * FROM single_manual_statement  ORDER BY `id` DESC");
  $all_approve  = mysqli_query($con, "SELECT x.manual_appr_status FROM single_manual_statement x WHERE x.manual_appr_status IN (0,2)  ORDER BY `id` DESC");
  $all_pending  = mysqli_query($con, "SELECT x.manual_appr_status FROM single_manual_statement x WHERE x.manual_appr_status = '3'  ORDER BY `id` DESC");
  $all_recheck  = mysqli_query($con, "SELECT x.manual_appr_status FROM single_manual_statement x WHERE x.manual_appr_status = '4' ORDER BY `id` DESC");
  $all_hold     = mysqli_query($con, "SELECT x.manual_appr_status FROM single_manual_statement x WHERE x.manual_appr_status = '6' ORDER BY `id` DESC");
  $all_reject   = mysqli_query($con, "SELECT x.manual_appr_status FROM single_manual_statement x WHERE x.manual_appr_status = '1'  ORDER BY `id` DESC");
  
  $all_total         = mysqli_num_rows($all);
  $all_pending_total = mysqli_num_rows($all_pending);
  $all_recheck_total = mysqli_num_rows($all_recheck);
  $all_hold_total    = mysqli_num_rows($all_hold);
  $all_reject_total  = mysqli_num_rows($all_reject);
  $all_approve_total = mysqli_num_rows($all_approve);
  
}

// This is for All menu counting 
if (in_array($lo_type, $my_menu)) {
  $my_all     = mysqli_query($con, "SELECT * FROM single_manual_statement  ORDER BY `id` DESC");
  $my_pending = mysqli_query($con, "SELECT x.manual_appr_status FROM single_manual_statement x WHERE x.manual_appr_status IN (0,2) AND x.manual_created_by='$sessionid' ORDER BY `id` DESC");
  $my_recheck = mysqli_query($con, "SELECT x.manual_appr_status FROM single_manual_statement x WHERE x.manual_appr_status = '3' AND x.manual_created_by='$sessionid' ORDER BY `id` DESC");
  $my_hold    = mysqli_query($con, "SELECT x.manual_appr_status FROM single_manual_statement x WHERE x.manual_appr_status = '4' AND x.manual_created_by='$sessionid' ORDER BY `id` DESC");
  $my_reject  = mysqli_query($con, "SELECT x.manual_appr_status FROM single_manual_statement x WHERE x.manual_appr_status = '6' AND x.manual_created_by='$sessionid' ORDER BY `id` DESC");
  $my_approve = mysqli_query($con, "SELECT x.manual_appr_status FROM single_manual_statement x WHERE x.manual_appr_status = '1' AND x.manual_created_by='$sessionid' ORDER BY `id` DESC");
  
  $my_all_total     = mysqli_num_rows($my_all);
  $my_pending_total = mysqli_num_rows($my_pending);
  $my_recheck_total = mysqli_num_rows($my_recheck);
  $my_hold_total    = mysqli_num_rows($my_hold);
  $my_reject_total  = mysqli_num_rows($my_reject);
  $my_approve_total = mysqli_num_rows($my_approve);
  
}

// This is for Approval menu counting 
if (in_array($lo_type, $approval_menu)) {

  $url               = "finance/payment/single_bank_upload/manual_match_report_list.php?lo_type=all_pending";
  $menuid            = getMenuById($con, $url);
  $table             = 'single_manual_statement'; //- main table name
  $tblid             = 'id'; //- main table id Column
  $field             = 'manual_appr_status'; //- main table approval status 
  $field2            = 'manual_stage_no'; //- main table stage no 
  $crt_empid         = "manual_created_by"; //- main table created by 
  $historytable      = "single_manual_statement_history"; //- history table 
  $dtlsrefidcol      = "manual_id"; //- history table parent id
  $dtlsapprovercol   = "act_prsn"; //- history table approval id
  $dtlsstatuscol     = "appr_status"; //- history table aproval status
  $stageColNmHistory = "stage_no"; //- history table stage no
  $typefield         = ''; //- If we retrieve any type of data from the table, then we can use it. 
  $typevalue         = '';
  $amntfield         = 'amount';
  $sub_prjvar        = 'subproject_id';
  $orgnid_nm         = 'org_id';
  $group_id_nm       = "group_id";

  $pending_count = gettotal_pendingcount($con, $table,$field,$field2,$menuid,$sub_prjvar,$crt_empid,$historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol,$dtlsstatuscol,$tblid,$amntfield,$stageColNmHistory,$orgnid_nm, $group_id_nm);

  if ($pending_count[0] > 0) {
    $pcount = $pending_count[0];
  } else {
    $pcount = 0;
  }

  $recheck = mysqli_query($con, "SELECT x.manual_appr_status FROM single_manual_statement x WHERE x.manual_appr_status = '3' AND  x.manual_approve_by='$sessionid'  ORDER BY x.`id` DESC");
  $hold    = mysqli_query($con, "SELECT x.manual_appr_status FROM single_manual_statement x WHERE x.manual_appr_status = '4' AND  x.manual_approve_by='$sessionid'  ORDER BY x.`id` DESC");

  $total_pending = $pcount;
  $total_recheck = mysqli_num_rows($recheck);
  $total_hold = mysqli_num_rows($hold);
}
?>
<?php

$tabs = [
  // ALL rasign
  'all' => [
    'label' => 'All',
    'badge_count' => $all_total,
    'header' => '<b>All Manual Match Bank Statement Validation Report List</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => "", 
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'all_approve' => [
    'label' => 'APPROVE',
    'badge_count' => $all_approve_total,
    'header' => '<b>All Manual Match Bank Statement Validation Report List</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => " AND  x.manual_appr_status = '1' ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'manual_all_pending' => [
    'label' => 'PENDING',
    'badge_count' => $all_pending_total,
    'header' => '<b>All Manual Match Bank Statement Validation Report List</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => " AND  x.manual_appr_status IN (0,2)",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'manual_all_recheck' => [
    'label' => 'RECHECK',
    'badge_count' => $all_recheck_total,
    'header' => '<b>All Manual Match Bank Statement Validation Report List</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => " AND  x.manual_appr_status = '3'",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'manual_all_hold' => [
    'label' => 'HOLD',
    'badge_count' => $all_hold_total,
    'header' => '<b>All Manual Match Bank Statement Validation Report List</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => " AND x.manual_appr_status = '4'",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'all_reject' => [
    'label' => 'REJECT',
    'badge_count' => $all_reject_total,
    'header' => '<b>All Manual Match Bank Statement Validation Report List</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => " AND x.manual_appr_status = '6'",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'my_all' => [
    'label' => 'All',
    'badge_count' => $my_all_total,
    'header' => '<b>My Manual Match Bank Statement Validation Report List</b>',
    'condition' => in_array($lo_type, $my_menu),
    'view_type' => 'show',
    'query_cond' => "", 
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'my_approve' => [
    'label' => 'APPROVE',
    'badge_count' => $my_approve_total,
    'header' => '<b>My Manual Match Bank Statement Validation Report List</b>',
    'condition' => in_array($lo_type, $my_menu),
    'view_type' => 'show',
    'query_cond' => " AND  x.manual_appr_status = '1' ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'my_pending' => [
    'label' => 'PENDING',
    'badge_count' => $my_pending_total,
    'header' => '<b>My Manual Match Bank Statement Validation Report List</b>',
    'condition' => in_array($lo_type, $my_menu),
    'view_type' => 'show',
    'query_cond' => " AND  x.manual_appr_status IN (0,2) AND x.manual_created_by='$sessionid'",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'my_recheck' => [
    'label' => 'RECHECK',
    'badge_count' => $my_recheck_total,
    'header' => '<b>My Manual Match Bank Statement Validation Report List</b>',
    'condition' => in_array($lo_type, $my_menu),
    'view_type' => 'show',
    'query_cond' => " AND  x.manual_appr_status = '3' AND x.manual_created_by='$sessionid' ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'my_hold' => [
    'label' => 'HOLD',
    'badge_count' => $my_hold_total,
    'header' => '<b>My Manual Match Bank Statement Validation Report List</b>',
    'condition' => in_array($lo_type, $my_menu),
    'view_type' => 'show',
    'query_cond' => " AND x.manual_appr_status = '4' AND x.manual_created_by='$sessionid'",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'my_reject' => [
    'label' => 'REJECT',
    'badge_count' => $my_reject_total,
    'header' => '<b>My Manual Match Bank Statement Validation  Report List</b>',
    'condition' => in_array($lo_type, $my_menu),
    'view_type' => 'show',
    'query_cond' => " AND x.manual_appr_status = '6' AND x.manual_created_by='$sessionid' ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'all_pending' => [
    'label' => 'PENDING',
    'badge_count' => $total_pending,
    'header' => '<b>Pending Manual Matching Bank Statement Validation List</b>',
    'condition' => in_array($lo_type, $approval_menu),
    'view_type' => 'show',
    'query_cond' => "AND x.manual_appr_status IN ('0','2') ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'all_recheck' => [
    'label' => 'RECHECK',
    'badge_count' => $total_recheck,
    'header' => '<b>Recheck Manual Matching Bank Statement Validation List</b>',
    'condition' => in_array($lo_type, $approval_menu),
    'view_type' => 'show',
    'query_cond' => " AND  x.manual_appr_status = '3' AND x.manual_approve_by='$sessionid' ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'all_hold' => [
    'label' => 'HOLD',
    'badge_count' => $total_hold,
    'header' => '<b>Hold Manual Matching Bank Statement Validation List</b>',
    'condition' => in_array($lo_type, $approval_menu),
    'view_type' => 'show',
    'query_cond' => " AND  x.manual_appr_status = '4' AND x.manual_approve_by='$sessionid' ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
];

// Get the current tab from the URL
$current_tab = isset($_GET['lo_type']) ? $_GET['lo_type'] : '';
//======================for break words================
function breakWords($text, $limit = 2){
  $words = explode(' ', $text);
  return implode('<br>', array_map(function($chunk){
      return implode(' ', $chunk);
  }, array_chunk($words, $limit)));
}
?>
<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
<?php if (isset($tabs[$current_tab]) && $tabs[$current_tab]['condition']): ?>
  <title><?php echo strip_tags($tabs[$current_tab]['header']) ?></title>
<?php endif; ?>
<link rel="stylesheet" type="text/css" href="list.css" >


<div id="page-wrapper">
  <section class="top-sec" id="pageContent">
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pt-1">
        <?php if (isset($tabs[$current_tab]) && $tabs[$current_tab]['condition']): ?>
          <h4 class="alert-success my-1 p-1 text-center"><?php echo $tabs[$current_tab]['header']; ?></h4>
        <?php endif; ?>
      </div>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="panel tabbed-panel panel-info">
          <div class="panel-heading clearfix p-0">
            <?php if (isset($tabs[$current_tab]) && $tabs[$current_tab]['condition']): ?>
              <!-- <h4 class="my-1 p-1 text-center"><?php echo $tabs[$current_tab]['header']; ?></h4> -->
            <?php endif; ?>
            <div class="col-lg-10 col-md-8 col-sm-12 col-xs-12 px-2">
              <ul class="nav nav-tabs" id="tab">
                <?php foreach ($tabs as $key => $tab): ?>
                  <?php if ($tab['condition']): ?>
                    <li class="<?php echo ($current_tab === $key) ? 'active' : ''; ?>">
                      <?php $view_param = (isset($_GET['view']) && $_GET['view'] === 'report') ? '&view=report' : ''; ?>
                      <a href="manual_match_report_list.php?lo_type=<?php echo $key . $view_param; ?>" aria-expanded="true">
                        <?php echo $tab['label']; ?>
                        <span class="badge"><?php echo $tab['badge_count']; ?></span>
                      </a>                   
                    </li>
                  <?php endif; ?>
                <?php endforeach; ?>
              </ul>
            </div>
            <div class=" col-lg-2 col-md-4 col-sm-12 col-xs-12 ">
              <div class="list_icon text-right mr-1">
                <input type="hidden" name="lo_type" id="lo_type" value="<?php echo $_GET['lo_type'] ?>">
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"
                  onclick="downloadFile('manual_pdf.php', 'Manual_Bank_upload_pdf.pdf', {}, 'Download PDF');"><i
                    class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"
                  onclick="downloadFile('manual_excel.php', 'Manual_Bank_upload_Excel.csv', {}, 'Download Excel');"><i
                    class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top"
                  title="Download Excel with all field"
                  onclick="downloadFile('manual_all_excel.php', 'Manual_Bank_upload_all_Excel.csv', {}, 'Download All Excel');"><i
                    class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                <?php if ($current_tab === 'my') { ?>
                <a href="bank_upload_form.php" class="btn btn-primary btn-xs fw-bolder" id="add_audit">Add Bank
                  Upload</a>
                <a class="btn btn-primary btn-xs fw-bolder" id="add_audit" onclick="openbankmodal()">Bulk Upload
                </a>
                <?php } ?>
              </div>
            </div>
          </div>
          <!--...... table.... -->
          <div class="panel-body p-0">
            <div class="tab-content">
              <div class="panel-heading">
                <div class="row">
                  <form class="" name="search" method="get" action="">
                    <div class="form-row">
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <input type="date" name="from_date" class="form-control " id="from_date" value=""
                            placeholder="From Date" onchange="load_data('',0)">
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <input type="date" name="to_date" class="form-control" id="to_date" value=""
                            placeholder="To Date" onchange="load_data('',0)">
                        </div>
                      </div>    
                      
                      <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                        <div class="num_rows mb-1">
                          <select class="form-control select2" name="manual_unique_id" id="manual_unique_id"
                            onChange="load_data()">
                            <option value="">---Unique ID	---</option>
                            <?php
                              $sql = "SELECT DISTINCT  `manual_unique_id` FROM `single_manual_statement` ORDER BY manual_unique_id DESC";
                              $result = mysqli_query($con, $sql);

                              while ($fetch = mysqli_fetch_object($result)) {
                                echo '<option value="' . $fetch->manual_unique_id  . '">' . $fetch->manual_unique_id . '</option>';
                              }
                            ?>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                        <div class="num_rows mb-1">
                          <select class="form-control select2" name="details_id" id="details_id"
                            onChange="load_data()">
                            <option value="">--ID--</option>
                            <?php
                              $sql = "SELECT DISTINCT  `id` FROM `single_statement_details` ORDER BY id ASC";
                              $result = mysqli_query($con, $sql);

                              while ($fetch = mysqli_fetch_object($result)) {
                                echo '<option value="' . $fetch->id . '">' . $fetch->id . '</option>';
                              }
                            ?>
                          </select>
                        </div>
                      </div>  
                      <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                        <div class="num_rows mb-1">
                          <select class="form-control select2" name="import_id" id="import_id"
                            onChange="load_data()">
                            <option value="">--Matched ID--</option>
                            <?php
                              $sql = "SELECT DISTINCT  `id` FROM `fin_banking_imports` ORDER BY id ASC";
                              $result = mysqli_query($con, $sql);

                              while ($fetch = mysqli_fetch_object($result)) {
                                echo '<option value="' . $fetch->id . '">' . $fetch->id . '</option>';
                              }
                            ?>
                          </select>
                        </div>
                      </div>    
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="pr_number" id="pr_number" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--PR Number--</option>
                            <?php
                            $prQuery = "SELECT DISTINCT fbi.pr_num FROM fin_banking_imports fbi
                                          INNER JOIN single_statement_details de
                                            ON DATE(fbi.transac_dt) = DATE(de.transaction_date)
                                            AND fbi.reference       = de.utr_number
                                            AND fbi.account_num     = de.account_number
                                            AND fbi.transac_type    = de.amount_type
                                            AND fbi.transac_amt     = de.amount ORDER BY fbi.pr_num ASC";
                            $result = mysqli_query($con, $prQuery);
                            while ($fetch = mysqli_fetch_object($result)) {
                                echo '<option value="' . $fetch->pr_num . '">' . $fetch->pr_num . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                            <select name="payment_mode" id="payment_mode" class="form-control select2" onchange="load_data('',0)">
                              <option value="">--Payment Mode--</option>
                              <option value="Online">Online</option>
                              <option value="Offline">Offline</option>
                            </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="org" id="orgn" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--ORGANIZATION--</option>
                            <?php
                            $result = mysqli_query($con, "SELECT organisation,id FROM prj_organisation ORDER BY organisation ASC");

                            while ($fetch = mysqli_fetch_object($result)) {
                              echo '<option value="' . $fetch->id . '">' . $fetch->organisation . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="project" id="project" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--PROJECT--</option>
                            <?php
                            $result = mysqli_query($con, "SELECT pname,id FROM prj_project ORDER BY pname ASC");

                            while ($fetch = mysqli_fetch_object($result)) {
                              echo '<option value="' . $fetch->id . '">' . $fetch->pname . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="subproject" id="subproject" class="form-control-select_subproject select2"
                            onchange="load_data('',0)">
                            <option value="">--SUB PROJECT--</option>
                            <?php
                            $result = mysqli_query($con, "SELECT spname,id FROM prj_subproject ORDER BY spname ASC");

                            while ($fetch = mysqli_fetch_object($result)) {
                              echo '<option value="' . $fetch->id . '">' . $fetch->spname . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="bank_acc_name" id="bank_acc_name" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--Bank Account Name--</option>
                             <?php
                                $gtbacc = mysqli_query($con, "SELECT DISTINCT `accnm`, `id` FROM `fin_bankaccount` WHERE `status` = '1'");

                                while ($fthbacc = mysqli_fetch_object($gtbacc)) {
                                  echo "<option value='" . $fthbacc->accnm . "'>" . htmlspecialchars($fthbacc->accnm) . "</option>";
                                }
                              ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                        <div class="num_rows mb-1">
                          <select class="form-control select2" name="import_status" id="import_status" onChange="load_data()">
                            <option value="">--Import Status--</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                          </select>
                        </div>
                      </div>
                      <?php //if (!in_array($current_tab, ['pending', 'recheck', 'hold'])) { ?>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="utr_num" id="utr_num" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--Reference Number--</option>
                            <?php
                            $result = mysqli_query($con, "SELECT DISTINCT  `utr_number`, `id` FROM `single_statement_details` ORDER BY utr_number DESC ");

                            while ($fetch = mysqli_fetch_object($result)) {
                              echo '<option value="' . $fetch->utr_number . '">' . $fetch->utr_number . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>                     
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="from_acc_num" id="from_acc_num" class="form-control select2"
                            onchange="load_data('',0)">
                            <option value="">--From Account Number--</option>
                            <?php
                              $sql = "SELECT DISTINCT `account_number` FROM `single_statement_details` ORDER BY account_number DESC";
                              $result = mysqli_query($con, $sql);
                              while ($fetch = mysqli_fetch_object($result)) {
                                echo '<option value="' . $fetch->account_number . '">' . $fetch->account_number . '</option>';
                              }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="to_acc_num" id="to_acc_num" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--To Account Number--</option>
                            <?php
                              $sql = "SELECT DISTINCT `to_account_number` FROM `single_statement_details` ORDER BY to_account_number DESC";
                              $result = mysqli_query($con, $sql);

                              while ($fetch = mysqli_fetch_object($result)) {
                                echo '<option value="' . $fetch->to_account_number . '">' . $fetch->to_account_number . '</option>';
                              }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                        <div class="num_rows mb-1">
                          <select class="form-control select2" name="amount_type" id="amount_type" onChange="load_data()">
                            <option value="">--Amount Type--</option>
                            <option value="Credit">Credit</option>
                            <option value="Debit">Debit</option>
                          </select>
                        </div>
                      </div>                      
                      <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                        <div class="num_rows mb-1">
                          <select class="form-control select2" name="amount" id="amount"
                            onChange="load_data()">
                            <option value="">--Amount--</option>
                            <?php
                              $sql = "SELECT DISTINCT  `amount` FROM `single_manual_statement` ORDER BY amount DESC";
                              $result = mysqli_query($con, $sql);

                              while ($fetch = mysqli_fetch_object($result)) {
                                echo '<option value="' . $fetch->amount . '">' . $fetch->amount . '</option>';
                              }
                            ?>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="created_by" class="form-control select2" id="created_by"
                            onchange="load_data('',0)">
                            <option value="">--CREATED BY--</option>
                            <?php echo getallEmployeeselectOption($con); ?>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="status" class="form-control select2" id="status" onchange="load_data()">
                            <option value=''>---APPROVAL STATUS---</option>
                            <option value="0,2">Pending</option>
                            <option value="1">Approved</option>
                            <option value="3">Recheck</option>
                            <option value="4">Hold</option>
                            <option value="6">Reject</option>                           
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                        <div class="input-group mb-1 custom-search-form">
                          <input type="text" id="search_input_all" placeholder="Search.." class="form-control"
                            onkeyup="load_data('', 0);">
                          <span class="input-group-btn">
                            <button class="btn btn-primary" type="button">
                              <i class="fa fa-search"></i>
                            </button>
                          </span>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                        <div class="num_rows mb-1">
                          <!--Show Numbers Of Rows -->
                          <select class="form-control select2" name="state" id="maxRows" onChange="load_data()">
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                            <option value="200">200</option>
                            <option value="5000">Show ALL Rows</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-6 col-md-8 col-sm-3 col-xs-6">
                        <div class="pull-right">
                          <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i
                              class="fa-duotone fa-arrows-rotate"></i></a>
                          <span class="pull-left table_filtericon"
                            style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown"
                            aria-haspopup="true" aria-expanded="false">
                            <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                          </span>
                          <div class="table_column_filter">
                            <div class="toggles">
                              <label>
                                <input type="checkbox" value="all">
                                <span>All</span>
                              </label>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
              <div class="panel-body p-0" id="resultDetails">
                <div class="tab-content">
                  <div class="tab-pane fade active in" id="tab-info-1">
                    <div class="table-responsive">
                      <table class="table table-bordered w-100" id="listing_tab">
                        <thead class="bg-dark">
                          <tr>
                            <th id="id" class="text-center sorting">SL.NO</th>
                            <th id="uniqu_id" class="text-center sorting"><?= breakWords('Unique Id', 1); ?></th>
                            <th id="idd" class="text-center sorting">Id</th>
                            <th id="mat_id" class="text-center sorting"><?= breakWords('Matched Id', 1); ?></th>
                            <th id="pr_num" class="text-center sorting">PR Number</th>
                            <th id="pay_mode" class="text-center sorting"><?= breakWords('Payment Mode', 1); ?></th>
                            <th id="utr_number" class="text-center sorting"><?= breakWords('Reference Number', 2); ?></th>
                            <th id="amount_type" class="text-center sorting"><?= breakWords('Amount Type', 1); ?></th>  
                            <th id="amount" class="text-center sorting">Amount</th>
                            <th id="import_status" class="text-center sorting"><?= breakWords('Import Status', 1); ?></th>
                            <th id="org" class="text-center sorting">Organization</th>
                            <th id="Project" class="text-center sorting">Project</th>
                            <th id="sub_p" class="text-center sorting">Sub Project</th>
                            <th id="bank_acc_name" class="text-center sorting"><?= breakWords('Bank Account Name', 2); ?></th>                           
                            <th id="tran_date" class="text-center sorting"><?= breakWords('Transaction Date', 1); ?></th>
                            <th id="from_acc_no" class="text-center sorting"><?= breakWords('From Account Number', 2); ?></th>
                            <th id="to_acc_no" class="text-center sorting"><?= breakWords('To Account Number', 2); ?></th>                                                  
                            <th id="upload_file" class="text-center sorting"><?= breakWords('Uploaded File', 1); ?></th>                                                   
                            <th id="c_by" class="text-center sorting">Created By</th>
                            <th id="created_on" class="text-center sorting">Created On</th>
                            <th id="status" class="text-center sorting">Status</th>
                            <th id="stage" class="text-center sorting">Stage</th>
                            <!---------------rani 22-09-2026--->
                            <?php 
                                $histrytable = "single_manual_statement_history";
                                $stagenocol = "stage_no";
                                 if (in_array($current_tab, $all_menu)) :
                                    echo getApprover_delay_dynamic_th($con, $histrytable, $stagenocol);
                                endif;
                            ?>
                            <!---------------rani 22-09-2026--->
                            <th id="act" class="text-center sorting">Operations</th>
                           
                          </tr>
                        </thead>
                        <tbody id="all_data">
                          <?php
                          if (isset($tabs[$current_tab]) && !empty($tabs[$current_tab]['condition'])){
                              $allquery = [$current_tab => "SELECT x.*,x.id as match_id,fbi.pr_num, fbi.id as import_id, fpe.payment_mode, de.id As details_id ,de.bank_account_name,de.transaction_date,de.account_number,de.to_account_number,de.amount_type,de.amount, o.organisation,de.utr_number, p.pname, sp.spname,mn.bulk_import,mn.upload_file,mn.id as bank_id,emp.fullname AS fullname FROM single_manual_statement x LEFT JOIN single_statement_details de ON de.id = x.single_deatils_id LEFT JOIN fin_banking_imports fbi ON DATE(fbi.transac_dt)=DATE(de.transaction_date) AND fbi.reference = de.utr_number AND fbi.account_num = de.account_number AND fbi.transac_type = de.amount_type AND fbi.transac_amt= de.amount LEFT JOIN fin_payment_entry fpe  ON fpe.bnkimprt_id = fbi.id LEFT JOIN single_statement_main_details mn ON de.parent_id = mn.id LEFT JOIN prj_organisation o ON x.org_id = o.id LEFT JOIN prj_project p ON x.project_id = p.id LEFT JOIN prj_subproject sp ON x.subproject_id = sp.id LEFT JOIN mstr_emp emp ON emp.id = x.manual_created_by  WHERE x.`id` != ''{$tabs[$current_tab]['query_cond']}"];}

                          $lo_type = isset($_GET['lo_type']) ? $_GET['lo_type'] : '';
                          $res = isset($allquery[$lo_type]) ? $allquery[$lo_type] : $allquery['my_tab'];

                          ?>
                        </tbody>
                      </table>
                    </div>
                    <div id="rows_count"></div>
                    <div id="modal"></div>
                    <div id="dynamicModalContainer"></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

<?php include 'modal.php' ?>

<script>
  $(function () {
    $('#from_date').on('change', function () {
      var from = $(this).val();
      $('#to_date').attr('min', from);
    });

    $('#to_date').on('change', function () {
      var to = $(this).val();
      $('#from_date').attr('max', to);
    });
  });

  //tooltip mouseover PDF / xsl
  $(function () {
    $('[data-toggle="tooltip"]').tooltip()
  });
  // Table column filter dynamic 
  $(document).ready(function () {
    //GET ALL COLUMN NAMES
    let th = $('#listing_tab th').map(function () {
      return $(this).text();
    }).get();
    // APPEND COLUMN NAMES TO FILTER
    $('.table_column_filter .toggles').append(
      $.map(th, function (ele) {
        return `<label>
                            <input type="checkbox" value="${ele}">
                            <span>${ele}</span>
                        </label>`;
      }).join('')
    );
    // CHECK ALL CHECKBOXES WHEN PAGE LOAD
    $('.table_column_filter .toggles :checkbox').prop('checked', true);

    let $form = $('.table_column_filter .toggles :checkbox');
    function toggleColumn(event) {
      let value = event.target.value;
      let status = event.target.checked;
      // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
      if (value == 'all') {
        if (status) {
          $('#listing_tab td, #listing_tab th').show();
          $('.table_column_filter .toggles :checkbox').prop('checked', true);
        } else {
          $('#listing_tab td, #listing_tab th').hide();
          $('.table_column_filter .toggles :checkbox').prop('checked', false);
        }
        $('#listing_tab td, #listing_tab th').toggle(status);
      } else {
        $('#listing_tab td:nth-child(' + (th.indexOf(value) + 1) + '), #listing_tab th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
      }
    }
    $form.on('change', toggleColumn);
    
    var tab = '<?= ($lo_type == '') ? 'all' : $lo_type; ?>';
    var page_current = 'manual_match_report_list_' + tab;
    var currentPage = sessionStorage.getItem(page_current) || 0;
    load_data(currentPage, 0);
  });

  $(".table_filtericon").click("on", function () {
    $(".table_column_filter").toggleClass("open");
  });
  $(document).on('click', function (e) {
    // $(".table_column_filter").removeClass("open");
  });     
</script>
<script>
  var global = "";
  function load_data(current, start) {
   
    //alert('fghj');
    $('#listing_tab td, #listing_tab th').show();
    $('.table_column_filter .toggles :checkbox').prop('checked', true);

    var tab = "<?= $lo_type; ?>";
    var page_current = 'manual_match_report_list_' + tab;
    current = parseInt(current, 10);
    if (isNaN(current) || current < 1) {
        current = 1;
    }
    sessionStorage.setItem(page_current, current);

    var query         = "<?php echo $res; ?>";
    var pg_type       = $('#lo_type').val();
    var fromDate      = $("#from_date").val() || '';
    var toDate        = $("#to_date").val() || '';  
    var orgn          = $('#orgn').val();
    var bank_acc_name = $('#bank_acc_name').val();
    var project       = $('#project').val();
    var subproject    = $('#subproject').val();
    var utr_num       = $('#utr_num').val();
    var tran_date     = $('#tran_date').val();
    var from_acc_num  = $('#from_acc_num').val();
    var to_acc_num    = $('#to_acc_num').val();
    var amount_type   = $('#amount_type').val();
    var amount        = $('#amount').val();
    let import_status = $('#import_status').val(); 
    let pr_number     = $('#pr_number').val(); 
    let payment_mode  = $('#payment_mode').val(); 
    let bulkVal       = import_status === "Yes" ? 2 : import_status === "No" ? 1 : '';
    var created_by    = $('#created_by').val();
    var status        = $('#status').val();
    var details_id    = $('#details_id').val();
    var import_id     = $('#import_id').val();
    var manual_unique_id = $('#manual_unique_id').val();
    var search_input_all     = $('#search_input_all').val().trim();
     //alert("Selected payee_id: " + payee_id);

    // ---------------- Filters ----------------
    if (fromDate != '' && toDate != '') query += " AND DATE(x.manual_created_on) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
    if (orgn != '') query += " AND x.org_id = '" + orgn + "' ";
    if (project != '') query += " AND x.project_id = '" + project + "' ";
    if (subproject != '') query += " AND x.subproject_id = '" + subproject + "' ";
    if (bank_acc_name != '') query += " AND TRIM(LOWER(de.bank_account_name)) = TRIM(LOWER('" + bank_acc_name + "')) ";
    if (bulkVal !== '') query += " AND mn.bulk_import = '" + bulkVal + "' ";
    if (utr_num !== '') query += " AND de.utr_number = '" + utr_num + "' ";
    if (from_acc_num !== '') query += " AND de.account_number = '" + from_acc_num + "' ";
    if (to_acc_num !== '') query += " AND de.to_account_number = '" + to_acc_num + "' ";
    if (amount_type !== '') query += " AND de.amount_type = '" + amount_type + "' ";
    if (amount !== '') query += " AND de.amount = '" + amount + "' ";
    if (created_by != '') query += " AND x.manual_created_by  = '" + created_by + "' ";
    if (status != '') query += " AND x.manual_appr_status = '" + status + "' ";
    if (pr_number != '') query += " AND fbi.pr_num = '" + pr_number + "' ";
    if (payment_mode != '') query += "AND fpe.payment_mode = '" + payment_mode + "' ";
    if (details_id != '') query += "AND de.id = '" + details_id + "' "; 
    if (import_id != '') query += "AND fbi.id = '" + import_id + "' "; 
    if (manual_unique_id != '') query += "AND x.manual_unique_id = '" + manual_unique_id + "' "; 



  
    //alert("Final Query: " + query);
    
    // ---------------- Master Search ----------------
    if (search_input_all !== '') {
      var possible_formats = [
        'DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD',
        'DD/MM/YYYY HH:mm:ss', 'DD-MM-YYYY HH:mm:ss',
        'YYYY/MM/DD HH:mm:ss', 'YYYY-MM-DD HH:mm:ss'
      ];
      var is_date = false;
      for (var i = 0; i < possible_formats.length; i++) {
        var format = possible_formats[i];
        var date = moment(search_input_all, format, true);

        if (date.isValid()) {
          var search_input_all1 = format.includes('HH') ? date.format('YYYY-MM-DD HH:mm:ss') : date.format('YYYY-MM-DD');
           query += " AND " + (
            format.includes('HH')
              ? "(x.manual_created_on = '" + search_input_all1 + "' OR de.transaction_date = '" + search_input_all1 + "')"
              : "(DATE(x.manual_created_on) = '" + search_input_all1 + "' OR DATE(de.transaction_date) = '" + search_input_all1 + "')"
          );
          is_date = true;
          break;
        }
      }


      if (!is_date) {
         query += " AND (" +
          "LOWER(o.organisation) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(emp.fullname) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(p.pname) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(sp.spname) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(de.bank_account_name) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(de.utr_number) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(de.account_number) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(de.to_account_number) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(de.amount_type) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(de.amount) LIKE LOWER('%" + search_input_all + "%') " +
          "OR (mn.bulk_import = 1 AND LOWER('" + search_input_all + "') = 'no') " +
          "OR (mn.bulk_import = 2 AND LOWER('" + search_input_all + "') = 'yes') " +
          "OR CAST(de.id AS CHAR) LIKE '%" + search_input_all + "%' " + 
          "OR CAST(fbi.id AS CHAR) LIKE '%" + search_input_all + "%' " +
          "OR CAST(x.manual_unique_id AS CHAR) LIKE '%" + search_input_all + "%' " +
        ")";
      }
    }
  

    
    query += "";
    // query += " GROUP BY x.emp";
    var limit = $('#maxRows').val();
    var pgNo = current;
    var tab_ID = $("#lo_type").val();

    var ascsortfield, descsortfield, sortby, field = '';
    ascsortfield = $(".asc").attr('id');
    descsortfield = $(".desc").attr('id');
    if (ascsortfield) {
      sortby = " ASC";
      field = ascsortfield;
    } else if (descsortfield) {
      sortby = " DESC";
      field = descsortfield;
    } else {
      sortby = " ORDER BY x.`id` DESC";
    }
    if (field === 'org') {
      query += " ORDER BY o.organisation";
    }
    if (field === 'Project') {
      query += " ORDER BY p.pname";
    }
    if (field === 'sub_p') {
      query += " ORDER BY sp.spname";
    }
    if (field === 'bank_acc_name') {
      query += " ORDER BY de.bank_account_name";
    }
    if (field === 'utr_number') {
      query += " ORDER BY de.utr_number";
    }
    if (field === 'tran_date') {
      query += " ORDER BY de.transaction_date";
    } 
    if (field === 'from_acc_no') {
      query += " ORDER BY de.account_number";
    }
    if (field === 'to_acc_no') {
      query += " ORDER BY de.to_account_number";
    }
    if (field === 'amount_type') {
      query += " ORDER BY de.amount_type";
    }
    if (field === 'amount') {
      query += " ORDER BY de.amount";
    }
    if (field === 'c_by') {
      query += " ORDER BY emp.fullname";
    }
    //console.log("Final Query: " + query);

    if (field === 'created_on') {
      query += " ORDER BY x.manual_created_on";
    }
    if (field === 'import_status') {
      query += " ORDER BY mn.bulk_import ";
    }
    if (field === 'idd') {
      query += " ORDER BY de.id";
    }
    if (field === 'mat_id') {
      query += " ORDER BY fbi.id ";
    }
    if (field === 'pr_num') {
      query += " ORDER BY fbi.pr_num ";
    }
    if (field === 'pay_mode') {
      query += " ORDER BY fpe.payment_mode ";
    }
    if (field === 'uniqu_id') {
      query += " ORDER BY x.manual_unique_id ";
    }
    //alert("Final Query: " + query);
    
    if (field == 'id' || field == 'act' || field == 'status' || field == 'stage' || field == 'upload_file') {
      query += " ORDER BY x.`id`";
    }
    var url = (pg_type == 'all_pending' || pg_type == 'all_recheck' || pg_type == 'all_hold') ? "manual_pending_pagination.php": "manual_match_all_pagination.php";    
    query += sortby;
    global = query;

    // console.log(query);
    // return false;
    let reloadCount = localStorage.getItem("reloadCount") || 0;
    $.ajax({ 
      url: url,
      method: "POST",
      data: { query: query, page: pgNo, limit: limit, pageName: 'all_bank', tab_ID: tab_ID, start: start, pg_type: pg_type, view: 'report' },
      beforeSend: function () {
        $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
      },
      success: function (data) {
        //console.log(data);
        var obj = jQuery.parseJSON(data);
        $('#all_data').html(obj['tbl']);
        $('#modal').html(obj['tbl1']);
        $('#rows_count').html(obj['pgHtml']);

        reloadCount = parseInt(reloadCount);

        //  Reload only once
        if (reloadCount < 1) {
            $('tbody').html(`
                <div id="preloader-background">
                    <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                    <svg id="centre-logo" width="0.833in" height="0.931in">
                        <image x="0px" y="0px" width="70px" height="70px"
                            xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />
                    </svg>
                </div>
            `);
            localStorage.setItem("reloadCount", reloadCount + 1);
            setTimeout(() => {
                let st = localStorage.getItem("start");
                let cr = localStorage.getItem("current");
                load_data(cr, st);
                // Remove AFTER using
                localStorage.removeItem("start");
                localStorage.removeItem("current");
            }, 1000);
            //alert("Hi");
        } else {
            // Reset the count so next time it can reload again
            localStorage.removeItem("reloadCount");
            localStorage.removeItem("start");
            localStorage.removeItem("current");
        }
      }
    })
  }

  function navPage(current) {
    $('li.page-item').removeClass('active');
    $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
    load_data(current);
  }
  $(document).ready(function () {
    $('#listing_tab th').addClass('sorting');
  });
  $('#listing_tab th').on("click", function () {
    if ($(this).hasClass("desc")) {
      $('#listing_tab th').removeClass('desc');
      $('#listing_tab th').removeClass('asc');
      $(this).addClass('asc');
    } else {
      $('#listing_tab th').removeClass('desc');
      $('#listing_tab th').removeClass('asc');
      $(this).addClass('desc');
    }
    load_data();
  });     
</script>
<script type="text/javascript">

  var module_dtls = '';
  var lo_type = "<?php echo isset($_GET['lo_type']) ? $_GET['lo_type'] : 'my_all'; ?>";

  // Optionally, map lo_type to a tab or endpoint if needed
  var fnf_tab = (lo_type === 'my_all') ? 'my_all' :
    (lo_type === 'my_approve') ? 'my_approve' :
    (lo_type === 'my_pending') ? 'my_pending' :
    (lo_type === 'my_recheck') ? 'my_recheck' :
    (lo_type === 'my_hold') ? 'my_hold' :
    (lo_type === 'my_reject') ? 'my_reject' :
    (lo_type === 'all') ? 'all' :
    (lo_type === 'all_approve') ? 'all_approve' :
    (lo_type === 'manual_all_pending') ? 'manual_all_pending' :
    (lo_type === 'manual_all_recheck') ? 'manual_all_recheck' :
    (lo_type === 'manual_all_hold') ? 'manual_all_hold' :
    (lo_type === 'all_reject') ? 'all_reject' :
    (lo_type === 'all_pending') ? 'all_pending' :
    (lo_type === 'all_recheck') ? 'all_recheck' :
    (lo_type === 'all_hold') ? 'all_hold' :
    (lo_type === '') ? 'all' :
    'other';

  // Set module_dtls based on the tab
  if (fnf_tab == 'all') {
    module_dtls = "finance/payment/single_bank_upload/manual_match_report_list.php?lo_type=all";
  } else if (fnf_tab == 'all_approve') {
    module_dtls = "finance/payment/single_bank_upload/manual_match_report_list.php?lo_type=all_approve";
  } else if (fnf_tab == 'manual_all_pending') {
    module_dtls = "finance/payment/single_bank_upload/manual_match_report_list.php?lo_type=manual_all_pending";
  } else if (fnf_tab == 'manual_all_recheck') {
    module_dtls = "finance/payment/single_bank_upload/manual_match_report_list.php?lo_type=manual_all_recheck";
  } else if (fnf_tab == 'manual_all_hold') {
    module_dtls = "finance/payment/single_bank_upload/manual_match_report_list.php?lo_type=manual_all_hold";
  } else if (fnf_tab == 'all_reject') {
    module_dtls = "finance/payment/single_bank_upload/manual_match_report_list.php?lo_type=all_reject";
  }
  else if (fnf_tab == 'my_all') {
    module_dtls = "finance/payment/single_bank_upload/manual_match_report_list.php?lo_type=my_all";
  } else if (fnf_tab == 'my_approve') {
    module_dtls = "finance/payment/single_bank_upload/manual_match_report_list.php?lo_type=my_approve";
  } else if (fnf_tab == 'my_pending') {
    module_dtls = "finance/payment/single_bank_upload/manual_match_report_list.php?lo_type=my_pending";
  } else if (fnf_tab == 'my_recheck') {
    module_dtls = "finance/payment/single_bank_upload/manual_match_report_list.php?lo_type=my_recheck";
  } else if (fnf_tab == 'my_hold') {
    module_dtls = "finance/payment/single_bank_upload/manual_match_report_list.php?lo_type=my_hold";
  } else if (fnf_tab == 'my_reject') {
    module_dtls = "finance/payment/single_bank_upload/manual_match_report_list.php?lo_type=my_reject";
  } else if (fnf_tab == 'all_pending') {
    module_dtls = "finance/payment/single_bank_upload/manual_match_report_list.php?lo_type=all_pending";
  } else if (fnf_tab == 'all_recheck') {
    module_dtls = "finance/payment/single_bank_upload/manual_match_report_list.php?lo_type=all_recheck";
  } else if (fnf_tab == 'all_hold') {
    module_dtls = "finance/payment/single_bank_upload/manual_match_report_list.php?lo_type=all_hold";
  } 


  var module          = "Finance";
  var sub_module      = "Payment";
  var sub_sub_module  = "Single Statement Upload";
  var sub_sub_module2 = "Manual Matching Single Upload Report";
  var sessionid       = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
  var ip_address      = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";


  function downloadFile(endpoint, filename, filters = {}, actionLabel = "") {
    var lo_type = $('#lo_type').val();
    var query = global;
    // alert(query);return false;

    const formData = new FormData();
    formData.append('pg_type', lo_type);
    formData.append('query', query);

    for (const key in filters) {
      formData.append(key, filters[key]);
    }

    var xhr = new XMLHttpRequest();
    xhr.open('POST', "<?php echo SITE_URL; ?>/basic/finance/payment/single_bank_upload/" + endpoint, true);

    xhr.responseType = 'blob';

    xhr.onload = function () {
      if (xhr.status === 200) {
        var blob = xhr.response;
        var link = document.createElement('a');
        link.href = window.URL.createObjectURL(blob);
        link.download = filename;
        link.click();
        allActivity(actionLabel || "Download File");
      } else {
        alert('Failed to download file. Please try again.');
      }
    };

    xhr.send(formData);
  }

  function allActivity(action) {
    $.ajax({
      url: '<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php',
      method: 'POST',
      data: {
        module: module,
        sub_module: sub_module,
        sub_sub_module: sub_sub_module,
        sub_sub_module2: sub_sub_module2,
        sts_dtls: action,
        module_dtls: module_dtls,
        ip_address: ip_address,
        sessionid: sessionid
      },
      success: function (response) {
        console.log('All Activity logged:', response);
      },
      error: function (xhr, status, error) {
        console.error('Error in All Activity AJAX request:', error);
      }
    });
  }
  
</script>
<script>
  $(document).on("click", ".openMoveModal", function () {
    var bank_id     = $(this).data("bank");
    var details_id  = $(this).data("details");
    var action_type = $(this).data("action"); // new line

    $.ajax({
        url: "match_modal.php",
        type: "POST",
        data: {           
            bank_id: bank_id, 
            details_id: details_id,
            action_type: action_type
        },
        success: function(response) {
            $("#dynamicModalContainer").html(response); 
            $("#matchModal").modal("show"); 
        }
    });
});
</script>




