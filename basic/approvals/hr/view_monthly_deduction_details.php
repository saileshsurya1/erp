<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Monthly Deduction Details: Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->ca
		
		 <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="../../images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>
<script>
$(document).ready(function() { 
  startclock ();
})
</script>



    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../../header.php'); // include Header Portion ?>
               
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header" style="color:#154360 ;"><b>Monthly Deduction Details</b></h4>
						
                        <span style="float:right;">
    <a onClick="javascript:history.go(-1)" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
    </span>
                        <legend>
                      <h5 style="color:#2874A6;">
                        <b>Deduction Details:-</b>
                      </h5>
                    </legend>	
                        <?php 
					$month = $_GET['month'];
                            $org = $_GET['org'];
                            $loc = $_GET['loc'];
                            $ddoc_type = $_GET['ddoc_type'];
					?>
					</div>
                     <div class="col-lg-12">
                         <div class="col-lg-3">              
                                    <div class="form-group">
                                        <label for="vendor_name">Name Of Organisation: </label>
                                        <?php 
                                        
                                        $fetch_org=mysqli_query($con,"SELECT organisation FROM prj_organisation WHERE id='$org'");
	                                    $org_result=mysqli_fetch_object($fetch_org);
                                        echo $org_result->organisation; ?>
                                    </div>
                                </div>
                                <div class="col-lg-3">  
                                    <div class="form-group">
                                        <label for="tin_no">Location: </label>
                                        <?php 
                                        $fetch_loc=mysqli_query($con,"SELECT lname FROM hr_location WHERE id='$loc'");
	                                    $loc_result=mysqli_fetch_object($fetch_loc);
                                        echo $loc_result->lname; ?>
                                    </div>
                                </div>
                                
                                <div class="col-lg-3">
                                  <div class="form-group">
                                    <label for="vendor_altno">Year: </label>
                                    <?php $year=date('Y', strtotime($month));
                                      echo $year;?>
                                  </div>
                                </div>
                         <div class="col-lg-3">  
                                    <div class="form-group">
                                        <label for="vendor_contact">Month: </label>
                                        <?php $month1=date('F', strtotime($month));
                                      echo $month1;?>
                                    </div>
                                </div>
                          </div>
                    <!-- /.col-lg-12 -->
                </div>
                
                <!-- /.row -->
                <div class="row" style="margin-top:10px;">
                <!-- Body Starts Here -->   
                
					<div class="panel panel-default">
                        
                         <div class="table-responsive" style="margin:20px;">
						<table class="table table-striped" id="viewtbl">
                            <thead>
							<tr>
                            
                            <th>#</th>
							<th>Employee Name</th>
							<th>Organisation</th>
							<th>Location</th>
							<th>Department</th>
							<th>Deduction Type</th>
				            <th>Amount</th>
                            </tr>
                            </thead>
                            <tbody>
					<?php 
					$month = $_GET['month'];
                            $org = $_GET['org'];
                            $loc = $_GET['loc'];
                            $ddoc_type = $_GET['ddoc_type'];
					
					
                      $emidetails = mysqli_query($con , "SELECT x.*, y.lname, z.organisation, l.deduction_type, k.*,m.dept_name FROM `hr_monthly_deduction` x,`hr_location` y, `prj_organisation` z ,`hr_mstr_deductions` l, `hr_monthly_deduction_list` k, `hr_department` m WHERE x.uniqueid=k.uniqueid AND k.dept_id=m.id AND x.loc_id = y.id AND x.org_id = z.id AND x.deduction_id = l.id AND x.month = '$month' AND x.org_id = '$org' AND x.loc_id = '$loc' AND x.deduction_id = '$ddoc_type' GROUP BY k.id ORDER BY k.id ASC");
                               // echo "SELECT x.*, y.lname, z.organisation, l.deduction_type, k.*,m.dept_name FROM `hr_monthly_deduction` x,`hr_location` y, `prj_organisation` z ,`hr_mstr_deductions` l, `hr_monthly_deduction_list` k, `hr_department` m WHERE x.uniqueid=k.uniqueid AND k.dept_id=m.id AND x.loc_id = y.id AND x.org_id = z.id AND x.deduction_id = l.id AND x.month = '$month' AND x.org_id = '$org' AND x.loc_id = '$loc' AND x.deduction_id = '$ddoc_type' GROUP BY k.id ORDER BY x.id DESC";
                               

                      $i=1;
                          
                
                     while($fetchemidetails = mysqli_fetch_object($emidetails)){
					?>
							
						<tr>
                            
                            <td><?php echo $i;?></td> 
							<td>
                                
                                <?php 
                         
                         
                                    $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$fetchemidetails->emp_srvc_reg_id'");
                                     $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);                      
                                        if($ftchnmres1->ref_id != 0){
                                               echo $ftchnmres1->emp_name; 
                                        } else{
                                        $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$ftchnmres1->emp_name'");
                                        }
                                             $ftchnmres = mysqli_fetch_object($ftchnmqry);
                                              echo $ftchnmres->fullname;
                                                    ?>
                            </td> 
							<td><?php echo $fetchemidetails->organisation;  ?></td>
							<td><?php echo $fetchemidetails->lname;  ?></td>
							<td><?php echo $fetchemidetails->dept_name;  ?></td>
							<td><?php echo $fetchemidetails->deduction_type;  ?></td>
							<td><?php 
                                 if($fetchemidetails->approval_status == '0')
                                    {    echo $fetchemidetails->amount;      }
                                 else if($fetchemidetails->approval_status == '1' && $fetchemidetails->verified_amount != '0.00' ){echo $fetchemidetails->verified_amount;}
                                  else if($fetchemidetails->approval_status == '1' && $fetchemidetails->verified_amount == '0.00'){echo $fetchemidetails->amount;}
                                  else if($fetchemidetails->approval_status == '2' && $fetchemidetails->verified_amount == '0.00'){ echo $fetchemidetails->appr_amount; }
                                  else if($fetchemidetails->approval_status == '3' && $fetchemidetails->rchk_amount == '0.00'){ echo $fetchemidetails->amount;}
                                  else if($fetchemidetails->approval_status == '3'){ echo $fetchemidetails->rchk_amount;}
                                  else if($fetchemidetails->approval_status == '4' && $fetchemidetails->verified_amount != '0.00'){ echo $fetchemidetails->verified_amount;}
                                  else if($fetchemidetails->approval_status == '2'){ echo $fetchemidetails->appr_amount;}
                         
                                  else{$fetchemidetails->amount;} ?></td>
                            </tr>
                            
				
                   <?php $i++;
                     } ?>
                                </tbody>
                 </table>
                            </div>
                     
                    </div>
				
				 <!-- //Body Ends Here -->    	
                </div><!--Table body-->
               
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
         <!-- DataTables JavaScript -->
        <script src="../../js/dataTables/jquery.dataTables.min.js"></script>
        <script src="../../js/dataTables/dataTables.bootstrap.min.js"></script>
	
<!-- All Request Tables - call -->
        <script>
            $(document).ready(function() {
				
                $('#viewtbl').DataTable({
                    
                    "dom": '<"pull-left"l><"pull-right"f>tip'
                });
				
                
				
            })
        </script>

    </body>
</html>
