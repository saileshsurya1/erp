<?php
   //include("../config.php");
   require_once('../../../auth.php');
   require_once('../../../config.php');
   include('../../conditionsformatrix.php');
   include('../../functions.php');
   include_once('../../../approvalmatrixfunction.php');
   //session_start();
   ?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<!-- Custom CSS -->
<link href="../../css/startmin.css" rel="stylesheet">
<script>
   $(document).ready(function() {
     $('#mypend').DataTable({
       pagingType: "full_numbers",
       // stateSave: true
     });
   });
</script>
<div class ="row">
   <div class="col-lg-12">
      <div class="panel panel-default">
         <div class="panel-body">
            <!-- uy -->
            <div class="panel tabbed-panel panel-primary">
               <div class="panel-heading clearfix">
                  <div style="margin-left:20px;">
                     <ul class="nav nav-tabs" style="font-weight: bold">
                        <li class="active"><a href="#tab-primary-2" data-toggle="tab" aria-expanded="true">Pending (<?php echo fooding($con,$sessionid); ?>)</a></li>
                     </ul>
                  </div>
               </div>
               <div class="panel-body">
                  <div class="tab-content">
                     <div class="tab-pane fade active in" id="tab-primary-2">
                        <div class="table-responsive">
                           <table id="mypend" class="table table-striped table-hover table-bordered" width="100%">
                              <thead>
                                 <tr style="background-color:#bec3ac;">
                                    <th>Sl. No.</th>
                                    <th>Organization</th>
                                    <th>Location</th>
                                    <th>No.of Person</th>
                                    <th>Raised By</th>
                                    <th>Raised On</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Approval Remark</th>
                                    <th>View</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php
                                    $sl = 0;
                                    $url = 'finance/foodingrates/mngfoodexpense.php';
                                    $menuid = getMenuById($con, $url); // provide menu id

                                    $stat = "(x.status='0' OR x.status='2')";
                                    $totalapprovalstage =  getTotalapprovalstage($con, $menuid);
                                    $sql = "select s.id as mainparentid,s.menu_id as menuid,m.id as detailstableid,m.stage_no as stage_no,d.id as employeetableid,d.emp_id as employeeid from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '" . $menuid . "' AND d.emp_id = '" . $sessionid . "'";
                                    $res = mysqli_query($con, $sql);
                                    $stage_details = mysqli_fetch_object($res);
                                    $stage_no = $stage_details->stage_no;
                                    if ($stage_no == 0) {
                                      $stagevalue = $totalapprovalstage - 1;
                                      $result = mysqli_query($con, "SELECT x.*,y.`lname`,z.`organisation`,a.`fullname`
                                            FROM `fin_food_expense_details` x
                                            LEFT JOIN `hr_location` y ON x.`location`=y.`id`
                                            LEFT JOIN `prj_organisation` z ON x.`organization`=z.`id`
                                            LEFT JOIN `mstr_emp` a ON x.`created_by`=a.`id`
                                            WHERE $stat AND  (x.currentapprovalstage = '" . $stagevalue . "') or (x.currentapprovalstage > '" . $stagevalue . "' AND x.status='2') ORDER BY x.`id` DESC");
                                    } else {
                                      $stagevalue = $stage_no - 1;
                                      $result = mysqli_query($con, "SELECT x.*,y.`lname`,z.`organisation`,a.`fullname`
                                            FROM `fin_food_expense_details` x
                                            LEFT JOIN `hr_location` y ON x.`location`=y.`id`
                                            LEFT JOIN `prj_organisation` z ON x.`organization`=z.`id`
                                            LEFT JOIN `mstr_emp` a ON x.`created_by`=a.`id`
                                            WHERE $stat AND currentapprovalstage = '" .  $stagevalue . "' ORDER BY x.`id` DESC");
                                    }
                                    	if ($result->num_rows > 0) {
                                    	while ($all_fetch = mysqli_fetch_object($result)) {
                                    	$sl++;
                                       $foodid =  $all_fetch->id ;
                                     $approval_count = mysqli_query($con, "SELECT id  FROM fin_food_expense_approval_details WHERE food_rate_id = '$foodid' AND approved_by = '$sessionid' AND approved_status IN ('99','1','2')");
                                     if(mysqli_num_rows($approval_count) == 0){
                                    //  $stat = $all_fetch->status;
                                    //  $url = 'finance/foodingrates/mngfoodexpense.php';
                                    //  $menuid = getMenuById($con, $url); // provide menu id
                                    //  $stage_no = $all_fetch->currentapprovalstage;
                               
                                    //  $request = '';
                                    //  $deptid = getdeptid($con, $sessionid);
                                    //  if($stat == '0'){
                                    //    $status = 'Request Raised';
                                    //    $color = 'color:Orange';
                                    //  }else{
                                    //    $table = "fin_food_expense_approval_details";//details table name
                                    //    $fieldname = "food_rate_id";// parent id coulmn name in details table
                                    //    $refid = $all_fetch->id;//parent id of main table
                                    //    $getfield ="remark";//to fetch approved by id from details table
                                    //    $refcolmn = "approved_status";
                                    //    $status =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn);
                                    //    if($stat == 1){
                                    //      $color = 'color:green';
                                    //    }
                                    //    if($stat == 2){
                                    //      $color = 'color:#14c7a4';
                                    //    }
                                    //    if($stat == 3){
                                    //      $color = 'color:purple';
                                    //    }
                                    //    if($stat == 6){
                                    //      $color = 'color:red';
                                    //    }
                                    //  }
                               
                                    //  $table = "fin_food_expense_approval_details";//details table name
                                    //  $mainid = "id";
                                    //  $fieldname = "food_rate_id";// parent id coulmn name in details table
                                    //  $refid = $all_fetch->id;//parent id of main table
                                    //  $getfield ="approved_by";//to fetch approved by id from details table
                                    //  $crtedby = $all_fetch->created_by;//Created by id of main table
                                    //  $stagenocol = "apprvstage_no";
                                    //  $statuscol = "approved_status";
                                    //  $cretdeptid = getdeptid($con, $crtedby);
                               
                                    //  if($stat == 2 || $stat == 0){
                                    //    $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $cretdeptid,'', $crtedby);
                                    //  }else{
                                    //    $data =  statuswithother($con, $table,$fieldname, $refid, $stat ,$getfield);
                                    //  }
                                    //  if ($rechecktype == 'recheck_list') {
                                    //    $action = '<a href="food_expense_view.php?id=' . $all_fetch->id . '" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a><a href="editfoodexpns.php?id=' . $all_fetch->id . '" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>';
                                    //  } else {
                                    //    $action = '<a href="food_expense_view.php?id=' . $all_fetch->id . '&menuid=' . $menuid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>';
                                    //  }
                               
                                 ?>
                                 <tr>
                                    <td><?= $sl; ?></td>
                                    <td><?= $all_fetch->organisation; ?></td>
                                    <td><?= $all_fetch->lname; ?></td>
                                    <td><?= $all_fetch->no_of_person; ?></td>
                                    <td><?= $all_fetch->fullname; ?></td>
                                    <td><?= $all_fetch->created_date; ?></td>
                                    <td><?= $all_fetch->total_rate; ?></td>
                                    <td>
                                       <?php
                                             $nstatus = $all_fetch->status;
                                             $nstage_no = $all_fetch->currentapprovalstage;
                                             if($stat == '0'){
                                               $status = 'Request Raised';
                                               $color = 'color:Orange';
                                             }else{
                                                $table = "fin_food_expense_approval_details";//details table name
                                                $fieldname = "food_rate_id";// parent id coulmn name in details table
                                                $refid = $all_fetch->id;//parent id of main table
                                                $getfield ="remark";//to fetch approved by id from details table
                                                $refcolmn = "approved_status";
                                                $status =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn);
                                                if($nstatus == 1){
                                                $color = 'color:green';
                                                }
                                                if($nstatus == 2){
                                                $color = 'color:#14c7a4';
                                                }
                                                if($nstatus == 3){
                                                $color = 'color:purple';
                                                }
                                                if($nstatus == 6){
                                                $color = 'color:red';
                                                }
                                             }
                                          ?>
                                       <span style='<?= $color; ?>'><b><?=  $status; ?></b></span>
                                    </td>
                                    <td>
                                       <?php
                                          $table = "fin_food_expense_approval_details";//details table name
                                          $refid = $all_fetch->id;//parent id of main table
                                          $mainid = "id";
                                          $fieldname = "food_rate_id";// parent id coulmn name in details table
                                          $stagenocol = "apprvstage_no";
                                          $statuscol = "approved_status";
                                          $approval_remark = getapprovalremark($con,$menuid,$table,$refid,$nstage_no,$fieldname,$stagenocol,$statuscol,$mainid);
                                          echo $approval_remark;
                                       ?>
                                    </td>
                                    <td><a href="<?php echo SITE_URL; ?>/basic/finance/foodingrates/food_expense_view.php?id=<?=  $all_fetch->id ; ?>&types=foodinglist&menuid=<?= $menuid ;?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a></td>
                                 </tr>
                                 <?php }
                              else{
                                 continue;
                              } } } ?>
                              </tbody>
                           </table>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <!-- uy -->
            <!-- /.table-responsive -->
         </div>
         <!-- panel body ends-->
      </div>
   </div>
</div>