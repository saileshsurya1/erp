<?php 
   require_once('../../../auth.php');
   require_once('../../../config.php'); 
   include('../../../workflownotif.php');
   date_default_timezone_set("Asia/Kolkata");
   include_once('../../../approvalmatrixfunction.php');
   require_once '../../../new_header.php';
?>

<?php
$proc_type = isset($_GET['proc_type']) ? $_GET['proc_type'] : 'all'; // Default to 'all' if not set
$sessionid = $_SESSION['ERP_SESS_ID'];

$result_all = mysqli_query($con,"SELECT COUNT(x.id) AS total_all FROM aset_pr x WHERE x.req_by = '$sessionid'");
$row = mysqli_fetch_object($result_all);
$total_results_all = $row->total_all;

$result_approve = mysqli_query($con,"SELECT COUNT(x.id) AS total_approve FROM aset_pr as x WHERE x.status = '1' AND x.req_by = '$sessionid' GROUP BY x.aset_pr_no ORDER BY x.id DESC");
// $row = mysqli_fetch_object($result_approve);
// $total_results_approved = $row->total_approve;

$result_pending = mysqli_query($con,"SELECT COUNT(x.id) AS total_pending FROM aset_pr as x WHERE x.status IN ('0','2') AND x.req_by = $sessionid GROUP BY x.aset_pr_no ORDER BY x.id DESC");

$result_reject = mysqli_query($con,"SELECT COUNT(x.id) AS total_reject FROM aset_pr as x WHERE x.status = '6' AND x.req_by = '$sessionid' GROUP BY x.aset_pr_no ORDER BY x.id DESC");
// $row = mysqli_fetch_object($result_reject);
// $total_results_reject = $row->total_reject;

$result_recheck = mysqli_query($con,"SELECT COUNT(x.id) AS total_recheck FROM aset_pr x WHERE x.status ='3' AND x.req_by = '$sessionid' GROUP BY x.aset_pr_no ORDER BY x.id DESC");
// $row = mysqli_fetch_object($result_recheck);
// $total_results_recheck = $row->total_recheck;

$result_hold = mysqli_query($con,"SELECT COUNT(x.id) AS total_hold FROM aset_pr x WHERE x.status ='4' AND x.req_by = '$sessionid' GROUP BY x.aset_pr_no ORDER BY x.id DESC");
// $row = mysqli_fetch_object($result_hold);
// $total_results_hold = $row->total_hold;

// $total_results_all = mysqli_num_rows($result_all);
$total_results_approved = mysqli_num_rows($result_approve);
$total_results_pending = mysqli_num_rows($result_pending);
$total_results_reject = mysqli_num_rows($result_reject);
$total_results_recheck = mysqli_num_rows($result_recheck);
$total_results_hold = mysqli_num_rows($result_hold);

?>
<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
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
      .table_column_filter{
      right: 0;
      padding: 0;
      box-shadow: unset;
      border: unset;
      top: 60px;
      position: absolute;
      z-index: 9999;
      display: none;
      }
      .table_column_filter.open{
      display:block;
      }
      #listing_tableID th.actv,
      #listing_tableID td.actv {
      display: table-cell;
      }
      /**.table_column_filter */
      .table_column_filter .toggles input {
      margin: 0;
      margin-right: 10px;
      }
      .table_column_filter .toggles span {
      font-size: 12px;
      }
      /*Deenabandhu*/
      .dropdown-filter-dropdown {
      position:relative;
      display:inline-block;
      }
      .dropdown-filter-icon:hover {
      cursor:pointer;
      }
      .checkbox-container {
      max-height: 400px;
      overflow-y: scroll;
      }
      .dropdown-filter-content {
      display: none;
      position: absolute;
      background-color: #f9f9f9;
      min-width: 160px;
      box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
      z-index: 1;
      padding-bottom:5px;
      padding-top:5px;
      padding-right:5px;
      padding-left:5px;
      top: 26px;
      }
      .dropdown-filter-content div {
      margin-top:5px;
      margin-left:5px;
      margin-right:5px;
      margin-bottom:5px;
      }
      .dropdown-filter-content div.dropdown-filter-search {
      margin-bottom:10px;
      margin-top:10px;
      }
      .dropdown-filter-content div.dropdown-filter-sort {
      padding-top:5px;
      padding-bottom:5px;
      }
      .dropdown-filter-content div.dropdown-filter-sort:hover {
      background-color:#e1e5e7;
      cursor:pointer;
      }
      .dropdown-filter-content div.dropdown-filter-sort span {
      margin-right:5px;
      margin-left:5px;
      margin-top:5px;
      margin-bottom:5px;
      color:#000000;
      }
      .pagination > li {
      float:left;
      list-style-type: none;
      cursor: pointer;
      }
      @media (min-width: 320px) and (max-width: 767px){
      #listing_tableID thead{
      position: sticky;
      top: 0px;
      z-index: 999;
      background: #f9f9f9;
      }
      }
      .side {
        justify-content:end;
      }
      th#act {
          width: 7%;
      }
      .side {
        display: flex; 
        justify-content: flex-end;
      }
   </style>
