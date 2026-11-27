<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>

<!-- 
            ::Page Nomenclature::

            # Module Name: HR
            # Page Name: mng_fnfsettlement_statement.php
            # About Page: This page is used for list view and management of full and final settlement details.
        
            # Creation By: Sradha Suman Behera
            # Creation Date: 2021-08-10 

            # Modification By: Sradha Suman Behera
            # Modification Date: 2021-08-30

            # Linked Page(s): fnfsettlement_appr_entry.php
            # Database Tables: mstr_emp,hr_employee_service_register,hr_department,hr_location,fin_fnf,hr_fnf_hrentry,hr_fnf_deptentry,hr_fnf_adminentry,hr_fnf_financeentry,hr_fnf_supadmentry
-->

<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">
          

        <title>Full and Final Settlement Statement : Suryam Group</title>



        <!-- Bootstrap Core CSS -->

        <link href="../css/bootstrap.min.css" rel="stylesheet">



        <!-- MetisMenu CSS -->

        <link href="../css/metisMenu.min.css" rel="stylesheet">



        <!-- Timeline CSS -->

        <link href="../css/timeline.css" rel="stylesheet">



       
        <!-- Morris Charts CSS -->

        <link href="../css/morris.css" rel="stylesheet">



        <!-- Custom Fonts -->

        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">



        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->

        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->

        <!--[if lt IE 9]>

        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>

        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>

        <![endif]-->

		

		 <!-- jQuery -->

        <script src="../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <script src="../js/bootstrap.min.js"></script>

		

		<link rel="shortcut icon" href="../images/favicon.png" />

<!--Clock-->

<script src="../js/clock.js" type="text/javascript"></script>

<script>

$(document).ready(function() { 

  startclock ();

})

</script>
        
<!--//Clock-->
<!----------------------CDN FOR DATATABLES---------------------------->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<!----------------------CDN FOR DATATABLES---------------------------->
         <!-- Custom CSS -->

        <link href="../css/startmin.css" rel="stylesheet">




    </head>

    <body>



        <div id="wrapper">



            <!-- Navigation -->

            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">

               

			   <?php require_once('../header.php'); // include Header Portion ?>

               

			   <?php require_once('../menu.php'); // include Menu Portion ?>

              

            </nav>



            <div id="page-wrapper">

				<div class="row">

                    <div class="col-lg-12">

                        <h4 class="page-header">Manage Full And Final Details</h4>

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

			   

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->

					<div class="col-lg-12">

                        <div class="panel panel-default">

                            <div class="panel-heading">

                                <!-- <span><button onClick='javascript:location.href="resignation_entry.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD RESIGNATION DETAILS</button>

								</span>
                                 -->
								

								     <!-- <span style="float:right;">

    								   <form name='search' method='get'>

    									<input type='text' name='ename' placeholder='Search Name' autocomplete='off' style="width:95px;" required>

    									<input type='submit' value='Search' class="btn btn-success btn-xs">

    								   </form>

								     </span>

							            <?php //if(isset($_GET['ename']))	{ // Show Only if Search Action Performed ?>

								                  <span style="float:right; padding-right:10px;">

								                     <button onClick='javascript:location.href="mng_resignation.php"' class="btn btn-primary btn-xs">Refresh</button>

								                 </span>
                                     -->
							            <?php //} ?>

							</div>

                            <!-- /.panel-heading Ends -->

                            <div class="panel-body">
                                                                             <ul class="nav nav-tabs" style="margin:10px;"><!-- panel Navigation-->
							                                                 
                                                                                        <li class="active"><a href="#mypending" data-toggle="tab"><b>MY PENDING</b></a>
                                                                                        </li>
                                                                                        <li><a href="#live1" data-toggle="tab"><b>LIVE</b></a>
                                                                                        </li>
                                                                                        <li><a href="#closed1" data-toggle="tab"><b>CLOSED</b></a>
                                                                                        </li>
                                    
                                                                             </ul>
                                
                                                      <div class="tab-content" style="margin:10px;"><!-- Tab content of 2nd pannel -->
                                    


                                                                   <div class="tab-pane fade in active" id="mypending"><!-- All data table panel start-->
                                                                       <div class="table-responsive">

                                                                        <table class="table table-striped" id="my_pending">

                                                                            <thead> 

											                                   <tr> 

												                                 <th># </th>

												                                 <th>Name</th>

												                                 <th>Department</th>
												
												                                 <th>Location</th>
												 
												                                 <th>Hr Review</th>
												 
												                                 <th>Department Review</th>
												 
												                                 <th>Admin Review</th>

                                                                                 <th>Finance Review</th>

                                                                                 <th>Super Admin Review</th>

												                                 <th>Operations</th> 

											                                  </tr> 

										                                   </thead> 

                                                                           <tbody>



