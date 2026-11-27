<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>
<!DOCTYPE html>

<html>

<head>

	<meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Manage Early Salary Request: Suryam Group</title>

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
<link href="../css/dataTables/dataTables.bootstrap.css" rel="stylesheet">

        <!-- DataTables Responsive CSS -->
        <link href="../css/dataTables/dataTables.responsive.css" rel="stylesheet">


		<!--  Data tables end// -->
        
<!--Clock-->

<script src="../js/clock.js" type="text/javascript"></script>
<script>

$(document).ready(function() { 

  startclock ();

})

</script>
<!--//Clock-->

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
<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                        <h4 class="page-header">Early Salary Request</h4> 
<?//php echo $_SESSION['ERP_SESS_ID'];?>
</div>

                    

<!--Panel Row--><div class="row">

 <div class="col-lg-12">

<!--Panel Default start--><div class="panel panel-default">

<div class="panel-heading" style="height:70px;">

<div class="col-lg-12">
<div class="col-lg-3">
<?php $sadmnes = array("1","12","42"); // Setting Up the user id's who gonna access this.
		if (!in_array($_SESSION['ERP_SESS_ID'], $sadmnes))  
		                             { ?>
<span><button onClick='javascript:location.href="earlysalaryrequest.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Apply Request </button>
</span>
	<?php } ?>
</div>		
</div>

</div>

							<!-- panel heading ends-->
     
     
     
     
<?php 
     
     
     
     //Fetching data for dynamic access.
$sidesl = $_SESSION['ERP_SESS_ID'];

          $qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$sidesl'");

          $res = mysqli_fetch_object($qry);
          $m_ref = $res->mstr_ref_id;
          if($m_ref == 0){
			
           $ftchmstrdata = mysqli_query($con,"SELECT y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, k.loc_type FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$sidesl'");
                                                           
                       
           } else {
          
           $ftchmstrdata = mysqli_query($con,"SELECT y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, k.loc_type FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$m_ref'");
                                                               
            }
           $afmstrdata =mysqli_fetch_object($ftchmstrdata);

              $loc_ides = $afmstrdata->location_id;
              $loc_typees = $afmstrdata->loc_type;
              $dept_ides = $afmstrdata->department_id;
              $hleveles = $afmstrdata->hierarchy_level;
              $sadmnes = array("1","12","42"); // Setting Up the user id's whos gonna not access this.(Super Admin)
     
     ?>

<!-- panel body starts--><div class="panel-body">


<!-- panel Navigation--><ul class="nav nav-tabs" style="margin:10px;">
							
 <?php //--------------------------------Section for panel navigation----------------------------------
							
							
		                                 /* $adminID = array("1","2","8", "12","16","18","19","24","42","43","53","74","82","89","174","175","312","427","215","216","329","345"); // Setting Up the user id's who gonna access this.
		                                  if (in_array($_SESSION['ERP_SESS_ID'], $adminID))*/
                                              
                            if((in_array($_SESSION['ERP_SESS_ID'], $sadmnes))||($dept_ides == '2' && $hleveles == '1')||($dept_ides == '11')||($hleveles == '1'))   
		                             { ?>
                                    <li class="active"><a href="#all" data-toggle="tab"><b>All</b></a>
                                    </li>
                                    <?php } 
	 
	 //$superadminID = array("1","12","42","215"); // Setting Up the user id's who gonna access this.
		                                  if (!in_array($_SESSION['ERP_SESS_ID'], $sadmnes))  
		                             { ?>
                                    <li class="<?php if (($dept_ides == '2' && $hleveles == '1')||($dept_ides == '11')||($hleveles == '1')){ echo '';}else{echo 'active';}  ?>"><a href="#my_request" data-toggle="tab"><b>My Request</b></a>
                                    </li><?php } ?>
<!--Condition for Employee Pending-->
	 <?php //if (in_array($_SESSION['ERP_SESS_ID'], $adminID))
if((in_array($_SESSION['ERP_SESS_ID'], $sadmnes))||($dept_ides == '2' && $hleveles == '1')||($dept_ides == '11')||($hleveles == '1')){ ?>
                        <li><a href="#pendings" data-toggle="tab"><b>Pendings</b></a>
                                    </li><?php } ?>
                                    
                                </ul>
	         

<!-- Tab content --><div class="tab-content" style="margin:10px;">
                                    
