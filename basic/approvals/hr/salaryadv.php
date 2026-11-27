<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('../conditionsformatrix.php'); ?>
<?php include('../functions.php'); ?>



<!-- Custom CSS -->
<link href="../css/startmin.css" rel="stylesheet">
<script>
  $(document).ready(function(){
    //Pagination numbers
    $('#saltbl').DataTable({
    "pagingType": "simple_numbers"
    });
  });
</script>

<div class ="row" style="margin-top:10px;">
  <div class="col-lg-12">
    <div class="panel panel-default">
      <div class="panel-body">
      <!-- uy -->
        <div class="panel tabbed-panel panel-info" >
          
          
                            <div class="panel-body">
                                <div class="tab-content">

<div class="table-responsive" style="margin:10px;">
                      <table class="table table-striped" id="saltbl">
                                        <thead> 
                                           <tr> 

												<th>#</th>
                                                 <th>Req ID</th>
												<th>Name</th>

												<th>DOJ</th>

												<th>Organisation</th>

												<th>Department</th>

												<th>Location</th>

												<th>Salary</th> 
                                                
                                                <th>Requested Amount</th> 
                                               <th>Approved Amount</th> 
                                                
                                                <th>Status</th> 
                                                <th>Operations</th> 


											</tr> 
											
                                        </thead> 
                                          
                                        <tbody>
                                        
                                            <?php
                                            
				   
//------------------------------------------Condition for Finance Pending                                                                                    
                                               $dept=$result[2];
                  // $fID = array("8","216"); // -----------------------Setting Up the user id's for Finance.
                             if ($result[2] == 2 && $result[3] == 1)// Setting Up the user id's for Finance Head.
                                           {
								
                                 
	 
                                    $penresult = mysqli_query($con,"SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_earlysalary_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE (x.fullname_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.l_id=l.id AND hr_appr = '3' AND f_appr ='0') OR (x.fullname_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.l_id=l.id AND tl_appr='0' AND x.dept_id ='$dept') ORDER BY x.id DESC");
        
        
                                          }
//------------------------------------------Condition for HR Pending              				 

                  
                    
                             else if ($result[2] == 11) 
                                        {
                                  
                                    $penresult = mysqli_query($con,"SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_earlysalary_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE (x.fullname_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.l_id=l.id AND sa_appr = '2' AND hr_appr ='0') OR (x.fullname_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.l_id=l.id AND tl_appr='0' AND x.dept_id ='$dept') ORDER BY x.id DESC");
   
                                    
                                        }
//------------------------------------------Condition for Super Admin's Pending
                                                                                 

                             else if (in_array($_SESSION['ERP_SESS_ID'], $supadm))
                                           {
								        $penresult = mysqli_query($con,"SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_earlysalary_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE x.fullname_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.l_id=l.id AND tl_appr = '1' AND sa_appr ='0' ORDER BY x.id DESC");

        //echo "hi";
                                          }
//------------------------------------------Condition for TL.
                                       // $tlsID = array("2","16","18","19","24","53","82","89","174","175","74","312","427","345"); // Setting Up the user id's for Team Leads.
                             else if ($result[3] == 1) 
                           
                                {
                                            $penresult = mysqli_query($con , "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_earlysalary_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE  x.dept_id = '$dept' AND x.fullname_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.l_id=l.id AND  tl_appr='0' ORDER BY x.id DESC");


                                }
                                          
                                            $i=1;
				    while($penfetch=mysqli_fetch_object($penresult))

					    {

				?>
                          
              
	                                    <tr> 

												<td><?php echo $i;?></td>
                                                <td><?php echo $penfetch->early_sal_req_id;  ?></td>

												<td><?php echo $penfetch->fullname;  ?></td>

												<td><?php echo $penfetch->doj;  ?></td> 
                                            
                                                <td><?php echo $penfetch->organisation;  ?></td>
                                            
                                                 <td><?php echo $penfetch->dept_name;  ?></td>
                                            
                                                 <td><?php echo $penfetch->lname;  ?></td> 
                                            
                                                 <td>&#8377; <?php echo $penfetch->salary;  ?></td> 

												<td>&#8377; <?php echo $penfetch->esal_amount;  ?></td>
                                               <td>&#8377; <?php $ftchamt = mysqli_query($con,"SELECT esalapproved_amount FROM hr_earlysalary_emi_details WHERE early_sal_req_id='$penfetch->early_sal_req_id'");
                                             $ftchamtrw = mysqli_num_rows($ftchamt);
                                             $ftchamtrs = mysqli_fetch_object($ftchamt);
                                                 if($ftchamtrw>0){
                                                     echo $ftchamtrs->esalapproved_amount;
                                                 }
                                               else { echo '0';}
                                                ?></td>
<!-- TD FOR APPROVED AAMOUNT                    <td><?php /*
					$req_id3= $fetch->req_id;
					$reqidexist3 = mysqli_query($con, "SELECT req_id FROM hr_advanceloan_cheque_details WHERE req_id = '$req_id3' ");
					if(mysqli_num_rows($reqidexist3)>0)
					{
					
                      $approvedamountqry3 = mysqli_query($con , "SELECT approved_amount  FROM `hr_advanceloan_cheque_details`  WHERE req_id = '$req_id3'");

                           $appamountfetch3=mysqli_fetch_object($approvedamountqry3);
                           ?>
                              <?php if($appamountfetch3->approved_amount){echo $appamountfetch3->approved_amount;}else{echo'n/a';}}else{echo'n/a';} */ ?></td>-->
												<td><?php if( $penfetch->tl_appr == '0' && $penfetch->status == '1') { echo 'Pending';}
                                                if( $penfetch->tl_appr == '1' && $penfetch->sa_appr == '0' && $penfetch->hr_appr == '0' && $penfetch->f_appr == '0') { echo 'Passed';}
                                                if( $penfetch->sa_appr == '2' && $penfetch->hr_appr == '0' && $penfetch->f_appr == '0' ) { echo 'Approved by SA';}
                                                if( $penfetch->hr_appr == '3' && $penfetch->f_appr == '0') { echo 'Approved by HR';}
                                                if( $penfetch->f_appr == '4' && $penfetch->status == '1') { echo 'Released';}
                                                if( $penfetch->tl_appr == '5') { echo 'Rejected by TL';}
                                                if( $penfetch->sa_appr == '5') { echo 'Rejected by SA';}
                                                if( $penfetch->hr_appr == '5') { echo 'Rejected by HR';}
                                                if( $penfetch->f_appr == '5') { echo 'Rejected by Finance';}?></td>

												

												<td><a href="<?php echo SITE_URL; ?>/basic/approvals/hr/viewearlysalary.php?id=<?php echo $penfetch->early_sal_req_id; ?> & page_id=pending" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                    
												   
												</td>

										</tr> 

                                        

<?php $i++; } ?>
                                      
                                        </tbody>


                                    </table>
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
<!-- /row ends here -->