<?php
 

   $hrID = array("24"); //--------------------- Setting Up the user id's for HR.
  if (in_array($_SESSION['ERP_SESS_ID'], $hrID)) {
     
      

     //$result = mysqli_query($con,"SELECT x.*, y.fullname, k.dept_name, l.lname FROM `mstr_emp` y, `hr_department` k, `hr_location` l,`fin_fnf` x LEFT JOIN `hr_fnf_hrentry` m ON x.id=m.resig_id WHERE x.`emp`=y.`id` AND x.dept_id = k.id AND x.loc_id=l.id AND x.`closing_status`='0' AND (m.hr_clearance='no' OR m.hr_clearance is null) order by `created_on` DESC");

    $result = mysqli_query($con,"SELECT x.*, a.`fullname`, k.`dept_name`,l.`lname` FROM  `hr_department` k, `hr_location` l,(SELECT k.`id`, k.`fullname`, z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` = 0 AND z.`emp_name` = k.`id` UNION ALL SELECT k.`id`, k.`fullname`,z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` <> 0 AND k.`mstr_ref_id` = z.`ref_id` ) AS a, `fin_fnf` x  LEFT JOIN `hr_fnf_hrentry` m ON x.`id`=m.`resig_id` WHERE x.`emp`=a.`id` AND a.`department_id` = k.`id` AND a.`location_id`=l.`id` AND x.`closing_status`='0' AND (m.`hr_clearance`='no' OR m.`hr_clearance` is null)  ORDER BY `created_on` DESC");
     
      //echo mysqli_error($con);

        
  }
  $result1 = mysqli_query($con,"SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` = 0 AND x.`emp_name`= y.`id` AND y.`status`='1' AND x.`hierarchy_level`='1' UNION ALL SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id` AND y.`status`='1' AND x.`hierarchy_level`='1'");

  while($prfq=mysqli_fetch_object($result1)){
$deptID[] = $prfq->empID;


        }  
  //$deptID = array("2","16","18","19","53","82","89","174","175","345","312","427","74"); //--------------------- Setting Up the user id's for Dept.
  if (in_array($_SESSION['ERP_SESS_ID'], $deptID)) {

          //$result = mysqli_query($con,"SELECT x.*, y.fullname, k.dept_name, l.lname FROM `mstr_emp` y, `hr_department` k, `hr_location` l,`fin_fnf` x LEFT JOIN `hr_fnf_deptentry` m ON x.id=m.resig_id WHERE x.`emp`=y.`id` AND x.dept_id = k.id AND x.loc_id=l.id AND x.`closing_status`='0' AND (m.dept_clearance='no' OR m.dept_clearance is null) order by `created_on` DESC");

          $result = mysqli_query($con,"SELECT x.*, a.`fullname`, k.`dept_name`,l.`lname` FROM  `hr_department` k, `hr_location` l,(SELECT k.`id`, k.`fullname`, z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` = 0 AND z.`emp_name` = k.`id` UNION ALL SELECT k.`id`, k.`fullname`,z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` <> 0 AND k.`mstr_ref_id` = z.`ref_id` ) AS a, `fin_fnf` x  LEFT JOIN `hr_fnf_deptentry` m ON x.`id`=m.`resig_id` WHERE x.`emp`=a.`id` AND a.`department_id` = k.`id` AND a.`location_id`=l.`id` AND x.`closing_status`='0' AND (m.`dept_clearance`='no' OR m.`dept_clearance` is null)  ORDER BY `created_on` DESC");

  }
