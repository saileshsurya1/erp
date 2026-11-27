<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>

<!-- 
            ::Page Nomenclature::

            # Module Name: HR
            # Page Name: mngassetfinancerequest.php
            # About Page: This page is used for manage view and approvals of assetfinance request .
        
            # Creation By: Sradha Suman Behera
            # Creation Date: 

            # Modification By: Sradha Suman Behera
            # Modification Date:2022-02-11 

            # Linked Page(s): viewassetfinancedetails.php
            # Database Tables: hr_assetfinance_request,hr_assetfinance_cheque_details,hr_assetfinance_emi_month_details
        -->

<!DOCTYPE html>

<html>

<head>

	<meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Manage Asset Finance Request: Suryam Group</title>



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
	
<!-- CDN for Calculation-->
	<!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>-->
        <script src="https://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>

<!--------------------------Script for emi calculation-------------------------------------------------->	
<script>
            

function monthDiff(d1, d2) {
    var months;
    months = (d2.getFullYear() - d1.getFullYear()) * 12;
    months -= d1.getMonth();
    months += d2.getMonth();
    return months <= 0 ? 0 : months;
}

function cal() {
d1 = new Date($( "#datepicker1" ).val());
d2 = new Date($( "#datepicker2").val());
    var months= monthDiff(d1, d2);
    
    var emi= ($( "#l_amount" ).val())/months;
	
     $("#emi").val(emi.toFixed());
     $("#month").val(months);

    
}
</script>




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
                        <h4 class="page-header">Asset Finance Request</h4> 
<?//php echo $_SESSION['ERP_SESS_ID'];?>
</div>

                    

<!--Panel Row--><div class="row">

 <div class="col-lg-12">

<!--Panel Default start--><div class="panel panel-default">

<div class="panel-heading" style="height:70px;">

<div class="col-lg-12">
<div class="col-lg-3">
	<?php $sadmnaf = array("1","12","42"); // Setting Up the user id's who gonna access this.
		if (!in_array($_SESSION['ERP_SESS_ID'], $sadmnaf))  
		                             { ?>
<span><button onClick='javascript:location.href="assetfinance_request.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Apply Request </button>
</span>
	<?php } ?>
</div>		
</div>

</div>

							<!-- panel heading ends-->
     
     
<?php 
     
     
     
     //Fetching data for dynamic access.
$sidastfin = $_SESSION['ERP_SESS_ID'];

          $qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$sidastfin'");

          $res = mysqli_fetch_object($qry);
          $m_ref = $res->mstr_ref_id;
          if($m_ref == 0){
			
           $ftchmstrdata = mysqli_query($con,"SELECT y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, k.loc_type FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$sidastfin'");
                                                           
                       
           } else {
          
           $ftchmstrdata = mysqli_query($con,"SELECT y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, k.loc_type FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$m_ref'");
                                                               
            }
           $afmstrdata =mysqli_fetch_object($ftchmstrdata);

              $loc_idf = $afmstrdata->location_id;
              $loc_typef = $afmstrdata->loc_type;
              $dept_idf = $afmstrdata->department_id;
              $hlevelf = $afmstrdata->hierarchy_level;
              $sadmnaf = array("1","12","42"); // Setting Up the user id's whos gonna not access this.(Super Admin)
     
     ?>
     
     
     
     

<!-- panel body starts--><div class="panel-body">


<!-- panel Navigation--><ul class="nav nav-tabs" style="margin:10px;">
							
 <?php //--------------------------------Section for panel navigation----------------------------------
							
							
		                                  /*$adminID = array("1","2","8", "12","16","18","19","24","42","43","53","74","82","89","174","175","312","427","215","216","329","345"); // Setting Up the user id's who gonna access this.
		                                  if (in_array($_SESSION['ERP_SESS_ID'], $adminID))  */
     if((in_array($_SESSION['ERP_SESS_ID'], $sadmnaf))||($dept_idf == '2' && $hlevelf == '1')||($dept_idf == '11')||($hlevelf == '1'))
		                             { ?>
                                    <li class="active"><a href="#all" data-toggle="tab"><b>All</b></a>
                                    </li>
                                    <?php } 
	 
	 
	 
	 //$superadminID = array("1","12","42","215"); // Setting Up the user id's who gonna access this.
		                                  if (!in_array($_SESSION['ERP_SESS_ID'], $sadmnaf))  
		                             { ?>
                                    <li class="<?php if (($dept_idf == '2' && $hlevelf == '1')||($dept_idf == '11')||($hlevelf == '1')){ echo '';}else{echo 'active';} ?>"><a href="#my_request" data-toggle="tab"><b>My Request</b></a>
                                    </li><?php } ?>
