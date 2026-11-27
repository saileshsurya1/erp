<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('../conditionsformatrix.php'); ?>
<?php include('../functions.php'); ?>



<!-- Custom CSS -->
<link href="../css/startmin.css" rel="stylesheet">
<script>
  $(document).ready(function(){
    //Pagination numbers
    $('#assttbl').DataTable({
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
                      <table class="table table-striped" id="assttbl">
                                        <thead> 
                                           <tr> 

												<th>#</th>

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
								
                                 
	 
                                   $pendingtabquery = mysqli_query($con,"SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_assetfinance_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE (x.name_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.loc_id=l.id AND hr_appr = '3' AND f_appr ='0') OR (x.name_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.loc_id=l.id AND tl_appr='0' AND x.dept_id ='$dept') ORDER BY x.id DESC");
        
        
                                          }
//------------------------------------------Condition for HR Pending              				 

                  
                    
                             else if ($result[2] == 11) 
                                        {
                                  
                                    $pendingtabquery = mysqli_query($con,"SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_assetfinance_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE (x.name_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.loc_id=l.id AND sa_appr = '2' AND hr_appr ='0') OR (x.name_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.loc_id=l.id AND tl_appr='0' AND x.dept_id ='$dept') ORDER BY x.id DESC");
   
                                    
                                        }
//------------------------------------------Condition for Super Admin's Pending
                                                                                 

                             else if (in_array($_SESSION['ERP_SESS_ID'], $supadm))
                                           {
								        $pendingtabquery = mysqli_query($con,"SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_assetfinance_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE x.name_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.loc_id=l.id AND tl_appr = '1' AND sa_appr ='0' ORDER BY x.id DESC");

        //echo "hi";
                                          }
//------------------------------------------Condition for TL.
                                       // $tlsID = array("2","16","18","19","24","53","82","89","174","175","74","312","427","345"); // Setting Up the user id's for Team Leads.
                             else if ($result[3] == 1) 
                           
                                {
                                            $pendingtabquery = mysqli_query($con , "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_assetfinance_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE  x.dept_id = '$dept' AND x.name_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.loc_id=l.id AND  tl_appr='0' ORDER BY x.id DESC");


                                }
                                          
                                            $i=1;
				    while($fetchpendingtab=mysqli_fetch_object($pendingtabquery))

					    {

				?>
                          
	                                    <tr> 

												<td><?php echo $i;?></td> 

												<td><?php echo $fetchpendingtab->fullname;  ?></td>

												<td><?php echo $fetchpendingtab->doj;  ?></td> 
                                            
                                                <td><?php echo $fetchpendingtab->organisation;  ?></td>
                                            
                                                 <td><?php echo $fetchpendingtab->dept_name;  ?></td>
                                            
                                                 <td><?php echo $fetchpendingtab->lname;  ?></td> 
                                            
                                                 <td>&#8377; <?php echo $fetchpendingtab->salary;  ?></td> 

												<td>&#8377; <?php echo $fetchpendingtab->afl_amount;  ?></td>
                                                <td><?php 
						
					$reqid_pen= $fetchpendingtab->af_req_id;
					$reqidexistpen = mysqli_query($con, "SELECT af_req_id FROM hr_assetfinance_cheque_details WHERE af_req_id = '$reqid_pen' ");
					if(mysqli_num_rows($reqidexistpen)>0)
					{
					
                      $afapprovedamountqrypen = mysqli_query($con , "SELECT appr_amount  FROM `hr_assetfinance_cheque_details`  WHERE af_req_id = '$reqid_pen'");

                           $appamountfetchpen=mysqli_fetch_object($afapprovedamountqrypen);
                           ?>
                              <?php if($appamountfetchpen->appr_amount){echo '&#8377;' . $appamountfetchpen->appr_amount;}else{echo '&#8377;' .'0';}}else{echo '&#8377;' .'0';} ?></td>
												<td><?php if( $fetchpendingtab->tl_appr == '0' && $fetchpendingtab->status== '1') { echo 'Pending';}
                                                if( $fetchpendingtab->tl_appr == '1' && $fetchpendingtab->sa_appr == '0' && $fetchpendingtab->hr_appr == '0' && $fetchpendingtab->f_appr == '0') { echo 'Passed';}
                                                if( $fetchpendingtab->sa_appr == '2' && $fetchpendingtab->hr_appr == '0' && $fetchpendingtab->f_appr == '0' ) { echo 'Approved by SA';}
                                                if( $fetchpendingtab->hr_appr == '3' && $fetchpendingtab->f_appr == '0') { echo 'Approved by HR';}
                                                if( $fetchpendingtab->f_appr == '4' && $fetchpendingtab->status == '1') { echo 'Released';}
                                                if( $fetchpendingtab->tl_appr == '5') { echo 'Rejected by TL';}
                                                if( $fetchpendingtab->sa_appr == '5') { echo 'Rejected by SA';}
                                                if( $fetchpendingtab->hr_appr == '5') { echo 'Rejected by HR';}
                                                if( $fetchpendingtab->f_appr == '5') { echo 'Rejected by Finance';}?></td>

												

												

												<td><a href="<?php echo SITE_URL; ?>/basic/approvals/hr/viewassetfinancedetails.php?id=<?php echo $fetchpendingtab->af_req_id; ?> & page_id=pending"  style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                    
												   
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