$adminID = array("55"); //--------------------- Setting Up the user id's for Admin.
  if (in_array($_SESSION['ERP_SESS_ID'], $adminID)) {

        //$result = mysqli_query($con,"SELECT x.*, y.fullname, k.dept_name, l.lname FROM `mstr_emp` y, `hr_department` k, `hr_location` l,`fin_fnf` x LEFT JOIN `hr_fnf_adminentry` m ON x.id=m.resig_id WHERE x.`emp`=y.`id` AND x.dept_id = k.id AND x.loc_id=l.id AND x.`closing_status`='0' AND (m.admin_clearance='no' OR m.admin_clearance is null) order by `created_on` DESC");

    $result = mysqli_query($con,"SELECT x.*, a.`fullname`, k.`dept_name`,l.`lname` FROM  `hr_department` k, `hr_location` l,(SELECT k.`id`, k.`fullname`, z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` = 0 AND z.`emp_name` = k.`id` UNION ALL SELECT k.`id`, k.`fullname`,z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` <> 0 AND k.`mstr_ref_id` = z.`ref_id` ) AS a, `fin_fnf` x  LEFT JOIN `hr_fnf_adminentry` m ON x.`id`=m.`resig_id` WHERE x.`emp`=a.`id` AND a.`department_id` = k.`id` AND a.`location_id`=l.`id` AND x.`closing_status`='0' AND (m.`admin_clearance`='no' OR m.`admin_clearance` is null)  ORDER BY `created_on` DESC");

  }
