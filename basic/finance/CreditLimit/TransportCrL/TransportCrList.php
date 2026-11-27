<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
require_once('../../../new_header.php');
include_once "../../../erp_reports/all_activity/function.php";

//FOR COUNTING.....
$sessionid = $_SESSION['ERP_SESS_ID'];

$page_type = isset($_GET['page_type']) ? $_GET['page_type'] : 'all';

$my_menu       = ['mylist', 'my_approve','my_recheck','my_hold','my_reject','my_pending'];
$approval_menu = ['pending', 'recheck', 'hold'];
$all_menu      = ['all', 'all_approve', 'all_pending', 'all_recheck', 'all_hold', 'all_reject'];


// This is for All menu counting 
if (in_array($page_type, $my_menu)) {
    
  $my_all  = mysqli_query($con, "SELECT * FROM fin_transport_credit_lmt WHERE created_by='$sessionid' ORDER BY `id` DESC");
  $my_pending = mysqli_query($con, "SELECT x.approve_status FROM fin_transport_credit_lmt x WHERE x.approve_status IN (0,2) AND x.created_by='$sessionid' ORDER BY `id` DESC");
  $my_recheck = mysqli_query($con, "SELECT x.approve_status FROM fin_transport_credit_lmt x WHERE x.approve_status = '3' AND x.created_by='$sessionid' ORDER BY `id` DESC");
  $my_hold    = mysqli_query($con, "SELECT x.approve_status FROM fin_transport_credit_lmt x WHERE x.approve_status = '4' AND x.created_by='$sessionid' ORDER BY `id` DESC");
  $my_reject  = mysqli_query($con, "SELECT x.approve_status FROM fin_transport_credit_lmt x WHERE x.approve_status = '6' AND x.created_by='$sessionid' ORDER BY `id` DESC");
  $my_approve = mysqli_query($con, "SELECT x.approve_status FROM fin_transport_credit_lmt x WHERE x.approve_status = '1' AND x.created_by='$sessionid' ORDER BY `id` DESC");
  
  $my_all_total     = mysqli_num_rows($my_all);
  $my_pending_total = mysqli_num_rows($my_pending);
  $my_recheck_total = mysqli_num_rows($my_recheck);
  $my_hold_total    = mysqli_num_rows($my_hold);
  $my_reject_total  = mysqli_num_rows($my_reject);
  $my_approve_total = mysqli_num_rows($my_approve);
  //echo "hi";
}

if (in_array($page_type, $all_menu)) {
  $all         = mysqli_query($con, "SELECT * FROM fin_transport_credit_lmt  ORDER BY `id` DESC");
  $all_approve = mysqli_query($con, "SELECT x.approve_status FROM fin_transport_credit_lmt x WHERE x.approve_status = '1'");
  $all_pending = mysqli_query($con, "SELECT x.approve_status FROM fin_transport_credit_lmt x WHERE x.approve_status IN (0,2)");
  $all_recheck = mysqli_query($con, "SELECT x.approve_status FROM fin_transport_credit_lmt x WHERE x.approve_status = '3'");
  $all_hold    = mysqli_query($con, "SELECT x.approve_status FROM fin_transport_credit_lmt x WHERE x.approve_status = '4'");
  $all_reject  = mysqli_query($con, "SELECT x.approve_status FROM fin_transport_credit_lmt x WHERE x.approve_status = '6'");
  
  $all_total         = mysqli_num_rows($all);
  $all_pending_total = mysqli_num_rows($all_pending);
  $all_recheck_total = mysqli_num_rows($all_recheck);
  $all_hold_total    = mysqli_num_rows($all_hold);
  $all_reject_total  = mysqli_num_rows($all_reject);
  $all_approve_total = mysqli_num_rows($all_approve);
}