<!--------------------------------------------------- All tabs table start----------------------------------------------------------------->
<?php
 //if (in_array($_SESSION['ERP_SESS_ID'], $adminID)) 
 if((in_array($_SESSION['ERP_SESS_ID'], $sadmnes))||($dept_ides == '2' && $hleveles == '1')||($dept_ides == '11')||($hleveles == '1')){ ?>



<!-- All data table panel start--><div class="tab-pane fade in active" id="all">
<!-- All data table_responsive--><div class="table-responsive" style="margin-top:10px;">
								

		<table class="table table-striped" id="all_request_table">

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

//----------------------------------------------------Code for Search Bar.-------------------------------------------------------
//Code for Search Bar.

	/*$adminID = array("1","2","8", "12","16","18","19","24","42","43","53","74","82","89","174","175","312","427","215","216","329","345");         //--------------------------Checking for ADMIN's ids
   if (in_array($_SESSION['ERP_SESS_ID'], $adminID))*/
     if((in_array($_SESSION['ERP_SESS_ID'], $sadmnes))||($dept_ides == '2' && $hleveles == '1')||($dept_ides == '11')||($hleveles == '1'))
      {
          /*$tlID = array("2","16","18","19","53","82","89","174","175","74","312","427","345");                                                  //Team Lead's ID                
   if (in_array($_SESSION['ERP_SESS_ID'], $tlID))   */ 
        if($hleveles == '1')
          {
			   
				
				/*//--------------------------------------Code & Query for fetching TL's Data on Department ID.
				$session_id = $_SESSION['ERP_SESS_ID'];
       
                     $qry = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$session_id'");
                     $res = mysqli_fetch_object($qry);
                     $a = $res->mstr_ref_id;
                      if($a == 0){
                           $result = mysqli_query($con,"SELECT `department_id` FROM `hr_employee_service_register` where `emp_name`='$session_id'");
                           $deptfetch=mysqli_fetch_object($result);
			                     }  
			           else {
          
                            $result = mysqli_query($con,"SELECT `department_id` FROM `hr_employee_service_register` where `ref_id`='$a'");
                            $deptfetch=mysqli_fetch_object($result);
	
   
                              }
                          $dept=$deptfetch->department_id;
	 */

                         $allquery = mysqli_query($con , "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_earlysalary_request` x,`mstr_emp` y,`prj_organisation` z,`hr_department` k,`hr_location` l WHERE x.fullname_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.l_id=l.id AND x.dept_id='$dept_ides' ORDER BY id DESC");
                
	   
	   
	   
	   
	   /*
	   //--------------------------------------Code & Query for fetching TL's Data on Department Head.
	   $session_id = $_SESSION['ERP_SESS_ID'];
       
                     $qry = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$session_id'");
                     $res = mysqli_fetch_object($qry);
                     $a = $res->mstr_ref_id;
                      if($a == 0){
                           $result = mysqli_query($con,"SELECT `dept_head` FROM `hr_empl oyee_service_register` where `emp_name`='$session_id'");
                           $deptfetch=mysqli_fetch_object($result);
			                     }  
			           else {
          
                            $result = mysqli_query($con,"SELECT `dept_head` FROM `hr_employee_service_register` where `ref_id`='$a'");
                            $deptfetch=mysqli_fetch_object($result);
	
   
                              }
                          $dept_head=$deptfetch->dept_head;
	 
	   
	    $query = mysqli_query($con , "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_earlysalary_request` x,`mstr_emp` y,`prj_organisation` z,`hr_department` k,`hr_location` l WHERE x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND x.location_id=l.id AND x.dept_head='$dept_head' ORDER BY id DESC");
	   */
	   
                       }
                  
                    else {
                 
                           $allquery = mysqli_query($con , "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_earlysalary_request` x,`mstr_emp` y,`prj_organisation` z,`hr_department` k,`hr_location` l WHERE x.fullname_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.l_id=l.id ORDER BY id DESC  ");
                 
                          }
                  } 
				 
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
                                            
                                                <td><?php echo $allfetch->early_sal_req_id;  ?></td>

												<td><?php echo $allfetch->fullname;  ?></td>

												<td><?php echo $allfetch->doj;  ?></td> 
                                            
                                                <td><?php echo $allfetch->organisation;  ?></td>
                                            
                                                 <td><?php echo $allfetch->dept_name;  ?></td>
                                            
                                                 <td><?php echo $allfetch->lname;  ?></td> 
                                            
                                                 <td>&#8377;<?php echo $allfetch->salary;  ?></td> 

												<td>&#8377; <?php echo $allfetch->esal_amount;  ?></td>
                                            <td>&#8377; <?php $ftchamt = mysqli_query($con,"SELECT esalapproved_amount FROM hr_earlysalary_emi_details WHERE early_sal_req_id='$allfetch->early_sal_req_id'");
                                             $ftchamtrw = mysqli_num_rows($ftchamt);
                                             $ftchamtrs = mysqli_fetch_object($ftchamt);
                                                 if($ftchamtrw>0){
                                                     echo $ftchamtrs->esalapproved_amount;
                                                 }
                                               else { echo '0';}
                                                ?></td>
<!-- TD for Approved Amount             <td><?php /*
					$req_id1= $fetch1->req_id;
					$reqidexist1 = mysqli_query($con, "SELECT req_id FROM hr_advanceloan_cheque_details WHERE req_id = '$req_id1' ");
					if(mysqli_num_rows($reqidexist1)>0)
					{
					
                      $approvedamountqry1 = mysqli_query($con , "SELECT approved_amount  FROM `hr_advanceloan_cheque_details`  WHERE req_id = '$req_id1'");

                           $appamountfetch1=mysqli_fetch_object($approvedamountqry1);
                           ?>
                              <?php if($appamountfetch1->approved_amount){echo $appamountfetch1->approved_amount;}else{echo'n/a';}}else{echo'n/a';} */?></td>-->

												<td><?php 
                                                if( $allfetch->status == '0') { echo 'Closed';}
                                                else if( $allfetch->tl_appr == '0' && $allfetch->status == '1') { echo 'Pending';}
                                                else if( $allfetch->tl_appr == '1' && $allfetch->sa_appr == '0') { echo 'Passed';}
                                                else if( $allfetch->sa_appr == '2' && $allfetch->hr_appr == '0') { echo 'Approved by SA';}
                                                else if( $allfetch->hr_appr == '3' && $allfetch->f_appr == '0') { echo 'Approved by HR';}
                                                else if( $allfetch->f_appr == '4' && $allfetch->status == '1') { echo 'Released';}
                                                else if( $allfetch->tl_appr == '5') { echo 'Rejected by TL';}
                                                else if( $allfetch->sa_appr == '5') { echo 'Rejected by SA';}
                                                else if( $allfetch->hr_appr == '5') { echo 'Rejected by HR';}
                                                else if( $allfetch->f_appr == '5') { echo 'Rejected by Finance';}
                                                    ?></td>

												

												<td><a href="viewearlysalary.php?id=<?php echo $allfetch->early_sal_req_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                    
												    
												</td>
                                                                              
										</tr> 

<?php $i++; } ?>

