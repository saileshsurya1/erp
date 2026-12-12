<?php
require_once('../../auth.php');
require_once('../../config.php');
error_reporting(E_ERROR | E_CORE_ERROR | E_COMPILE_ERROR | E_USER_ERROR | E_RECOVERABLE_ERROR | E_PARSE);

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
include('../../approvalmatrixfunction.php');
require_once('../../new_header.php');

$sessionid = $_SESSION['ERP_SESS_ID'];

$presentDt = date('Y-m-d');
?>
<?php $ttype = isset($_GET['tab_type']) ? $_GET['tab_type'] : 'all'; ?>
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

   #Opetr_rate_req th.actv,
   #Opetr_rate_req td.actv {
      display: table-cell;
   }

   #alltab .table-responsive {
      overflow-x: scroll;
   }

   #Opetr_rate_req thead {
      position: sticky;
      top: 1px;
      z-index: 999;
      background: #f9f9f9;
   }

   @media (min-width: 320px) and (max-width: 480px) {
      #Opetr_rate_req thead {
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
<title>My Individual Operator Rate: Suryam Group</title>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<div id="page-wrapper">
   <section class="top-sec animatePageIn" id="pageContent">
      <input type="hidden" name="sessionid" id="sessionid" value="<?php echo $sessionid ?>">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
            <div class="panel tabbed-panel panel-info">
               <div class="panel-heading clearfix p-0">
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                     <?php if (!(isset($_GET['tab_type'])) && $_GET['tab_type'] == "") {
                        $bgc = '#3e28a7';
                        $tc = 'white';
                        $atv = 'active';
                     } else {
                        $bgc = 'white';
                        $tc = '#3e28a7';
                        $atv = "";
                     } ?>
                     <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == "apprv") {
                        $abgc = '#28A745';
                        $atc = 'white';
                        $eatv = 'active';
                     } else {
                        $abgc = 'white';
                        $atc = '#28A745';
                        $eatv = "";
                     } ?>
                     <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == "reject") {
                        $rbgc = '#DC3545';
                        $ratc = 'white';
                        $ratv = 'active';
                     } else {
                        $rbgc = 'white';
                        $ratc = '#DC3545';
                        $ratv = "";
                     } ?>
                     <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == "recheck") {
                        $a_bg_col = '#17a2b8';
                        $a_col = 'white';
                        $a_active = 'active';
                     } else {
                        $a_bg_col = 'white';
                        $a_col = '#17a2b8';
                        $a_active = "";
                     } ?>
                     <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == "pending") {
                        $p_bg_col = '#ffc107';
                        $p_col = 'white';
                        $p_active = 'active';
                     } else {
                        $p_bg_col = 'white';
                        $p_col = '#ffc107';
                        $p_active = "";
                     } ?>
                     <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == "hld") {
                        $h_bg_col = '#6f42c1';
                        $h_col = 'white';
                        $h_active = 'active';
                     } else {
                        $h_bg_col = 'white';
                        $h_col = '#6f42c1';
                        $h_active = "";
                     } ?>
                     <?php
                        // 11-10-2026 start by sailesh
                        $all_result = mysqli_query($con, "SELECT COUNT(id) AS all_rate FROM fin_individual_operator_rate WHERE created_by = '$sessionid' AND is_renew = 1 ");
                        $total_all_results = mysqli_fetch_object($all_result);

                        $recheck = mysqli_query($con, "SELECT COUNT(id) AS recheck_rate FROM fin_individual_operator_rate WHERE aprvstatus = 3 AND created_by = '$sessionid' AND is_renew = 1 ");
                        $fetch_recheck = mysqli_fetch_object($recheck);

                        $hold_rate = mysqli_query($con, "SELECT COUNT(a.id) AS hold_rate FROM fin_individual_operator_rate as a INNER JOIN fin_individual_operator_rate_approval_details as b ON a.id = b.rate_req_id where a.aprvstatus = 4 AND a.is_renew = 1 AND b.approvalstatus = 4  AND a.created_by = '$sessionid' ");
                        $tot_hold_rate = mysqli_fetch_object($hold_rate);

                        $reject_rate = mysqli_query($con, "SELECT COUNT(id) AS reject_rate FROM fin_individual_operator_rate WHERE  aprvstatus = 6 AND created_by = '$sessionid' AND is_renew = 1 ");
                        $total_reject_rate = mysqli_fetch_object($reject_rate);

                        $approv_request = mysqli_query($con, "SELECT COUNT(id) AS approved_rate FROM fin_individual_operator_rate WHERE aprvstatus = 1 AND created_by = '$sessionid' AND is_renew = 1 ");
                        $fetch_aprv_req = mysqli_fetch_object($approv_request);

                        $pending_request = mysqli_query($con, "SELECT COUNT(id) AS pending_rate FROM fin_individual_operator_rate WHERE aprvstatus IN ('0','2') AND created_by = '$sessionid' AND is_renew = 1 ");
                        $fetch_pendg_req = mysqli_fetch_object($pending_request);
                        // 11-10-2026 end by sailesh

                     ?>
                     <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12 pull-left px-2 mb-1 mt-1">
                        <!-- 11-10-2026 start by sailesh -->
                        <a href="My_individual_Operator_rate.php" onclick="getPagination('10')" style="border: 1px solid #3e28a7; background-color:<?php echo $bgc ?> ; color: <?php echo $tc ?>;padding: 6px 15px;" class="btn btn-md <?php echo $atv ?>">All (<?php echo $total_all_results->all_rate; ?>)</a>

                        <a href="My_individual_Operator_rate.php?tab_type=apprv" onclick="getPagination('1')" style="border: 1px solid #28A745; background-color: <?php echo $abgc ?>; color: <?php echo $atc ?>;padding: 6px 15px;" class="btn btn-md <?php echo $eatv ?>">Approved (<?php echo $fetch_aprv_req->approved_rate; ?>)</a>

                        <a href="My_individual_Operator_rate.php?tab_type=reject" onclick="getPagination('6')" style="border: 1px solid #DC3545; background-color: <?php echo $rbgc; ?>; color: <?php echo $ratc; ?>;padding: 6px 15px;" class="btn btn-md <?php echo $ratv; ?>">Reject (<?php echo $total_reject_rate->reject_rate; ?>)</a>

                        <a href="My_individual_Operator_rate.php?tab_type=recheck" onclick="getPagination('4')" style="border: 1px solid #17a2b8; background-color: <?php echo $a_bg_col; ?>; color: <?php echo $a_col; ?>;padding: 6px 15px;" class="btn btn-md <?php echo $a_active; ?>">Recheck (<?php echo $fetch_recheck->recheck_rate; ?>)</a>

                        <a href="My_individual_Operator_rate.php?tab_type=pending" onclick="getPagination('2')" style="border: 1px solid #ffc107; background-color: <?php echo $p_bg_col; ?>; color: <?php echo $p_col; ?>;padding: 6px 15px;" class="btn btn-md <?php echo $p_active; ?>">Pending (<?php echo $fetch_pendg_req->pending_rate; ?>)</a>

                        <a href="My_individual_Operator_rate.php?tab_type=hld" onclick="getPagination('5')" style="border: 1px solid #6f42c1; background-color: <?php echo $h_bg_col; ?>; color: <?php echo $h_col; ?>;padding: 6px 15px;" class="btn btn-md <?php echo $h_active; ?>">Hold (<?php echo $tot_hold_rate->hold_rate; ?>)</a>
                        <!-- 11-10-2026 end by sailesh -->

                     </div>

                  </div>
                  <div class="col-lg-4 col-md-3 col-sm-3 col-xs-12">
                     <h4 class="m-0 mt-1 pt-1 text-center">
                        <?php if (!isset($_GET['tab_type'])) { ?>
                           My Individual Operator Rate Request List
                        <?php } else { ?>
                           My Individual Operator Rate Request List
                        <?php } ?>
                     </h4>
                  </div>
                  <div class=" col-lg-4 col-md-8 col-sm-6 col-xs-12 panel-title pull-right p-0">
                     <div style="margin-left: auto; width:fit-content;">
                        <input type="hidden" id="tabValue" value="">

                        <a class="btn btn-social-icon"
                           data-toggle="tooltip"
                           title="Download PDF"
                           onclick="downloadpdf()">
                           <i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i>
                        </a>

                        <a class="btn btn-social-icon"
                           data-toggle="tooltip"
                           title="Download Excel"
                           onclick="downloadexcel()">
                           <i class="fa-sharp fa-solid fa-file-excel fa-lg"
                              style="color: #28c76f;"></i>
                        </a>

                        <a class="btn btn-social-icon"
                           data-toggle="tooltip"
                           title="Download Excel With all field"
                           onclick="downloadexcelall()">
                           <i class="fa-sharp fa-solid fa-file-excel fa-lg"
                              style="color: #28c76f;"></i>
                        </a>

                        <a href="add_optr_rate.php" class="btn btn-primary btn-xs fw-bolder">Add Operator Rate</a>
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
                                          <!-- 11-10-2026 start by sailesh -->
                                          <!-- 12-11-2026 start by sailesh -->
                                          <input type="text" name="from_date" class="form-control " id="from_date" value="" placeholder="From (MM-YYYY)" onblur="getDatasp('1', '0','')">
                                          <!-- 12-11-2026 end by sailesh -->
                                          <!-- 11-10-2026 end by sailesh -->
                                          <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <div class="input-group date">
                                          <!-- 12-11-2026 start by sailesh -->
                                          <input type="text" name="to_date" class="form-control" id="to_date" value="" placeholder="To (MM-YYYY)" onblur="getDatasp('1', '0','')">
                                          <!-- 12-11-2026 end by sailesh -->
                                          <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                          </span>
                                       </div>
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
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <select name="state_nm" id="state_nm" class="form-control select2" onChange="getDatasp('1', '0','')">
                                          <option value="">State </option>
                                          <?php
                                          $gstqry = "SELECT id,sname FROM prj_state ORDER BY sname ASC";
                                          $fetchgstqry = mysqli_query($con, $gstqry);

                                          while ($getgstin = mysqli_fetch_object($fetchgstqry)) {
                                             echo '<option value="' .
                                                $getgstin->id .
                                                '">' .
                                                $getgstin->sname .
                                                "</option>";
                                          }
                                          ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <select name="dist_nm" id="dist_nm" class="form-control select2" onChange="getDatasp('1', '0','')">
                                          <option value="">District </option>
                                          <?php
                                          $gstqry = "SELECT id,distname FROM prj_district ORDER BY distname ASC";
                                          $fetchgstqry = mysqli_query($con, $gstqry);

                                          while ($getgstin = mysqli_fetch_object($fetchgstqry)) {
                                             echo '<option value="' .
                                                $getgstin->id .
                                                '">' .
                                                $getgstin->distname .
                                                "</option>";
                                          }
                                          ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <select name="blockname" id="blockname" class="form-control select2" onChange="getDatasp('1', '0','')">
                                          <option value="">Block </option>
                                          <?php
                                          $gstqry = "SELECT id,blockname FROM prj_block ORDER BY blockname ASC";
                                          $fetchgstqry = mysqli_query($con, $gstqry);

                                          while ($getgstin = mysqli_fetch_object($fetchgstqry)) {
                                             echo '<option value="' .
                                                $getgstin->id .
                                                '">' .
                                                $getgstin->blockname .
                                                "</option>";
                                          }
                                          ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <select name="gmname" id="gmname" class="form-control select2" onChange="getDatasp('1', '0','')">
                                          <option value="">Grama Panchayat </option>
                                          <?php
                                          $gstqry = "SELECT id,gpname FROM prj_gpanchayat ORDER BY gpname ASC";
                                          $fetchgstqry = mysqli_query($con, $gstqry);

                                          while ($getgstin = mysqli_fetch_object($fetchgstqry)) {
                                             echo '<option value="' .
                                                $getgstin->id .
                                                '">' .
                                                $getgstin->gpname .
                                                "</option>";
                                          }
                                          ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <select name="optrnm" id="optrnm" class="form-control select2" onChange="getDatasp('1', '0','')">
                                          <option value="">Operator Name </option>
                                          <?php
                                          $gstqry = "SELECT id,operatorname FROM prj_optr_master ORDER BY operatorname ASC";
                                          $fetchgstqry = mysqli_query($con, $gstqry);

                                          while ($getgstin = mysqli_fetch_object($fetchgstqry)) {
                                             echo '<option value="' .
                                                $getgstin->id .
                                                '">' .
                                                $getgstin->operatorname .
                                                "</option>";
                                          }
                                          ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <select name="optrrate" id="optrrate" class="form-control select2" onChange="getDatasp('1', '0','')">
                                          <option value="">Operator Rate </option>
                                          <?php
                                          // 11-10-2026 start by sailesh
                                          $gstqry = "SELECT id,optrrate FROM fin_individual_operator_rate WHERE is_renew = 1 ORDER BY optrrate ASC";
                                          // 11-10-2026 end by sailesh
                                          $fetchgstqry = mysqli_query($con, $gstqry);

                                          while ($getgstin = mysqli_fetch_object($fetchgstqry)) {
                                             echo '<option value="' .
                                                $getgstin->id .
                                                '">' .
                                                $getgstin->optrrate .
                                                "</option>";
                                          }
                                          ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <select name="reqby" id="reqby" class="form-control select2" onChange="getDatasp('1', '0','')">
                                          <option value="">Request By </option>
                                          <?php
                                          $gstqry = "SELECT id,fullname FROM mstr_emp ORDER BY fullname ASC";
                                          $fetchgstqry = mysqli_query($con, $gstqry);

                                          while ($getgstin = mysqli_fetch_object($fetchgstqry)) {
                                             echo '<option value="' .
                                                $getgstin->id .
                                                '">' .
                                                $getgstin->fullname .
                                                "</option>";
                                          }
                                          ?>
                                       </select>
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
                                 <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12"></div>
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
                           <table class="table table-striped table-bordered table-hover w-100" id='Opetr_rate_req' style="margin-bottom:0px">
                              <thead class="bg-dark">
                                 <tr>
                                    <th id="Sl">Sl. No.</th>
                                    <th id="Organisation">Organisation</th>
                                    <th id="ProjectNm">Project Name</th>
                                    <th id="SProjectNm">Sub-Project Name</th>
                                    <th id="State" class="text-center">State</th>
                                    <th id="District">District</th>
                                    <th id="Block">Block</th>
                                    <th id="Gp">Gram Panchayat</th>
                                    <th id="Operator">Operator</th>
                                    <th id="RequestAmnt">Operator Rate</th>
                                    <!-- 11-10-2026 start by sailesh -->
                                    <th id="FromDt">From Date</th>
                                    <th id="ToDt">To Date</th>
                                    <!-- 11-10-2026 end by sailesh -->
                                    <th id="RequestBy">Created By</th>
                                    <th id="RequestDt">Created Date</th>
                                    <th id="Status">Status</th>
                                    <th id="Statusdetl">Status Details</th>
                                    <th id="ParallelStageRemark">Stage Remark</th>
                                    <th id="Statusdtls">Approval Details</th>
                                    <th id="Action">Action </th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php
                                  // 11-10-2026 start by sailesh
                                  $base_query = "SELECT a.*,b.organisation,c.pname,d.spname,e.distname,f.blockname,g.operatorname,h.sname,i.fullname,j.gpname 
                                                 FROM fin_individual_operator_rate a 
                                                 LEFT JOIN prj_organisation b ON (a.organisation_id = b.id) 
                                                 LEFT JOIN prj_project c ON (a.projectid = c.id) 
                                                 LEFT JOIN prj_subproject d ON (a.subprojectid = d.id) 
                                                 LEFT JOIN prj_district e ON (a.distid = e.id) 
                                                 LEFT JOIN prj_block f ON (a.blockid = f.id) 
                                                 LEFT JOIN prj_optr_master g ON (a.operatorid = g.id OR a.operatorid = g.operatorid) 
                                                 LEFT JOIN mstr_emp i ON (a.created_by = i.id) 
                                                 LEFT JOIN prj_state h ON (a.stateid = h.id) 
                                                 LEFT JOIN prj_gpanchayat j ON (a.gpid = j.id) 
                                                 WHERE a.created_by = '$sessionid' AND a.is_renew = 1 ";
                                  // 11-10-2026 end by sailesh

                                  if ($ttype == 'pending') {
                                     $stats = "(a.`aprvstatus` = '0' OR a.`aprvstatus` = '2')";
                                     $result1 = $base_query . " AND $stats ";
                                  } else if ($ttype == 'apprv') {
                                     $result1 = $base_query . " AND a.`aprvstatus` = '1' ";
                                  } else if ($ttype == 'reject') {
                                     $result1 = $base_query . " AND a.`aprvstatus` = '6' ";
                                  } else if ($ttype == 'recheck') {
                                     $result1 = $base_query . " AND a.`aprvstatus` = '3' ";
                                  } else if ($ttype == 'hld') {
                                     $result1 = $base_query . " AND a.`aprvstatus` = '4' ";
                                  } else {
                                     $result1 = $base_query;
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
   <!-- Approval History Modal -->
   <div class="modal fade" id="historyModal" tabindex="-1" role="dialog" aria-labelledby="historyModalLabel">
      <div class="modal-dialog modal-lg" role="document">
         <div class="modal-content">
            <div class="modal-header bg-primary text-white">
               <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
               <h4 class="modal-title" id="historyModalLabel"><i class="fa fa-history"></i> Rate & Approval History Details</h4>
            </div>
            <div class="modal-body" id="historyModalBody">
               <div class="text-center p-3"><i class="fa fa-spinner fa-spin fa-2x"></i> Loading history...</div>
            </div>
            <div class="modal-footer">
               <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
         </div>
      </div>
   </div>
</div>
<?php require_once('../../new_footer.php'); ?>
<script>
   $(document).ready(function() {
      let th = $('#Opetr_rate_req th').map(function() {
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
               $('#Opetr_rate_req td, #Opetr_rate_req th').show();
               $('.table_column_filter .toggles :checkbox').prop('checked', true);
            } else {
               $('#Opetr_rate_req td, #Opetr_rate_req th').hide();
               $('.table_column_filter .toggles :checkbox').prop('checked', false);
            }
            $('#Opetr_rate_req td, #Opetr_rate_req th').toggle(status);
         } else {
            $('#Opetr_rate_req td:nth-child(' + (th.indexOf(value) + 1) + '), #Opetr_rate_req th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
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
            case 'apprv':
               return '1';
            case 'reject':
               return '6';
            case 'recheck':
               return '3';
            case 'pending':
               return '2';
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
</script>
<!-- 12-11-2026 start by sailesh -->
<script src="rate_listing_helpers.js"></script>
<!-- 12-11-2026 end by sailesh -->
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

   function clearForm() {
      location.reload();

   }
   //for excel & pdf
   function getPagination(intValue) {
      $("#tabValue").val(intValue);
   }

   // START: 25-09-2026
   // Excel and PDF downloads
   function getExportUrl(fileName) {
      var fromDateValue = $("#from_date").val();
      var toDateValue = $("#to_date").val();

      var params = new URLSearchParams({
         query: <?php echo json_encode($result1); ?>,
         tabValue: $("#tabValue").val() || "",
         fromDate: fromDateValue ?
            // 12-11-2026 start by sailesh
            fromDateValue :
            // 12-11-2026 end by sailesh
            "",
         toDate: toDateValue ?
            // 12-11-2026 start by sailesh
            toDateValue :
            // 12-11-2026 end by sailesh
            "",
         organisation: $("#organisation").val() || "",
         reqby: $("#reqby").val() || "",
         project: $("#project").val() || "",
         subproj: $("#subproj").val() || "",
         state_nm: $("#state_nm").val() || "",
         dist_nm: $("#dist_nm").val() || "",
         blockname: $("#blockname").val() || "",
         gmname: $("#gmname").val() || "",
         optrnm: $("#optrnm").val() || "",
         reqamnt: $("#optrrate").val() || "",
         search_input_all: $("#altbsurch").val() || ""
      });

      return fileName + "?" + params.toString();
   }
   // END: 25-09-2026

   function downloadexcel() {
      window.location.assign(
         getExportUrl("Individual_Operator_rate_Request_excel.php")
      );
      allActivity("Download Excel");
   }

   function downloadexcelall() {
      window.location.assign(
         getExportUrl("Individual_Operator_rate_Request_excel_all.php")
      );
      allActivity("Download Excel");
   }

   function downloadpdf() {
      window.location.assign(
         getExportUrl("Individual_Operator_rate_Request_pdf.php")
      );
      allActivity("Download PDF");
   }

   function handleDateSelection() {
      var startDate = document.getElementById("fdate").value;
      var endDate = document.getElementById("todate").value;
      getDatasp('', 0, '1');
   }

   function getDatasp(current, start, getType) {
      var query = <?php echo json_encode($result1); ?>;
      var tabValue = $('#tabValue').val();
      var date1 = $("#from_date").val();
      // 12-11-2026 start by sailesh
      var fromDate = date1;
      // 12-11-2026 end by sailesh
      var date2 = $("#to_date").val();
      // 12-11-2026 start by sailesh
      var toDate = date2;
      // 12-11-2026 end by sailesh
      var organisation = $("#organisation").val();
      var reqby = $("#reqby").val();
      var project = $('#project').val();
      var subproj = $('#subproj').val();
      var state_nm = $('#state_nm').val();
      var dist_nm = $('#dist_nm').val();
      var reqamnt = $('#optrrate').val();
      var blockname = $('#blockname').val();
      var gmname = $('#gmname').val();
      var optrnm = $('#optrnm').val();
      var search_input_all = $('#altbsurch').val();

      // 11-10-2026 start by sailesh
      if (fromDate != '' && toDate != '') {
         // 12-11-2026 start by sailesh
         query += buildOperatorRateDateRangeSql(fromDate, toDate);
         // 12-11-2026 end by sailesh
      } else if (fromDate != '') {
         // 12-11-2026 start by sailesh
         query += buildOperatorRateDateRangeSql(fromDate, toDate);
         // 12-11-2026 end by sailesh
      } else if (toDate != '') {
         // 12-11-2026 start by sailesh
         query += buildOperatorRateDateRangeSql(fromDate, toDate);
         // 12-11-2026 end by sailesh
      }
      // 11-10-2026 end by sailesh
      if (organisation) {
         query += " AND a.organisation_id = '" + organisation + "' ";
      }
      if (reqby) {
         query += " AND a.created_by  = '" + reqby + "' ";
      }
      if (project) {
         query += " AND a.projectid = '" + project + "' ";
      }
      if (subproj) {
         query += " AND a.subprojectid = '" + subproj + "' ";
      }
      if (state_nm) {
         query += " AND a.stateid = '" + state_nm + "' ";
      }
      if (reqamnt) {
         query += " AND a.optrrate = '" + reqamnt + "' ";
      }
      if (dist_nm) {
         query += " AND a.distid = '" + dist_nm + "' ";
      }
      if (blockname) {
         query += " AND a.blockid = '" + blockname + "' ";
      }
      if (gmname) {
         query += " AND a.gpid = '" + gmname + "' ";
      }
      if (optrnm) {
         query += " AND a.operatorid = '" + optrnm + "' ";
      }


      if (search_input_all != '') {
         // 12-11-2026 start by sailesh
         var possible_formats = ['MM-YYYY', 'MM/YYYY', 'YYYY-MM', 'YYYY/MM', 'DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
         // 12-11-2026 end by sailesh
         //var tables = ['prj_creditor','prj_supplier','prj_transport','prj_vendor','fin_customers','fin_gst_slab','mstr_emp'];
         var is_date = false;
         for (var i = 0; i < possible_formats.length; i++) {
            var format = possible_formats[i];
            var date = moment(search_input_all, format, true);
            if (date.isValid()) {
               var search_input_all1 = date.format('YYYY-MM-DD');
               // 11-10-2026 start by sailesh
               // 12-11-2026 start by sailesh
               query += buildOperatorRateSearchSql(search_input_all);
               // 12-11-2026 end by sailesh
               // 11-10-2026 end by sailesh

               is_date = true;
               break;
            }
         }
         if (!is_date) {
            // 11-10-2026 start by sailesh
            query += " AND ( b.`organisation` LIKE '%" + search_input_all + "%' " +
               "OR i.fullname LIKE '%" + search_input_all + "%' " +
               // 12-11-2026 start by sailesh
               "OR DATE_FORMAT(a.created_on, '%d-%m-%Y') LIKE '%" + search_input_all + "%' " +
               "OR DATE_FORMAT(a.created_on, '%m-%Y') LIKE '%" + search_input_all + "%' " +
               // 12-11-2026 end by sailesh
               // 12-11-2026 start by sailesh
               "OR CAST(a.`fromdate` AS CHAR) LIKE '%" + search_input_all + "%' " +
               // 12-11-2026 end by sailesh
               // 12-11-2026 start by sailesh
               "OR CAST(a.`todate` AS CHAR) LIKE '%" + search_input_all + "%' " +
               // 12-11-2026 end by sailesh
               "OR a.optrrate LIKE '%" + search_input_all + "%' " +
               "OR c.pname LIKE '%" + search_input_all + "%' " +
               "OR d.spname LIKE '%" + search_input_all + "%' " +
               "OR e.distname LIKE '%" + search_input_all + "%' " +
               "OR f.blockname LIKE '%" + search_input_all + "%' " +
               "OR j.gpname LIKE '%" + search_input_all + "%' " +
               "OR g.operatorname LIKE '%" + search_input_all + "%' " +
               "OR h.sname LIKE '%" + search_input_all + "%') ";
            // 11-10-2026 end by sailesh
         }
      }

      var limit = $('#maxRows').val();
      $('#Opetr_rate_req td, #Opetr_rate_req th').show();
      $('.table_column_filter .toggles :checkbox').prop('checked', true);

      var pgNm = "optratelist"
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
      } else if (field == 'Organisation') {
         query += " ORDER BY a.`organisation_id` ";
      } else if (field == 'ProjectNm') {
         query += " ORDER BY a.projectid ";
      } else if (field == 'SProjectNm') {
         query += " ORDER BY a.subprojectid ";
      } else if (field == 'State') {
         query += " ORDER BY a.stateid ";
      } else if (field == 'District') {
         query += " ORDER BY a.distid ";
      } else if (field == 'Block') {
         query += " ORDER BY a.`blockid` ";
      } else if (field == 'RequestAmnt') {
         query += " ORDER BY a.`optrrate` ";
      // 11-10-2026 start by sailesh
      } else if (field == 'FromDt') {
         // 12-11-2026 start by sailesh
         query += " ORDER BY " + sqlMonthYearYmExpr("a.`fromdate`") + " ";
         // 12-11-2026 end by sailesh
      } else if (field == 'ToDt') {
         // 12-11-2026 start by sailesh
         query += " ORDER BY " + sqlMonthYearYmExpr("a.`todate`") + " ";
         // 12-11-2026 end by sailesh
      // 11-10-2026 end by sailesh
      } else if (field == 'Operator') {
         query += " ORDER BY a.operatorid ";
      } else if (field == 'RequestBy') {
         query += " ORDER BY a.created_by ";
      } else if (field == 'RequestDt') {
         query += " ORDER BY a.created_on ";
      } else if (field == 'Status') {
         query += " ORDER BY a.aprvstatus ";
      } else if (field == 'Statusdetl') {
         query += " ORDER BY a.aprvstatus ";
      } else if (field == 'Statusdtls') {
         query += " ORDER BY a.aprvstatus ";
      } else if (field == 'Action') {
         query += " ORDER BY a.id ";
      } else if (field == 'Gp') {
         query += " ORDER BY a.gpid ";
      }

      query += sortby;
      console.log(query);
      if (getType == '99' || getType == '999') { // 99 listting column excel  // 999 = all excel type

      } else {
         $.ajax({
            url: "get_listing_data.php",
            method: "POST",
            data: {
               query: query,
               page: current,
               limit: limit,
               pageName: pgNm,
               tabName: ttype,
               start: start
            },
            // 11-10-2026 start by sailesh
            beforeSend: function() {
               $('#Opetr_rate_req tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
               try {
                  var obj = (typeof data === 'object') ? data : jQuery.parseJSON(data);
                  if (obj && typeof obj === 'object') {
                     $('#Opetr_rate_req tbody').html(obj['tbl'] || '<tr align="center"><td colspan="19"><b style="color:red;">"No data was found. Please try your request again!"</b></td></tr>');
                     $('#rows_count').html(obj['pgHtml'] || '');
                  } else {
                     $('#Opetr_rate_req tbody').html('<tr align="center"><td colspan="19"><b style="color:red;">No data returned from server.</b></td></tr>');
                  }
               } catch (e) {
                  console.error("JSON parse error: ", e, data);
                  $('#Opetr_rate_req tbody').html('<tr align="center"><td colspan="19"><b style="color:red;">Error processing server response.</b></td></tr>');
               }
            },
            error: function(xhr, status, error) {
               console.error("AJAX Error: ", status, error);
               $('#Opetr_rate_req tbody').html('<tr align="center"><td colspan="19"><b style="color:red;">Server request failed (' + status + ').</b></td></tr>');
            }
            // 11-10-2026 end by sailesh
         })
      }

   }

   // 11-10-2026 start by sailesh
   $('.date').datetimepicker({
      allowInputToggle: true,
      showClose: true,
      showClear: true,
      showTodayButton: true,
      // 12-11-2026 start by sailesh
      format: 'MM-YYYY',
      viewMode: 'months',
      // 12-11-2026 end by sailesh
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
   }).on('dp.change', function() {
      getDatasp('1', '0', '');
   });
   // 11-10-2026 end by sailesh

   function navPage(current) {
      $('li.page-item').removeClass('active');
      $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
      getDatasp(current, '');
   }
   $(document).ready(function() {
      getDatasp(1, '0', '');
      $('#Opetr_rate_req th').addClass('sorting');
   });
   $('#Opetr_rate_req th').on("click", function() {
      if ($(this).hasClass("desc")) {
         $('#Opetr_rate_req th').removeClass('desc');
         $('#Opetr_rate_req th').removeClass('asc');
         $(this).addClass('asc');
      } else {
         $('#Opetr_rate_req th').removeClass('desc');
         $('#Opetr_rate_req th').removeClass('asc');
         $(this).addClass('desc');
      }
      getDatasp(1, '0', '');
   });

   // START: 19-09-2026
    function getApprovalHistoryTable(tableName, foreignKeyName, id,created_on, order) {
        if (!order) {
            order = 'DESC';
        }
        if ($('#approvalHistoryModal').length === 0) {
            var modalHtml = `
            <div class="modal fade" id="approvalHistoryModal" tabindex="-1" role="dialog" aria-labelledby="approvalHistoryModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" style="width: 85%;">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white" style="background-color: #337ab7; color: #fff; border-top-left-radius: 4px; border-top-right-radius: 4px;">
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="color: #fff; opacity: 0.9;">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <h4 class="modal-title" id="approvalHistoryModalLabel"><i class="fa fa-history"></i> Approval & Action History</h4>
                        </div>
                        <div class="modal-body" id="approvalHistoryModalBody" style="max-height: 75vh; overflow-y: auto;">
                            <div class="text-center" style="padding: 30px;"><i class="fa fa-spinner fa-spin fa-2x"></i><p style="margin-top: 10px;">Loading history...</p></div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>`;
            $('body').append(modalHtml);
        }
        
        $('#approvalHistoryModalBody').html('<div class="text-center" style="padding: 30px;"><i class="fa fa-spinner fa-spin fa-2x"></i><p style="margin-top: 10px;">Loading approval history...</p></div>');
        $('#approvalHistoryModal').modal('show');
        
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/get_data_allpayreq_srp.php",
            type: "POST",
            data: {
                action: 'get_approval_history',
                tableName: tableName,
                foreignKeyName: foreignKeyName,
                id: id,
                order: order,
                created_on: created_on
            },
            success: function(response) {
                $('#approvalHistoryModalBody').html(response);
            },
            error: function(xhr, status, error) {
                $('#approvalHistoryModalBody').html('<div class="alert alert-danger text-center">Failed to load approval history. Please try again.</div>');
            }
        });
    }
   // END: 19-09-2026

  var module          = "Finance";
  var sub_module      = "Operator Payment";
  var sub_sub_module  = "Individual Operator Rate";
  var sub_sub_module2 = "My Request";
  var sessionid       = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
  var ip_address      = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";
  var module_dtls     = "finance/individual_operator_rate/My_individual_Operator_rate.php";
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