$financeID = array("584"); //--------------------- Setting Up the user id's for Finance.
  if (in_array($_SESSION['ERP_SESS_ID'], $financeID)) {

        //$result = mysqli_query($con,"SELECT x.*, y.fullname, k.dept_name, l.lname FROM `mstr_emp` y, `hr_department` k, `hr_location` l,`fin_fnf` x LEFT JOIN `hr_fnf_financeentry` m ON x.id=m.resig_id WHERE x.`emp`=y.`id` AND x.dept_id = k.id AND x.loc_id=l.id AND x.`closing_status`='0' AND (m.fin_clearance='no' OR m.fin_clearance is null) order by `created_on` DESC");

    $result = mysqli_query($con,"SELECT x.*, a.`fullname`, k.`dept_name`,l.`lname` FROM  `hr_department` k, `hr_location` l,(SELECT k.`id`, k.`fullname`, z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` = 0 AND z.`emp_name` = k.`id` UNION ALL SELECT k.`id`, k.`fullname`,z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` <> 0 AND k.`mstr_ref_id` = z.`ref_id` ) AS a, `fin_fnf` x  LEFT JOIN `hr_fnf_financeentry` m ON x.`id`=m.`resig_id` WHERE x.`emp`=a.`id` AND a.`department_id` = k.`id` AND a.`location_id`=l.`id` AND x.`closing_status`='0' AND (m.`fin_clearance`='no' OR m.`fin_clearance` is null)  ORDER BY `created_on` DESC");
  }

 $supadminID = array("1","12","42"); //--------------------- Setting Up the user id's for Super Admin.
  if (in_array($_SESSION['ERP_SESS_ID'], $supadminID)) {

        //$result = mysqli_query($con,"SELECT x.*, y.fullname, k.dept_name, l.lname FROM `mstr_emp` y, `hr_department` k, `hr_location` l,`fin_fnf` x LEFT JOIN `hr_fnf_hrentry` m ON x.id=m.resig_id LEFT JOIN `hr_fnf_deptentry` n ON x.id=n.resig_id LEFT JOIN `hr_fnf_adminentry` o ON x.id=o.resig_id LEFT JOIN `hr_fnf_financeentry` p ON x.id=p.resig_id LEFT JOIN `hr_fnf_supadmentry` q ON x.id=q.resig_id WHERE x.`emp`=y.`id` AND x.dept_id = k.id AND x.loc_id=//l.id AND x.`closing_status`='0' AND m.hr_clearance='yes' AND n.dept_clearance='yes' AND o.admin_clearance='yes' AND p.fin_clearance='yes' AND (q.sa_clearance='no' OR q.sa_clearance is null) order by `created_on` DESC");

        $result = mysqli_query($con,"SELECT x.*, a.`fullname`, k.`dept_name`,l.`lname` FROM  `hr_department` k, `hr_location` l,(SELECT k.`id`, k.`fullname`, z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` = 0 AND z.`emp_name` = k.`id` UNION ALL SELECT k.`id`, k.`fullname`,z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` <> 0 AND k.`mstr_ref_id` = z.`ref_id` ) AS a, `fin_fnf` x  LEFT JOIN `hr_fnf_hrentry` m ON x.`id`=m.`resig_id` LEFT JOIN `hr_fnf_deptentry` n ON x.id=n.`resig_id` LEFT JOIN `hr_fnf_adminentry` o ON x.`id`=o.`resig_id` LEFT JOIN `hr_fnf_financeentry` p ON x.`id`=p.`resig_id` LEFT JOIN `hr_fnf_supadmentry` q ON x.`id`=q.`resig_id` WHERE x.`emp`=a.`id` AND a.`department_id` = k.`id` AND a.`location_id`=l.`id` AND x.`closing_status`='0' AND m.hr_clearance='yes' AND n.dept_clearance='yes' AND o.admin_clearance='yes' AND p.fin_clearance='yes' AND (q.sa_clearance='no' OR q.sa_clearance is null) ORDER BY `created_on` DESC");

        
  
  }

				  
  $a = 1;
			
while($fetch=mysqli_fetch_object($result))