<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
            <div class="panel tabbed-panel panel-info">
               <div class="panel-heading clearfix p-0">
                  <div class="col-lg-5 col-md-5 col-sm-6 col-xs-12 pull-left px-2">
                     <ul class="nav nav-tabs" id="tab">
                    
                        <li class="<?php echo ($proc_type == 'all') ? 'active' : ''; ?>" ><a href="procurement_list.php" onclick="getPagination('10')"  aria-expanded="true">All <span class="badge"><?php echo $total_results_all; ?></span></a></li>
                        
                        <li class="<?php echo ($proc_type == 'approve') ? 'active' : ''; ?>"><a href="procurement_list.php?proc_type=approve" onclick="getPagination('1')" aria-expanded="false">Approved <span class="badge"><?php echo $total_results_approved; ?></span></a>
                        </li>

                        <li class="<?php echo ($proc_type == 'pending') ? 'active' : ''; ?>"><a href="procurement_list.php?proc_type=pending" onclick="getPagination('0')" aria-expanded="false">Pending<span class="badge"><?php echo $total_results_pending; ?></span></a></li>

                        <li class="<?php echo ($proc_type == 'reject') ? 'active' : ''; ?>"><a href="procurement_list.php?proc_type=reject" onclick="getPagination('6')" aria-expanded="false">Reject<span class="badge"><?php echo $total_results_reject; ?></span></a></li>

                        <li class="<?php echo ($proc_type == 'recheck') ? 'active' : ''; ?>"><a href="procurement_list.php?proc_type=recheck" onclick="getPagination('3')" aria-expanded="false">Recheck<span class="badge"><?php echo $total_results_recheck; ?></span></a></li>

                        <li class="<?php echo ($proc_type == 'hold') ? 'active' : ''; ?>"><a href="procurement_list.php?proc_type=hold" onclick="getPagination('4')" aria-expanded="false">Hold<span class="badge"><?php echo $total_results_hold; ?></span></a></li>

                     </ul>
                  </div>
                  <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                     <h4 class="fw-bolder m-0 pt-1 text-center">Procurement Request</h4>
                  </div>
                  <div class=" col-lg-3 col-md-3 col-sm-3 col-xs-12 panel-title pull-right p-0">
                     <div class="list_icon text-right mr-1">
                        <input type="hidden" name="proc_type" id="proc_type" value="<?php echo $_GET['proc_type']?>">
                        <input type="hidden" id="tabValue" value="">
                        <input type="hidden" name="sessionid" id="sessionid" value="<?php echo $sessionid; ?>">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadpdf()" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel()" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel_all()" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a href="procurement_form.php" class="btn btn-primary btn-xs fw-bolder">Procurement Form</a>
                     </div>
                  </div>
               </div>
               <div class="panel-body p-0">
                  <div class="tab-content">
                    <div class="panel-heading">
                        <div class="row">
                           <form class="" name="search" method="get" action="">
                              <div class="form-row">
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <div class="input-group date">
                                          <input type="text" name="from_date" class="form-control " id="from_date" value="" placeholder="From Date" >                    
                                           <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <div class="input-group date">
                                          <input type="text" name="to_date" class="form-control" id="to_date" value="" placeholder="To Date" onblur="load_data('',0)">
                                          <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                          </span>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                     <div class="form-group mb-1">
                                         <select name="asetpr" id="asetpr" class="form-control select2" onchange="load_data('',0)">
                                             <option value="">Asset PR No</option>
                                             <?php
                                             $dptqry = "SELECT id,aset_pr_no FROM aset_pr ORDER BY id DESC";
                                             $fetdptqry = mysqli_query($con, $dptqry);
                                             while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                                 echo '<option value="' . $getdptj->aset_pr_no . '">' . $getdptj->aset_pr_no . '</option>';
                                             }
                                             ?>
                                         </select>
                                     </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                     <div class="form-group mb-1">
                                         <select name="reqby" id="reqby" class="form-control select2" onchange="load_data('',0)">
                                             <option class="w3-opacity" value="">Request By</option>
                                            <?php
                                             /*
                                             $result = mysqli_query($con, "SELECT a.id,a.req_by,b.id as bid,b.fullname FROM aset_pr a,mstr_emp b WHERE a.req_by = b.id GROUP BY a.req_by ORDER BY a.id DESC");

                                             while ($fetch = mysqli_fetch_object($result)) {
                                                 echo '<option value="' . $fetch->bid . '">' . $fetch->fullname . '</option>';
                                             }
                                             */
                                             $result = mysqli_query($con, "SELECT a.id,a.req_by,b.id as bid,b.fullname FROM aset_pr a,mstr_emp b WHERE a.req_by = b.id GROUP BY a.req_by ORDER BY a.id DESC");
                                            while ($fetch = mysqli_fetch_object($result)) {
                                                $fetch_id = $fetch->bid;
                                                $req_by = getAllemployeedetails($con,$fetch_id);
                                                echo '<option value="' . $fetch->bid . '">' . $req_by  . '</option>';
                                            }
                                            ?>
                                         </select>
                                     </div>
                                 </div>
                                  <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                     <div class="form-group mb-1">
                                         <select name="reqfor" id="reqfor" class="form-control select2" onchange="load_data('',0)">
                                            <option value="">Request For</option>
                                             <?php
                                             /*
                                              $gstqry = "SELECT x.id as xid,x.req_for,y.id as yid,y.fullname FROM aset_pr_to x, mstr_emp y WHERE x.req_for = y.id GROUP BY y.fullname";
                                              $fetchgstqry = mysqli_query($con, $gstqry);
                                              while ($getgstin = mysqli_fetch_object($fetchgstqry)) {
                                                  echo '<option value="' .
                                                      $getgstin->yid .
                                                      '">' .
                                                      $getgstin->fullname .
                                                      "</option>";
                                              }
                                              */
                                              $gstqry = "SELECT x.id as xid,x.req_for,y.id as yid,y.fullname FROM aset_pr_to x, mstr_emp y WHERE x.req_for = y.id GROUP BY y.fullname";
                                              $fetchgstqry = mysqli_query($con, $gstqry);
                                              while ($getgstin = mysqli_fetch_object($fetchgstqry)) {
                                                $fetch_id = $getgstin->yid;
                                                $req_for = getAllemployeedetails($con,$fetch_id);
                                                echo '<option value="' . $getgstin->yid . '">' . $req_for . "</option>";
                                              }
                                            ?>
                                         </select>
                                     </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                     <div class="form-group mb-1">
                                         <select name="item" id="item" class="form-control select2" onchange="load_data('',0)">
                                             <option value="">Item Details</option>
                                             <?php
                                              $gstqry = "SELECT x.aset_name,y.id as yid,y.name,y.prj_matid FROM aset_pr_detail x,aset_item_creation y WHERE x.aset_name=y.id GROUP BY y.name";
                                              $fetchgstqry = mysqli_query($con, $gstqry);

                                              while ($getgstin = mysqli_fetch_object($fetchgstqry)) {
                                                  echo '<option value="' .
                                                      $getgstin->yid .
                                                      '">' .
                                                      $getgstin->name .
                                                      "</option>";
                                              }
                                              ?>
                                         </select>
                                     </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                     <div class="form-group mb-1">
                                         <select name="costcent" id="costcent" class="form-control select2" onchange="load_data('',0)">
                                             <option value="">Cost Center</option>
                                             <?php
                                              $gstqry = "SELECT x.project,y.id as yid,y.pname FROM aset_pr x,prj_project y WHERE x.project=y.id GROUP BY y.pname";
                                              $fetchgstqry = mysqli_query($con, $gstqry);

                                              while ($getgstin = mysqli_fetch_object($fetchgstqry)) {
                                                  echo '<option value="' .
                                                      $getgstin->yid .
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
                                         <select name="loc" id="loc" class="form-control select2" onchange="load_data('',0)">
                                             <option value="">Location</option>
                                             <?php
                                              $gstqry = "SELECT godown FROM aset_pr GROUP BY godown ORDER BY id ASC";
                                              $fetchgstqry = mysqli_query($con, $gstqry);

                                              while ($getgstin = mysqli_fetch_object($fetchgstqry)) {
                                                  echo '<option value="' .
                                                      $getgstin->godown .
                                                      '">' .
                                                      $getgstin->godown .
                                                      "</option>";
                                              }
                                              ?>
                                         </select>
                                     </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                     <div class="form-group mb-1">
                                         <select name="subprj" id="subprj" class="form-control select2" onchange="load_data('',0)">
                                             <option value="">Sub project</option>
                                             <?php
                                              $gstqry = "SELECT x.id,x.sub_prj,y.id as yid,y.spname FROM aset_pr x,prj_subproject y WHERE x.sub_prj = y.id GROUP BY spname ORDER BY x.id DESC";
                                              $fetchgstqry = mysqli_query($con, $gstqry);

                                              while ($getgstin = mysqli_fetch_object($fetchgstqry)) {
                                                  echo '<option value="' .
                                                      $getgstin->yid .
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
                                       <!-- <label for="status"><b>Status :</b></label> -->
                                       <select name="status" id="status" class="form-control select2" onchange="load_data('',0)">
                                          <option value="">Status</option>
                                          <option value="0,2">Pending</option>
                                          <option value="1">Approved</option>
                                          <option value="3">Recheck</option>
                                          <option value="6">Cancel</option>
                                       </select>
                                   </div>
                                 </div>
                                 <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                                    <div class="input-group mb-1 custom-search-form ">
                                       <input type="text" id="search_input_all" placeholder="Search.." class="form-control" onkeyup="load_data('', 0);">
                                          <span class="input-group-btn">
                                             <button class="btn btn-primary" type="button">
                                               <i class="fa fa-search"></i>
                                             </button>
                                          </span>
                                    </div>
                                 </div>
                                 <div class="col-lg-1 col-md-4 col-sm-3 col-xs-6">
                                    <div class="form-group mb-1">
                                       <div class="num_rows">
                                          <!--Show Numbers Of Rows -->
                                          <select class="form-control" name="state" id="maxRows" onclick="load_data()">
                                          <option value="10" >10</option>
                                          <option value="25" >25</option>
                                          <option value="50" >50</option>
                                          <option value="100" >100</option>
                                          <option value="200" >200</option>
                                          <option value="5000" >Show ALL Rows</option>
                                          </select>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="col-lg-1 col-md-12 col-sm-12 col-xs-12">
                                   <div class="pull-right">
                                       <a class="btn btn-bitbucket mr-1 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                       <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                       <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                       </span>
                                       <div class="table_column_filter">
                                          <div class="toggles">
                                             <label>
                                             <input type="checkbox" value="all" >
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
                              <table class="table table-striped table-bordered w-100" id="listing_tableID">
                                 <thead class="bg-dark">
                                    <tr>
                                       <th id="id" class="sorting">SN</th>
                                       <th id="prn" class="text-center sorting">Asset PR No</th>
                                       <th id="date" class="text-center sorting">Created On</th>
                                       <th id="reqb" class="text-center sorting"> Request By</th>
                                       <th id="reqf" class="text-center sorting"> Request For</th>
                                       <th id="itemd" class="text-center sorting">Item Details</th>
                                       <th id="cc" class="text-center sorting">Cost Center</th>
                                       <th id="subp" class="text-center sorting">Sub Project</th>
                                       <th id="loc" class="text-center sorting">Location</th>
                                       <th id="sta" class="text-center sorting">Status</th>
                                       <th id="pend" class="text-center sorting">Pending With</th>
                                       <th id="sdate" class="text-center sorting">Approval Date</th>
                                       <th id="act" class="text-center sorting">Operation</th>
                                    </tr>
                                 </thead>
                                 <tbody id="all_data">
                                    <?php 
                                        $sessionid = $_SESSION['ERP_SESS_ID'];
                                        if ($proc_type == 'approve') {
                                            $res = "SELECT x.id AS xid, x.req_by AS xreqby,x.status AS xstatus,x.stage_no AS xstage,x.id AS xid, x.project, x.sub_prj, x.organization_id, x.godown, x.aset_pr_no, x.created_on, x.purpose, y.id AS yid,z.fullname, z.id AS zid,w.name, w.id AS wid,v.pname, v.id AS vid,a.req_for,b.id AS bid, b.spname,c.id AS reqto_id, c.amount FROM aset_pr AS x LEFT JOIN aset_pr_detail AS y ON x.id = y.last_id LEFT JOIN mstr_emp AS z ON x.req_by = z.id LEFT JOIN aset_item_creation AS w ON y.aset_name = w.id LEFT JOIN prj_project AS v ON x.project = v.id LEFT JOIN aset_pr_to AS a ON a.last_id = x.id LEFT JOIN prj_subproject AS b ON x.sub_prj = b.id INNER JOIN aset_pr_req_to AS c ON c.pr_id = x.id WHERE x.status = '1' AND x.req_by = '$sessionid'";
                                        } elseif ($proc_type == 'pending'){

                                          $res = "SELECT x.id AS xid, x.req_by AS xreqby, x.status AS xstatus, x.stage_no AS xstage, x.project, x.sub_prj, x.organization_id, x.godown, x.aset_pr_no, x.created_on, x.purpose, y.id AS yid, z.fullname, z.id AS zid, w.name, w.id AS wid, v.pname, v.id AS vid, a.req_for, b.id AS bid, b.spname, c.id AS reqto_id, c.amount FROM aset_pr AS x LEFT JOIN aset_pr_detail AS y ON x.id = y.last_id LEFT JOIN mstr_emp AS z ON x.req_by = z.id LEFT JOIN aset_item_creation AS w ON y.aset_name = w.id LEFT JOIN prj_project AS v ON x.project = v.id LEFT JOIN aset_pr_to AS a ON a.last_id = x.id LEFT JOIN prj_subproject AS b ON x.sub_prj = b.id INNER JOIN aset_pr_req_to AS c ON c.pr_id = x.id WHERE (x.status = '0' OR x.status = '2') AND x.req_by = '$sessionid'";

                                        } elseif ($proc_type == 'reject'){
                                            $res = "SELECT x.id AS xid, x.req_by AS xreqby,x.status AS xstatus,x.stage_no AS xstage,x.id AS xid, x.project, x.sub_prj, x.organization_id, x.godown, x.aset_pr_no, x.created_on, x.purpose, y.id AS yid,z.fullname,z.id AS zid,w.name,w.id AS wid,v.pname,v.id AS vid,a.req_for,b.id AS bid,b.spname,c.id AS reqto_id, c.amount FROM aset_pr AS x LEFT JOIN aset_pr_detail AS y ON x.id = y.last_id LEFT JOIN mstr_emp AS z ON x.req_by = z.id LEFT JOIN aset_item_creation AS w ON y.aset_name = w.id LEFT JOIN prj_project AS v ON x.project = v.id LEFT JOIN aset_pr_to AS a ON a.last_id = x.id LEFT JOIN prj_subproject AS b ON x.sub_prj = b.id INNER JOIN aset_pr_req_to AS c ON c.pr_id = x.id WHERE x.status ='6' AND x.req_by = '$sessionid'";
                                        } elseif ($proc_type == 'recheck'){
                                            $res = "SELECT x.id AS xid, x.req_by AS xreqby,x.status AS xstatus,x.stage_no AS xstage,x.id AS xid, x.project, x.sub_prj, x.organization_id, x.godown, x.aset_pr_no, x.created_on, x.purpose, y.id AS yid,z.fullname,z.id AS zid,w.name,w.id AS wid,v.pname,v.id AS vid,a.req_for,b.id AS bid,b.spname,c.id AS reqto_id, c.amount FROM aset_pr AS x LEFT JOIN aset_pr_detail AS y ON x.id = y.last_id LEFT JOIN mstr_emp AS z ON x.req_by = z.id LEFT JOIN aset_item_creation AS w ON y.aset_name = w.id LEFT JOIN prj_project AS v ON x.project = v.id LEFT JOIN aset_pr_to AS a ON a.last_id = x.id LEFT JOIN prj_subproject AS b ON x.sub_prj = b.id INNER JOIN aset_pr_req_to AS c ON c.pr_id = x.id WHERE x.status ='3' AND x.req_by = '$sessionid'";
                                        } elseif ($proc_type == 'hold'){
                                            $res = "SELECT x.id AS xid, x.req_by AS xreqby,x.status AS xstatus,x.stage_no AS xstage,x.id AS xid, x.project, x.sub_prj, x.organization_id, x.godown, x.aset_pr_no, x.created_on, x.purpose, y.id AS yid,z.fullname,z.id AS zid,w.name,w.id AS wid,v.pname,v.id AS vid,a.req_for,b.id AS bid,b.spname,c.id AS reqto_id, c.amount FROM aset_pr AS x LEFT JOIN aset_pr_detail AS y ON x.id = y.last_id LEFT JOIN mstr_emp AS z ON x.req_by = z.id LEFT JOIN aset_item_creation AS w ON y.aset_name = w.id LEFT JOIN prj_project AS v ON x.project = v.id LEFT JOIN aset_pr_to AS a ON a.last_id = x.id LEFT JOIN prj_subproject AS b ON x.sub_prj = b.id INNER JOIN aset_pr_req_to AS c ON c.pr_id = x.id WHERE x.status ='4' AND x.req_by = '$sessionid'";
                                        } else{
                                           $res = "SELECT x.id AS xid, x.req_by AS xreqby,x.status AS xstatus,x.stage_no AS xstage,x.id AS xid, x.project, x.sub_prj, x.organization_id, x.godown, x.aset_pr_no, x.created_on, x.purpose, y.id as yid,z.fullname,w.name,w.id as wid,c.id AS reqto_id, c.req_to, c.status AS reqto_status, c.amount,v.id,v.pname,a.req_for,b.id,b.spname FROM aset_pr as x LEFT JOIN aset_pr_detail as y on x.id = y.last_id LEFT JOIN aset_item_creation as w on y.aset_name = w.id LEFT JOIN aset_pr_req_to as c on x.id = c.pr_id LEFT JOIN mstr_emp as z on c.req_to = z.id LEFT JOIN prj_project v on x.project = v.id LEFT JOIN aset_pr_to a on a.last_id = x.id LEFT JOIN prj_subproject b on x.sub_prj = b.id WHERE x.req_by = '$sessionid'";
                                        }
                                       ?>  
                              </tbody>
                           </table>
                            <div id="rows_count"></div>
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

<script>
   //tooltip mouseover PDF / xsl
   $(function() {
       $('[data-toggle="tooltip"]').tooltip()
   });
   
   
   // Table column filter dynamic 
   $(document).ready(function () {
       //alert("hi");
       //getPagination('1');
       // intValue = '1';
       // getPagination(intValue);
    $('.hidesection').hide();
    //$('.get-result').hide();
   //GET ALL COLUMN NAMES
   let th = $('#listing_tableID th').map(function () {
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
      if (status){
        $('#listing_tableID td, #listing_tableID th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
      } else {
        $('#listing_tableID td, #listing_tableID th').hide();
        $('.table_column_filter .toggles :checkbox').prop('checked', false);
      }
      $('#listing_tableID td, #listing_tableID th').toggle(status);
    } else {
      $('#listing_tableID td:nth-child(' + (th.indexOf(value) + 1) + '), #listing_tableID th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
    }
   }
   $form.on('change', toggleColumn);
   });
   
   $(".table_filtericon").click("on", function(){
    $(".table_column_filter").toggleClass("open");
   });
   $(document).on('click',function(e){
    // $(".table_column_filter").removeClass("open");
   });
   
   $( document ).ready(function() {
    var Proctype = getParameterByName('proc_type') || 'all';
    var intValue = getTabValueByProctype(Proctype);
    
    getPagination(intValue);

   function getPagination(intValue) {
      $("#tabValue").val(intValue);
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

    function getTabValueByProctype(Proctype) {
        switch (Proctype) {
            case 'approve':
                return '1';
            case 'recheck':
                return '3';
            case 'reject':
                return '6';
            case 'hold':
                return '4';
            default:
                return '10'; // Default to 'all'
        }
    }
});
   function downloadexcel() {
      var form = document.createElement("form");
      form.method = "POST";
      form.action = "<?php echo SITE_URL; ?>/basic/asset/asset_panel/procurement_new/procurement_excel.php";
      form.target = "_blank";

      var query = "<?php echo addslashes($res); ?>"; // Safely escaped query

      var fields = {
         intValue: $("#tabValue").val(),
         fromDate: $("#from_date").val().split("-").reverse().join("/"),
         toDate: $("#to_date").val().split("-").reverse().join("/"),
         asetpr: $("#asetpr").val(),
         reqby: $("#reqby").val(),
         reqfor: $("#reqfor").val(),
         item: $("#item").val(),
         costcent: $("#costcent").val(),
         loc: $("#loc").val(),
         subprj: $("#subprj").val(),
         status: $("#status").val(),
         search_input_all: $("#search_input_all").val().trim(),
         query: query
      };

      for (var key in fields) {
         var input = document.createElement("input");
         input.type = "hidden";
         input.name = key;
         input.value = fields[key];
         form.appendChild(input);
      }

      document.body.appendChild(form);
      form.submit();
      document.body.removeChild(form);
   }

   function downloadexcel_all() {
      var form = document.createElement("form");
      form.method = "POST";
      form.action = "<?php echo SITE_URL; ?>/basic/asset/asset_panel/procurement_new/procurement_excel_all.php";
      form.target = "_blank";

      var query = "<?php echo addslashes($res); ?>"; // Safely escaped query

      var fields = {
         intValue: $("#tabValue").val(),
         fromDate: $("#from_date").val().split("-").reverse().join("/"),
         toDate: $("#to_date").val().split("-").reverse().join("/"),
         asetpr: $("#asetpr").val(),
         reqby: $("#reqby").val(),
         reqfor: $("#reqfor").val(),
         item: $("#item").val(),
         costcent: $("#costcent").val(),
         loc: $("#loc").val(),
         subprj: $("#subprj").val(),
         status: $("#status").val(),
         search_input_all: $("#search_input_all").val().trim(),
         query: query
      };

      for (var key in fields) {
         var input = document.createElement("input");
         input.type = "hidden";
         input.name = key;
         input.value = fields[key];
         form.appendChild(input);
      }

      document.body.appendChild(form);
      form.submit();
      document.body.removeChild(form);
   }


   function downloadpdf() {
      var form = document.createElement("form");
      form.method = "POST";
      form.action = "<?php echo SITE_URL; ?>/basic/asset/asset_panel/procurement_new/procurement_pdf.php";
      form.target = "_blank";

      var query = "<?php echo addslashes($res); ?>"; // Safely escaped query

      var fields = {
         intValue: $("#tabValue").val(),
         fromDate: $("#from_date").val().split("-").reverse().join("/"),
         toDate: $("#to_date").val().split("-").reverse().join("/"),
         asetpr: $("#asetpr").val(),
         reqby: $("#reqby").val(),
         reqfor: $("#reqfor").val(),
         item: $("#item").val(),
         costcent: $("#costcent").val(),
         loc: $("#loc").val(),
         subprj: $("#subprj").val(),
         status: $("#status").val(),
         search_input_all: $("#search_input_all").val().trim(),
         query: query
      };

      for (var key in fields) {
         var input = document.createElement("input");
         input.type = "hidden";
         input.name = key;
         input.value = fields[key];
         form.appendChild(input);
      }

      document.body.appendChild(form);
      form.submit();
      document.body.removeChild(form);
   }
</script>
<script>
  $('.date').datetimepicker({
          allowInputToggle: true,
          showClose: true,
          showClear: true,
          showTodayButton: true,
          format:'DD-MM-YYYY',
          icons: {
           time:'fa-sharp fa-solid fa-alarm-clock',
           date:'fa-duotone fa-trash-can',
           up:'fa fa-chevron-up',
           down:'fa fa-chevron-down',
           previous:'fa fa-chevron-left',
           next:'fa fa-chevron-right',
           today:'fa fa-chevron-up',
           clear:'fa fa-trash',
           close:'fa fa-close'
         },
      });
</script>
  
<script>
      function load_data(current, start) {
        $('#listing_tableID td, #listing_tableID th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var query = "<?php echo $res; ?>";
        var intValue = $("#tabValue").val();
        var date1 = $("#from_date").val();
        var fromDate  = date1.split("-").reverse().join("/");
        var date2 = $("#to_date").val();
        var toDate    = date2.split("-").reverse().join("/");
        var asetpr  = $("#asetpr").val();
        var reqby   = $('#reqby').val();
        var reqfor  = $('#reqfor').val();
        var item  = $('#item').val();
        var costcent  = $('#costcent').val();
        var loc  = $('#loc').val();
        var subprj  = $('#subprj').val();
        var status    = $('#status').val();
        var search_input_all = $('#search_input_all').val();
        if (fromDate != '' && toDate != '') {
            query += " AND DATE(x.created_on) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
        }

        if (asetpr) {
        query +=" AND x.aset_pr_no = '" + asetpr + "' ";
        }
        if (reqby) {
         query +=" AND x.req_by = '" + reqby + "' ";
        }
        if (reqfor) {
         query +=" AND a.req_for = '" + reqfor + "' ";
        }
        if (item) {
         query +=" AND w.id = '"+ item + "' ";
        }
        if (costcent) {
         query +=" AND v.id = '"+ costcent + "' ";
        }
        if (loc) {
         query +=" AND x.godown = '"+ loc + "' ";
        }
        if (subprj) {
         query +=" AND b.id = '"+ subprj + "' ";
        }
        if (status) {
         query +=" AND x.status = '"+ status+ "' ";
        }

        if (search_input_all != '') {
            var possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD','YYYY-MM-DD'];
            var is_date = false;
            for (var i = 0; i < possible_formats.length; i++) {
                var format = possible_formats[i];
                var date = moment(search_input_all, format, true);
                if (date.isValid()) {
                    var search_input_all1 = date.format('YYYY-MM-DD');
                    query += " AND DATE(x.created_on) = '" + search_input_all1 + "'";
                    is_date = true;
                    break;
                }
            }
            if (!is_date) {
                query += " AND (x.`aset_pr_no` LIKE '%" + search_input_all + "%'||  x.`created_on` LIKE '%" + search_input_all + "%' ||  z.`fullname` LIKE '%" + search_input_all + "%' || w.`name` LIKE '%" + search_input_all + "%' || b.`spname` LIKE '%" + search_input_all + "%' || v.`pname` LIKE '%" + search_input_all + "%' || x.`godown` LIKE '%" + search_input_all + "%' || x.`status` LIKE '%" + search_input_all + "%' || x.`created_on` LIKE '%" + search_input_all + "%')";
            }
        }


        var limit = $('#maxRows').val();
        var pgNo = current;
        var tab_ID = $("#tabValue").val();
        var ascsortfield, ascsortfield, sortby, field = '';
               ascsortfield = $(".asc").attr('id');
               descsortfield = $(".desc").attr('id');
               
               if(ascsortfield){
                sortby = " ASC";
                field = ascsortfield;
               } else if(descsortfield){
                sortby =  " DESC";
                field = descsortfield; 
               } else{
                 sortby = " GROUP BY x.aset_pr_no ORDER BY x.`id` DESC";
               }
               if(field=='prn'){
                  query += " GROUP BY x.id ORDER BY x.`id`";
               } 
               if(field=='date'){
                query += " GROUP BY x.aset_pr_no ORDER BY x.`created_on`";
               }
               if(field=='reqb'){
                  query += " GROUP BY x.aset_pr_no ORDER BY z.`fullname`";
               }
               if(field=='reqf'){
                query += " GROUP BY x.aset_pr_no ORDER BY a.`req_for`";
               }
               if(field=='itemd'){
                  query += " GROUP BY x.aset_pr_no ORDER BY w.`name`";
               }
               if(field=='cc'){
                  query += " GROUP BY x.aset_pr_no ORDER BY v.`pname`";
               }
               if(field=='subp'){
                  query += " GROUP BY x.aset_pr_no ORDER BY v.`pname`";
               }
               if(field=='loc'){
                  query += " GROUP BY x.aset_pr_no ORDER BY x.`godown`";
               }
               if(field=='sta'){
                  query += " GROUP BY x.aset_pr_no ORDER BY x.`status`";
               }
               if(field=='pend'){
                  query += " GROUP BY x.aset_pr_no ORDER BY x.`status`";
               }
               if(field=='sdate'){
                  query += " GROUP BY x.aset_pr_no ORDER BY x.`created_on`";
               }
               if(field=='id' || field=='act'){
                  query += " GROUP BY x.aset_pr_no ORDER BY x.`id`";
               }
      // query += wherecon;
        query += sortby;
        
      console.log(query);
                $.ajax({
                    url:"get_procurement_pagination.php",
                    method:"POST",                   
                    data:{query:query,page:pgNo,limit:limit,pageName:'proc_details',tab_ID:tab_ID,start:start},
                    beforeSend: function() {
                        $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                    },                    
                    success:function(data)
                    {
                        console.log(data);
                        var obj = jQuery.parseJSON(data);
                        $('#all_data').html(obj['tbl']);
                        $('#rows_count').html(obj['pgHtml']);
                    }
                })
            }
            
            function navPage(current){
              $('li.page-item').removeClass('active');              
              $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
              load_data(current);
         } 
        $(document).ready(function(){
            load_data(); 
            $('#listing_tableID th').addClass('sorting'); 
        });   
        $('#listing_tableID th').on("click", function(){                 
                if ($(this).hasClass("desc")){
                   $('#listing_tableID th').removeClass('desc');
                   $('#listing_tableID th').removeClass('asc');
                    $(this).addClass('asc');
                    
                } else{
                    $('#listing_tableID th').removeClass('desc');
                    $('#listing_tableID th').removeClass('asc');
                    $(this).addClass('desc');

                   
                }
                load_data(); 
            });       
   </script>
