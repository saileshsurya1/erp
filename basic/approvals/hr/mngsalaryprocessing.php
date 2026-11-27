<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>

<!-- 
            ::Page Nomenclature::

            # Module Name: HR
            # Page Name: mngsalaryprocessing.php
            # About Page: This page is used for list view and management of monthly attendance processing details.
        
            # Creation By: Umesh Majhi
            # Creation Date: 2023-01-06 

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): mngsalaryprocessing.php
            # Database Tables: 
            hr_employee_salary_processing
-->





   

				<div class="row">

                    <div class="col-lg-12">

                        <h4 class="page-header">Manage Salary Processing</h4>

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

			   
                                               

                <!-- Body Starts Here -->

					<div class="col-lg-12">

                        <div class="panel panel-default">

                            <!-- /.panel-heading Ends -->
                            
                            
                                       

                            <div class="panel-body">
                                                                             
                                                          

                                                 <div class="table-responsive">

                                                     <table class="table table-striped" id="pending_request_table">

                                        <thead> 

                                            <tr> 

                                                <th>#</th>
                                                <th>Date</th>

                                                <th>Year</th>

                                                <th>Month</th>

                                                <th>Organisation</th>

                                                <th>Location</th>

                                                <th>No. of Employee</th>

                                                <th>Gross Salary</th> 
                                                
                                                <th>EPF</th> 
                                                <th>ESI</th>
                                                
                                                <th>Deduction</th> 
                                                <th>Net</th>
                                                
                                                <th>Operations</th> 

                                            </tr>  
                                            


                                        </thead> 

                                         <tbody>

<?php 



      

if (in_array($_SESSION['ERP_SESS_ID'], array('584')))  

        {



                                            $penresult = mysqli_query($con,"SELECT * FROM `hr_employee_salary_processing` WHERE `status` = '1' AND `f_appr` = '0'");
    
         } 
         else if (in_array($_SESSION['ERP_SESS_ID'], array('1','42')))  

        {



                                            $penresult = mysqli_query($con,"SELECT * FROM `hr_employee_salary_processing` WHERE `status` = '1' AND `f_appr` = '2'");
    
         } 

else if (in_array($_SESSION['ERP_SESS_ID'], array('24')))  

        {



                                            $penresult = mysqli_query($con,"SELECT * FROM `hr_employee_salary_processing` WHERE `status` = '1' AND `f_appr` = '1'");
    
         }   
                                        
                    
$i=1;
                    while($penfetch=mysqli_fetch_object($penresult))

                        {

                ?>
                                        <tr> 

                                                <td><?php echo $i;?></td>                                           
                                                
                                            
                                                <td><?php echo date('d/m/Y', strtotime($penfetch->created_on));  ?></td>

                                                <td><?php $month = explode("-",$penfetch->month);echo $month[0];  ?></td>

                                                <td><?php echo date('F', mktime(0, 0, 0, $month[1], 10));  ?></td> 
                                            
                                                <td><?php
                                    $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$penfetch->org_nm'");
                                       $ftporg= mysqli_fetch_object($orgp);                                      
                                       echo $ftporg->organisation; 
                                     ?></td>
                                            
                                                 <td><?php $locp= mysqli_query($con, "SELECT `lname` FROM `hr_location` WHERE `id`='$penfetch->loc_id'");
                                       $ftploc= mysqli_fetch_object($locp);                                      
                                       echo $ftploc->lname; 
                                    ?></td>
                                            
                                                 <td><?php $allquery1 = mysqli_query($con,"SELECT COUNT(*) as numemp FROM `hr_employee_salary_report` WHERE `unique_id`='$penfetch->id'");
                                                 $allfetch1=mysqli_fetch_object($allquery1);
                                                 echo $allfetch1->numemp;  ?></td> 
                                            
                                                 <td>&#8377;<?php echo $penfetch->total_gross;  ?></td> 

                                                <td>&#8377; <?php echo $penfetch->total_epf;  ?></td>
                                            <td>&#8377; <?php 
                                                     echo $penfetch->total_esi_emye + $penfetch->total_esi_empr;
                                                 
                                                ?></td>
                                                <td>&#8377; <?php $ftchamt = mysqli_query($con,"SELECT SUM(`meta_value`) FROM `hr_employee_total_deduction` WHERE req_id='$allfetch->id'");                                             
                                             $ftchamtrs = mysqli_fetch_object($ftchamt);                                                 
                                                     $deduct_amount = $ftchamtrs->meta_value;
                                                echo $deduct_amount + $penfetch->total_s_adv + $penfetch->total_l_adv + $penfetch->total_ast_fin;
                                                ?></td>
                                                <td>&#8377; <?php echo $penfetch->total_net;  ?></td>
                                                
                                                <td><a href="../hr/viewempsalary.php?id=<?php echo $penfetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                </td>  
                                        </tr> 

<?php $i++; } ?>

                                        </tbody>

                                    </table>

                                                    
                                               

                                        </div><!--Panel body-->
                               </div><!--end of panel default------>
                    </div><!--col-12-->
                
              
                    

       


    
