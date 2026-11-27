<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('../conditionsformatrix.php'); ?>
<?php include('../functions.php'); ?>




<div class ="row" style="margin-top:10px;">
  <div class="col-lg-12">
    <div class="panel panel-default">
      <div class="panel-body" style="margin:10px;">
      <!-- uy -->
        <div class="panel tabbed-panel panel-info">
           
                                                    <?php 
											
			 //Checking for reporting person..........................................................
             $checkra = mysqli_query($con,"SELECT COUNT(*) AS ra FROM `hr_employee_service_register` WHERE `reporting_person`='$sessionid'");
             $checkrars = mysqli_fetch_object($checkra);
			
												?>
			
          
<!-- panel body starts--><div class="panel-body">

         <?php 
		                                           
//---------------------------------------------------------HR Part of Approval Starts Here.
         $superadmin = array("42");
if(in_array($_SESSION['ERP_SESS_ID'], $superadmin)){?>
                                                    
                                                    
   <!-- panel Navigation--><ul class="nav nav-tabs" style="margin:10px;">
							
 <!--------------------------------Section for panel navigation---------------------------------->

                                     <li class="active"><a href="#pendinghr" data-toggle="tab"><b>Pending</b></a>
                                     </li>

                                    <!-- <li><a href="#completedhr" data-toggle="tab"><b>Completed</b></a>
                                     </li>
                                    -->
                           </ul>
	 
                                                    

<!-- Tab content --><div class="tab-content" style="margin:10px;">
                                    
<!---------------------------------------------------Start of Pending Table of HR Approval-------------------------------------------------------------->
                        
<!-- Pending Table Panel start--><div class="tab-pane fade in active" id="pendinghr">
<!-- Pending Table_responsive--><div class="table-responsive" style="margin-top:10px;">
                         

								 	<table class="table table-striped" id="hrpending">

								 		<thead> 

											<tr class="bg-org"> 

												<th>#</th>

												<th>Dept </th>

												<th>Employee Name</th>

												<th>Type(IN/OUT)</th>

												<th>Date</th>

												<th>IN/OUT Time</th>
												<th>Status</th>
												<th>Messages</th>

												<th>Applied Time</th> 
                                                
                                                
                                                
                                                <th>Actions</th> 
                                                
											</tr> 

										</thead> 

										 <tbody>

										 	

<?php 
			
      
			   	$hrpndngqry = mysqli_query($con,"SELECT x.*, y.dept_name, z.fullname, k.reporting_person FROM hr_attendance_mstr x, hr_department y, mstr_emp z, hr_employee_service_register k WHERE x.mstr_emp_id=z.id AND x.dept=y.id AND x.srvc_reg_id=k.id AND x.pdate > (SELECT IFNULL((SELECT LAST_DAY(CONCAT(`pyear`,'-',`pmonth`,'-','01')) as date FROM `hr_attendance_monthly_details` WHERE hr_attendance_monthly_details.mstr_id = x.mstr_emp_id ORDER BY date DESC LIMIT 1 ),'2023-01-01') AS date) AND (SELECT hr_employee_service_register.reporting_person FROM hr_employee_service_register WHERE hr_employee_service_register.id = x.srvc_reg_id) IN ('$sessionid','1') AND ((x.in_status='2' AND x.in_app_status='0') OR (x.out_status='2' AND x.out_app_status='0' AND (x.in_app_status='1' OR x.in_app_status='2' OR x.in_app_status='3')))
UNION 
SELECT x.*, y.dept_name, z.fullname, k.reporting_person FROM hr_attendance_mstr x, hr_department y, mstr_emp z, hr_employee_service_register k WHERE x.mstr_emp_id=z.id AND x.dept=y.id AND x.srvc_reg_id=k.id AND x.pdate > (SELECT IFNULL((SELECT LAST_DAY(CONCAT(`pyear`,'-',`pmonth`,'-','01')) as date FROM `hr_attendance_monthly_details` WHERE hr_attendance_monthly_details.mstr_id = x.mstr_emp_id ORDER BY date DESC LIMIT 1 ),'2023-01-01') AS date) AND ((x.in_status='2' AND x.in_app_status='2') OR (x.out_status='2' AND x.out_app_status='2'))ORDER BY id DESC");
    
    	 //echo "SELECT x.*, y.dept_name, z.fullname, k.reporting_person FROM hr_attendance_mstr x, hr_department y, mstr_emp z, hr_employee_service_register k WHERE x.mstr_emp_id=z.id AND x.dept=y.id AND x.srvc_reg_id=k.id AND (k.reporting_person='$sessionid' AND ((x.in_status='2' AND x.in_app_status='0') OR (x.out_status='2' AND x.out_app_status='0' AND (x.in_app_status='1' OR x.in_app_status='2' OR x.in_app_status='3')))) UNION SELECT x.*, y.dept_name, z.fullname, k.reporting_person FROM hr_attendance_mstr x, hr_department y, mstr_emp z, hr_employee_service_register k WHERE x.mstr_emp_id=z.id AND x.dept=y.id AND x.dept=y.id AND x.srvc_reg_id=k.id AND ((x.in_status='2' AND x.in_app_status='2') OR (x.out_status='2' AND x.out_app_status='2')) ORDER BY id DESC";
					
		//echo mysqli_error($con);

						$k=1;

				    while($fetchpndngtab2=mysqli_fetch_object($hrpndngqry))

					    {
                       
                            ?>
                                             <tr class="bg-org"><td><?php echo $k;?></td>
                                                 <td><?php echo $fetchpndngtab2->dept_name; ?></td>

                                                 <td><?php echo $fetchpndngtab2->fullname; ?></td>


												
												<td><?php if($fetchpndngtab2->in_status == 2 && ($fetchpndngtab2->in_app_status=='0' OR $fetchpndngtab2->in_app_status=='2'))
                                                          {
                                                              echo 'IN'; 
                                                              $type = 'in';
                                
                                                          }
                                                           else if($fetchpndngtab2->out_status == 2 && ($fetchpndngtab2->out_app_status=='0' OR $fetchpndngtab2->out_app_status=='2'))
                                                           {
                                                               echo 'OUT';
                                                               $type = 'out';
                                                           }?></td> 
                                            
                                                <td><?php echo $fetchpndngtab2->pdate;  ?></td>
                                            
                                                 <td>
													  <?php if($type == 'in')
                                                          {
                                                              $manualin = $fetchpndngtab2->m_in_time;   
                                                               $manualin_time = date('h:i:s A',strtotime($manualin));
                                                               echo $manualin_time;
                                                          }
                                                           else if($type == 'out')
                                                           {
                                                               $manualout = $fetchpndngtab2->m_out_time;
                                                               $manualout_time = date('h:i:s A',strtotime($manualout));
                                                               echo $manualout_time;
                                                           }?>
													  </td>
												 <td><?php 
                                         $ftchranm = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetchpndngtab2->reporting_person'");
                                         $ftchranmrs = mysqli_fetch_object($ftchranm);
                         
                                 if($type == 'in'){
                                 if($fetchpndngtab2->in_app_status == '0')echo 'Pending at '.$ftchranmrs->fullname;
                                 else if($fetchpndngtab2->in_app_status == '2')echo 'Pending at Babita Singh';
                                 else if($fetchpndngtab2->in_app_status == '3')echo 'Approved';
                                 else if($fetchpndngtab2->in_app_status == '4')echo 'Rejected by '.$ftchranmrs->fullname;
                                 else if($fetchpndngtab2->in_app_status == '5')echo 'Rejected by Babita Singh';
                                 }
                                 else if($type == 'out'){
                                 if($fetchpndngtab2->out_app_status == '0')echo 'Pending at '.$ftchranmrs->fullname;
                                 else if($fetchpndngtab2->out_app_status == '2')echo 'Pending at Babita Singh';
                                 else if($fetchpndngtab2->out_app_status == '3')echo 'Approved';
                                 else if($fetchpndngtab2->out_app_status == '4')echo 'Rejected by '.$ftchranmrs->fullname;
                                 else if($fetchpndngtab2->out_app_status == '5')echo 'Rejected by Babita Singh';
                                 } ?>
								     </td>
												 <td><?php if($type == 'in')
														   {
															   
															   if($fetchpndngtab2->in_app_status == '0'){ echo $fetchpndngtab2->user_msgi; }
															   else if($fetchpndngtab2->in_app_status == '2' && $fetchpndngtab2->dept_appr_msgin != ''){ echo $fetchpndngtab2->dept_appr_msgin; }
															   else if($fetchpndngtab2->in_app_status == '3' && $fetchpndngtab2->hr_appr_msgin != ''){ echo $fetchpndngtab2->hr_appr_msgin; }
														}else if($type == 'out'){
														       if($fetchpndngtab2->out_app_status == '0'){ echo $fetchpndngtab2->user_msgo; }
															   else if($fetchpndngtab2->out_app_status == '2' && $fetchpndngtab2->dept_appr_msgout != ''){ echo $fetchpndngtab2->dept_appr_msgout; }
															   else if($fetchpndngtab2->out_app_status == '3' && $fetchpndngtab2->hr_appr_msgout != ''){ echo $fetchpndngtab2->hr_appr_msgout; }
														   }
													        
													 ?></td>
                                            <td >
                                             <?php if($type == 'in'){
                                                      $entryin = $fetchpndngtab2->min_entry_time;
                                                      $entryin_time = date('h:i:s A',strtotime($entryin)); 
                                                      echo $entryin;
                                                      }
                                                   else if($type == 'out'){
                                                      $entryout = $fetchpndngtab2->mout_entry_time; 
                                                      $entryout_time = date('h:i:s A',strtotime($entryout));
                                                      echo $entryout;  
                                                }?>
                                           
                                   </td>
                                            
                                   <td>
                                       <a href="<?php echo SITE_URL; ?>/basic/hr/view_att_aprvl.php?pg_id=papp&tab_id=pndng&row_id=<?php echo $fetchpndngtab2->mstr_emp_id;?>&dept=<?php echo $fetchpndngtab2->dept;?>&type=<?php echo $type;?>&dates=<?php echo $fetchpndngtab2->pdate; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>
                                       <!--<button onclick="window.location.href='<?php echo SITE_URL; ?>/basic/hr/view_att_aprvl.php?pg_id=papp&tab_id=pndng&row_id=<?php echo $fetchpndngtab2->mstr_emp_id;?>&dept=<?php echo $fetchpndngtab2->dept;?>&type=<?php echo $type;?>&dates=<?php echo $fetchpndngtab2->pdate; ?>'" class="btn btn-primary" data-toggle="tooltip" title="View Details">View</button>-->
                                  </td>
                                             </tr>
                                            
                                       
<?php $k++; } ?>

                                        </tbody>

                                    </table>
</div><!-- Ending of Pending Table_responsive -->
</div><!-- Ending of Pending Table Panel -->
                        
<!--------------------------------------- Starting of Complete table of HR Approval ---------------------------------------------------------------------->  
						
</div><!-- Tab Content Ends for HR-->
     <?php }
//------------------------------------------------------------ Enging of HR approval.
                                                    
       
        else if($checkrars->ra >0){?>                                           
                           


        <!-- panel Navigation--><ul class="nav nav-tabs" style="margin:10px;">
							
 <!--------------------------------Section for panel navigation---------------------------------->

                                     <li class="active"><a href="#pendingdept" data-toggle="tab"><b>Pending</b></a>
                                     </li>

                                    <!-- <li><a href="#completeddept" data-toggle="tab"><b>Completed</b></a>
                                     </li>-->
                                    
                                </ul>
	 
                                                    
<!---------------------------------------------------Start of Pending Table of Departmental Approval-------------------------------------------------------------->
                                                    
                                                    
<!-- Tab content --><div class="tab-content" style="margin:10px;">
            
                        
<!-- Pending Table Panel start--> <div class="tab-pane fade in active" id="pendingdept">
             
<!-- Pending Table_responsive--><div class="table-responsive" style="margin-top:10px;">
            
                         
					 	<table class="table table-striped" id="deptpending">
                            
										 	
        

								 		<thead> 

											<tr class="bg-org"> 
                                                
												<th>#</th>
                                                
                                                 
                                                
												<th>Employee Name</th>

												<th>Type(IN/OUT)</th>

												<th>Date</th>

												<th>IN/OUT Time</th>
												<th>Status</th>
												<th>Messages</th>

												<th>Applied Time</th>

												<th>Actions</th> 
                                            
                                                
                                                
                                                


                                                
											</tr> 

										</thead> 

										 <tbody>


<?php 
			
        
        
			   	$pndngquery = mysqli_query($con,"SELECT x.*, y.dept_name, z.fullname, k.reporting_person FROM hr_attendance_mstr x, hr_department y, mstr_emp z, hr_employee_service_register k WHERE x.mstr_emp_id=z.id AND x.dept=y.id AND x.srvc_reg_id=k.id AND x.pdate > (SELECT IFNULL((SELECT LAST_DAY(CONCAT(`pyear`,'-',`pmonth`,'-','01')) as date FROM `hr_attendance_monthly_details` WHERE hr_attendance_monthly_details.mstr_id = x.mstr_emp_id ORDER BY date DESC LIMIT 1 ),'2023-01-01') AS date) AND (SELECT hr_employee_service_register.reporting_person FROM hr_employee_service_register WHERE hr_employee_service_register.id = x.srvc_reg_id) = '$sessionid' AND ((x.in_status='2' AND x.in_app_status='0') OR (x.out_status='2' AND x.out_app_status='0' AND (x.in_app_status='1' OR x.in_app_status='2' OR x.in_app_status='3'))) ORDER BY x.id DESC");
                  //echo "SELECT x.*, y.fullname, z.reporting_person FROM hr_attendance_mstr x, mstr_emp y, hr_employee_service_register z WHERE x.mstr_emp_id=y.id AND x.srvc_reg_id=z.id AND z.reporting_person='$sessionid' AND x.pdate >= '$ldt' AND ((x.in_status='2' AND x.in_app_status='0') OR ((x.out_status='2' AND x.out_app_status='0') AND (x.in_app_status='1' OR x.in_app_status='3' OR x.in_app_status='2'))) ORDER BY x.id DESC";
					$total_results = mysqli_num_rows($pndngquery);

		

						$i=1;

				    while($fetchpndngtab=mysqli_fetch_object($pndngquery))

					    {
                       
                            ?>
                            <tr class="bg-org"><td><?php echo $i;?></td> 

												<td><?php echo $fetchpndngtab->fullname; ?></td>

												<td><?php if($fetchpndngtab->in_app_status == 0)
                                                          {
                                                              echo 'IN';   
                                                              $type='in';
                                                          }
                                                           else if($fetchpndngtab->out_app_status == 0)
                                                           {
                                                               echo 'OUT';
                                                               $type='out';
                                                           }?></td> 
                                            
                                                <td><?php echo $fetchpndngtab->pdate;  ?></td>
                                            
                                                 <td>
													 
													 
													
                                                     <?php if($fetchpndngtab->in_app_status == 0)
                                                          {
                                                              $dmanualin = $fetchpndngtab->m_in_time;
                                                              $dmanualin_time = date('h:i:s A',strtotime($dmanualin));
                                                               
                                                               echo $dmanualin_time;
                                                               
                                                               
                                                          }
                                                           else if($fetchpndngtab->out_app_status == 0)
                                                           {
                                                               $dmanualout=$fetchpndngtab->m_out_time;
                                                               $dmanualout_time = date('h:i:s A',strtotime($dmanualout));
                                                               echo $dmanualout_time;
                                                               
                                                           }?>
                                                     
                                                    
													 
													 </td>
												 <td><?php 
                                         $ftchranmdept = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetchpndngtab->reporting_person'");
                                         $ftchranmdeptrs = mysqli_fetch_object($ftchranmdept);
                         
                                 if($type == 'in'){
                                 if($fetchpndngtab->in_app_status == '0')echo 'Pending at '.$ftchranmdeptrs->fullname;
                                 else if($fetchpndngtab->in_app_status == '2')echo 'Pending at Babita Singh';
                                 else if($fetchpndngtab->in_app_status == '3')echo 'Approved';
                                 else if($fetchpndngtab->in_app_status == '4')echo 'Rejected by '.$ftchranmdeptrs->fullname;
                                 else if($fetchpndngtab->in_app_status == '5')echo 'Rejected by Babita Singh';
                                 }
                                 else if($type == 'out'){
                                 if($fetchpndngtab->out_app_status == '0')echo 'Pending at '.$ftchranmdeptrs->fullname;
                                 else if($fetchpndngtab->out_app_status == '2')echo 'Pending at Babita Singh';
                                 else if($fetchpndngtab->out_app_status == '3')echo 'Approved';
                                 else if($fetchpndngtab->out_app_status == '4')echo 'Rejected by '.$ftchranmdeptrs->fullname;
                                 else if($fetchpndngtab->out_app_status == '5')echo 'Rejected by Babita Singh';
                                 } ?>
								     </td>
												 <td><?php if($type == 'in')
														   {
															   if($fetchpndngtab->in_app_status == '0'){ echo $fetchpndngtab->user_msgi; }
															   else if($fetchpndngtab->in_app_status == '2' && $fetchpndngtab->dept_appr_msgin != ''){ echo $fetchpndngtab->dept_appr_msgin; }
															   else if($fetchpndngtab->in_app_status == '3' && $fetchpndngtab->hr_appr_msgin != ''){ echo $fetchpndngtab->hr_appr_msgin; }
													       }
														else if($type == 'out'){
														       if($fetchpndngtab->out_app_status == '0'){ echo $fetchpndngtab->user_msgo; }
															   else if($fetchpndngtab->out_app_status == '2' && $fetchpndngtab->dept_appr_msgout != ''){ echo $fetchpndngtab->dept_appr_msgout; }
															   else if($fetchpndngtab->out_app_status == '3' && $fetchpndngtab->hr_appr_msgout != ''){ echo $fetchpndngtab->hr_appr_msgout; }
														   }
													        
													 ?></td>
                                                 
                                            <td> 
                                            <?php if($fetchpndngtab->in_app_status == 0)
                                                    {
                                                       $dentryin = $fetchpndngtab->min_entry_time; 
                                                       $dentryin_time = date('h:i:s', strtotime($dentryin));
                                                       echo $dentryin;        
                                                    }
                                                  else if($fetchpndngtab->out_app_status == 0)
                                                    {   
                                                       $dentryout = $fetchpndngtab->mout_entry_time;  
                                                       $dentryout_time = date('h:i:s', strtotime($dentryout));
                                                       echo $dentryout;      
                                                    }?>
                                        </td> 
                                        <td>
                                              <a href="<?php echo SITE_URL; ?>/basic/hr/view_att_aprvl.php?pg_id=papp&tab_id=pndng&row_id=<?php echo $fetchpndngtab->mstr_emp_id;?>&dept=<?php echo $fetchpndngtab->dept;?>&type=<?php echo $type;?>&dates=<?php echo $fetchpndngtab->pdate; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>
                                           <!-- <button onclick="window.location.href='<?php echo SITE_URL; ?>/basic/hr/view_att_aprvl.php?pg_id=papp&tab_id=pndng&row_id=<?php echo $fetchpndngtab->mstr_emp_id;?>&dept=<?php echo $fetchpndngtab->dept;?>&type=<?php echo $type;?>&dates=<?php echo $fetchpndngtab->pdate; ?>'" class="btn btn-primary" data-toggle="tooltip" title="View Details">View</button>-->
                                        </td>
                                                 </tr>
                                            
                                             
                  
	                                   
<?php $i++; } ?>

<?php /* Error Message For Record Not Found.

  if(isset($Error_message2))

    {

  echo "<tr align='center'> $Error_message2 </tr>";

    }
*/
	?>

                                        </tbody>

                                    </table>
</div><!-- Ending of Pending Table_responsive -->
</div><!-- Ending of Pending Table Panel -->
                        
                        
                        
                        
                        
                        
<!--------------------------------------- Starting of Complete table of Departmental Approval ---------------------------------------------------------------------->  
						

                                    
</div><!-- Tab Content Ends-->
								<?php }
//---------------------------------------------------------Department Part of Approval Ends Here.
                                                  ?>

</div><!-- panel body ends-->

              </div>
<!-- uy -->
<!-- /.table-responsive -->
      </div>
    <!-- panel body ends-->
           </div>
      </div>
  </div>
<!-- /row ends here -->


<script>
<?php
  if($sql_updateap){
  ?>
  $(document).ready(function(){
 // setTimeout(function(){ swal("Good job!", "Followup Successfully Done!", "success"); }, 2000);
        //setTimeout(2000); 
//swal("LEAVE!", "Approved!", "success");
 swal("LEAVE!", "Apply Successfully Updated!", "success").then(function() {
    window.location = "leave_apply_list.php";
});

});
<?php } ?>
</script>
<script>
  $(document).ready(function(){
    //Pagination numbers
    $('#deptpending').DataTable({
        
    
    });
    $('#deptcompleted').DataTable({
    
    });
    $('#hrpending').DataTable({
    
    });
    $('#hrcompleted').DataTable({
    
    });
  });
</script>