<?php /* Error Message For Record Not Found.

  if(isset($Error_message1))

    {

  echo "<tr align='center'> $Error_message1</tr>";

    }*/

?>
											 
</tbody>
</table>
</div><!-- All data table_responsive ends-->
</div><!-- All data table panel end-->
								 
<?php } ?><!-- /.All Task Panel-->
	
<!---------------------------------------------------Start of My Request Table-------------------------------------------------------------->
                        
<!-- My Request Table Panel start--> <div class="tab-pane fade 
	<?php //if (!in_array($_SESSION['ERP_SESS_ID'], $adminID))
    if((in_array($_SESSION['ERP_SESS_ID'], $sadmnes))||($dept_ides == '2' && $hleveles == '1')||($dept_ides == '11')||($hleveles == '1')) {echo '';}else{echo 'in active';} ?>" id="my_request">
<!-- My Request Table_responsive--><div class="table-responsive" style="margin-top:10px;">
                         

								 	<table class="table table-striped" id="my_request_table">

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
				    $session_id = $_SESSION['ERP_SESS_ID'];
       
                         
			   	$myreqresult = mysqli_query($con,"SELECT x.*, y.fullname, z.lname, k.dept_name,l.organisation FROM `hr_earlysalary_request` x, `mstr_emp` y, `hr_location` z, `hr_department` k, `prj_organisation` l WHERE x.`fullname_id`=y.`id` AND x.`l_id`=z.`id` AND x.`dept_id`=k.`id` AND x.`org_id`=l.`id` AND x.fullname_id = '$session_id' ORDER BY id DESC");
                                             //echo "SELECT x.*, y.fullname, z.lname, k.dept_name,l.organisation FROM `hr_earlysalary_request` x, `mstr_emp` y, `hr_location` z, `hr_department` k, `prj_organisation` l WHERE x.`fullname_id`=y.`id` AND x.`l_id`=z.`id` AND x.`dept_id`=k.`id` AND x.`org_id`=l.`id` AND x.fullname_id = '$session_id' ORDER BY id DESC";
                  
                           
       
			

					/*$total_results = mysqli_num_rows($result);

		

					if($total_results == 0) // Set For Record Not Found 

						{

							$Error_message2="NO RECORDS FOUND.";

						}*/

						$i=1;

				    while($myreqfetch=mysqli_fetch_object($myreqresult))

					    {

				?>

	                                    <tr> 

												<td><?php echo $i;?></td>
                                            
                                                <td><?php echo $myreqfetch->early_sal_req_id;?></td>

												<td><?php echo $myreqfetch->fullname; ?></td>

												<td><?php echo $myreqfetch->doj;  ?></td> 
                                            
                                                <td><?php echo $myreqfetch->organisation;  ?></td>
                                            
                                                 <td><?php echo $myreqfetch->dept_name;  ?></td>
                                            
                                                 <td><?php echo $myreqfetch->lname;  ?></td> 
                                            
                                                 <td>&#8377;<?php echo $myreqfetch->salary;  ?></td> 

												<td>&#8377; <?php echo $myreqfetch->esal_amount;  ?></td>
                                           
                                            <td>&#8377; <?php $ftchamt = mysqli_query($con,"SELECT esalapproved_amount FROM hr_earlysalary_emi_details WHERE early_sal_req_id='$myreqfetch->early_sal_req_id'");
                                             $ftchamtrw = mysqli_num_rows($ftchamt);
                                             $ftchamtrs = mysqli_fetch_object($ftchamt);
                                                 if($ftchamtrw>0){
                                                     echo $ftchamtrs->esalapproved_amount;
                                                 }
                                               else { echo '0';}
                                                ?></td>
<!-- TD FOR APPROVED AMOUD                      <td><?php /*
					$req_id2= $fetch->req_id;
					$reqidexist2 = mysqli_query($con, "SELECT req_id FROM hr_advanceloan_cheque_details WHERE req_id = '$req_id2' ");
					if(mysqli_num_rows($reqidexist2)>0)
					{
					
                      $approvedamountqry2 = mysqli_query($con , "SELECT approved_amount  FROM `hr_advanceloan_cheque_details`  WHERE req_id = '$req_id2'");

                           $appamountfetch2=mysqli_fetch_object($approvedamountqry2);
                           ?>
                              <?php if($appamountfetch2->approved_amount){echo $appamountfetch2->approved_amount;}else{echo'n/a';}}else{echo'n/a';} */ ?></td>-->

												<td><?php  if( $myreqfetch->status == '0') { echo 'Closed';}
                                                else if( $myreqfetch->tl_appr == '0' && $myreqfetch->status == '1') { echo 'Pending';}
                                                else if( $myreqfetch->tl_appr == '1' && $myreqfetch->sa_appr == '0') { echo 'Passed';}
                                                else if( $myreqfetch->sa_appr == '2' && $myreqfetch->hr_appr == '0') { echo 'Approved by SA';}
                                                else if( $myreqfetch->hr_appr == '3' && $myreqfetch->f_appr == '0') { echo 'Approved by HR';}
                                                else if( $myreqfetch->f_appr == '4' && $myreqfetch->status == '1') { echo 'Released';}
                                                else if( $myreqfetch->tl_appr == '5') { echo 'Rejected by TL';}
                                                else if( $myreqfetch->sa_appr == '5') { echo 'Rejected by SA';}
                                                else if( $myreqfetch->hr_appr == '5') { echo 'Rejected by HR';}
                                                else if( $myreqfetch->f_appr == '5') { echo 'Rejected by Finance';}
												?></td>

												

												<td><a href="viewearlysalary.php?id=<?php echo $myreqfetch->early_sal_req_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                    <?php if($myreqfetch->tl_appr == '0'){?>
													
													<a href="earlysalaryrequest.php?id=<?php echo $myreqfetch->early_sal_req_id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                                    <?php }?>

												    
												</td>

										</tr> 

<?php $i++; } ?>

