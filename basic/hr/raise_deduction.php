<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<!-- 
::Page Nomenclature::

# Module Name: HR
# Page Name: raise_deduction.php
# About Page: This page is used for raise .
        
# Creation By: Sradha Suman Behera
# Creation Date: 
# Modification By: Sradha Suman Behera
# Modification Date: 2022-07-25,2023-04-17

# Linked Page(s): mng_deduction_statement.php
# Database Tables: hr_monthly_deduction
-->
<?php
if (isset($_POST['raisededuc'])) {//------check the function.
    if(!empty($_POST['update'])){
    //Deduction Detail Entry
    $unique_id = $_POST['deduction_type'].'-'.$_POST['my_details'].'-'.$_POST['org_id'].'-'.$_POST['loc_id'];
    $created_on = date('Y-m-d H:i:s');
    $raise_prsn = $_SESSION['ERP_SESS_ID'];
    $raise_msg = mysqli_real_escape_string($con,$_POST['message']);
    $loc_id = $_POST['loc_id'];
     //echo $loc_id;
    //$loc_type = $_POST['loc_type'];
       // echo $loc_type;
        $org_id = $_POST['org_id'];
        $ddct_id = $_POST['deduction_type'];
        $my_details = $_POST['my_details'];
    $ddctndtlentry = mysqli_query($con,"INSERT INTO `hr_monthly_deduction` (`uniqueid`, `loc_id`, `org_id`, `deduction_id`, `month`, `created_on`, `raise_prsn`,`approval_status`,`status`) VALUES('$unique_id','$loc_id','$org_id','$ddct_id','$my_details','$created_on','$raise_prsn','0','1')");
    
    //echo mysqli_error($con);
    
    
//--------Loop Starts here.
	
 foreach($_REQUEST["update"] as $updatekey=>$value){//------loop for checked data
  
     $row_id = $_REQUEST['update'][$updatekey];
     $dept_id = $_REQUEST['dept_id'][$updatekey];
    
     
     
     
     $my_details = mysqli_real_escape_string($con, $_POST['my_details']);
     $amount = $_REQUEST['raisea'][$updatekey];
     $created_on = date('Y-m-d H:i:s');
      $rchk_amount = '';
     $raise_prsn = $_SESSION['ERP_SESS_ID'];
     
     $raise_msg = mysqli_real_escape_string($con, $_POST['message']);
     $update_on = '';
     $update_prsn = '';
      $rchk_prsn = '';
     $rchk_req_time = '';
     $rchk_msg = '';
      $appr_time = '';
     $appr_prsn = '';
     $appr_msg = '';
     $rchked_prsn = '';
     $rchked_time = '';
     $appr_amount = '';
     
    
   
   //----------------------------------------Insert monthly deduction.
       $addrow=mysqli_query($con,"INSERT INTO `hr_monthly_deduction_list` (`uniqueid`,`emp_srvc_reg_id`, `dept_id`,  `amount`,`rchk_amount`,`verified_amount`, `created_on`,`status`) VALUES('$unique_id','$row_id','$dept_id','$amount', '0', '0','$created_on', '1')");
		         
	 
     //header("Location:mng_deduction_statement.php");
    
 }
        //Deduction Approval Detail Entry
        
        $ddctnapvdtl = mysqli_query($con,"INSERT INTO `hr_monthly_deduction_apvl` (`uniqueid`, `raise_prsn`, `raise_msg`, `raise_time`, `fst_stg_status`, `scnd_stg_status`, `trd_stg_status`, `scnd_req_prsn`,`scnd_req_msg`,`scnd_req_time`,`trd_req_prsn`, `trd_req_msg`, `trd_req_time`, `created_on`, `status`) VALUES('$unique_id','$raise_prsn','$raise_msg','$created_on','0','0','0','','','','','','','$created_on','1')");
        
        
        
         //echo "<script>window.location.href='mng_deduction_statement.php';</script>";

 //------------------------------------------Loop Ends Here
        //header("Location:mng_deduction_statement.php");
        
        if($_GET['flw_id'] == 'papp')
    {echo "<script>
   window.location.href='../approvals/pendingapprovals.php';
   </script>";}
    else{
    echo "<script>
   window.location.href='mng_deduction_statement.php';
   </script>";
}
	
        
    }//------------------------------------------2ND if clause Ends Here
else{
	$echomsg='Please select atleast one row.';
}
  
}

?>


<!DOCTYPE html>

<html lang="en">

<head>

	<meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Raise Other Deduction: Suryam Group</title>

		<style>
		#abd:active {
			background: red !important;
			}
		</style>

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
	
	    <!-- Data tables start-->
		<!-- jQuery Data Table CDN -->
        <link href="../css/dataTables/dataTables.bootstrap.css" rel="stylesheet">

        <!-- DataTables Responsive CSS -->
        <link href="../css/dataTables/dataTables.responsive.css" rel="stylesheet">


		<!--  Data tables end// -->
        <!--Clock-->
        <script src="../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
	
        <script>

