<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
require_once('../../new_header.php');
include_once "../../erp_reports/all_activity/function.php";


//FOR COUNTING.....
$sessionid = $_SESSION['ERP_SESS_ID'];
$lo_type = isset($_GET['lo_type']) ? $_GET['lo_type'] : 'my_manual';

$my_menu       = ['my', 'my_approve','my_recheck','my_hold','my_reject','my_pending'];
$approval_menu = ['pending', 'recheck', 'hold'];
$all_menu      = ['all', 'all_approve', 'all_pending', 'all_recheck', 'all_hold', 'all_reject'];


// This is for All menu counting 
if (in_array($lo_type, $my_menu)) {
  $my_all  = mysqli_query($con, "SELECT * FROM fin_patty_cash WHERE created_by='$sessionid' ORDER BY `id` DESC");
  $my_pending = mysqli_query($con, "SELECT x.patty_appr_status FROM fin_patty_cash x WHERE x.patty_appr_status IN (0,2) AND x.created_by='$sessionid' ORDER BY `id` DESC");
  $my_recheck = mysqli_query($con, "SELECT x.patty_appr_status FROM fin_patty_cash x WHERE x.patty_appr_status = '3' AND x.created_by='$sessionid' ORDER BY `id` DESC");
  $my_hold    = mysqli_query($con, "SELECT x.patty_appr_status FROM fin_patty_cash x WHERE x.patty_appr_status = '4' AND x.created_by='$sessionid' ORDER BY `id` DESC");
  $my_reject  = mysqli_query($con, "SELECT x.patty_appr_status FROM fin_patty_cash x WHERE x.patty_appr_status = '6' AND x.edit_version = 0 AND x.created_by='$sessionid' ORDER BY `id` DESC");
  $my_approve = mysqli_query($con, "SELECT x.patty_appr_status FROM fin_patty_cash x WHERE x.created_by = '$sessionid' AND (x.patty_appr_status = '1' OR (x.patty_appr_status = '6' AND x.edit_version > 0)) ORDER BY x.id DESC;
");
  
  $my_all_total     = mysqli_num_rows($my_all);
  $my_pending_total = mysqli_num_rows($my_pending);
  $my_recheck_total = mysqli_num_rows($my_recheck);
  $my_hold_total    = mysqli_num_rows($my_hold);
  $my_reject_total  = mysqli_num_rows($my_reject);
  $my_approve_total = mysqli_num_rows($my_approve);
  
}
if (in_array($lo_type, $all_menu)) {
  $all         = mysqli_query($con, "SELECT * FROM fin_patty_cash  ORDER BY `id` DESC");
  $all_approve = mysqli_query($con, "SELECT x.patty_appr_status FROM fin_patty_cash x WHERE (x.patty_appr_status = '1' OR (x.patty_appr_status = '6' AND x.edit_version > 0)) ORDER BY x.id DESC");
  $all_pending = mysqli_query($con, "SELECT x.patty_appr_status FROM fin_patty_cash x WHERE x.patty_appr_status IN (0,2) ORDER BY x.id DESC");
  $all_recheck = mysqli_query($con, "SELECT x.patty_appr_status FROM fin_patty_cash x WHERE x.patty_appr_status = '3' ORDER BY x.id DESC");
  $all_hold    = mysqli_query($con, "SELECT x.patty_appr_status FROM fin_patty_cash x WHERE x.patty_appr_status = '4' ORDER BY x.id DESC");
  $all_reject  = mysqli_query($con, "SELECT x.patty_appr_status FROM fin_patty_cash x WHERE x.patty_appr_status = '6' AND x.edit_version = 0 ORDER BY x.id DESC");
  
  $all_total         = mysqli_num_rows($all);
  $all_pending_total = mysqli_num_rows($all_pending);
  $all_recheck_total = mysqli_num_rows($all_recheck);
  $all_hold_total    = mysqli_num_rows($all_hold);
  $all_reject_total  = mysqli_num_rows($all_reject);
  $all_approve_total = mysqli_num_rows($all_approve);
}

// This is for Approval menu counting 
if (in_array($lo_type, $approval_menu)) {

  $url               = "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=pending";
  $menuid            = getMenuById($con, $url);
  $table             = 'fin_patty_cash'; //- main table name
  $tblid             = 'id'; //- main table id Column
  $field             = 'patty_appr_status'; //- main table approval status 
  $field2            = 'patty_stage_no'; //- main table stage no 
  $crt_empid         = "created_by"; //- main table created by 
  $historytable      = "fin_patty_cash_approval"; //- history table 
  $dtlsrefidcol      = "patty_id"; //- history table parent id
  $dtlsapprovercol   = "act_prsn"; //- history table approval id
  $dtlsstatuscol     = "appr_status"; //- history table aproval status
  $stageColNmHistory = "stage_no"; //- history table stage no
  $typefield         = ''; //- If we retrieve any type of data from the table, then we can use it. 
  $typevalue         = '';
  $amntfield         = 'maxtransit_limit';
  $sub_prjvar        = 'subprj_id';
  $orgnid_nm         = 'org_id';
  $group_id_nm       = "group_id";

  $pending_count = gettotal_pendingcount($con, $table,$field,$field2,$menuid,$sub_prjvar,$crt_empid,$historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol,$dtlsstatuscol,$tblid,$amntfield,$stageColNmHistory,$orgnid_nm, $group_id_nm);

  if ($pending_count[0] > 0) {
    $pcount = $pending_count[0];
  } else {
    $pcount = 0;
  }

  $recheck = mysqli_query($con, "SELECT x.patty_appr_status FROM fin_patty_cash x WHERE x.patty_appr_status = '3' AND  x.patty_approve_by='$sessionid'  ORDER BY x.`id` DESC");
  $hold    = mysqli_query($con, "SELECT x.patty_appr_status FROM fin_patty_cash x WHERE x.patty_appr_status = '4' AND  x.patty_approve_by='$sessionid'  ORDER BY x.`id` DESC");

  $total_pending = $pcount;
  $total_recheck = mysqli_num_rows($recheck);
  $total_hold = mysqli_num_rows($hold);
}

// } 
?>
<?php

$tabs = [
  'all' => [
    'label' => 'ALL',
    'badge_count' => $all_total,
    'header' => '<b>All Petty Cash Account List</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => "",
    'query_fetch' => "",
    'query_append' => "",
  ],
  'all_pending' => [
    'label' => 'PENDING',
    'badge_count' => $all_pending_total,
    'header' => '<b>All Petty Cash Account List</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => " AND  x.patty_appr_status IN (0,2) ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'all_approve' => [
    'label' => 'APPROVE',
    'badge_count' => $all_approve_total,
    'header' => '<b>All Petty Cash Account List</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => "AND  x.patty_appr_status = '1' ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'all_recheck' => [
    'label' => 'RECHECK',
    'badge_count' => $all_recheck_total,
    'header' => '<b>All Petty Cash Account List</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => "AND  x.patty_appr_status = '3' ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'all_hold' => [
    'label' => 'HOLD',
    'badge_count' => $all_hold_total,
    'header' => '<b>All Petty Cash Account List</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => "AND  x.patty_appr_status = '4' ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'all_reject' => [
    'label' => 'REJECT',
    'badge_count' => $all_reject_total,
    'header' => '<b>All Petty Cash Account List</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => "AND  x.patty_appr_status = '6' AND x.edit_version = 0 ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'my' => [
    'label' => 'All',
    'badge_count' => $my_all_total,
    'header' => '<b>My Petty Cash Account List</b>',
    'condition' => in_array($lo_type, $my_menu),
    'view_type' => 'show',
    'query_cond' => "AND x.created_by='$sessionid'", 
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'my_approve' => [
    'label' => 'APPROVE',
    'badge_count' => $my_approve_total,
    'header' => '<b>My Petty Cash Account List</b>',
    'condition' => in_array($lo_type, $my_menu),
    'view_type' => 'show',
    'query_cond' => " AND  x.patty_appr_status = '1' AND x.created_by='$sessionid'",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'my_pending' => [
    'label' => 'PENDING',
    'badge_count' => $my_pending_total,
    'header' => '<b>My Petty Cash Account List</b>',
    'condition' => in_array($lo_type, $my_menu),
    'view_type' => 'show',
    'query_cond' => " AND  x.patty_appr_status IN (0,2) AND x.created_by='$sessionid'",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'my_recheck' => [
    'label' => 'RECHECK',
    'badge_count' => $my_recheck_total,
    'header' => '<b>Manual Match Bank Statement Report List</b>',
    'condition' => in_array($lo_type, $my_menu),
    'view_type' => 'show',
    'query_cond' => " AND  x.patty_appr_status = '3' AND x.created_by='$sessionid' ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'my_hold' => [
    'label' => 'HOLD',
    'badge_count' => $my_hold_total,
    'header' => '<b>My Petty Cash Account List</b>',
    'condition' => in_array($lo_type, $my_menu),
    'view_type' => 'show',
    'query_cond' => " AND x.patty_appr_status = '4' AND x.created_by='$sessionid'",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'my_reject' => [
    'label' => 'REJECT',
    'badge_count' => $my_reject_total,
    'header' => '<b>My Petty Cash Account List</b>',
    'condition' => in_array($lo_type, $my_menu),
    'view_type' => 'show',
    'query_cond' => " AND x.patty_appr_status = '6' AND x.edit_version = 0 AND x.created_by='$sessionid' ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'pending' => [
    'label' => 'PENDING',
    'badge_count' => $total_pending,
    'header' => '<b>Pending Petty Cash Account List</b>',
    'condition' => in_array($lo_type, $approval_menu),
    'view_type' => 'show',
    'query_cond' => "AND x.patty_appr_status IN ('0','2') ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'recheck' => [
    'label' => 'RECHECK',
    'badge_count' => $total_recheck,
    'header' => '<b>Recheck Petty Cash Account List</b>',
    'condition' => in_array($lo_type, $approval_menu),
    'view_type' => 'show',
    'query_cond' => " AND  x.patty_appr_status = '3' AND x.patty_approve_by='$sessionid' ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'hold' => [
    'label' => 'HOLD',
    'badge_count' => $total_hold,
    'header' => '<b>Hold Petty Cash Account List</b>',
    'condition' => in_array($lo_type, $approval_menu),
    'view_type' => 'show',
    'query_cond' => " AND  x.patty_appr_status = '4' AND x.patty_approve_by='$sessionid' ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
];

function getActiveEmployeeselectOption($con, $selected_id = '')
{
    $query = "SELECT x.position, x.employee_id, y.id, y.fullname AS name, d.dept_name, y.status
              FROM hr_employee_service_register x
              JOIN mstr_emp y ON x.emp_name = y.id
              JOIN hr_department d ON x.department_id = d.id
              WHERE x.ref_id = 0 AND y.status = '1'
              UNION
              SELECT x.position, x.employee_id, y.id, y.fullname AS name, d.dept_name, y.status
              FROM hr_employee_service_register x
              JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id
              JOIN hr_department d ON x.department_id = d.id
              WHERE x.ref_id <> 0 AND y.status = '1'
              ORDER BY id ASC";

    $sql = mysqli_query($con, $query);
    $options = '';

    while ($data = mysqli_fetch_object($sql)) {
        if ($data->id == '0') {
            $details = "Other";
        } else {
            $details = $data->name;
            if (!empty($data->dept_name) && !empty($data->position)) {
                $details .= " ({$data->dept_name}, {$data->position}, {$data->employee_id})";
            }
        }

        $selected = ($data->id == $selected_id) ? 'selected' : '';
        $options .= '<option value="' . $data->id . '" ' . $selected . '>' . $details . '</option>';
    }

    return $options;
}


// Get the current tab from the URL
$current_tab = isset($_GET['lo_type']) ? $_GET['lo_type'] : '';
?>

<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
<?php if (isset($tabs[$current_tab]) && $tabs[$current_tab]['condition']): ?>
  <title><?php echo strip_tags($tabs[$current_tab]['header']) ?></title>
<?php endif; ?>
<link rel="stylesheet" type="text/css" href="../payment/single_bank_upload/list.css">
<style>
  .swal-bold-text {
    font-weight: bold;
    font-size: 16px;
    color: #333;
}

.swal-title-red {
    font-weight: bold;
    font-size: 18px;
    color: red;
}
</style>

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
                      <a href="all_patty_request_list.php?lo_type=<?php echo $key . $view_param; ?>" aria-expanded="true">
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
                  onclick="downloadFile('patty_pdf.php', 'Patty_Cash_Account_pdf.pdf', {}, 'Download PDF');"><i
                    class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"
                  onclick="downloadFile('patty_excel.php', 'Patty_Cash_Account_Excel.csv', {}, 'Download Excel');"><i
                    class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top"
                  title="Download Excel with all field"
                  onclick="downloadFile('patty_allexcel.php', 'Patty_Cash_Account_all_Excel.csv', {}, 'Download All Excel');"><i
                    class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                <?php
                $allowed_tabs = ['my', 'my_approve', 'my_pending', 'my_recheck', 'my_hold', 'my_reject'];
                if (in_array($current_tab, $allowed_tabs)) { ?>
                <a href="patty_request_form.php" class="btn btn-primary btn-xs fw-bolder" id="add_audit">Add Petty Request</a>               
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
                          <select name="acc_number" id="acc_number" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--Account Number--</option>
                            <?php
                            $prQuery = "SELECT DISTINCT  accntnum FROM fin_bankaccount ORDER BY accntnum ASC";
                            $result = mysqli_query($con, $prQuery);
                            while ($fetch = mysqli_fetch_object($result)) {
                                echo '<option value="' . $fetch->accntnum  . '">' . $fetch->accntnum  . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="acc_name" id="acc_name" class="form-control select2" onchange="load_data('',0)">
                            <option value="">-- Account Name--</option>
                             <?php
                                $gtbacc = mysqli_query($con, "SELECT DISTINCT accnm FROM fin_bankaccount  WHERE accnm IS NOT NULL AND accnm != '' ORDER BY accnm ASC");
                                while ($fthbacc = mysqli_fetch_object($gtbacc)) {
                                  echo "<option value='" . $fthbacc->accnm . "'>" . htmlspecialchars($fthbacc->accnm) . "</option>";
                                }
                              ?>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="bank_branch" id="bank_branch" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--Bank & Branch--</option>
                            <?php
                              $result = mysqli_query($con, "SELECT DISTINCT bank_branch FROM fin_patty_cash WHERE bank_branch IS NOT NULL AND bank_branch != '' ORDER BY bank_branch ASC");
                            while ($fetch = mysqli_fetch_object($result)) {
                              echo '<option value="' . $fetch->bank_branch . '">' . $fetch->bank_branch . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>  
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="unique_id" id="unique_id" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--Unique Id--</option>
                            <?php
                            $result = mysqli_query($con, "SELECT * FROM `fin_patty_cash`ORDER BY `fin_patty_cash`.`unique_id` ASC");

                            while ($fetch = mysqli_fetch_object($result)) {
                              echo '<option value="' . $fetch->unique_id . '">' . $fetch->unique_id . '</option>';
                            }
                            ?>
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
                      <!-- <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="project" id="project" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--PROJECT--</option>
                            <?php
                            // $result = mysqli_query($con, "SELECT pname,id FROM prj_project ORDER BY pname ASC");

                            // while ($fetch = mysqli_fetch_object($result)) {
                            //   echo '<option value="' . $fetch->id . '">' . $fetch->pname . '</option>';
                            // }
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
                            // $result = mysqli_query($con, "SELECT spname,id FROM prj_subproject ORDER BY spname ASC");

                            // while ($fetch = mysqli_fetch_object($result)) {
                            //   echo '<option value="' . $fetch->id . '">' . $fetch->spname . '</option>';
                            // }
                            ?>
                          </select>
                        </div>
                      </div> -->

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                            <select name="acc_type" id="acc_type" class="form-control select2" onchange="load_data('',0)">
                              <option value="">--Account Type--</option>
                              <option value="1">Bank</option>
                              <option value="2">Working Capital</option>
                            </select>
                        </div>
                      </div>
                      
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="max_limit" id="max_limit" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--Max Transaction Limit--</option>
                            <?php
                            $result = mysqli_query($con, "SELECT id,maxtransit_limit FROM fin_patty_cash ORDER BY maxtransit_limit ASC");

                            while ($fetch = mysqli_fetch_object($result)) {
                              echo '<option value="' . $fetch->maxtransit_limit . '">' . $fetch->maxtransit_limit . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                        <div class="num_rows mb-1">
                          <select class="form-control select2" name="acc_oper_id" id="acc_oper_id" onChange="load_data()">
                            <option value="">--HOCP Name--</option>
                            <?php echo getActiveEmployeeselectOption($con); ?>
                         
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="act_status" id="act_status" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--Status--</option>
                            <option value="1">Active</option>
                            <option value="0">Deactive</option>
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
                      <div class="col-lg-6 col-md-2 col-sm-3 col-xs-6">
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
                            <th id="unique_id" class="text-center sorting">Unique Id</th>
                            <th id="acc_num" class="text-center sorting">Account Number</th>
                            <th id="acc_name" class="text-center sorting">Account Name</th>
                            <th id="bank_branch" class="text-center sorting">Bank & Branch</th>
                            <th id="org" class="text-center sorting">Organisation</th>
                            <!-- <th id="Project" class="text-center sorting">Project</th>
                            <th id="sub_p" class="text-center sorting">Sub Project</th> -->
                            <th id="acc_type" class="text-center sorting">Account Type</th> 
                            <th id="max_limit" class="text-center sorting">Max Transaction Limit</th>   
                            <th id="acc_oper" class="text-center sorting">HOCP Name</th> 
                            <th id="accop" class="text-center sorting">Account Operator Name</th>                            
                            <th id="c_by" class="text-center sorting">Created By</th>
                            <th id="created_on" class="text-center sorting">Created On</th>
                            <th id="status" class="text-center sorting">Approval Status</th>
                            <th id="stage" class="text-center sorting">Pending With</th>
                            <th id="act_status" class="text-center sorting">Status</th>
                            <th id="act" class="text-center sorting">Operations</th>
                           
                          </tr>
                        </thead>
                        <tbody id="all_data">
                          <?php
                          if (isset($tabs[$current_tab]) && !empty($tabs[$current_tab]['condition'])){
                            $allquery = [$current_tab => "SELECT x.*, x.id AS patty_id, o.organisation, p.pname, sp.spname, emp.fullname AS createdby_name, oper.fullname AS opertor_name , opernm.fullname  FROM fin_patty_cash x LEFT JOIN prj_organisation o ON x.org_id = o.id LEFT JOIN prj_project p ON x.prj_id = p.id LEFT JOIN prj_subproject sp ON x.subprj_id = sp.id LEFT JOIN mstr_emp emp ON emp.id = x.created_by LEFT JOIN mstr_emp oper ON oper.id = x.acc_operator_name LEFT JOIN mstr_emp opernm ON opernm.id = x.oper_nm WHERE x.id != '' {$tabs[$current_tab]['query_cond']}"];
                          }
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
<?php require_once('../../new_footer.php'); ?>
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

    var query         = "<?php echo $res; ?>";
    var pg_type       = $('#lo_type').val();
    var fromDate      = $("#from_date").val() || '';
    var toDate        = $("#to_date").val() || '';  
    var orgn          = $('#orgn').val();
    var acc_name      = $('#acc_name').val();
    //var project       = $('#project').val();
    //var subproject    = $('#subproject').val();
    var bank_branch   = $('#bank_branch').val();
    var acc_oper_id   = $('#acc_oper_id').val();
    let acc_number    = $('#acc_number').val(); 
    let acc_type      = $('#acc_type').val(); 
    var created_by    = $('#created_by').val();
    var status        = $('#status').val();
    var unique_id     = $('#unique_id').val();
    var max_limit     = $('#max_limit').val();
    var act_status    = $('#act_status').val();
    var search_input_all     = $('#search_input_all').val().trim();
     //alert("Selected payee_id: " + payee_id);

    // ---------------- Filters ----------------
    if (fromDate != '' && toDate != '') query += " AND DATE(x.created_on) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
    if (unique_id != '') query += " AND x.unique_id = '" + unique_id + "' ";
    if (orgn != '') query += " AND x.org_id = '" + orgn + "' ";
    //if (project != '') query += " AND x.prj_id = '" + project + "' ";
    //if (subproject != '') query += " AND x.subprj_id = '" + subproject + "' ";
    if (acc_name != '') query += " AND TRIM(LOWER(x.acc_name)) = TRIM(LOWER('" + acc_name + "')) ";
    if (bank_branch !== '') query += " AND x.bank_branch = '" + bank_branch + "' ";
    if (acc_oper_id !== '') query += " AND x.acc_operator_name = '" + acc_oper_id + "' ";
    if (created_by != '') query += " AND x.created_by  = '" + created_by + "' ";
    if (status != '') query += " AND x.patty_appr_status = '" + status + "' ";
    if (acc_number  != '') query += " AND x.acc_number  = '" + acc_number  + "' ";
    if (acc_type != '') query += "AND x.acc_type = '" + acc_type + "' ";
    if (max_limit != '') query += "AND x.maxtransit_limit = '" + max_limit + "' ";
    if (act_status != '') query += "AND x.active_status  = '" + act_status + "' ";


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
              ? "(x.created_on = '" + search_input_all1 + "')"
              : "(DATE(x.created_on) = '" + search_input_all1 + "')"
          );
          is_date = true;
          break;
        }
      }


      if (!is_date) {
         query += " AND (" +
          "LOWER(o.organisation) LIKE LOWER('%" + search_input_all + "%') " +         
          "OR LOWER(x.acc_name) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(x.bank_branch) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(x.acc_number) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(CASE " +                                   
            "     WHEN x.acc_type = 1 THEN 'bank' " +
            "     WHEN x.acc_type = 2 THEN 'working capital' " +
            "     ELSE 'na' " +
            "   END) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(oper.fullname) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(emp.fullname) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(x.unique_id) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(x.maxtransit_limit) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(CASE " +
            "     WHEN x.active_status = 1 THEN 'active' " +
            "     ELSE 'Deactive' " +
            "   END) LIKE LOWER('%" + search_input_all + "%') " +
        ")";
      }
    }
    //console.log("Final Query: " + query);
  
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
    //console.log("Final Query: " + query);
    if (field === 'Project') {
      query += " ORDER BY p.pname";
    }
    if (field === 'sub_p') {
      query += " ORDER BY sp.spname";
    }
    if (field === 'acc_name') {
      query += " ORDER BY x.acc_name";
    }
    if (field === 'acc_type') {
      query += " ORDER BY x.acc_type";
    }
    if (field === 'bank_branch') {
      query += " ORDER BY x.bank_branch";
    }
    if (field === 'acc_num') {
      query += " ORDER BY x.acc_number";
    } 
    if (field === 'acc_oper') {
      query += " ORDER BY oper.fullname";
    }
    if (field === 'accop') {
      query += " ORDER BY opernm.fullname";
    }
    if (field === 'c_by') {
      query += " ORDER BY emp.fullname";
    }
    if (field === 'created_on') {
      query += " ORDER BY x.created_on";
    }
    if (field === 'unique_id') {
      query += " ORDER BY x.unique_id";
    }
    if (field === 'max_limit') {
      query += " ORDER BY x.maxtransit_limit";
    }
    if (field === 'act_status') {
      query += " ORDER BY x.active_status";
    }
    
    if (field == 'id' || field == 'act' || field == 'status' || field == 'stage') {
      query += " ORDER BY x.`id`";
    }
    var url = (pg_type == 'pending' || pg_type == 'recheck' || pg_type == 'hold') ? "pending_pagination.php": "all_pagination.php";    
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
        //alert(data);
        var obj = jQuery.parseJSON(data);
        $('#all_data').html(obj['tbl']);
        $('#modal').html(obj['tbl1']);
        $('#rows_count').html(obj['pgHtml']);

        // Convert count to number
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
    load_data();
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
  var fnf_tab = (lo_type === 'my') ? 'my' :
    (lo_type === 'my_approve') ? 'my_approve' :
    (lo_type === 'my_pending') ? 'my_pending' :
    (lo_type === 'my_recheck') ? 'my_recheck' :
    (lo_type === 'my_hold') ? 'my_hold' :
    (lo_type === 'my_reject') ? 'my_reject' :
    (lo_type === 'all') ? 'all' :
    (lo_type === 'all_pending') ? 'all_pending' :
    (lo_type === 'all_approve') ? 'all_approve' :
    (lo_type === 'all_recheck') ? 'all_recheck' :
    (lo_type === 'all_hold') ? 'all_hold' :
    (lo_type === 'all_reject') ? 'all_reject' :
    (lo_type === 'pending') ? 'pending' :
    (lo_type === 'recheck') ? 'recheck' :
    (lo_type === 'hold') ? 'hold' :
    (lo_type === '') ? 'all' :
    'other';

  // Set module_dtls based on the tab
  if (fnf_tab == 'my') {
    module_dtls = "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=my";
  } else if (fnf_tab == 'my_approve') {
    module_dtls = "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=my_approve";
  } else if (fnf_tab == 'my_pending') {
    module_dtls = "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=my_pending";
  } else if (fnf_tab == 'my_recheck') {
    module_dtls = "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=my_recheck";
  } else if (fnf_tab == 'my_hold') {
    module_dtls = "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=my_hold";
  } else if (fnf_tab == 'my_reject') {
    module_dtls = "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=my_reject";
  } else if (fnf_tab == 'all') {
    module_dtls = "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=all";
  } else if (fnf_tab == 'all_pending') {
    module_dtls = "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=all_pending";
  } else if (fnf_tab == 'all_recheck') {
    module_dtls = "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=all_recheck";
  } else if (fnf_tab == 'all_hold') {
    module_dtls = "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=all_hold";
  } else if (fnf_tab == 'all_approve') {
    module_dtls = "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=all_approve";
  } else if (fnf_tab == 'all_reject') {
    module_dtls = "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=all_reject";
  } else if (fnf_tab == 'pending') {
    module_dtls = "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=pending";
  } else if (fnf_tab == 'recheck') {
    module_dtls = "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=recheck";
  } else if (fnf_tab == 'hold') {
    module_dtls = "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=hold";
  }



  var module          = "Finance";
  var sub_module      = "Pettycash Account Mapping";
  var sub_sub_module  = " ";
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
    xhr.open('POST', "<?php echo SITE_URL; ?>/basic/finance/patty_acc_mapping/" + endpoint, true);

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

<script>
$(document).on('click', '.status-toggle-btn', function () {
    var id = $(this).data('id');
    var newStatus = $(this).data('status');

    var isActivate = newStatus == 1;
    var msg = isActivate ? 'activate' : 'Deactivate';

    Swal.fire({
        title: 'Are you sure?',
        html: 'Do you want to <b>' + msg + '</b> this record?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: isActivate ? '#28a745' : '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, ' + msg,
        cancelButtonText: 'Cancel',
        customClass: {
            title: 'swal-title-red',
            htmlContainer: 'swal-bold-text'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'patty_status_update.php',
                type: 'POST',
                data: { id: id, status: newStatus },
                success: function (res) {
                    Swal.fire({
                        title: 'Success!',
                        text: 'Record has been ' + (isActivate ? 'activated' : 'Deactivated') + '.',
                        icon: 'success',
                        customClass: {
                            title: 'swal-title-red',
                            htmlContainer: 'swal-bold-text'
                        }
                    });
                    load_data(); // refresh list
                }
            });
        }
    });
});
</script>