<?php /* Error Message For Record Not Found.

  if(isset($Error_message2))

    {

  echo "<tr align='center'> $Error_message2 </tr>";

    }
*/
	?>

                                        </tbody>

                                    </table>
</div><!-- Ending of My Request Table_responsive -->
</div><!-- Ending of My Request Table Panel -->
                        
                        
                        
                        
                        
                        
<!--------------------------------------- Starting of pending table panel ---------------------------------------------------------------------->  
						
<!--Pending Request Table Panel start--><div class="tab-pane fade" id="pendings">
<!--Pending Request Table Panel_responsive start--><div class="table-responsive" style="margin-top:10px;">
                              
								 	<table class="table table-striped" id="pending_request_table">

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


//---------------------------------------------------Pending Table Search Coding.----------------------------------------------                                            
                          
        
// For Normal------------------------------------------------------------------------------------------------------------------------------		 
				  
				   //Condition for Admin's Pending
											
                    /*$adminid = array("1","2","8", "12","16","18","19","24","42","53","74","82","89","174","175","312","427","215","216","329");  //Admin's ID.
                    
                    if(in_array($_SESSION['ERP_SESS_ID'], $adminid))*/
if((in_array($_SESSION['ERP_SESS_ID'], $sadmnes))||($dept_ides == '2' && $hleveles == '1')||($dept_ides == '11')||($hleveles == '1')) 
                        {                     
						/* $session_id = $_SESSION['ERP_SESS_ID'];
       
                     $qry4 = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$session_id'");
                     $res4 = mysqli_fetch_object($qry4);
                     $a4 = $res4->mstr_ref_id;
                      if($a4 == 0){
                           $result4 = mysqli_query($con,"SELECT `department_id` FROM `hr_employee_service_register` where `emp_name`='$session_id'");
//Query for Department Head Condition.
						 //$result4 = mysqli_query($con,"SELECT `dept_head` FROM `hr_employee_service_register` where `emp_name`='$session_id'");
                           $deptfetch4=mysqli_fetch_object($result4);
			                     }  
			           else {
          
                            $result4 = mysqli_query($con,"SELECT `department_id` FROM `hr_employee_service_register` where `ref_id`='$a'");
//Query for Department Head Condition.
						  // $result4 = mysqli_query($con,"SELECT `dept_head` FROM `hr_employee_service_register` where `ref_id`='$a'");
                            $deptfetch4=mysqli_fetch_object($result4);
	
   
                                 }*/
    
 //------------------------------------------Condition for Super Admin's Pending
                  
                     //$superadminID = array("1","12","42","215"); // Setting Up the user id's for Super Admins.
                             if (in_array($_SESSION['ERP_SESS_ID'], $sadmnes)) 
                                        {
   
                                     $penresult = mysqli_query($con,"SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_earlysalary_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE x.fullname_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.l_id=l.id AND tl_appr = '1' AND sa_appr ='0' ORDER BY x.id DESC");

                                        }  
//------------------------------------------Condition for Finance Pending                                                                                    

                   /*$fID = array("8","216"); // -----------------------Setting Up the user id's for Finance.
                             if (in_array($_SESSION['ERP_SESS_ID'], $fID))// Setting Up the user id's for Finance Head.*/
    else if($dept_ides == '2' && $hleveles == '1')
                                           {
								
                                   //$dept=$deptfetch4->department_id;
	 
                                    $penresult = mysqli_query($con,"SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_earlysalary_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE (x.fullname_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.l_id=l.id AND hr_appr = '3' AND f_appr ='0') OR (x.fullname_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.l_id=l.id AND tl_appr='0' AND x.dept_id ='$dept_ides') ORDER BY x.id DESC");
        
                                          }
                                   
//------------------------------------------Condition for HR Pending                                                                                    

                     /*$hrID = array("24","329"); // Setting Up the user id's for HR.
                             if (in_array($_SESSION['ERP_SESS_ID'], $hrID))*/
    else if($dept_ides == '11')
                                           {
								        //$dept=$deptfetch4->department_id;
                                    $penresult = mysqli_query($con,"SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_earlysalary_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE (x.fullname_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.l_id=l.id AND sa_appr = '2' AND hr_appr ='0') OR (x.fullname_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.l_id=l.id AND tl_appr='0' AND x.dept_id ='$dept_ides') ORDER BY x.id DESC");
        
                                          }

//------------------------------------------Condition for TL's Pending  
				    /*$tlsID = array("2","16","18","19","24","53","82","89","174","175","74","312","427","345"); // Setting Up the user id's for Team Leads.
                             if (in_array($_SESSION['ERP_SESS_ID'], $tlsID)) */
else if($hleveles == '1')
                           
                                {

                                       //$dept=$deptfetch4->department_id;

                                       $penresult = mysqli_query($con , "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_earlysalary_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE  x.dept_id = '$dept_ides' AND x.fullname_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.l_id=l.id AND  tl_appr='0' ORDER BY x.id DESC");
//Line for Department Head Condition.
							   /*$dept=$deptfetch4->dept_head;
								 $result = mysqli_query($con , "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE  x.dept_head = '$dept' AND x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND x.location_id=l.id AND  tl_app='0' ORDER BY x.id DESC");
								 */

                                }}