{?>
      
                                                                                 <tr> 

					                                                                <td><?php echo $a; ?></td> 

					                                                                <td><?php echo $fetch->fullname;
                                                                                        ?></td>
					
					                                                                <td><?php echo $fetch->dept_name; ?></td>
					
					                                                                <td><?php echo $fetch->lname; ?></td>
					
					                                                                <td><?php 
                                                                                         $ftch_resighr = $fetch->id;
                                                                                         $ftch_hrrvw = mysqli_query($con,"SELECT hr_clearance FROM hr_fnf_hrentry WHERE resig_id='$ftch_resighr'"); 
                                                                                         $ftch_hrrvw_rs = mysqli_fetch_object($ftch_hrrvw);
                                                                                       if(mysqli_num_rows($ftch_hrrvw)>0){echo $ftch_hrrvw_rs->hr_clearance; }else{ echo 'no';}?></td>

					                                                                <td><?php 
                                                                                         $ftch_resigdept = $fetch->id;
                                                                                         $ftch_deptrvw = mysqli_query($con,"SELECT dept_clearance FROM hr_fnf_deptentry WHERE resig_id='$ftch_resigdept'"); 
                                                                                         $ftch_deptrvw_rs = mysqli_fetch_object($ftch_deptrvw);
                                                                                       if(mysqli_num_rows($ftch_deptrvw)>0){echo $ftch_deptrvw_rs->dept_clearance; }else{ echo 'no';}?></td>
					
					                                                                <td><?php 
                                                                                         $ftch_resigadmn = $fetch->id;
                                                                                         $ftch_admnrvw = mysqli_query($con,"SELECT admin_clearance FROM hr_fnf_adminentry WHERE resig_id='$ftch_resigadmn'"); 
                                                                                         $ftch_admnrvw_rs = mysqli_fetch_object($ftch_admnrvw);
                                                                                       if(mysqli_num_rows($ftch_admnrvw)>0){echo $ftch_admnrvw_rs->admin_clearance; }else{ echo 'no';}?></td>

                                                                                    <td><?php 
                                                                                         $ftch_resigfin = $fetch->id;
                                                                                         $ftch_finrvw = mysqli_query($con,"SELECT fin_clearance FROM hr_fnf_financeentry WHERE resig_id='$ftch_resigfin'"); 
                                                                                         $ftch_finrvw_rs = mysqli_fetch_object($ftch_finrvw);
                                                                                       if(mysqli_num_rows($ftch_finrvw)>0){echo $ftch_finrvw_rs->fin_clearance; }else{ echo 'no';}?></td>

                                                                                    <td><?php 
                                                                                         $ftch_resigsa = $fetch->id;
                                                                                         $ftch_sarvw = mysqli_query($con,"SELECT sa_clearance FROM hr_fnf_supadmentry WHERE resig_id='$ftch_resigfin'"); 
                                                                                         $ftch_sarvw_rs = mysqli_fetch_object($ftch_sarvw);
                                                                                       if(mysqli_num_rows($ftch_sarvw)>0){echo $ftch_sarvw_rs->sa_clearance; }else{ echo 'no';}?></td>
					                                                                <td>
                        
						                                                               <a href="fnfsettlement_appr_entry.php?id=<?php echo $fetch->id; ?>&memp_id=<?php echo $fetch->emp; ?>&srvc_id=<?php echo $fetch->srvc_reg_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
						
					                                                                </td>

			                                                                    </tr>


<?php $a++;    } ?>



                                                                         </tbody>

                                                                          </table>


                                                                       </div><!-- Table responsive tab -->
                                                               </div><!-- My Pending data table panel end-->
								 
                                                    <!-- /.My Pending Panel-->
	
<!--------------------------------------- Ending of My Pending table panel ---------------------------------------------------------------------->  
                        
<!--------------------------------------- Starting of Live table panel ---------------------------------------------------------------------->  
						
                                           <div class="tab-pane fade" id="live1">
                                               <div class="table-responsive">

                                                 <table class="table table-striped" id="live">

                                                    <thead> 

											            <tr> 

												        <th>#</th>

												        <th>Name</th>

												        <th>Department</th>
												
												        <th>Location</th>
												 
												        <th>Hr Review</th>
												 
												        <th>Department Review</th>
												 
												        <th>Admin Review</th>

                                                        <th>Finance Review</th>

                                                        <th>Super Admin Review</th>

												        <th>Operations</th> 

											            </tr> 

										         </thead> 

                                                 <tbody>



<?php

//$result = mysqli_query($con,"SELECT x.*, y.fullname, k.dept_name, l.lname FROM `mstr_emp` y, `hr_department` k, `hr_location` l,`fin_fnf` x LEFT JOIN `hr_fnf_supadmentry` m ON x.id=m.resig_id WHERE x.`emp`=y.`id` AND x.dept_id = k.id AND x.loc_id=l.id AND x.`closing_status`='0' AND (m.sa_clearance='no' OR m.sa_clearance is null) group by x.id order by x.created_on DESC ");

