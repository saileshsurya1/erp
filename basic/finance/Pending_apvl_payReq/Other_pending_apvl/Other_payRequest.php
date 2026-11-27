<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
require_once('../../../new_header.php');

$sessionid = $_SESSION['ERP_SESS_ID'];

$presentDt = date('Y-m-d');
?>
<?php $ttype = isset($_GET['tab_type']) ? $_GET['tab_type'] : 'pending';
?>
<style type="text/css">
   .toggles {
      display: flex;
      flex-direction: column;
      position: absolute;
      background: #efefef;
      min-width: 200px;
      padding: 10px 20px;
      border-radius: 10px;
      right: 0;
      box-shadow: 0 10px 20px -10px rgba(0, 0, 0, 0.1);
   }

   .table_column_filter {
      right: 0;
      padding: 0;
      box-shadow: unset;
      border: unset;
      top: 60px;
      position: absolute;
      z-index: 9999;
      display: none;
   }

   .table_column_filter.open {
      display: block;
   }

   /**.table_column_filter */
   .table_column_filter .toggles input {
      margin: 0;
      margin-right: 10px;
   }

   .table_column_filter .toggles span {
      font-size: 12px;
   }

   #Other_pay_req th.actv,
   #Other_pay_req td.actv {
      display: table-cell;
   }

   #alltab .table-responsive {
      overflow-x: unset !important;
   }

   #Other_pay_req thead {
      position: sticky;
      top: 50px;
      z-index: 999;
      background: #f9f9f9;
   }

   @media (min-width: 320px) and (max-width: 480px) {
      #Other_pay_req thead {
         position: sticky;
         top: 0px;
         z-index: 999;
         background: #f9f9f9;
      }

      .top-sec {
         margin-top: 30%;
      }
   }
