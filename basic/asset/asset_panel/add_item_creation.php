<?php
   require_once('../../auth.php');
   require_once('../../config.php');
   include_once('../../workflownotif.php');
   include_once('../../approvalmatrixfunction.php');
   ?>
<?php require_once '../../new_header.php';?>
<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
<!-- Data tables start-->
<!-- <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script> -->
<!--Choosen typing select style-->
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css"> -->
<!--  Data tables end// -->
<script>
   $(document).ready(function() { 
   $('#all_request_table').DataTable();
   $('#pending_table').DataTable();
   $('#approve_table').DataTable();
   $('#cancel_table').DataTable();
   $('#recheck_table').DataTable();
   $('#hold_table').DataTable();
   })
</script>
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
   .dropdown-menu{
   right: 0;
   padding: 0;
   box-shadow: unset;
   border: unset;
   top: 60px;
   }   
   #listing_tableID th,
   #listing_tableID td {
   display: none;
   }
   #listing_tableID th.actv,
   #listing_tableID td.actv {
   display: table-cell;
   }
   #listing_tableID thead {
   position: inherit;
   }
   .table-responsive {
   overflow-x: auto!important;
   }
</style>
<div id="page-wrapper">
<section class="top-sec animatePageIn" id="pageContent">
   <div class="row">
       <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
         <div class="panel tabbed-panel panel-info">
            <div class="panel-heading clearfix p-0">
               <form method="post" id="excelpdfrm">
                  <input type="hidden" name="action" id="axntype" value="lcreport">
                  <input type="hidden" id="type" name="type" value="">
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2" >
                     <ul class="nav nav-tabs" id="tab">
                        <?php
                           $result = mysqli_query($con,"SELECT COUNT(*) as created_by FROM `aset_item_creation` ");
                             $total_results = mysqli_fetch_object($result);
                              ?>
                        <li class="active" ><a href="#tab-info-1" onclick="getPagination('1')" data-toggle="tab" aria-expanded="true">All <span class="badge"><?php echo $total_results->created_by; ?></span></a></li>
                        
                        <?php 
                            $sessionid = $_SESSION['ERP_SESS_ID'];
                            $url = 'asset/asset_panel/asset_listing.php';
                            $menuid = getMenuById($con,$url);
                            $totl = gettotal_pendingcount($con,'aset_item_creation','status','stage',$menuid,$sessionid,'','','','');
                        ?>
                        <li class=""><a href="#tab-info-3" onclick="getPagination('3')"data-toggle="tab" aria-expanded="false">Pending <span class="badge"><?php echo $totl[0]; ; ?></span></a></li>
                        
                        <?php
                           $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `aset_item_creation` WHERE status='3'");
                           $total_results = mysqli_fetch_object($result);
                        ?>
                        <li class=""><a href="#tab-info-5" onclick="getPagination('5')"data-toggle="tab" aria-expanded="false">Recheck<span class="badge"><?php echo $total_results->status; ?></span></a></li>
                        <?php
                           $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `aset_item_creation` WHERE status='4'");
                           $total_results = mysqli_fetch_object($result);
                        ?>
                        <li class=""><a href="#tab-info-6" onclick="getPagination('5')"data-toggle="tab" aria-expanded="false">Hold<span class="badge"><?php echo $total_results->status; ?></span></a></li>
                     </ul>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <h4 class="fw-bolder text-center">Asset Item Listing</h4>
                  </div>
                  <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                  <div class="list_icon text-right mr-1">
                     <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadpdf_all()"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                     <input type="hidden" id="tabValue" value="">
                     <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field" onclick="downloadexcel_all()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" ></i></a>

                     <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel" id="excelbtn"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                     <!-- <a href="new_report.php" class="btn btn-primary btn-xs fw-bolder">Report page</a> -->
                     <!-- <a href="item_creation.php" class="btn btn-primary btn-xs fw-bolder">Raise</a> -->
                     <!-- <a href="hr_wfh_reconcile_form.php" class="btn btn-primary btn-xs fw-bolder">Reconcile</a> -->
                  </div>
               </div>
               </form>
            </div>
            <!-- <div class="panel-body p-0">
               <div class="tab-content">
                  <div class="tab-pane fade active in" id="listing_reqtab">
                     <div class="panel-heading">
                        <div class="row">
                           <form class="" name="search" method="get" action="">
                              <span style="float:right;">
                              <input type='text' name='spname' placeholder='Search Asset-Name' autocomplete='off' style="width:205px;" required>
                              <input type='submit' value='Search' class="btn btn-success btn-xs">
                              </span>
                              <?php //if (isset($_GET['spname'])) { // Show Only if Search Action Performed 
                                 ?>
                              <span style="float:right; padding-right:10px;">
                              <button onClick='javascript:location.href="listing.php"' class="btn btn-primary btn-xs">Refresh</button>
                              </span>
                              <?php //} ?>
                           </form>
                        </div>
                     </div>
                  </div>
               </div>
            </div> -->
         <div class="panel-body p-0">
             <div class="tab-content">
                 <div class="panel-heading">
                     <div class="row">
                         <input type="hidden" id="currentstatus" value="">
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                     <div class="form-group">
                                         <label for="asetname">Asset Name</label>
                                         <select name="asetname" id="asetname" class="form-control select2" onchange="myFunction()">
                                             <option value="">-- Select Asset-- </option>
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
                                         <label for="uom">Uom</label>
                                         <select name="uom" id="uom" class="form-control select2" onchange="myFunction()">
                                             <option value="">--Select Uom-- </option>
                                             <?php
                                            $dptqry = "SELECT y.uom FROM prj_material y GROUP BY uom ASC";
                                             $fetdptqry = mysqli_query($con, $dptqry);
                                             while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                                 echo '<option value="' . $getdptj->uom . '">' . $getdptj->uom . '</option>';
                                             }
                                             ?>
                                         </select>
                                     </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                     <div class="form-group">
                                         <label for="hsn">Hsn </label>
                                         <select name="hsn" id="hsn" class="form-control select2" onchange="myFunction()">
                                             <option value="">-- Select Hsn-- </option>
                                             <?php
                                             //$plcqr = mysqli_query($con, "SELECT x.loc_id,y.id,y.lname FROM hr_wfh_emp_details x,hr_location y WHERE x.loc_id=y.id AND y.id!=0 GROUP BY lname ASC ");
                                             $plcqr = mysqli_query($con, "SELECT y.id,y.hsn_code FROM prj_material y GROUP BY hsn_code ASC ");
                                             
                                             while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                 $select = '';

                                                 echo "<option value='" . $fthplc->hsn_code . "'" . $select . ">" . $fthplc->hsn_code . "</option>";
                                             }
                                             ?>
                                         </select>
                                     </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                     <div class="form-group">
                                         <label for="subtype"><b>Sub type :</b></label>
                                         <select name="subtype" id="subtype" class="form-control select2" onchange="myFunction()">
                                             <option class="w3-opacity" value="">--- Select subtype---</option>
                                             <?php
                                             //$result = mysqli_query($con, "SELECT x.dep_head,y.fullname,y.id as depId FROM hr_wfh_emp_details x,mstr_emp y WHERE x.dep_head=y.id GROUP BY fullname ASC");
                                             $result = mysqli_query($con, "SELECT y.subtypenm,y.id as depId FROM fin_grouping_subtype y WHERE `status`='1' AND   `undergrp` = 'TYPE' AND `grptypnm` = '1' GROUP BY subtypenm ASC");

                                             while ($fetch = mysqli_fetch_object($result)) {
                                                 echo '<option value="' . $fetch->subtypenm . '">' . $fetch->subtypenm . '</option>';
                                             }
                                             ?>
                                         </select>
                                     </div>
                                 </div>
                                  <div class="col-lg-1 col-md-6 col-sm-6 col-xs-12">
                                     <div class="form-group">
                                         <label for="itemtype">Item type :</label>
                                         <select name="itemtype" id="itemtype" class="form-control select2" onchange="myFunction()">
                                             <option value="">-- Select-- </option>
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
                                 <div class="col-lg-1 col-md-6 col-sm-6 col-xs-12">
                                     <div class="form-group">
                                         <label for="usertype">User type :</label>
                                         <select name="usertype" id="usertype" class="form-control select2" onchange="myFunction()">
                                             <option value="">-- Select-- </option>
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
                                 <div class="col-lg-1 col-md-6 col-sm-6 col-xs-12">
                                     <div class="form-group">
                                         <label for="status"><b>Status :</b></label>
                                         <select name="status" id="status" class="form-control select2" onchange="myFunction()">
                                           <!-- <option value="">-- Select Status-- </option> -->
                                             <?php
                                             // $gstqry = "SELECT x.status,x.status as statusId FROM hr_wfh_emp_details x GROUP BY status ASC";
                                             // $fetchgstqry = mysqli_query($con, $gstqry);
                                             
                                             // while ($getstatus = mysqli_fetch_object($fetchgstqry)) {
                                             //     echo '<option value="' . $getstatus->status . '">' . $getstatus->status . '</option>';
                                             // }
                                             ?>
                                             <option value="">--- Select ---</option>
                                            <option value="0" value="2">Pending</option>
                                            <option value="1">Approved</option>
                                            <option value="3">Recheck</option>
                                            <option value="5">Reconcile</option>
                                            <option value="6">Cancel</option>
                                         </select>
                                     </div>
                                 </div>
                                 <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-2">
                                     <div class="text-center">
                                         <a class="btn btn-bitbucket" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                     </div>
                                 </div>
                             </div>
                         </div>
            <div class="panel-body p-0" id="resultDetails">
               <div class="tab-content">
                  <div class="tab-pane fade active in" id="tab-info-1">
                     <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover w-100 table-one " id="all_request_table">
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
                                 <th class="text-center operations px-2">Pending with</th>
                                 <th class="text-center operations px-2">Operation</th>
                              </tr>
                           </thead>
                           <tbody>
                              <?php  
                                 $result = mysqli_query($con,"SELECT a.*, b.subtypenm FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id ORDER BY `id` DESC");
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
                                        // $created_by = $_SESSION['ERP_SESS_ID'];
                                        // $stage_no = $fetch->stage; 
                                        // $stat = $fetch->status; 
                                        // $url = 'assets/asset_panel/listing.php';
                                        // $menuid = getMenuById($con,$url); // provide menu id
                                        // $array =  payliststatus($con,$menuid,$stage_no,$stat);;
                                        // $status = $array[0];
                                        // $color = $array[1];
                                     ?>
                                     <!-- <b style="<?php //echo $color; ?>"><?php //echo $status; ?> -->
                                     <?php
                                          $table = "aset_item_msg_dtls"; //details table name
                                          $fieldname = "aset_id"; // parent id coulmn name in details table
                                          $getfield = "stage_remark";
                                          $refid = $fetch->id;  //parent id of main table
                                          $refcolmn = "app_status";
                                          $stat = $fetch->status;
                                       if ($stat == '0') {
                                           $status = 'Request Raised';
                                           $color = 'color:Orange';
                                       } else {
                                           $status =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn);
                                           $color = 'color:blue';
                                       }
                                          ?>
                                       <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                                 </td>
                                 <td>
                                 <?php
                                  // $created_by = $_SESSION['ERP_SESS_ID'];
                                  // $stage_no = $fetch->stage; 
                                  // $stat = $fetch->status;
                                  // if($stat == '4'){
                                  //     $query_action = mysqli_query($con , "SELECT * FROM  aset_item_msg_details WHERE aset_id = '$fetch->id' ORDER BY `id` DESC limit 1");
                                     
                                  //     $fatch=mysqli_fetch_object($query_action);
                                  //     $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->approved_by'");
                                  //     $empdtlsm = mysqli_fetch_object($empdetailsm); 
                                  //     echo "Hold By ". $empdtlsm->fullname;
                                  // }
                                  //  if($stat == '6'){
                                  //     $query_action = mysqli_query($con , "SELECT * FROM aset_item_msg_details WHERE aset_id = '$fetch->id' ORDER BY `id` DESC limit 1");
                                  //     $fatch=mysqli_fetch_object($query_action);
                                  //     $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->approved_by'");
                                  //     $empdtlsm = mysqli_fetch_object($empdetailsm); 
                                  //     echo "Cancelled By ". $empdtlsm->fullname;
                                  // }
                                  //  if($stat == '3'){
                                  //     $query_action = mysqli_query($con , "SELECT * FROM aset_item_msg_details WHERE aset_id = '$fetch->id' ORDER BY `id` DESC limit 1");
                                  //     $fatch=mysqli_fetch_object($query_action);
                                  //     $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->approved_by'");
                                  //     $empdtlsm = mysqli_fetch_object($empdetailsm); 
                                  //     echo "Rechecked By ". $empdtlsm->fullname;
                                  // }
                                  // if(($stat == '0') || ($stat == '2') || ($stat == '1')){
                                  // $url = 'assets/asset_panel/listing.php';
                                  // $menuid = getMenuById($con,$url);// provide menu id
                                  // $data =  payliststatuswith($con,$menuid,$stage_no,$stat);
                                  // echo $data;
                                  // }
                                  ?>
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
                                 <td><a href="asset_item_creation_view.php?id=<?php echo $fetch->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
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
                     </div>
                  </div>
                  
                  <div class="tab-pane fade" id="tab-info-3">
                     <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover w-100 table-one table-striped tabid" id="pending_table">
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
                                 <th class="text-center operations px-2">Pending with</th>
                                 <th class="text-center operations px-2">Operation</th>
                              </tr>
                           </thead>
                           <tbody>
                              <?php  
                                if($totl[0]>0)
                                {
                                $peding_stg = " a.`stage`= '$totl[1]' AND (a.`status`= '0' OR a.`status`= '2') ";
                                 $result = mysqli_query($con,"SELECT a.*, b.subtypenm FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id AND ".$peding_stg." ORDER BY `id` DESC");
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
                                        // $created_by = $_SESSION['ERP_SESS_ID'];
                                        // $stage_no = $fetch->stage; 
                                        // $stat = $fetch->status; 
                                        // $url = 'assets/asset_panel/listing.php';
                                        // $menuid = getMenuById($con,$url); // provide menu id
                                        // $array =  payliststatus($con,$menuid,$stage_no,$stat);;
                                        // $status = $array[0];
                                        // $color = $array[1];
                                     ?>
                                     <!-- <b style="<?php //echo $color; ?>"><?php //echo $status; ?> -->
                                       <?php
                                          $table = "aset_item_msg_dtls"; //details table name
                                          $fieldname = "aset_id"; // parent id coulmn name in details table
                                          $getfield = "stage_remark";
                                          $refid = $fetch->id;  //parent id of main table
                                          $refcolmn = "app_status";
                                          $stat = $fetch->status;
                                       if ($stat == '0') {
                                           $status = 'Request Raised';
                                           $color = 'color:Orange';
                                       } else {
                                           $status =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn);
                                           $color = 'color:blue';
                                       }
                                          ?>
                                       <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                                 </td>
                                 <td>
                                 <?php
                                  // $created_by = $_SESSION['ERP_SESS_ID'];
                                  // $stage_no = $fetch->stage; 
                                  // $stat = $fetch->status;
                                  // if($stat == '4'){
                                  //     $query_action = mysqli_query($con , "SELECT * FROM  aset_item_msg_details WHERE aset_id = '$fetch->id' ORDER BY `id` DESC limit 1");
                                     
                                  //     $fatch=mysqli_fetch_object($query_action);
                                  //     $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->approved_by'");
                                  //     $empdtlsm = mysqli_fetch_object($empdetailsm); 
                                  //     echo "Hold By ". $empdtlsm->fullname;
                                  // }
                                  //  if($stat == '6'){
                                  //     $query_action = mysqli_query($con , "SELECT * FROM aset_item_msg_details WHERE aset_id = '$fetch->id' ORDER BY `id` DESC limit 1");
                                  //     $fatch=mysqli_fetch_object($query_action);
                                  //     $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->approved_by'");
                                  //     $empdtlsm = mysqli_fetch_object($empdetailsm); 
                                  //     echo "Cancelled By ". $empdtlsm->fullname;
                                  // }
                                  //  if($stat == '3'){
                                  //     $query_action = mysqli_query($con , "SELECT * FROM aset_item_msg_details WHERE aset_id = '$fetch->id' ORDER BY `id` DESC limit 1");
                                  //     $fatch=mysqli_fetch_object($query_action);
                                  //     $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->approved_by'");
                                  //     $empdtlsm = mysqli_fetch_object($empdetailsm); 
                                  //     echo "Rechecked By ". $empdtlsm->fullname;
                                  // }
                                  // if(($stat == '0') || ($stat == '2') || ($stat == '1')){
                                  // $url = 'assets/asset_panel/listing.php';
                                  // $menuid = getMenuById($con,$url);// provide menu id
                                  // $data =  payliststatuswith($con,$menuid,$stage_no,$stat);
                                  // echo $data;
                                  // }
                                  ?>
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
                                   <a href="item_creation_view.php?id=<?php echo $fetch->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
                                 </td>
                              </tr>
                              <?php
                                 $i++;    
                                    }
                                 }
                                 ?> 
                           </tbody>
                        </table>
                     </div>
                  </div>
                  <div class="tab-pane fade" id="tab-info-5">
                     <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover w-100 table-one" id="recheck_table">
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
                                 <th class="text-center operations px-2">Pending with</th>
                                 <th class="text-center operations px-2">Operation</th>
                              </tr>
                           </thead>
                           <tbody>
                              <?php  
                                 $result = mysqli_query($con,"SELECT a.*, b.subtypenm FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id AND a.status='3' ORDER BY `id` DESC");
                                 $sl=1; 
                                    while ($fetch = mysqli_fetch_object($result)) {
                             ?>
                              <tr>
                                 <td><?php echo $sl; ?></td>
                                 <td><?php echo $fetch->name; ?></td>
                                 <td><?php echo $fetch->UOM; ?></td>
                                 <td><?php echo $fetch->hsn; ?></td>
                                 <td><?php echo $fetch->subtypenm; ?></td>
                                 <td><?php echo $fetch->consumable; ?></td>
                                 <td><?php echo $fetch->asset_type; ?></td>
                                 <td><?php echo $fetch->asset_code; ?></td>
                                 <td> 
                                    <?php
                                        // $created_by = $_SESSION['ERP_SESS_ID'];
                                        // $stage_no = $fetch->stage; 
                                        // $stat = $fetch->status; 
                                        // $url = 'assets/asset_panel/listing.php';
                                        // $menuid = getMenuById($con,$url); // provide menu id
                                        // $array =  payliststatus($con,$menuid,$stage_no,$stat);;
                                        // $status = $array[0];
                                        // $color = $array[1];
                                     ?>
                                     <!-- <b style="<?php //echo $color; ?>"><?php //echo $status; ?> -->
                                       <?php
                                          $table = "aset_item_msg_dtls"; //details table name
                                          $fieldname = "aset_id"; // parent id coulmn name in details table
                                          $getfield = "stage_remark";
                                          $refid = $fetch->id;  //parent id of main table
                                          $refcolmn = "app_status";
                                          $stat = $fetch->status;
                                       if ($stat == '0') {
                                           $status = 'Request Raised';
                                           $color = 'color:Orange';
                                       } else {
                                           $status =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn);
                                           $color = 'color:blue';
                                       }
                                          ?>
                                       <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                                 </td>
                                 <td>
                                 <?php
                                  // $created_by = $_SESSION['ERP_SESS_ID'];
                                  // $stage_no = $fetch->stage; 
                                  // $stat = $fetch->status;
                                  // if($stat == '4'){
                                  //     $query_action = mysqli_query($con , "SELECT * FROM  aset_item_msg_details WHERE aset_id = '$fetch->id' ORDER BY `id` DESC limit 1");
                                     
                                  //     $fatch=mysqli_fetch_object($query_action);
                                  //     $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->approved_by'");
                                  //     $empdtlsm = mysqli_fetch_object($empdetailsm); 
                                  //     echo "Hold By ". $empdtlsm->fullname;
                                  // }
                                  //  if($stat == '6'){
                                  //     $query_action = mysqli_query($con , "SELECT * FROM aset_item_msg_details WHERE aset_id = '$fetch->id' ORDER BY `id` DESC limit 1");
                                  //     $fatch=mysqli_fetch_object($query_action);
                                  //     $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->approved_by'");
                                  //     $empdtlsm = mysqli_fetch_object($empdetailsm); 
                                  //     echo "Cancelled By ". $empdtlsm->fullname;
                                  // }
                                  //  if($stat == '3'){
                                  //     $query_action = mysqli_query($con , "SELECT * FROM aset_item_msg_details WHERE aset_id = '$fetch->id' ORDER BY `id` DESC limit 1");
                                  //     $fatch=mysqli_fetch_object($query_action);
                                  //     $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->approved_by'");
                                  //     $empdtlsm = mysqli_fetch_object($empdetailsm); 
                                  //     echo "Rechecked By ". $empdtlsm->fullname;
                                  // }
                                  // if(($stat == '0') || ($stat == '2') || ($stat == '1')){
                                  // $url = 'assets/asset_panel/listing.php';
                                  // $menuid = getMenuById($con,$url);// provide menu id
                                  // $data =  payliststatuswith($con,$menuid,$stage_no,$stat);
                                  // echo $data;
                                  // }
                                  ?>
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
                                   <a href="item_creation_view.php?id=<?php echo $fetch->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
                                 </td>
                              </tr>
                              <?php
                                 $i++;    
                                    }
                                 ?> 
                           </tbody>
                        </table>
                     </div>
                  </div>
                  <div class="tab-pane fade" id="tab-info-6">
                     <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover w-100 table-one" id="hold_table">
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
                                 <th class="text-center operations px-2">Pending with</th>
                                 <th class="text-center operations px-2">Operation</th>
                              </tr>
                           </thead>
                           <tbody>
                              <?php  
                                 $result = mysqli_query($con,"SELECT a.*, b.subtypenm FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id AND a.status='4' ORDER BY `id` DESC");
                                 $sl=1; 
                                    while ($fetch = mysqli_fetch_object($result)) {
                             ?>
                              <tr>
                                 <td><?php echo $sl; ?></td>
                                 <td><?php echo $fetch->name; ?></td>
                                 <td><?php echo $fetch->UOM; ?></td>
                                 <td><?php echo $fetch->hsn; ?></td>
                                 <td><?php echo $fetch->subtypenm; ?></td>
                                 <td><?php echo $fetch->consumable; ?></td>
                                 <td><?php echo $fetch->asset_type; ?></td>
                                 <td><?php echo $fetch->asset_code; ?></td>
                                 <td> 
                                    <?php
                                        // $created_by = $_SESSION['ERP_SESS_ID'];
                                        // $stage_no = $fetch->stage; 
                                        // $stat = $fetch->status; 
                                        // $url = 'assets/asset_panel/listing.php';
                                        // $menuid = getMenuById($con,$url); // provide menu id
                                        // $array =  payliststatus($con,$menuid,$stage_no,$stat);;
                                        // $status = $array[0];
                                        // $color = $array[1];
                                     ?>
                                     <!-- <b style="<?php //echo $color; ?>"><?php //echo $status; ?> -->
                                       <?php
                                          $table = "aset_item_msg_dtls"; //details table name
                                          $fieldname = "aset_id"; // parent id coulmn name in details table
                                          $getfield = "stage_remark";
                                          $refid = $fetch->id;  //parent id of main table
                                          $refcolmn = "app_status";
                                          $stat = $fetch->status;
                                       if ($stat == '0') {
                                           $status = 'Request Raised';
                                           $color = 'color:Orange';
                                       } else {
                                           $status =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn);
                                           $color = 'color:blue';
                                       }
                                          ?>
                                       <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                                 </td>
                                 <td>
                                 <?php
                                  // $created_by = $_SESSION['ERP_SESS_ID'];
                                  // $stage_no = $fetch->stage; 
                                  // $stat = $fetch->status;
                                  // if($stat == '4'){
                                  //     $query_action = mysqli_query($con , "SELECT * FROM  aset_item_msg_details WHERE aset_id = '$fetch->id' ORDER BY `id` DESC limit 1");
                                     
                                  //     $fatch=mysqli_fetch_object($query_action);
                                  //     $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->approved_by'");
                                  //     $empdtlsm = mysqli_fetch_object($empdetailsm); 
                                  //     echo "Hold By ". $empdtlsm->fullname;
                                  // }
                                  //  if($stat == '6'){
                                  //     $query_action = mysqli_query($con , "SELECT * FROM aset_item_msg_details WHERE aset_id = '$fetch->id' ORDER BY `id` DESC limit 1");
                                  //     $fatch=mysqli_fetch_object($query_action);
                                  //     $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->approved_by'");
                                  //     $empdtlsm = mysqli_fetch_object($empdetailsm); 
                                  //     echo "Cancelled By ". $empdtlsm->fullname;
                                  // }
                                  //  if($stat == '3'){
                                  //     $query_action = mysqli_query($con , "SELECT * FROM aset_item_msg_details WHERE aset_id = '$fetch->id' ORDER BY `id` DESC limit 1");
                                  //     $fatch=mysqli_fetch_object($query_action);
                                  //     $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->approved_by'");
                                  //     $empdtlsm = mysqli_fetch_object($empdetailsm); 
                                  //     echo "Rechecked By ". $empdtlsm->fullname;
                                  // }
                                  // if(($stat == '0') || ($stat == '2') || ($stat == '1')){
                                  // $url = 'assets/asset_panel/listing.php';
                                  // $menuid = getMenuById($con,$url);// provide menu id
                                  // $data =  payliststatuswith($con,$menuid,$stage_no,$stat);
                                  // echo $data;
                                  // }
                                  ?>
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
                                   <a href="item_creation_view.php?id=<?php echo $fetch->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
                                 </td>
                              </tr>
                              <?php
                                 $i++;    
                                    }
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
</section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php');?>
<script>
   $(function () {
      $('[data-toggle="tooltip"]').tooltip()
   });
   // $("#data_Tbl").dataTable();
    $('.checkAll').change(function() {
         if (this.checked) {
             $('#listing_tableID th, #listing_tableID td').addClass('actv');
             $('.toggles :checkbox').prop('checked', false);
             
         } else {
             $('#listing_tableID th, #listing_tableID td').removeClass('actv');
             $('.toggles :checkbox').prop('checked', true); 
         }
     });
     $(document).ready(function () {
        getPagination(1);
         $('#listing_tableID th, #listing_tableID td').addClass('actv');
         $('.toggles :checkbox').prop('checked', true);
         let $form = $('.toggles');
         function toggleColumn(event) {
             let $checkbox = $(event.target);
             let value = $checkbox.val();
             let $target = $(`.${value}`);
             if ($checkbox.is(':checked')) {
                 $target.addClass('actv');
             } else {
                 $target.removeClass('actv');
                 $('.checkAll:checkbox').prop('checked', false);
             }
         }
         $form.on('change', toggleColumn);
     });
