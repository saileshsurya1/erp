<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
require_once('../../../new_header.php');
include_once "../../../erp_reports/all_activity/function.php";
//include('function.php');

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

//FOR COUNTING.....
$sessionid = $_SESSION['ERP_SESS_ID'];
$lo_type = isset($_GET['lo_type']) ? $_GET['lo_type'] : 'all';
$all_menu      = ['all'];
$approval_menu = ['pending','hold'];
$report_menu   = ['report_all','report_pending','report_hold','report_approve'];


if (in_array($lo_type, $all_menu)) {
  $all         = mysqli_query($con, "SELECT * FROM hr_fnf_settlements WHERE payment_status = '0' AND settlement_app_status = '1' AND banking_status IN ('0','3') ORDER BY `id` DESC");
  $all_total   = mysqli_num_rows($all);
}

if (in_array($lo_type, $report_menu)) {
  $report_all        = mysqli_query($con, "SELECT * FROM hr_fnf_settlements WHERE settlement_app_status = '1'  ORDER BY `id` DESC");
  $report_pending    = mysqli_query($con, "SELECT * FROM hr_fnf_settlements WHERE payment_status = '0' AND settlement_app_status = '1' AND banking_status IN (0,2)  ORDER BY `id` DESC");
  $report_hold       = mysqli_query($con, "SELECT * FROM hr_fnf_settlements WHERE payment_status = '0' AND settlement_app_status = '1' AND banking_status = '4' ORDER BY `id` DESC");
  $report_approve    = mysqli_query($con, "SELECT * FROM hr_fnf_settlements WHERE payment_status = '0' AND settlement_app_status = '1' AND banking_status = '1' ORDER BY `id` DESC");

  $report_all_total        = mysqli_num_rows($report_all);
  $report_pending_total    = mysqli_num_rows($report_pending);
  $report_hold_total       = mysqli_num_rows($report_hold);
  $report_approve_total    = mysqli_num_rows($report_approve);
}

if (isset($_GET['lo_type']) && ($_GET['lo_type'] === 'pending' || $_GET['lo_type'] === 'recheck' || $_GET['lo_type'] === 'hold')) {
  $url              = 'finance/bank_payment/fnf_manualproces/all_fnfmanualpay_list.php?lo_type=pending';
  $menuid            = getMenuById($con, $url);
  $table             ='hr_fnf_settlements'; //- main table name
  $tblid             ='id'; //- main table id Column
  $field             ='banking_status'; //- main table approval status 
  $field2            ='bank_stage'; //- main table stage no 
  $crt_empid         = "emp_id"; //- main table created by 
  $historytable      = "fin_manualpro_fnf_approvalhis"; //- history table 
  $dtlsrefidcol      = "manualfnf_id"; //- history table parent id
  $dtlsapprovercol   = "act_prsn"; //- history table approval id
  $dtlsstatuscol     = "appr_status"; //- history table aproval status
  $stageColNmHistory = "stage_no"; //- history table stage no
  $typefield         ='settlement_app_status'; //- If we retrieve any type of data from the table, then we can use it. 
  $typevalue         ='1';
  $amntfield         = 'final_amount';
  $sub_prjvar        = 'subproject_id';
  $orgnid_nm         = 'organization_id';
  $group_id_nm       = "group_id";

  $pending_count = gettotal_pendingcount($con, $table,$field,$field2,$menuid,$sub_prjvar,$crt_empid,$historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol,$dtlsstatuscol,$tblid,$amntfield,$stageColNmHistory,$orgnid_nm, $group_id_nm);

  if ($pending_count[0] > 0) {
      $pcount = $pending_count[0];
  } else {
      $pcount = 0;
  }

  $hold    = mysqli_query($con, "SELECT x.id FROM hr_fnf_settlements x  WHERE x.banking_status ='4' AND x.bank_approveby='$sessionid'   ORDER BY x.`id` DESC");

  $total_pending = $pcount;
  $total_hold    = mysqli_num_rows($hold);
}