</style>
<title>Other Payment Pending Report: Suryam Group</title>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<div id="page-wrapper">
   <section class="top-sec animatePageIn" id="pageContent">
      <input type="hidden" name="sessionid" id="sessionid" value="<?php echo $sessionid ?>">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
            <div class="panel tabbed-panel panel-info">
               <div class="panel-heading clearfix p-0">
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                     <?php
                     if (!isset($_GET['tab_type'])) {
                        $bgc = '#007BFF; color:black';
                        $atv = 'active';
                     } else {
                        $bgc = 'white';
                        $atv = '';
                     }
                     ?>
                     <?php
                     if (isset($ttype) && $ttype == "hld") {
                        $hgc = '#007BFF; color:black';
                        $hatv = 'active';
                     } else {
                        $hgc = 'white ';
                        $hatv = '';
                     }

                     if (isset($ttype) && $ttype == "urgent") {
                        $ugc = '#007BFF; color:black';
                        $uatv = 'active';
                     } else {
                        $ugc = 'white ';
                        $uatv = '';
                     }

                     $url = "finance/Pending_apvl_payReq/Other_pending_apvl/Other_payRequest.php";
                     $menuid = getMenuById($con, $url);
                     $table = 'fin_all_pay_request';  // main table
                     $field = 'payreq_status'; // main table approval status filed name
                     $field2 = 'current_aprvl_stage'; // main table curent approval status filed name
                     $crt_empid = 'payreq_by_id';  // creator employee id   // not necessarily
                     $historytable = 'fin_payreq_aprvl_msg';  // history table name 
                     $typefield = 'request_for';
                     $typevalue = 'Others';
                     $sub_prjvar = 'sub_prj';
                     $dtlsrefidcol = "payreqid";
                     $dtlsstatuscol = "payreq_status";
                     $dtlsapprovercol = "stat_msg_by";
                     $tblid = 'pay_request_id';
                     $amntfield = "payreq_amt";
                     $stageColNmHistory = "reqaprvstg";
                     $orgnid_nm = "organisation_id";
                     $condition = "AND emergency_pay = '0' AND payment_type = '1'";
                     $condition1 = "AND emergency_pay = '1' AND payment_type = '1'";
                     $ld = gettotal_otherpaymentcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm, $condition);

                     $count = $ld[0];
                     $ur_ld = gettotal_otherpaymentcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm, $condition1);

                     $ur_count = $ur_ld[0];
                     $sql = "select a.* FROM `fin_all_pay_request` a LEFT JOIN fin_payreq_aprvl_msg w ON w.payreqid = a.pay_request_id where a.payreq_status='4' AND w.stat_msg_by = '" . $sessionid . "' AND w.payreq_status='4' AND a.request_for = 'Others' AND a.payment_type = '1'";
                     $res3 = mysqli_query($con, $sql);
                     $Hldcount = mysqli_num_rows($res3);

                     ?>
                     <ul class="nav nav-tabs">
                        <li class="p-1 pb-0 <?php echo $atv; ?><?php echo ($tab_type == 'all') ? 'active' : ''; ?>"><a href="Other_payRequest.php" onclick="getPagination('10')" style="border: 1px solid <?php echo  $bgc; ?>;border-bottom: none;">Payment Assignment <span class="badge badge-pill badge-primary "> <?php echo $count; ?> </span></a></li>
                        <li class="p-1 pb-0 <?php echo $uatv; ?><?php echo ($tab_type == 'urgent') ? 'active' : ''; ?>"><a href="Other_payRequest.php?tab_type=urgent" onclick="getPagination('9')" style="border: 1px solid <?php echo  $ugc; ?>;border-bottom: none;">Urgent Other Payment <span class="badge badge-pill badge-primary "> <?php echo $ur_count; ?> </span></a></li>
                        <li class="p-1 pb-0 <?php echo $hatv; ?><?php echo ($tab_type == 'hld') ? 'active' : ''; ?>"><a href="Other_payRequest.php?tab_type=hld" onclick="getPagination('4')" style="border: 1px solid <?php echo  $hgc; ?>;border-bottom: none;">Hold <span class="badge badge-pill badge-primary "> <?php echo $Hldcount; ?> </span></a></li>
                     </ul>
                  </div>
                  <div class="col-lg-4 col-md-3 col-sm-3 col-xs-12">
                     <h4 class="m-0 mt-1 pt-1 text-center">
                        <?php if (!isset($_GET['tab_type'])) { ?>
                           Other Payment Request Pending List
                        <?php } else { ?>
                           Other Payment Request Hold List
                        <?php } ?>
                     </h4>
                  </div>
                  <div class=" col-lg-4 col-md-8 col-sm-6 col-xs-12 panel-title pull-right p-0">
                     <div style="margin-left: auto; width:fit-content;">
                        <input type="hidden" id="tabValue" value="">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadpdf()" id="datapdfformat" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel()" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcelall()" title="Download Excel With all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                     </div>
                  </div>
               </div>
               <div class="panel-body p-0">
                  <div class="tab-content">
                     <div class="tab-pane fade active in" id="alltab">
                        <div class="panel-heading">
                           <div class="row">
                              <div class="form-row">
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <div class="input-group date">
                                          <input type="text" name="from_date" class="form-control " id="from_date" value="" placeholder="From Date">
                                          <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <div class="input-group date">
                                          <input type="text" name="to_date" class="form-control" id="to_date" value="" placeholder="To Date" onblur="getDatasp('1', '0','')">
                                          <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                          </span>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <select name="req_no" id="req_no" class="form-control select2" onChange="getDatasp('1', '0','')">
                                          <option class="w3-opacity" value="">Request No</option>
                                          <?php
                                          $reqno_list = mysqli_query($con, "SELECT DISTINCT id,pr_num FROM fin_all_pay_request WHERE request_for='Others' ORDER BY id ASC");
                                          while ($req_no = mysqli_fetch_object($reqno_list)) {
                                             echo "<option value='{$req_no->pr_num}'>{$req_no->pr_num}</option>";
                                          }
                                          ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <select name="organisation" id="organisation" class="form-control select2" onChange="getDatasp('1', '0','')">
                                          <option class="w3-opacity" value="">Organisation</option>
                                          <?php
                                          $organisation_list = mysqli_query($con, "SELECT id,organisation FROM prj_organisation ORDER BY `organisation` ASC");
                                          while ($org = mysqli_fetch_object($organisation_list)) {
                                             echo "<option value='{$org->id}'>{$org->organisation}</option>";
                                          }
                                          ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <select name="debtor" id="debtor" class="form-control select2" onChange="getDatasp('1', '0',''); getName(this.value)">
                                          <option class="w3-opacity" value="">Head</option>
                                          <?php
                                          $debt_list = mysqli_query($con, "SELECT id,subtypenm FROM fin_grouping_subtype  WHERE status='1' AND lnkwith!='Indivisual' AND lnkwith!='' ORDER BY subtypenm ASC");
                                          while ($debt = mysqli_fetch_object($debt_list)) {
                                             echo "<option value='{$debt->id}'>{$debt->subtypenm}</option>";
                                          }
                                          ?>
                                       </select>
                                    </div>
                                 </div>

                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <select name="reqby" id="reqby" class="form-control select2" onChange="getDatasp('1', '0','')">
                                          <option class="w3-opacity" value="">Request By</option>
                                          <?php echo getEmployeeselectOption($con); ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <select name="reqamnt" id="reqamnt" class="form-control select2" onChange="getDatasp('1', '0','')">
                                          <option class="w3-opacity" value="">Request Amount</option>
                                          <?php
                                          $amnt_list = mysqli_query($con, "SELECT id,payreq_amt FROM fin_all_pay_request WHERE request_for='Others' GROUP BY payreq_amt ");
                                          while ($amnt = mysqli_fetch_object($amnt_list)) {
                                             echo "<option value='{$amnt->payreq_amt}'>{$amnt->payreq_amt}</option>";
                                          }
                                          ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <select name="project" id="project" class="form-control select2" onChange="getDatasp('1', '0','')">
                                          <option value="">Project </option>
                                          <?php
                                          $gstqry = "SELECT id,pname FROM prj_project ORDER BY pname ASC";
                                          $fetchgstqry = mysqli_query($con, $gstqry);

                                          while ($getgstin = mysqli_fetch_object($fetchgstqry)) {
                                             echo '<option value="' .
                                                $getgstin->id .
                                                '">' .
                                                $getgstin->pname .
                                                "</option>";
                                          }
                                          ?>
                                       </select>
                                    </div>
                                 </div>

                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <select name="subproj" id="subproj" class="form-control select2" onChange="getDatasp('1', '0','')">
                                          <option value="">Sub Project </option>
                                          <?php
                                          $gstqry = "SELECT id,spname FROM prj_subproject ORDER BY spname ASC";
                                          $fetchgstqry = mysqli_query($con, $gstqry);

                                          while ($getgstin = mysqli_fetch_object($fetchgstqry)) {
                                             echo '<option value="' .
                                                $getgstin->id .
                                                '">' .
                                                $getgstin->spname .
                                                "</option>";
                                          }
                                          ?>
                                       </select>
                                    </div>
                                 </div>

                                 <!--Sreedhar Code New-->
                                 <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1" id="SubFilterList">
                                    </div>
                                 </div>


                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group input-group mb-0">
                                       <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="mstSurp('', 0,'1')">
                                       <span class="input-group-btn">
                                          <button class="btn btn-primary" type="button" onClick="getDatasp('', 0,'1')">
                                             <i class="fa-solid fa-magnifying-glass"></i>
                                          </button>
                                       </span>
                                    </div>
                                 </div>
                                 <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12 ">
                                    <select class="form-control" name="maxRow" id="maxRows" onChange="getDatasp('1', '0','')">
                                       <option value="10">10</option>
                                       <option value="25">25</option>
                                       <option value="50">50</option>
                                       <option value="100">100</option>
                                       <option value="200">200</option>
                                       <option value="5000">Show ALL Rows</option>
                                    </select>
                                 </div>
                                 <div class="col-lg-1 col-md-12 col-sm-12 col-xs-12">
                                    <div class="pull-right">
                                       <a class="btn btn-bitbucket mr-1 pull-left" onclick="clearForm()"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                       <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                           </div>
                        </div>
                        <div class="table-responsive mystys" role="region" aria-labelledby="HeadersCol" tabindex="0" class="rowheaders">
                           <table class="table table-striped table-bordered table-hover w-100" id='Other_pay_req' style="margin-bottom:0px">
                              <thead class="bg-dark">
                                 <tr>
                                    <th id="Sl">Sl. No.</th>
                                    <th id="RequestNo">Request No</th>
                                    <th id="Organisation">Organisation</th>
                                    <th id="RequestBy" class="text-center">Request By</th>
                                    <th id="RequestDt">Request Date</th>
                                    <th id="RequestAmnt">Request Amount</th>
                                    <th id="debtorty">Head</th>
                                    <th id="">Party Name</th>
                                    <th id="ProjectNm">Project Name</th>
                                    <th id="SProjectNm">Sub-Project Name</th>
                                    <th id="Status">Status</th>
                                    <th id="Statusdetl">Status Details</th>
                                    <th id="Action">Action </th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php
                                 if ($ttype == 'pending') {
                                    $stats = "(a.`payreq_status` = '0' OR a.`payreq_status` = '2')";
                                    $url = 'finance/Pending_apvl_payReq/Other_pending_apvl/Other_payRequest.php';
                                    $menuid = getMenuById($con, $url);
                                    $sessionid = $_SESSION['ERP_SESS_ID'];
                                    $sql = "select s.id as mainparentid,s.menu_id as menuid,m.id as detailstableid,m.is_parallel,m.stage_no as stage_no,d.id as employeetableid,d.emp_id as employeeid,m.min_amt,m.max_amt from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '" . $menuid . "' AND d.emp_id = '" . $sessionid . "'";

                                    $res = mysqli_query($con, $sql);
                                    $stage_details = mysqli_fetch_object($res);
                                    $stage_no = $stage_details->stage_no;
                                    $prllel_id = $stage_details->is_parallel;
                                    $min_amnt = $stage_details->min_amt;
                                    $max_amnt = $stage_details->max_amt;
                                    $totalapprovalstage =  getTotalapprovalstage($con, $menuid, $min_amnt, $max_amnt);
                                    if ($stage_no == 0) {
                                       if ($prllel_id == '1') {

                                          $stagevalue = $totalapprovalstage - 1;
                                          $result1 = "SELECT a.*,d.id as empid,b.pname,c.spname FROM fin_all_pay_request a  LEFT JOIN mstr_emp d ON (a.payreq_by_id = d.id) LEFT JOIN prj_organisation e ON (a.organisation_id=e.id) LEFT JOIN fin_payment_request_others x ON (x.payreq_id = a.pay_request_id) LEFT JOIN prj_project b ON (x.prjid = b.id) LEFT JOIN prj_subproject c ON (x.subprj_id = c.id) LEFT JOIN fin_grouping_subtype y ON (x.othrhead = y.id) WHERE a.request_for='Others' AND a.emergency_pay = '0' AND a.payment_type = '1' AND $stats AND  (current_aprvl_stage = '" . $stagevalue . "' OR current_aprvl_stage < '" . $stagevalue . "') ";
                                       } else {
                                          $result1 = "SELECT a.*,d.id as empid,b.pname,c.spname FROM fin_all_pay_request a  LEFT JOIN mstr_emp d ON (a.payreq_by_id = d.id) LEFT JOIN prj_organisation e ON (a.organisation_id=e.id) LEFT JOIN fin_payment_request_others x ON (x.payreq_id = a.pay_request_id) LEFT JOIN prj_project b ON (x.prjid = b.id) LEFT JOIN prj_subproject c ON (x.subprj_id = c.id) LEFT JOIN fin_grouping_subtype y ON (x.othrhead = y.id) WHERE a.request_for='Others' AND a.emergency_pay = '0' AND a.payment_type = '1' AND $stats";
                                       }
                                    } else {
                                       if ($prllel_id == '1') {
                                          $result1 = "SELECT a.*,d.id as empid,b.pname,c.spname FROM fin_all_pay_request a LEFT JOIN mstr_emp d ON (a.payreq_by_id = d.id) LEFT JOIN prj_organisation e ON (a.organisation_id=e.id) LEFT JOIN fin_payment_request_others x ON (x.payreq_id = a.pay_request_id) LEFT JOIN prj_project b ON (x.prjid = b.id) LEFT JOIN prj_subproject c ON (x.subprj_id = c.id)  LEFT JOIN fin_grouping_subtype y ON (x.othrhead = y.id) WHERE a.request_for='Others' AND a.emergency_pay = '0' AND a.payment_type = '1' AND $stats ";
                                       } else {
                                          $result1 = "SELECT a.*,d.id as empid,b.pname,c.spname FROM fin_all_pay_request a  LEFT JOIN mstr_emp d ON (a.payreq_by_id = d.id) LEFT JOIN prj_organisation e ON (a.organisation_id=e.id) LEFT JOIN fin_payment_request_others x ON (x.payreq_id = a.pay_request_id) LEFT JOIN prj_project b ON (x.prjid = b.id) LEFT JOIN prj_subproject c ON (x.subprj_id = c.id) LEFT JOIN fin_grouping_subtype y ON (x.othrhead = y.id) WHERE a.request_for='Others' AND a.emergency_pay = '0' AND a.payment_type = '1' AND $stats ";
                                       }
                                    }
                                 } else if ($ttype == 'urgent') {
                                    $stats = "(a.`payreq_status` = '0' OR a.`payreq_status` = '2')";
                                    $url = 'finance/Pending_apvl_payReq/Other_pending_apvl/Other_payRequest.php';
                                    $menuid = getMenuById($con, $url);
                                    $sessionid = $_SESSION['ERP_SESS_ID'];
                                    $sql = "select s.id as mainparentid,s.menu_id as menuid,m.id as detailstableid,m.is_parallel,m.stage_no as stage_no,d.id as employeetableid,d.emp_id as employeeid,m.min_amt,m.max_amt from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '" . $menuid . "' AND d.emp_id = '" . $sessionid . "'";

                                    $res = mysqli_query($con, $sql);
                                    $stage_details = mysqli_fetch_object($res);
                                    $stage_no = $stage_details->stage_no;
                                    $prllel_id = $stage_details->is_parallel;
                                    $min_amnt = $stage_details->min_amt;
                                    $max_amnt = $stage_details->max_amt;
                                    $totalapprovalstage =  getTotalapprovalstage($con, $menuid, $min_amnt, $max_amnt);
                                    if ($stage_no == 0) {
                                       if ($prllel_id == '1') {

                                          $stagevalue = $totalapprovalstage - 1;
                                          $result1 = "SELECT a.*,d.id as empid,b.pname,c.spname FROM fin_all_pay_request a  LEFT JOIN mstr_emp d ON (a.payreq_by_id = d.id) LEFT JOIN prj_organisation e ON (a.organisation_id=e.id) LEFT JOIN fin_payment_request_others x ON (x.payreq_id = a.pay_request_id) LEFT JOIN prj_project b ON (x.prjid = b.id) LEFT JOIN prj_subproject c ON (x.subprj_id = c.id) LEFT JOIN fin_grouping_subtype y ON (x.othrhead = y.id) WHERE a.request_for='Others' AND a.emergency_pay = '1' AND a.payment_type = '1' AND $stats AND  (current_aprvl_stage = '" . $stagevalue . "' OR current_aprvl_stage < '" . $stagevalue . "') ";
                                       } else {
                                          $result1 = "SELECT a.*,d.id as empid,b.pname,c.spname FROM fin_all_pay_request a  LEFT JOIN mstr_emp d ON (a.payreq_by_id = d.id) LEFT JOIN prj_organisation e ON (a.organisation_id=e.id) LEFT JOIN fin_payment_request_others x ON (x.payreq_id = a.pay_request_id) LEFT JOIN prj_project b ON (x.prjid = b.id) LEFT JOIN prj_subproject c ON (x.subprj_id = c.id) LEFT JOIN fin_grouping_subtype y ON (x.othrhead = y.id) WHERE a.request_for='Others' AND a.emergency_pay = '1' AND a.payment_type = '1' AND $stats";
                                       }
                                    } else {
                                       if ($prllel_id == '1') {
                                          $result1 = "SELECT a.*,d.id as empid,b.pname,c.spname FROM fin_all_pay_request a LEFT JOIN mstr_emp d ON (a.payreq_by_id = d.id) LEFT JOIN prj_organisation e ON (a.organisation_id=e.id) LEFT JOIN fin_payment_request_others x ON (x.payreq_id = a.pay_request_id) LEFT JOIN prj_project b ON (x.prjid = b.id) LEFT JOIN prj_subproject c ON (x.subprj_id = c.id)  LEFT JOIN fin_grouping_subtype y ON (x.othrhead = y.id) WHERE a.request_for='Others' AND a.emergency_pay = '1' AND a.payment_type = '1' AND $stats ";
                                       } else {
                                          $result1 = "SELECT a.*,d.id as empid,b.pname,c.spname FROM fin_all_pay_request a  LEFT JOIN mstr_emp d ON (a.payreq_by_id = d.id) LEFT JOIN prj_organisation e ON (a.organisation_id=e.id) LEFT JOIN fin_payment_request_others x ON (x.payreq_id = a.pay_request_id) LEFT JOIN prj_project b ON (x.prjid = b.id) LEFT JOIN prj_subproject c ON (x.subprj_id = c.id) LEFT JOIN fin_grouping_subtype y ON (x.othrhead = y.id) WHERE a.request_for='Others' AND a.emergency_pay = '1' AND a.payment_type = '1' AND $stats ";
                                       }
                                    }
                                 } else if ($ttype == 'hld') {
                                    $result1 = "SELECT a.*,d.id as empid,b.pname,c.spname FROM fin_all_pay_request a LEFT JOIN mstr_emp d ON (a.payreq_by_id = d.id) LEFT JOIN prj_organisation e ON (a.organisation_id=e.id) LEFT JOIN fin_payreq_aprvl_msg w ON (w.payreqid = a.pay_request_id) LEFT JOIN fin_payment_request_others x ON (x.payreq_id = a.pay_request_id) LEFT JOIN prj_project b ON (x.prjid = b.id) LEFT JOIN prj_subproject c ON (x.subprj_id = c.id) LEFT JOIN fin_grouping_subtype y ON (x.othrhead = y.id) WHERE a.payreq_status='4' AND w.stat_msg_by = '$sessionid' AND w.payreq_status='4' AND a.request_for = 'Others' AND a.payment_type = '1' ";
                                 }
                                 ?>
                              </tbody>
                           </table>
                        </div>
                        <div id="rows_count"></div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
   <!-- Modal -->
