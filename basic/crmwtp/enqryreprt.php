<?php require_once('../auth.php'); ?>
<?php require_once('authSadmin.php'); // Set This Page For Only Super Admin Accessible ?>
<?php require_once('../config.php'); ?>
 

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Enquiry List Report : Suryam Group</title>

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

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="../images/favicon.png" />
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;"  >
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Enquiry List Report</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
                <span style="float:right; padding-right:10px;">
                                
                                <form method="post" class="form-inline" action="downld_reprt.php"> 
                                    
                                    <input type="submit" name="smtdown_treport" value="Download ALL" class="btn btn-warning btn-xs"> 
                                
                                </form> 
                                
                </span>  
				
			<form name="form" method="get" class="forms-sample">							
				<div class="col-lg-12">
                   
				   <div class="col-lg-4">	
					<div class="form-group">
                      <label for="empid">Employee Name</label><!-- Original Block -->
			<!--		 	<select name="empid" id="empid" class="form-control" required>
									<option selected value="">Select Employee</option>
											<?php
											/*	$eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
												$efq=mysqli_query($con,$eq); 

												while ($egq = mysqli_fetch_object($efq))
														{ 
													echo '<option value="'. $egq->id . '">' . $egq->fullname .'('.$egq->designation.')</option>';
														}											*/
											?>
						</select> -->	<!-- //Original Block END -->	<!-- Manipulate Block -->		
                        <select name="empid" id="empid" class="form-control" required>									
                            <option selected value="">Select Employee</option>
                             <option value="ALL">ALL</option> 																
                             <option value="272">Amit Baral(Designation)</option>											
                            <option value="273">Deepak Rajput(Designation)</option>
                             <option value="34">Sachala Mishra(Designation)</option>
                             <option value="35">Rita Behera(Designation)</option>
                             <option value="305">Titan Kumar Nayak(Designation)</option>
                              <option value="19">Anil Kumar Samantray(Designation)</option>
                               <!-- <option value="276">Surya Narayan Mohapatra(Designation)</option> -->
                                <option value="280">Dipti Ranjan Kar(Designation)</option>
                              <option value="295">Debidutta Mohanty(Designation)</option>
                               <option value="296">Manjit Pattanaik(Designation)</option>
                               <option value="33">Anuttama Satapathy(Designation)</option>
                               <option value="323">Ratnakar Mishra(Designation)</option>
                               <option value="70">Tanuja Kumari Sahu(Designation)</option>
                               <option value="337">Ankita Behera(Designation)</option>
                           	
                            					
                                     </select>
                                     <!-- //Manipulate Block END -->
                    </div>
					</div>
					
					
					<input type="submit" id="search" value="Get Details" class="btn btn-success btn-xs" style="margin-top:23px;">
												 
				</div>
			</form>	
