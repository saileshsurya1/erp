<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
require_once('../../new_header.php');
include_once "../../erp_reports/all_activity/function.php";



//FOR COUNTING.....
$sessionid = $_SESSION['ERP_SESS_ID'];
$lo_type = isset($_GET['lo_type']) ? $_GET['lo_type'] : 'all';

$my_menu       = ['my', 'my_approve','my_recheck','my_hold','my_reject','my_pending'];
$approval_menu = ['pending', 'recheck', 'hold'];
$all_menu      = ['all', 'all_approve', 'all_pending', 'all_recheck', 'all_hold', 'all_reject','all_edit'];


// This is for All menu counting 
if (in_array($lo_type, $my_menu)) {
  $my_all  = mysqli_query($con, "SELECT * FROM fin_manual_erpgst WHERE created_by='$sessionid' ORDER BY `id` DESC");
  $my_pending = mysqli_query($con, "SELECT x.manual_gst_appr_status FROM fin_manual_erpgst x WHERE x.manual_gst_appr_status IN (0,2) AND x.created_by='$sessionid' ORDER BY `id` DESC");
  $my_recheck = mysqli_query($con, "SELECT x.manual_gst_appr_status FROM fin_manual_erpgst x WHERE x.manual_gst_appr_status = '3' AND x.created_by='$sessionid' ORDER BY `id` DESC");
  $my_hold    = mysqli_query($con, "SELECT x.manual_gst_appr_status FROM fin_manual_erpgst x WHERE x.manual_gst_appr_status = '4' AND x.created_by='$sessionid' ORDER BY `id` DESC");
  $my_reject  = mysqli_query($con, "SELECT x.manual_gst_appr_status FROM fin_manual_erpgst x WHERE x.manual_gst_appr_status = '6' AND x.created_by='$sessionid' ORDER BY `id` DESC");
  $my_approve = mysqli_query($con, "SELECT x.manual_gst_appr_status FROM fin_manual_erpgst x WHERE x.manual_gst_appr_status = '1' AND x.created_by='$sessionid' ORDER BY `id` DESC");
  
  $my_all_total     = mysqli_num_rows($my_all);
  $my_pending_total = mysqli_num_rows($my_pending);
  $my_recheck_total = mysqli_num_rows($my_recheck);
  $my_hold_total    = mysqli_num_rows($my_hold);
  $my_reject_total  = mysqli_num_rows($my_reject);
  $my_approve_total = mysqli_num_rows($my_approve);
  
}
if (in_array($lo_type, $all_menu)) {
  $all         = mysqli_query($con, "SELECT * FROM fin_manual_erpgst  ORDER BY `id` DESC");
  $all_approve = mysqli_query($con, "SELECT x.manual_gst_appr_status FROM fin_manual_erpgst x WHERE x.manual_gst_appr_status = '1'");
  $all_pending = mysqli_query($con, "SELECT x.manual_gst_appr_status FROM fin_manual_erpgst x WHERE x.manual_gst_appr_status IN (0,2)");
  $all_recheck = mysqli_query($con, "SELECT x.manual_gst_appr_status FROM fin_manual_erpgst x WHERE x.manual_gst_appr_status = '3'");
  $all_hold    = mysqli_query($con, "SELECT x.manual_gst_appr_status FROM fin_manual_erpgst x WHERE x.manual_gst_appr_status = '4'");
  $all_reject  = mysqli_query($con, "SELECT x.manual_gst_appr_status FROM fin_manual_erpgst x WHERE x.manual_gst_appr_status = '6'");
  $all_edit    = mysqli_query($con, "SELECT x.manual_gst_appr_status FROM fin_manual_erpgst x WHERE x.manual_gst_appr_status IN (0,2,3)");
  $all_total         = mysqli_num_rows($all);
  $all_pending_total = mysqli_num_rows($all_pending);
  $all_recheck_total = mysqli_num_rows($all_recheck);
  $all_hold_total    = mysqli_num_rows($all_hold);
  $all_reject_total  = mysqli_num_rows($all_reject);
  $all_approve_total = mysqli_num_rows($all_approve);
  $all_edit_total = mysqli_num_rows($all_edit);
}