$(document).ready(function() { 

  startclock ();

});

</script>
        <!-------------------------------------- DATETIMEPICKER CDNs ------------------------------------>
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
   
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <!-------------------------------------- DATETIMEPICKER CDNs End ----------------------------------------->
		

    <!-- Script for DateTimepickers -->
    <script>
   $(function () {
    $('#datetimepicker1,#datetimepicker2').datetimepicker({
      format:'YYYY-MM',
    });
  });
</script>
    <!-- End of Script for DateTimepickers -->
   <!-- Script for All Select-->
	
   <script>$(document).ready(function() {
    $('#select-all').click(function() {
        var checked = this.checked;
        $('input[type="checkbox"]').each(function() {
        this.checked = checked;
    });
    })
});
</script>
   <!-- End of Script for All Select -->
    
	</head>
<body>

   <div id="wrapper">
<!-------------------------------------------Navigation for header and side bar------------------------------------------------->
   	       <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

			   <?php require_once('../header.php'); // include Header Portion ?>

			   <?php require_once('../menu.php'); // include Menu Portion ?>

            </nav>
<!----------End of Navigation---------------------------->
			
<!--------------------------------------------Page Wrapper---------------------------------->
	   <div id="page-wrapper">

            <div class="row"><!--------------------------------Form Start------------------------------------------>
              
                   <div class="panel panel-default" style="margin-top:10px;" >
                        <form Action="raise_deduction.php" method="get">
                          <div class="col-lg-12">

                    <div id="header"><h4 class="page-header">Deduction Entry</h4></div>
					
                         <span style="float:right;padding-bottom:4px;">

				           <button onClick="javascript:history.go(-1)" class="btn btn-warning btn-xs" style="font-weight:bold;">Back</button>
						 </span>
						
						<div class="col-lg-3" style="padding-bottom:7px;">
						<label for="org_id">Organisation</label>
					      <select name="org_id" id="org_id" class="form-control" required>
										<option value="">--Select Organisation--</option>
											<?php
												$eq = "SELECT * FROM `prj_organisation` WHERE `status`='1' AND `id`!='0' order by `id` ASC";
												$efq=mysqli_query($con,$eq); 

												while ($egq = mysqli_fetch_object($efq))
														{ 
													echo '<option value="'. $egq->id . '">' . $egq->organisation .'</option>';
														}
											?>
						</select>
                 
					    </div>
					<div class="col-lg-3" style="padding-bottom:7px;">
						<label for="my_details">Select Year and Month</label>
					
						<div class='input-group date' id='datetimepicker1'>
                      <input type="text" name="my_details" id="datepicker1" class="form-control " placeholder="mm-yyyy" autocomplete="off" >
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
					</div>
                         <div class="col-lg-3" style="padding-bottom:7px;">
						<label for="org_id">Location</label>
					<select name="loc_id" id="loc_id" class="form-control" required>
										<option value="">--Select Location--</option>
											<?php
												$loc = "SELECT * FROM `hr_location` WHERE `status`='1' AND `id`!='0' order by `id` ASC";
												$locq=mysqli_query($con,$loc); 

												while ($locq_rs = mysqli_fetch_object($locq))
														{ 
													echo '<option value="'. $locq_rs->id . '">' . $locq_rs->lname .'</option>';
														}
											?>
						</select>
                 <input type="hidden" name="ddoc_type" id="ddoc_type" class="form-control " value="<?php
