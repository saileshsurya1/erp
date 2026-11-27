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
                           $assetID = array("2","74","316","215","1","55","12");
                                    if (in_array($_SESSION['ERP_SESS_ID'], $assetID)) {
                                 $created_by= $_SESSION['ERP_SESS_ID'];
                                 $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.pname 
                                   FROM aset_pr as x
                                   LEFT JOIN aset_pr_detail as y on x.id = y.last_id
                                   LEFT JOIN mstr_emp as z on x.req_by = z.id
                                   LEFT JOIN aset_item_creation as w on y.aset_name = w.id
                                   LEFT JOIN prj_project as v on x.project = v.id
                                   GROUP BY x.aset_pr_no
                                   ORDER BY x.id DESC");
                                  } else { 
                                    $emp_id = $_SESSION['ERP_SESS_ID'];
                                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name,u.*,v.pname 
                                     FROM aset_pr as x
                                     LEFT JOIN aset_pr_detail as y on x.id = y.last_id
                                     LEFT JOIN aset_item_creation as w on y.aset_name = w.id
                                     LEFT JOIN aset_pr_req_to as u on x.id = u.pr_id
                                     LEFT JOIN mstr_emp as z on u.req_to = z.id
                                     LEFT JOIN prj_project v on x.project = v.id
                                     WHERE u.req_to = '$emp_id' OR x.req_by = '$emp_id' GROUP BY x.aset_pr_no ORDER BY x.id DESC");
                                 }
                             $total_results = mysqli_num_rows($result);
                              ?>
                        <li class="active" ><a href="#tab-info-1" onclick="getPagination('10')" data-toggle="tab" aria-expanded="true">All <span class="badge"><?php echo $total_results; ?></span></a></li>
                        <?php
                           $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `aset_pr` WHERE status='1'");
                              $total_results = mysqli_fetch_object($result);
                              ?>
                        <li class=""><a href="#tab-info-2" onclick="getPagination('1')"data-toggle="tab" aria-expanded="false">Approved <span class="badge"><?php echo $total_results->status; ?></span></a>
                        </li>
                        <?php
                           $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `aset_pr` WHERE status='6'");
                           $total_results = mysqli_fetch_object($result);
                        ?>
                        <li class=""><a href="#tab-info-3" onclick="getPagination('6')"data-toggle="tab" aria-expanded="false">Reject<span class="badge"><?php echo $total_results->status; ?></span></a></li>
                     </ul>
                  </div>
                  <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                     <h5 class="fw-bolder m-0 pt-1 text-left">Procurement Request</h5>
                  </div>
                  <div class=" col-lg-3 col-md-3 col-sm-3 col-xs-12 panel-title pull-right p-0">
                     <div class="list_icon text-right mr-1">
                        <input type="hidden" id="tabValue" value="">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadpdf()" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel()" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" id="excelbtn" data-placement="top" title="Download Excel" ><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a href="procurement_form.php" class="btn btn-primary btn-xs fw-bolder">Procurement Form</a>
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
                                 <!-- <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1"> -->
                                       <!-- <label for="pname">Form Date</label> -->
                                       <!-- <div class="input-group">
                                          <input type="text" name="ddate" class="form-control" id="fdate" value="" placeholder="Form Date" onchange="myFunction()">
                                          <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1"> -->
                                       <!-- <label for="pname">To Date</label> -->
                                    <!--    <div class="input-group">
                                          <input type="text" name="tdate" class="form-control" id="tdate" value="" placeholder="To Date" onchange="myFunction()">
                                          <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                       </div>
                                    </div>
                                 </div> -->
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                     <div class="form-group">
                                      <!-- <label for="pname">From Date</label> -->
                                        <input type="text" name="from_date" id="from_date" class="form-control" placeholder="From Date">
                                      </div>
                                 </div>
                                 <!-- <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                     <div class="form-group"> -->
                                          <!-- <label for="pname">To Date</label> -->
                                          <!-- <input type="text" name="to_date" id="to_date" class="form-control" placeholder="To Date" onchange="myFunction()">
                                      </div>
                                 </div> -->
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                     <div class="form-group">
                                          <!-- <label for="pname">To Date</label> -->
                                          <input type="text" name="to_date" id="to_date" class="form-control" placeholder="To Date">
                                      </div>
                                 </div>

                                 <!-- <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1"> -->
                                       <!-- <label for="pname">Assigned By</label> -->
                                       <!-- <select name="assignby" class="form-control select2">
                                          <option value="">Assigned By</option>
                                          <option value="">Deenabandhu Dakua</option>
                                          <option value="">Sitesh Moharana</option>
                                          <option value="">Sitesh Moharana</option>
                                          <option value="">Chinmayee Majhi</option>
                                          <option value="">Puja Verma</option>
                                          <option value="">Sradha Suman</option>
                                          <option value="">Souvik Paik</option>
                                          <option value="">Miki Pradhan</option>
                                       </select>
                                    </div>
                                 </div> -->
                                 <div class="col-md-5">
                                   <form name="text_search" method="GET">                    
                                     <div class="col-lg-5">
                                       <select  name="select_search" class="form-control select2"  id="select_search" onchange="getPic()">
                                           <option value>--select by search--</option>
                                            <option value="1">Asset PR No.</option>
                                            <!-- <option value="6">Date</option> -->
                                            <option value="9">Placed By</option>
                                            <option value="8">Cost Center</option>
                                            <option value="7">Location</option>
                                            <!-- <option value="3">Position</option> -->
                                            <option value="2">Status</option>
                                            <option value="4">Stdate</option>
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
                                 <!-- <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1"> -->
                                       <!-- <label for="pname">Assigned To</label> -->
                                       <!-- <select name="assignto" class="form-control select2">
                                          <option value="">Assigned To</option>
                                          <option value="">Deenabandhu Dakua</option>
                                          <option value="">Sitesh Moharana</option>
                                          <option value="">Sitesh Moharana</option>
                                          <option value="">Chinmayee Majhi</option>
                                          <option value="">Puja Verma</option>
                                          <option value="">Sradha Suman</option>
                                          <option value="">Souvik Paik</option>
                                          <option value="">Miki Pradhan</option>
                                       </select>
                                    </div>
                                 </div> -->
                                 <!-- <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                    <div class="text-center">
                                       <input type="submit" name="srcbtn" value="Search" class="btn btn-success form-control">
                                    </div>
                                 </div> -->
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
                                       <th class="sorting">SN</th>
                                       <th class="text-center sorting">Asset PR No</th>
                                       <th class="text-center sorting">Date</th>
                                       <th class="text-center sorting"> Placed By</th>
                                       <th class="text-center sorting">Cost Center</th>
                                       <th class="text-center sorting">Location</th>
                                       <!-- <th class="text-center sorting">Position</th> -->
                                       <th class="text-center sorting">Status</th>
                                       <th class="text-center sorting">Pending With</th>
                                       <th class="text-center sorting">Sdate</th>
                                       <th class="text-center sorting">Operation</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                 <?php
                                  $assetID = array("2","74","316","215","1","55","12");
                                    if (in_array($_SESSION['ERP_SESS_ID'], $assetID)) {
                                 $created_by= $_SESSION['ERP_SESS_ID'];
                                 $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.pname 
                                   FROM aset_pr as x
                                   LEFT JOIN aset_pr_detail as y on x.id = y.last_id
                                   LEFT JOIN mstr_emp as z on x.req_by = z.id
                                   LEFT JOIN aset_item_creation as w on y.aset_name = w.id
                                   LEFT JOIN prj_project as v on x.project = v.id
                                   GROUP BY x.aset_pr_no
                                   ORDER BY x.id DESC");
                                  } else { 
                                    $emp_id = $_SESSION['ERP_SESS_ID'];
                                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name,u.*,v.pname 
                                     FROM aset_pr as x
                                     LEFT JOIN aset_pr_detail as y on x.id = y.last_id
                                     LEFT JOIN aset_item_creation as w on y.aset_name = w.id
                                     LEFT JOIN aset_pr_req_to as u on x.id = u.pr_id
                                     LEFT JOIN mstr_emp as z on u.req_to = z.id
                                     LEFT JOIN prj_project v on x.project = v.id
                                     WHERE u.req_to = '$emp_id' OR x.req_by = '$emp_id' GROUP BY x.aset_pr_no ORDER BY x.id DESC");
                                 }
                                  $total_results=mysqli_query($result);
                                     if($total_results != 0){
                                       $Error_message="RECORDS NOT FOUND";
                                     }
                                     $i=1;
                                     while($fetch=mysqli_fetch_object($result)){
                                 ?>
                                 <tr>

                                    <td><?php echo $i;?></td>
                                    <td><?php echo $fetch->aset_pr_no; ?></td>
                                    <td><?php echo $fetch->created_on; ?></td>
                                    <?php
                                    $id=$fetch->xid;
                                    $query1 = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_pr x, mstr_emp y WHERE x.id = '$id' AND x.req_by = y.id");
                                    $fetch_name = mysqli_fetch_object( $query1);
                                    ?>
                                    <td><?php echo $fetch_name->fullname; ?></td>
                                    <td><?php echo $fetch->pname;?></td>
                                    <td><?php echo $fetch->godown; ?></td>
                                    <?php
                                        $id = $fetch->xid;
                                        $query = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_pr_req_to x, mstr_emp y WHERE x.pr_id = '$id' AND x.req_to = y.id ORDER BY x.id DESC LIMIT 1");

                                        $fetch_position = mysqli_fetch_object( $query);
                                    ?>
                                    <!-- <td><?php //echo $fetch_position->fullname; ?></td> -->
                                    <?php //if($fetch->xstatus == '2') { ?>
                                    <!-- <td><?php //echo "rejected";?></td>
                                    <?php //} else if($fetch->xstatus == '1') { ?>
                                    <td><?php //echo "approved";?></td>
                                    <?php //} else { ?>
                                    <td><?php //echo "pending";?></td>
                                    <?php //} ?> -->
                                    <td>
                                       <?php
                                          $stage_no  = $fetch->stage_no;
                                          $stat      = $fetch->xstatus;
                                          $url       = 'asset/asset_panel/procurement_list.php';
                                          $menuid    = getMenuById($con,$url);// provide menu id
                                          $table     = "aset_pr_req_to";//details table name
                                          $fieldname = "pr_id";// parent id coulmn name in details table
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
                                         //$qry=mysqli_query($con,"SELECT * FROM ")
                                             $empid = $fetch->created_by; 
                                             // $project_id = $fetch->project;
                                             // $subproj_id = '498';
                                             $url = "asset/asset_panel/procurement_list.php";
                                             $menuid = getMenuById($con, $url);
                                             $deptid = getdeptid($con, $empid);
                                             $stage_no = $fetch->stage_no;
                                             $stat = $fetch->xstatus; 
                                             if ($stat == 0 || $stat == 2) {
                                                 $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '','', $deptid, '', $empid);
                                                 $color = 'color:Red';
                                            } else {
                                                 $data = statuswithother($con, 'aset_pr_req_to', 'pr_id', $fetch->xid, $stat, 'req_to');
                                                 $color = 'color:Green';
                                            } 
                                        ?>
                                     <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b>
                                    </td>
                                    <td><?php echo $fetch_position->date; ?></td>
                                    <td><a href="procurement_dtls_view.php?id=<?php echo $fetch->xid;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
                                          <?php if($fetch->xstatus == 0 && $fetch->created_by == $created_by){
                                         echo "<a href='procurement_edit.php?id=$fetch->xid' class='btn btn-info btn-xs fw-bolder'>Edit</a>" ;
                                        }?> 
                                       </td>
                                    </tr>
                                    <?php 
                                    $i++; }
                                    if(isset($Error_message)) {
                                       echo "<tr align='center'><td colspan='11'> $Error_message </td></tr>";
                                        } 
                                    ?>
                              </tbody>
                           </table>
                           <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="rows_count"></div>
                           </div>
                           <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
                              <div class='pagination-container'>
                                 <nav>
                                    <ul class="pagination">
                                       <!--<li class="page-item disabled"><a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a></li>-->
                                       <!--<li class="page-item active"><a class="page-link" href="#">1</a></li>-->
                                       <!--<li class="page-item" aria-current="page"><a class="page-link" href="#">2</a></li>-->
                                       <!--<li class="page-item"><a class="page-link" href="#">3</a></li>-->
                                       <!--<li class="page-item"><a class="page-link" href="#">Next</a></li>-->
                                    </ul>
                                    <ul class="pagination1"></ul>
                                 </nav>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="tab-pane fade" id="tab-info-2">
                        <div class="table-responsive">
                           <table class="table table-striped table-bordered w-100" id="approve_table">
                              <thead class="bg-dark">
                                 <tr>
                                       <th class="sorting">SN</th>
                                       <th class="text-center sorting">Asset PR No</th>
                                       <th class="text-center sorting">Date</th>
                                       <th class="text-center sorting"> Placed By</th>
                                       <th class="text-center sorting">Cost Center</th>
                                       <th class="text-center sorting">Location</th>
                                       <!-- <th class="text-center sorting">Position</th> -->
                                       <th class="text-center sorting">Status</th>
                                       <th class="text-center sorting">Pending With</th>
                                       <th class="text-center sorting">Sdate</th>
                                       <th class="text-center sorting">Operation</th>
                                    </tr>
                              </thead>
                              <tbody>
                                 <?php
                                 $result = $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.pname FROM aset_pr as x LEFT JOIN aset_pr_detail as y on x.id = y.last_id LEFT JOIN mstr_emp as z on x.req_by = z.id LEFT JOIN aset_item_creation as w on y.aset_name = w.id LEFT JOIN prj_project as v on x.project = v.id WHERE x.status='1' AND x.stage_no='11' GROUP BY x.aset_pr_no ORDER BY x.id DESC");

                                  $total_results=mysqli_query($result);
                                     if($total_results != 0){
                                       $Error_message="RECORDS NOT FOUND";
                                     }
                                     $i=1;
                                     while($fetch=mysqli_fetch_object($result)){
                                 ?>
                                 <tr>

                                    <td><?php echo $i;?></td>
                                    <td><?php echo $fetch->aset_pr_no; ?></td>
                                    <td><?php echo $fetch->created_on; ?></td>
                                    <?php
                                    $id=$fetch->xid;
                                    $query1 = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_pr x, mstr_emp y WHERE x.id = '$id' AND x.req_by = y.id");
                                    $fetch_name = mysqli_fetch_object( $query1);
                                    ?>
                                    <td><?php echo $fetch_name->fullname; ?></td>
                                    <td><?php echo $fetch->pname;?></td>
                                    <td><?php echo $fetch->godown; ?></td>
                                    <?php
                                        $id = $fetch->xid;
                                        $query = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_pr_req_to x, mstr_emp y WHERE x.pr_id = '$id' AND x.req_to = y.id ORDER BY x.id DESC LIMIT 1");

                                        $fetch_position = mysqli_fetch_object( $query);
                                    ?>
                                    <!-- <td><?php //echo $fetch_position->fullname; ?></td> -->
                                    <?php //if($fetch->xstatus == '2') { ?>
                                    <!-- <td><?php //echo "rejected";?></td>
                                    <?php //} else if($fetch->xstatus == '1') { ?>
                                    <td><?php //echo "approved";?></td>
                                    <?php //} else { ?>
                                    <td><?php //echo "pending";?></td>
                                    <?php //} ?> -->
                                    <td>
                                       <?php
                                          $stage_no  = $fetch->stage_no;
                                          $stat      = $fetch->xstatus;
                                          $url       = 'asset/asset_panel/procurement_list.php';
                                          $menuid    = getMenuById($con,$url);// provide menu id
                                          $table     = "aset_pr_req_to";//details table name
                                          $fieldname = "pr_id";// parent id coulmn name in details table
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
                                             $empid = $fetch->created_by; 
                                             $url = "asset/asset_panel/procurement_list.php";
                                             $menuid = getMenuById($con, $url);
                                             $deptid = getdeptid($con, $empid);
                                             $stage_no = $fetch->stage_no;
                                             $stat = $fetch->xstatus; 
                                             if ($stat == 0 || $stat == 2) {
                                                 $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                 $color = 'color:Red';
                                            } else {
                                                 $data = statuswithother($con, 'aset_pr_req_to', 'pr_id', $fetch->xid, $stat, 'req_to');
                                                 $color = 'color:Green';
                                            } 
                                        ?>
                                     <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b>
                                    </td>
                                    <td><?php echo $fetch_position->date; ?></td>
                                    <td><a href="procurement_dtls_view.php?id=<?php echo $fetch->xid; ?>"
                                          style="text-decoration:none;"
                                          class="btn btn-primary btn-xs"><b>view</b></a></td>
                                    </tr>
                                    <?php 
                                    $i++; }
                                    if(isset($Error_message)) {
                                       echo "<tr align='center'><td colspan='11'> $Error_message </td></tr>";
                                        } 
                                    ?>
                              </tbody>
                           </table>
                           <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="rows_count"></div>
                           </div>
                           <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
                              <div class='pagination-container'>
                                 <nav>
                                    <ul class="pagination">
                                       <!--<li class="page-item disabled"><a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a></li>-->
                                       <!--<li class="page-item active"><a class="page-link" href="#">1</a></li>-->
                                       <!--<li class="page-item" aria-current="page"><a class="page-link" href="#">2</a></li>-->
                                       <!--<li class="page-item"><a class="page-link" href="#">3</a></li>-->
                                       <!--<li class="page-item"><a class="page-link" href="#">Next</a></li>-->
                                    </ul>
                                    <ul class="pagination1"></ul>
                                 </nav>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="tab-pane fade" id="tab-info-3">
                        <div class="table-responsive">
                           <table class="table table-striped table-bordered w-100" id="cancel_table">
                              <thead class="bg-dark">
                                 <tr>
                                       <th class="sorting">SN</th>
                                       <th class="text-center sorting">Asset PR No</th>
                                       <th class="text-center sorting">Date</th>
                                       <th class="text-center sorting"> Placed By</th>
                                       <th class="text-center sorting">Cost Center</th>
                                       <th class="text-center sorting">Location</th>
                                       <!-- <th class="text-center sorting">Position</th> -->
                                       <th class="text-center sorting">Status</th>
                                       <th class="text-center sorting">Pending With</th>
                                       <th class="text-center sorting">Sdate</th>
                                       <th class="text-center sorting">Operation</th>
                                    </tr>
                              </thead>
                              <tbody>
                                 <?php
                                 $result = $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.pname FROM aset_pr as x LEFT JOIN aset_pr_detail as y on x.id = y.last_id LEFT JOIN mstr_emp as z on x.req_by = z.id LEFT JOIN aset_item_creation as w on y.aset_name = w.id LEFT JOIN prj_project as v on x.project = v.id WHERE x.status='6' GROUP BY x.aset_pr_no ORDER BY x.id DESC");

                                  $total_results=mysqli_query($result);
                                     if($total_results != 0){
                                       $Error_message="RECORDS NOT FOUND";
                                     }
                                     $i=1;
                                     while($fetch=mysqli_fetch_object($result)){
                                 ?>
                                 <tr>

                                    <td><?php echo $i;?></td>
                                    <td><?php echo $fetch->aset_pr_no; ?></td>
                                    <td><?php echo $fetch->created_on; ?></td>
                                    <?php
                                    $id=$fetch->xid;
                                    $query1 = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_pr x, mstr_emp y WHERE x.id = '$id' AND x.req_by = y.id");
                                    $fetch_name = mysqli_fetch_object( $query1);
                                    ?>
                                    <td><?php echo $fetch_name->fullname; ?></td>
                                    <td><?php echo $fetch->pname;?></td>
                                    <td><?php echo $fetch->godown; ?></td>
                                    <?php
                                        $id = $fetch->xid;
                                        $query = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_pr_req_to x, mstr_emp y WHERE x.pr_id = '$id' AND x.req_to = y.id ORDER BY x.id DESC LIMIT 1");

                                        $fetch_position = mysqli_fetch_object( $query);
                                    ?>
                                    <!-- <td><?php //echo $fetch_position->fullname; ?></td> -->
                                    <?php //if($fetch->xstatus == '2') { ?>
                                    <!-- <td><?php //echo "rejected";?></td>
                                    <?php //} else if($fetch->xstatus == '1') { ?>
                                    <td><?php //echo "approved";?></td>
                                    <?php //} else { ?>
                                    <td><?php //echo "pending";?></td>
                                    <?php //} ?> -->
                                    <td>
                                       <?php
                                          $stage_no  = $fetch->stage_no;
                                          $stat      = $fetch->xstatus;
                                          $url       = 'asset/asset_panel/procurement_list.php';
                                          $menuid    = getMenuById($con,$url);// provide menu id
                                          $table     = "aset_pr_req_to";//details table name
                                          $fieldname = "pr_id";// parent id coulmn name in details table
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
                                             $empid = $fetch->created_by; 
                                             $url = "asset/asset_panel/procurement_list.php";
                                             $menuid = getMenuById($con, $url);
                                             $deptid = getdeptid($con, $empid);
                                             $stage_no = $fetch->stage_no;
                                             $stat = $fetch->xstatus; 
                                             if ($stat == 0 || $stat == 2) {
                                                 $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                 $color = 'color:Red';
                                            } else {
                                                 $data = statuswithother($con, 'aset_pr_req_to', 'pr_id', $fetch->xid, $stat, 'req_to');
                                                 $color = 'color:Green';
                                            } 
                                        ?>
                                     <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b>
                                    </td>
                                    <td><?php echo $fetch_position->date; ?></td>
                                    <td><a href="procurement_dtls_view.php?id=<?php echo $fetch->xid; ?>"
                                          style="text-decoration:none;"
                                          class="btn btn-primary btn-xs"><b>view</b></a></td>
                                    </tr>
                                    <?php 
                                    $i++; }
                                    if(isset($Error_message)) {
                                       echo "<tr align='center'><td colspan='11'> $Error_message </td></tr>";
                                        } 
                                    ?>
                              </tbody>
                           </table>
                           <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="rows_count"></div>
                           </div>
                           <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
                              <div class='pagination-container'>
                                 <nav>
                                    <ul class="pagination">
                                       <!--<li class="page-item disabled"><a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a></li>-->
                                       <!--<li class="page-item active"><a class="page-link" href="#">1</a></li>-->
                                       <!--<li class="page-item" aria-current="page"><a class="page-link" href="#">2</a></li>-->
                                       <!--<li class="page-item"><a class="page-link" href="#">3</a></li>-->
                                       <!--<li class="page-item"><a class="page-link" href="#">Next</a></li>-->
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
        window.location.replace("<?php echo SITE_URL; ?>/basic/asset/asset_panel/procurement_excel.php?intValue=" + intValue + "&select_search=" + select_search + "&spname=" + spname + "&fromDate=" + fromDate + "&toDate=" + toDate);
    }
    function downloadpdf() {
     var select_search = document.getElementById('select_search').value;
     var spname        = $('#spname').val();
     var intValue      = $("#tabValue").val();
     var fromDate      = $("#from_date").val();
     var toDate        = $("#to_date").val();
     var pname         = $("#pname").val();
         //alert(spname); 
        window.location.replace("<?php echo SITE_URL; ?>/basic/asset/asset_panel/procurement_pdf.php?intValue=" + intValue + "&select_search=" + select_search + "&spname=" + spname );
    }
</script>
<script>
   function getPic() {
     var select_search = document.getElementById('select_search').value;
     //alert(select_search);
     var getSelect = "getSelect";
     
     var dataString  = 'select_search=' + select_search + '&getSelect=' + getSelect;
     if(select_search == '4') {
       //showDate();
         $('.hidesection').show();
        //  $('.get-result').hide();
    }else{
     $.ajax({
        type: "POST",
        url: "proc_dropdwn.php",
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
        url: "procurement_filter.php",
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
              url:"procurement_filter.php",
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
              url:"procurement_filter.php",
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
