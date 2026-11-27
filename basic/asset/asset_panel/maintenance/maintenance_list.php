<?php 
   require_once('../../../auth.php');
   require_once('../../../config.php'); 
   include('../../../workflownotif.php');
   date_default_timezone_set("Asia/Kolkata");
   include_once('../../../approvalmatrixfunction.php');
   require_once '../../../new_header.php';
   $assetID = array("2","74","316","215","1","55","330","572");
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

    /* #listing_tableID th,
    #listing_tableID td {
        display: none;
    } */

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
    .click{
      cursor: pointer;
      user-select: none;
      z-index: 1;
    }
    @media (min-width: 320px) and (max-width: 767px){
        #listing_tableID thead{
        position: sticky;
        top: 0px;
        z-index: 999;
        background: #f9f9f9;
       }
    }
    #tab-info-1 .table-responsive {
    overflow-x: unset;
   }
  #data_Tbl thead{
    position: sticky;
    top: 50px;
    z-index: 999;
    background: #f9f9f9;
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
                        <?php
                           // $assetID = array("2","74","316","215","1","55","330","572");
                           // $val = '"'.implode('","',$assetID).'"';
                           // $result = mysqli_query($con,"SELECT COUNT(*) as id FROM `aset_req_details` WHERE req_by NOT IN ($val)");
                              $mainten_type = isset($_GET['mainten_type']) ? $_GET['mainten_type'] : 'user'; 
                              if (in_array($_SESSION['ERP_SESS_ID'], $assetID)){
                                    $created_by = $_SESSION['ERP_SESS_ID'];
                                    $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.created_on as xdate,x.appr_status as xstatus,x.stage_no as xstage,x.req_by as xreqby,z.fullname, z.id as zid,y.*,w.*,a.feild_name,a.aset_id  FROM aset_req_details AS x LEFT JOIN mstr_emp AS z ON x.req_by = z.id LEFT JOIN aset_req_to AS y ON y.req_id = x.id LEFT JOIN aset_stock_entry AS w ON x.asset_id = w.auto_serial LEFT JOIN aset_feild_entry_maintain AS a ON a.aset_id = x.id WHERE w.asset_type = 'User' GROUP BY x.asset_req_no ORDER BY x.id DESC ");
                                 }else{
                                    $emp_id = $_SESSION['ERP_SESS_ID'];
                                    $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.created_on as xdate,x.appr_status as xstatus,x.stage_no as xstage,x.req_by as xreqby,z.fullname, z.id as zid,y.*,w.*,a.feild_name,a.aset_id  FROM aset_req_details AS x LEFT JOIN mstr_emp AS z ON x.req_by = z.id LEFT JOIN aset_req_to AS y ON y.req_id = x.id LEFT JOIN aset_stock_entry AS w ON x.asset_id = w.auto_serial LEFT JOIN aset_feild_entry_maintain AS a ON a.aset_id = x.id WHERE x.req_by = '$emp_id' GROUP BY x.asset_req_no ORDER BY x.id DESC"); 
                                 }
                              $total_results = mysqli_num_rows($result);
                              ?>
                        <li class="<?php echo ($mainten_type == 'user') ? 'active' : ''; ?>" ><a href="maintenance_list.php" onclick="getPagination('10')" aria-expanded="true">User <span class="badge"><?php echo $total_results; ?></span></a></li>
                        <?php
                         if (in_array($_SESSION['ERP_SESS_ID'], $assetID)){
                        $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.created_on as xdate,x.appr_status as xstatus,x.stage_no as xstage,x.req_by as xreqby,z.fullname, z.id as zid,y.*,w.*,a.feild_name,a.aset_id  FROM aset_req_details AS x LEFT JOIN mstr_emp AS z ON x.req_by = z.id LEFT JOIN aset_req_to AS y ON y.req_id = x.id LEFT JOIN aset_stock_entry AS w ON x.asset_id = w.auto_serial LEFT JOIN aset_feild_entry_maintain AS a ON a.aset_id = x.id WHERE w.asset_type = 'Admin' GROUP BY x.asset_req_no ORDER BY x.id DESC");
                             $total_results = mysqli_num_rows($result);
                        ?>
                        <li class="<?php echo ($mainten_type == 'admin') ? 'active' : ''; ?>" ><a href="maintenance_list.php?mainten_type=admin" onclick="getPagination('11')"  aria-expanded="true">Admin <span class="badge"><?php echo $total_results; ?></span></a></li>
                        <?php
                           }
                           ?>
                        <?php
                        $emp_id = $_SESSION['ERP_SESS_ID'];
                           if ($emp_id == '55') {
                                 $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.created_on as xdate,x.appr_status as xstatus,x.stage_no as xstage,x.req_by as xreqby,z.fullname, z.id as zid,y.*,w.*,a.feild_name,a.aset_id  FROM aset_req_details AS x LEFT JOIN mstr_emp AS z ON x.req_by = z.id LEFT JOIN aset_req_to AS y ON y.req_id = x.id LEFT JOIN aset_stock_entry AS w ON x.asset_id = w.auto_serial LEFT JOIN aset_feild_entry_maintain AS a ON a.aset_id = x.id WHERE x.appr_status = '1' GROUP BY x.asset_req_no ORDER BY x.date DESC "); 
                                 }else{
                                  $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.created_on as xdate,x.appr_status as xstatus,x.stage_no as xstage,x.req_by as xreqby,z.fullname, z.id as zid,y.*,w.*,a.feild_name,a.aset_id  FROM aset_req_details AS x LEFT JOIN mstr_emp AS z ON x.req_by = z.id LEFT JOIN aset_req_to AS y ON y.req_id = x.id LEFT JOIN aset_stock_entry AS w ON x.asset_id = w.auto_serial LEFT JOIN aset_feild_entry_maintain AS a ON a.aset_id = x.id WHERE x.req_by = '$emp_id' AND x.appr_status = '1' GROUP BY x.asset_req_no ORDER BY x.date DESC "); 
                                 }
                              
                              $total_results = mysqli_num_rows($result);
                              ?>
                        <li class="<?php echo ($mainten_type == 'approve') ? 'active' : ''; ?>"><a href="maintenance_list.php?mainten_type=approve" onclick="getPagination('1')" aria-expanded="false">Approved <span class="badge"><?php echo $total_results; ?></span></a>
                        </li>
                        <?php
                           $emp_id = $_SESSION['ERP_SESS_ID'];
                               if ($emp_id == '55') {
                                 $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.created_on as xdate,x.appr_status as xstatus,x.stage_no as xstage,x.req_by as xreqby,z.fullname, z.id as zid,y.*,w.*,a.feild_name,a.aset_id  FROM aset_req_details AS x LEFT JOIN mstr_emp AS z ON x.req_by = z.id LEFT JOIN aset_req_to AS y ON y.req_id = x.id LEFT JOIN aset_stock_entry AS w ON x.asset_id = w.auto_serial LEFT JOIN aset_feild_entry_maintain AS a ON a.aset_id = x.id WHERE x.appr_status = '6' GROUP BY x.asset_req_no ORDER BY x.date DESC "); 
                                 }else{
                                  $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.created_on as xdate,x.appr_status as xstatus,x.stage_no as xstage,x.req_by as xreqby,z.fullname, z.id as zid,y.*,w.*,a.feild_name,a.aset_id  FROM aset_req_details AS x LEFT JOIN mstr_emp AS z ON x.req_by = z.id LEFT JOIN aset_req_to AS y ON y.req_id = x.id LEFT JOIN aset_stock_entry AS w ON x.asset_id = w.auto_serial LEFT JOIN aset_feild_entry_maintain AS a ON a.aset_id = x.id WHERE x.req_by = '$emp_id' AND x.appr_status = '6' GROUP BY x.asset_req_no ORDER BY x.date DESC "); 
                                 }
                           $total_results = mysqli_num_rows($result);
                        ?>
                        <li class="<?php echo ($mainten_type == 'reject') ? 'active' : ''; ?>"><a href="maintenance_list.php?mainten_type=reject" onclick="getPagination('6')" aria-expanded="false">Reject<span class="badge"><?php echo $total_results; ?></span></a></li>
                     </ul>
                  </div>
                  <div class="col-lg-4 col-md-3 col-sm-3 col-xs-12">
                     <h4 class="fw-bolder m-0 pt-1 text-center">Maintenance Request</h4>
                  </div>
                  <div class=" col-lg-3 col-md-3 col-sm-3 col-xs-12 panel-title pull-right p-0">
                     <div class="list_icon text-right mr-1">
                        <input type="hidden" name="mainten_type" id="mainten_type" value="<?php echo $_GET['mainten_type']?>">
                        <input type="hidden" id="tabValue" value="">
                        <input type="hidden" name="sessionid" id="sessionid" value="<?php echo $sessionid; ?>">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadpdf()" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel()" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <!-- <a class="btn btn-social-icon" data-toggle="tooltip" id="excelbtn" data-placement="top" title="Download Excel" ><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a> -->
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel_all()" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a href="maintenance_form.php" class="btn btn-primary btn-xs fw-bolder">Maintenance Form</a>
                        <!-- <a href="new_index.php"><i class="fa-duotone fa-square-left fa-2xl"></i></a> -->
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
                                          <input type="text" name="from_date" id="from_date" class="form-control" placeholder="From Date">
                                          <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                       </div>
                                    </div>
                                 </div>

                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <div class="input-group date">
                                          <input type="text" name="to_date" id="to_date" class="form-control" placeholder="To Date" onblur="load_data('',0)">
                                          <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                       </div>
                                    </div>
                                 </div>

                               <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                  <div class="form-group mb-1">
                                      <select name="reqno" id="reqno" class="form-control select2" onchange="load_data('',0)">
                                          <option value="">Request No. </option>
                                          <?php
                                          $dptqry = "SELECT asset_req_no FROM aset_req_details ORDER BY id ASC";
                                          $fetdptqry = mysqli_query($con, $dptqry);
                                          while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                             echo '<option value="' . $getdptj->asset_req_no . '">' . $getdptj->asset_req_no . '</option>';
                                          }
                                          ?>
                                      </select>
                                  </div>
                              </div>
                               <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                  <div class="form-group mb-1">
                                      <select name="reqby" id="reqby" class="form-control select2" onchange="load_data('',0)">
                                          <option value="">Request By</option>
                                          <?php
                                            /*
                                            $dptqry = "SELECT x.*,x.id as xid,y.id as yid,y.fullname FROM aset_req_details x,mstr_emp y WHERE x.req_by=y.id GROUP BY y.fullname";
                                            $fetdptqry = mysqli_query($con, $dptqry);
                                            while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                                echo '<option value="' . $getdptj->fullname . '">' . $getdptj->fullname . '</option>';
                                            }
                                            */
                                            $dptqry = "SELECT x.*,x.id as xid,y.id as yid,y.fullname FROM aset_req_details x,mstr_emp y WHERE x.req_by=y.id GROUP BY y.fullname";
                                            $fetdptqry = mysqli_query($con, $dptqry);
                                            while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                               $fetch_id = $getdptj->yid;
                                               $req_by = getAllemployeedetails($con,$fetch_id);
                                                echo '<option value="' . $getdptj->fullname . '">' . $req_by . '</option>';
                                            }
                                          ?>
                                      </select>
                                  </div>
                              </div>
                              <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                  <div class="form-group mb-1">
                                      <select name="reqdesc" id="reqdesc" class="form-control select2" onchange="load_data('',0)">
                                          <option value="">Request Description</option>
                                          <?php
                                          $dptqry = "SELECT feild_name FROM aset_feild_entry_maintain GROUP BY feild_name ORDER BY id ASC";

                                         $fetdptqry = mysqli_query($con, $dptqry);
                                         while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                             echo '<option value="' . $getdptj->feild_name . '">' . $getdptj->feild_name . '</option>';
                                          }
                                          ?>
                                      </select>
                                  </div>
                              </div>
                              <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                  <div class="form-group mb-1">
                                      <select name="asetname" id="asetname" class="form-control select2" onchange="load_data('',0)">
                                          <option value="">Asset name</option>
                                          <?php
                                          $dptqry = "SELECT id,description FROM aset_stock_entry GROUP BY description ORDER BY id ASC";

                                         $fetdptqry = mysqli_query($con, $dptqry);
                                         while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                             echo '<option value="' . $getdptj->id . '">' . $getdptj->description . '</option>';
                                          }
                                          ?>
                                      </select>
                                  </div>
                              </div>
                              <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                  <div class="form-group mb-1">
                                      <select name="serialno" id="serialno" class="form-control select2" onchange="load_data('',0)">
                                          <option value="">Serial no</option>
                                          <?php
                                          $dptqry = "SELECT id,serial_no FROM aset_stock_entry ORDER BY id ASC";

                                         $fetdptqry = mysqli_query($con, $dptqry);
                                         while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                             echo '<option value="' . $getdptj->id . '">' . $getdptj->serial_no . '</option>';
                                          }
                                          ?>
                                      </select>
                                  </div>
                              </div>
                              <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                  <div class="form-group mb-1">
                                      <select name="usedby" id="usedby" class="form-control select2" onchange="load_data('',0)">
                                          <option value="">Used By</option>
                                          <?php
                                          /*
                                          $dptqry = "SELECT x.assaign_to,y.fullname,y.id as yid FROM aset_stock_assaignment x,mstr_emp y WHERE x.assaign_to=y.id GROUP BY x.assaign_to ORDER BY y.id ASC";

                                         $fetdptqry = mysqli_query($con, $dptqry);
                                         while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                             echo '<option value="' . $getdptj->yid . '">' . $getdptj->fullname . '</option>';
                                          }
                                          */
                                            $dptqry = "SELECT x.assaign_to,y.fullname,y.id as yid FROM aset_stock_assaignment x,mstr_emp y WHERE x.assaign_to=y.id GROUP BY x.assaign_to ORDER BY y.id ASC";
                                            $fetdptqry = mysqli_query($con, $dptqry);
                                            while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                                $fetch = $getdptj->yid;
                                                $used_by = getAllemployeedetails($con,$fetch);
                                                echo '<option value="' . $getdptj->yid . '">' . $used_by . '</option>';
                                            }
                                          ?>
                                      </select>
                                  </div>
                              </div>
                               <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                  <div class="form-group mb-1">
                                      <select name="status" id="status" class="form-control select2" onchange="load_data('',0)">
                                          <option value="">Status</option>
                                          <option value='0,2'>Pending</option>
                                          <option value='1'>Approved</option>
                                          <option value='3'>Recheck</option>
                                          <option value='6'>Cancel</option>
                                          <option value='4'>Hold</option>
                                      </select>
                                  </div>
                              </div>
                           
                              <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                                 <div class="input-group mb-1 custom-search-form">
                                   <input type="text" class="form-control" id="search_input_all" onkeyup="load_data('', 0);" placeholder="Search...">
                                   <span class="input-group-btn">
                                     <button class="btn btn-primary" type="button">
                                         <i class="fa fa-search"></i>
                                     </button>
                                   </span>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6"></div>
                              <div class="col-lg-1 col-md-4 col-sm-3 col-xs-12">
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
                              <div class="col-lg-1 col-md-4 col-sm-12 col-xs-12">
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
                                       <th id="id" class="sorting">Slno</th>
                                       <th id="date" class="text-center sorting">Created On</th>
                                       <th id="reqn" class="text-center sorting"> Req NO</th>
                                       <th id="reqn" class="text-center sorting"> Asset Name</th>
                                       <th id="reqn" class="text-center sorting"> Serial No</th>
                                       <th id="reqn" class="text-center sorting"> Used By</th>
                                       <th id="reqb" class="text-center sorting">Req By</th>
                                       <th id="reqb" class="text-center sorting">Req Description</th>
                                       <th id="stat" class="text-center sorting">Status</th>
                                       <th id="pend" class="text-center sorting">Pending with</th>
                                       <th id="act" class="text-center sorting">Operation</th>
                                    </tr>
                                 </thead>
                                 <tbody id="all_data">
                                    <?php 
                                    if ($_GET['mainten_type'] == 'admin') {

                                            $res= "SELECT x.*,x.id as xid,x.date as xdate,x.appr_status as xstatus,x.stage_no as xstage,x.req_by as xreqby,z.fullname, z.id as zid,y.*,w.*,a.feild_name,a.aset_id  FROM aset_req_details AS x LEFT JOIN mstr_emp AS z ON x.req_by = z.id LEFT JOIN aset_req_to AS y ON y.req_id = x.id LEFT JOIN aset_stock_entry AS w ON x.asset_id = w.auto_serial LEFT JOIN aset_feild_entry_maintain AS a ON a.aset_id = x.id WHERE w.asset_type = 'Admin'";

                                        } elseif ($_GET['mainten_type'] == 'approve') {
                                          $emp_id = $_SESSION['ERP_SESS_ID'];
                                          if ($emp_id == '55') {
                                             $res ="SELECT x.*,x.id as xid,x.created_on as xdate,x.appr_status as xstatus,x.stage_no as xstage,x.req_by as xreqby,z.fullname, z.id as zid,y.*,w.*,a.feild_name,a.aset_id  FROM aset_req_details AS x LEFT JOIN mstr_emp AS z ON x.req_by = z.id LEFT JOIN aset_req_to AS y ON y.req_id = x.id LEFT JOIN aset_stock_entry AS w ON x.asset_id = w.auto_serial LEFT JOIN aset_feild_entry_maintain AS a ON a.aset_id = x.id WHERE x.appr_status = '1'"; 
                                             }else{
                                              $res = "SELECT x.*,x.id as xid,x.created_on as xdate,x.appr_status as xstatus,x.stage_no as xstage,x.req_by as xreqby,z.fullname, z.id as zid,y.*,w.*,a.feild_name,a.aset_id  FROM aset_req_details AS x LEFT JOIN mstr_emp AS z ON x.req_by = z.id LEFT JOIN aset_req_to AS y ON y.req_id = x.id LEFT JOIN aset_stock_entry AS w ON x.asset_id = w.auto_serial LEFT JOIN aset_feild_entry_maintain AS a ON a.aset_id = x.id WHERE x.req_by = '$emp_id' AND x.appr_status = '1'"; 
                                             }
                                        } elseif ($_GET['mainten_type'] == 'reject') {
                                          $emp_id = $_SESSION['ERP_SESS_ID'];
                                          if ($emp_id == '55') {
                                             $res = "SELECT x.*,x.id as xid,x.created_on as xdate,x.appr_status as xstatus,x.stage_no as xstage,x.req_by as xreqby,z.fullname, z.id as zid,y.*,w.*,a.feild_name,a.aset_id  FROM aset_req_details AS x LEFT JOIN mstr_emp AS z ON x.req_by = z.id LEFT JOIN aset_req_to AS y ON y.req_id = x.id LEFT JOIN aset_stock_entry AS w ON x.asset_id = w.auto_serial LEFT JOIN aset_feild_entry_maintain AS a ON a.aset_id = x.id WHERE x.appr_status = '6'"; 
                                             }else{
                                              $res = "SELECT x.*,x.id as xid,x.created_on as xdate,x.appr_status as xstatus,x.stage_no as xstage,x.req_by as xreqby,z.fullname, z.id as zid,y.*,w.*,a.feild_name,a.aset_id  FROM aset_req_details AS x LEFT JOIN mstr_emp AS z ON x.req_by = z.id LEFT JOIN aset_req_to AS y ON y.req_id = x.id LEFT JOIN aset_stock_entry AS w ON x.asset_id = w.auto_serial LEFT JOIN aset_feild_entry_maintain AS a ON a.aset_id = x.id WHERE x.req_by = '$emp_id' AND x.appr_status = '6'"; 
                                             }
                                        }else{
                                          if (in_array($_SESSION['ERP_SESS_ID'], $assetID)){
                                             // $res = "SELECT x.*,x.id as xid,x.date as xdate,x.appr_status as xstatus,x.stage_no as xstage,x.req_by as xreqby,z.fullname, z.id as zid,y.*,w.*,a.feild_name,a.aset_id FROM aset_req_details x, mstr_emp z, aset_req_to y,aset_stock_entry w,aset_feild_entry_maintain a WHERE x.req_by = z.id AND y.req_id = x.id AND x.asset_id = w.auto_serial AND a.aset_id = x.id AND w.asset_type = 'User'";

                                            $res="SELECT x.*,x.id as xid,x.created_on as xdate,x.appr_status as xstatus,x.stage_no as xstage,x.req_by as xreqby,z.fullname, z.id as zid,y.*,w.*,a.feild_name,a.aset_id  FROM aset_req_details AS x LEFT JOIN mstr_emp AS z ON x.req_by = z.id LEFT JOIN aset_req_to AS y ON y.req_id = x.id LEFT JOIN aset_stock_entry AS w ON x.asset_id = w.auto_serial LEFT JOIN aset_feild_entry_maintain AS a ON a.aset_id = x.id WHERE w.asset_type = 'User'";
                                             }else{
                                                $emp_id = $_SESSION['ERP_SESS_ID'];
                                                 $res = "SELECT x.*,x.id as xid,x.created_on as xdate,x.appr_status as xstatus,x.stage_no as xstage,x.req_by as xreqby,z.fullname, z.id as zid,y.*,w.*,a.feild_name,a.aset_id  FROM aset_req_details AS x LEFT JOIN mstr_emp AS z ON x.req_by = z.id LEFT JOIN aset_req_to AS y ON y.req_id = x.id LEFT JOIN aset_stock_entry AS w ON x.asset_id = w.auto_serial LEFT JOIN aset_feild_entry_maintain AS a ON a.aset_id = x.id WHERE x.req_by = '$emp_id' ";
                                             }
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
    var Maintentype = getParameterByName('mainten_type') || 'user';
    var intValue = getTabValueByMaintentype(Maintentype);
    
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

    function getTabValueByMaintentype(Maintentype) {
        switch (Maintentype) {
            case 'admin':
                return '11';
            case 'approve':
                return '1';
            case 'reject':
                return '6';
            default:
                return '10'; // Default to 'all'
        }
    }
});

   // $('#excelbtn').click(function(){
   //                  $("#listing_tableID").table2excel({
   //                      exclude: ".oprtn",
   //                      name: "Data",
   //                      filename: "Maintenance_EXCEL",
   //                  });
   //              });
   
   function downloadexcel() {
     var query = "<?php echo $res; ?>";
     var intValue      = $("#tabValue").val();
     var date1         = $("#from_date").val();
     var fromDate      = date1.split("-").reverse().join("/");
     var date2         = $("#from_date").val();
     var toDate        = date2.split("-").reverse().join("/");
     var reqno         = $('#reqno').val();
     var reqby         = $('#reqby').val();
     var reqdesc         = $('#reqdesc').val();
     var asetname         = $('#asetname').val();
     var serialno         = $('#serialno').val();
     var usedby         = $('#usedby').val();
     var status        = $('#status').val();
     var sessionId     = $('#sessionid').val();
     var search_input_all = $('#search_input_all').val();
         //alert(spname); 
        window.location.replace("<?php echo SITE_URL; ?>/basic/asset/asset_panel/maintenance/maintenance_excel.php?query=" +query+ "&intValue=" + intValue + "&fromDate=" + fromDate + "&toDate=" + toDate + "&reqno=" + reqno + "&reqby=" + reqby + "&reqdesc=" + reqdesc+ "&asetname=" + asetname+ "&serialno=" + serialno+ "&usedby=" + usedby+ "&status=" + status + "&sessionId=" + sessionId);
    }
    function downloadpdf() {
     var query = "<?php echo $res; ?>";
     var intValue      = $("#tabValue").val();
     var date1         = $("#from_date").val();
     var fromDate      = date1.split("-").reverse().join("/");
     var date2         = $("#from_date").val();
     var toDate        = date2.split("-").reverse().join("/");
     var reqno         = $('#reqno').val();
     var reqby         = $('#reqby').val();
     var reqdesc         = $('#reqdesc').val();
     var asetname         = $('#asetname').val();
     var serialno         = $('#serialno').val();
     var usedby         = $('#usedby').val();
     var status        = $('#status').val();
     var sessionId     = $('#sessionid').val();
     var search_input_all = $('#search_input_all').val();
         //alert(spname); 
        window.location.replace("<?php echo SITE_URL; ?>/basic/asset/asset_panel/maintenance/maintenance_pdf.php?query=" +query+ "&intValue=" + intValue + "&fromDate=" + fromDate + "&toDate=" + toDate + "&reqno=" + reqno + "&reqby=" + reqby + "&reqdesc=" + reqdesc+ "&asetname=" + asetname+ "&serialno=" + serialno+ "&usedby=" + usedby+ "&status=" + status + "&sessionId=" + sessionId);
    }


    function downloadexcel_all() {
     var query = "<?php echo $res; ?>";
     var intValue      = $("#tabValue").val();
     var date1         = $("#from_date").val();
     var fromDate      = date1.split("-").reverse().join("/");
     var date2         = $("#from_date").val();
     var toDate        = date2.split("-").reverse().join("/");
     var reqno         = $('#reqno').val();
     var reqby         = $('#reqby').val();
     var reqdesc         = $('#reqdesc').val();
     var asetname         = $('#asetname').val();
     var serialno         = $('#serialno').val();
     var usedby         = $('#usedby').val();
     var status        = $('#status').val();
     var sessionId     = $('#sessionid').val();
     var search_input_all = $('#search_input_all').val();
         //alert(spname); 
        window.location.replace("<?php echo SITE_URL; ?>/basic/asset/asset_panel/maintenance/maintenance_excel_all.php?query=" +query+ "&intValue=" + intValue + "&fromDate=" + fromDate + "&toDate=" + toDate + "&reqno=" + reqno + "&reqby=" + reqby + "&reqdesc=" + reqdesc+ "&asetname=" + asetname+ "&serialno=" + serialno+ "&usedby=" + usedby+ "&status=" + status + "&sessionId=" + sessionId);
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
      

      function load_data(current, start) {
        $('#listing_tableID td, #listing_tableID th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        var query = "<?php echo $res; ?>";
        var date1 = $("#from_date").val();
        var fromDate  = date1.split("-").reverse().join("/");
        var date2 = $("#to_date").val();
        var toDate    = date2.split("-").reverse().join("/");
        var intValue      = $("#tabValue").val();
        var reqno   = $('#reqno').val();
        var reqby  = $('#reqby').val();
        var reqdesc  = $('#reqdesc').val();
        var asetname         = $('#asetname').val();
        var serialno         = $('#serialno').val();
        var usedby         = $('#usedby').val();
        var status    = $('#status').val();
        var sessionId     = $('#sessionid').val();
        var search_input_all = $('#search_input_all').val();
        
        if (fromDate != '' && toDate != '') {
            query += " AND DATE(x.created_on) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
        }
        if (reqno) {
        query +=" AND x.asset_req_no = '" + reqno + "' ";
        }
        if (reqby) {
         query +=" AND z.fullname = '" + reqby + "' ";
        }
        if (reqdesc) {
         query +=" AND a.feild_name = '" + reqdesc + "' ";
        }
        if (status) {
         query +=" AND x.appr_status = '"+ status+ "' ";
        }
        if (asetname) {
         query +=" AND w.id = '"+ asetname+ "' ";
        }
        if (serialno) {
         query +=" AND w.id = '"+ serialno+ "' ";
        }
        if (usedby) {
         query +=" AND z.id = '"+ usedby+ "' ";
        }

        if (search_input_all != '') {
            var possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD','YYYY-MM-DD'];
            var is_date = false;
            for (var i = 0; i < possible_formats.length; i++) {
                var format = possible_formats[i];
                var date = moment(search_input_all, format, true);
                if (date.isValid()) {
                    var search_input_all1 = date.format('YYYY-MM-DD');
                    query += " AND DATE(a.created_on) = '" + search_input_all1 + "'";
                    is_date = true;
                    break;
                }
            }
            if (!is_date) {
                query += " AND (x.asset_req_no LIKE '%" + search_input_all + "%'||  z.fullname LIKE '%" + search_input_all + "%'|| a.feild_name LIKE '%" + search_input_all + "%' || w.description LIKE '%" + search_input_all + "%' || w.serial_no LIKE '%" + search_input_all + "%' || z.fullname LIKE '%" + search_input_all + "%' || x.created_on LIKE '%" + search_input_all + "%')";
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
                 sortby = " GROUP BY x.asset_req_no ORDER BY x.id DESC";
               }
               if(field=='date'){
                  query += " GROUP BY x.asset_req_no ORDER BY x.created_on";
               }
               if(field=='reqn'){
                  query += " GROUP BY x.asset_req_no ORDER BY x.asset_req_no";
               }
               if(field=='reqb'){
                  query += " GROUP BY x.asset_req_no ORDER BY y.id";
               }
               if(field=='stat'){
                  query += " GROUP BY x.asset_req_no ORDER BY x.id";
               }
               if(field=='pend'){
                  query += " GROUP BY x.asset_req_no ORDER BY x.id";
               }
               if(field=='id' || field=='act'){
                  query += " GROUP BY x.asset_req_no ORDER BY x.`id`";
               }
         query += sortby;
          console.log(query);
                $.ajax({
        url: "get_maintenance_pagination.php",
        method: "POST",
        data: { query: query, tab_ID:tab_ID,page: pgNo, limit: limit, pageName: 'maintenance_dtls', start: start,sessionId:sessionId },
        beforeSend: function () {
            $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
        },
        success: function (data) {
                 //console.log(data);
            var obj = jQuery.parseJSON(data);

            

            if (obj['tbl'] === '') {
                // No records found
                $('#all_data').html('<tr><td colspan="17" class="text-center">No records found</td></tr>');
                $('#rows_count').html('');
            } else {
                // Records found
                $('#all_data').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
            }
        }
    });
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
 
