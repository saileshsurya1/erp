<?php 
   require_once('../../auth.php');
   require_once('../../config.php'); 
   include('../../workflownotif.php');
   date_default_timezone_set("Asia/Kolkata");
   include_once('../../approvalmatrixfunction.php');
   require_once '../../new_header.php';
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
                           $assetID = array("2","74","316","215","1","55","330","572");
                           $val = '"'.implode('","',$assetID).'"';
                           $result = mysqli_query($con,"SELECT COUNT(*) as id FROM `aset_req_details` WHERE req_by NOT IN ($val)");
                             $total_results = mysqli_fetch_object($result);
                              ?>
                        <li class="active" ><a href="#tab-info-1" onclick="getPagination('10')" data-toggle="tab" aria-expanded="true">User <span class="badge"><?php echo $total_results->id; ?></span></a></li>
                        <?php
                           $assetID = array("2","74","316","215","1","55","330","572");
                           $val = '"'.implode('","',$assetID).'"';
                         
                           $result = mysqli_query($con,"SELECT COUNT(*) as id FROM `aset_req_details` WHERE req_by IN ($val)");
                             $total_results = mysqli_fetch_object($result);
                        ?>
                        <li class="" ><a href="#tab-info-2" onclick="getPagination('11')" data-toggle="tab" aria-expanded="true">Admin <span class="badge"><?php echo $total_results->id; ?></span></a></li>
                        <?php
                           $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `aset_req_details` WHERE status='1'");
                              $total_results = mysqli_fetch_object($result);
                              ?>
                        <li class=""><a href="#tab-info-3" onclick="getPagination('1')"data-toggle="tab" aria-expanded="false">Approved <span class="badge"><?php echo $total_results->status; ?></span></a>
                        </li>
                        <?php
                           $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `aset_req_details` WHERE status='6'");
                           $total_results = mysqli_fetch_object($result);
                        ?>
                        <li class=""><a href="#tab-info-4" onclick="getPagination('6')"data-toggle="tab" aria-expanded="false">Reject<span class="badge"><?php echo $total_results->status; ?></span></a></li>
                     </ul>
                  </div>
                  <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                     <h5 class="fw-bolder m-0 pt-1 text-left">Maintenance Request</h5>
                  </div>
                  <div class=" col-lg-3 col-md-3 col-sm-3 col-xs-12 panel-title pull-right p-0">
                     <div class="list_icon text-right mr-1">
                        <input type="hidden" id="tabValue" value="">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadpdf()" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel()" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" id="excelbtn" data-placement="top" title="Download Excel" ><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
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
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                     <div class="form-group">
                                      <!-- <label for="pname">From Date</label> -->
                                        <input type="text" name="from_date" id="from_date" class="form-control" placeholder="From Date">
                                      </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                     <div class="form-group">
                                          <!-- <label for="pname">To Date</label> -->
                                          <input type="text" name="to_date" id="to_date" class="form-control" placeholder="To Date">
                                      </div>
                                 </div>
                                 <div class="col-md-5">
                                   <form name="text_search" method="GET">                    
                                     <div class="col-lg-5">
                                       <select  name="select_search" class="form-control select2"  id="select_search" onchange="getPic()">
                                           <option value>--select by search--</option>
                                            <option value="1">Date</option> 
                                            <option value="2">Req No.</option>
                                            <option value="3">Reqd By</option>
                                            <option value="4">Status</option>
                                         </select>
                                       </div>
                                     <div class="col-lg-5" >
                                       <select name='spname' class="form-control get-result select2"  id="spname" autocomplete="off" class="w-100" onchange = "myFunction()">
                                       <option value="">Select</option>
                                       </select>
                                      <!-- <input type='date' name='pname' placeholder='Search Asset-Name' class="form-control hidesection" value="" id="pname" onchange = "myFunction()"> -->
                                      <input type="text" name="pname" id="pname" class="form-control hidesection" placeholder="Select Date">

                                      <!-- <input type="text" class="form-control hidesection" name="pname" id="pname" placeholder="Select Date" value="" autocomplete="off" onchange = "myFunction()">
                                             <span class="input-group-addon hidesection"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span> -->
                                     </div>
                                     <!-- <input type="hidden" id="Value" value="">
                                     <div class="col-lg-1">  
                                       <div class="form-group"> 
                                         <input type='submit' name="submitnm" id="submitnm" value='Search' class="btn btn-success btn-xs">
                                       </div>
                                     </div> -->
                                     <!-- <div class="col-lg-2" >
                                       <div class="text-center">
                                       <input type='submit' name="submitnm" id="submitnm" value='Search' class="btn btn-success form-control" >
                                    </div>
                                     </div> -->
                                     <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-1">
                                       <div class="text-center">
                                           <a class="btn btn-bitbucket" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                       </div>
                                   </div>
                                     <!-- <div class="col-lg-2 col-md-2">
                                     <?php //if(isset($_GET['spname'])) { ?>
                                       <a href="stock_list.php" type="button" class="btn btn-info"><span class ="glyphicon glyphicon-refresh"><span></a>
                                     <?php //} ?>
                                     </div> -->
                                    </form>
                                 </div>
                                 <div class="col-lg-1 col-md-1 col-sm-3 col-xs-6">
                                    <div class="num_rows mb-1">
                                       <!--Show Numbers Of Rows -->
                                       <select class="form-control" name="state" id="maxRows">
                                          <option value="10">10</option>
                                          <option value="25">25</option>
                                          <option value="50">50</option>
                                          <option value="100">100</option>
                                          <option value="200">200</option>
                                          <option value="5000">Show ALL Rows</option>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-1 col-md-1 col-sm-3 col-xs-9 pull-left px-2">
                                    <div class="form-group input-group ">
                                       <input type="text" id="search_input_all" onkeyup="FilterkeyWord_all_table()" placeholder="Search.." class="form-control">
                                       <span class="input-group-btn">
                                       <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i>
                                       </button>
                                       </span>
                                    </div>
                                 </div>
                                 <div class="col-lg-1 col-md-2 col-sm-3 col-xs-3 p-0">
                                    <div class="mr-3">
                                       <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                                       <th class="sorting">Slno</th>
                                       <th class="text-center sorting">Date</th>
                                       <th class="text-center sorting"> Req NO</th>
                                       <th class="text-center sorting">Req By</th>
                                       <th class="text-center sorting">Status</th>
                                       <th class="text-center sorting">Pending with</th>
                                       <th class="text-center sorting">Operation</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php
                                    $created_by = $_SESSION['ERP_SESS_ID'];
                                    $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.status as xstatus,x.stage_no as xstage,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.asset_id = w.auto_serial AND w.asset_type = 'User' GROUP BY x.asset_req_no ORDER BY x.id DESC ");

                                            $total_results = mysqli_num_rows($result);
                                            if($total_results == 0) // Set For Record Not Found 
                                            {
                                                $Error_message="NO RECORDS FOUND.";
                                            }
                                         
                                    $i=1; 
                                        while($fetch=mysqli_fetch_object($result))
                                            {
                                    ?>
                              <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $fetch->xdate; ?></td>
                                    <td><?php echo $fetch->asset_req_no; ?></td>
                                    <td><?php echo $fetch->fullname; ?></td>
                                    <?php
                                       $id_req = $fetch->xid;
                                       // echo $id_req;
                                       $query = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_req_to x, mstr_emp y WHERE x.req_id = '$id_req' AND x.req_to = y.id AND y.fullname != 'Others' ORDER BY x.id DESC LIMIT 1");
                                       $fetch_position = mysqli_fetch_object( $query);
                                       
                                       ?>
                                   <td>
                                       <?php
                                          $stage_no  = $fetch->xstage;
                                          $stat      = $fetch->xstatus;
                                          $url       = 'asset/asset_panel/maintenance_list.php';
                                          $menuid    = getMenuById($con,$url);// provide menu id
                                          $table     = "aset_req_to";//details table name
                                          $fieldname = "req_id";// parent id coulmn name in details table
                                          $refid     = $fetch->xid;//parent id of main table
                                          $refcolmn  = "status";
                                          $getfield  ="stage_remark";//to fetch approved by id from details table
                                          if ($stat == '0') {
                                          $status = 'Request Raised';
                                          $color = 'color:Orange';
                                         } else {
                                             $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                                             $color = 'color:green';
                                          }
                                          ?>
                                          <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                    </td>
                                    <td><?php //echo $fetch_position->fullname; ?>
                                       <?php
                                             $empid = $fetch->req_by;
                                             $url = "asset/asset_panel/maintenance_list.php";
                                             $menuid = getMenuById($con, $url);
                                             $deptid = getdeptid($con, $empid);
                                             $stage_no = $fetch->xstage;
                                             $stat = $fetch->xstatus; 

                                             if ($stat == 0 || $stat == 2) {
                                                 $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '','', $deptid, '', $empid);
                                                 $color = 'color:Red';
                                            } else {
                                                 $data = statuswithother($con, 'aset_req_to', 'req_id', $fetch->xid, $stat, 'req_by');
                                                 $color = 'color:Green';
                                            } 
                                        ?>
                                     <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b>
                                    </td>

                                    <td>
                                       <a href="maintenance_dtls_view.php?id=<?php echo $fetch->xid; ?>&a_id=<?php echo $fetch->asset_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>view</b></a>
                                       <?php if($fetch->xstatus == 0 && $fetch->req_by == $created_by){
                                         echo "<a href='maintenance_edit.php?id=$fetch->xid' class='btn btn-info btn-xs fw-bolder'>Edit</a>" ;
                                        }?> 
                                    </td>
                                 </tr>
                           <?php }?>
                              </tbody>
                           </table>
                           <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="rows_count"></div>
                           </div>
                           <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
                              <div class='pagination-container'>
                                 <nav>
                                    <ul class="pagination">
                                    </ul>
                                    <ul class="pagination1"></ul>
                                 </nav>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="tab-pane fade" id="tab-info-2">
                        <div class="table-responsive">
                           <table class="table table-striped table-bordered w-100" id="admin_table">
                              <thead class="bg-dark">
                                 <tr>
                                       <th class="sorting">Slno</th>
                                       <th class="text-center sorting">Date</th>
                                       <th class="text-center sorting"> Req NO</th>
                                       <th class="text-center sorting">Req By</th>
                                       <th class="text-center sorting">Status</th>
                                       <th class="text-center sorting">Pending with</th>
                                       <th class="text-center sorting">Operation</th>
                                    </tr>
                              </thead>
                              <tbody>
                                    <?php
                                    $created_by = $_SESSION['ERP_SESS_ID'];
                                    $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.status as xstatus,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.asset_id = w.auto_serial AND w.asset_type = 'Admin' GROUP BY x.asset_req_no ORDER BY x.id DESC");

                                            $total_results = mysqli_num_rows($result);
                                            if($total_results == 0) // Set For Record Not Found 
                                            {
                                                $Error_message="NO RECORDS FOUND.";
                                            }
                                         
                                    $i=1; 
                                        while($fetch=mysqli_fetch_object($result))
                                            {
                                    ?>
                              <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $fetch->xdate; ?></td>
                                    <td><?php echo $fetch->asset_req_no; ?></td>
                                    <td><?php echo $fetch->fullname; ?></td>
                                    <?php
                                       $id_req = $fetch->xid;
                                       // echo $id_req;
                                       $query = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_req_to x, mstr_emp y WHERE x.req_id = '$id_req' AND x.req_to = y.id AND y.fullname != 'Others' ORDER BY x.id DESC LIMIT 1");
                                       $fetch_position = mysqli_fetch_object( $query);
                                       
                                       ?>
                                   <td>
                                       <?php
                                          $stage_no  = $fetch->stage_no;
                                          $stat      = $fetch->xstatus;
                                          $url       = 'asset/asset_panel/maintenance_list.php';
                                          $menuid    = getMenuById($con,$url);// provide menu id
                                          $table     = "aset_req_to";//details table name
                                          $fieldname = "req_id";// parent id coulmn name in details table
                                          $refid     = $fetch->xid;//parent id of main table
                                          $refcolmn  = "status";
                                          $getfield  ="stage_remark";//to fetch approved by id from details table
                                          if ($stat == '0') {
                                          $status = 'Request Raised';
                                          $color = 'color:Orange';
                                         } else {
                                             $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                                             $color = 'color:green';
                                          }
                                          ?>
                                          <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                    </td>
                                    <td><?php //echo $fetch_position->fullname; ?>
                                       <?php
                                             $empid = $fetch->req_by; 
                                             $url = "asset/asset_panel/maintenance_list.php";
                                             $menuid = getMenuById($con, $url);
                                             $deptid = getdeptid($con, $empid);
                                             $stage_no = $fetch->stage_no;
                                             $stat = $fetch->xstatus; 
                                             if ($stat == 0 || $stat == 2) {
                                                 $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '','', $deptid, '', $empid);
                                                 $color = 'color:Red';
                                            } else {
                                                 $data = statuswithother($con, 'aset_req_to', 'req_id', $fetch->xid, $stat, 'req_by');
                                                 $color = 'color:Green';
                                            } 
                                        ?>
                                     <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b>
                                    </td>

                                    <td>
                                       <a href="maintenance_dtls_view.php?id=<?php echo $fetch->xid; ?>&a_id=<?php echo $fetch->asset_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>view</b></a>
                                       <?php if($fetch->xstatus == 0 && $fetch->req_by == $created_by){
                                         echo "<a href='maintenance_edit.php?id=$fetch->xid' class='btn btn-info btn-xs fw-bolder'>Edit</a>" ;
                                        }?> 
                                    </td>
                                 </tr>
                           <?php }?>
                              </tbody>
                           </table>
                           <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="rows_count"></div>
                           </div>
                           <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
                              <div class='pagination-container'>
                                 <nav>
                                    <ul class="pagination">
                                    </ul>
                                    <ul class="pagination1"></ul>
                                 </nav>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="tab-pane fade" id="tab-info-3">
                        <div class="table-responsive">
                           <table class="table table-striped table-bordered w-100" id="approve_table">
                              <thead class="bg-dark">
                                 <tr>
                                       <th class="sorting">Slno</th>
                                       <th class="text-center sorting">Date</th>
                                       <th class="text-center sorting"> Req NO</th>
                                       <th class="text-center sorting">Req By</th>
                                       <th class="text-center sorting">Status</th>
                                       <th class="text-center sorting">Pending with</th>
                                       <th class="text-center sorting">Operation</th>
                                    </tr>
                              </thead>
                              <tbody>
                                 <?php
                                 $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.status as xstatus,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.asset_id = w.auto_serial AND x.status=1 GROUP BY x.asset_req_no ORDER BY x.id DESC");

                                  $total_results=mysqli_query($result);
                                     if($total_results != 0){
                                       $Error_message="RECORDS NOT FOUND";
                                     }
                                     $i=1;
                                     while($fetch=mysqli_fetch_object($result)){
                                 ?>
                                 <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $fetch->xdate; ?></td>
                                    <td><?php echo $fetch->asset_req_no; ?></td>
                                    <td><?php echo $fetch->fullname; ?></td>
                                    <?php
                                       $id_req = $fetch->xid;
                                       // echo $id_req;
                                       $query = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_req_to x, mstr_emp y WHERE x.req_id = '$id_req' AND x.req_to = y.id AND y.fullname != 'Others' ORDER BY x.id DESC LIMIT 1");
                                       $fetch_position = mysqli_fetch_object( $query);
                                       
                                       ?>
                                   <td>
                                       <?php
                                          $stage_no  = $fetch->stage_no;
                                          $stat      = $fetch->xstatus;
                                          $url       = 'asset/asset_panel/maintenance_list.php';
                                          $menuid    = getMenuById($con,$url);// provide menu id
                                          $table     = "aset_req_to";//details table name
                                          $fieldname = "req_id";// parent id coulmn name in details table
                                          $refid     = $fetch->xid;//parent id of main table
                                          $refcolmn  = "status";
                                          $getfield  ="stage_remark";//to fetch approved by id from details table
                                          if ($stat == '0') {
                                          $status = 'Request Raised';
                                          $color = 'color:Orange';
                                         } else {
                                             $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                                             $color = 'color:green';
                                          }
                                          ?>
                                          <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                    </td>
                                    <td><?php //echo $fetch_position->fullname; ?>
                                       <?php
                                             $empid = $fetch->req_by; 
                                             $url = "asset/asset_panel/maintenance_list.php";
                                             $menuid = getMenuById($con, $url);
                                             $deptid = getdeptid($con, $empid);
                                             $stage_no = $fetch->stage_no;
                                             $stat = $fetch->xstatus; 
                                             if ($stat == 0 || $stat == 2) {
                                                 $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '','', $deptid, '', $empid);
                                                 $color = 'color:Red';
                                            } else {
                                                 $data = statuswithother($con, 'aset_req_to', 'req_id', $fetch->xid, $stat, 'req_by');
                                                 $color = 'color:Green';
                                            } 
                                        ?>
                                     <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b>
                                    </td>

                                    <td>
                                       <a href="maintenance_dtls_view.php?id=<?php echo $fetch->xid; ?>&a_id=<?php echo $fetch->asset_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>view</b></a>
                                    </td>
                                 </tr>
                           <?php }?>
                              </tbody>
                           </table>
                           <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="rows_count"></div>
                           </div>
                           <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
                              <div class='pagination-container'>
                                 <nav>
                                    <ul class="pagination">
                                    </ul>
                                    <ul class="pagination1"></ul>
                                 </nav>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="tab-pane fade" id="tab-info-4">
                        <div class="table-responsive">
                           <table class="table table-striped table-bordered w-100" id="cancel_table">
                              <thead class="bg-dark">
                                 <tr>
                                       <th class="sorting">Slno</th>
                                       <th class="text-center sorting">Date</th>
                                       <th class="text-center sorting"> Req NO</th>
                                       <th class="text-center sorting">Req By</th>
                                       <th class="text-center sorting">Status</th>
                                       <th class="text-center sorting">Pending with</th>
                                       <th class="text-center sorting">Operation</th>
                                    </tr>
                              </thead>
                              <tbody>
                                 <?php
                                 $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.status as xstatus,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.asset_id = w.auto_serial AND x.status=6 GROUP BY x.asset_req_no ORDER BY x.date DESC");

                                  $total_results=mysqli_query($result);
                                     if($total_results != 0){
                                       $Error_message="RECORDS NOT FOUND";
                                     }
                                     $i=1;
                                     while($fetch=mysqli_fetch_object($result)){
                                 ?>
                                 <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $fetch->xdate; ?></td>
                                    <td><?php echo $fetch->asset_req_no; ?></td>
                                    <td><?php echo $fetch->fullname; ?></td>
                                    <?php
                                       $id_req = $fetch->xid;
                                       // echo $id_req;
                                       $query = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_req_to x, mstr_emp y WHERE x.req_id = '$id_req' AND x.req_to = y.id AND y.fullname != 'Others' ORDER BY x.id DESC LIMIT 1");
                                       $fetch_position = mysqli_fetch_object( $query);
                                       
                                       ?>
                                   <td>
                                       <?php
                                          $stage_no  = $fetch->stage_no;
                                          $stat      = $fetch->xstatus;
                                          $url       = 'asset/asset_panel/maintenance_list.php';
                                          $menuid    = getMenuById($con,$url);// provide menu id
                                          $table     = "aset_req_to";//details table name
                                          $fieldname = "req_id";// parent id coulmn name in details table
                                          $refid     = $fetch->xid;//parent id of main table
                                          $refcolmn  = "status";
                                          $getfield  ="stage_remark";//to fetch approved by id from details table
                                          if ($stat == '0') {
                                          $status = 'Request Raised';
                                          $color = 'color:Orange';
                                         } else {
                                             $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                                             $color = 'color:green';
                                          }
                                          ?>
                                          <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                    </td>
                                    <td><?php //echo $fetch_position->fullname; ?>
                                       <?php
                                             $empid = $fetch->req_by; 
                                             $url = "asset/asset_panel/maintenance_list.php";
                                             $menuid = getMenuById($con, $url);
                                             $deptid = getdeptid($con, $empid);
                                             $stage_no = $fetch->stage_no;
                                             $stat = $fetch->xstatus; 
                                             if ($stat == 0 || $stat == 2) {
                                                 $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '','', $deptid, '', $empid);
                                                 $color = 'color:Red';
                                            } else {
                                                 $data = statuswithother($con, 'aset_req_to', 'req_id', $fetch->xid, $stat, 'req_by');
                                                 $color = 'color:Green';
                                            } 
                                        ?>
                                     <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b>
                                    </td>

                                    <td>
                                       <a href="maintenance_dtls_view.php?id=<?php echo $fetch->xid; ?>&a_id=<?php echo $fetch->asset_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>view</b></a>
                                    </td>
                                 </tr>
                           <?php }?>
                              </tbody>
                           </table>
                           <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="rows_count"></div>
                           </div>
                           <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
                              <div class='pagination-container'>
                                 <nav>
                                    <ul class="pagination">
                                    </ul>
                                    <ul class="pagination1"></ul>
                                 </nav>
                              </div>
                           </div>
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
<?php require_once('../../new_footer.php'); ?>