$result = mysqli_query($con,"SELECT x.*, a.`fullname`, k.`dept_name`,l.`lname` FROM  `hr_department` k, `hr_location` l,(SELECT k.`id`, k.`fullname`, z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` = 0 AND z.`emp_name` = k.`id` UNION ALL SELECT k.`id`, k.`fullname`,z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` <> 0 AND k.`mstr_ref_id` = z.`ref_id` ) AS a, `fin_fnf` x  LEFT JOIN `hr_fnf_supadmentry` m ON x.`id`=m.`resig_id` WHERE x.`emp`=a.`id` AND a.`department_id` = k.`id` AND a.`location_id`=l.`id` AND x.`closing_status`='0' AND (m.`sa_clearance`='no' OR m.`sa_clearance` is null)  GROUP BY x.`id` ORDER BY `created_on` DESC");

		   $b = 1;

    while($fetch=mysqli_fetch_object($result))

	    {

?>

                                                         <tr> 

					                                     <td><?php echo $b; ?></td> 

					                                     <td><?php echo $fetch->fullname; ?></td>
					
					                                     <td><?php echo $fetch->dept_name; ?></td>
					
					                                     <td><?php echo $fetch->lname; ?></td>
					
					                                     <td><?php 
                                                                $ftch_resighr2 = $fetch->id;
                                                                $ftch_hrrvw2 = mysqli_query($con,"SELECT hr_clearance FROM hr_fnf_hrentry WHERE resig_id='$ftch_resighr2'"); 
                                                                $ftch_hrrvw_rs2 = mysqli_fetch_object($ftch_hrrvw2);
                                                                if(mysqli_num_rows($ftch_hrrvw2)>0){echo $ftch_hrrvw_rs2->hr_clearance; }else{ echo 'no';}?></td>

					                                     <td><?php 
                                                                $ftch_resigdept2 = $fetch->id;
                                                                $ftch_deptrvw2 = mysqli_query($con,"SELECT dept_clearance FROM hr_fnf_deptentry WHERE resig_id='$ftch_resigdept2'"); 
                                                                $ftch_deptrvw_rs2 = mysqli_fetch_object($ftch_deptrvw2);
                                                                if(mysqli_num_rows($ftch_deptrvw2)>0){echo $ftch_deptrvw_rs2->dept_clearance; }else{ echo 'no';}?></td>
					
					                                     <td><?php 
                                                                $ftch_resigadmn2 = $fetch->id;
                                                                $ftch_admnrvw2 = mysqli_query($con,"SELECT admin_clearance FROM hr_fnf_adminentry WHERE resig_id='$ftch_resigadmn2'"); 
                                                                $ftch_admnrvw_rs2 = mysqli_fetch_object($ftch_admnrvw2);
                                                                if(mysqli_num_rows($ftch_admnrvw2)>0){echo $ftch_admnrvw_rs2->admin_clearance; }else{ echo 'no';}?></td>

                                                         <td><?php 
                                                                $ftch_resigfin2 = $fetch->id;
                                                                $ftch_finrvw2 = mysqli_query($con,"SELECT fin_clearance FROM hr_fnf_financeentry WHERE resig_id='$ftch_resigfin2'"); 
                                                                $ftch_finrvw_rs2 = mysqli_fetch_object($ftch_finrvw2);
                                                                if(mysqli_num_rows($ftch_finrvw2)>0){echo $ftch_finrvw_rs2->fin_clearance; }else{ echo 'no';}?></td>

                                                         <td><?php 
                                                                $ftch_resigsa2 = $fetch->id;
                                                                $ftch_sarvw2 = mysqli_query($con,"SELECT sa_clearance FROM hr_fnf_supadmentry WHERE resig_id='$ftch_resigfin2'"); 
                                                                $ftch_sarvw_rs2 = mysqli_fetch_object($ftch_sarvw2);
                                                                if(mysqli_num_rows($ftch_sarvw2)>0){echo $ftch_sarvw_rs2->sa_clearance; }else{ echo 'no';}?></td>
					                                     <td>
						
						                                     <a href="fnfsettlement_details_vw.php?id=<?php echo $fetch->id; ?>&memp_id=<?php echo $fetch->emp; ?>&srvc_id=<?php echo $fetch->srvc_reg_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>

					                                     </td>

			                                             </tr>

<?php $b++; } ?>



                                                   </tbody>

                                                  </table>



                                    
                                                </div><!-- Table responsive tag-->
								


                                             </div><!-- Tab Contentof 2nd panel Ends-->