</script>
<script>
   getPagination('#listing_tableID');
   function getPagination(table) {
      $('#maxRows').on('change', function () {
         $('.pagination').html(''); // reset pagination div
         var trnum = 0; // reset tr counter 
         var maxRows = parseInt($(this).val()); // get Max Rows from select option
   
         var totalRows = $(table + ' tbody tr').length; // numbers of rows 
         $(table + ' tr:gt(0)').each(function () { // each TR in  table and not the header
            trnum++; // Start Counter 
            if (trnum > maxRows) { // if tr number gt maxRows
               $(this).hide(); // fade it out 
            }
            if (trnum <= maxRows) {
               $(this).show();
            } // else fade in Important in case if it ..
         }); //  was fade out to fade it in 
         if (totalRows > maxRows) { // if tr total rows gt max rows option
            var pagenum = Math.ceil(totalRows / maxRows); // ceil total(rows/maxrows) to get ..  
            //  numbers of pages 
            for (var i = 1; i <= pagenum;) { // for each page append pagination li 
               $('.pagination').append('<li data-page="' + i + '">\
                     <span>' + i++ + '<span class="sr-only">(current)</span></span>\
                   </li>').show();
            } // end for i 
         } // end if row count > max rows
         $('.pagination li:first-child').addClass('active'); // add active class to the first li 
         //SHOWING ROWS NUMBER OUT OF TOTAL DEFAULT
         showig_rows_count(maxRows, 1, totalRows);
         //SHOWING ROWS NUMBER OUT OF TOTAL DEFAULT
         $('.pagination li').on('click', function (e) {
            e.preventDefault();
            var pageNum = $(this).attr('data-page');
            var trIndex = 0;
            $('.pagination li').removeClass('active');
            $(this).addClass('active');
            //SHOWING ROWS NUMBER OUT OF TOTAL
            showig_rows_count(maxRows, pageNum, totalRows);
            //SHOWING ROWS NUMBER OUT OF TOTAL
            $(table + ' tr:gt(0)').each(function () { // each tr in table not the header
               trIndex++; // tr index counter 
               // if tr index gt maxRows*pageNum or lt maxRows*pageNum-maxRows fade if out
               if (trIndex > (maxRows * pageNum) || trIndex <= ((maxRows * pageNum) - maxRows)) {
                  $(this).hide();
               } else {
                  $(this).show();
               } //else fade in 
            }); // end of for each tr in table
         });
      });
   }
   function FilterkeyWord_all_table() {
      //alert('hi');
      // Count td if you want to search on all table instead of specific column
      var count = $('.table').children('tbody').children('tr:first-child').children('td').length;
      // Declare variables
      var input, filter, table, tr, td, i;
      input = document.getElementById("search_input_all");
      var input_value = document.getElementById("search_input_all").value;
      filter = input.value.toLowerCase();
      if (input_value != '') {
         table = document.getElementById("listing_tableID");
         tr = table.getElementsByTagName("tr");
         // Loop through all table rows, and hide those who don't match the search query
         for (i = 1; i < tr.length; i++) {
            var flag = 0;
            for (j = 0; j < count; j++) {
               td = tr[i].getElementsByTagName("td")[j];
               if (td) {
                  var td_text = td.innerHTML;
                  if (td.innerHTML.toLowerCase().indexOf(filter) > -1) {
                     //var td_text = td.innerHTML;  
                     //td.innerHTML = 'shaban';
                     flag = 1;
                  } else {
                     //DO NOTHING
                  }
               }
            }
            if (flag == 1) {
               tr[i].style.display = "";
            } else {
               tr[i].style.display = "none";
            }
         }
      } else {
         //RESET TABLE
         $('#maxRows').trigger('change');
      }
   }