?>
<?php
$tabs = [
  'all' => [
    'label' => 'ALL',
    'badge_count'  => isset($all_total) ? $all_total : 0,
    'header'       => '<b>FNF Manual Payment Process List</b>',
    'condition'    => in_array($lo_type, $all_menu),
    'view_type'    => 'show',
    'query_cond'   => " AND x.banking_status = '0' ",
    'query_fetch'  => "",
    'query_append' => "",
  ],
  'pending' => [
    'label'        => 'PENDING',
    'badge_count'  => isset($total_pending) ? $total_pending : 0,
    'header'       => '<b>Pending FNF Manual Payment List</b>',
    'condition'    => in_array($lo_type, $approval_menu),
    'view_type'    => 'show',
    'query_cond'   =>" AND x.banking_status IN ('0','2') ",
    'query_fetch'  => " ",
    'query_append' => " ",
  ],
  'hold' => [
    'label'        => 'HOLD',
    'badge_count'  => isset($total_hold) ? $total_hold : 0,
    'header'       => '<b>Hold FNF Manual Payment List</b>',
    'condition'    => in_array($lo_type, $approval_menu),
    'view_type'    => 'show',
    'query_cond'   => " AND x.banking_status = '4' AND x.bank_approveby='$sessionid' ",
    'query_fetch'  => " ",
    'query_append' => " ",
  ],
  'report_all' => [
    'label'        => 'ALL',
    'badge_count'  => isset($report_all_total) ? $report_all_total : 0,
    'header'       => '<b>All FNF Manual Payment Report List</b>',
    'condition'    => in_array($lo_type, $report_menu),
    'view_type'    => 'show',
    'query_cond'   => " ",
    'query_fetch'  => " ",
    'query_append' => " ",
  ],  
  'report_pending' => [
    'label'        => 'PENDING',
    'badge_count'  => isset($report_pending_total) ? $report_pending_total : 0,
    'header'       => '<b>All Pending FNF Manual Payment Report List</b>',
    'condition'    => in_array($lo_type, $report_menu),
    'view_type'    => 'show',
    'query_cond'   => "AND (x.banking_status = '0' OR x.banking_status = '6' )",
    'query_fetch'  => " ",
    'query_append' => " ",
  ],          
  'report_approve' => [
    'label'        => 'APPROVE',
    'badge_count'  => isset($report_approve_total) ? $report_approve_total : 0,
    'header'       => '<b>All Approve FNF Manual Payment Report List</b>',
    'condition'    => in_array($lo_type, $report_menu),
    'view_type'    => 'show',
    'query_cond'   => " AND x.banking_status = '1' ",
    'query_fetch'  => " ",
    'query_append' => " ",
  ],
  'report_hold' => [
    'label'        => 'HOLD',
    'badge_count'  => isset($report_hold_total) ? $report_hold_total : 0,
    'header'       => '<b>All Hold FNF Manual Payment Report List</b>',
    'condition'    => in_array($lo_type, $report_menu),
    'view_type'    => 'show',
    'query_cond'   => " AND x.banking_status = '4' ",
    'query_fetch'  => " ",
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
                      <a href="all_fnfmanualpay_list.php?lo_type=<?php echo $key . $view_param; ?>" aria-expanded="true">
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
                  onclick="downloadFile('fnfmanual_pdf.php', 'FNF_ManualPayment_pdf.pdf', {}, 'Download PDF');"><i
                    class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"
                  onclick="downloadFile('fnfmanual_excel.php', 'FNF_ManualPayment_Excel.csv', {}, 'Download Excel');"><i
                    class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top"
                  title="Download Excel with all field"
                  onclick="downloadFile('fnfmanual_allexcel.php', 'FNF_ManualPayment_all_Excel.csv', {}, 'Download All Excel');"><i
                    class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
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
                              echo '<option value="' . $fetch->id . '">' . $fetch->organisation . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="request_no" id="request_no" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--Request No--</option>
                            <?php
                              $reqQuery = "SELECT DISTINCT settlement_unique_id FROM hr_fnf_settlements WHERE settlement_unique_id IS NOT NULL AND settlement_unique_id != '' ORDER BY settlement_unique_id ASC";
                              $result = mysqli_query($con, $reqQuery);
                              while ($row = mysqli_fetch_object($result)) {
                                echo '<option value="' . htmlspecialchars($row->settlement_unique_id) . '">'
                                    . htmlspecialchars($row->settlement_unique_id) .
                                    '</option>';
                              }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="req_by" class="form-control select2" id="req_by"
                            onchange="load_data('',0)">
                            <option value="">--Request By--</option>
                            <?php echo getallEmployeeselectOption($con); ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="req_to" class="form-control select2" id="req_to"
                            onchange="load_data('',0)">
                            <option value="">--Request TO--</option>
                            <?php echo getallEmployeeselectOption($con); ?>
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
                          <select name="subproject" id="subproject" class="form-control-select_subproject select2" onchange="load_data('',0)">
                            <option  value="">--SUB PROJECT--</option>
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
                          <select name="ben_name" class="form-control select2" id="ben_name" onchange="load_data('',0)">
                            <option value="">--Beneficiary Name--</option>
                            <?php echo getallEmployeeselectOption($con); ?>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="account_no" id="account_no" class="form-control select2" onchange="load_data('',0)">
                              <option value="">--Beneficiary Account--</option>
                              <?php
                              $gstQuery = "SELECT id, account_no FROM fin_beneficiary_accuntdtls  WHERE subtype = '78' GROUP BY account_no ORDER BY account_no ASC";
                              $gstResult = mysqli_query($con, $gstQuery);

                              while ($gst = mysqli_fetch_object($gstResult)) {
                                  echo '<option value="' . $gst->account_no . '">' . htmlspecialchars($gst->account_no) . '</option>';
                              }
                              ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="ben_bank" id="ben_bank" class="form-control select2" onchange="load_data('',0)">
                              <option value="">--Beneficiary Bank--</option>
                              <?php
                              $gstQuery = "SELECT id, banknm FROM fin_beneficiary_accuntdtls WHERE subtype = '78' GROUP BY banknm ORDER BY banknm ASC";
                              $gstResult = mysqli_query($con, $gstQuery);

                              while ($gst = mysqli_fetch_object($gstResult)) {
                                  echo '<option value="' . $gst->banknm . '">' . htmlspecialchars($gst->banknm) . '</option>';
                              }
                              ?>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="ben_bran" id="ben_bran" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--Bank Branch--</option>
                            <?php
                            $gstQuery = "SELECT id, branchnam FROM fin_beneficiary_accuntdtls WHERE subtype = '78' GROUP BY branchnam ORDER BY branchnam ASC";
                            $gstResult = mysqli_query($con, $gstQuery);

                            while ($gst = mysqli_fetch_object($gstResult)) {
                                echo '<option value="' . $gst->branchnam . '">' . htmlspecialchars($gst->branchnam) . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="ifscode" id="ifscode" class="form-control select2" onchange="load_data('',0)">
                              <option value="">--Ifsc Code--</option>
                              <?php
                              $gstQuery = "SELECT id, domtic_ifsc FROM fin_beneficiary_accuntdtls WHERE subtype = '78' GROUP BY domtic_ifsc ORDER BY domtic_ifsc ASC";
                              $gstResult = mysqli_query($con, $gstQuery);

                              while ($gst = mysqli_fetch_object($gstResult)) {
                                  echo '<option value="' . $gst->domtic_ifsc . '">' . htmlspecialchars($gst->domtic_ifsc) . '</option>';
                              }
                              ?>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="ben_code" id="ben_code" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--Beneficiary Code	--</option>
                            <?php
                            $gstQuery = "SELECT id, benecode FROM fin_beneficiary_accuntdtls WHERE subtype = '78' GROUP BY benecode ORDER BY benecode ASC";
                            $gstResult = mysqli_query($con, $gstQuery);

                            while ($gst = mysqli_fetch_object($gstResult)) {
                                echo '<option value="' . $gst->benecode . '">' . htmlspecialchars($gst->benecode) . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="status" class="form-control select2"  id="status" onchange="load_data()">
                            <option value=''>---Approval Status---</option>
                            <option value="'0','2'">Pending</option>
                            <option value="1">Approved</option>
                            <option value="4">Hold</option>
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
                      <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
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
                            <th id="org" class="text-center sorting">Organisation Name</th>
                            <th id="req_no" class="text-center sorting">Request No</th>
                            <th id="reqby" class="text-center sorting">Request By</th>  
                            <th id="reqdate" class="text-center sorting">Request Date</th>  
                            <th id="remark" class="text-center sorting">Purpose</th>                          
                            <th id="reqto" class="text-center sorting">Request To</th>
                            <th id="pro" class="text-center sorting">Project</th> 
                            <th id="subpro" class="text-center sorting">Sub Project</th>
                            <th id="totalamt" class="text-center sorting">Total Amount</th>
                            <th id="bennm" class="text-center sorting">Beneficiary Name</th>
                            <th id="benacc" class="text-center sorting">Beneficiary Account</th>
                            <th id="benbank" class="text-center sorting">Beneficiary Bank</th>
                            <th id="benbrc" class="text-center sorting">Bank Branch</th>                  
                            <th id="ifsc" class="text-center sorting">IFSC Code</th>
                            <th id="bensub" class="text-center sorting">Beneficiary Sub Type</th>
                            <th id="ben_code" class="text-center sorting">Beneficiary Code</th>                          
                            <th id="status" class="text-center sorting">Status</th> 
                            <th id="stage" class="text-center sorting">Stage</th>                         
                            <th id="act" class="text-center sorting">Operations</th>                          
                          </tr>
                        </thead>
                        <tbody id="all_data">
                          <?php
                          if (isset($tabs[$current_tab]) && !empty($tabs[$current_tab]['condition'])){
                            $allquery = [$current_tab => "SELECT x.*,x.id as setid,bn.beneficiary_nm,bn.account_no,bn.banknm,bn.branchnam,bn.domtic_ifsc,bn.benecode, o.organisation, p.pname, sp.spname, emp.fullname AS createdby_name,n.fullname AS empname ,fn.department_id,fn.dsgntn,fn.totalprd,fn.noticeprd_apc,fn.noticeprd,fn.notice_deviation,fn.joindt,fn.regndt,fn.lastdt,d.dept_name,l.lname FROM hr_fnf_settlements x LEFT JOIN fin_fnf fn ON x.emp_id = fn.emp LEFT JOIN hr_department d ON d.id = fn.department_id LEFT JOIN hr_location l ON l.id = fn.location_id  LEFT JOIN prj_organisation o ON x.organization_id = o.id LEFT JOIN prj_project p ON x.project_id = p.id LEFT JOIN prj_subproject sp ON x.subproject_id = sp.id  LEFT JOIN mstr_emp emp ON emp.id = x.created_by LEFT JOIN mstr_emp n ON n.id = x.emp_id  LEFT JOIN fin_beneficiary_accuntdtls bn ON bn.beneficiary_nm = x.emp_id AND bn.subtype ='78' WHERE x.settlement_app_status ='1' AND x.payment_status = '0' {$tabs[$current_tab]['query_cond']}"];
                          }
                          $lo_type = isset($_GET['lo_type']) ? $_GET['lo_type'] : '';
                          $res = isset($allquery[$lo_type]) ? $allquery[$lo_type] : $allquery['my_tab'];

                          ?>
                        </tbody>                        
                      </table>
                    </div>                                                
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

    var tab = '<?= ($lo_type == '') ? 'my' : $lo_type; ?>';
    var page_current = 'all_fnfmanualpay_list_' + tab;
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

  function load_data(current = 1, start = 0) {
    localStorage.setItem("current", current);
    localStorage.setItem("start", start);

    //alert('fghj');
    $('#listing_tab td, #listing_tab th').show();
    $('.table_column_filter .toggles :checkbox').prop('checked', true);

    var tab = "<?= $lo_type; ?>";
    var page_current = 'all_gst_inout_list_' + tab;
    sessionStorage.setItem(page_current, current);

    var query             = "<?php echo $res; ?>";
    var pg_type           = $('#lo_type').val();
    var fromDate          = $("#from_date").val() || '';
    var toDate            = $("#to_date").val() || '';  
    var orgn              = $('#orgn').val();
    var project           = $('#project').val();
    var subproject        = $('#subproject').val();
    var req_by            = $('#req_by').val();
    var req_to            = $('#req_to').val();
    var ben_name          = $('#ben_name').val();
    var status            = $('#status').val();
    var request_no        = $('#request_no').val();
    var account_no        = $('#account_no').val();
    var ben_bank          = $('#ben_bank').val();
    var ben_bran          = $('#ben_bran').val();
    var ifscode           = $('#ifscode').val();
    var ben_code          = $('#ben_bran').val();
    var search_input_all  = $('#search_input_all').val().trim();
     //alert("Selected payee_id: " + payee_id);                  

    // ---------------- Filters ----------------
    
    if (fromDate != '' && toDate != '') query += " AND DATE(x.created_on) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
    if (orgn != '') query += " AND x.organization_id = '" + orgn + "' ";
    if (request_no != '') query += " AND x.settlement_unique_id = '" + request_no + "' ";    
    if (req_by != '') query += " AND x.created_by  = '" + req_by + "' ";
    if (req_to != '') query += " AND x.emp_id  = '" + req_by + "' ";
    if (project != '') query += " AND x.project_id  = '" + project + "' ";
    if (subproject != '') query += " AND x.subproject_id  = '" + subproject + "' ";
    if (account_no != '') query += " AND bn.account_no  = '" + account_no + "' ";
    if (ben_bank != '') query += " AND bn.banknm  = '" + ben_bank + "' ";
    if (ben_bran != '') query += " AND bn.branchnam  = '" + ben_bran + "' ";
    if (ben_name != '') query += " AND x.emp_id  = '" + ben_name + "' ";
    if (ben_code != '') query += " AND bn.benecode  = '" + ben_code + "' ";
    if (ifscode != '') query += " AND bn.domtic_ifsc  = '" + ifscode + "' ";

    if (status == "'0','2'") {
        query += " AND x.banking_status IN (0,2) ";
    } else if (status != "") {
        query += " AND x.banking_status = '" + status + "' ";
    }
        
    // console.log("Final Query: " + query);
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
          "OR LOWER(p.pname) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(sp.spname) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(x.settlement_unique_id) LIKE LOWER('%" + search_input_all + "%') " + 
          "OR LOWER(x.settlement_remark) LIKE LOWER('%" + search_input_all + "%') " +         
          "OR LOWER(emp.fullname) LIKE LOWER('%" + search_input_all + "%') " + 
          "OR LOWER(n.fullname) LIKE LOWER('%" + search_input_all + "%') " + 
          "OR LOWER(x.final_amount) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(bn.account_no) LIKE LOWER('%" + search_input_all + "%') " + 
          "OR LOWER(bn.banknm) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(bn.branchnam) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(bn.domtic_ifsc) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(bn.benecode) LIKE LOWER('%" + search_input_all + "%') " +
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
    if (field === 'req_no') {
      query += " ORDER BY x.settlement_unique_id";
    }
    if (field === 'reqdate') {
      query += " ORDER BY x.created_on";
    }
    if (field === 'remark') {
      query += " ORDER BY x.settlement_remark";
    }
    if (field === 'reqto') {
      query += " ORDER BY n.fullname";
    }
    if (field === 'bennm') {
      query += " ORDER BY n.fullname";
    }
    if (field === 'pro') {
      query += " ORDER BY p.pname";
    }
    if (field === 'subpro') {
      query += " ORDER BY sp.spname";
    }
    if (field === 'totalamt') {
      query += " ORDER BY x.final_amount";
    }
    if (field === 'benacc') {
      query += " ORDER BY bn.account_no";
    }
    if (field === 'benbank') {
      query += " ORDER BY bn.banknm";
    }
    if (field === 'benbrc') {
      query += " ORDER BY bn.branchnam";
    }
    if (field === 'ifsc') {
      query += " ORDER BY bn.domtic_ifsc";
    }
    if (field === 'ben_code') {
      query += " ORDER BY bn.benecode";
    }
    if (field === 'reqby') {
      query += " ORDER BY emp.fullname";
    }
    if (field === 'req_on') {
      query += " ORDER BY x.created_on";
    }
    
    if (field == 'id' || field == 'bensub' || field == 'status' || field == 'stage' || field == 'act') {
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
  var fnf_tab  = (lo_type === 'all') ? 'all' :
    (lo_type === 'pending') ? 'pending' :
    (lo_type === 'hold') ? 'hold' :
    (lo_type === 'report_all') ? 'report_all' :
    (lo_type === 'report_approve') ? 'report_approve' :
    (lo_type === 'report_pending') ? 'report_pending' :
    (lo_type === 'report_hold') ? 'report_hold' :
    (lo_type === '') ? 'all' :
    'other';

  // Set module_dtls based on the tab
  if (fnf_tab == 'all') {
    module_dtls = "finance/bank_payment/fnf_manualproces/all_fnfmanualpay_list.php?lo_type=all";
  } else if (fnf_tab == 'pending') {
    module_dtls = "finance/bank_payment/fnf_manualproces/all_fnfmanualpay_list.php?lo_type=pending";
  } else if (fnf_tab == 'hold') {
    module_dtls = "finance/bank_payment/fnf_manualproces/all_fnfmanualpay_list.php?lo_type=hold";
  } else if (fnf_tab == 'report_all') {
    module_dtls = "finance/bank_payment/fnf_manualproces/all_fnfmanualpay_list.php?lo_type=report_all";
  } else if (fnf_tab == 'report_approve') {
    module_dtls = "finance/bank_payment/fnf_manualproces/all_fnfmanualpay_list.php?lo_type=report_approve";
  } else if (fnf_tab == 'report_pending') {
    module_dtls = "finance/bank_payment/fnf_manualproces/all_fnfmanualpay_list.php?lo_type=report_pending";
  } else if (fnf_tab == 'report_hold') {
    module_dtls = "finance/bank_payment/fnf_manualproces/all_fnfmanualpay_list.php?lo_type=report_hold";
  }

  var module          = "Finance";
  var sub_module      = "Bank Payment";
  var sub_sub_module  = "Manual Payment";
  var sub_sub_module2 = "FNF Manual Payment Process";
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
    xhr.open('POST', "<?php echo SITE_URL; ?>/basic/finance/bank_payment/fnf_manualproces/" + endpoint, true);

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