// This is for Approval menu counting 
if (in_array($page_type, $approval_menu)) {

  $url               = "finance/CreditLimit/TransportCrL/TransportCrList.php?page_type=pending";
  $menuid            = getMenuById($con, $url);
  $table             = 'fin_transport_credit_lmt'; //- main table name
  $tblid             = 'id'; //- main table id Column
  $field             = 'approve_status'; //- main table approval status 
  $field2            = 'stage_no'; //- main table stage no 
  $crt_empid         = "created_by"; //- main table created by 
  $historytable      = "fin_transport_credit_lmt_histry"; //- history table 
  $dtlsrefidcol      = "trnsprt_crdt_lmt_id"; //- history table parent id
  $dtlsapprovercol   = "approve_by"; //- history table approval id
  $dtlsstatuscol     = "aprv_status"; //- history table aproval status
  $stageColNmHistory = "stage_no"; //- history table stage no
  $typefield         = ''; //- If we retrieve any type of data from the table, then we can use it. 
  $typevalue         = '';
  $amntfield         = 'trnsprt_crdt_lmt_amnt';
  $sub_prjvar        = 'sub_prj_id';
  $orgnid_nm         = 'org_id';
  $group_id          = "group_id";

  $pending_count = gettotal_pendingcount($con, $table,$field,$field2,$menuid,$sub_prjvar,$crt_empid,$historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol,$dtlsstatuscol,$tblid,$amntfield,$stageColNmHistory,$orgnid_nm,$group_id);

  if ($pending_count[0] > 0) {
    $pcount = $pending_count[0];
  } else {
    $pcount = 0;
  }

  $recheck = mysqli_query($con, "SELECT x.approve_status FROM fin_transport_credit_lmt x WHERE x.approve_status = '3' AND  x.created_by='$sessionid'  ORDER BY x.`id` DESC");
  $hold    = mysqli_query($con, "SELECT x.approve_status FROM fin_transport_credit_lmt x WHERE x.approve_status = '4' AND  x.final_approved_by='$sessionid'  ORDER BY x.`id` DESC");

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
    'header' => '<b>All Transport Credit Limit</b>',
    'condition' => in_array($page_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => "",
    'query_fetch' => "",
    'query_append' => "",
  ],
  'all_pending' => [
    'label' => 'PENDING',
    'badge_count' => $all_pending_total,
    'header' => '<b>All Transport Credit Limit</b>',
    'condition' => in_array($page_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => " AND  x.approve_status IN (0,2) ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'all_approve' => [
    'label' => 'APPROVE',
    'badge_count' => $all_approve_total,
    'header' => '<b>All Transport Credit Limit</b>',
    'condition' => in_array($page_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => "AND  x.approve_status = '1' ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'all_recheck' => [
    'label' => 'RECHECK',
    'badge_count' => $all_recheck_total,
    'header' => '<b>All Transport Credit Limit</b>',
    'condition' => in_array($page_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => "AND  x.approve_status = '3' ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'all_hold' => [
    'label' => 'HOLD',
    'badge_count' => $all_hold_total,
    'header' => '<b>All Transport Credit Limit</b>',
    'condition' => in_array($page_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => "AND  x.approve_status = '4' ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'all_reject' => [
    'label' => 'REJECT',
    'badge_count' => $all_reject_total,
    'header' => '<b>All Transport Credit Limit</b>',
    'condition' => in_array($page_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => "AND  x.approve_status = '6' ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'mylist' => [
    'label' => 'All',
    'badge_count' => $my_all_total,
    'header' => '<b>My Transport Credit Limit</b>',
    'condition' => in_array($page_type, $my_menu),
    'view_type' => 'show',
    'query_cond' => "AND x.created_by='$sessionid'", 
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'my_approve' => [
    'label' => 'APPROVE',
    'badge_count' => $my_approve_total,
    'header' => '<b>My Transport Credit Limit</b>',
    'condition' => in_array($page_type, $my_menu),
    'view_type' => 'show',
    'query_cond' => " AND  x.approve_status = '1' AND x.created_by='$sessionid'",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'my_pending' => [
    'label' => 'PENDING',
    'badge_count' => $my_pending_total,
    'header' => '<b>My Transport Credit Limit</b>',
    'condition' => in_array($page_type, $my_menu),
    'view_type' => 'show',
    'query_cond' => " AND  x.approve_status IN (0,2) AND x.created_by='$sessionid'",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'my_recheck' => [
    'label' => 'RECHECK',
    'badge_count' => $my_recheck_total,
    'header' => '<b>My Transport Credit Limit</b>',
    'condition' => in_array($page_type, $my_menu),
    'view_type' => 'show',
    'query_cond' => " AND  x.approve_status = '3' AND x.created_by='$sessionid' ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'my_hold' => [
    'label' => 'HOLD',
    'badge_count' => $my_hold_total,
    'header' => '<b>My Transport Credit Limit</b>',
    'condition' => in_array($page_type, $my_menu),
    'view_type' => 'show',
    'query_cond' => " AND x.approve_status = '4' AND x.created_by='$sessionid'",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'my_reject' => [
    'label' => 'REJECT',
    'badge_count' => $my_reject_total,
    'header' => '<b>My Transport Credit Limit</b>',
    'condition' => in_array($page_type, $my_menu),
    'view_type' => 'show',
    'query_cond' => " AND x.approve_status = '6' AND x.created_by='$sessionid' ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'pending' => [
    'label' => 'PENDING',
    'badge_count' => $total_pending,
    'header' => '<b>Pending Transport Credit Limit</b>',
    'condition' => in_array($page_type, $approval_menu),
    'view_type' => 'show',
    'query_cond' => "AND x.approve_status IN ('0','2') ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'recheck' => [
    'label' => 'RECHECK',
    'badge_count' => $total_recheck,
    'header' => '<b>Recheck Transport Credit Limit</b>',
    'condition' => in_array($page_type, $approval_menu),
    'view_type' => 'show',
    'query_cond' => " AND  x.approve_status = '3' AND x.created_by='$sessionid' ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'hold' => [
    'label' => 'HOLD',
    'badge_count' => $total_hold,
    'header' => '<b>Hold Transport Credit Limit</b>',
    'condition' => in_array($page_type, $approval_menu),
    'view_type' => 'show',
    'query_cond' => " AND  x.approve_status = '4' AND x.final_approved_by='$sessionid' ",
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
$current_tab = isset($_GET['page_type']) ? $_GET['page_type'] : '';
?>

<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
<?php if (isset($tabs[$current_tab]) && $tabs[$current_tab]['condition']): ?>
  <title><?php echo strip_tags($tabs[$current_tab]['header']) ?></title>
<?php endif; ?>
<link rel="stylesheet" type="text/css" href="list.css">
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
.textblue{
  color:blue;
  font-weight: bold;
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
                      <a href="TransportCrList.php?page_type=<?php echo $key . $view_param; ?>" aria-expanded="true">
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
                <input type="hidden" name="page_type" id="page_type" value="<?php echo $_GET['page_type'] ?>">
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"
                  onclick="downloadFile('Transport_CreditLimit_pdf.php', 'Transport_CreditLimit.pdf', {}, 'Download PDF');"><i
                    class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"
                  onclick="downloadFile('Transport_CreditLimit.php', 'Transport_CreditLimit.csv', {}, 'Download Excel');"><i
                    class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top"
                  title="Download Excel with all field"
                  onclick="downloadFile('Transport_CreditLimit.php', 'Transport_CreditLimit.csv', {}, 'Download All Excel');"><i
                    class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                <?php
                $visible_tabs = ['mylist', 'my_approve', 'my_pending', 'my_recheck', 'my_hold', 'my_reject'];
                 if (in_array($current_tab, $visible_tabs)) { ?>
                <a href="addtransport_cr_lmt.php" class="btn btn-primary btn-xs fw-bolder" id="add_audit">Add Transport Credit Limit</a>               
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
                          <select name="unique_id" id="unique_id" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--Unique ID--</option>
                            <?php
                              $reqQuery = "SELECT DISTINCT unique_id FROM fin_transport_credit_lmt WHERE unique_id IS NOT NULL  AND unique_id != '' ORDER BY unique_id ASC";
                              $result = mysqli_query($con, $reqQuery);
                              while ($row = mysqli_fetch_object($result)) {
                                echo '<option value="' . htmlspecialchars($row->unique_id) . '">'
                                    . htmlspecialchars($row->unique_id) .
                                    '</option>';
                              }
                            ?>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="transport_nm" id="transport_nm" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--Transporter Name--</option>
                            <?php
                              $reqQuery = "SELECT DISTINCT id,transport_name FROM prj_transport ORDER BY transport_name ASC";
                              $result = mysqli_query($con, $reqQuery);
                              while ($row = mysqli_fetch_object($result)) {
                                echo '<option value="' . htmlspecialchars($row->id) . '">'
                                    . htmlspecialchars($row->transport_name) .
                                    '</option>';
                              }
                            ?>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="amnt" id="amnt" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--Credit Limit Amount--</option>
                            <?php
                            $prQuery = "SELECT DISTINCT pc.trnsprt_crdt_lmt_amnt FROM fin_transport_credit_lmt pc WHERE pc.unique_id IS NOT NULL  AND pc.unique_id != ''  ORDER BY pc.unique_id ASC";
                            $result = mysqli_query($con, $prQuery);
                            while ($fetch = mysqli_fetch_object($result)) {
                                echo '<option value="' . $fetch->trnsprt_crdt_lmt_amnt  . '">' . $fetch->trnsprt_crdt_lmt_amnt  . '</option>';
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
                            <th id="uniq_id" class="text-center sorting">Unique Id</th>
                            <th id="transporter_nm" class="text-center sorting">Transporter Name</th>
                            <th id="frm_dt" class="text-center sorting">From Date</th>
                            <th id="exp_dt" class="text-center sorting">Expiry Date</th>  
                            <th id="amount" class="text-center sorting">Request Amount</th> 
                            <th id="req_by" class="text-center sorting">Created By</th>
                            <th id="req_on" class="text-center sorting">Created On</th>
                            <th id="status" class="text-center sorting">Approval Status</th>
                            <th id="stage" class="text-center sorting">Pending With</th> 
                            <!-- Santosh -->
                            <?php
                            if ($page_type != 'pending') {
                                $histrytable   = "fin_transport_credit_lmt_histry";
                                $history_stage = "stage_no";
                                echo getApprover_delay_dynamic_th($con, $histrytable, $history_stage);
                            }
                            ?>
                            <!-- Santosh -->   
                            <th id="ass_status" class="text-center sorting">Approval Remark</th>              
                            <th id="act" class="text-center sorting">Operations</th>
                           
                          </tr>
                        </thead>
                        <tbody id="all_data">
                          <?php
                          if (isset($tabs[$current_tab]) && !empty($tabs[$current_tab]['condition'])){
                            $allquery = [$current_tab => "SELECT x.* ,trns.transport_name, emp.fullname AS createdby_name FROM fin_transport_credit_lmt x LEFT JOIN prj_transport trns ON x.transport_id = trns.id LEFT JOIN mstr_emp emp ON emp.id = x.created_by WHERE x.id != '' {$tabs[$current_tab]['query_cond']}"];
                          }
                          $page_type = isset($_GET['page_type']) ? $_GET['page_type'] : '';
                          $res = isset($allquery[$page_type]) ? $allquery[$page_type] : $allquery['my_tab'];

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
    var pg_type       = $('#page_type').val();
    var fromDate      = $("#from_date").val() || '';
    var toDate        = $("#to_date").val() || ''; 
    var unique_id     = $('#unique_id').val(); 
    var transport_nm   = $('#transport_nm').val();
    var amnt           = $('#amnt').val();
    var created_by    = $('#created_by').val();
    var status        = $('#status').val();
    var search_input_all     = $('#search_input_all').val().trim();
     //alert("Selected payee_id: " + payee_id);
     //alert(pg_type);

    // ---------------- Filters ----------------
    if (fromDate != '' && toDate != '') {
        query += " AND CAST(x.`fromdt` AS DATE) >= '" + fromDate + "' AND CAST(x.`exp_dt` AS EXPDATE) <= '" + toDate + "'";
    } else if (fromDate != '') {
        query += " AND x.`fromdt` LIKE '%" + fromDate + "%'";
    } else if (toDate != '') {
        query += " AND x.`exp_dt` LIKE '%" + toDate + "%'";
    }
    if (unique_id != '') query += " AND x.unique_id = '" + unique_id + "' ";    
    if (created_by != '') query += " AND x.created_by  = '" + created_by + "' ";
    if (transport_nm != '') query += " AND x.transport_id  = '" + transport_nm + "' ";
    
    if (amnt != '') query += " AND x.trnsprt_crdt_lmt_amnt  = '" + amnt + "' ";
    if (status != '') query += " AND x.approve_status = '" + status + "' ";

    
    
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
          "LOWER(trns.transport_name) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(x.unique_id) LIKE LOWER('%" + search_input_all + "%') " +         
          "OR LOWER(emp.fullname) LIKE LOWER('%" + search_input_all + "%') " +   
          "OR LOWER(x.trnsprt_crdt_lmt_amnt) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(x.fromdt) LIKE LOWER('%" + search_input_all + "%') " +  
          "OR LOWER(x.exp_dt) LIKE LOWER('%" + search_input_all + "%') " +   
          "OR LOWER(x.created_on) LIKE LOWER('%" + search_input_all + "%') " +   
        ")";
      }
    }
    
    //console.log("Final Query: " + query);
  

    
    query += "";
    // query += " GROUP BY x.emp";
    var limit = $('#maxRows').val();
    var pgNo = current;
    var tab_ID = $("#page_type").val();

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
    if (field === 'uniq_id') {
      query += " ORDER BY o.organisation";
    }
    //console.log("Final Query: " + query);
    if (field === 'transporter_nm') {
      query += " ORDER BY p.pname";
    }
    if (field === 'frm_dt') {
      query += " ORDER BY x.req_amount";
    } 
    if (field === 'exp_dt') {
      query += " ORDER BY emp.fullname";
    }
    if (field === 'amount') {
      query += " ORDER BY x.created_on";
    }
    if (field === 'req_by') {
      query += " ORDER BY x.created_on";
    }
    if (field === 'status') {
      query += " ORDER BY x.created_on";
    }
    

    
    if (field == 'id' || field == 'stage' || field == 'ass_status') {
      query += " ORDER BY x.`id`";
    }
    
    var url = (pg_type == 'pending' || pg_type == 'recheck' || pg_type == 'hold') ? "pending_pagination.php": "all_pagination.php";    
    query += sortby;
    global = query;
    //alert(page_type);
    //alert(url);
    // console.log(query);
    // return false;
    let reloadCount = localStorage.getItem("reloadCount") || 0;
    $.ajax({ 
      url: url,
      method: "POST",
      data: { query: query, page: pgNo, limit: limit, pageName: 'trns_crdt_lmt', tab_ID: tab_ID, start: start, pg_type: pg_type, view: 'report' },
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

        // ✅ Reload only once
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
                location.reload();
            }, 1000);
            //alert("Hi");
        } else {
            // Reset the count so next time it can reload again
            localStorage.removeItem("reloadCount");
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
  var page_type = "<?php echo isset($_GET['page_type']) ? $_GET['page_type'] : 'all'; ?>";

  // Optionally, map page_type to a tab or endpoint if needed
  var page_tab = (page_type === 'mylist') ? 'mylist' :
    (page_type === 'my_approve') ? 'my_approve' :
    (page_type === 'my_pending') ? 'my_pending' :
    (page_type === 'my_recheck') ? 'my_recheck' :
    (page_type === 'my_hold') ? 'my_hold' :
    (page_type === 'my_reject') ? 'my_reject' :
    (page_type === 'all') ? 'all' :
    (page_type === 'all_pending') ? 'all_pending' :
    (page_type === 'all_approve') ? 'all_approve' :
    (page_type === 'all_recheck') ? 'all_recheck' :
    (page_type === 'all_hold') ? 'all_hold' :
    (page_type === 'all_reject') ? 'all_reject' :
    (page_type === 'pending') ? 'pending' :
    (page_type === 'recheck') ? 'recheck' :
    (page_type === 'hold') ? 'hold' :
    (page_type === '') ? 'all' :
    'other';

  // Set module_dtls based on the tab
  if (page_tab == 'mylist') {
    module_dtls = "finance/CreditLimit/TransportCrL/TransportCrList.php?page_type=mylist";
  } else if (page_tab == 'my_approve') {
    module_dtls = "finance/CreditLimit/TransportCrL/TransportCrList.php?page_type=my_approve";
  } else if (page_tab == 'my_pending') {
    module_dtls = "finance/CreditLimit/TransportCrL/TransportCrList.php?page_type=my_pending";
  } else if (page_tab == 'my_recheck') {
    module_dtls = "finance/CreditLimit/TransportCrL/TransportCrList.php?page_type=my_recheck";
  } else if (page_tab == 'my_hold') {
    module_dtls = "finance/CreditLimit/TransportCrL/TransportCrList.php?page_type=my_hold";
  } else if (page_tab == 'my_reject') {
    module_dtls = "finance/CreditLimit/TransportCrL/TransportCrList.php?page_type=my_reject";
  } else if (page_tab == 'all') {
    module_dtls = "finance/CreditLimit/TransportCrL/TransportCrList.php?page_type=all";
  } else if (page_tab == 'all_pending') {
    module_dtls = "finance/CreditLimit/TransportCrL/TransportCrList.php?page_type=all_pending";
  } else if (page_tab == 'all_recheck') {
    module_dtls = "finance/CreditLimit/TransportCrL/TransportCrList.php?page_type=all_recheck";
  } else if (page_tab == 'all_hold') {
    module_dtls = "finance/CreditLimit/TransportCrL/TransportCrList.php?page_type=all_hold";
  } else if (page_tab == 'all_approve') {
    module_dtls = "finance/CreditLimit/TransportCrL/TransportCrList.php?page_type=all_approve";
  } else if (page_tab == 'all_reject') {
    module_dtls = "finance/CreditLimit/TransportCrL/TransportCrList.php?page_type=all_reject";
  } else if (page_tab == 'pending') {
    module_dtls = "finance/CreditLimit/TransportCrL/TransportCrList.php?page_type=pending";
  } else if (page_tab == 'recheck') {
    module_dtls = "finance/CreditLimit/TransportCrL/TransportCrList.php?page_type=recheck";
  } else if (page_tab == 'hold') {
    module_dtls = "finance/CreditLimit/TransportCrL/TransportCrList.php?page_type=hold";
  }



  var module          = "Finance";
  var sub_module      = "Credit Limit";
  var sub_sub_module  = "Transport Credit Limit";
  var sub_sub_module2 = "";
  var sessionid       = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
  var ip_address      = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";


  function downloadFile(endpoint, filename, filters = {}, actionLabel = "") {
    var page_type = $('#page_type').val();
    var query = global;
    // alert(query);return false;

    const formData = new FormData();
    formData.append('pg_type', page_type);
    formData.append('query', query);

    for (const key in filters) {
      formData.append(key, filters[key]);
    }

    var xhr = new XMLHttpRequest();
    xhr.open('POST', "<?php echo SITE_URL; ?>/basic/finance/CreditLimit/TransportCrL/" + endpoint, true);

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