//-------------------------------------------------Condition for Employee                                                                                   

                               /* else
                                           {
                                    $fullname_id = $_SESSION['ERP_SESS_ID'];
                                    $result = mysqli_query($con,"SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND X.location_id=l.id AND x.fullname_id ='$fullname_id' AND x.status='1' ORDER BY x.id DESC");
        
                                          }*/
                  
			
//-----------------------------------------------------------------------------------------------------------------------------------------------
					/*$total_results = mysqli_num_rows($result);

		

					if($total_results == 0) // Set For Record Not Found 

						{

							$Error_message3="NO RECORDS FOUND.";

						}*/

						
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
                        //echo "SELECT esalapproved FROM hr_earlysalary_emi_details WHERE early_sal_req_id='$penfetch->early_sal_req_id'";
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
												<td><?php  if( $penfetch->status == '0') { echo 'Closed';}
                                                else if( $penfetch->tl_appr == '0' && $penfetch->status == '1') { echo 'Pending';}
                                                else if( $penfetch->tl_appr == '1' && $penfetch->sa_appr == '0') { echo 'Passed';}
                                                else if( $penfetch->sa_appr == '2' && $penfetch->hr_appr == '0') { echo 'Approved by SA';}
                                                else if( $penfetch->hr_appr == '3' && $penfetch->f_appr == '0') { echo 'Approved by HR';}
                                                else if( $penfetch->f_appr == '4' && $penfetch->status == '1') { echo 'Released';}
                                                else if( $penfetch->tl_appr == '5') { echo 'Rejected by TL';}
                                                else if( $penfetch->sa_appr == '5') { echo 'Rejected by SA';}
                                                else if( $penfetch->hr_appr == '5') { echo 'Rejected by HR';}
                                                else if( $penfetch->f_appr == '5') { echo 'Rejected by Finance';}?></td>

												

												<td><a href="viewearlysalary.php?id=<?php echo $penfetch->early_sal_req_id; ?> & page_id=pending" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                    
												   
												</td>

										</tr> 

                                        

