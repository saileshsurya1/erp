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
                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 pull-left px-2">
                     <ul class="nav nav-tabs" id="tab">
                        <?php
                           $result = mysqli_query($con,"SELECT COUNT(*) as created_by FROM `aset_item_creation` ");
                             $total_results = mysqli_fetch_object($result);
                              ?>
                        <li class="active" ><a href="#tab-info-1" onclick="getPagination('1')" data-toggle="tab" aria-expanded="true">All <span class="badge"><?php echo $total_results->created_by; ?></span></a></li>
                        <?php
                           $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `aset_item_creation` WHERE status='1'");
                              $total_results = mysqli_fetch_object($result);
                              ?>
                        <li class=""><a href="#tab-info-2" onclick="getPagination('2')"data-toggle="tab" aria-expanded="false">Approved <span class="badge"><?php echo $total_results->status; ?></span></a>
                        </li>
                        <?php
                           $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `aset_item_creation` WHERE status='6'");
                           $total_results = mysqli_fetch_object($result);
                        ?>
                        <li class=""><a href="#tab-info-4" onclick="getPagination('4')"data-toggle="tab" aria-expanded="false">Reject<span class="badge"><?php echo $total_results->status; ?></span></a></li>
                     </ul>
                  </div>
                  <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                     <h5 class="fw-bolder m-0 pt-1 text-left">Asset Item Details</h5>
                  </div>
                  <div class=" col-lg-3 col-md-3 col-sm-3 col-xs-12 panel-title pull-right p-0">
                     <div class="list_icon text-right mr-1">
                        <input type="hidden" id="tabValue" value="">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadpdf()" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel()" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" id="excelbtn" data-placement="top" title="Download Excel" ><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a href="asset_item_creation.php" class="btn btn-primary btn-xs fw-bolder">Raise</a>
                        <a href="new_index.php"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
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
                                 <input type="hidden" id="currentstatus" value="">
                         <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                               <div class="form-group">
                                <!-- <label for="pname">From Date</label> -->
                                <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" >
                                </div>
                           </div>
                           <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                               <div class="form-group">
                                    <!-- <label for="pname">To Date</label> -->
                                    <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" onchange="myFunction()">
                                </div>
                           </div>
                           <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                               <div class="form-group">
                                   <select name="asetname" id="asetname" class="form-control select2" onchange="myFunction()">
                                       <option value="">Asset Name </option>
                                       <?php
                                       //$dptqry = "SELECT x.mstr_emp_id,z.fullname FROM hr_wfh_emp_details x,mstr_emp z WHERE x.mstr_emp_id=z.id GROUP BY fullname ASC";
                                       $dptqry = "SELECT z.material_name FROM prj_material z GROUP BY material_name ASC";
                                       $fetdptqry = mysqli_query($con, $dptqry);
                                       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                           echo '<option value="' . $getdptj->material_name . '">' . $getdptj->material_name . '</option>';
                                       }
                                       ?>
                                   </select>
                               </div>
                           </div>
                           <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                               <div class="form-group">
                                   <select name="subtype" id="subtype" class="form-control select2" onchange="myFunction()">
                                       <option class="w3-opacity" value="">Sub type</option>
                                       <?php
                                       //$result = mysqli_query($con, "SELECT x.dep_head,y.fullname,y.id as depId FROM hr_wfh_emp_details x,mstr_emp y WHERE x.dep_head=y.id GROUP BY fullname ASC");
                                       $result = mysqli_query($con, "SELECT y.subtypenm,y.id as subID FROM fin_grouping_subtype y WHERE `status`='1' AND   `undergrp` = 'TYPE' AND `grptypnm` = '1' GROUP BY subtypenm ASC");

                                       while ($fetch = mysqli_fetch_object($result)) {
                                           echo '<option value="' . $fetch->subID . '">' . $fetch->subtypenm . '</option>';
                                       }
                                       ?>
                                   </select>
                               </div>
                           </div>
                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                               <div class="form-group">
                                   <select name="itemtype" id="itemtype" class="form-control select2" onchange="myFunction()">
                                       <option value="">Item type</option>
                                       <?php
                                       //$gstqry = "SELECT x.ra,y.fullname,y.id as raId FROM hr_wfh_emp_details x,mstr_emp y WHERE x.ra=y.id GROUP BY fullname ASC";
                                       $gstqry = "SELECT y.itemtype,y.id as raId FROM aset_item_type y GROUP BY itemtype ASC";
                                       $fetchgstqry = mysqli_query($con, $gstqry);
                                       
                                       while ($getgstin = mysqli_fetch_object($fetchgstqry)) {
                                           echo '<option value="' . $getgstin->itemtype . '">' . $getgstin->itemtype . '</option>';
                                       }
                                       ?>
                                   </select>
                               </div>
                           </div>
                           <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                               <div class="form-group">
                                   <select name="usertype" id="usertype" class="form-control select2" onchange="myFunction()">
                                       <option value="">User type </option>
                                       <?php
                                       $gstqry = "SELECT x.asettype FROM aset_aset_type x GROUP BY asettype ASC";
                                       $fetchgstqry = mysqli_query($con, $gstqry);

                                       while ($getgstin = mysqli_fetch_object($fetchgstqry)) {
                                           echo '<option value="' . $getgstin->asettype . '">' . $getgstin->asettype . '</option>';
                                       }
                                       ?>
                                   </select>
                               </div>
                           </div>
                           <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                             <div class="form-group">
                                 <!-- <label for="status"><b>Status :</b></label> -->
                                 <select name="status" id="status" class="form-control select2" onchange="myFunction()">
                                   <!-- <option value="">-- Select Status-- </option> -->
                                     <?php
                                     // $gstqry = "SELECT x.status,x.status as statusId FROM hr_wfh_emp_details x GROUP BY status ASC";
                                     // $fetchgstqry = mysqli_query($con, $gstqry);
                                     
                                     // while ($getstatus = mysqli_fetch_object($fetchgstqry)) {
                                     //     echo '<option value="' . $getstatus->status . '">' . $getstatus->status . '</option>';
                                     // }
                                     ?>
                                     <option value="">Status</option>
                                    <option value="2">Pending</option>
                                    <option value="1">Approved</option>
                                    <option value="3">Recheck</option>
                                    <option value="6">Cancel</option>
                                 </select>
                             </div>
                         </div>
                       <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4">
                           <div class="text-center">
                               <a class="btn btn-bitbucket" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                           </div>
                       </div>
                                
                                 <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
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
                                 <div class="col-lg-2 col-md-2 col-sm-3 col-xs-9 pull-left px-2">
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
                                     <th class="sn">Slno</th>
                                     <th class="invoicenum px-2">Asset Name</th>
                                     <th class="text-center rwqno px-2">UOM</th>
                                     <th class="text-center pi px-2">HSN</th>
                                     <th class="invoicenum px-2">Sub Type</th>
                                     <th class="text-center rwqno px-2">Item Type</th>
                                     <th class="text-center rwqno px-2">User Type</th>
                                     <th class="text-center status px-2">Asset Code</th>
                                     <th class="text-center operations px-2">Status</th>
                                     <th class="text-center operations px-2">Created On</th>
                                     <th class="text-center operations px-2">Pending with</th>
                                     <th class="text-center operations px-2">Operation</th>
                                  </tr>
                              </thead>
                              <tbody>
                                  <?php  
                                     $result = mysqli_query($con,"SELECT a.*, b.subtypenm FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id ORDER BY `id` DESC");
                                     echo "";exit;
                                     $sl=1; 
                                     $created_by = $_SESSION['ERP_SESS_ID'];
                                        while ($fetch = mysqli_fetch_object($result)) {
                                 ?>
                                  <tr>
                                     <td><?php echo $sl++; ?></td>
                                     <td><?php echo $fetch->name; ?></td>
                                     <td><?php echo $fetch->UOM; ?></td>
                                     <td><?php echo $fetch->hsn; ?></td>
                                     <td><?php echo $fetch->subtypenm; ?></td>
                                     <td><?php echo $fetch->consumable; ?></td>
                                     <td><?php echo $fetch->asset_type; ?></td>
                                     <td><?php echo $fetch->asset_code; ?></td>
                                     <td>
                                        <?php
                                          $stage_no  = $fetch->stage;
                                          $stat      = $fetch->status;
                                          $url       = 'asset/asset_panel/asset_listing.php';
                                          $menuid    = getMenuById($con,$url);// provide menu id
                                          $table     = "aset_item_msg_dtls";//details table name
                                          $fieldname = "aset_id";// parent id coulmn name in details table
                                          $refid     = $fetch->id;//parent id of main table
                                          $refcolmn  = "app_status";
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
                                    <td><?php echo $fetch->created_on;?></td>
                                    <td><?php
                                             $empid = $fetch->created_by; 
                                             $url = "asset/asset_panel/asset_listing.php";
                                             $menuid = getMenuById($con, $url);
                                             $deptid = getdeptid($con, $empid);
                                             $stage_no = $fetch->stage;
                                             $stat = $fetch->status; 
                                             if ($stat == 0 || $stat == 2) {
                                                 $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                 $color = 'color:Red';
                                            } else {
                                                 $data = statuswithother($con, 'aset_item_msg_dtls', 'aset_id', $fetch->id, $stat, 'emp_name');
                                                 $color = 'color:Green';
                                            } 
                                        ?>
                                     <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b>
                                    </td>
                                    <td><a href="add_item_creation_view.php?id=<?php echo $fetch->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
                                    <?php if($fetch->status == 0 && $fetch->created_by == $created_by){
                                         echo  "<a href='asset_item_edit.php?id=$fetch->id' class='btn btn-info btn-xs fw-bolder'>Edit</a>" ;
                                     }else if($fetch->status == 3 && $fetch->created_by == $created_by){
                                     echo  "<a href='asset_item_edit.php?id=$fetch->id' class='btn btn-info btn-xs fw-bolder'>Recheck</a>" ;
                                     }?> 
                                    </td>
                                  </tr>
                                  <?php
                                     $i++;    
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
                                     <th class="sn">Slno</th>
                                     <th class="invoicenum px-2">Asset Name</th>
                                     <th class="text-center rwqno px-2">UOM</th>
                                     <th class="text-center pi px-2">HSN</th>
                                     <th class="invoicenum px-2">Sub Type</th>
                                     <th class="text-center rwqno px-2">Item Type</th>
                                     <th class="text-center rwqno px-2">User Type</th>
                                     <th class="text-center status px-2">Asset Code</th>
                                     <th class="text-center operations px-2">Status</th>
                                     <th class="text-center operations px-2">Created On</th>
                                     <th class="text-center operations px-2">Pending with</th>
                                     <th class="text-center operations px-2">Operation</th>
                                  </tr>
                              </thead>
                              <tbody>
                                  <?php  
                                     $result = mysqli_query($con,"SELECT a.*, b.subtypenm FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id AND a.status='1' ORDER BY `id` DESC");
                                     $sl=1; 
                                        while ($fetch = mysqli_fetch_object($result)) {
                                 ?>
                                  <tr>
                                     <td><?php echo $sl++; ?></td>
                                     <td><?php echo $fetch->name; ?></td>
                                     <td><?php echo $fetch->UOM; ?></td>
                                     <td><?php echo $fetch->hsn; ?></td>
                                     <td><?php echo $fetch->subtypenm; ?></td>
                                     <td><?php echo $fetch->consumable; ?></td>
                                     <td><?php echo $fetch->asset_type; ?></td>
                                     <td><?php echo $fetch->asset_code; ?></td>
                                     <td>
                                        <?php
                                          $stage_no  = $fetch->stage;
                                          $stat      = $fetch->status;
                                          $url       = 'asset/asset_panel/asset_listing.php';
                                          $menuid    = getMenuById($con,$url);// provide menu id
                                          $table     = "aset_item_msg_dtls";//details table name
                                          $fieldname = "aset_id";// parent id coulmn name in details table
                                          $refid     = $fetch->id;//parent id of main table
                                          $refcolmn  = "app_status";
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
                                     <td><?php echo $fetch->created_on;?></td>
                                     <td>
                                     <?php
                                         $empid = $fetch->created_by; 
                                         $url = "asset/asset_panel/asset_listing.php";
                                         $menuid = getMenuById($con, $url);
                                         $deptid = getdeptid($con, $empid);
                                         $stage_no = $fetch->stage;
                                         $stat = $fetch->status; 
                                         if ($stat == 0 || $stat == 2) {
                                             $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                             $color = 'color:Red';
                                         } else {
                                             $data = statuswithother($con, 'aset_item_msg_dtls', 'aset_id', $fetch->id, $stat, 'emp_name');
                                             $color = 'color:Green';
                                         } 
                                         ?>
                                     <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b>
                                     </td>
                                     <td class="text-center viewp">
                                       <a href="add_item_creation_view.php?id=<?php echo $fetch->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
                                     </td>
                                  </tr>
                                  <?php
                                     $i++;    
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
                                     <th class="sn">Slno</th>
                                     <th class="invoicenum px-2">Asset Name</th>
                                     <th class="text-center rwqno px-2">UOM</th>
                                     <th class="text-center pi px-2">HSN</th>
                                     <th class="invoicenum px-2">Sub Type</th>
                                     <th class="text-center rwqno px-2">Item Type</th>
                                     <th class="text-center rwqno px-2">User Type</th>
                                     <th class="text-center status px-2">Asset Code</th>
                                     <th class="text-center operations px-2">Status</th>
                                     <th class="text-center operations px-2">Created On</th>
                                     <th class="text-center operations px-2">Pending with</th>
                                     <th class="text-center operations px-2">Operation</th>
                                  </tr>
                              </thead>
                              <tbody>
                                  <?php  
                                     $result = mysqli_query($con,"SELECT a.*, b.subtypenm FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id AND a.status='6' ORDER BY `id` DESC");
                                     $sl=1; 
                                        while ($fetch = mysqli_fetch_object($result)) {
                                 ?>
                                  <tr>
                                     <td><?php echo $sl++; ?></td>
                                     <td><?php echo $fetch->name; ?></td>
                                     <td><?php echo $fetch->UOM; ?></td>
                                     <td><?php echo $fetch->hsn; ?></td>
                                     <td><?php echo $fetch->subtypenm; ?></td>
                                     <td><?php echo $fetch->consumable; ?></td>
                                     <td><?php echo $fetch->asset_type; ?></td>
                                     <td><?php echo $fetch->asset_code; ?></td>
                                     <td> 
                                       <?php
                                          $stage_no  = $fetch->stage;
                                          $stat      = $fetch->status;
                                          $url       = 'asset/asset_panel/asset_listing.php';
                                          $menuid    = getMenuById($con,$url);// provide menu id
                                          $table     = "aset_item_msg_dtls";//details table name
                                          $fieldname = "aset_id";// parent id coulmn name in details table
                                          $refid     = $fetch->id;//parent id of main table
                                          $refcolmn  = "app_status";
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
                                     <td><?php echo $fetch->created_on;?></td>
                                     <td>
                                      <?php
                                         $empid = $fetch->created_by; 
                                         $url = "asset/asset_panel/asset_listing.php";
                                         $menuid = getMenuById($con, $url);
                                         $deptid = getdeptid($con, $empid);
                                         $stage_no = $fetch->stage;
                                         $stat = $fetch->status; 
                                         if ($stat == 0 || $stat == 2) {
                                             $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                             $color = 'color:Red';
                                         } else {
                                             $data = statuswithother($con, 'aset_item_msg_dtls', 'aset_id', $fetch->id, $stat, 'emp_name');
                                             $color = 'color:Green';
                                         } 
                                         ?>
                                     <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b>
                                     </td>
                                     <td class="text-center viewp">
                                       <a href="add_item_creation_view.php?id=<?php echo $fetch->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
                                     </td>
                                  </tr>
                                  <?php
                                     $i++;    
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
   // from date
      $('#fdate').datetimepicker({
       allowInputToggle: true,
       showClose: true,
       showClear: true,
       showTodayButton: true,
       format: "DD/MM/YYYY",
       //format: "DD/MM/YYYY",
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
// to date
      $('#tdate').datetimepicker({
       allowInputToggle: true,
       showClose: true,
       showClear: true,
       showTodayButton: true,
       format: "DD/MM/YYYY",
       //format: "DD/MM/YYYY",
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

   //tooltip mouseover PDF / xsl
   $(function() {
       $('[data-toggle="tooltip"]').tooltip()
   });
   
   
   // Table column filter dynamic 
   $(document).ready(function () {
   $('.hidesection').hide();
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
   
   // $( document ).ready(function() {
   //     intValue = '10';
   //     getPagination(intValue);
   // });
   // function getPagination(intValue) {
   //    $("#tabValue").val(intValue);
   //    }

   // $('#excelbtn').click(function(){
   //    var tabValue = $('#tabValue').val();
   //    //alert(tabValue);
   //    if(tabValue == 10){
   //       $("#listing_tableID").table2excel({
   //          filename: "stock_entry_list(user)_excel",
   //          extend: 'csv'
   //       });
   //    }else if(tabValue == 11){
   //       $("#approve_table").table2excel({
   //          filename: "Asset_item_list(admin)_excel",
   //          extend: 'csv'
   //       });
   //    }else if(tabValue == 1){
   //       $("#recheck_table").table2excel({
   //          filename: "Asset_item_list(approve)_excel",
   //          extend: 'csv'
   //       });
   //    }else if(tabValue == 6){
   //       $("#hold_table").table2excel({
   //          filename: "Asset_item_list(reject)_excel",
   //          extend: 'csv'
   //       });
   //    }
   //    });
   
   // function downloadexcel() {
   //   var select_search = document.getElementById('select_search').value;
   //   var spname = $('#spname').val();
   //   var intValue = $("#tabValue").val();
   //       //alert(spname); 
   //      window.location.replace("<?php echo SITE_URL; ?>/basic/asset/asset_panel/stock_list_excel(back_up).php?intValue=" + intValue + "&select_search=" + select_search + "&spname=" + spname );
   //  }
   //  function downloadpdf() {
   //   var select_search = document.getElementById('select_search').value;
   //   var spname = $('#spname').val();
   //   var intValue = $("#tabValue").val();
   //       //alert(spname); 
   //      window.location.replace("<?php echo SITE_URL; ?>/basic/asset/asset_panel/stock_list_pdf.php?intValue=" + intValue + "&select_search=" + select_search + "&spname=" + spname );
   //  }
</script>
<script>
   $( document ).ready(function() {
       intValue = '1';
       getPagination(intValue);
   });
   function getPagination(intValue) {
      $("#tabValue").val(intValue);
      }
   $('#excelbtn').click(function(){
      var tabValue = $('#tabValue').val();
      //alert(tabValue);
      if(tabValue == 1){
         $("#all_request_table").table2excel({
            filename: "arrear_add(all)_excel",
            extend: 'csv'
         });
      }else if(tabValue == 2){
         $("#approve_table").table2excel({
            filename: "arrear_add(approved)_excel",
            extend: 'csv'
         });
      }else if(tabValue == 4){
         $("#cancel_table").table2excel({
            filename: "arrear_add(approved)_excel",
            extend: 'csv'
         });
      }
      });
   function getPagination(intValue) {
      $("#tabValue").val(intValue);
      }
      function downloadexcel() {
        var tabValue = $('#tabValue').val();
        //alert(tabValue);
        var fromDate   = $("#from_date").val();
        var toDate     = $("#to_date").val();
        var asetname  = $("#asetname").val();
        var subtype   = $('#subtype').val();
        var itemtype  = $('#itemtype').val();
        var usertype  = $('#usertype').val();
        var status    = $('#status').val();
        window.location.replace("<?php echo SITE_URL; ?>/basic/asset/asset_panel/add_asset_excel.php?tabValue=" + tabValue+ "&alltabId=" + 1 + "&fromDate=" + fromDate + "&toDate=" + toDate + "&asetname=" + asetname + "&subtype=" + subtype + "&itemtype=" + itemtype + "&usertype=" + usertype + "&status=" + status );
    }
    function downloadpdf() {
        var tabValue = $('#tabValue').val();
        //alert(tabValue);
        var fromDate   = $("#from_date").val();
        var toDate     = $("#to_date").val();
        var asetname  = $("#asetname").val();
        var subtype   = $('#subtype').val();
        var itemtype  = $('#itemtype').val();
        var usertype  = $('#usertype').val();
        var status    = $('#status').val();
         window.location.replace("<?php echo SITE_URL; ?>/basic/asset/asset_panel/add_asset_pdf.php?tabValue=" + tabValue+ "&alltabId=" + 1 + "&fromDate=" + fromDate + "&toDate=" + toDate + "&asetname=" + asetname + "&subtype=" + subtype + "&itemtype=" + itemtype + "&usertype=" + usertype + "&status=" + status );
    }
    function myFunction(intValue = '') {
    if (intValue == '') {
        var intValue = $("#tabValue").val();
    }
    var fromDate    = $("#from_date").val();
    var toDate      = $("#to_date").val();
    var asetname  = $("#asetname").val();
    var subtype   = $('#subtype').val();
    var itemtype  = $('#itemtype').val();
    var usertype  = $('#usertype').val();
    var status    = $('#status').val();

    //$("#tabValue").val(intValue);
    var dataString  = 'intValue=' + intValue + '&fromDate=' + fromDate + '&toDate=' + toDate + '&asetname=' + asetname + '&subtype=' + subtype + '&itemtype=' + itemtype + '&usertype=' + usertype + '&status=' + status; 
    //alert(dataString);  
    $.ajax({
        type: "POST",
        url: "asset_add_filter.php",
        //data: dataString,
        data:{intValue:intValue,fromDate:fromDate,toDate:toDate,asetname:asetname,subtype:subtype,itemtype:itemtype,usertype:usertype,status:status},
        success: function(data) {
            //console.log(data);
            $('#resultDetails').html(data);
        }
    });
}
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