<!--------------------------------------- Ending of Live table panel ---------------------------------------------------------------------->  
                        
<!--------------------------------------- Starting of Closed table panel ---------------------------------------------------------------------->  

<!--Pending Request Table Panel start-->     <div class="tab-pane fade" id="closed1">
                                                 <div class="table-responsive">

                                                     <table class="table table-striped" id="closed">

                                                         <thead> 

											                   <tr> 

												                 <th>#</th>

												                 <th>Name</th>

												                 <th>Department</th>
												
												                 <th>Location</th>
												 
												                  <th>Hr Review</th>
												 
												                  <th>Department Review</th>
												 
												                  <th>Admin Review</th>

                                                                  <th>Finance Review</th>

                                                                   <th>Super Admin Review</th>

												                   <th>Operations</th> 

											                   </tr> 

										                  </thead> 

                                                          <tbody>



<?php

        //$result = mysqli_query($con,"SELECT x.*, y.fullname, k.dept_name, l.lname FROM `mstr_emp` y, `hr_department` k, `hr_location` l,`fin_fnf` x LEFT JOIN `hr_fnf_hrentry` m ON x.id=m.resig_id LEFT JOIN `hr_fnf_deptentry` n ON x.id=n.resig_id LEFT JOIN `hr_fnf_adminentry` o ON x.id=o.resig_id LEFT JOIN `hr_fnf_financeentry` p ON x.id=p.resig_id LEFT JOIN `hr_fnf_supadmentry` q ON x.id=q.resig_id WHERE x.`emp`=y.`id` AND x.dept_id = k.id AND x.loc_id=l.id AND (x.`closing_status`='0' OR x.`closing_status`='4' OR x.`closing_status`='3') AND m.hr_clearance='yes' AND n.dept_clearance='yes' AND o.admin_clearance='yes' AND p.fin_clearance='yes' AND q.sa_clearance='yes' group by x.id order by x.created_on DESC ");

