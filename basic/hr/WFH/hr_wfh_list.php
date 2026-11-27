<?php
   require_once('../../auth.php');
   require_once('../../config.php');
   include_once('../../workflownotif.php');
   include_once('../../approvalmatrixfunction.php');
?>
<?php require_once '../../new_header.php';?>
<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
   <!--<link href="https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css" rel="stylesheet">
   <script src="https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>-->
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
               <!-- <form method="post" id="excelpdfrm"> -->
                  <input type="hidden" name="action" id="axntype" value="lcreport">
                  <input type="hidden" id="type" name="type" value="">
                 <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 pull-left px-2">
                  <ul class="nav nav-tabs" id="tab">
                     <?php
                        $result = mysqli_query($con,"SELECT COUNT(*) as stage_no FROM `hr_wfh_emp_details` where appr_status ='0'");
                          $total_results = mysqli_fetch_object($result);
                           ?>
                     <li class="active" ><a href="#tab-info-1" onclick="getPagination('1')" data-toggle="tab" aria-expanded="true">All <span class="badge"><?php echo $total_results->stage_no; ?></span></a></li>
                     <?php 
                        $peding_stg = '';
                        $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `hr_wfh_emp_details` WHERE status='1'");
                        $total_results = mysqli_fetch_object($result);
                        ?>
                     <li class=""><a href="#tab-info-2" onclick="getPagination('2')"data-toggle="tab" aria-expanded="false">Approved <span class="badge"><?php echo $total_results->status; ?></span></a>
                     </li>
                     <?php 
                      // $sessionid = $_SESSION['ERP_SESS_ID'];
                      // $url = 'hr/WFH/hr_wfh_list.php';
                      // $menuid = getMenuById($con,$url);
                      // $totl = gettotal_pendingcount($con,' hr_wfh_emp_details','status','stage',$menuid,$sessionid,'','','','');
                      //$totl1 = gettotal_pendingcount($con,' hr_wfh_emp_details','reconcile_status','reconcile_stage',$menuid,$sessionid,'','','','');
                        $sessionid = $_SESSION['ERP_SESS_ID'];  
                        $maintable = "hr_wfh_emp_details";
                        $status = "status"; 
                        $stage = "stage";
                        $created_by = "created_by";
                        $url = "hr/WFH/hr_wfh_list.php";
                        $menuid = getMenuById($con, $url);
                        $totl = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $sessionid, '', '', '', '', $created_by); 
                        if ($totl[0] > 0) {
                            $pcount = $totl[0];
                        } else {
                            $pcount = 0;
                        }
                     ?>
                     <li class=""><a href="#tab-info-3" onclick="getPagination('3')"data-toggle="tab" aria-expanded="false">Pending <span class="badge"><?php echo $pcount; ?></span></a></li>
                     <?php
                        $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `hr_wfh_emp_details` WHERE status='6'");
                          $total_results = mysqli_fetch_object($result);
                           ?>
                     <li class=""><a href="#tab-info-4" onclick="getPagination('4')"data-toggle="tab" aria-expanded="false">Reject<span class="badge"><?php echo $total_results->status; ?></span></a></li>
                     <?php
                        $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `hr_wfh_emp_details` WHERE status='3'");
                        $total_results = mysqli_fetch_object($result);
                     ?>
                     <li class=""><a href="#tab-info-5" onclick="getPagination('5')"data-toggle="tab" aria-expanded="false">Recheck<span class="badge"><?php echo $total_results->status; ?></span></a></li>
                     <?php
                        $currentdt = date("Y-m-d");
                        $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `hr_wfh_emp_details` WHERE to_dt > '$currentdt' AND stage ='11' ");
                        $total_results = mysqli_fetch_object($result);
                     ?>
                     <li class=""><a href="#tab-info-6" onclick="getPagination('6')"data-toggle="tab" aria-expanded="false">Reconcile<span class="badge"><?php echo $total_results->status; ?></span></a></li>
                  </ul>
               </div>
               <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                  <h4 class="fw-bolder text-center">WFH List View</h4>
               </div>
               <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                  <div class="list_icon text-right mr-1">
                     <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadpdf_all()"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                     <input type="hidden" id="tabValue" value="1">
                     <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field" onclick="downloadexcel_all()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" ></i></a>

                     <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel" id="excelbtn"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                     <!-- <a href="new_report.php" class="btn btn-primary btn-xs fw-bolder">Report page</a> -->
                     <a href="hr_wfh_form.php" class="btn btn-primary btn-xs fw-bolder">Raise</a>
                     <!-- <a href="hr_wfh_reconcile_form.php" class="btn btn-primary btn-xs fw-bolder">Reconcile</a> -->
                  </div>
               </div>
            </div>
            <div class="panel-body p-0">
                <div class="tab-content">
                    <div class="panel-heading">
                        <div class="row">
                            <input type="hidden" id="currentstatus" value="">
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="pname">WFH From</label>
                                        <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" >
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="pname">WFH To</label>
                                            <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" onchange="myFunction()">
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="empname">Employee Name</label>
                                            <select name="empname" id="empname" class="form-control select2" onchange="myFunction()">
                                                <option value="">-- Select Employee-- </option>
                                                <?php
                                                //$dptqry = "SELECT x.mstr_emp_id,z.fullname FROM hr_wfh_emp_details x,mstr_emp z WHERE x.mstr_emp_id=z.id GROUP BY fullname ASC";
                                                $dptqry = "SELECT z.fullname FROM mstr_emp z GROUP BY fullname ASC";
                                                $fetdptqry = mysqli_query($con, $dptqry);
                                                while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                                    echo '<option value="' . $getdptj->fullname . '">' . $getdptj->fullname . '</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="deptname">Department</label>
                                            <select name="deptname" id="deptname" class="form-control select2" onchange="myFunction()">
                                                <option value="">-- Select Department-- </option>
                                                <?php
                                               //$dptqry = "SELECT x.dept_id,y.dept_name FROM hr_wfh_emp_details x,hr_department y WHERE x.dept_id=y.id AND y.id!=0 GROUP BY dept_name ASC";
                                               $dptqry = "SELECT y.dept_name FROM hr_department y WHERE y.id!=0 GROUP BY dept_name ASC";
                                                $fetdptqry = mysqli_query($con, $dptqry);
                                                while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                                    echo '<option value="' . $getdptj->dept_name . '">' . $getdptj->dept_name . '</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="locname">Location</label>
                                            <select name="locname" id="locname" class="form-control select2" onchange="myFunction()">
                                                <option value="">-- Select Location-- </option>
                                                <?php
                                                //$plcqr = mysqli_query($con, "SELECT x.loc_id,y.id,y.lname FROM hr_wfh_emp_details x,hr_location y WHERE x.loc_id=y.id AND y.id!=0 GROUP BY lname ASC ");
                                                $plcqr = mysqli_query($con, "SELECT y.id,y.lname FROM hr_location y WHERE y.id!=0 GROUP BY lname ASC ");
                                                
                                                while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                    $select = '';

                                                    echo "<option value='" . $fthplc->lname . "'" . $select . ">" . $fthplc->lname . "</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="dept_head"><b>Department Head :</b></label>
                                            <select name="dept_head" id="dept_head" class="form-control select2" onchange="myFunction()">
                                                <option class="w3-opacity" value="">--- Department Head ---</option>
                                                <?php
                                                //$result = mysqli_query($con, "SELECT x.dep_head,y.fullname,y.id as depId FROM hr_wfh_emp_details x,mstr_emp y WHERE x.dep_head=y.id GROUP BY fullname ASC");
                                                $result = mysqli_query($con, "SELECT y.fullname,y.id as depId FROM mstr_emp y GROUP BY fullname ASC");

                                                while ($fetch = mysqli_fetch_object($result)) {
                                                    echo '<option value="' . $fetch->fullname . '">' . $fetch->fullname . '</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                     <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="gstin">Reporting Authority :</label>
                                            <select name="ra" id="ra" class="form-control select2" onchange="myFunction()">
                                                <option value="">-- Select Reporting Authority-- </option>
                                                <?php
                                                //$gstqry = "SELECT x.ra,y.fullname,y.id as raId FROM hr_wfh_emp_details x,mstr_emp y WHERE x.ra=y.id GROUP BY fullname ASC";
                                                $gstqry = "SELECT y.fullname,y.id as raId FROM mstr_emp y GROUP BY fullname ASC";
                                                $fetchgstqry = mysqli_query($con, $gstqry);
                                                
                                                while ($getgstin = mysqli_fetch_object($fetchgstqry)) {
                                                    echo '<option value="' . $getgstin->fullname . '">' . $getgstin->fullname . '</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="empcode">Employee Code :</label>
                                            <select name="empcode" id="empcode" class="form-control select2" onchange="myFunction()">
                                                <option value="">-- Select Employee Code-- </option>
                                                <?php
                                                $gstqry = "SELECT x.emp_code FROM hr_wfh_emp_details x GROUP BY emp_code ASC";
                                                $fetchgstqry = mysqli_query($con, $gstqry);

                                                while ($getgstin = mysqli_fetch_object($fetchgstqry)) {
                                                    echo '<option value="' . $getgstin->emp_code . '">' . $getgstin->emp_code . '</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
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
                                               <option value="0,2">Pending</option>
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
                                                 <th class="sn">S/N</th>
                                                 <th class="invoicenum px-2">EMPLOYEE NAME</th>
                                                 <th class="text-center rwqno px-2">DEPARTMENT</th>
                                                 <th class="text-center pi px-2">LOCATION</th>
                                                 <th class="invoicenum px-2">DEPARTMENT HEAD</th>
                                                 <th class="text-center rwqno px-2">REPORTING AUTHORITY</th>
                                                 <th class="text-center rwqno px-2">EMPLOYEE CODE</th>
                                                 <th class="text-center status px-2">DESIGNATION</th>
                                                 <th class="text-center operations px-2">WFH FROM DATE</th>
                                                 <th class="text-center operations px-2">WFH TO DATE</th>
                                                 <th class="text-center operations px-2">WFH STATUS</th>
                                                 <th class="text-center operations px-2">RAISED BY </th>
                                                 <th class="text-center operations px-2">RAISED DATE</th>
                                                 <th class="text-center operations px-2">APPROVAL</th>
                                                 <th class="text-center viewp px-2">OPERATIONS</th>
                                              </tr>
                                           </thead>
                                           <tbody>
                                              <?php
                                                 $sl=1;
                                                 $created_by = $_SESSION['ERP_SESS_ID'];
                                                 $result = mysqli_query($con,"SELECT x.*,y.location_id,y.department_id,y.dept_head,y.reporting_person,z.designation,z.fullname FROM hr_wfh_emp_details x,hr_employee_service_register y,mstr_emp z WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id=z.id ORDER BY id DESC");
                         
                                                   while ($row = mysqli_fetch_object($result)) {
                                                 ?>
                                              <tr>
                                                 <td><?php echo $sl++; ?></td>
                                                 <td ><?php echo $row->fullname;?>
                                                 </td>
                                                 <td>
                                                    <?php  
                                                       $dept_id=$row->dept_id;
                                                       $empdetailsm = mysqli_query($con, "SELECT y.dept_name,y.id as dept_id FROM `hr_department` y WHERE y.id='$dept_id' and id !=0");
                                                       $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->dept_name;?>
                                                 </td>
                                                 <td><?php  
                                                    $location_id=$row->loc_id;
                                                    $empdetailsm = mysqli_query($con, "SELECT y.lname,y.id as loc_id FROM `hr_location` y WHERE y.id='$location_id' and id !=0");
                                                    $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->lname;?>
                                                 </td>
                                                 <td><?php  
                                                    $dept_head=$row->dep_head;
                                                    $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$dept_head'");
                                                    //echo "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$dept_head'";
                                                    $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?></td>
                                                 <td><?php  
                                                    $reporting_person=$row->ra;
                                                    $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$reporting_person'");
                                                    $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>
                                                 </td>
                                                 <td><?php echo $row->employee_id; ?></td>
                                                 <td><?php echo $row->designation;?></td>
                                                 <td><?php echo $row->from_dt; ?></td>
                                                 <td><?php echo $row->to_dt; ?></td>
                                                 <td>
                                            <?php
                                                $table = "hr_wfh_msg_details"; //details table name
                                                $fieldname = "wfh_id"; // parent id coulmn name in details table
                                                $getfield = "stage_remark";
                                                $refid = $row->id; //parent id of main table
                                                $refcolmn = "app_status";
                                                $stat = $row->status;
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
                                                 <td><?php  
                                                    $createdby=$row->created_by;
                                                    $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$createdby'");
                                                      $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?></td>
                                                 <td><?php echo $row->created_on; ?></td>
                                                 <td>
                                                     <?php
                                                        $empid = $row->created_by;
                                                        $url = "hr/WFH/hr_wfh_list.php";
                                                        $menuid = getMenuById($con, $url);
                                                        $deptid = getdeptid($con, $empid);
                                                        $stage_no = $row->stage;
                                                        $stat = $row->status;
                                                        if ($stat == 0 || $stat == 2) {
                                                            $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                            $color = 'color:Red';
                                                        } else {
                                                            $data = statuswithother($con, 'hr_wfh_msg_details', 'wfh_id', $row->id, $stat, 'emp_name');
                                                            $color = 'color:Green';
                                                        } 
                                                        ?>
                                                <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                                 </td>
                                                 <td class="text-center viewp">
                                                   <a href="hr_wfh_view.php?id=<?php echo $row->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                 <?php if($row->status == 0 && $row->created_by == $created_by){
                                                 echo  "<a href='hr_wfh_edit.php?id=$row->id' class='btn btn-info btn-xs fw-bolder'>Edit</a>" ;
                                                 }else if($row->status == 3 && $row->created_by == $created_by){
                                                 echo  "<a href='hr_wfh_edit.php?id=$row->id' class='btn btn-info btn-xs fw-bolder'>Recheck</a>" ;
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
                              <div class="tab-pane fade" id="tab-info-2">
                                <div class="tab-content" id="filterdata2">
                                 <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover w-100 table-one tabid" id="approve_table">
                                       <thead class="bg-dark">
                                          <tr>
                                             <th class="sn">S/N</th>
                                             <th class="invoicenum px-2">EMPLOYEE NAME</th>
                                             <th class="text-center rwqno px-2">DEPARTMENT</th>
                                             <th class="text-center pi px-2">LOCATION</th>
                                             <th class="invoicenum px-2">DEPARTMENT HEAD</th>
                                             <th class="text-center rwqno px-2">REPORTING AUTHORITY</th>
                                             <th class="text-center rwqno px-2">EMPLOYEE CODE</th>
                                             <th class="text-center status px-2">DESIGNATION</th>
                                             <th class="text-center operations px-2">WFH FROM DATE</th>
                                             <th class="text-center operations px-2">WFH TO DATE</th>
                                             <th class="text-center operations px-2">WFH STATUS</th>
                                             <th class="text-center operations px-2">RAISED BY </th>
                                             <th class="text-center operations px-2">RAISED DATE</th>
                                             <th class="text-center operations px-2">APPROVAL</th>
                                             <th class="text-center viewp px-2">OPERATIONS</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php
                                             $sl=1;
                                             $sessionid = $_SESSION['ERP_SESS_ID'];
                                             $result = mysqli_query($con,"SELECT x.*,y.location_id,y.department_id,y.dept_head,y.reporting_person,z.designation,z.fullname FROM hr_wfh_emp_details x,hr_employee_service_register y,mstr_emp z WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id=z.id AND x.status='1' ORDER BY id DESC");

                                               while ($row = mysqli_fetch_object($result)) {
                                             ?>
                                          <tr>
                                             <td><?php echo $sl++; ?></td>
                                             <td><?php echo $row->fullname;?></td>
                                             <td>
                                                <?php  
                                                   $dept_id=$row->dept_id;
                                                   $empdetailsm = mysqli_query($con, "SELECT y.dept_name,y.id as dept_id FROM `hr_department` y WHERE y.id='$dept_id' and id !=0");
                                                     $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->dept_name;?>
                                             </td>
                                             <td><?php  
                                                $location_id=$row->loc_id;
                                                $empdetailsm = mysqli_query($con, "SELECT y.lname,y.id as loc_id FROM `hr_location` y WHERE y.id='$location_id' and id !=0");
                                                  $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->lname;?>
                                             </td>
                                             <td><?php  
                                                $dept_head=$row->dep_head;
                                                $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$dept_head'");
                                                  $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?><input type="hidden" name="dept_head[]" class="form-check-input" value="<?php echo $empdtlsm->fullname;?>"></td>
                                             <td><?php  
                                                $reporting_person=$row->ra;
                                                $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$reporting_person'");
                                                  $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>
                                             </td>
                                             <td><?php echo $row->employee_id; ?></td>
                                             <td><?php echo $row->designation;?></td>
                                             <td><?php echo $row->from_dt; ?></td>
                                             <td><?php echo $row->to_dt; ?></td>
                                             <td>
                                                <?php
                                                $table = "hr_wfh_msg_details"; //details table name
                                                $fieldname = "wfh_id"; // parent id coulmn name in details table
                                                $getfield = "stage_remark";
                                                $refid = $row->id; //parent id of main table
                                                $refcolmn = "app_status";
                                                $stat = $row->status;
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
                                             <td><?php  
                                                $createdby=$row->created_by;
                                                $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$createdby'");
                                                  $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?></td>
                                             <td><?php echo $row->created_on; ?></td>
                                             <td>
                                                 <?php
                                                        $empid = $row->created_by;
                                                        $url = "hr/WFH/hr_wfh_list.php";
                                                        $menuid = getMenuById($con, $url);
                                                        $deptid = getdeptid($con, $empid);
                                                        $stage_no = $row->stage;
                                                        $stat = $row->status;
                                                        if ($stat == 0 || $stat == 2) {
                                                            $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                            $color = 'color:Red';
                                                        } else {
                                                            $data = statuswithother($con, 'hr_wfh_msg_details', 'wfh_id', $row->id, $stat, 'emp_name');
                                                            $color = 'color:Green';
                                                        }
                                                        ?>
                                                <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                             </td>
                                             <td class="text-center viewp">
                                                <a href="hr_wfh_view.php?id=<?php echo $row->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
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
                          <div class="tab-pane fade" id="tab-info-3">
                            <div class="tab-content" id="filterdata3">
                             <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover w-100 table-one table-striped tabid" id="pending_table">
                                   <thead class="bg-dark">
                                      <tr>
                                         <th class="sn">S/N</th>
                                         <th class="invoicenum px-2">EMPLOYEE NAME</th>
                                         <th class="text-center rwqno px-2">DEPARTMENT</th>
                                         <th class="text-center pi px-2">LOCATION</th>
                                         <th class="invoicenum px-2">DEPARTMENT HEAD</th>
                                         <th class="text-center rwqno px-2">REPORTING AUTHORITY</th>
                                         <th class="text-center rwqno px-2">EMPLOYEE CODE</th>
                                         <th class="text-center status px-2">DESIGNATION</th>
                                         <th class="text-center operations px-2">WFH FROM DATE</th>
                                         <th class="text-center operations px-2">WFH TO DATE</th>
                                         <th class="text-center operations px-2">WFH STATUS</th>
                                         <th class="text-center operations px-2">RAISED BY </th>
                                         <th class="text-center operations px-2">RAISED DATE</th>
                                         <th class="text-center operations px-2">APPROVAL</th>
                                         <th class="text-center viewp px-2">OPERATIONS</th>
                                      </tr>
                                   </thead>
                                  <tbody>
                                      <?php
                                      // if(($totl[0]>0) || ($totl1[0]>0))
                                      if($pcount>0)
                                         {
                                       $peding_stg = "(x.`stage`= '$totl[1]' AND (x.`status`= '0' OR x.`status`= '2'))";
                                       //$peding_stg1 = "(x.`reconcile_stage`= '$totl1[1]' AND (x.`reconcile_status`= '0' OR x.`reconcile_stage`= '2'))";
                                       //$ped_stg = $peding_stg . ' OR ' .$peding_stg1; 
                                     
                                         $sl=1;
                                         $sessionid = $_SESSION['ERP_SESS_ID'];
                                         $result = mysqli_query($con,"SELECT x.*,z.fullname,z.designation,y.lname, a.dept_name from hr_wfh_emp_details x, mstr_emp z,hr_location y, hr_department a WHERE x.mstr_emp_id=z.id AND x.loc_id=y.id AND x.dept_id=a.id AND ".$peding_stg."GROUP BY x.unique_id ORDER BY id DESC");
                                           while ($row = mysqli_fetch_object($result)) {
                                        ?>
                                      <tr>
                                         <td><?php echo $sl++; ?></td>
                                         <td><?php echo $row->fullname;?>
                                         <input type="hidden" name="dept_head[]" class="form-check-input" value="<?php echo $row->fullname;?>">
                                         </td>
                                         <td>
                                            <?php  
                                               $dept_id=$row->dept_id;
                                               $empdetailsm = mysqli_query($con, "SELECT y.dept_name,y.id as dept_id FROM `hr_department` y WHERE y.id='$dept_id' and id !=0");
                                                 $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->dept_name;?>
                                         </td>
                                         <td><?php  
                                            $location_id=$row->loc_id;
                                            $empdetailsm = mysqli_query($con, "SELECT y.lname,y.id as loc_id FROM `hr_location` y WHERE y.id='$location_id' and id !=0");
                                              $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->lname;?>
                                         </td>
                                         <td><?php  
                                            $dept_head=$row->dep_head;
                                            $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$dept_head'");
                                              $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?></td>
                                         <td><?php  
                                            $reporting_person=$row->ra;
                                            $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$reporting_person'");
                                              $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>
                                         </td>
                                         <td><?php echo $row->employee_id; ?></td>
                                         <td><?php echo $row->designation;?></td>
                                         <td><?php echo $row->from_dt; ?></td>
                                         <td><?php echo $row->to_dt; ?></td>
                                         <td><?php
                                                $table = "hr_wfh_msg_details"; //details table name
                                                $fieldname = "wfh_id"; // parent id coulmn name in details table
                                                $getfield = "stage_remark";
                                                $refid = $row->id; //parent id of main table
                                                $refcolmn = "app_status";
                                                $stat = $row->status;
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
                                         <td><?php  
                                            $createdby=$row->created_by;
                                            $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$createdby'");
                                              $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?></td>
                                         <td><?php echo $row->created_on; ?></td>
                                         <td>
                                             <?php
                                                $empid = $row->created_by;
                                                $url = "hr/WFH/hr_wfh_list.php";
                                                $menuid = getMenuById($con, $url);
                                                $deptid = getdeptid($con, $empid);
                                                $stage_no = $row->stage;
                                                $stat = $row->status;
                                                if ($stat == 0 || $stat == 2) {
                                                    $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                    $color = 'color:Red';
                                                } else {
                                                    $data = statuswithother($con, 'hr_wfh_msg_details', 'wfh_id', $row->id, $stat, 'emp_name');
                                                    $color = 'color:Green';
                                                }
                                                ?>
                                                <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                             <!-- <?php //echo $data; ?> -->
                                         </td>
                                         <td text-center viewp>
                                            <a href="hr_wfh_view.php?id=<?php echo $row->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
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
                      </div>
                      <div class="tab-pane fade" id="tab-info-4">
                        <div class="tab-content" id="filterdata4">
                         <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover w-100 table-one" id="cancel_table">
                               <thead class="bg-dark">
                                  <tr>
                                     <th class="sn">S/N</th>
                                     <th class="invoicenum px-2">EMPLOYEE NAME</th>
                                     <th class="text-center rwqno px-2">DEPARTMENT</th>
                                     <th class="text-center pi px-2">LOCATION</th>
                                     <th class="invoicenum px-2">DEPARTMENT HEAD</th>
                                     <th class="text-center rwqno px-2">REPORTING AUTHORITY</th>
                                     <th class="text-center rwqno px-2">EMPLOYEE CODE</th>
                                     <th class="text-center status px-2">DESIGNATION</th>
                                     <th class="text-center operations px-2">WFH FROM DATE</th>
                                     <th class="text-center operations px-2">WFH TO DATE</th>
                                     <th class="text-center operations px-2">WFH STATUS</th>
                                     <th class="text-center operations px-2">RAISED BY </th>
                                     <th class="text-center operations px-2">RAISED DATE</th>
                                     <th class="text-center operations px-2">APPROVAL</th>
                                     <th class="text-center viewp px-2">OPERATIONS</th>
                                  </tr>
                               </thead>
                               <tbody>
                                  <?php
                                     $sl=1;
                                     $sessionid = $_SESSION['ERP_SESS_ID'];
                                     $result = mysqli_query($con,"SELECT x.*,y.location_id,y.department_id,y.dept_head,y.reporting_person,z.designation,z.fullname FROM hr_wfh_emp_details x,hr_employee_service_register y,mstr_emp z WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id=z.id AND x.status='6' ORDER BY id DESC");
             
                                       while ($row = mysqli_fetch_object($result)) {
                                     ?>
                                  <tr>
                                     <td><?php echo $sl++; ?></td>
                                     <td><?php echo $row->fullname;?></td>
                                     <td>
                                        <?php  
                                           $dept_id=$row->dept_id;
                                           $empdetailsm = mysqli_query($con, "SELECT y.dept_name,y.id as dept_id FROM `hr_department` y WHERE y.id='$dept_id' and id !=0");
                                             $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->dept_name;?>
                                     </td>
                                     <td><?php  
                                        $location_id=$row->loc_id;
                                        $empdetailsm = mysqli_query($con, "SELECT y.lname,y.id as loc_id FROM `hr_location` y WHERE y.id='$location_id' and id !=0");
                                          $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->lname;?>
                                     </td>
                                     <td><?php  
                                        $dept_head=$row->dep_head;
                                        $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$dept_head'");
                                          $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?><input type="hidden" name="dept_head[]" class="form-check-input" value="<?php echo $empdtlsm->fullname;?>"></td>
                                     <td><?php  
                                        $reporting_person=$row->ra;
                                        $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$reporting_person'");
                                          $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>
                                     </td>
                                     <td><?php echo $row->employee_id; ?></td>
                                     <td><?php echo $row->designation;?></td>
                                     <td><?php echo $row->from_dt; ?></td>
                                     <td><?php echo $row->to_dt; ?></td>
                                     <td>
                                        <?php
                                            $table = "hr_wfh_msg_details"; //details table name
                                            $fieldname = "wfh_id"; // parent id coulmn name in details table
                                            $getfield = "stage_remark";
                                            $refid = $row->id; //parent id of main table
                                            $refcolmn = "app_status";
                                            $stat = $row->status;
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
                                     <td><?php  
                                        $createdby=$row->created_by;
                                        $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$createdby'");
                                          $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?></td>
                                     <td><?php echo $row->created_on; ?></td>
                                     <td>
                                         <?php
                                            $empid = $row->created_by;
                                            $url = "hr/WFH/hr_wfh_list.php";
                                            $menuid = getMenuById($con, $url);
                                            $deptid = getdeptid($con, $empid);
                                            $stage_no = $row->stage;
                                            $stat = $row->status;
                                            if ($stat == 0 || $stat == 2) {
                                                $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                $color = 'color:Red';
                                            } else {
                                                $data = statuswithother($con, 'hr_wfh_msg_details', 'wfh_id', $row->id, $stat, 'emp_name');
                                                $color = 'color:Green';
                                            }
                                            ?>
                                    <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                     </td>
                                        <td text-center viewp>
                                        <a href="hr_wfh_view.php?id=<?php echo $row->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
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
                      <div class="tab-pane fade" id="tab-info-5">
                        <div class="tab-content" id="filterdata5">
                         <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover w-100 table-one" id="recheck_table">
                               <thead class="bg-dark">
                                  <tr>
                                     <th class="sn">S/N</th>
                                     <th class="invoicenum px-2">EMPLOYEE NAME</th>
                                     <th class="text-center rwqno px-2">DEPARTMENT</th>
                                     <th class="text-center pi px-2">LOCATION</th>
                                     <th class="invoicenum px-2">DEPARTMENT HEAD</th>
                                     <th class="text-center rwqno px-2">REPORTING AUTHORITY</th>
                                     <th class="text-center rwqno px-2">EMPLOYEE CODE</th>
                                     <th class="text-center status px-2">DESIGNATION</th>
                                     <th class="text-center operations px-2">WFH FROM DATE</th>
                                     <th class="text-center operations px-2">WFH TO DATE</th>
                                     <th class="text-center operations px-2">WFH STATUS</th>
                                     <th class="text-center operations px-2">RAISED BY </th>
                                     <th class="text-center operations px-2">RAISED DATE</th>
                                     <th class="text-center operations px-2">APPROVAL</th>
                                     <th class="text-center viewp px-2">OPERATIONS</th>
                                  </tr>
                               </thead>
                               <tbody>
                                  <?php
                                     $sl=1;
                                     $sessionid = $_SESSION['ERP_SESS_ID'];
                                     $result = mysqli_query($con,"SELECT x.*,y.location_id,y.department_id,y.dept_head,y.reporting_person,z.designation,z.fullname FROM hr_wfh_emp_details x,hr_employee_service_register y,mstr_emp z WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id=z.id AND x.status='3' ORDER BY id DESC");
             
                                       while ($row = mysqli_fetch_object($result)) {
                                     ?>
                                  <tr>
                                     <td><?php echo $sl++; ?></td>
                                     <td><?php echo $row->fullname;?>
                                     </td>
                                     <td>
                                        <?php  
                                           $dept_id=$row->dept_id;
                                           $empdetailsm = mysqli_query($con, "SELECT y.dept_name,y.id as dept_id FROM `hr_department` y WHERE y.id='$dept_id' and id !=0");
                                             $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->dept_name;?>
                                     </td>
                                     <td><?php  
                                        $location_id=$row->loc_id;
                                        $empdetailsm = mysqli_query($con, "SELECT y.lname,y.id as loc_id FROM `hr_location` y WHERE y.id='$location_id' and id !=0");
                                          $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->lname;?>
                                     </td>
                                     <td><?php  
                                        $dept_head=$row->dep_head;
                                        $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$dept_head'");
                                          $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?><input type="hidden" name="dept_head[]" class="form-check-input" value="<?php echo $empdtlsm->fullname;?>"></td>
                                     <td><?php  
                                        $reporting_person=$row->ra;
                                        $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$reporting_person'");
                                          $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>
                                     </td>
                                     <td><?php echo $row->employee_id; ?></td>
                                     <td><?php echo $row->designation;?></td>
                                     <td><?php echo $row->from_dt; ?></td>
                                     <td><?php echo $row->to_dt; ?></td>
                                     <td>
                                        <?php
                                            $table = "hr_wfh_msg_details"; //details table name
                                            $fieldname = "wfh_id"; // parent id coulmn name in details table
                                            $getfield = "stage_remark";
                                            $refid = $row->id; //parent id of main table
                                            $refcolmn = "app_status";
                                            $stat = $row->status;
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
                                     <td><?php  
                                        $createdby=$row->created_by;
                                        $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$createdby'");
                                          $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?></td>
                                     <td><?php echo $row->created_on; ?></td>
                                     <td>
                                         <?php
                                            $empid = $row->created_by;
                                            $url = "hr/WFH/hr_wfh_list.php";
                                            $menuid = getMenuById($con, $url);
                                            $deptid = getdeptid($con, $empid);
                                            $stage_no = $row->stage;
                                            $stat = $row->status;
                                            if ($stat == 0 || $stat == 2) {
                                                $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                $color = 'color:Red';
                                            } else {
                                                $data = statuswithother($con, 'hr_wfh_msg_details', 'wfh_id', $row->id, $stat, 'emp_name');
                                                $color = 'color:Green';
                                            }
                                            ?>
                                    <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                     </td>
                                     <td>
                                        <a href="hr_wfh_view.php?id=<?php echo $row->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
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
                   <div class="tab-pane fade" id="tab-info-6">
                    <div class="tab-content" id="filterdata6">
                     <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover w-100 table-one" id="reconcile_table">
                           <thead class="bg-dark">
                              <tr>
                                 <th class="sn">S/N</th>
                                 <th class="invoicenum px-2">EMPLOYEE NAME</th>
                                 <th class="text-center rwqno px-2">DEPARTMENT</th>
                                 <th class="text-center pi px-2">LOCATION</th>
                                 <th class="invoicenum px-2">DEPARTMENT HEAD</th>
                                 <th class="text-center rwqno px-2">REPORTING AUTHORITY</th>
                                 <th class="text-center rwqno px-2">EMPLOYEE CODE</th>
                                 <th class="text-center status px-2">DESIGNATION</th>
                                 <th class="text-center operations px-2">WFH FROM DATE</th>
                                 <th class="text-center operations px-2">WFH TO DATE</th>
                                 <th class="text-center operations px-2">WFH STATUS</th>
                                 <th class="text-center operations px-2">RAISED BY </th>
                                 <th class="text-center operations px-2">RAISED DATE</th>
                                 <th class="text-center operations px-2">APPROVAL</th>
                                 <th class="text-center viewp px-2">OPERATIONS</th>
                              </tr>
                           </thead>
                           <tbody>
                              <?php
                                 
                                 $sl=1;
                                 $sessionid = $_SESSION['ERP_SESS_ID'];
                                 $currentdt = date("Y-m-d");
                                 $result = mysqli_query($con,"SELECT x.*,y.location_id,y.department_id,y.dept_head,y.reporting_person,z.designation,z.fullname from hr_wfh_emp_details x, hr_employee_service_register y,mstr_emp z WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id=z.id AND x.to_dt > '$currentdt' AND x.stage ='11'  ORDER BY x.id DESC");
                                 
                                   while ($row = mysqli_fetch_object($result)) {
                                 ?>
                              <tr>
                                 <td><?php echo $sl++; ?></td>
                                 <td><?php echo $row->fullname;?>
                                 </td>
                                 <td>
                                    <?php  
                                       $dept_id=$row->dept_id;
                                       $empdetailsm = mysqli_query($con, "SELECT y.dept_name,y.id as dept_id FROM `hr_department` y WHERE y.id='$dept_id' and id !=0");
                                         $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->dept_name;?>
                                 </td>
                                 <td><?php  
                                    $location_id=$row->loc_id;
                                    $empdetailsm = mysqli_query($con, "SELECT y.lname,y.id as loc_id FROM `hr_location` y WHERE y.id='$location_id' and id !=0");
                                      $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->lname;?>
                                 </td>
                                 <td><?php  
                                    $dept_head=$row->dep_head;
                                    $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$dept_head'");
                                      $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?><input type="hidden" name="dept_head[]" class="form-check-input" value="<?php echo $empdtlsm->fullname;?>"></td>
                                 <td><?php  
                                    $reporting_person=$row->ra;
                                    $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$reporting_person'");
                                      $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>
                                 </td>
                                 <td><?php echo $row->employee_id; ?></td>
                                 <td><?php echo $row->designation;?></td>
                                 <td><?php echo $row->from_dt; ?></td>
                                 <td><?php echo $row->to_dt; ?></td>
                                 <td>
                                     
                                        <?php
                                            $table = "`hr_wfh_reconcile_msg`"; //details table name
                                            $fieldname = "wfh_id"; // parent id coulmn name in details table
                                            $getfield = "stage_remark";
                                            $refid = $row->id; //parent id of main table
                                            $refcolmn = "app_status";
                                            $stat = $row->reconcile_status;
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
                                 <td><?php  
                                    $createdby=$row->created_by;
                                    $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$createdby'");
                                      $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?></td>
                                 <td><?php echo $row->created_on; ?></td>
                                 <td>
                                     <?php
                                        $empid = $row->created_by;
                                        $url = "hr/WFH/hr_wfh_list.php";
                                        $menuid = getMenuById($con, $url);
                                        $deptid = getdeptid($con, $empid);
                                        $stage_no = $row->reconcile_stage;
                                        $stat = $row->reconcile_status;
                                        if ($stat == 0 || $stat == 2) {
                                            $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                            $color = 'color:Red';
                                        } else {
                                            $data = statuswithother($con, 'hr_wfh_reconcile_msg', 'wfh_id', $row->id, $stat, 'emp_name');
                                            $color = 'color:Green';
                                        }
                                        ?>
                                    <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                 </td>
                                 <td>
                                    <a href="hr_wfh_reconcile_view.php?id=<?php echo $row->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
                                   <?php if(($row->stage == 11 && $row->reconcile_status !=0)||($row->stage == 0 && $row->reconcile_status !=0)){
                                  echo "<a href='hr_wfh_reconcile.php?id=$row->id' class='btn btn-success btn-xs fw-bolder'>RECONCILE</a>";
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
    $(document).ready(function() {
        $('#all_request_table,#approve_table,#pending_table,#cancel_table,#recheck_table,#reconcile_table').DataTable({
            "aaSorting": []
        });
    });
   $('#excelbtn').click(function(){
      var tabValue = $('#tabValue').val();
      alert(tabValue);
      if(tabValue == 1){
         $("#all_request_table").table2excel({
            filename: "wfh_list(all)_excel",
            extend: 'csv'
         });
      }else if(tabValue == 2){
         $("#approve_table").table2excel({
            filename: "wfh_list(approved)_excel",
            extend: 'csv'
         });
      }else if(tabValue == 3){
         $("#pending_table").table2excel({
            filename: "wfh_list(pending)_excel",
            extend: 'csv'
         });
      }else if(tabValue == 4){
         $("#cancel_table").table2excel({
            filename: "wfh_list(reject)_excel",
            extend: 'csv'
         });
      }else if(tabValue == 5){
         $("#recheck_table").table2excel({
            filename: "wfh_list(recheck)_excel",
            extend: 'csv'
         });
      }else if(tabValue == 6){
         $("#reconcile_table").table2excel({
            filename: "wfh_list(reconcile)_excel",
            extend: 'csv'
         });
      }
      });
   function getPagination(intValue) {
      $("#tabValue").val(intValue);
      }
   function downloadexcel_all() {
        var tabValue = $('#tabValue').val();
        var alltabId = 1;
         window.location.replace("<?php echo SITE_URL; ?>/basic/hr/WFH/wfhlistcsv.php?tabValue=" + tabValue+ "&alltabId=" + 1  );
    }
    function downloadpdf_all() {
        var tabValue = $('#tabValue').val();
        var alltabId = 1;
         window.location.replace("<?php echo SITE_URL; ?>/basic/hr/WFH/wfhlistpdf.php?tabValue=" + tabValue+ "&alltabId=" + 1  );
    }
    function myFunction(intValue = '') {
    if (intValue == '') {
        var intValue = $("#tabValue").val();
    }
    var fromDate    = $("#from_date").val();
    var toDate      = $("#to_date").val();
    var empname     = $('#empname').val();
    var deptname    = $('#deptname').val();
    var locname     = $('#locname').val();
    var dept_head   = $('#dept_head').val();
    var ra          = $('#ra').val();
    var status      = $('#status ').val();

    //$("#tabValue").val(intValue);
    var dataString  = 'intValue=' + intValue + '&fromDate=' + fromDate + '&toDate=' + toDate + '&empname=' + empname + '&deptname=' + deptname + '&locname=' + locname + '&dept_head=' + dept_head + '&ra=' + ra +'&status=' + status; 
    //alert(dataString);  
    $.ajax({
        type: "POST",
        url: "wfhlistfilter.php",
        data: dataString,
        success: function(data) {
            //console.log(data);
            $('#resultDetails').html(data);
        }
    });
}
</script>
 