</script>
<script>
   // $(document).ready(function() {
   //      $('#all_request_table,#approve_table,#pending_table,#cancel_table,#recheck_table').DataTable({
   //          "aaSorting": []
   //      });
   //  });
   $('#excelbtn').click(function(){
      var tabValue = $('#tabValue').val();
      //alert(tabValue);
      if(tabValue == 1){
         $("#all_request_table").table2excel({
            filename: "Asset_item_list(all)_excel",
            extend: 'csv'
         });
      }else if(tabValue == 2){
         $("#approve_table").table2excel({
            filename: "Asset_item_list(approved)_excel",
            extend: 'csv'
         });
      }else if(tabValue == 3){
         $("#pending_table").table2excel({
            filename: "Asset_item_list(pending)_excel",
            extend: 'csv'
         });
      }else if(tabValue == 4){
         $("#cancel_table").table2excel({
            filename: "Asset_item_list(reject)_excel",
            extend: 'csv'
         });
      }
      });
   function getPagination(intValue) {
      $("#tabValue").val(intValue);
      }
      function downloadexcel_all() {
        var tabValue = $('#tabValue').val();
        //alert(tabValue);
        var alltabId = 1;
         window.location.replace("<?php echo SITE_URL; ?>/basic/assets/aset_panel/asset_list_excel.php?tabValue=" + tabValue+ "&alltabId=" + 1  );
    }
    function downloadpdf_all() {
        var tabValue = $('#tabValue').val();
        var alltabId = 1;
         window.location.replace("<?php echo SITE_URL; ?>/basic/assets/aset_panel/asset_list_pdf.php?tabValue=" + tabValue+ "&alltabId=" + 1  );
    }
    function myFunction(intValue = '') {
    if (intValue == '') {
        var intValue = $("#tabValue").val();
    }
    var asetname  = $("#asetname").val();
    var uom       = $("#uom").val();
    var hsn       = $('#hsn').val();
    var subtype   = $('#subtype').val();
    var itemtype  = $('#itemtype').val();
    var usertype  = $('#usertype').val();
    var status    = $('#status ').val();

    //$("#tabValue").val(intValue);
    var dataString  = 'intValue=' + intValue + '&asetname=' + asetname + '&uom=' + uom + '&hsn=' + hsn + '&subtype=' + subtype + '&itemtype=' + itemtype + '&usertype=' + usertype + '&status=' + status; 
    //alert(dataString);  
    $.ajax({
        type: "POST",
        url: "asset_list_filter.php",
        data: dataString,
        success: function(data) {
            //console.log(data);
            $('#resultDetails').html(data);
        }
    });
}
   </script>