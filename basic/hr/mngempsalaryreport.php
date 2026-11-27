<?php require_once('../auth.php'); ?>



<?php require_once('../config.php'); ?>





<!DOCTYPE html>



<html>



<head>



	<meta charset="utf-8">



        <meta http-equiv="X-UA-Compatible" content="IE=edge">



        <meta name="viewport" content="width=device-width, initial-scale=1">



        <title>Manage Employee Salary Report: Suryam Group</title>



        <!-- Bootstrap Core CSS -->



        <link href="../css/bootstrap.min.css" rel="stylesheet">



        <!-- MetisMenu CSS -->



        <link href="../css/metisMenu.min.css" rel="stylesheet">



        <!-- Timeline CSS -->



        <link href="../css/timeline.css" rel="stylesheet">



        <!-- Custom CSS -->



        <link href="../css/startmin.css" rel="stylesheet">



        <!-- Morris Charts CSS -->



        <link href="../css/morris.css" rel="stylesheet">



        <!-- Custom Fonts -->



        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">		



		 <!-- jQuery -->



        <script src="../js/jquery.min.js"></script>



        <!-- Bootstrap Core JavaScript -->



        <script src="../js/bootstrap.min.js"></script>

	<link rel="shortcut icon" href="../images/favicon.png" />

		

<!-- Data tables start-->

		<!-- jQuery Data Table CDN -->





        <!-- DataTables Responsive CSS -->

        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">



		<!--  Data tables end// -->

   

<!--Clock-->



<script src="../js/clock.js" type="text/javascript"></script>

<script>



$(document).ready(function() { 



  startclock ();



})



</script>

<!--//Clock-->

<style>table td, table th{ white-space: nowrap; }</style>

</head>



<body>



	<div id="wrapper">



   	<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">



			   <?php require_once('../header.php'); // include Header Portion ?>



			   <?php require_once('../menu.php'); // include Menu Portion ?>



            </nav>

 <!--Page Wrapper start--><div id="page-wrapper">



 <!--Whole Panel row--><div class="row">



<!--Panel Heading--><div class="col-lg-12">

                        <h4 class="page-header">Employee Salary Report</h4> 



</div>                    







 <div class="col-lg-12">



<!--Panel Default start--><div class="panel panel-default">



<div class="panel-heading">



<div class="row">

<div class="col-lg-12">



<span><button onClick='javascript:location.href="mngempsalsheet.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Raise </button>

</span>

	

</div>		

</div>





</div>



							<!-- panel heading ends-->





<!-- panel body starts--><div class="panel-body">

<?php if(isset($_GET['msg'])) { echo "<i style=color:#33D15B;>Employee Salary Report is Raised Sucessfully</i>"; } ?>



<!-- panel Navigation--><ul class="nav nav-tabs" style="margin:10px;">

							



                                    <li class="<?php if($_GET['tab']=='pending'){ echo '';} else { echo 'active';}?>"><a href="#all" data-toggle="tab"><b>All</b></a>

                                    </li>

                                    

<!--Condition for Employee Pending-->

	 

                        <li class="<?php if($_GET['tab']=='pending'){ echo 'active';} ?>"><a href="#pendings" data-toggle="tab"><b>Pendings</b></a>

                                    </li>

                                    

                                </ul>	         



<!-- Tab content --><div class="tab-content" style="margin:10px;">

                                    

<!--------------------------------------------------- All tabs table start----------------------------------------------------------------->





<!-- All data table panel start--><div class="tab-pane fade <?php if($_GET['tab']=='pending'){ echo '';} else { echo 'in active';}?>" id="all">

<!-- All data table_responsive--><div class="table-responsive" style="margin-top:10px;">								



		<table class="table table-striped" id="all_request_table">



								 		<thead> 



											<tr> 



												<th>#</th>

                                                <th>Date</th>



												<th>Year</th>



												<th>Month</th>



												<th>Organisation</th>



												<th>Location</th>

                                                <th>Department</th>

												<th>No. of Employee</th>



												<th>Gross Salary</th> 

                                                

                                                <th>EPF</th> 

                                                <th>ESI</th>

                                                

                                                <th>Deduction</th> 

                                                <th>Net</th>

                                                <th>Status</th>

                                                <th>Operations</th> 



											</tr> 



										</thead> 



										 <tbody>



										 	



<?php 



//----------------------------------------------------Code for Search Bar.-------------------------------------------------------

//Code for Search Bar.	

     

          

        $allquery = mysqli_query($con,"SELECT * FROM `hr_employee_salary_processing` ORDER BY `id` DESC");

                                                               

           

           

                 

                        

                 

				 