<script>
   //tooltip mouseover PDF / xsl
   $(function() {
       $('[data-toggle="tooltip"]').tooltip()
   });
   
   
   // Table column filter dynamic 
   $(document).ready(function () {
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
    $(".table_column_filter").removeClass("open");
   });
   
   $( document ).ready(function() {
       intValue = '10';
       getPagination(intValue);
   });
   function getPagination(intValue) {
      $("#tabValue").val(intValue);
      }

   $('#excelbtn').click(function(){
      var tabValue = $('#tabValue').val();
      //alert(tabValue);
      if(tabValue == 10){
         $("#listing_tableID").table2excel({
            filename: "procurement(all)_excel",
            extend: 'csv'
         });
      }else if(tabValue == 1){
         $("#approve_table").table2excel({
            filename: "procurement(approved)_excel",
            extend: 'csv'
         });
      }else if(tabValue == 6){
         $("#cancel_table").table2excel({
            filename: "procurement(reject)_excel",
            extend: 'csv'
         });
      }
      });
   
   function downloadexcel() {
     var select_search = document.getElementById('select_search').value;
     var spname        = $('#spname').val();
     var intValue      = $("#tabValue").val();
     var fromDate      = $("#from_date").val();
     var toDate        = $("#to_date").val();
     var pname         = $("#pname").val();
         //alert(spname); 
        window.location.replace("<?php echo SITE_URL; ?>/basic/asset/asset_panel/maintenance_excel.php?intValue=" + intValue + "&select_search=" + select_search + "&spname=" + spname + "&fromDate=" + fromDate + "&toDate=" + toDate);
    }
    function downloadpdf() {
     var select_search = document.getElementById('select_search').value;
     var spname        = $('#spname').val();
     var intValue      = $("#tabValue").val();
     var fromDate      = $("#from_date").val();
     var toDate        = $("#to_date").val();
     var pname         = $("#pname").val();
         //alert(spname); 
        window.location.replace("<?php echo SITE_URL; ?>/basic/asset/asset_panel/maintenance_pdf.php?intValue=" + intValue + "&select_search=" + select_search + "&spname=" + spname );
    }