<?php $i++; } ?>
<?php /* Error Message For Record Not Found.

  if(isset($Error_message3))

    {

  echo "<tr align='center'> $Error_message3 </tr>";

    }
*/
					?>

                                        </tbody>

                                    </table>

</div><!-- Ending of My Request Table_responsive -->
</div><!-- Ending of Pending Request Table Panel -->

                                    
</div><!-- Tab Content Ends-->
								

</div><!-- panel body ends-->

</div><!--Panel Default Ends-->	
</div>
</div><!--Panel Row-->
</div><!--Whole Panel row-->
</div><!--Page WWraper Ends-->
<!-- /#page-wrapper -->

         <?php require_once('../footer.php'); ?>

</div>
<!-- /#wrapper --> 

        
	<!-- DataTables JavaScript -->
        <script src="../js/dataTables/jquery.dataTables.min.js"></script>
        <script src="../js/dataTables/dataTables.bootstrap.min.js"></script>
	
<!-- All Request Tables - call -->
        <script>
            $(document).ready(function() {
				
                $('#all_request_table').DataTable();
				$('#my_request_table').DataTable();
				$('#pending_request_table').DataTable();
            })
        </script>



<!-- Metis Menu Plugin JavaScript -->

<script src="../js/metisMenu.min.js"></script>

<!-- Custom Theme JavaScript -->

<script src="../js/startmin.js"></script>

</body>

</html>