<?php 
if(isset($_GET['empid'])) // Show only if `search` is made
{ ?>
   
				<div>
                                    <table class="table table-striped">
                                        <thead> 
											<tr style="color: white;background-color: darkred;"> 
												<th>Employee Name</th>
												<th>No. Of Enquiry</th>
												<th>No. Of Enquiry Pending</th>	
												<th>No. Of Enquiry Completed</th>
                                                <th>No. Of Enquiry Cancelled</th>	
											</tr> 
										</thead> 
										
                                        <tbody>
<?php  
$empid = $_GET['empid'];

if($empid== 'ALL'){

$EmployeeNameQry = mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1' and `id` IN ('272','273','34','35','305','19','280','295','296','323','70')");
while($EmployeeNameFtch = mysqli_fetch_object($EmployeeNameQry))
    {
        
$empid = $EmployeeNameFtch->id;


$EnqryGvnQry="SELECT count(*) as `nogivenenqry` FROM crmwtp_enquiry WHERE `createdby_id`=".$empid ;

$EnqryGivenQry = mysqli_query($con,$EnqryGvnQry);
$EnqryGivenFtch = mysqli_fetch_object($EnqryGivenQry); 



$EnqryPndngQry="SELECT count(*) as `nopendingenqry` FROM crmwtp_enquiry  where enqry_status IN (1,2,3,6)  AND `createdby_id`=".$empid;

$EnqryPendingQry = mysqli_query($con,$EnqryPndngQry);
$EnqryPendingFtch = mysqli_fetch_object($EnqryPendingQry); 



$EnqryCmpltQry="SELECT count(*) as `nocompltedenqry` FROM crmwtp_enquiry  where enqry_status=5 AND `createdby_id`=".$empid;

$EnqryCompletedQry = mysqli_query($con,$EnqryCmpltQry);
$EnqryCompletedFtch = mysqli_fetch_object($EnqryCompletedQry);

$EnqryCancelQry="SELECT count(*) as `nocanceldenqry` FROM crmwtp_enquiry  where enqry_status=4 AND `createdby_id`=".$empid;

$EnqryCancelledQry = mysqli_query($con,$EnqryCancelQry);
$EnqryCancelledFtch = mysqli_fetch_object($EnqryCancelledQry); 

?>



<tr> 
                                                <td><?php echo $EmployeeNameFtch->fullname; ?></td>
                                                <td><?php  if ( ! empty( $EnqryGivenFtch ) ) { echo $EnqryGivenFtch->nogivenenqry ; } ?></td> 
                                                <td><?php if ( ! empty( $EnqryPendingFtch ) ) { echo $EnqryPendingFtch->nopendingenqry; } ?></td>
                                                <td><?php if ( ! empty( $EnqryCompletedFtch ) ) { echo $EnqryCompletedFtch->nocompltedenqry; } ?></td>
                                                <td><?php if ( ! empty( $EnqryCancelledFtch ) ) { echo $EnqryCancelledFtch->nocanceldenqry; } ?></td>

                                        </tr> 


<?php } } else{
  $EmpnameQry="SELECT `fullname` FROM `mstr_emp` WHERE `id` =".$empid;  


  $EmployeeNameQry = mysqli_query($con,$EmpnameQry);
$EmployeeNameFtch = mysqli_fetch_object($EmployeeNameQry); 


$EnqryGvnQry="SELECT count(*) as `nogivenenqry` FROM crmwtp_enquiry WHERE `createdby_id`=".$empid ;

$EnqryGivenQry = mysqli_query($con,$EnqryGvnQry);
$EnqryGivenFtch = mysqli_fetch_object($EnqryGivenQry); 


$EnqryPndngQry="SELECT count(*) as `nopendingenqry` FROM crmwtp_enquiry  where enqry_status IN (1,2,3,6)  AND `createdby_id`=".$empid;

$EnqryPendingQry = mysqli_query($con,$EnqryPndngQry);
$EnqryPendingFtch = mysqli_fetch_object($EnqryPendingQry); 



$EnqryCmpltQry="SELECT count(*) as `nocompltedenqry` FROM crmwtp_enquiry  where enqry_status=5 AND `createdby_id`=".$empid;

$EnqryCompletedQry = mysqli_query($con,$EnqryCmpltQry);
$EnqryCompletedFtch = mysqli_fetch_object($EnqryCompletedQry); 

$EnqryCancelQry="SELECT count(*) as `nocanceldenqry` FROM crmwtp_enquiry  where enqry_status=4 AND `createdby_id`=".$empid;

$EnqryCancelledQry = mysqli_query($con,$EnqryCancelQry);
$EnqryCancelledFtch = mysqli_fetch_object($EnqryCancelledQry); 






?>				  
										
										<tr> 
												<td><?php echo $EmployeeNameFtch->fullname; ?></td>
												<td><?php  if ( ! empty( $EnqryGivenFtch ) ) { echo $EnqryGivenFtch->nogivenenqry ; } ?></td> 
												<td><?php if ( ! empty( $EnqryPendingFtch ) ) { echo $EnqryPendingFtch->nopendingenqry; } ?></td>
												<td><?php if ( ! empty( $EnqryCompletedFtch ) ) { echo $EnqryCompletedFtch->nocompltedenqry; } ?></td>
                                                <td><?php if ( ! empty( $EnqryCancelledFtch ) ) { echo $EnqryCancelledFtch->nocanceldenqry; } ?></td>

										</tr> 
										
<?php } }?>			
									
                                    </tbody>
                                    </table>
                </div>

                                <!-- /.table-responsive -->
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>