<!--Condition for Employee Pending-->
	 <?php //if (in_array($_SESSION['ERP_SESS_ID'], $adminID))  
     if((in_array($_SESSION['ERP_SESS_ID'], $sadmnaf))||($dept_idf == '2' && $hlevelf == '1')||($dept_idf == '11')||($hlevelf == '1')) { ?>
                        <li><a href="#pendings" data-toggle="tab"><b>Pendings</b></a>
                                    </li><?php } ?>
                                    
                                </ul>
	 
<!-- Tab content --><div class="tab-content" style="margin:10px;">
                                    
<!--------------------------------------------------- All tabs table start----------------------------------------------------------------->
<?php
 //if (in_array($_SESSION['ERP_SESS_ID'], $adminID))
 if((in_array($_SESSION['ERP_SESS_ID'], $sadmnaf))||($dept_idf == '2' && $hlevelf == '1')||($dept_idf == '11')||($hlevelf == '1')) { ?>



<!-- All data table panel start--><div class="tab-pane fade in active" id="all">
<!-- All data table_responsive--><div class="table-responsive" style="margin-top:10px;">
								

		<table class="table table-striped" id="all_request_table">

								 		<thead> 

											<tr> 

												<th>#</th>
                                                
                                                <th>Req Id</th>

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
     if((in_array($_SESSION['ERP_SESS_ID'], $sadmnaf))||($dept_idf == '2' && $hlevelf == '1')||($dept_idf == '11')||($hlevelf == '1'))
      {
         /* $tlID = array("2","16","18","19","53","82","89","174","175","74","312","427","345");                                                  //Team Lead's ID                
   if (in_array($_SESSION['ERP_SESS_ID'], $tlID)) */ 
         if($hlevelf == '1')
          {
			   
				
				//--------------------------------------Code & Query for fetching TL's Data on Department ID.
			
                         $alltabquery = mysqli_query($con , "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_assetfinance_request` x,`mstr_emp` y,`prj_organisation` z,`hr_department` k,`hr_location` l WHERE x.name_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.loc_id=l.id AND x.dept_id='$dept_idf' ORDER BY id DESC");
                
	   
	   
	   
	   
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
	 
	   
	    $query = mysqli_query($con , "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x,`mstr_emp` y,`prj_organisation` z,`hr_department` k,`hr_location` l WHERE x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND x.location_id=l.id AND x.dept_head='$dept_head' ORDER BY id DESC");
	   */
	   
                       }
                  
                    else {
                 
                           $alltabquery = mysqli_query($con , "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_assetfinance_request` x,`mstr_emp` y,`prj_organisation` z,`hr_department` k,`hr_location` l WHERE x.name_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.loc_id=l.id ORDER BY id DESC  ");
                 
                          }
                  } 
				 
//Search Query Starts Ends       
                                         
 
					$total_results = mysqli_num_rows($alltabquery);

		

					if($total_results == 0) // Set For Record Not Found 

						{

							$Error_message1="NO RECORDS FOUND.";

						}

						$i=1;

				    while($fetchalltab=mysqli_fetch_object($alltabquery))

					    {

				?>

	                                    <tr> 

												<td><?php echo $i; ?></td> 
                                             
                                                <td><?php echo $fetchalltab->af_req_id;  ?></td>

												<td><?php echo $fetchalltab->fullname;  ?></td>

												<td><?php echo $fetchalltab->doj;  ?></td> 
                                            
                                                <td><?php echo $fetchalltab->organisation;  ?></td>
                                            
                                                 <td><?php echo $fetchalltab->dept_name;  ?></td>
                                            
                                                 <td><?php echo $fetchalltab->lname;  ?></td> 
                                            
                                                 <td>&#8377;<?php echo $fetchalltab->salary;  ?></td> 

												<td>&#8377; <?php echo $fetchalltab->afl_amount;  ?></td>
                                                <td><?php 
					$reqid_all= $fetchalltab->af_req_id;
					$reqidexistall = mysqli_query($con, "SELECT af_req_id FROM hr_assetfinance_cheque_details WHERE af_req_id = '$reqid_all' ");
					if(mysqli_num_rows($reqidexistall)>0)
					{
					
                      $approvedamountall = mysqli_query($con , "SELECT appr_amount  FROM `hr_assetfinance_cheque_details`  WHERE af_req_id = '$reqid_all'");

                           $appamountfetchall=mysqli_fetch_object($approvedamountall);
                           ?>
                              <?php if($appamountfetchall->appr_amount){echo '&#8377;' . $appamountfetchall->appr_amount;}else{echo '&#8377;' .'0';}}else{echo '&#8377;' .'0';}?></td>

												<td><?php 
                        
                                                if( $fetchalltab->status == '0'){ echo 'Closed';}
                                                else if( $fetchalltab->tl_appr == '0' && $fetchalltab->status == '1') { echo 'Pending';}
                                                else if( $fetchalltab->tl_appr == '1' && $fetchalltab->sa_appr == '0') { echo 'Passed';}
                                                else if( $fetchalltab->sa_appr == '2' && $fetchalltab->hr_appr== '0') { echo 'Approved by SA';}
                                                else if( $fetchalltab->hr_appr == '3' && $fetchalltab->f_appr== '0') { echo 'Approved by HR';}
                                                else if( $fetchalltab->f_appr == '4' && $fetchalltab->status== '1') { echo 'Released';}
                                                else if( $fetchalltab->tl_appr == '5') { echo 'Rejected by TL';}
                                                else if( $fetchalltab->sa_appr == '5') { echo 'Rejected by SA';}
                                                else if( $fetchalltab->hr_appr == '5') { echo 'Rejected by HR';}
                                                else if( $fetchalltab->f_appr == '5') { echo 'Rejected by Finance';}?></td>

												

												<td><a href="viewassetfinancedetails.php?id=<?php echo $fetchalltab->af_req_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                    
												    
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
                        
<!-- My Request Table Panel start--> <div class="tab-pane fade <?php //if (!in_array($_SESSION['ERP_SESS_ID'], $adminID))  
     if((in_array($_SESSION['ERP_SESS_ID'], $sadmnaf))||($dept_idf == '2' && $hlevelf == '1')||($dept_idf == '11')||($hlevelf == '1')) {echo '';}else{echo 'in active';}?>" id="my_request">
<!-- My Request Table_responsive--><div class="table-responsive" style="margin-top:10px;">
                         

								 	<table class="table table-striped" id="my_request_table">

								 		<thead> 

											<tr> 

												<th>#</th>
     
                                                <th>Req Id</th>
 
                                                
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
       
                         
			   	$mytabquery = mysqli_query($con,"SELECT x.*, y.fullname, z.lname, k.dept_name,l.organisation FROM `hr_assetfinance_request` x, `mstr_emp` y, `hr_location` z, `hr_department` k, `prj_organisation` l WHERE x.`name_id`=y.`id` AND x.`loc_id`=z.`id` AND x.`dept_id`=k.`id` AND x.`org_id`=l.`id` AND x.name_id = '$session_id' ORDER BY id DESC");
                  
                           
       
			

					$total_results = mysqli_num_rows($mytabquery);

		

					if($total_results == 0) // Set For Record Not Found 

						{

							$Error_message2="NO RECORDS FOUND.";

						}

						$i=1;

				    while($fetchmytab=mysqli_fetch_object($mytabquery))

					    {

				?>

	                                    <tr> 

												<td><?php echo $i;?></td>
                                            
                                               <td><?php echo $fetchmytab->af_req_id; ?></td>

												<td><?php echo $fetchmytab->fullname; ?></td>

												<td><?php echo $fetchmytab->doj;  ?></td> 
                                            
                                                <td><?php echo $fetchmytab->organisation;  ?></td>
                                            
                                                 <td><?php echo $fetchmytab->dept_name;  ?></td>
                                            
                                                 <td><?php echo $fetchmytab->lname;  ?></td> 
                                            
                                                 <td>&#8377;<?php echo $fetchmytab->salary;  ?></td> 

												<td>&#8377; <?php echo $fetchmytab->afl_amount;  ?></td>
                                                <td><?php 
						
					$reqid_my= $fetchmytab->af_req_id;
					$reqidexistmy = mysqli_query($con, "SELECT af_req_id FROM hr_assetfinance_cheque_details WHERE af_req_id = '$reqid_my' ");
					if(mysqli_num_rows($reqidexistmy)>0)
					{
					
                      $approvedamountqrymy = mysqli_query($con , "SELECT appr_amount  FROM `hr_assetfinance_cheque_details`  WHERE af_req_id = '$reqid_my'");

                           $appamountfetchmy=mysqli_fetch_object($approvedamountqrymy);
                           ?>
                              <?php if($appamountfetchmy->appr_amount){echo '&#8377;' . $appamountfetchmy->appr_amount;}else{echo '&#8377;' .'0';}}else{echo '&#8377;' .'0';} ?></td>

												<td><?php 
                        
                                                if( $fetchmytab->status == '0'){ echo 'Closed';}
                                                else if( $fetchmytab->tl_appr == '0' && $fetchmytab->status == '1') { echo 'Pending';}
                                                else if( $fetchmytab->tl_appr == '1' && $fetchmytab->sa_appr == '0') { echo 'Passed';}
                                                else if( $fetchmytab->sa_appr == '2' && $fetchmytab->hr_appr == '0') { echo 'Approved by SA';}
                                                else if( $fetchmytab->hr_appr == '3' && $fetchmytab->f_appr == '0') { echo 'Approved by HR';}
                                                else if( $fetchmytab->f_appr == '4' && $fetchmytab->status== '1') { echo 'Released';}
                                                else if( $fetchmytab->tl_appr == '5') { echo 'Rejected by TL';}
                                                else if( $fetchmytab->sa_appr == '5') { echo 'Rejected by SA';}
                                                else if( $fetchmytab->hr_appr == '5') { echo 'Rejected by HR';}
                                                else if( $fetchmytab->f_appr == '5') { echo 'Rejected by Finance';}?></td>

												

												<td><a href="viewassetfinancedetails.php?id=<?php echo $fetchmytab->af_req_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                    <?php if($fetchmytab->tl_appr == '0'){?>
													
													<a href="assetfinance_request.php?id=<?php echo $fetchmytab->af_req_id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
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
                                                
                                                <th>Req Id</th>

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
/*if((in_array($_SESSION['ERP_SESS_ID'], $sadmnaf))||($dept_idf == '2' && $hlevelf == '1')||($dept_idf == '11')||($hlevelf == '1'))
                        { */                    
						/* $session_id = $_SESSION['ERP_SESS_ID'];
       
                     $afqry4 = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$session_id'");
                     $afres4 = mysqli_fetch_object($afqry4);
                     $a4 = $afres4->mstr_ref_id;
                      if($a4 == 0){
                           $afresult4 = mysqli_query($con,"SELECT `department_id` FROM `hr_employee_service_register` where `emp_name`='$session_id'");
//Query for Department Head Condition.
						 //$result4 = mysqli_query($con,"SELECT `dept_head` FROM `hr_employee_service_register` where `emp_name`='$session_id'");
                           $afdeptfetch4=mysqli_fetch_object($afresult4);
			                     }  
			           else {
          
                            $afresult4 = mysqli_query($con,"SELECT `department_id` FROM `hr_employee_service_register` where `ref_id`='$a'");
//Query for Department Head Condition.
						  // $result4 = mysqli_query($con,"SELECT `dept_head` FROM `hr_employee_service_register` where `ref_id`='$a'");
                            $afdeptfetch4=mysqli_fetch_object($afresult4);
	
   
                              }*/
    
    
    
//------------------------------------------Condition for Super Admin's Pending
        //$superadminID = array("1","12","42","215"); // Setting Up the user id's for Super Admins.
if (in_array($_SESSION['ERP_SESS_ID'], $sadmnaf)) 
                                        {
                             $pendingtabquery = mysqli_query($con,"SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_assetfinance_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE x.name_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.loc_id=l.id AND tl_appr = '1' AND sa_appr ='0' ORDER BY x.id DESC");

                                        }

//------------------------------------------Condition for Finance Pending                                                                                    

                   /*$fID = array("8","216"); // -----------------------Setting Up the user id's for Finance.
                             if (in_array($_SESSION['ERP_SESS_ID'], $fID))// Setting Up the user id's for Finance Head.*/
    else if($dept_idf == '2' && $hlevelf == '1')
                                           {
								
								 
                                   //$dept=$afdeptfetch4->department_id;
	 
                                    $pendingtabquery = mysqli_query($con,"SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_assetfinance_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE (x.name_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.loc_id=l.id AND hr_appr = '3' AND f_appr ='0') OR (x.name_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.loc_id=l.id AND tl_appr='0' AND x.dept_id ='$dept_idf') ORDER BY x.id DESC");
        
                                          }
                                     
    
 //------------------------------------------Condition for HR Pending                                                                                    

                     /*$hrID = array("24","329"); // Setting Up the user id's for HR.
                             if (in_array($_SESSION['ERP_SESS_ID'], $hrID))*/
    else if($dept_idf == '11')
                                           {
								        //$dept=$afdeptfetch4->department_id;
                                    $pendingtabquery = mysqli_query($con,"SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_assetfinance_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE (x.name_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.loc_id=l.id AND sa_appr = '2' AND hr_appr ='0') OR (x.name_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.loc_id=l.id AND tl_appr='0' AND x.dept_id ='$dept_idf') ORDER BY x.id DESC");
        
        
                                          }
   
    
    
//------------------------------------------Condition for TL's Pending  
/*$tlsID = array("2","16","18","19","24","53","82","89","174","175","74","312","427","345"); // Setting Up the user id's for Team Leads.
                             if (in_array($_SESSION['ERP_SESS_ID'], $tlsID)) */
    
else if($hlevelf == '1')
                                {

                                       //$dept=$afdeptfetch4->department_id;

                                       $pendingtabquery = mysqli_query($con , "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_assetfinance_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE  x.dept_id = '$dept_idf' AND x.name_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.loc_id=l.id AND  tl_appr='0' ORDER BY x.id DESC");
                                      
//Line for Department Head Condition.
							   /*$dept=$deptfetch4->dept_head;
								 $result = mysqli_query($con , "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE  x.dept_head = '$dept' AND x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND x.location_id=l.id AND  tl_app='0' ORDER BY x.id DESC");
								 */

                                }

                                             

//-------------------------------------------------Condition for Employee                                                                                   

                               /* else
                                           {
                                    $fullname_id = $_SESSION['ERP_SESS_ID'];
                                    $result = mysqli_query($con,"SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND X.location_id=l.id AND x.fullname_id ='$fullname_id' AND x.status='1' ORDER BY x.id DESC");
        
                                          }*/
                  
			
//-----------------------------------------------------------------------------------------------------------------------------------------------
					$total_results = mysqli_num_rows($pendingtabquery);

		

					if($total_results == 0) // Set For Record Not Found 

						{

							$Error_message3="NO RECORDS FOUND.";

						}

						
$i=1;
				    while($fetchpendingtab=mysqli_fetch_object($pendingtabquery))

					    {

				?>
                          
	                                    <tr> 

												<td><?php echo $i;?></td> 
                                            
                                                <td><?php echo $fetchpendingtab->af_req_id;  ?></td>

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
												
                                            
                                            
                                            <td><?php 
                                                if($fetchpendingtab->status == '0'){ echo 'Closed';}
                                                 else if( $fetchpendingtab->tl_appr == '0' && $fetchpendingtab->status== '1') { echo 'Pending';}
                                                else if( $fetchpendingtab->tl_appr == '1' && $fetchpendingtab->sa_appr == '0' && $fetchpendingtab->hr_appr == '0' && $fetchpendingtab->f_appr == '0') { echo 'Passed';}
                                                else if( $fetchpendingtab->sa_appr == '2' && $fetchpendingtab->hr_appr == '0' && $fetchpendingtab->f_appr == '0' ) { echo 'Approved by SA';}
                                                else if( $fetchpendingtab->hr_appr == '3' && $fetchpendingtab->f_appr == '0') { echo 'Approved by HR';}
                                                else if( $fetchpendingtab->f_appr == '4' && $fetchpendingtab->status == '1') { echo 'Released';}
                                                else if( $fetchpendingtab->tl_appr == '5') { echo 'Rejected by TL';}
                                                else if( $fetchpendingtab->sa_appr == '5') { echo 'Rejected by SA';}
                                                else if( $fetchpendingtab->hr_appr == '5') { echo 'Rejected by HR';}
                                                else if( $fetchpendingtab->f_appr == '5') { echo 'Rejected by Finance';}?></td>

												

												

												<td><a href="viewassetfinancedetails.php?id=<?php echo $fetchpendingtab->af_req_id; ?> & page_id=pending"  style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                    
												   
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