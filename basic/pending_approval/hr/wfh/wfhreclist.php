<?php require_once('../../../config.php'); ?>
<?php include('../../../approvalmatrixfunction.php'); ?>
<?php require_once('../../../auth.php');?>
<!-- Data tables start-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<!--  Data tables end// -->
<script>
    $(document).ready(function() { 
    $('#all_request_table').DataTable();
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
<div class="row">
     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
      <div class="panel tabbed-panel panel-info">
         <div class="panel-heading clearfix p-0">
             <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
               <ul class="nav nav-tabs">
               </ul>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                <h5 class="fw-bolder text-center">WFH RECONCILE PENDING LIST</h5>
            </div>
        </div>
    </div>
    <div class="panel-body p-0">
        <div class="tab-content">
           <div class="tab-pane fade active in" id="listing_reqtab">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover w-100 table-one" id="all_request_table">
                        <thead class="bg-dark">
                            <tr>
                                 <th class="sn">S/N</th>
                                 <th class="invoicenum">EMPLOYEE NAME</th>
                                 <th class="text-center rwqno">DEPARTMENT</th>
                                 <th class="text-center pi">LOCATION</th>
                                 <th class="invoicenum">DEPARTMENT HEAD</th>
                                 <th class="text-center rwqno">REPORTING AUTHORITY</th>
                                 <th class="text-center rwqno">EMPLOYEE CODE</th>
                                 <th class="text-center status">DESIGNATION</th>
                                 <th class="text-center operations">WFH FROM DATE</th>
                                 <th class="text-center operations">WFH TO DATE</th>
                                 <th class="text-center operations">RECONCILE STATUS</th>
                                 <th class="text-center operations">RAISED BY </th>
                                 <th class="text-center operations">RAISED DATE</th>
                                 <th class="text-center operations">RECONCILE APPROVAL</th>
                                 <th class="text-center viewp">OPERATION</th>
                              </tr>
                        </thead>
                        <tbody>
                              <?php
                                 
                                 $sl=1;
                                 $sessionid = $_SESSION['ERP_SESS_ID'];
                                 //$currentdt = date("Y-m-d");
                                 $result = mysqli_query($con,"SELECT x.*,y.location_id,y.department_id,y.dept_head,y.reporting_person,z.designation,z.fullname from hr_wfh_emp_details x, hr_employee_service_register y,mstr_emp z WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id=z.id AND x.reconcile_status= 2 || x.reconcile_status = 0  ORDER BY x.id DESC");

                                   while ($row = mysqli_fetch_object($result)) {
                                    $stage_no = $row->reconcile_stage;
                                    $stat = $row->reconcile_status;
                                    $url = 'hr/WFH/hr_wfh_list.php';
                                    $menuid = getMenuById($con,$url);// provide1 menu id
                                    $action_button_show = checkbutton($con,$menuid,$stage_no,$stat);
                                    $empdtls = explode(',',$action_button_show);
                                    $sessionid = $_SESSION['ERP_SESS_ID'];
                                    if(in_array($sessionid, $empdtls)){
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
                                 <td class="text-center viewp">
                                   <a href="../../basic/hr/WFH/hr_wfh_reconcile_view.php?id=<?php echo $row->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
                                 </td>
                                 </tr>
                              <?php
                                 
                                    } 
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