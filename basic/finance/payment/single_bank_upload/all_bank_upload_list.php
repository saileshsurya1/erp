<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
require_once('../../../new_header.php');
include_once "../../../erp_reports/all_activity/function.php";
include_once("get_payee_list.php");

// error_reporting(E_ALL);
// ini_set('display_errors', 1); 

//FOR COUNTING.....
$sessionid = $_SESSION['ERP_SESS_ID'];
$lo_type = isset($_GET['lo_type']) ? $_GET['lo_type'] : 'all';

$all_menu      = ['all', 'all_approve', 'all_pending', 'all_recheck', 'all_hold', 'all_reject'];
$approval_menu = ['pending', 'recheck', 'hold'];
$my_menu       = ['my', 'my_pending', 'my_recheck', 'my_hold', 'my_reject', 'my_approve'];



// This is for All menu counting 
if (in_array($lo_type, $all_menu)) {
  $all         = mysqli_query($con, "SELECT id FROM single_statement_details  ORDER BY `id` DESC");
  $all_approve = mysqli_query($con, "SELECT de.id,x.bank_statement_app_status FROM single_statement_details de  LEFT JOIN single_statement_main_details x ON x.id = de.parent_id WHERE x.bank_statement_app_status = '1' ORDER BY `id` DESC");
  $all_pending = mysqli_query($con, "SELECT de.id,x.bank_statement_app_status FROM single_statement_details de  LEFT JOIN single_statement_main_details x ON x.id = de.parent_id WHERE x.bank_statement_app_status IN (0,2) ORDER BY `id` DESC");
  $all_recheck = mysqli_query($con, "SELECT de.id,x.bank_statement_app_status FROM single_statement_details de  LEFT JOIN single_statement_main_details x ON x.id = de.parent_id WHERE x.bank_statement_app_status = '3' ORDER BY `id` DESC");
  $all_hold    = mysqli_query($con, "SELECT de.id,x.bank_statement_app_status FROM single_statement_details de  LEFT JOIN single_statement_main_details x ON x.id = de.parent_id WHERE x.bank_statement_app_status = '4' ORDER BY `id` DESC");
  $all_reject  = mysqli_query($con, "SELECT de.id,x.bank_statement_app_status FROM single_statement_details de  LEFT JOIN single_statement_main_details x ON x.id = de.parent_id WHERE x.bank_statement_app_status = '6' ORDER BY `id` DESC");
  
  $all_total         = mysqli_num_rows($all);
  $all_pending_total = mysqli_num_rows($all_pending);
  $all_recheck_total = mysqli_num_rows($all_recheck);
  $all_hold_total    = mysqli_num_rows($all_hold);
  $all_reject_total  = mysqli_num_rows($all_reject);
  $all_approve_total = mysqli_num_rows($all_approve);
}
if (in_array($lo_type, $my_menu)) {
  $my_all     = mysqli_query($con, "SELECT id FROM single_statement_details WHERE created_by='$sessionid' ORDER BY `id` DESC ");
  $my_pending = mysqli_query($con, "SELECT de.id FROM single_statement_details de LEFT JOIN single_statement_main_details x ON x.id = de.parent_id WHERE x.bank_statement_app_status IN (0,2) AND x.created_by='$sessionid' ORDER BY de.id DESC");
  $my_recheck = mysqli_query($con, "SELECT de.id FROM single_statement_details de LEFT JOIN single_statement_main_details x ON x.id = de.parent_id WHERE x.bank_statement_app_status = '3' AND x.created_by='$sessionid' ORDER BY `id` DESC");
  $my_hold    = mysqli_query($con, "SELECT de.id FROM single_statement_details de LEFT JOIN single_statement_main_details x ON x.id = de.parent_id WHERE x.bank_statement_app_status = '4' AND x.created_by='$sessionid' ORDER BY `id` DESC");
  $my_reject  = mysqli_query($con, "SELECT de.id FROM single_statement_details de LEFT JOIN single_statement_main_details x ON x.id = de.parent_id WHERE x.bank_statement_app_status = '6' AND x.created_by='$sessionid' ORDER BY `id` DESC");
  $my_approve = mysqli_query($con, "SELECT de.id FROM single_statement_details de LEFT JOIN single_statement_main_details x ON x.id = de.parent_id WHERE x.bank_statement_app_status = '1' AND x.created_by='$sessionid' ORDER BY `id` DESC");
  
  $my_all_total     = mysqli_num_rows($my_all);
  $my_pending_total = mysqli_num_rows($my_pending);
  $my_recheck_total = mysqli_num_rows($my_recheck);
  $my_hold_total    = mysqli_num_rows($my_hold);
  $my_reject_total  = mysqli_num_rows($my_reject);
  $my_approve_total = mysqli_num_rows($my_approve);
}