</script>
<script>
   function getPic() {
     var select_search = document.getElementById('select_search').value;
     //alert(select_search);
     var getSelect = "getSelect";
     
     var dataString  = 'select_search=' + select_search + '&getSelect=' + getSelect;
     if(select_search == '1') {
       //showDate();
         $('.hidesection').show();
        //  $('.get-result').hide();
    }else{
     $.ajax({
        type: "POST",
        url: "mainten_dropdwn.php",
        data:dataString,
        success: function(data) {
            //console.log(data);
            $('.get-result').html(data);
        }
    });
  }
     // if(select_search == '4' || select_search == '10') {
     //   showDate();
     // } else if(select_search == '12' ) {
     //   $('#ldt').load('form3.php').fadeIn('fast');
     // }else if(select_search == '1' ){
     //    $('#ldt').load('form5.php').fadeIn('fast');
     // }else if(select_search == '2' ){
     //   $('#ldt').load('form6.php').fadeIn('fast');
     // }
     //  else if(select_search ==  '15') {
     //   $('#ldt').load('form4.php').fadeIn('fast');
     // } else {
     //   $('#ldt').load('gettxtfld.php').fadeIn('fast');
     // }
   }
   // function showDate() {
   //      $('#pname').datetimepicker({
   //        format:'YYYY-MM-DD',
   //        widgetPositioning:{
   //          horizontal: 'auto',
   //          vertical: 'bottom',
   //        }
   //      });
   //    }

   function myFunction() {
      //alert('hi');
     var select_search = document.getElementById('select_search').value;
     var spname        = $('#spname').val();
     var intValue      = $("#tabValue").val();
     var fromDate      = $("#from_date").val();
     var toDate        = $("#to_date").val();
     var pname         = $("#pname").val();
     //alert(spname);
     // var dataString  = 'select_search=' + select_search + '&spname=' + spname + '&intValue=' + intValue + '&fromDate=' + fromDate + '&toDate=' + toDate + '&pname=' + pname ; 
     //alert(dataString);
     $.ajax({
        type: "POST",
        url: "mainten_filter.php",
        data:{select_search:select_search,spname:spname,intValue:intValue,fromDate:fromDate,toDate:toDate,pname:pname},
        success: function(data) {
            console.log(data);
         $('#resultDetails').html(data);
        }
      });
   }


   $('#from_date').datetimepicker({
       allowInputToggle: true,
       showClose: true,
       showClear: true,
       showTodayButton: true,
       format: "DD/MM/YYYY",
       //format: "DD/MM/YYYY hh:mm:ss A",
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
   $('#to_date').datetimepicker({
       allowInputToggle: true,
       showClose: true,
       showClear: true,
       showTodayButton: true,
       format: "DD/MM/YYYY",
       //format: "DD/MM/YYYY hh:mm:ss A",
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
   }).on("dp.change", function() {
          var intValue = $("#tabValue").val();
          //alert(intValue);
          var fromDate = $("#from_date").val();
          var toDate    = $("#to_date").val();
          $.ajax({
              url:"mainten_filter.php",
              data:{intValue:intValue,fromDate:fromDate,toDate:toDate},
              type:'POST',
              success:function(data) {
                  $('#resultDetails').html(data);
              }
          });
      });
  
      

      $('#pname').datetimepicker({
       allowInputToggle: true,
       showClose: true,
       showClear: true,
       showTodayButton: true,
       format: "DD/MM/YYYY",
       //format: "DD/MM/YYYY hh:mm:ss A",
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
   }).on("dp.change", function() {
          var select_search = document.getElementById('select_search').value;
          var intValue = $("#tabValue").val();
          var pname = $("#pname").val();
          //var toDate    = $("#to_date").val();
          $.ajax({
              url:"mainten_filter.php",
              data:{select_search:select_search,intValue:intValue,pname:pname},
              type:'POST',
              success:function(data) {
                  $('#resultDetails').html(data);
              }
          });
      });
   // $('#ondutydatepicker').datetimepicker({
   //      allowInputToggle: true,
   //      showClose: true,
   //      showClear: true,
   //      showTodayButton: true,
   //      format: "DD-MM-YYYY LT",
   //      icons: {
   //      time:'fa-sharp fa-solid fa-alarm-clock',
   //      date:'fa-duotone fa-trash-can',
   //      up:'fa fa-chevron-up',
   //      down:'fa fa-chevron-down',
   //      previous:'fa fa-chevron-left',
   //      next:'fa fa-chevron-right',
   //      today:'fa fa-chevron-up',
   //      clear:'fa fa-trash',
   //      close:'fa fa-close'
   //    },
   //  }).on("dp.change", function() {
   //        var date    = $(".intimedate").val();
   //        var pname   = $("#p_name").val();
   //        $.ajax({
   //            url:"get_oddate_duration.php",
   //            data:{date:date,pname:pname},
   //            type:'POST',
   //            success:function(response) {
   //                $('.intimedate').css("border","2px solid #ec1313");
   //                $("#error-date").html(response);
   //                $('.intimedate').focus();
   //                return false;
   //            }
   //        });
   //    });

   </script>
   

   <!-- <script type="text/javascript">
      $(document).ready(function() {
        $('#select_search').on('change', function(event) {
          if(select_search == '4' || select_search == '10') {
            $('.hidesection').show();
          }else  {
             $('.hidesection').hide();
          }
        });
      });
   </script> -->
