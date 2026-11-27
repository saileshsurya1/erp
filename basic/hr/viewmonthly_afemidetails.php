<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<!-- 
            ::Page Nomenclature::

            # Module Name: HR
            # Page Name: viewmonthly_afemidetails.php
            # About Page: This page is used for fetching details of asset finance request.
        
            # Creation By: Sradha Suman Behera
            # Creation Date: 

            # Modification By: Sradha Suman Behera
            # Modification Date:2022-02-11 

            # Linked Page(s): 
            # Database Tables: hr_assetfinance_request,hr_assetfinance_cheque_details,hr_assetfinance_emi_month_details
        -->

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Asset Finance EMI Details: Suryam Group</title>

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
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<script>
/*    
var join = '<?php //echo $fetch->date_join;?>'; 
var today = '<?php// echo date("Y-m-d"); ?>'; 

let inTime = moment(join, 'YYYY-MM-DD');
let outTime = moment(today, 'YYYY-MM-DD');
let duration = moment.duration(outTime.diff(inTime));
 
let diff = duration.format("y [years] M [month] d [days]");



*/
</script>

    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                       <h4 class="page-header">Monthly EMI Details</h4>
						
                        <span style="float:right;">
    <a href="assetfinance_emi_req.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
    </span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>


                <!-- /.row -->
                <div class="row" style="margin-top:10px;">
                <!-- Body Starts Here -->   
                
					<fieldset>
    
						<table class="table table-striped table responsive">
							<tr><th>#</th>
                            <th>Req ID</th>
							<th>ASTFIN ID</th>
							<th>Employee Name</th>
							<th>Location</th>
							<th>Organisation</th>
							<th>EMI Amount</th>
								<th>Payment_Status</th></tr>
							
					<?php 
					$my_details= $_GET['id'];
					
					
                      $emidetails = mysqli_query($con , "SELECT x.af_req_id,x.astfinl_id,x.emi_amount,x.pay_status,y.fullname,k.organisation,l.lname FROM `hr_assetfinance_emi_month_details` x,`mstr_emp` y, `hr_assetfinance_request` z ,`prj_organisation` k ,`hr_location` l WHERE z.org_id=k.id AND z.loc_id=l.id AND x.af_req_id=z.af_req_id AND z.name_id=y.id AND x.my_details = '$my_details' AND x.pay_status='1' ORDER BY x.id DESC");

                      $i=1;
                          
                
                     while($fetchemidetails = mysqli_fetch_object($emidetails)){
					?>
							
						<tr><td><?php echo $i;  ?></td>
                            <td><?php echo $fetchemidetails->af_req_id;  ?></td> 
							<td><?php echo $fetchemidetails->astfinl_id;  ?></td> 
							<td><?php echo $fetchemidetails->fullname;  ?></td>
							<td><?php echo $fetchemidetails->lname;  ?></td>
							<td><?php echo $fetchemidetails->organisation;  ?></td>
							<td>&#8377;<?php echo $fetchemidetails->emi_amount;  ?></td>
							<td><?php
						        if($fetchemidetails->pay_status == '0'){echo 'PENDING';}
								elseif($fetchemidetails->pay_status == '1'){echo 'PASSED';}
								elseif($fetchemidetails->pay_status == '2'){echo 'CANCELLED';}
						        elseif($fetchemidetails->pay_status == '3'){echo 'PAID';}
						       
								else{echo 'N/A';}?></td>
							
						
				
                   <?php $i++;} ?>
                 </table>
               </fieldset>
				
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