// This is for Approval menu counting 
if (in_array($lo_type, $approval_menu)) {

  $url               = "finance/gst_assignment/all_gstmanual_list.php?lo_type=pending";
  $menuid            = getMenuById($con, $url);
  $table             = 'fin_manual_erpgst'; //- main table name
  $tblid             = 'id'; //- main table id Column
  $field             = 'manual_gst_appr_status'; //- main table approval status 
  $field2            = 'manual_gst_stageno'; //- main table stage no 
  $crt_empid         = "created_by"; //- main table created by 
  $historytable      = "fin_manual_erpgst_histry"; //- history table 
  $dtlsrefidcol      = "gst_manual_id"; //- history table parent id
  $dtlsapprovercol   = "act_prsn"; //- history table approval id
  $dtlsstatuscol     = "appr_status"; //- history table aproval status
  $stageColNmHistory = "stage_no"; //- history table stage no
  $typefield         = ''; //- If we retrieve any type of data from the table, then we can use it. 
  $typevalue         = '';
  $amntfield         = '';
  $sub_prjvar        = 'subproject_id';
  $orgnid_nm         = 'org_id';
  $group_id_nm       = "group_id";

  $pending_count = gettotal_pendingcount($con, $table,$field,$field2,$menuid,$sub_prjvar,$crt_empid,$historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol,$dtlsstatuscol,$tblid,$amntfield,$stageColNmHistory,$orgnid_nm ,$group_id_nm);

  if ($pending_count[0] > 0) {
    $pcount = $pending_count[0];
  } else {
    $pcount = 0;
  }

  $recheck = mysqli_query($con, "SELECT x.manual_gst_appr_status FROM fin_manual_erpgst x WHERE x.manual_gst_appr_status = '3' AND  x.manual_gst_approveby='$sessionid'  ORDER BY x.`id` DESC");
  $hold    = mysqli_query($con, "SELECT x.manual_gst_appr_status FROM fin_manual_erpgst x WHERE x.manual_gst_appr_status = '4' AND  x.manual_gst_approveby='$sessionid'  ORDER BY x.`id` DESC");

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
    'header' => '<b>All Gst Manual Assignment List</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => "",
    'query_fetch' => "",
    'query_append' => "",
  ],
  'all_pending' => [
    'label' => 'PENDING',
    'badge_count' => $all_pending_total,
    'header' => '<b>All Gst Manual Assignment List</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => " AND  x.manual_gst_appr_status IN (0,2) ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'all_approve' => [
    'label' => 'APPROVE',
    'badge_count' => $all_approve_total,
    'header' => '<b>All Gst Manual Assignment List</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => "AND  x.manual_gst_appr_status = '1' ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'all_recheck' => [
    'label' => 'RECHECK',
    'badge_count' => $all_recheck_total,
    'header' => '<b>All Gst Manual Assignment List</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => "AND  x.manual_gst_appr_status = '3' ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'all_hold' => [
    'label' => 'HOLD',
    'badge_count' => $all_hold_total,
    'header' => '<b>All Gst Manual Assignment List</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => "AND  x.manual_gst_appr_status = '4' ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'all_reject' => [
    'label' => 'REJECT',
    'badge_count' => $all_reject_total,
    'header' => '<b>All Gst Manual Assignment List</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => "AND  x.manual_gst_appr_status = '6' ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'all_edit' => [
    'label' => 'All Edit',
    'badge_count' => $all_edit_total,
    'header' => '<b>All Gst Manual Assignment List</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => "AND  x.manual_gst_appr_status IN (0,2,3) ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'my' => [
    'label' => 'All',
    'badge_count' => $my_all_total,
    'header' => '<b>My Gst Manual Assignment List</b>',
    'condition' => in_array($lo_type, $my_menu),
    'view_type' => 'show',
    'query_cond' => "AND x.created_by='$sessionid'", 
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'my_approve' => [
    'label' => 'APPROVE',
    'badge_count' => $my_approve_total,
    'header' => '<b>My Gst Manual Assignment List</b>',
    'condition' => in_array($lo_type, $my_menu),
    'view_type' => 'show',
    'query_cond' => " AND  x.manual_gst_appr_status = '1' AND x.created_by='$sessionid'",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'my_pending' => [
    'label' => 'PENDING',
    'badge_count' => $my_pending_total,
    'header' => '<b>My Gst Manual Assignment List</b>',
    'condition' => in_array($lo_type, $my_menu),
    'view_type' => 'show',
    'query_cond' => " AND  x.manual_gst_appr_status IN (0,2) AND x.created_by='$sessionid'",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'my_recheck' => [
    'label' => 'RECHECK',
    'badge_count' => $my_recheck_total,
    'header' => '<b>My Gst Manual Assignment List</b>',
    'condition' => in_array($lo_type, $my_menu),
    'view_type' => 'show',
    'query_cond' => " AND  x.manual_gst_appr_status = '3' AND x.created_by='$sessionid' ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'my_hold' => [
    'label' => 'HOLD',
    'badge_count' => $my_hold_total,
    'header' => '<b>My Gst Manual Assignment List</b>',
    'condition' => in_array($lo_type, $my_menu),
    'view_type' => 'show',
    'query_cond' => " AND x.manual_gst_appr_status = '4' AND x.created_by='$sessionid'",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'my_reject' => [
    'label' => 'REJECT',
    'badge_count' => $my_reject_total,
    'header' => '<b>My Gst Manual Assignment List</b>',
    'condition' => in_array($lo_type, $my_menu),
    'view_type' => 'show',
    'query_cond' => " AND x.manual_gst_appr_status = '6' AND x.created_by='$sessionid' ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'pending' => [
    'label' => 'PENDING',
    'badge_count' => $total_pending,
    'header' => '<b>Pending Gst Manual Assignment List</b>',
    'condition' => in_array($lo_type, $approval_menu),
    'view_type' => 'show',
    'query_cond' => "AND x.manual_gst_appr_status IN ('0','2') ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'recheck' => [
    'label' => 'RECHECK',
    'badge_count' => $total_recheck,
    'header' => '<b>Recheck Gst Manual Assignment List</b>',
    'condition' => in_array($lo_type, $approval_menu),
    'view_type' => 'show',
    'query_cond' => " AND  x.manual_gst_appr_status = '3' AND x.manual_gst_approveby='$sessionid' ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'hold' => [
    'label' => 'HOLD',
    'badge_count' => $total_hold,
    'header' => '<b>Hold Gst Manual Assignment List</b>',
    'condition' => in_array($lo_type, $approval_menu),
    'view_type' => 'show',
    'query_cond' => " AND  x.manual_gst_appr_status = '4' AND x.manual_gst_approveby='$sessionid' ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
];




// Get the current tab from the URL
$current_tab = isset($_GET['lo_type']) ? $_GET['lo_type'] : '';
?>

<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
<?php if (isset($tabs[$current_tab]) && $tabs[$current_tab]['condition']): ?>
  <title><?php echo strip_tags($tabs[$current_tab]['header']) ?></title>
<?php endif; ?>
<link rel="stylesheet" type="text/css" href="list.css">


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
                      <a href="all_gstmanual_list.php?lo_type=<?php echo $key . $view_param; ?>" aria-expanded="true">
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
                  onclick="downloadFile('gstmanual_pdf.php', 'Gst_ManualAssignment_pdf.pdf', {}, 'Download PDF');"><i
                    class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"
                  onclick="downloadFile('gstmanual_excel.php', 'Gst_ManualAssignment_Excel.csv', {}, 'Download Excel');"><i
                    class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top"
                  title="Download Excel with all field"
                  onclick="downloadFile('gstmanual_allexcel.php', 'Gst_ManualAssignment_all_Excel.csv', {}, 'Download All Excel');"><i
                    class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                <?php
                // $visible_tabs = ['my', 'my_approve', 'my_pending', 'my_recheck', 'my_hold', 'my_reject'];
                //  if (in_array($current_tab, $visible_tabs)) { ?>
                              
                <?php //} ?>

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
                          <select name="request_no" id="request_no" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--Request No--</option>
                            <?php
                              $reqQuery = "SELECT DISTINCT req_no FROM fin_manual_erpgst WHERE req_no IS NOT NULL AND req_no != '' ORDER BY req_no ASC";
                              $result = mysqli_query($con, $reqQuery);
                              while ($row = mysqli_fetch_object($result)) {
                                echo '<option value="' . htmlspecialchars($row->req_no) . '">'
                                    . htmlspecialchars($row->req_no) .
                                    '</option>';
                              }
                            ?>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group mb-1">
                              <select name="gst_no" id="gst_no" class="form-control select2" onchange="load_data('',0)">
                                  <option value="">-- GST Number--</option>
                                  <?php
                                  $gstQuery = "SELECT id, erp_gst_num FROM fin_manual_erpgst GROUP BY erp_gst_num ORDER BY erp_gst_num ASC";
                                  $gstResult = mysqli_query($con, $gstQuery);

                                  while ($gst = mysqli_fetch_object($gstResult)) {
                                      echo '<option value="' . $gst->erp_gst_num . '">' . htmlspecialchars($gst->erp_gst_num) . '</option>';
                                  }
                                  ?>
                              </select>
                          </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="bill_type" id="bill_type" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--Bill Type--</option>
                            <option value="1">Supplier</option>
                            <option value="2">Vendor</option>
                            <option value="3">Transporter</option>
                          </select>
                        </div>
                      </div>
                                  
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="party_name" id="party_name" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--Party name--</option>
                            <?php
                            $result = mysqli_query($con, "SELECT party_name,id FROM fin_manual_erpgst ORDER BY party_name ASC");

                            while ($fetch = mysqli_fetch_object($result)) {
                              echo '<option value="' . $fetch->party_name . '">' . $fetch->party_name . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                     
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                            <select name="inv_num" id="inv_num" class="form-control select2" onchange="load_data('',0)">
                                <option value="">-- Invoice Number--</option>
                                <?php
                                $stateQuery = "SELECT id, erp_invoice_number FROM fin_manual_erpgst ORDER BY erp_invoice_number ASC";
                                $stateResult = mysqli_query($con, $stateQuery);

                                while ($state = mysqli_fetch_object($stateResult)) {
                                    echo '<option value="' . $state->erp_invoice_number . '">' . htmlspecialchars($state->erp_invoice_number) . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                            <select name="inv_val" id="inv_val" class="form-control select2" onchange="load_data('',0)">
                                <option value="">--Invoice Value(₹)--</option>
                                <?php
                                $stateQuery = "SELECT id, erp_invoice_value FROM fin_manual_erpgst ORDER BY erp_invoice_value ASC";
                                $stateResult = mysqli_query($con, $stateQuery);

                                while ($inv = mysqli_fetch_object($stateResult)) {
                                    echo '<option value="' . $inv->erp_invoice_value . '">' . htmlspecialchars($inv->erp_invoice_value) . '</option>';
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
                            <option value="10" <?php if($_SESSION['maxRow']=='10'){echo "selected";}?> >10</option>
                            <option value="25" <?php if($_SESSION['maxRow']=='25'){echo "selected";}?> >25</option>
                            <option value="50" <?php if($_SESSION['maxRow']=='50'){echo "selected";}?> >50</option>
                            <option value="100" <?php if($_SESSION['maxRow']=='100'){echo "selected";}?> >100</option>
                            <option value="200" <?php if($_SESSION['maxRow']=='200'){echo "selected";}?> >200</option>
                            <option value="5000" <?php if($_SESSION['maxRow']=='5000'){echo "selected";}?> >Show ALL Rows</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-12 col-md-2 col-sm-3 col-xs-6">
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
                            <th id="req_no" class="text-center sorting">Request No</th>
                            <th id="gst_id" class="text-center sorting">Gst Number</th>
                            <th id="bill_typ" class="text-center sorting">Bill Type</th>
                            <th id="party_id" class="text-center sorting">Party Name</th>
                            <th id="excel_file" class="text-center sorting">Invoice Number</th> 
                            <th id="excel_file" class="text-center sorting">Invoice Value(₹)</th> 
                            
                            <th id="req_on" class="text-center sorting">Created On</th>
                            <th id="req_by" class="text-center sorting">Created By</th>
                            <th id="ass_status" class="text-center sorting">Status Details</th>
                            <th id="status" class="text-center sorting">Status</th>
                            <th id="stage" class="text-center sorting">Pending With</th>                  
                            <th id="act" class="text-center sorting">Operations</th>
                           
                          </tr>
                        </thead>
                        <tbody id="all_data">
                          <?php
                          if (isset($tabs[$current_tab]) && !empty($tabs[$current_tab]['condition'])){
                            $allquery = [$current_tab => "SELECT x.*, x.id as gst_manual_id , emp.fullname as createdby  FROM fin_manual_erpgst x LEFT JOIN prj_project p ON x.project_id = p.id LEFT JOIN prj_subproject sp ON x.subproject_id = sp.id  LEFT JOIN mstr_emp emp ON emp.id = x.created_by  WHERE x.id != '' {$tabs[$current_tab]['query_cond']}"];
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

    var tab = '<?= ($lo_type == '') ? 'my' : $lo_type; ?>';
    var page_current = 'all_gst_inout_list_' + tab;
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
    localStorage.setItem("current", current);
    localStorage.setItem("start", start);

    //alert('fghj');
    $('#listing_tab td, #listing_tab th').show();
    $('.table_column_filter .toggles :checkbox').prop('checked', true);

    var tab = "<?= $lo_type; ?>";
    var page_current = 'all_gst_inout_list_' + tab;
    sessionStorage.setItem(page_current, current);

    var query           = "<?php echo $res; ?>";
    var pg_type         = $('#lo_type').val();
    var fromDate        = $("#from_date").val() || '';
    var toDate          = $("#to_date").val() || '';  
    var created_by      = $('#created_by').val();
    var status          = $('#status').val();
    var request_no      = $('#request_no').val();
    var gst_no          = $('#gst_no').val();
    var party_name      = $('#party_name').val();
    var inv_num         = $('#inv_num').val();
    var inv_val         = $('#inv_val').val();
    var bill_type       = $('#bill_type').val();
    var search_input_all = $('#search_input_all').val().trim();
     //alert("Selected payee_id: " + payee_id);                  

    // ---------------- Filters ----------------
    
    if (fromDate != '' && toDate != '') query += " AND DATE(x.created_on) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
    if (gst_no != '') query += " AND x.erp_gst_num = '" + gst_no + "' ";

    if (party_name != '') query += " AND x.party_name = '" + party_name + "' ";
    if (request_no != '') query += " AND x.req_no = '" + request_no + "' ";    
    if (created_by != '') query += " AND x.created_by  = '" + created_by + "' ";
    if (inv_num != '') query += " AND x.erp_invoice_number  = '" + inv_num + "' ";
    if (inv_val != '') query += " AND x.erp_invoice_value  = '" + inv_val + "' ";
    if (bill_type != '') query += " AND x.bill_type  = '" + bill_type + "' ";
    if (status != '') query += " AND x.manual_gst_appr_status = '" + status + "' ";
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

        let billTypeCondition = "";

        if (search_input_all.toLowerCase().includes('supplier')) {
          billTypeCondition = " OR x.bill_type = '1' ";
        } else if (search_input_all.toLowerCase().includes('vendor')) {
          billTypeCondition = " OR x.bill_type = '2' ";
        } else if (search_input_all.toLowerCase().includes('transporter')) {
          billTypeCondition = " OR x.bill_type = '3' ";
        }

         query += " AND (" +
          "LOWER(x.req_no) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(x.erp_gst_num) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(x.party_name) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(x.erp_invoice_number) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(x.erp_invoice_value) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(emp.fullname) LIKE LOWER('%" + search_input_all + "%') " +
          billTypeCondition +
             
        ")";
      }
    }
    //alert("Final Query: " + query);
  

    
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
    if (field === 'req_no') {
      query += " ORDER BY x.req_no";
    }
    if (field === 'gst_id') {
      query += " ORDER BY x.erp_gst_num";
    }
    if (field === 'bill_typ') {
      query += " ORDER BY x.bill_type";
    }
    if (field === 'party_id') {
      query += " ORDER BY x.party_name";
    }
    if (field === 'inv_num') {
      query += " ORDER BY x.erp_invoice_number";
    }
    if (field === 'inv_val') {
      query += " ORDER BY x.erp_invoice_value";
    }
    if (field === 'req_by') {
      query += " ORDER BY emp.fullname";
    }
    if (field === 'req_on') {
      query += " ORDER BY x.created_on";
    }
    
    if (field == 'id' || field == 'act' || field == 'status' || field == 'stage' || field == 'ass_status' || field == 'excel_file') {
      query += " ORDER BY x.`id`";
    }
    var url = (pg_type == 'pending' || pg_type == 'recheck' || pg_type == 'hold') ? "pending_pagination_manual.php": "all_pagination_manual.php";    
    query += sortby;
    global = query;

    //alert("Final Query: " + query);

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
    module_dtls = "finance/gst_assignment/all_gstmanual_list.php?lo_type=my";
  } else if (fnf_tab == 'my_approve') {
    module_dtls = "finance/gst_assignment/all_gstmanual_list.php?lo_type=my_approve";
  } else if (fnf_tab == 'my_pending') {
    module_dtls = "finance/gst_assignment/all_gstmanual_list.php?lo_type=my_pending";
  } else if (fnf_tab == 'my_recheck') {
    module_dtls = "finance/gst_assignment/all_gstmanual_list.php?lo_type=my_recheck";
  } else if (fnf_tab == 'my_hold') {
    module_dtls = "finance/gst_assignment/all_gstmanual_list.php?lo_type=my_hold";
  } else if (fnf_tab == 'my_reject') {
    module_dtls = "finance/gst_assignment/all_gstmanual_list.php?lo_type=my_reject";
  } else if (fnf_tab == 'all') {
    module_dtls = "finance/gst_assignment/all_gstmanual_list.php?lo_type=all";
  } else if (fnf_tab == 'all_pending') {
    module_dtls = "finance/gst_assignment/all_gstmanual_list.php?lo_type=all_pending";
  } else if (fnf_tab == 'all_recheck') {
    module_dtls = "finance/gst_assignment/all_gstmanual_list.php?lo_type=all_recheck";
  } else if (fnf_tab == 'all_hold') {
    module_dtls = "finance/gst_assignment/all_gstmanual_list.php?lo_type=all_hold";
  } else if (fnf_tab == 'all_approve') {
    module_dtls = "finance/gst_assignment/all_gstmanual_list.php?lo_type=all_approve";
  } else if (fnf_tab == 'all_reject') {
    module_dtls = "finance/gst_assignment/all_gstmanual_list.php?lo_type=all_reject";
  } else if (fnf_tab == 'pending') {
    module_dtls = "finance/gst_assignment/all_gstmanual_list.php?lo_type=pending";
  } else if (fnf_tab == 'recheck') {
    module_dtls = "finance/gst_assignment/all_gstmanual_list.php?lo_type=recheck";
  } else if (fnf_tab == 'hold') {
    module_dtls = "finance/gst_assignment/all_gstmanual_list.php?lo_type=hold";
  }



  var module          = "Finance";
  var sub_module      = "Gst Input & Output";
  var sub_sub_module  = "Gst Manual Assignment";
  var sub_sub_module2 = "N/A";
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
    xhr.open('POST', "<?php echo SITE_URL; ?>/basic/finance/gst_assignment/" + endpoint, true);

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