$result = mysqli_query($con,"SELECT x.*, a.`fullname`, k.`dept_name`,l.`lname` FROM  `hr_department` k, `hr_location` l,(SELECT k.`id`, k.`fullname`, z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` = 0 AND z.`emp_name` = k.`id` UNION ALL SELECT k.`id`, k.`fullname`,z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` <> 0 AND k.`mstr_ref_id` = z.`ref_id` ) AS a, `fin_fnf` x  LEFT JOIN `hr_fnf_hrentry` m ON x.`id`=m.`resig_id` LEFT JOIN `hr_fnf_deptentry` n ON x.id=n.resig_id LEFT JOIN `hr_fnf_adminentry` o ON x.id=o.resig_id LEFT JOIN `hr_fnf_financeentry` p ON x.id=p.resig_id LEFT JOIN `hr_fnf_supadmentry` q ON x.id=q.resig_id WHERE x.`emp`=a.`id` AND a.`department_id` = k.`id` AND a.`location_id`=l.`id` AND (x.`closing_status`='0' OR x.`closing_status`='4' OR x.`closing_status`='3') AND m.`hr_clearance`='yes' AND n.`dept_clearance`='yes' AND o.`admin_clearance`='yes' AND p.`fin_clearance`='yes' AND q.`sa_clearance`='yes'  GROUR BY x.`id` ORDER BY `created_on` DESC");

	
		$c=1;
                                                   

    while($fetch=mysqli_fetch_object($result))

	    {

?>

                                                              <tr> 

					                                            <td><?php echo $c; ?></td> 

					                                            <td><?php echo $fetch->fullname;?></td>
					
					                                            <td><?php echo $fetch->dept_name; ?></td>
					
					                                             <td><?php echo $fetch->lname; ?></td>
					
					                                             <td><?php 
                                                                $ftch_resighr3 = $fetch->id;
                                                                $ftch_hrrvw3 = mysqli_query($con,"SELECT hr_clearance FROM hr_fnf_hrentry WHERE resig_id='$ftch_resighr3'"); 
                                                                $ftch_hrrvw_rs3 = mysqli_fetch_object($ftch_hrrvw3);
                                                                if(mysqli_num_rows($ftch_hrrvw3)>0){echo $ftch_hrrvw_rs3->hr_clearance; }else{ echo 'no';}?></td>

					                                             <td><?php 
                                                                $ftch_resigdept3 = $fetch->id;
                                                                $ftch_deptrvw3 = mysqli_query($con,"SELECT dept_clearance FROM hr_fnf_deptentry WHERE resig_id='$ftch_resigdept3'"); 
                                                                $ftch_deptrvw_rs3 = mysqli_fetch_object($ftch_deptrvw3);
                                                                if(mysqli_num_rows($ftch_deptrvw3)>0){echo $ftch_deptrvw_rs3->dept_clearance; }else{ echo 'no';}?></td>
					
					                                             <td><?php 
                                                                $ftch_resigadmn3 = $fetch->id;
                                                                $ftch_admnrvw3 = mysqli_query($con,"SELECT admin_clearance FROM hr_fnf_adminentry WHERE resig_id='$ftch_resigadmn3'"); 
                                                                $ftch_admnrvw_rs3 = mysqli_fetch_object($ftch_admnrvw3);
                                                                if(mysqli_num_rows($ftch_admnrvw3)>0){echo $ftch_admnrvw_rs3->admin_clearance; }else{ echo 'no';}?></td>

                                                                 <td><?php 
                                                                $ftch_resigfin3 = $fetch->id;
                                                                $ftch_finrvw3 = mysqli_query($con,"SELECT fin_clearance FROM hr_fnf_financeentry WHERE resig_id='$ftch_resigfin3'"); 
                                                                $ftch_finrvw_rs3 = mysqli_fetch_object($ftch_finrvw3);
                                                                if(mysqli_num_rows($ftch_finrvw3)>0){echo $ftch_finrvw_rs3->fin_clearance; }else{ echo 'no';}?></td>

                                                                 <td><?php 
                                                                $ftch_resigsa3 = $fetch->id;
                                                                $ftch_sarvw3 = mysqli_query($con,"SELECT sa_clearance FROM hr_fnf_supadmentry WHERE resig_id='$ftch_resigfin3'"); 
                                                                $ftch_sarvw_rs3 = mysqli_fetch_object($ftch_sarvw3);
                                                                if(mysqli_num_rows($ftch_sarvw3)>0){echo $ftch_sarvw_rs3->sa_clearance; }else{ echo 'no';}?></td>

					                                             <td>
						
						                                           <a href="fnfsettlement_details_vw.php?id=<?php echo $fetch->id; ?>&memp_id=<?php echo $fetch->emp; ?>&srvc_id=<?php echo $fetch->srvc_reg_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
					                                             </td>

			                                                 </tr>

<?php 
       $c++; } 
?>
                                                            </tbody>

                                                           </table>

                                                        </div><!-- Table responsive tag-->

                                                    </div><!-- Tab Contentof 3rd panel Ends-->


                                                </div><!-- /.tab Content -->

                

                                        </div><!--Panel body-->
                               </div><!--col-12-->
                
                           </div><!--Row-->

                    <!-- /#page-wrapper --></div></div>

        <?php require_once('../footer.php'); ?>

        </div>

        <!-- /#wrapper -->



        <!-- Metis Menu Plugin JavaScript -->

        <script src="../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../js/startmin.js"></script>
<!--------------Script for Data Tables------------------------------->
<script>
    $(document).ready(function() {
        $('#my_pending').DataTable();
        $('#live').DataTable();
        $('#closed').DataTable();
    } );
</script>

    </body>

</html>