//Search Query Starts Ends       

                                         

 

					$total_results = mysqli_num_rows($allquery);



		



					if($total_results == 0) // Set For Record Not Found 



						{



							$Error_message1="NO RECORDS FOUND.";



						}



						$i=1;



				    while($allfetch=mysqli_fetch_object($allquery))



					    {



				?>

	                                    <tr> 



												<td><?php echo $i; ?></td>

                                            

                                                <td><?php echo date('d/m/Y', strtotime($allfetch->created_on));  ?></td>



												<td><?php $month = explode("-",$allfetch->month);echo $month[0];  ?></td>



												<td><?php echo date('F', mktime(0, 0, 0, $month[1], 10));  ?></td> 

                                            

                                                <td><?php

                                    $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$allfetch->org_nm'");

                                       $ftporg= mysqli_fetch_object($orgp);                                      

                                       echo $ftporg->organisation; 

                                     ?></td>

                                            

                                                 <td><?php $locp= mysqli_query($con, "SELECT `lname` FROM `hr_location` WHERE `id`='$allfetch->loc_id'");

                                       $ftploc= mysqli_fetch_object($locp);                                      

                                       echo $ftploc->lname; 

                                    ?></td>

                                    <td><?php $deptp= mysqli_query($con, "SELECT `dept_name` FROM `hr_department` WHERE `id`='$allfetch->dept_id'");

                                       $ftpdept= mysqli_fetch_object($deptp);                                      

                                       echo $ftpdept->dept_name; 

                                    ?></td>

                                            

                                                 <td><?php $allquery1 = mysqli_query($con,"SELECT COUNT(*) as numemp FROM `hr_employee_salary_report` WHERE `unique_id`='$allfetch->id'");

                                                 $allfetch1=mysqli_fetch_object($allquery1);

                                                 echo $allfetch1->numemp;  ?></td> 

                                            

                                                 <td>&#8377;<?php echo $allfetch->total_gross;  ?></td> 



												<td>&#8377; <?php echo $allfetch->total_epf;  ?></td>

                                            <td>&#8377; <?php 

                                                     echo $allfetch->total_esi_emye + $allfetch->total_esi_empr;

                                                 

                                                ?></td>

                                                <td>&#8377; <?php $ftchamt = mysqli_query($con,"SELECT SUM(`meta_value`) FROM `hr_employee_total_deduction` WHERE req_id='$allfetch->id'");                                             

                                             $ftchamtrs = mysqli_fetch_object($ftchamt);                                                 

                                                     $deduct_amount = $ftchamtrs->meta_value;

                                                echo $deduct_amount + $allfetch->total_s_adv + $allfetch->total_l_adv + $allfetch->total_ast_fin;

                                                ?></td>

                                                <td>&#8377; <?php echo $allfetch->total_net;  ?></td>

												<td><?php 

                                                

                                                if( $allfetch->f_appr == '0' && $allfetch->status == '1') { echo 'Pending';}

                                                else if( $allfetch->status == '0') { echo 'Rejected';}

                                                else if( $allfetch->f_appr == '1' && $allfetch->status == '1') { echo 'Passed';}

                                                else if( $allfetch->f_appr == '2' && $allfetch->status == '1') { echo 'Approved by HR';}

                                                else if( $allfetch->f_appr == '3' && $allfetch->status == '1') { echo 'Released';}

                                                

                                                    ?></td>

												<td><a href="viewempsalarynt.php?id=<?php echo $allfetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>

												</td>                       

										</tr> 



<?php $i++; } ?>						 

</tbody>

</table>

</div><!-- All data table_responsive ends-->

</div><!-- All data table panel end-->

								 



                        

<!--------------------------------------- Starting of pending table panel ---------------------------------------------------------------------->  

						

<!--Pending Request Table Panel start--><div class="tab-pane fade <?php if($_GET['tab']=='pending'){ echo 'in active';}?>" id="pendings">

<!--Pending Request Table Panel_responsive start--><div class="table-responsive" style="margin-top:10px;">

                              

								 	<table class="table table-striped" id="pending_request_table">



								 		<thead> 



											<tr> 



                                                <th>#</th>

                                                <th>Date</th>



                                                <th>Year</th>



                                                <th>Month</th>



                                                <th>Organisation</th>



                                                <th>Location</th>

                                                <th>Department</th>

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

         else if (in_array($_SESSION['ERP_SESS_ID'], array('1','42','12')))  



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

                                    <td><?php $deptp= mysqli_query($con, "SELECT `dept_name` FROM `hr_department` WHERE `id`='$penfetch->dept_id'");

                                       $ftpdept= mysqli_fetch_object($deptp);                                      

                                       echo $ftpdept->dept_name; 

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

                                                

                                                <td><a href="viewempsalary.php?id=<?php echo $penfetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>

                                                </td>  

										</tr> 



<?php $i++; } ?>



                                        </tbody>



                                    </table>

</div><!-- Ending of My Request Table_responsive -->

</div><!-- Ending of Pending Request Table Panel -->

</div><!-- Tab Content Ends-->

</div><!-- panel body ends-->

</div><!--Panel Default Ends-->	

</div><!--Panel Row-->

</div><!--Whole Panel row-->

</div><!--Page WWraper Ends-->

<!-- /#page-wrapper -->

         <?php require_once('../footer.php'); ?>

</div>

<!-- /#wrapper -->         

	<!-- DataTables JavaScript -->

        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

        <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
         <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>       
         <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>	

<!-- All Request Tables - call -->

        <script>

            $(document).ready(function() {				

                $('#all_request_table').DataTable({                  
                  dom: 'lBfrtip',                  
                  buttons: [                    
                     {extend: 'csv'},
                     {extend: 'excel'},                   
                     ]
               });				

				$('#pending_request_table').DataTable();

            })

        </script>

<!-- Metis Menu Plugin JavaScript -->

<script src="../js/metisMenu.min.js"></script>

<!-- Custom Theme JavaScript -->

<script src="../js/startmin.js"></script>

</body>

</html>