// This is for Approval menu counting 
if (in_array($lo_type, $approval_menu)) {

  $url               = "finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=pending";
  $menuid            = getMenuById($con, $url);
  $table             = 'single_statement_main_details'; //- main table name
  $tblid             = 'id'; //- main table id Column
  $field             = 'bank_statement_app_status'; //- main table approval status 
  $field2            = 'bank_statemen_stage_no'; //- main table stage no 
  $crt_empid         = "created_by"; //- main table created by 
  $historytable      = "single_statement_details_history"; //- history table 
  $dtlsrefidcol      = "single_statement_id"; //- history table parent id
  $dtlsapprovercol   = "act_prsn"; //- history table approval id
  $dtlsstatuscol     = "appr_status"; //- history table aproval status
  $stageColNmHistory = "stage_no"; //- history table stage no
  $typefield         = ''; //- If we retrieve any type of data from the table, then we can use it. 
  $typevalue         = '';
  $amntfield         = 'amount';
  $sub_prjvar        = 'subproject_id';
  $orgnid_nm         = 'organization_id';
  $group_id_nm       = "group_id"; 

  $pending_count = gettotal_pendingcount($con, $table,$field,$field2,$menuid,$sub_prjvar,$crt_empid,$historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol,$dtlsstatuscol,$tblid,$amntfield,$stageColNmHistory,$orgnid_nm, $group_id_nm);

  if ($pending_count[0] > 0) {
    $pcount = $pending_count[0];
  } else {
    $pcount = 0;
  }

  $recheck = mysqli_query($con, "SELECT id FROM single_statement_main_details x WHERE x.bank_statement_app_status = '3' AND  x.bank_statemen_approve_by='$sessionid'  ORDER BY x.`id` DESC");
  $hold    = mysqli_query($con, "SELECT id FROM single_statement_main_details x WHERE x.bank_statement_app_status = '4' AND  x.bank_statemen_approve_by='$sessionid'  ORDER BY x.`id` DESC");

  $total_pending = $pcount;
  $total_recheck = mysqli_num_rows($recheck);
  $total_hold = mysqli_num_rows($hold);
}
// } 
?>
<?php
if (in_array($lo_type, $all_menu)) {
  $tabs = [
    'all' => [
      'label' => 'ALL',
      'badge_count' => $all_total,
      'header' => '<b>All Bank Statement Validation Upload List</b>',
      'condition' => in_array($lo_type, $all_menu),
      'view_type' => 'show',
      'query_cond' => "",
      'query_fetch' => "",
      'query_append' => "",
    ],
    'all_pending' => [
      'label' => 'PENDING',
      'badge_count' => $all_pending_total,
      'header' => '<b>All Bank Statement Validation Upload List</b>',
      'condition' => in_array($lo_type, $all_menu),
      'view_type' => 'show',
      'query_cond' => " AND  x.bank_statement_app_status IN (0,2) ",
      'query_fetch' => " ",
      'query_append' => " ",
    ],
    'all_approve' => [
      'label' => 'APPROVE',
      'badge_count' => $all_approve_total,
      'header' => '<b>All Bank Statement Validation Upload List</b>',
      'condition' => in_array($lo_type, $all_menu),
      'view_type' => 'show',
      'query_cond' => " AND  x.bank_statement_app_status = '1' ",
      'query_fetch' => " ",
      'query_append' => " ",
    ],
    'all_recheck' => [
      'label' => 'RECHECK',
      'badge_count' => $all_recheck_total,
      'header' => '<b>All Bank Statement Validation Upload List</b>',
      'condition' => in_array($lo_type, $all_menu),
      'view_type' => 'show',
      'query_cond' => " AND  x.bank_statement_app_status = '3' ",
      'query_fetch' => " ",
      'query_append' => " ",
    ],
    'all_hold' => [
      'label' => 'HOLD',
      'badge_count' => $all_hold_total,
      'header' => '<b>All Bank Statement Validation Upload List</b>',
      'condition' => in_array($lo_type, $all_menu),
      'view_type' => 'show',
      'query_cond' => " AND  x.bank_statement_app_status = '4' ",
      'query_fetch' => " ",
      'query_append' => " ",
    ],
    'all_reject' => [
      'label' => 'REJECT',
      'badge_count' => $all_reject_total,
      'header' => '<b>All Bank Statement Validation Upload List</b>',
      'condition' => in_array($lo_type, $all_menu),
      'view_type' => 'show',
      'query_cond' => " AND  x.bank_statement_app_status = '6' ",
      'query_fetch' => " ",
      'query_append' => " ",
    ],
  ];
}
elseif (in_array($lo_type, $approval_menu)) {
  $tabs = [
    'pending' => [
      'label' => 'PENDING',
      'badge_count' => $total_pending,
      'header' => '<b>Pending Bank Statement Validation Upload List</b>',
      'condition' => in_array($lo_type, $approval_menu),
      'view_type' => 'show',
      'query_cond' => " AND  x.bank_statement_app_status IN ('0','2') ",
      'query_fetch' => " ",
      'query_append' => " ",
    ],
    'recheck' => [
      'label' => 'RECHECK',
      'badge_count' => $total_recheck,
      'header' => '<b>Recheck Bank Statement Validation Upload List</b>',
      'condition' => in_array($lo_type, $approval_menu),
      'view_type' => 'show',
      'query_cond' => " AND  x.bank_statement_app_status = '3' AND x.bank_statemen_approve_by='$sessionid' ",
      'query_fetch' => " ",
      'query_append' => " ",
    ],
    'hold' => [
      'label' => 'HOLD',
      'badge_count' => $total_hold,
      'header' => '<b>Hold Bank Statement Validation Upload List</b>',
      'condition' => in_array($lo_type, $approval_menu),
      'view_type' => 'show',
      'query_cond' => " AND  x.bank_statement_app_status = '4' AND x.bank_statemen_approve_by='$sessionid' ",
      'query_fetch' => " ",
      'query_append' => " ",
    ],
  ];
}
elseif (in_array($lo_type, $my_menu)) {
  $tabs = [
    'my' => [
      'label' => 'ALL',
      'badge_count' => $my_all_total,
      'header' => '<b>My Bank Statement Validation Upload List</b>',
      'condition' => in_array($lo_type, $my_menu),
      'view_type' => 'show',
      'query_cond' => " AND x.created_by='$sessionid'",
      'query_fetch' => " ",
      'query_append' => " ",
    ],
    'my_approve' => [
      'label' => 'APPROVE',
      'badge_count' => $my_approve_total,
      'header' => '<b>My Bank Statement Validation Upload List</b>',
      'condition' => in_array($lo_type, $my_menu),
      'view_type' => 'show',
      'query_cond' => " AND  x.bank_statement_app_status = '1' ",
      'query_fetch' => " ",
      'query_append' => " ",
    ],
    'my_pending' => [
      'label' => 'PENDING',
      'badge_count' => $my_pending_total,
      'header' => '<b>My Bank Statement Validation Upload List</b>',
      'condition' => in_array($lo_type, $my_menu),
      'view_type' => 'show',
      'query_cond' => " AND  x.bank_statement_app_status IN (0,2) AND x.created_by='$sessionid'",
      'query_fetch' => " ",
      'query_append' => " ",
    ],
    'my_recheck' => [
      'label' => 'RECHECK',
      'badge_count' => $my_recheck_total,
      'header' => '<b>My Bank Statement Validation Upload List</b>',
      'condition' => in_array($lo_type, $my_menu),
      'view_type' => 'show',
      'query_cond' => " AND  x.bank_statement_app_status = '3' AND x.created_by='$sessionid' ",
      'query_fetch' => " ",
      'query_append' => " ",
    ],
    'my_hold' => [
      'label' => 'HOLD',
      'badge_count' => $my_hold_total,
      'header' => '<b>My Bank Statement Validation Upload List</b>',
      'condition' => in_array($lo_type, $my_menu),
      'view_type' => 'show',
      'query_cond' => " AND x.bank_statement_app_status = '4' AND x.created_by='$sessionid'",
      'query_fetch' => " ",
      'query_append' => " ",
    ],
    'my_reject' => [
      'label' => 'REJECT',
      'badge_count' => $my_reject_total,
      'header' => '<b>My Bank Statement Validation Upload List</b>',
      'condition' => in_array($lo_type, $my_menu),
      'view_type' => 'show',
      'query_cond' => " AND x.bank_statement_app_status = '6' AND x.created_by='$sessionid' ",
      'query_fetch' => " ",
      'query_append' => " ",
    ],
  ];
}