</div>
<?php require_once('../../../new_footer.php'); ?>
<script>
   $(document).ready(function() {

      let th = $('#Other_pay_req th').map(function() {
         return $(this).text();
      }).get();
      $('.table_column_filter .toggles').append(
         $.map(th, function(ele) {
            return `<label>
                               <input type="checkbox" value="${ele}">
                               <span>${ele}</span>
                           </label>`;
         }).join('')
      );
      $('.table_column_filter .toggles :checkbox').prop('checked', true);
      let $form = $('.table_column_filter .toggles :checkbox');

      function toggleColumn(event) {
         let value = event.target.value;
         let status = event.target.checked;
         if (value == 'all') {
            if (status) {
               $('#Other_pay_req td, #Other_pay_req th').show();
               $('.table_column_filter .toggles :checkbox').prop('checked', true);
            } else {
               $('#Other_pay_req td, #Other_pay_req th').hide();
               $('.table_column_filter .toggles :checkbox').prop('checked', false);
            }
            $('#Other_pay_req td, #Other_pay_req th').toggle(status);
         } else {
            $('#Other_pay_req td:nth-child(' + (th.indexOf(value) + 1) + '), #Other_pay_req th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
         }
      }
      $form.on('change', toggleColumn);
      var genType = getParameterByName('tab_type') || 'all';
      var intValue = getTabValueByGenType(genType);

      getPagination(intValue);

      function getPagination(intValue) {
         $("#tabValue").val(intValue);
         // Additional code related to pagination...
      }

      function getParameterByName(name, url) {
         if (!url) url = window.location.href;
         name = name.replace(/[\[\]]/g, '\\$&');
         var regex = new RegExp('[?&]' + name + '(=([^&#]*)|&|#|$)'),
            results = regex.exec(url);
         if (!results) return null;
         if (!results[2]) return '';
         return decodeURIComponent(results[2].replace(/\+/g, ' '));
      }

      function getTabValueByGenType(genType) {
         switch (genType) {
            case 'hld':
               return '4';
            case 'urgent':
               return '9';
            default:
               return '10'; // Default to 'all'
         }
      }

   });
   $(".table_filtericon").click("on", function() {
      $(".table_column_filter").toggleClass("open");
   });
</script>
<script>
   var ttype = "<?php echo isset($_GET['tab_type']) ? $_GET['tab_type'] : ''; ?>";
   if (ttype == "") {
      ttype = 'all'
   }

   function mstSurp(current, start, typeS) {
      var altbsurch = $("#altbsurch").val();
      if (altbsurch === null || altbsurch === undefined || altbsurch === '') {
         getDatasp(current, start, typeS);
      } else {
         var len = altbsurch.length;
         if (len === 3 || len >= 3) {
            getDatasp(current, start, typeS);
         }
      }
   }

   //   Sreedhar New work 21-08-2026
   $(document).on('change', '#nm', function() {
      getDatasp('1', '0', '')
   });

   function getName(ityp) {
      if (ityp != "") {
         $.ajax({
            url: '../../AdjustmentAll/getDetailsField.php',
            data: {
               action: "getnm",
               ityp: ityp,
            },
            type: 'POST',
            success: function(response) {
               $('#SubFilterList').html(response);
               $('#SubFilterList select').select2();
            }
         });
      } else {
         $('#SubFilterList').html('');
      }
   }
   // Ended hear sreedhar

   function clearForm() {
      location.reload();

   }
   //for excel & pdf
   function getPagination(intValue) {
      $("#tabValue").val(intValue);
   }

   function downloadexcel() {
      var query = "<?php echo $result1; ?>";
      var tabValue = $('#tabValue').val();
      var req_no = $('#req_no').val();
      var date1 = $("#from_date").val();
      var fromDate = date1.split("-").reverse().join("/");
      var date2 = $("#to_date").val();
      var toDate = date2.split("-").reverse().join("/");
      var organisation = $("#organisation").val();
      var reqby = $("#reqby").val();
      var project = $('#project').val();
      var subproj = $('#subproj').val();
      var debtor = $('#debtor').val();
      var reqamnt = $('#reqamnt').val();
      var search_input_all = $('#altbsurch').val();

      var prtculrsNM = $("#nm").length ? $("#nm").val() : "";

      if (prtculrsNM != '') {
         query += " AND x.prtclr = '" + prtculrsNM + "' ";
      }


      window.location.replace("<?php echo SITE_URL; ?>/basic/finance/Pending_apvl_payReq/Other_pending_apvl/Other_payRequest_excel.php?query=" + query + "&tabValue=" + tabValue + "&req_no=" + req_no + "&fromDate=" + fromDate + "&toDate=" + toDate + "&organisation=" + organisation + "&reqby=" + reqby + "&project=" + project + "&subproj=" + subproj + "&debtor=" + debtor + "&reqamnt=" + reqamnt + "&prtculrsNM=" + prtculrsNM + "&search_input_all=" + search_input_all);

   }

   function downloadexcelall() {
      var query = "<?php echo $result1; ?>";
      var tabValue = $('#tabValue').val();
      var req_no = $('#req_no').val();
      var date1 = $("#from_date").val();
      var fromDate = date1.split("-").reverse().join("/");
      var date2 = $("#to_date").val();
      var toDate = date2.split("-").reverse().join("/");
      var organisation = $("#organisation").val();
      var reqby = $("#reqby").val();
      var project = $('#project').val();
      var subproj = $('#subproj').val();
      var debtor = $('#debtor').val();
      var reqamnt = $('#reqamnt').val();
      var search_input_all = $('#altbsurch').val();

      var prtculrsNM = $("#nm").length ? $("#nm").val() : "";

      if (prtculrsNM != '') {
         query += " AND x.prtclr = '" + prtculrsNM + "' ";
      }

      window.location.replace("<?php echo SITE_URL; ?>/basic/finance/Pending_apvl_payReq/Other_pending_apvl/Other_payRequest_excel_all.php?query=" + query + "&tabValue=" + tabValue + "&req_no=" + req_no + "&fromDate=" + fromDate + "&toDate=" + toDate + "&organisation=" + organisation + "&reqby=" + reqby + "&project=" + project + "&subproj=" + subproj + "&debtor=" + debtor + "&prtculrsNM=" + prtculrsNM + "&reqamnt=" + reqamnt + "&search_input_all=" + search_input_all);
   }

   function downloadpdf() {
      var query = "<?php echo $result1; ?>";
      var tabValue = $('#tabValue').val();
      var req_no = $('#req_no').val();
      var date1 = $("#from_date").val();
      var fromDate = date1.split("-").reverse().join("/");
      var date2 = $("#to_date").val();
      var toDate = date2.split("-").reverse().join("/");
      var organisation = $("#organisation").val();
      var reqby = $("#reqby").val();
      var project = $('#project').val();
      var subproj = $('#subproj').val();
      var debtor = $('#debtor').val();
      var reqamnt = $('#reqamnt').val();
      var search_input_all = $('#altbsurch').val();

      var prtculrsNM = $("#nm").length ? $("#nm").val() : "";

      if (prtculrsNM != '') {
         query += " AND x.prtclr = '" + prtculrsNM + "' ";
      }

      window.location.replace("<?php echo SITE_URL; ?>/basic/finance/Pending_apvl_payReq/Other_pending_apvl/Other_payRequest_pdf.php?query=" + query + "&tabValue=" + tabValue + "&req_no=" + req_no + "&fromDate=" + fromDate + "&toDate=" + toDate + "&organisation=" + organisation + "&reqby=" + reqby + "&project=" + project + "&subproj=" + subproj + "&debtor=" + debtor + "&prtculrsNM=" + prtculrsNM + "&reqamnt=" + reqamnt + "&search_input_all=" + search_input_all);
   }

   function handleDateSelection() {
      var startDate = document.getElementById("fdate").value;
      var endDate = document.getElementById("todate").value;
      getDatasp('', 0, '1');
   }

   function getDatasp(current, start, getType) {
      var query = "<?php echo $result1; ?>";
      var tabValue = $('#tabValue').val();
      var req_no = $('#req_no').val();
      var date1 = $("#from_date").val();
      var fromDate = date1.split("-").reverse().join("/");
      var date2 = $("#to_date").val();
      var toDate = date2.split("-").reverse().join("/");
      var organisation = $("#organisation").val();
      var reqby = $("#reqby").val();
      var project = $('#project').val();
      var subproj = $('#subproj').val();
      var debtor = $('#debtor').val();
      var reqamnt = $('#reqamnt').val();
      var search_input_all = $('#altbsurch').val();

      var prtculrsNM = $("#nm").length ? $("#nm").val() : "";

      if (prtculrsNM != '') {
         query += " AND x.prtclr = '" + prtculrsNM + "' ";
      }

      if (fromDate != '' && toDate != '') {
         query += " AND DATE(a.payreq_dt) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
      }
      if (req_no) {
         query += " AND a.pr_num = '" + req_no + "' ";
      }
      if (organisation) {
         query += " AND a.organisation_id = '" + organisation + "' ";
      }
      if (reqby) {
         query += " AND a.payreq_by_id  = '" + reqby + "' ";
      }
      if (project) {
         query += " AND a.project_id = '" + project + "' ";
      }
      if (subproj) {
         query += " AND a.sub_prj = '" + subproj + "' ";
      }
      if (debtor) {
         query += " AND y.id = '" + debtor + "' ";
      }
      if (reqamnt) {
         query += " AND a.payreq_amt = '" + reqamnt + "' ";
      }

      if (search_input_all != '') {
         var possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
         //var tables = ['prj_creditor','prj_supplier','prj_transport','prj_vendor','fin_customers','fin_gst_slab','mstr_emp'];
         var is_date = false;
         for (var i = 0; i < possible_formats.length; i++) {
            var format = possible_formats[i];
            var date = moment(search_input_all, format, true);
            if (date.isValid()) {
               var search_input_all1 = date.format('YYYY-MM-DD');
               query += " AND (DATE(a.payreq_dt) = '" + search_input_all1 + "')";

               is_date = true;
               break;
            }
         }
         if (!is_date) {
            query += " AND ( e.`organisation` LIKE '%" + search_input_all + "%' " +
               "OR d.fullname LIKE '%" + search_input_all + "%' " +
               "OR DATE_FORMAT(a.payreq_dt, '%d-%m-%Y') LIKE '%" + search_input_all + "%' " +
               "OR a.payreq_amt LIKE '%" + search_input_all + "%' " +
               "OR b.pname LIKE '%" + search_input_all + "%' " +
               "OR c.spname LIKE '%" + search_input_all + "%' " +
               "OR a.order_num LIKE '%" + search_input_all + "%' " +
               "OR a.pr_num LIKE '%" + search_input_all + "%' " +
               "OR y.subtypenm LIKE '%" + search_input_all + "%') ";
         }
      }

      var limit = $('#maxRows').val();
      $('#Other_pay_req td, #Other_pay_req th').show();
      $('.table_column_filter .toggles :checkbox').prop('checked', true);

      var pgNm = "otherpnd"
      if (start != "") {
         var start = "0";
      }

      var ascsortfield, ascsortfield, sortby, field = '';
      ascsortfield = $(".asc").attr('id');
      descsortfield = $(".desc").attr('id');
      if (ascsortfield) {
         sortby = " ASC";
         field = ascsortfield;
      } else if (descsortfield) {
         sortby = " DESC";
         field = descsortfield;
      } else {
         sortby = " ORDER BY a.`id` DESC ";
      }
      if (field == 'Sl') {
         query += " ORDER BY a.`id` ";
      } else if (field == 'RequestNo') {
         query += " ORDER BY a.`id` ";
      } else if (field == 'Organisation') {
         query += " ORDER BY e.organisation ";
      } else if (field == 'RequestBy') {
         query += " ORDER BY d.fullname ";
      } else if (field == 'RequestDt') {
         query += " ORDER BY a.payreq_dt ";
      } else if (field == 'RequestAmnt') {
         query += " ORDER BY a.`payreq_amt` ";
      } else if (field == 'debtorty') {
         query += " ORDER BY y.`subtypenm` ";
      } else if (field == 'ProjectNm') {
         query += " ORDER BY b.pname ";
      } else if (field == 'SProjectNm') {
         query += " ORDER BY c.spname ";
      } else if (field == 'Status') {
         query += " ORDER BY a.id ";
      } else if (field == 'Statusdetl') {
         query += " ORDER BY a.id ";
      } else if (field == 'Action') {
         query += " ORDER BY a.id ";
      }

      query += sortby;
      console.log(query);
      if (getType == '99' || getType == '999') { // 99 listting column excel  // 999 = all excel type

      } else {
         $.ajax({
            url: "Ajax_request_response_other.php",
            method: "POST",
            data: {
               query: query,
               page: current,
               limit: limit,
               pageName: pgNm,
               tabName: ttype,
               start: start
            },
            beforeSend: function() {
               $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
               var obj = jQuery.parseJSON(data);
               $('tbody').html(obj['tbl']);
               $('#rows_count').html(obj['pgHtml']);
            }
         })
      }

   }

   $('.date').datetimepicker({
      allowInputToggle: true,
      showClose: true,
      showClear: true,
      showTodayButton: true,
      format: 'DD-MM-YYYY',
      icons: {
         time: 'fa-sharp fa-solid fa-alarm-clock',
         date: 'fa-duotone fa-trash-can',
         up: 'fa fa-chevron-up',
         down: 'fa fa-chevron-down',
         previous: 'fa fa-chevron-left',
         next: 'fa fa-chevron-right',
         today: 'fa fa-chevron-up',
         clear: 'fa fa-trash',
         close: 'fa fa-close'
      },
   });

   function navPage(current) {
      $('li.page-item').removeClass('active');
      $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
      getDatasp(current, '');
   }
   $(document).ready(function() {
      getDatasp(1, '0', '');
      $('#Other_pay_req th').addClass('sorting');
   });
   $('#Other_pay_req th').on("click", function() {
      if ($(this).hasClass("desc")) {
         $('#Other_pay_req th').removeClass('desc');
         $('#Other_pay_req th').removeClass('asc');
         $(this).addClass('asc');
      } else {
         $('#Other_pay_req th').removeClass('desc');
         $('#Other_pay_req th').removeClass('asc');
         $(this).addClass('desc');
      }
      getDatasp(1, '0', '');
   });
</script>