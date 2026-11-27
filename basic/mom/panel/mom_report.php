<?php require_once('../../auth.php'); ?>
<?php //require_once('../../authSadmin.php'); // Set This Page For Only Super Admin Accessible ?>
<?php require_once('../../config.php'); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>ERP Development Report : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
		 <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
		
		<!-- Used For Auto Typing Search -->
		<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />		
		<!-- // Used For Auto Typing Search-->
		
		<link rel="shortcut icon" href="../../images/favicon.png" />
		<!--Clock-->
		<script src="../../js/clock.js" type="text/javascript"></script>
<		!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script type="text/javascript">
				$(document).ready(function () {
					$('#empid').selectize({
						sortField: 'text'
						});
				});
				</script>	

    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
			   <?php require_once('../../header.php'); // include Header Portion ?>
               
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">MOM Report</h4>
                    </div>
                    <!-- /.col-lg-12 -->
					<?php $crmIDrpt = array("312","2","219","215","216");

					if (in_array($_SESSION['ERP_SESS_ID'], $crmIDrpt)){?> 
					<span style="float:right; padding-right:10px;">
								
								<form method="post" class="form-inline" action="mom_report_download.php"> 
									
									<input type="submit" name="modification_report" value="Download All" class="btn btn-warning btn-xs"> 
								
								</form> 
								
					</span>
					<?php } ?>
					
					
					
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
				 
				
			<form name="form" method="get" class="forms-sample">							
				<div class="col-lg-12">
						   
				   <div class="col-lg-4">	
					<div class="form-group">
                      <label for="empid">Employee Name</label>
					 	<select name="empid" id="empid" class="form-control" required>
									<option selected value="">Select Employee</option>
											<?php
												$eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
												$efq=mysqli_query($con,$eq); 

												while ($egq = mysqli_fetch_object($efq))
														{ 
													echo '<option value="'. $egq->id . '">' . $egq->fullname .'('.$egq->designation.')</option>';
														}
											?>
						</select>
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
											<tr style="color: #9d9d8d;background-color: #222;"> 
												<th>Employee Name</th>
												<th>No. Of Times Participated in MOM </th>
												<th>No. Of Reviews Given</th>	
											</tr> 
										</thead> 
										
                                        <tbody>
<?php  
$empid = $_GET['empid'];

//--------- Fetching the No. of Task Given ------------//
$EmpnameQry="SELECT `fullname` FROM `mstr_emp` WHERE `id` =".$empid;

$EmployeeNameQry = mysqli_query($con,$EmpnameQry);
$EmployeeNameFtch = mysqli_fetch_object($EmployeeNameQry); 

//----------------- End -----------------//

//--------- Fetching the No. of times participated in mom ------------//
$PartMebQry="SELECT count(*) as `nopartmeb` FROM `mom_participate_member` x, `mom_create_mom` e, `mstr_emp` y WHERE x.`unique_id` = e.`unique_id` AND x.`participate_member`=y.`id` AND x.`participate_member`=".$empid." GROUP BY x.`participate_member` HAVING count(*) > 0";

$PartMemberQry = mysqli_query($con,$PartMebQry);
$PartMemberFtch = mysqli_fetch_object($PartMemberQry); 

//----------------- End -----------------//

//--------- Fetching the No. of given reviews ------------//

$GvnRvwQry = "SELECT count(*) as `nogvnrvw` FROM `mom_create_mom` x, `mom_assign_reviewer` y  where x.unique_id = y.unique_id AND y.`assign_reviewer`=".$empid;

$GivenRevwQry = mysqli_query($con,$GvnRvwQry);
$GivenRevwFtch = mysqli_fetch_object($GivenRevwQry); 

//--------------- End -----------------//

?>				  
										
										<tr> 
												<td><?php echo $EmployeeNameFtch->fullname; // Fetches Employee Name ?></td>
												<td><?php  if ( ! empty( $PartMemberFtch->nopartmeb ) ) { echo $PartMemberFtch->nopartmeb; } else { echo "0";}  ?></td> 
												<td><?php if ( ! empty( $GivenRevwFtch->nogvnrvw ) ) { echo $GivenRevwFtch->nogvnrvw; } else { echo "0";} ?></td>
										</tr> 
										
									
                                    </tbody>
                                    </table>
                </div>
<?php } ?>
                                <!-- /.table-responsive -->
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>