// Get the current tab from the URL
$current_tab = isset($_GET['lo_type']) ? $_GET['lo_type'] : '';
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
            <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 px-2">
              <ul class="nav nav-tabs" id="tab">
                <?php foreach ($tabs as $key => $tab): ?>
                  <?php if ($tab['condition']): ?>
                    <li class="<?php echo ($current_tab === $key) ? 'active' : ''; ?>">
                      <?php $view_param = (isset($_GET['view']) && $_GET['view'] === 'report') ? '&view=report' : ''; ?>
                      <a href="all_bank_upload_list.php?lo_type=<?php echo $key . $view_param; ?>" aria-expanded="true">
                        <?php echo $tab['label']; ?>
                        <span class="badge"><?php echo $tab['badge_count']; ?></span>
                      </a>
                      <!-- <a href="javascript:void(0);" class="btn btn-primary btn-xs fw-bolder" data-toggle="modal" data-target="#uploadForm">
                        Bulk Import
                      </a> -->
                    </li>
                  <?php endif; ?>
                <?php endforeach; ?>
              </ul>
            </div>
            <div class=" col-lg-4 col-md-4 col-sm-12 col-xs-12 ">
              <div class="list_icon text-right mr-1">
                <input type="hidden" name="lo_type" id="lo_type" value="<?php echo $_GET['lo_type'] ?>">
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"
                  onclick="downloadFile('bank_upload_pdf.php', 'Bank_upload_pdf.pdf', {}, 'Download PDF');"><i
                    class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"
                  onclick="downloadFile('bank_upload_excel.php', 'Bank_upload_Excel.csv', {}, 'Download Excel');"><i
                    class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top"
                  title="Download Excel with all field"
                  onclick="downloadFile('bank_upload_all_excel.php', 'Bank_upload_all_Excel.csv', {}, 'Download All Excel');"><i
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
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="org" id="orgn" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--ORGANIZATION--</option>
                            <?php
                            $result = mysqli_query($con, "SELECT organisation,id FROM prj_organisation ORDER BY organisation ASC");

                            while ($fetch = mysqli_fetch_object($result)) {
                              echo '<option value="' . $fetch->organisation . '">' . $fetch->organisation . '</option>';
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
                              echo '<option value="' . $fetch->pname . '">' . $fetch->pname . '</option>';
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
                              echo '<option value="' . $fetch->spname . '">' . $fetch->spname . '</option>';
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
                      <?php if (!in_array($current_tab, ['pending', 'recheck', 'hold'])) { ?>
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
                              $sql = "SELECT DISTINCT  `amount` FROM `single_statement_details` ORDER BY amount DESC";
                              $result = mysqli_query($con, $sql);
                              while ($fetch = mysqli_fetch_object($result)) {
                                echo '<option value="' . $fetch->amount . '">' . $fetch->amount . '</option>';
                              }
                            ?>
                          </select>
                        </div>
                      </div>                  
                      <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                        <div class="num_rows mb-1">
                          <select class="form-control select2" name="unique_id" id="unique_id"
                            onChange="load_data()">
                            <option value="">---Unique ID	---</option>
                            <?php
                              $sql = "SELECT DISTINCT  `single_bank_unique_id` FROM `single_statement_details` ORDER BY single_bank_unique_id DESC";
                              $result = mysqli_query($con, $sql);
                              while ($fetch = mysqli_fetch_object($result)) {
                                echo '<option value="' . $fetch->single_bank_unique_id  . '">' . $fetch->single_bank_unique_id . '</option>';
                              }
                            ?>
                          </select>
                        </div>
                      </div>
                       <?php } ?>    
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
                      <div class="<?php echo (in_array($current_tab, ['pending', 'recheck', 'hold'])) 
                        ? 'col-lg-2 col-md-12 col-sm-6 col-xs-12' 
                        : 'col-lg-2 col-md-12 col-sm-6 col-xs-12'; ?>">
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
                            <?php if ($current_tab == 'pending' || $current_tab == 'recheck' || $current_tab == 'hold') { ?>
                              <th id="org" class="text-center sorting">Organization</th>
                              <th id="Project" class="text-center sorting">Project</th>
                              <th id="sub_p" class="text-center sorting">Sub Project</th>
                              <th id="import_status" class="text-center sorting"><?= breakWords('Import Status', 1); ?></th> 
                              <th id="bank_acc_name" class="text-center sorting"><?= breakWords('Bank Account Name', 1); ?></th>
                              <th id="upload_file" class="text-center sorting">Uploaded File</th> 
                              <th id="c_by" class="text-center sorting">Created By</th>
                              <th id="created_on" class="text-center sorting">Created On</th>
                              <th id="status" class="text-center sorting">Status</th>
                              <th id="stage" class="text-center sorting">Stage</th>
                              <th id="act" class="text-center sorting">Operations</th>
                            <?php } else { ?>
                            <th id="unique_id" class="text-center sorting">Unique ID</th>
                            <th id="utr_number" class="text-center sorting"><?= breakWords('Reference Number', 1); ?></th>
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
                                $histrytable = "single_statement_details_history";
                                $stagenocol = "stage_no";
                                 if (in_array($current_tab, $all_menu)) :
                                    echo getApprover_delay_dynamic_th($con, $histrytable, $stagenocol);
                                endif;
                            ?>
                            <!---------------rani 22-09-2026--->
                            <th id="act" class="text-center sorting">Operations</th>
                            <?php } ?>
                          </tr>
                        </thead>
                        <tbody id="all_data">
                          <?php
                          if (isset($tabs[$current_tab]) && !empty($tabs[$current_tab]['condition']) && !in_array($current_tab, ['pending', 'recheck', 'hold'])){
                              $allquery = [$current_tab => "SELECT x.*, x.id AS bank_id,de.*,de.id As details_id, o.organisation, a.fullname AS created_by_name, p.pname, sp.spname FROM single_statement_main_details x LEFT JOIN single_statement_details de ON de.parent_id = x.id LEFT JOIN prj_organisation o ON x.organization_id = o.id LEFT JOIN prj_project p ON x.project_id = p.id LEFT JOIN prj_subproject sp ON x.subproject_id = sp.id LEFT JOIN mstr_emp a ON a.id = x.created_by WHERE x.id != ''  {$tabs[$current_tab]['query_cond']}"];
                          } else {
                            $allquery  = [$current_tab => "SELECT DISTINCT x.*, x.id AS bank_id,de.bank_account_name, o.organisation, a.fullname AS created_by_name, p.pname, sp.spname FROM single_statement_main_details x LEFT JOIN single_statement_details de ON de.parent_id = x.id LEFT JOIN prj_organisation o ON x.organization_id = o.id LEFT JOIN prj_project p ON x.project_id = p.id LEFT JOIN prj_subproject sp ON x.subproject_id = sp.id LEFT JOIN mstr_emp a ON a.id = x.created_by WHERE x.id != ''   {$tabs[$current_tab]['query_cond']}"];
                          }

                          $lo_type = isset($_GET['lo_type']) ? $_GET['lo_type'] : '';
                          $res = isset($allquery[$lo_type]) ? $allquery[$lo_type] : $allquery['my_tab'];

                          ?>
                        </tbody>
                      </table>
                    </div>
                    <div id="rows_count"></div>
                    <div id="modal"></div>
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
    var page_current = 'all_bank_upload_list_' + tab;
    var currentPage = localStorage.getItem(page_current) || 0;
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

    localStorage.setItem("current", current);
    localStorage.setItem("start", start);
    //alert('fghj');
    $('#listing_tab td, #listing_tab th').show();
    $('.table_column_filter .toggles :checkbox').prop('checked', true);

    var tab = "<?= $lo_type; ?>";
    var page_current = 'all_bank_upload_list_' + tab;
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
    let bulkVal       = import_status === "Yes" ? 2 : import_status === "No" ? 1 : '';
    var created_by    = $('#created_by').val();
    var status        = $('#status').val();
    var unique_id     = $('#unique_id').val();
    var search_input_all     = $('#search_input_all').val().trim();
     //alert("Selected payee_id: " + payee_id);

    <?php if (!in_array($current_tab, ['pending', 'recheck', 'hold'])) { ?>
      if (utr_num != '') query += " AND de.utr_number = '" + utr_num + "' ";
      if (tran_date != '') query += " AND de.transaction_date = '" + tran_date + "' ";
      if (from_acc_num != '') query += " AND de.account_number = '" + from_acc_num + "' ";
      if (to_acc_num != '') query += " AND de.to_account_number = '" + to_acc_num + "' ";
      if (amount_type !== '') query += " AND de.amount_type = '" + amount_type + "' ";
      if (amount !== '') query += " AND de.amount = '" + amount + "' ";
      if (unique_id != '') query += " AND de.single_bank_unique_id = '" + unique_id + "' ";     
     <?php } ?>

    // ---------------- Filters ----------------
    if (fromDate != '' && toDate != '') query += " AND DATE(x.created_on) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
    if (orgn != '') query += " AND o.organisation = '" + orgn + "' ";     
    if (bank_acc_name != '') query += " AND TRIM(LOWER(de.bank_account_name)) = TRIM(LOWER('" + bank_acc_name + "')) ";
    if (bulkVal !== '') query += " AND x.bulk_import = '" + bulkVal + "'";    
    if (project != '') query += " AND p.pname = '" + project + "' ";
    if (subproject != '') query += " AND sp.spname = '" + subproject + "' ";
    if (created_by != '') query += " AND x.created_by  = '" + created_by + "' ";
    if (status != '') query += " AND x.bank_statement_app_status = '" + status + "' ";
    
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
              ? "(x.created_on = '" + search_input_all1 + "' OR de.transaction_date = '" + search_input_all1 + "')"
              : "(DATE(x.created_on) = '" + search_input_all1 + "' OR DATE(de.transaction_date) = '" + search_input_all1 + "')"
          );
          is_date = true;
          break;
        }
      }

      if (!is_date) {
        query += " AND (" +
          "LOWER(o.organisation) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(p.pname) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(sp.spname) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(a.fullname) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(de.bank_account_name) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(de.utr_number) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(de.account_number) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(de.to_account_number) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(de.amount_type) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(de.amount) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(de.single_bank_unique_id) LIKE LOWER('%" + search_input_all + "%') " +
          "OR (x.bulk_import = 1 AND LOWER('" + search_input_all + "') = 'no') " +
          "OR (x.bulk_import = 2 AND LOWER('" + search_input_all + "') = 'yes') " +
          "OR LOWER(x.bank_statement_app_status) LIKE LOWER('%" + search_input_all + "%')" +         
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
      query += " ORDER BY x.created_by";
    }
    if (field === 'created_on') {
      query += " ORDER BY x.created_on";
    }

    if (field === 'import_status') {
      query += " ORDER BY x.bulk_import ";
    }
    if (field === 'unique_id') {
      query += " ORDER BY de.single_bank_unique_id ";
    }
    
    if (field == 'id' || field == 'act' || field == 'status' || field == 'stage' || field == 'upload_file') {
      query += " ORDER BY x.`id`";
    }
  var url = (pg_type == 'pending' || pg_type == 'recheck' || pg_type == 'hold') ? "pending_pagintion.php": "all_pagination.php";    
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
  var lo_type = "<?php echo isset($_GET['lo_type']) ? $_GET['lo_type'] : 'all'; ?>";

  // Optionally, map lo_type to a tab or endpoint if needed
  var fnf_tab = (lo_type === 'all') ? 'all' :
    (lo_type === 'all_pending') ? 'all_pending' :
    (lo_type === 'all_approve') ? 'all_approve' :
    (lo_type === 'all_recheck') ? 'all_recheck' :
    (lo_type === 'all_hold') ? 'all_hold' :
    (lo_type === 'all_reject') ? 'all_reject' :
    (lo_type === 'pending') ? 'pending' :
    (lo_type === 'recheck') ? 'recheck' :
    (lo_type === 'hold') ? 'hold' :
    (lo_type === 'report_all') ? 'report_all' :
    (lo_type === 'report_approve') ? 'report_approve' :
    (lo_type === 'report_pending') ? 'report_pending' :
    (lo_type === 'report_recheck') ? 'report_recheck' :
    (lo_type === 'report_hold') ? 'report_hold' :
    (lo_type === 'report_reject') ? 'report_reject' :
    (lo_type === '') ? 'all' :
    'other';

  // Set module_dtls based on the tab
  if (fnf_tab == 'all') {
    module_dtls = "finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=all";
  } else if (fnf_tab == 'all_pending') {
    module_dtls = "finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=all_pending";
  } else if (fnf_tab == 'all_approve') {
    module_dtls = "finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=all_approve";
  } else if (fnf_tab == 'all_recheck') {
    module_dtls = "finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=all_recheck";
  } else if (fnf_tab == 'all_hold') {
    module_dtls = "finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=all_hold";
  } else if (fnf_tab == 'all_reject') {
    module_dtls = "finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=all_reject";
  } else if (fnf_tab == 'pending') {
    module_dtls = "finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=pending";
  } else if (fnf_tab == 'recheck') {
    module_dtls = "finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=recheck";
  } else if (fnf_tab == 'hold') {
    module_dtls = "finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=hold";
  } else if (fnf_tab == 'my_all') {
    module_dtls = "finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=my";
  } else if (fnf_tab == 'my_approve') {
    module_dtls = "finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=my_approve";
  } else if (fnf_tab == 'my_pending') {
    module_dtls = "finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=my_pending";
  } else if (fnf_tab == 'my_recheck') {
    module_dtls = "finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=my_recheck";
  } else if (fnf_tab == 'my_hold') {
    module_dtls = "finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=my_hold";
  } else if (fnf_tab == 'my_reject') {
    module_dtls = "finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=my_reject";
  }


  var module          = "Finance";
   var sub_module     = "Payment";
  var sub_sub_module  = "Bank Statement Validation Upload";
  var sub_sub_module2 = "";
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
  function openbankmodal() {
  $('#bankformModal').modal({
    backdrop: 'static', 
    keyboard: false     
  });
}
</script>




