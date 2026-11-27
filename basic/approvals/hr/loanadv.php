<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('../conditionsformatrix.php'); ?>
<?php include('../functions.php'); ?>



<!-- Custom CSS -->
<link href="../css/startmin.css" rel="stylesheet">
<script>
  $(document).ready(function(){
    //Pagination numbers
    $('#proid2').DataTable({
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
                      <table class="table table-striped" id="proid2">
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
								
                                 
	 
                                    $result = mysqli_query($con,"SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE (x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND x.location_id=l.id AND hr_app = '3' AND f_app ='0') OR (x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND x.location_id=l.id AND tl_app='0' AND x.department_id ='$dept') ORDER BY x.id DESC");
        
                                          }
//------------------------------------------Condition for HR Pending              				 

                  
                    
                             else if ($result[2] == 11) 
                                        {
                                  
                                    $result = mysqli_query($con,"SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE (x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND x.location_id=l.id AND sa_app = '2' AND hr_app ='0') OR (x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND x.location_id=l.id AND tl_app='0' AND x.department_id ='$dept') ORDER BY x.id DESC");
   
                                    
                                        }
//------------------------------------------Condition for Super Admin's Pending
                                                                                 

                             else if (in_array($_SESSION['ERP_SESS_ID'], $supadm))
                                           {
								        $result = mysqli_query($con,"SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND x.location_id=l.id AND tl_app = '1' AND sa_app ='0' ORDER BY x.id DESC");

        //echo "hi";
                                          }
//------------------------------------------Condition for TL.
                                       // $tlsID = array("2","16","18","19","24","53","82","89","174","175","74","312","427","345"); // Setting Up the user id's for Team Leads.
                             else if ($result[3] == 1) 
                           
                                {
                                            $result = mysqli_query($con , "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE  x.department_id = '$dept' AND x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND x.location_id=l.id AND  tl_app='0' ORDER BY x.id DESC");
//Line for Department Head Condition.
							   /*$dept=$deptfetch4->dept_head;
								 $result = mysqli_query($con , "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE  x.dept_head = '$dept' AND x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND x.location_id=l.id AND  tl_app='0' ORDER BY x.id DESC");
								 */

                                }
                                           
                                           // echo "SELECT x.*,y.dated,y.bill_type,y.client_name,z.amount AS d_amt,x.amount FROM coll_collection_deduction x,prj_billprint y,coll_collection c,coll_cllt_deduction z WHERE x.bill_id=y.id AND x.deduct_id = z.id AND z.unique_id=c.unique_id AND c.bill_id=y.id AND x.approve_status=0";exit;

                                            $i = 1;
                                            while($fetch = mysqli_fetch_object($result)){?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo $fetch->fullname; ?></td>
                                                    <td><?php echo $fetch->doj; ?></td>
                                                    <td><?php echo $fetch->organisation; ?></td>
                                                    <td><?php echo $fetch->dept_name; ?></td>
                                                    <td><?php echo $fetch->lname; ?></td>
                                                    <td>&#8377; <?php echo $fetch->salary;  ?></td>
                                                    <td>&#8377; <?php echo $fetch->l_amount;  ?></td>
                                                    <td></td>
                                                    <td><?php if( $fetch->tl_app == '0' && $fetch->status== '1') { echo 'Pending';}
                                                if( $fetch->tl_app == '1' && $fetch->sa_app == '0' && $fetch->hr_app == '0' && $fetch->f_app == '0') { echo 'Passed';}
                                                if( $fetch->sa_app == '2' && $fetch->hr_app== '0' && $fetch->f_app == '0' ) { echo 'Approved by SA';}
                                                if( $fetch->hr_app == '3' && $fetch->f_app== '0') { echo 'Approved by HR';}
                                                if( $fetch->f_app == '4' && $fetch->status== '1') { echo 'Released';}
                                                if( $fetch->tl_app == '5') { echo 'Rejected by TL';}
                                                if( $fetch->sa_app == '5') { echo 'Rejected by SA';}
                                                if( $fetch->hr_app == '5') { echo 'Rejected by HR';}
                                                if( $fetch->f_app == '5') { echo 'Rejected by Finance';}?></td>

												<td><a href="<?php echo SITE_URL; ?>/basic/approvals/hr/viewadvanceloan.php?id=<?php echo $fetch->req_id; ?> & page_id=pending"  style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                    
												   
												</td>
                                                </tr>
                                          <?php  
                                      $i++;}
                                          ?>
                                      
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