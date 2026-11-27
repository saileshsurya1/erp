<?php
   require_once('../../auth.php');
   require_once('../../config.php');
   include_once('../../workflownotif.php');
   include_once('../../approvalmatrixfunction.php');
   //error_reporting();
   ?>
<?php require_once '../../new_header.php';?>
<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
<link href="https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css" rel="stylesheet">
<script src="https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>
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
                  <div class="col-lg-6 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                     <ul class="nav nav-tabs">
                        <?php
                           $result = mysqli_query($con,"SELECT COUNT(*) as stage_no FROM `hr_arrear_mstr`");
                           $total_results = mysqli_fetch_object($result);
                           ?>
                        <li class="active"><a href="#tab-info-1" onclick="getPagination('1')" data-toggle="tab"
                           aria-expanded="true">All <span class="badge"><?php echo $total_results->stage_no; ?></span></a></li>
                        <?php 
                           $sessionid = $_SESSION['ERP_SESS_ID'];
                           $maintable = "hr_arrear_mstr";
                           $status = "status";
                           $stage = "stage_no";
                           $created_by = "created_by";
                           $url = "master_hr/arrear/arrear_list.php";
                           $menuid = getMenuById($con, $url);
                           $totl = gettotal_pendingcount($con,' hr_arrear_mstr','status','stage_no',$menuid,'','created_by','  hr_arrear_mstr_dtls');
                           if ($totl[0] > 0) {
                               $pcount = $totl[0];
                           } else {
                               $pcount = 0;
                           }
                           ?>
                        <li class=""><a href="#tab-info-2" onclick="getPagination('2')" data-toggle="tab"
                           aria-expanded="false">Pending <span class="badge"><?php echo $totl[0]; ; ?></span></a></li>
                        <?php
                           $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `hr_arrear_mstr` WHERE status='1'");
                           $total_results = mysqli_fetch_object($result);
                           ?>
                        <li class=""><a href="#tab-info-3" onclick="getPagination('3')" data-toggle="tab"
                           aria-expanded="false">Approved <span class="badge"><?php echo $total_results->status; ?></span></a></li>
                        <?php
                           $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `hr_arrear_mstr` WHERE status='6'");
                           $total_results = mysqli_fetch_object($result);
                           ?>
                        <li class=""><a href="#tab-info-4" onclick="getPagination('4')" data-toggle="tab"
                           aria-expanded="false">Cancelled <span class="badge"><?php echo $total_results->status; ?></span></a></li>
                        <?php
                           $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `hr_arrear_mstr` WHERE status='3'");
                           $total_results = mysqli_fetch_object($result);
                           ?>
                        <li class=""><a href="#tab-info-5" onclick="getPagination('5')" data-toggle="tab"
                           aria-expanded="false">Recheck <span class="badge"><?php echo $total_results->status; ?></span></a></li>
                        <?php
                           $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `hr_arrear_mstr` WHERE status='4'");
                           $total_results = mysqli_fetch_object($result);
                           ?>
                        <li class=""><a href="#tab-info-6" onclick="getPagination('6')" data-toggle="tab"
                           aria-expanded="false">Hold <span class="badge"><?php echo $total_results->status; ?></span></a></li>
                     </ul>
                  </div>
                  <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                     <h4 class="fw-bolder text-center">Arrear List View</h4>
                  </div>
                  <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                     <div class="list_icon text-right mr-1">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadpdf_all()"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                        <input type="hidden" id="tabValue" value="1">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field" onclick="downloadexcel_all()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" ></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel" id="excelbtn"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <!-- <a href="new_report.php" class="btn btn-primary btn-xs fw-bolder">Report page</a> -->
                        <a href="arrear_form.php" class="btn btn-primary btn-xs fw-bolder">Raise</a>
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
                                 <label for="pname">From Date</label>
                                 <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" >
                              </div>
                           </div>
                           <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="pname">To Date</label>
                                 <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" onchange="myFunction()">
                              </div>
                           </div>
                           <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="arrname">Arrear Name</label>
                                 <select name="arrname" id="arrname" class="form-control select2" onchange="myFunction()">
                                    <option value="">-- Select Arrear-- </option>
                                    <?php
                                       $dptqry = "SELECT x.arrear_id,b.mstr_type_value,b.id as bId FROM hr_arrear_mstr x,master_type_dtls b WHERE x.arrear_id=b.id  GROUP BY mstr_type_value ASC";
                                       $fetdptqry = mysqli_query($con, $dptqry);
                                       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                           echo '<option value="' . $getdptj->mstr_type_value . '">' . $getdptj->mstr_type_value . '</option>';
                                       }
                                       ?>
                                 </select>
                              </div>
                           </div>
                           <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="arrcname">Arrear Calculation On</label>
                                 <select name="arrcname" id="arrcname" class="form-control select2" onchange="myFunction()">
                                    <option value="">-- Select Arrear Calculation On-- </option>
                                    <?php
                                       $dptqry = "SELECT x.arrear_calculation_id,b.mstr_type_value,b.id as bId FROM hr_arrear_mstr x,master_type_dtls b WHERE x.arrear_calculation_id=b.id  GROUP BY mstr_type_value ASC";
                                        $fetdptqry = mysqli_query($con, $dptqry);
                                        while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                            echo '<option value="' . $getdptj->mstr_type_value . '">' . $getdptj->mstr_type_value . '</option>';
                                        }
                                        ?>
                                 </select>
                              </div>
                           </div>
                           <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="status"><b>Status :</b></label>
                                 <select name="status" id="status" class="form-control select2" onchange="myFunction()">
                                    <!-- <option value="">-- Select Status-- </option> -->
                                    <?php
                                       // $gstqry = "SELECT x.status,x.status as statusId FROM hr_arrear_mstr x GROUP BY status ASC";
                                       // $fetchgstqry = mysqli_query($con, $gstqry);
                                       
                                       // while ($getstatus = mysqli_fetch_object($fetchgstqry)) {
                                       //     echo '<option value="' . $getstatus->statusId . '">' . $getstatus->status . '</option>';
                                       // }
                                       ?>
                                    <option value="">--- Select ---</option>
                                    <option value="0">Pending</option>
                                    <option value="1">Approved</option>
                                    <option value="3">Recheck</option>
                                    <option value="4">Hold</option>
                                    <option value="6">Cancel</option>
                                 </select>
                              </div>
                           </div>
                           <div class="col-lg-1 col-md-4 col-sm-2 col-xs-4 mt-2">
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
                                          <th class="sn px-2">S/N</th>
                                          <th class="text-center pi px-2">DATE</th>
                                          <th class="text-center invoicenum px-2">ARREAR NAME</th>
                                          <th class="text-center rwqno px-2">CALCULATION ON</th>
                                          <th class="text-center status px-2">STATUS</th>
                                          <th class="text-center operations px-2">PENDING WITH</th>
                                          <th class="text-center viewp px-2">OPERATIONS</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <?php  
                                          $result = mysqli_query($con,"SELECT a.*,b.mstr_type_value,c.mstr_type_value as arrear_cal from hr_arrear_mstr a left join master_type_dtls b on a.arrear_id=b.id left join master_type_dtls c on a.arrear_calculation_id=c.id ORDER BY `id` DESC");
                                          $sl=1; 
                                             while ($row = mysqli_fetch_object($result)) {
                                                  $created_on=$row->created_on;
                                                  //$datefomat = getdateformat($con);
                                                  $created = date('d M Y,h:i A', strtotime($created_on));
                                              // $dt = $row->created_on;
                                              // $datefomat = getdateformat($con); //D-M-Y
                                              // $dts = date($datefomat, strtotime($dt));
                                              $created_by = $_SESSION['ERP_SESS_ID'];
                                          ?>
                                       <tr>
                                          <td sn px-2><?php echo $sl++; ?></td>
                                          <td class="text-center pi px-2"><?php echo $created; ?></td>
                                          <td class="text-center invoicenum px-2"><?php echo $row->mstr_type_value;?></td>
                                          <td class="text-center rwqno px-2"><?php echo $row->arrear_cal;?></td>
                                          <td class="text-center status px-2">
                                             <?php
                                                $table = "hr_arrear_mstr_dtls"; //details table name
                                                $fieldname = "arrear_mstr_id"; // parent id coulmn name in details table
                                                $getfield = "remarks";
                                                $refid = $row->id; //parent id of main table
                                                $refcolmn = "approved_status";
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
                                          <td class="text-center operations px-2">
                                             <?php
                                                $empid = $row->created_by;
                                                 $url = "master_hr/arrear/arrear_list.php";
                                                $menuid = getMenuById($con, $url);
                                                $deptid = getdeptid($con, $empid);
                                                $stage_no = $row->stage_no;
                                                $stat = $row->status;
                                                if ($stat == 0 || $stat == 2) {
                                                    $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                    $color = 'color:Red';
                                                } else {
                                                    $data = statuswithother($con, 'hr_arrear_mstr_dtls', 'arrear_mstr_id', $row->id, $stat, 'emp_name');
                                                    $color = 'color:Green';
                                                }
                                                ?>
                                             <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                          </td>
                                          <td class="text-center viewp px-2">
                                             <a href="arrear_view.php?id=<?php echo $row->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
                                             <?php if($row->status == 0 && $row->created_by == $created_by){
                                                echo  "<a href='arrear_edit.php?id=$row->id' class='btn btn-info btn-xs fw-bolder'>Edit</a>" ;
                                                }else if($row->status == 3 && $row->created_by == $_SESSION['ERP_SESS_ID']){
                                                echo  "<a href='arrear_edit.php?id=$row->id' class='btn btn-info btn-xs fw-bolder'>Recheck</a>" ;
                                                }?>
                                          </td>
                                       </tr>
                                       <?php }  ?>
                                    </tbody>
                                 </table>
                              </div>
                           </div>
                           <div class="tab-pane fade" id="tab-info-2">
                              <div class="table-responsive">
                                 <table class="table table-striped table-bordered table-hover w-100 table-one tabid" id="pending_table">
                                    <thead class="bg-dark">
                                       <tr>
                                          <th class="sn px-2">S/N</th>
                                          <th class="text-center pi px-2">DATE</th>
                                          <th class="text-center invoicenum px-2">ARREAR NAME</th>
                                          <th class="text-center rwqno px-2">CALCULATION ON</th>
                                          <th class="text-center status px-2">STATUS</th>
                                          <th class="text-center operations px-2">PENDING WITH</th>
                                          <th class="text-center viewp px-2">OPERATIONS</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <?php  
                                          if($totl[0]>0)
                                          {
                                          $peding_stg = " a.`stage_no`= '$totl[1]' AND (a.`status`= '0' OR a.`status`= '2') ";
                                              
                                          $result = mysqli_query($con,"SELECT a.*,b.mstr_type_value,c.mstr_type_value as arrear_cal from hr_arrear_mstr a left join master_type_dtls b on a.arrear_id=b.id left join master_type_dtls c on a.arrear_calculation_id=c.id WHERE ".$peding_stg." ORDER BY a.`id` DESC");
                                          
                                          $sl=1; 
                                             while ($row = mysqli_fetch_object($result)) {
                                                  $created_on=$row->created_on;
                                                  $created = date('d M Y,h:i A', strtotime($created_on));
                                                  $created_by = $_SESSION['ERP_SESS_ID'];
                                          ?>
                                       <tr>
                                          <td sn px-2><?php echo $sl++; ?></td>
                                          <td class="text-center pi px-2"><?php echo $row->created_on;?></td>
                                          <td class="text-center invoicenum px-2"><?php echo $row->mstr_type_value;?></td>
                                          <td class="text-center rwqno px-2"><?php echo $row->arrear_cal;?></td>
                                          <td class="text-center status px-2">
                                             <?php
                                                $table = "hr_arrear_mstr_dtls"; //details table name
                                                $fieldname = "arrear_mstr_id"; // parent id coulmn name in details table
                                                $getfield = "remarks";
                                                $refid = $row->id; //parent id of main table
                                                $refcolmn = "approved_status";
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
                                          <td class="text-center operations px-2">
                                             <?php
                                                $empid = $row->created_by;
                                                $url = "master_hr/arrear/arrear_list.php";
                                                $menuid = getMenuById($con, $url);
                                                $deptid = getdeptid($con, $empid);
                                                $stage_no = $row->stage_no;
                                                $stat = $row->status;
                                                if ($stat == 0 || $stat == 2) {
                                                    $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                    $color = 'color:Red';
                                                } else {
                                                    $data = statuswithother($con, 'hr_arrear_mstr_dtls', 'arrear_mstr_id', $row->id, $stat, 'emp_name');
                                                    $color = 'color:Green';
                                                }
                                                ?>
                                             <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                          </td>
                                          <td class="text-center viewp px-2">
                                             <a href="arrear_view.php?id=<?php echo $row->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
                                             <?php if($row->status == 0 && $row->created_by == $created_by){
                                                echo  "<a href='arrear_edit.php?id=$row->id' class='btn btn-info btn-xs fw-bolder'>Edit</a>" ;
                                                }else if($row->status == 3 && $row->created_by == $_SESSION['ERP_SESS_ID']){
                                                echo  "<a href='arrear_edit.php?id=$row->id' class='btn btn-info btn-xs fw-bolder'>Recheck</a>" ;
                                                }?>
                                          </td>
                                       </tr>
                                       <?php }  }?>
                                    </tbody>
                                 </table>
                              </div>
                           </div>
                           <div class="tab-pane fade" id="tab-info-3">
                              <div class="table-responsive">
                                 <table class="table table-striped table-bordered table-hover w-100 table-one table-striped tabid" id="approve_table">
                                    <thead class="bg-dark">
                                       <tr>
                                          <th class="sn px-2">S/N</th>
                                          <th class="text-center pi px-2">DATE</th>
                                          <th class="text-center invoicenum px-2">ARREAR NAME</th>
                                          <th class="text-center rwqno px-2">CALCULATION ON</th>
                                          <th class="text-center status px-2">STATUS</th>
                                          <th class="text-center operations px-2">PENDING WITH</th>
                                          <th class="text-center viewp px-2">OPERATIONS</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <?php  
                                          $result = mysqli_query($con,"SELECT a.*,b.mstr_type_value,c.mstr_type_value as arrear_cal from hr_arrear_mstr a left join master_type_dtls b on a.arrear_id=b.id left join master_type_dtls c on a.arrear_calculation_id=c.id WHERE a.status='1' ORDER BY `id` DESC");
                                          $sl=1; 
                                             while ($row = mysqli_fetch_object($result)) {
                                                  $created_on=$row->created_on;
                                                  $created = date('d M Y,h:i A', strtotime($created_on));
                                                  $created_by = $_SESSION['ERP_SESS_ID'];
                                          ?>
                                       <tr>
                                          <td sn px-2><?php echo $sl++; ?></td>
                                          <td class="text-center pi px-2"><?php echo $row->created_on;?></td>
                                          <td class="text-center invoicenum px-2"><?php echo $row->mstr_type_value;?></td>
                                          <td class="text-center rwqno px-2"><?php echo $row->arrear_cal;?></td>
                                          <td class="text-center status px-2">
                                             <?php
                                                $table = "hr_arrear_mstr_dtls"; //details table name
                                                $fieldname = "arrear_mstr_id"; // parent id coulmn name in details table
                                                $getfield = "remarks";
                                                $refid = $row->id; //parent id of main table
                                                $refcolmn = "approved_status";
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
                                          <td class="text-center operations px-2">
                                             <?php
                                                $empid = $row->created_by;
                                                $url = "master_hr/arrear/arrear_list.php";
                                                $menuid = getMenuById($con, $url);
                                                $deptid = getdeptid($con, $empid);
                                                $stage_no = $row->stage_no;
                                                $stat = $row->status;
                                                if ($stat == 0 || $stat == 2) {
                                                    $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                    $color = 'color:Red';
                                                } else {
                                                    $data = statuswithother($con, 'hr_arrear_mstr_dtls', 'arrear_mstr_id', $row->id, $stat, 'emp_name');
                                                    $color = 'color:Green';
                                                }
                                                ?>
                                             <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                          </td>
                                          <td class="text-center viewp px-2">
                                             <a href="arrear_view.php?id=<?php echo $row->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
                                             <?php if($row->status == 0 && $row->created_by == $created_by){
                                                echo  "<a href='arrear_edit.php?id=$row->id' class='btn btn-info btn-xs fw-bolder'>Edit</a>" ;
                                                }else if($row->status == 3 && $row->created_by == $_SESSION['ERP_SESS_ID']){
                                                echo  "<a href='arrear_edit.php?id=$row->id' class='btn btn-info btn-xs fw-bolder'>Recheck</a>" ;
                                                }?>
                                          </td>
                                       </tr>
                                       <?php }  ?>
                                    </tbody>
                                 </table>
                              </div>
                           </div>
                           <div class="tab-pane fade" id="tab-info-4">
                              <div class="table-responsive">
                                 <table class="table table-striped table-bordered table-hover w-100 table-one" id="cancel_table">
                                    <thead class="bg-dark">
                                       <tr>
                                          <th class="sn px-2">S/N</th>
                                          <th class="text-center pi px-2">DATE</th>
                                          <th class="text-center invoicenum px-2">ARREAR NAME</th>
                                          <th class="text-center rwqno px-2">CALCULATION ON</th>
                                          <th class="text-center status px-2">STATUS</th>
                                          <th class="text-center operations px-2">PENDING WITH</th>
                                          <th class="text-center viewp px-2">OPERATIONS</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <?php  
                                          $result = mysqli_query($con,"SELECT a.*,b.mstr_type_value,c.mstr_type_value as arrear_cal from hr_arrear_mstr a left join master_type_dtls b on a.arrear_id=b.id left join master_type_dtls c on a.arrear_calculation_id=c.id WHERE a.status='6' ORDER BY `id` DESC");
                                          $sl=1; 
                                             while ($row = mysqli_fetch_object($result)) {
                                                  $created_on=$row->created_on;
                                                  $created = date('d M Y,h:i A', strtotime($created_on));
                                                  $created_by = $_SESSION['ERP_SESS_ID'];
                                          ?>
                                       <tr>
                                          <td sn px-2><?php echo $sl++; ?></td>
                                          <td class="text-center pi px-2"><?php echo $row->created_on;?></td>
                                          <td class="text-center invoicenum px-2"><?php echo $row->mstr_type_value;?></td>
                                          <td class="text-center rwqno px-2"><?php echo $row->arrear_cal;?></td>
                                          <td class="text-center status px-2">
                                             <?php
                                                $table = "hr_arrear_mstr_dtls"; //details table name
                                                $fieldname = "arrear_mstr_id"; // parent id coulmn name in details table
                                                $getfield = "remarks";
                                                $refid = $row->id; //parent id of main table
                                                $refcolmn = "approved_status";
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
                                          <td class="text-center operations px-2">
                                             <?php
                                                $empid = $row->created_by;
                                                $url = "master_hr/arrear/arrear_list.php";
                                                $menuid = getMenuById($con, $url);
                                                $deptid = getdeptid($con, $empid);
                                                $stage_no = $row->stage_no;
                                                $stat = $row->status;
                                                if ($stat == 0 || $stat == 2) {
                                                    $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                    $color = 'color:Red';
                                                } else {
                                                    $data = statuswithother($con, 'hr_arrear_mstr_dtls', 'arrear_mstr_id', $row->id, $stat, 'emp_name');
                                                    $color = 'color:Green';
                                                }
                                                ?>
                                             <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                          </td>
                                          <td class="text-center viewp px-2">
                                             <a href="arrear_view.php?id=<?php echo $row->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
                                             <?php if($row->status == 0 && $row->created_by == $created_by){
                                                echo  "<a href='arrear_edit.php?id=$row->id' class='btn btn-info btn-xs fw-bolder'>Edit</a>" ;
                                                }else if($row->status == 3 && $row->created_by == $_SESSION['ERP_SESS_ID']){
                                                echo  "<a href='arrear_edit.php?id=$row->id' class='btn btn-info btn-xs fw-bolder'>Recheck</a>" ;
                                                }?>
                                          </td>
                                       </tr>
                                       <?php }  ?>
                                    </tbody>
                                 </table>
                              </div>
                           </div>
                           <div class="tab-pane fade" id="tab-info-5">
                              <div class="table-responsive">
                                 <table class="table table-striped table-bordered table-hover w-100 table-one" id="recheck_table">
                                    <thead class="bg-dark">
                                       <tr>
                                          <th class="sn px-2">S/N</th>
                                          <th class="text-center pi px-2">DATE</th>
                                          <th class="text-center invoicenum px-2">ARREAR NAME</th>
                                          <th class="text-center rwqno px-2">CALCULATION ON</th>
                                          <th class="text-center status px-2">STATUS</th>
                                          <th class="text-center operations px-2">PENDING WITH</th>
                                          <th class="text-center viewp px-2">OPERATIONS</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <?php  
                                          $result = mysqli_query($con,"SELECT a.*,b.mstr_type_value,c.mstr_type_value as arrear_cal from hr_arrear_mstr a left join master_type_dtls b on a.arrear_id=b.id left join master_type_dtls c on a.arrear_calculation_id=c.id WHERE a.status='3' ORDER BY `id` DESC");
                                          $sl=1; 
                                             while ($row = mysqli_fetch_object($result)) {
                                                  $created_on=$row->created_on;
                                                  $created = date('d M Y,h:i A', strtotime($created_on));
                                                  $created_by = $_SESSION['ERP_SESS_ID'];
                                          ?>
                                       <tr>
                                          <td sn px-2><?php echo $sl++; ?></td>
                                          <td class="text-center pi px-2"><?php echo $row->created_on;?></td>
                                          <td class="text-center invoicenum px-2"><?php echo $row->mstr_type_value;?></td>
                                          <td class="text-center rwqno px-2"><?php echo $row->arrear_cal;?></td>
                                          <td class="text-center status px-2">
                                             <?php
                                                $table = "hr_arrear_mstr_dtls"; //details table name
                                                $fieldname = "arrear_mstr_id"; // parent id coulmn name in details table
                                                $getfield = "remarks";
                                                $refid = $row->id; //parent id of main table
                                                $refcolmn = "approved_status";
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
                                          <td class="text-center operations px-2">
                                             <?php
                                                $empid = $row->created_by;
                                                $url = "master_hr/arrear/arrear_list.php";
                                                $menuid = getMenuById($con, $url);
                                                $deptid = getdeptid($con, $empid);
                                                $stage_no = $row->stage_no;
                                                $stat = $row->status;
                                                if ($stat == 0 || $stat == 2) {
                                                    $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                    $color = 'color:Red';
                                                } else {
                                                    $data = statuswithother($con, 'hr_arrear_mstr_dtls', 'arrear_mstr_id', $row->id, $stat, 'emp_name');
                                                    $color = 'color:Green';
                                                }
                                                ?>
                                             <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                          </td>
                                          <td class="text-center viewp px-2">
                                             <a href="arrear_view.php?id=<?php echo $row->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
                                             <?php if($row->status == 0 && $row->created_by == $created_by){
                                                echo  "<a href='arrear_edit.php?id=$row->id' class='btn btn-info btn-xs fw-bolder'>Edit</a>" ;
                                                }else if($row->status == 3 && $row->created_by == $_SESSION['ERP_SESS_ID']){
                                                echo  "<a href='arrear_edit.php?id=$row->id' class='btn btn-info btn-xs fw-bolder'>Recheck</a>" ;
                                                }?>
                                          </td>
                                       </tr>
                                       <?php  }?>
                                    </tbody>
                                 </table>
                              </div>
                           </div>
                           <div class="tab-pane fade" id="tab-info-6">
                              <div class="table-responsive">
                                 <table class="table table-striped table-bordered table-hover w-100 table-one" id="hold_table">
                                    <thead class="bg-dark">
                                       <tr>
                                          <th class="sn px-2">S/N</th>
                                          <th class="text-center pi px-2">DATE</th>
                                          <th class="text-center invoicenum px-2">ARREAR NAME</th>
                                          <th class="text-center rwqno px-2">CALCULATION ON</th>
                                          <th class="text-center status px-2">STATUS</th>
                                          <th class="text-center operations px-2">PENDING WITH</th>
                                          <th class="text-center viewp px-2">OPERATIONS</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <?php  
                                          $result = mysqli_query($con,"SELECT a.*,b.mstr_type_value,c.mstr_type_value as arrear_cal from hr_arrear_mstr a left join master_type_dtls b on a.arrear_id=b.id left join master_type_dtls c on a.arrear_calculation_id=c.id WHERE a.status='4' ORDER BY `id` DESC");
                                          $sl=1; 
                                             while ($row = mysqli_fetch_object($result)) {
                                                  $created_on=$row->created_on;
                                                  $created = date('d M Y,h:i A', strtotime($created_on));
                                                  $created_by = $_SESSION['ERP_SESS_ID'];
                                          ?>
                                       <tr>
                                          <td sn px-2><?php echo $sl++; ?></td>
                                          <td class="text-center pi px-2"><?php echo $row->created_on;?></td>
                                          <td class="text-center invoicenum px-2"><?php echo $row->mstr_type_value;?></td>
                                          <td class="text-center rwqno px-2"><?php echo $row->arrear_cal;?></td>
                                          <td class="text-center status px-2">
                                             <?php
                                                $table = "hr_arrear_mstr_dtls"; //details table name
                                                $fieldname = "arrear_mstr_id"; // parent id coulmn name in details table
                                                $getfield = "remarks";
                                                $refid = $row->id; //parent id of main table
                                                $refcolmn = "approved_status";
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
                                          <td class="text-center operations px-2">
                                             <?php
                                                $empid = $row->created_by;
                                                $url    = "master_hr/arrear/arrear_list.php";
                                                $menuid = getMenuById($con, $url);
                                                $deptid = getdeptid($con, $empid);
                                                $stage_no = $row->stage_no;
                                                $stat = $row->status;
                                                if ($stat == 0 || $stat == 2) {
                                                    $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                    $color = 'color:Red';
                                                } else {
                                                    $data = statuswithother($con, 'hr_arrear_mstr_dtls', 'arrear_mstr_id', $row->id, $stat, 'emp_name');
                                                    $color = 'color:Green';
                                                }
                                                ?>
                                             <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                          </td>
                                          <td class="text-center viewp px-2">
                                             <a href="arrear_view.php?id=<?php echo $row->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
                                             <?php if($row->status == 0 && $row->created_by == $created_by){
                                                echo  "<a href='arrear_edit.php?id=$row->id' class='btn btn-info btn-xs fw-bolder'>Edit</a>" ;
                                                }else if($row->status == 3 && $row->created_by == $_SESSION['ERP_SESS_ID']){
                                                echo  "<a href='arrear_edit.php?id=$row->id' class='btn btn-info btn-xs fw-bolder'>Recheck</a>" ;
                                                }?>
                                          </td>
                                       </tr>
                                       <?php }  ?>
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
       $('#all_request_table,#approve_table,#pending_table,#cancel_table,#recheck_table,#hold_table').DataTable({
           "aaSorting": []
       });
   });
   $('#excelbtn').click(function(){
     var tabValue = $('#tabValue').val();
     //alert(tabValue);
     if(tabValue == 1){
        $("#all_request_table").table2excel({
           filename: "arrear_list(all)_excel",
           extend: 'csv'
        });
     }else if(tabValue == 2){
       $("#pending_table").table2excel({
           filename: "arrear_list(pending)_excel",
           extend: 'csv'
        });
     }else if(tabValue == 3){
        $("#approve_table").table2excel({
           filename: "arrear_list(approved)_excel",
           extend: 'csv'
        });
     }else if(tabValue == 4){
        $("#cancel_table").table2excel({
           filename: "arrear_list(cancelled)_excel",
           extend: 'csv'
        });
     }else if(tabValue == 5){
        $("#recheck_table").table2excel({
           filename: "arrear_list(recheck)_excel",
           extend: 'csv'
        });
     }else if(tabValue == 6){
        $("#hold_table").table2excel({
           filename: "arrear_list(hold)_excel",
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
        window.location.replace("<?php echo SITE_URL; ?>/basic/hr/arrear/arrearlistcsv.php?tabValue=" + tabValue+ "&alltabId=" + 1  );
   }
   function downloadpdf_all() {
       var tabValue = $('#tabValue').val();
       var alltabId = 1;
        window.location.replace("<?php echo SITE_URL; ?>/basic/hr/arrear/arrearlistpdf.php?tabValue=" + tabValue+ "&alltabId=" + 1  );
   }
   function myFunction(intValue=''){
       if(intValue==''){
           var intValue=$("#tabValue").val();
           //alert(intValue);
       }
   var fromDate = $("#from_date").val();
   var toDate = $("#to_date").val();
   var arrname = $("#arrname").val();
   var arrcname = $("#arrcname").val();
   var status = $("#status").val();
   
   var dataString = 'intValue=' + intValue + '&fromDate=' + fromDate + '&toDate=' + toDate + '&arrname=' + arrname + '&arrcname=' + arrcname + '&status=' + status;
   //alert(dataString);
   $.ajax({
       type:"POST",
       url:"arrearlistfilter.php",
       data:dataString,
       success:function(response){
           //console.log(response);
           $("#resultDetails").html(response);
       }
   });
   }
</script>