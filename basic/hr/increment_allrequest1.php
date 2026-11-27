<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); 
include_once('../approvalmatrixfunction.php');?>
<?php require_once '../new_header.php' ?> 
<title>Assign Dept & Sal: Suryam Group</title>  
    <style type="text/css">
        td, td {white-space: nowrap;}
    </style>
        
        <script type="text/javascript">
            if(window.history.replaceState){
                history.replaceState(null, null, window.location.href);
            }
        </script>
        <script>
            function showMsg(){
            	alert("No action has been taken on your generated request! Further request can be generated after some actions on this pending request from approving authority. Thank you...");
            }
        </script>
        
        <div id="page-wrapper">
            <section class="top-sec" id="pageContent">
                <div class="row">
                   <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                      <h4 class="alert-success p-3"><?php if(isset($_GET['apprv'])){ echo "PTI Approval";} else{echo "PTI Assignment";}?></h4>
                   </div>
                </div> 
                <div class="row">
                    <!-- Body Starts Here -->
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="panel panel-default">
                            <div class="panel-heading clearfix p-0">
                                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2 mb-1 mt-1">
                                    <?php if(!isset($_GET['apprv'])){?>                                                          
                                    <a href="increment_allrequest.php" class="btn btn-warning btn-md active">CURRENT EMPLOYEE</a>
                                    <a href="increment_allrequest.php?emp_type=old" class="btn btn-success btn-md">EX EMPLOYEE</a>
                                <?php }?>
                                </div>
                                                         
                            </div>                        
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped w-100" id='pro_id'>
                                        <thead> 
                                            <tr> 
                                                <th>Sl.No</th>
                                                <th>EMP. Name</th>
                                                <th>Position</th>
                                                <th>Department</th>
                                                <th>Location</th>
                                                <th>Consolidated</th>
                                                <th>PF</th>
            									<th>ESI</th>
                                                <th>CTC</th> 
            									<th>Gross</th> 
                                                <th>Deduction</th> 
                                                <th>Net Payable</th>
                                                <th>Status</th> 
                                                <th>Pending With</th>
                                                <th>Applicable Form</th>
                                                <th>Last Update Date</th>                     
            									<th>Operation</th>
                                            </tr> 
                                        </thead> 
                                        <?php $start = 0;
                                        $limit = 10;
                                        $sessionid = $_SESSION['ERP_SESS_ID'];
                                           $url = "hr/increment_allrequest.php?apprv=1";   
                                           $menuid = getMenuById($con, $url);
                                        if(isset($_GET['apprv'])){
                                           
                                           
                                           $result1 = "SELECT * FROM (SELECT w.*, x.`lname`, z.`dept_name` FROM `hr_assignment_promotion_archive_new` w, `hr_location` x, `hr_department` z, `hr_employee_service_register` y  WHERE z.`id` = w.`department` AND x.`id` = w.`location` AND y.`addnl_lst_wrking_dt`='0000-00-00' AND w.`row_id` = y.`id`) t1 INNER JOIN (SELECT `row_id`, MAX(`from_dt`) AS MAXDATE FROM `hr_assignment_promotion_archive_new` WHERE `status`='1' AND (`status_action` <> '6' OR `status_action` <> '') GROUP BY `row_id`) t2 ON t1.`row_id` = t2.`row_id` AND t1.`from_dt` = t2.MAXDATE";
                                       
                                           $result = mysqli_query($con,$result1);
                                        
                        					$i=1;
                                            while($fetchp=mysqli_fetch_object($result))
                                            {                                                
                                        $stage_no = $fetchp->stage_no;
                                        $status = $fetchp->status_action;
                                        $approver = checkbutton($con, $menuid, $stage_no, $status);                            
                                        $approvers_array = explode(",", $approver);                            
                                        $cntapprvrs = count($approvers_array);
                                        if (in_array($sessionid, $approvers_array) && $status != 6 && $status != 1 && $status != '') { ?>
                                        <tr class="text-danger">                                            
                                            <td><?php echo $i; ?></td> 
                                                <td>
                            						<?php 
                            						if($fetchp->promo_new_emp_id == 0){
                                                        
                                                    $ftchqry = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetchp->employee_name'");
                            						}
                                                    else{
                            						$ftchqry = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `mstr_ref_id`='$fetchp->promo_new_emp_id'"); 
                            						}
                                                    $ftchres = mysqli_fetch_object($ftchqry);
                                                    echo $ftchres->fullname; ?>
    						                    </td>
                        						<td><?php echo $fetchp->designation; ?></td>
                                                <td><?php echo $fetchp->dept_name; ?></td>
                        						<td><?php echo $fetchp->lname; ?></td>
                                                <td><?php echo $fetchp->consolidated_or_not; ?></td>
                        						<td><?php echo $fetchp->pf; ?></td>
                        						<td><?php echo $fetchp->esi; ?></td>
                                                <td>&#8377; <?php echo $fetchp->inc_present_ctc; ?></td>
                                                <td>&#8377; <?php echo $fetchp->gross; ?></td>
                                                <td>&#8377; <?php echo $fetchp->tot_ded; ?></td>
                        						<td>&#8377; <?php echo $fetchp->net_sal; ?></td>
                                                <td><?php  if($fetchp->stage_no=='0' && $fetchp->status_action=='0'){$status = 'Request Raised'; $color = 'Orange';} else if($fetchp->status_action=='1' || $fetchp->status_action=='2'){
                                                       $status =  getstatus($con, 'hr_assignment_promotion_archive_history_details','pti_id', $fetchp->id ,'remarks','act_status'); 
                                                       $color = 'Green';
                                                    } else{$gtStsDtl = getstatusdetails($con, 'hr_assignment_promotion_archive_new','id', $fetchp->id, '', 'status_action');$status = $gtStsDtl[0]; $color = $gtStsDtl[1];  } ?><font color="<?php echo $color;?>"><?php echo $status;?></font></td>
                                                 <td><?php if($fetchp->stage_no=='0' && $fetchp->status_action=='0'){$status = 'Request Raised'; $color = 'Orange';} else { 
                                                       $status =  getstatus($con, 'hr_assignment_promotion_archive_history_details','pti_id', $fetchp->id ,'remarks','act_status'); 
                                                     }  
                                                     ?><font color="<?php //echo $color;?>"><?php echo $status;?></font></td>
                                                <td><?php echo date('d/m/Y', strtotime($fetchp->from_dt)); ?></td>
                                                <td><?php echo date('d/m/Y', strtotime($fetchp->created_on)); ?></td> 
                                                <td nowrap>                        						    
                        							<button onClick="showMsg();" class="btn btn-danger btn-xs">Assigned</button>
                        							<button onclick="window.location.href='increment_assign_fields_view.php?viewid=<?php if($fetchp->promo_new_emp_id == 0){echo $fetchp->employee_name;} else{echo $fetchp->promo_new_emp_id;} ?>&type=<?php if($fetchp->promo_new_emp_id == 0){echo 'old';} else{echo 'new';} ?>'" class="btn btn-primary btn-xs" data-toggle="tooltip" title="View Details" class="">View</button>
                        						</td>
                                            </tr>
                                            <?php 
                                            $i++;} 
                                            }                                               
                                            } else if(isset($_GET['emp_type'])){
                                                
                                            $result1 = "SELECT * FROM (SELECT w.*, x.`lname`, z.`dept_name` FROM `hr_assignment_promotion_archive_new` w, `hr_location` x, `hr_department` z, `hr_employee_service_register` y WHERE z.`id` = w.`department` AND x.`id` = w.`location` AND y.`addnl_lst_wrking_dt`<>'0000-00-00' AND w.`row_id` = y.`id`) t1 INNER JOIN (SELECT `row_id`, MAX(`id`) AS MAXDATE FROM `hr_assignment_promotion_archive_new` WHERE `status`='1' AND (`status_action` <> '6' OR `status_action` <> '') GROUP BY `row_id`) t2 ON t1.`row_id` = t2.`row_id` AND t1.`id` = t2.MAXDATE";
                                        
                                            $result = mysqli_query($con,$result1);
                                            $i=1;
                                            while($fetchp=mysqli_fetch_object($result))
                                            {  
                                        if($fetchp->status_action != 1 && $fetchp->status_action != 6 && $fetchp->status_action != '')
                                                {?>
                                                    <tr class="text-danger"> 
                                                <?php 
                                                }
                                                else{?>
                                                    <tr>
                                                <?php } ?>                                            
                                            <td><?php echo $i; ?></td> 
                                                <td>
                                                    <?php 
                                                    if($fetchp->promo_new_emp_id == 0){
                                                        
                                                    $ftchqry = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetchp->employee_name'");
                                                    }
                                                    else{
                                                    $ftchqry = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `mstr_ref_id`='$fetchp->promo_new_emp_id'"); 
                                                    }
                                                    $ftchres = mysqli_fetch_object($ftchqry);
                                                    echo $ftchres->fullname; ?>
                                                </td>
                                                <td><?php echo $fetchp->designation; ?></td>
                                                <td><?php echo $fetchp->dept_name; ?></td>
                                                <td><?php echo $fetchp->lname; ?></td>
                                                <td><?php echo $fetchp->consolidated_or_not; ?></td>
                                                <td><?php echo $fetchp->pf; ?></td>
                                                <td><?php echo $fetchp->esi; ?></td>
                                                <td>&#8377; <?php echo $fetchp->inc_present_ctc; ?></td>
                                                <td>&#8377; <?php echo $fetchp->gross; ?></td>
                                                <td>&#8377; <?php echo $fetchp->tot_ded; ?></td>
                                                <td>&#8377; <?php echo $fetchp->net_sal; ?></td>
                                                <td><?php if($fetchp->stage_no=='0' && $fetchp->status_action=='0'){$status = 'Request Raised'; $color = 'Orange';} else { 
                                                       $status =  getstatus($con, 'hr_assignment_promotion_archive_history_details','pti_id', $fetchp->id ,'remarks','act_status'); 
                                                     }  
                                                     ?><font color="<?php //echo $color;?>"><?php echo $status;?></font></td>
                                                 <td><?php if($fetchp->status_action == '0' || $fetchp->status_action == '2'){ echo payliststatuswith($con,$menuid,$fetchp->stage_no,$fetchp->status_action,'','','','',$fetchp->created_by);} else{echo statuswithother($con, 'hr_assignment_promotion_archive_history_details','pti_id', $fetchp->id, 'act_status' ,'created_by');}?></td>
                                                <td><?php echo date('d/m/Y', strtotime($fetchp->from_dt)); ?></td>
                                                <td><?php echo date('d/m/Y', strtotime($fetchp->created_on)); ?></td> 
                                                <td nowrap>
                                                    <?php 
                                                    if($fetchp->status_action == '1' || $fetchp->status_action == '' || $fetchp->status_action == '6'){?>
                                                     <!--<button onclick="window.location.href='increment_assign_fields.php?assignid=<?php if($fetchp->promo_new_emp_id == 0){echo $fetchp->employee_name;} else{echo $fetchp->promo_new_emp_id;} ?>&type=<?php if($fetchp->promo_new_emp_id == 0){echo 'old';} else{echo 'new';}?>'" class="btn btn-success btn-xs" class="">Assign</button>-->
                                                    <?php } else{?>
                                                    <button onClick="showMsg();" class="btn btn-danger btn-xs">Assigned</button>
                                                    <?php } ?>

                                                    
                                                    <button onclick="window.location.href='increment_assign_fields_view.php?viewid=<?php if($fetchp->promo_new_emp_id == 0){echo $fetchp->employee_name;} else{echo $fetchp->promo_new_emp_id;} ?>&type=<?php if($fetchp->promo_new_emp_id == 0){echo 'old';} else{echo 'new';} ?>'" class="btn btn-primary btn-xs" data-toggle="tooltip" title="View Details" class="">View</button>
                                                </td>
                                            </tr>
                                            <?php 
                                            $i++;}
                                            } else{
                                                
                                            $result1 = "SELECT * FROM (SELECT w.*, x.`lname`, z.`dept_name` FROM `hr_assignment_promotion_archive_new` w, `hr_location` x, `hr_department` z, `hr_employee_service_register` y WHERE z.`id` = w.`department` AND x.`id` = w.`location` AND y.`addnl_lst_wrking_dt`='0000-00-00' AND w.`row_id` = y.`id`) t1 INNER JOIN (SELECT `row_id`, MAX(`id`) AS MAXDATE FROM `hr_assignment_promotion_archive_new` WHERE `status`='1' AND (`status_action` <> '6' OR `status_action` <> '') GROUP BY `row_id`) t2 ON t1.`row_id` = t2.`row_id` AND t1.`id` = t2.MAXDATE";
                                              
                                            $result = mysqli_query($con, $result1);
                                        
                        					$i=1;
                                            while($fetchp=mysqli_fetch_object($result))
                                            {
                                            
                            				    if($fetchp->status_action != 1 && $fetchp->status_action != 6 && $fetchp->status_action != '')
                                                {?>
                                                    <tr class="text-danger"> 
                            				    <?php 
                                                }
                                                else{?>
                            				        <tr>
                            				    <?php } ?>	

                                                <td><?php echo $i; ?></td> 
                                                <td>
                            						<?php 
                            						if($fetchp->promo_new_emp_id == 0){
                                                        
                                                    $ftchqry = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetchp->employee_name'");
                            						}
                                                    else{
                            						$ftchqry = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `mstr_ref_id`='$fetchp->promo_new_emp_id'"); 
                            						}
                                                    $ftchres = mysqli_fetch_object($ftchqry);
                                                    echo $ftchres->fullname; ?>
    						                    </td>
                        						<td><?php echo $fetchp->designation; ?></td>
                                                <td><?php echo $fetchp->dept_name; ?></td>
                        						<td><?php echo $fetchp->lname; ?></td>
                                                <td><?php echo $fetchp->consolidated_or_not; ?></td>
                        						<td><?php echo $fetchp->pf; ?></td>
                        						<td><?php echo $fetchp->esi; ?></td>
                                                <td>&#8377; <?php echo $fetchp->inc_present_ctc; ?></td>
                                                <td>&#8377; <?php echo $fetchp->gross; ?></td>
                                                <td>&#8377; <?php echo $fetchp->tot_ded; ?></td>
                        						<td>&#8377; <?php echo $fetchp->net_sal; ?></td>
                                                <td><?php if($fetchp->stage_no=='0' && $fetchp->status_action=='0'){$status = 'Request Raised'; $color = 'Orange';} else { 
                                                       $status =  getstatus($con, 'hr_assignment_promotion_archive_history_details','pti_id', $fetchp->id ,'remarks','act_status'); 
                                                     }  
                                                     ?><font color="<?php //echo $color;?>"><?php echo $status;?></font></td>
                                                <td><?php if($fetchp->status_action == '0' || $fetchp->status_action == '2'){ echo payliststatuswith($con,$menuid,$fetchp->stage_no,$fetchp->status_action,'','','','',$fetchp->created_by);} else{echo statuswithother($con, 'hr_assignment_promotion_archive_history_details','pti_id', $fetchp->id, 'act_status' ,'created_by');}?></td>
                                                <td><?php echo date('d/m/Y', strtotime($fetchp->from_dt)); ?></td>
                                                <td><?php echo date('d/m/Y', strtotime($fetchp->created_on)); ?></td>
                                                <td nowrap>
                        						    <?php 
                                                    if($fetchp->status_action == '1' || $fetchp->status_action == '' || $fetchp->status_action == '6'){ 
                                                       ?>
                        							 <button onclick="window.location.href='increment_assign_fields.php?assignid=<?php if($fetchp->promo_new_emp_id == 0){echo $fetchp->employee_name;} else{echo $fetchp->promo_new_emp_id;} ?>&type=<?php if($fetchp->promo_new_emp_id == 0){echo 'old';} else{echo 'new';}?>'" class="btn btn-success btn-xs" class="">Assign</button>
                        							<?php } else{?>
                        							<button onClick="showMsg();" class="btn btn-danger btn-xs">Assigned</button>
                        							<?php } ?>
                        							<?php /*if($fetchp->inc_last_status_hr == 'Pending') { ?>
                        							 <button onclick="window.location.href='increment_assign_fields_edit.php?editid=<?php if($fetchp->old_or_new == 'old'){echo $fetchp->emp_name;} else if($fetchp->old_or_new =='new'){echo $fetchp->ref_id;} ?>&type=<?php if($fetchp->old_or_new == 'old'){echo "old";} else if($fetchp->old_or_new =='new'){echo "new";} ?>'" class="btn btn-warning btn-xs mb-1" data-toggle="tooltip" title="Edit Before Approval/Rejection!">Edit</button>
                        						    <?php } */?>
                        							<button onclick="window.location.href='increment_assign_fields_view.php?viewid=<?php if($fetchp->promo_new_emp_id == 0){echo $fetchp->employee_name;} else{echo $fetchp->promo_new_emp_id;} ?>&type=<?php if($fetchp->promo_new_emp_id == 0){echo 'old';} else{echo 'new';} ?>'" class="btn btn-primary btn-xs" data-toggle="tooltip" title="View Details" class="">View</button>
                        						</td>
                                            </tr>
                                            <?php 
                                            $i++; 
                                            }} ?>
                                        </tbody>
                                    </table>
                                </div>
                                <!-- /.table-responsive -->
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
                            <!-- /.panel-body -->
                        </div>
                        <!--panel panel-default-->
                   </div>                          
                   <!--col-lg-12 col-md-12 --> 
                </div>
            </section>     
        </div>

            <?php require_once('../new_footer.php'); ?>
        
        <script>
         $(document).ready(function () {
           //Pagination numbers
           $('#pro_id').DataTable({
             "pagingType": "simple_numbers"
           });
         });
      </script>