// Start the session
if(isset($_GET['getdd']))
{echo $_SESSION["ddoc_id"] ;}
else{
$_SESSION["ddoc_id"] = $_GET['id'];
echo $_SESSION["ddoc_id"] ;}
?>">
					</div>
						
	                </div>
					      <div class="col-lg-12" style="margin-top:10px; margin-left:15px; padding-bottom:15px;">	
                    <input type="hidden" name="flw_id" value="<?php if(isset($_GET['flw_id'])){ echo $_GET['flw_id'];}else{echo '';}?>">
					<input type="submit" name="getdd" value="SUBMIT" class="btn btn-success mr-2" >
					
                    </div>
                            
                            <?php if(isset($_GET['getdd'])){ 
    
                                    $org =$_GET['org_id'];
				                    $date =$_GET['my_details'];
                                    $loc =$_GET['loc_id'];
                                    $year=date('Y', strtotime($date)); 
							        $month=date('F', strtotime($date)); 
	                              $fetch_org=mysqli_query($con,"SELECT x.organisation, y.lname FROM prj_organisation x, hr_location y WHERE x.id='$org' AND y.id='$loc'");
	                              $org_result=mysqli_fetch_object($fetch_org);
                             ?>
                             <div class="col-lg-10" style="margin-top:10px; margin-left:25px; margin-bottom:15px; padding-bottom:15px; align:center;">	
                               <div class="row"><h5><b><u>Deduction Details </u>:-</b></h5></div>
                               <div class="row" >
                                 <p style="float:left"><b>Organisation:</b></p><p style="float:left"><?php echo $org_result->organisation;?></p></div>
						       <div class="row" >	
                                 <p style="float:left"><b>Location:</b></p><p style="float:left"><?php echo $org_result->lname;?></p></div>
						       <div class="row" >	
                                  <p style="float:left"><b>Year:</b></p><p style="float:left"><?php echo $year;?></p></div>
						       <div class="row">		
                                  <p style="float:left"><b>Month:</b></p><p style="float:left"><?php echo $month;?></p></div>
					
                            </div>
    
                            <?php } ?>
					
				       </form>
                       <div class="col-lg-12">
                           <?php if(isset($echomsg)) { echo "<i style=color:#33D15B;><b>".$echomsg."</b></i>"; } ?>
                       </div>
				     <!-- panel heading ends-->

                      <?php 
                       if(isset($_GET['getdd']))
                       {
                       ?>
    <!--------------------------------Table Start------------------------------------------>
                           <form name="frmpage" method="post" action="raise_deduction.php">
								<div class="panel-body">
                                    <table class="table table-striped" id="table">
                                       <thead> 

											<tr> 
                                                <th> <input type="checkbox" id="select-all"> &nbsp;All</th>
												
                                                
                                                <th>SL No.</th>


												<th>Employee Name</th>

												<th>Department</th>

												<th>Location</th>
                                                
                                                <th>Location Type</th>

												<th>Amount</th>

												
											</tr> 

										</thead> 
                                       <tbody>

										 	

<?php 

/* pagination

$emplyID = array("1", "2", "24", "219","6");

if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)){

$query = mysqli_query($con , "SELECT COUNT(*) as num from hr_loan_application where status ='1'");

}

else{

	$id= $_SESSION['ERP_SESS_ID'];

$query = mysqli_query($con , "SELECT COUNT(*) as num from hr_loan_application where status ='1' AND name_id=".$id);



}

$pages = mysqli_fetch_array($query);

$pages = $pages['num'];





$limit = 10;



 if (isset($_GET['page']))

  {

  	$page = $_GET['page'];

  } else {

  	$page = 0;

  }

  if($page) 

        $start = ($page - 1) * $limit;

    else

        $start = 0;

    if ($page == 0) $page = 1;                  // If no page var is given, default to 1.

    $prev = $page - 1;                          // Previous page is page - 1

	

	$first_number = $prev+1;                    // Mid Portion 

	$showing_limit = $first_number+2;           // Pagination

	

    $next = $showing_limit + 1;            		// Next page is page + 1

	

    $lastpage = ceil($pages/$limit);      // Lastpage is = total pages / items per page, rounded up.

    $last_number = $lastpage-2;



    $pagination = "";



    if($lastpage > 1)

    {   

        $pagination .= "<div class=\"pagination\">";

       

		// Previous button

        if ($page > 1) 

		 {

			$pagination.= "<a href=\"?page=1\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link

			$pagination.= "<a href=\"?page=$prev\">« Previous</a> &nbsp;&nbsp;&nbsp;";

		 }

        else

		 {

            $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 

            $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;"; 



		 }

		 if ($page > $last_number)

		     {

				  for($i = $last_number; $i <= $last_number+2; $i++)

             

        	    {

                  $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';

			    }

             }

		

		else

		  {

		         for($i = $first_number; $i <= $showing_limit; $i++)

             

        	    {

                 $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';

			    }

		  }

		

        // Next button

        if ($page < $last_number)

		     {

            $pagination.= "<a href=\"?page=$next\">Next »</a> &nbsp;&nbsp;&nbsp;";

		    $pagination.= "<a href=\"?page=$lastpage\">Last »|</a>";

		     }

        else

		   {

            $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";

		    $pagination.= "<span class=\"disabled\">Last »|</span>";

		   }

	   $pagination.= "</div>\n";       

    }
*/
       $organisation = $_GET['org_id'];
       $my_details = $_GET['my_details'];
       $location = $_GET['loc_id'];
       $ddoc_type = $_GET['ddoc_type'];
    
    
    
    $chkrow = mysqli_query($con,"SELECT * FROM hr_monthly_deduction WHERE org_id = '$organisation' AND month = '$my_details' AND loc_id = '$location' AND deduction_id = '$ddoc_type' LIMIT 1");

    if($num_rows = mysqli_num_rows($chkrow)){
        if($num_rows > 0){
            $Error_message1="Already raised. Please update the data in view.";
           }
    }
else{
  $result = mysqli_query($con,"SELECT x.id, x.ref_id, x.department_id,x.location_id, x.emp_name, x.org_nm, y.dept_name, z.lname, z.loc_type, k.organisation, l.fullname AS name FROM hr_employee_service_register x, hr_department y, hr_location z, prj_organisation k, mstr_emp l WHERE x.ref_id = 0 AND x.emp_name = l.id AND l.status<>'2' AND x.department_id = y.id AND x.location_id = z.id AND x.org_nm = k.id AND x.org_nm = '$organisation' AND x.location_id = '$location' UNION (SELECT x.id, x.ref_id, x.department_id,x.location_id, x.emp_name, x.org_nm, y.dept_name, z.lname, z.loc_type, k.organisation, l.fullname AS name FROM hr_employee_service_register x, hr_department y, hr_location z, prj_organisation k, mstr_emp l WHERE x.ref_id <> 0 AND l.mstr_ref_id = x.ref_id AND l.status<>'2' AND x.department_id = y.id AND x.location_id = z.id AND x.org_nm = k.id AND x.org_nm = '$organisation' AND x.location_id = '$location') ORDER BY name ASC");
   
					$total_results = mysqli_num_rows($result);

					if($total_results == 0) // Set For Record Not Found 
                       {
                         $Error_message="NO RECORDS FOUND.";
                       }

                      $i=1;

				    while($fetch=mysqli_fetch_object($result))

					    {

				?>

	                                    <tr> 
                                            
											
											<td><input type="hidden" name="my_details" class="form-check-input" value="<?php echo $_GET['my_details'];?>">
                                            <input type="hidden" name="deduction_type" class="form-check-input" value="<?php echo $_GET['ddoc_type'];?>">
											<input type="hidden" name="dept_id[<?php echo $fetch->id; ?>]" class="form-check-input" value="<?php echo $fetch->department_id;  ?>">
                                            <input type="hidden" name="loc_id" class="form-check-input" value="<?php echo $fetch->location_id;  ?>">
                                            <input type="hidden" name="loc_type[<?php echo $fetch->id; ?>]" class="form-check-input" value="<?php echo $fetch->loc_type;  ?>">
                                            <input type="hidden" name="org_id" class="form-check-input" value="<?php echo $fetch->org_nm; ?>" >
											<input type="checkbox" name="update[<?php echo $fetch->id; ?>]" class="form-check-input" value="<?php echo $fetch->id; ?>">
											
											</td>
								            <td><?php echo $i; ?></td> 
                                            <td><?php 
                                                  if($fetch->ref_id != 0){
                                                     echo $fetch->emp_name; 
                                                   }else{
                                                     $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->emp_name'");
                                                     $ftchnmres = mysqli_fetch_object($ftchnmqry);
                                                     echo $ftchnmres->fullname;
                                                    }
                                                ?>
                                            </td>
                                            <td><?php echo $fetch->dept_name;  ?></td> 
                                            <td><?php echo $fetch->lname;  ?></td>
                                            <td><?php echo $fetch->loc_type;  ?></td>
                                            <td>
                                                 <input type="text" id="raiseamount" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only" name="raisea[<?php echo $fetch->id; ?>]" class="form-check-input" >
                                            </td>
                                            
											

										</tr> 

<?php $i++; } }?>

<?php  //Error Message For Record Not Found.

  if(isset($Error_message1))

    {

  echo "<tr align='center'><td colspan='7'> $Error_message1 </td></tr>";

    }
    if(isset($Error_message))

    {

  echo "<tr align='center'><td colspan='7'> $Error_message </td></tr>";

    }

?>

                                        </tbody>
                                    </table>

<?php 

/*Displaying Pagination. 

 if(!isset($_GET['p_name']))

    {

   echo $pagination;

    } 
*/
?>
                                 <div class="col-lg-12">
                                    <div class="col-lg-4">
                                        <lable for="message"><b>Message:</b> </lable><textarea col="70" row="70" class="form-control " name="message" placeholder="Add any message here." style="margin-bottom:15px;"></textarea>
                                    </div>
                                    <div class="col-lg-8">
								     <span>
                                       <input type="hidden" name="flw_id" value="<?php if(isset($_GET['flw_id'])){ echo $_GET['flw_id'];}else{echo '';}?>">
                                       <input type="submit" name="raisededuc" id="raisededuc" value="Submit" class="btn btn-success btn-xs" style="font-weight: bold;float:right;margin-right:15px;margin-bottom:15px;" >
                                     </span>	
                                    </div>
                                </div>
				             </div>	
                        </form> 
                      <?php } ?>
                </div><!-- /panel default ends here -->
           </div>
            <!-- /row ends here -->
       </div><!-- /page-wrapper -->

     
<?php require_once('../footer.php'); ?>


	</div>
<!-- /#wrapper -->


        <!-- Metis Menu Plugin JavaScript -->

        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->

        <script src="../js/startmin.js"></script>

        <!-- DataTables JavaScript -->
        <script src="../js/dataTables/jquery.dataTables.min.js"></script>
        <script src="../js/dataTables/dataTables.bootstrap.min.js"></script>
	
        <!-- All Request Tables - call -->
        <script>
           /* $(document).ready(function() {
				
                $('#table').DataTable();
				
            })*/
        </script>

</body>

</html>