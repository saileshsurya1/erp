<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>
<?php require_once('function.php'); ?>
<!-- 
            ::Page Nomenclature::

            # Module Name: HR
            # Page Name: hr_attendance_aprvl.php
            # About Page: This page is used for approval of attendance.
        
            # Creation By: Sradha Suman Behera
            # Creation Date: 2021-10-08 

            # Modification By: Sradha Suman Behera
            # Modification Date: 29-04-2022,23-06-2022,17-01-2023,25-02-2023

            # Linked Page(s): 
            # Database Tables: hr_attendance_mstr
        -->

<!DOCTYPE html>

<html>

<head>

	<meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Attendance Approval: Suryam Group</title>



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
        <!-- DataTables JavaScript -->
        <script src="../js/dataTables/jquery.dataTables.min.js"></script>
        <script src="../js/dataTables/dataTables.bootstrap.min.js"></script>


		<!--  Data tables end// -->
        <!-------------------------------------- DATETIMEPICKER CDNs ------------------------------------>
    
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>-->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-------------------------------------- DATETIMEPICKER CDNs End ----------------------------------------->
        
        <!--Clock-->
        <script src="../js/clock.js" type="text/javascript"></script>
        <script>

          $(document).ready(function() { 

          startclock ();
          })

        </script>
        <!--//Clock-->
	    <style>
        input::placeholder {
	    font-size: 10px;
         }
        </style>
   

</head>
<body>

<div id="wrapper">

   	        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
                <?php require_once('../header.php'); // include Header Portion ?>
                <?php require_once('../menu.php'); // include Menu Portion ?>
            </nav>       
 <!--Page Wrapper start--><div id="page-wrapper">
 <?php 
                                           /*   $session_id = $_SESSION['ERP_SESS_ID'];*/
//----------------------------------Fetching data from service register with mst_emp ID.
  /*      $qry = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$session_id'");
        $res = mysqli_fetch_object($qry);
        $a = $res->mstr_ref_id;
        if($a == 0){
			
    $ftchfrmdata = mysqli_query($con, "SELECT y.department_id, y.hierarchy_level, z.dept_name FROM mstr_emp x, hr_employee_service_register y, hr_department z WHERE x.id=y.emp_name AND y.department_id = z.id AND x.id='$session_id'");
          
        } else {
          
    $ftchfrmdata = mysqli_query($con, "SELECT y.department_id, y.hierarchy_level, z.dept_name FROM mstr_emp x, hr_employee_service_register y, hr_department z WHERE x.mstr_ref_id=y.ref_id AND y.department_id = z.id AND y.ref_id='$a'");
	
   
        }
        
        //query to fetch master data
      

                         $mstrdata = mysqli_fetch_object($ftchfrmdata);
                         $dept_id = $mstrdata->department_id; 
                         $dept_name = $mstrdata->dept_name; 
                         $h_level = $mstrdata->hierarchy_level; 
                                          */
        $result = dynamicAccess($con);
        //Checking for reporting person..........................................................
          $checkra = mysqli_query($con,"SELECT COUNT(*) AS ra FROM `hr_employee_service_register` WHERE `reporting_person`='$result[0]'");
          $checkrars = mysqli_fetch_object($checkra);
?>
 <div class="row"><!--Whole Panel row-->

         <div class="col-lg-12">   <!--Panel Heading-->
            <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
            <h4 class="page-header"> <?php $id = $_SESSION['ERP_SESS_ID'];
            if($id == '42'){echo 'HR Attendance Approval';}else{echo 'Super Admin Attendance Approval';}?></h4> 
         </div>
         <div class="row"><!--Panel Row-->
            <div class="col-lg-12">
               <div class="panel panel-default"><!--Panel Default start-->
                      <div class="panel-heading" style="height:70px;">
                        <div class="col-lg-12">
                            <div class="col-lg-3">
                                 <span>
                                    <p><span style="font-size:15px;"><b>Department:</b></span><span><b><?php echo $result[11]; ?></b></span></p>
                                 </span>
                            </div>		
                        </div>

                      </div>

<!-- panel heading ends-->
<div class="panel-body"><!-- panel body starts-->
<?php                                                  
//---------------------------------------------------------Super admin Part of Approval Starts Here.
$superadmin = array("42");
if(in_array($_SESSION['ERP_SESS_ID'], $superadmin)){
?><!--------------------------------Section for panel navigation---------------------------------->
                 <ul class="nav nav-tabs" style="margin:10px;"><!-- panel Navigation-->
                     <li class="active"><a href="#pendinghr" data-toggle="tab"><b>Pending</b></a></li>
                     <li><a href="#completedhr" data-toggle="tab"><b>Completed</b></a></li>
                 </ul>
                 <div class="tab-content" style="margin:10px;"><!-- Tab content -->                                 
<!---------------------------------------------------Start of Pending Table of Super admin Approval-------------------------------------------------------------->
                       <div class="tab-pane fade in active" id="pendinghr"><!-- Pending Table Panel start-->    
                           <div class="table-responsive" style="margin-top:10px;">
                               <table class="table table-striped" id="hrpending">
                                  <thead> 
                                          <tr> 
                                                <th>#</th>

												<th>Dept </th>

												<th>Employee Name</th>

												<th>Type(IN/OUT)</th>

												<th>Date</th>
                                                
                                                <th>IN/OUT Time</th> 
                                                
                                                <th>Status</th>
                                                
                                                <th>Messages</th>

												<th>Applied Time</th>

                                                <th>Actions</th> 
                                                
											</tr> 

								  </thead> 
                                  <tbody>
<?php 
			 	$hrpndngqry = mysqli_query($con,"SELECT x.*, y.dept_name, z.fullname, k.reporting_person FROM hr_attendance_mstr x, hr_department y, mstr_emp z, hr_employee_service_register k WHERE x.mstr_emp_id=z.id AND x.dept=y.id AND x.srvc_reg_id=k.id AND x.pdate >
(SELECT 
 (IF
  ((SELECT COUNT(*) FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=x.`mstr_emp_id` GROUP BY b.hamd_req_id DESC LIMIT 1)>0,
   (SELECT LAST_DAY(CONCAT(a.`pyear`,'-',a.`pmonth`,'-01')) AS dater FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=x.`mstr_emp_id` GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1),
   ('2021-01-01')
  ))AS ldt) AND (k.reporting_person='$result[0]' AND ((x.in_status='2' AND x.in_app_status='0') OR (x.out_status='2' AND x.out_app_status='0' AND (x.in_app_status='1' OR x.in_app_status='2' OR x.in_app_status='3')))) 
           UNION 
                 SELECT x.*, y.dept_name, z.fullname, k.reporting_person FROM hr_attendance_mstr x, hr_department y, mstr_emp z, hr_employee_service_register k WHERE x.mstr_emp_id=z.id AND x.dept=y.id AND x.dept=y.id AND x.srvc_reg_id=k.id AND x.pdate >
(SELECT 
 (IF
  ((SELECT COUNT(*) FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=x.`mstr_emp_id` GROUP BY b.hamd_req_id DESC LIMIT 1)>0,
   (SELECT LAST_DAY(CONCAT(a.`pyear`,'-',a.`pmonth`,'-01')) AS dater FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=x.`mstr_emp_id` GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1),
   ('2021-01-01')
  ))AS ldt) AND ((x.in_status='2' AND x.in_app_status='2') OR (x.out_status='2' AND x.out_app_status='2')) ORDER BY id DESC");
               // echo "SELECT x.*, y.`dept_name`, z.`fullname` FROM 'hr_attendance_mstr' x, `hr_department` y, `mstr_emp` z, `hr_employee_service_register` k WHERE x.`mstr_emp_id`=z.`id` AND x.`dept`=y.`id` AND x.`srvc_reg_id`=k.`id` AND (k.`reporting_person`='$result[0]' AND ((x.`in_status`='2' AND x.`in_app_status`='0') OR (x.`out_status`='2' AND x.`out_app_status`='0' AND (x.`in_app_status`='1' OR x.`in_app_status`='2' OR x.`in_app_status`='3')))) UNION SELECT x.*, y.`dept_name`, z.`fullname` FROM `hr_attendance_mstr` x, `hr_department` y, `mstr_emp` z, `hr_employee_srvice_register` k WHERE x.`mstr_emp_id`=z.`id` AND x.`dept`=y.`id` AND x.`dept`=y.'id' AND x.`srvc_reg_id`=k.`id` AND ((x.`in_status`='2' AND x.`in_app_status`='2') OR (x.`out_status`='2' AND x.`out_app_status`='2')) ORDER BY x.id DESC";
     
			
						$i=1;

				    while($fetchpndngtab2=mysqli_fetch_object($hrpndngqry))

					    {
?>                   
                          <tr><td><?php echo $i;  ?></td>
                                    <td><?php echo $fetchpndngtab2->dept_name; ?></td>
                                    <td><?php echo $fetchpndngtab2->fullname; ?></td>
                                    <td>
                                        <?php if($fetchpndngtab2->in_status == 2 && ($fetchpndngtab2->in_app_status=='0' OR $fetchpndngtab2->in_app_status=='2'))
                                        {
                                        echo 'IN'; 
                                        $type = 'in';
                                         }
                                         else if($fetchpndngtab2->out_status == 2 && ($fetchpndngtab2->out_app_status=='0' OR $fetchpndngtab2->out_app_status=='2'))
                                         {
                                          echo 'OUT';
                                          $type = 'out';
                                         }?></td> 
                                     <td><?php echo $fetchpndngtab2->pdate;  ?></td> <td>
                                         <?php if($type == 'in')
                                                {
                                                 $manualin = $fetchpndngtab2->m_in_time;   
                                                 $manualin_time = date('h:i:s A',strtotime($manualin));
                                                 echo $manualin_time;
                                                }
                                               else if($type == 'out')
                                                 {
                                                 $manualout = $fetchpndngtab2->m_out_time;
                                                 $manualout_time = date('h:i:s A',strtotime($manualout));
                                                 echo $manualout_time;
                                                 }?>
                                     </td>
                                     <td><?php 
                                         $ftchranm = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetchpndngtab2->reporting_person'");
                                         $ftchranmrs = mysqli_fetch_object($ftchranm);
                                         //echo $fetchpndngtab2->reporting_person;
                         
                                 if($type == 'in'){
                                 if($fetchpndngtab2->in_app_status == '0')echo 'Pending at '.$ftchranmrs->fullname;
                                 else if($fetchpndngtab2->in_app_status == '2')echo 'Pending at Babita Singh';
                                 else if($fetchpndngtab2->in_app_status == '3')echo 'Approved';
                                 else if($fetchpndngtab2->in_app_status == '4')echo 'Rejected by '.$ftchranmrs->fullname;
                                 else if($fetchpndngtab2->in_app_status == '5')echo 'Rejected by Babita Singh';
                                 }
                                 else if($type == 'out'){
                                 if($fetchpndngtab2->out_app_status == '0')echo 'Pending at '.$ftchranmrs->fullname;
                                 else if($fetchpndngtab2->out_app_status == '2')echo 'Pending at Babita Singh';
                                 else if($fetchpndngtab2->out_app_status == '3')echo 'Approved';
                                 else if($fetchpndngtab2->out_app_status == '4')echo 'Rejected by '.$ftchranmrs->fullname;
                                 else if($fetchpndngtab2->out_app_status == '5')echo 'Rejected by Babita Singh';
                                 } ?>
								     </td>
				                     <td><?php if($type == 'in')
												{
												   if($fetchpndngtab2->in_app_status == '0'){ echo $fetchpndngtab2->user_msgi; }
												   else if($fetchpndngtab2->in_app_status == '2' && $fetchpndngtab2->dept_appr_msgin != ''){ echo $fetchpndngtab2->dept_appr_msgin; }
												   else if($fetchpndngtab2->in_app_status == '3' && $fetchpndngtab2->hr_appr_msgin != ''){ echo $fetchpndngtab2->hr_appr_msgin; }
												    }
                                                   else if($type == 'out'){
                                                    if($fetchpndngtab2->out_app_status == '0'){ echo $fetchpndngtab2->user_msgo; }
													else if($fetchpndngtab2->out_app_status == '2' && $fetchpndngtab2->dept_appr_msgout != ''){ echo $fetchpndngtab2->dept_appr_msgout; }
													else if($fetchpndngtab2->out_app_status == '3' && $fetchpndngtab2->hr_appr_msgout != ''){ echo $fetchpndngtab2->hr_appr_msgout; }
												     }
								        ?>
                                      </td>
                                            
                                      <td >
                                             <?php if($type == 'in'){
                                                      $entryin = $fetchpndngtab2->min_entry_time;
                                                      $entryin_time = date('h:i:s A',strtotime($entryin)); 
                                                      echo $entryin;
                                                      }
                                                   else if($type == 'out'){
                                                      $entryout = $fetchpndngtab2->mout_entry_time; 
                                                      $entryout_time = date('h:i:s A',strtotime($entryout));
                                                      echo $entryout;  
                                                }?>
                                           
                                   </td>
                                            
                                   <td>
                                       <button onclick="window.location.href='view_att_aprvl.php?pg_id=main&tab_id=pndng&row_id=<?php echo $fetchpndngtab2->mstr_emp_id;?>&dept=<?php echo $fetchpndngtab2->dept;?>&type=<?php echo $type;?>&dates=<?php echo $fetchpndngtab2->pdate; ?>'" class="btn btn-primary" data-toggle="tooltip" title="View Details">View</button>
                                  </td>
                        </tr>
                                        
<?php $i++; } ?>

                                        </tbody>

                                    </table>
</div><!-- Ending of Pending Table_responsive -->
</div><!-- Ending of Pending Table Panel -->
                       
<!--------------------------------------- Starting of Complete table of Super admin Approval ---------------------------------------------------------------------->  	
                       <div class="tab-pane fade" id="completedhr">
<!--Complete Request Table Panel_responsive start--><div class="table-responsive" style="margin-top:10px;">
                              
								 	<table class="table table-striped" id="hrcompleted">

								 		<thead> 

											<tr> 

												<th>#</th>

												<th>Dept</th>

												<th>Employee Name</th>

												<th>Type(IN/OUT)</th>

												<th>Date</th>

												<!--<th>Time</th>-->

												<th>IN/OUT Time</th> 
                                                
                                                <th>Status</th>
                                                <th>Action</th>
                                                
                                                
											</tr> 
											


										</thead> 

										 <tbody>

<?php 


//---------------------------------------------------Complete Table Search Coding for Departmental Approval.----------------------------------------------                                            
                          
        
        //query to fetch master data
      

                        
			   	$compqueryhr = mysqli_query($con,"SELECT x.*, y.dept_name, z.fullname FROM hr_attendance_mstr x,hr_department y, mstr_emp z WHERE x.mstr_emp_id=z.id AND x.dept=y.id AND ((x.dept!='11' AND ((in_app_status IN ('3','5')) OR (out_app_status IN ('3','5')))) OR (x.dept='11' AND ((in_app_status IN ('3','4','5')) OR (out_app_status IN ('3','4','5'))))) ORDER BY x.id DESC");
			
//-----------------------------------------------------------------------------------------------------------------------------------------------
					
						
$k=1;
				    while($fetchcomtab2=mysqli_fetch_object($compqueryhr))

					    {
                       if(in_array($fetchcomtab2->in_app_status, array('3','4','5')))
                        {

				?>
                          
	                                    <tr><td><?php echo $k;?></td> 
                                            <td><?php echo $fetchcomtab2->dept_name; ?></td>

												<td><?php echo $fetchcomtab2->fullname; ?></td>

												<td><?php echo 'IN';  ?></td> 
                                            
                                                <td><?php echo $fetchcomtab2->pdate;  ?></td>
                                            
                                                 <!--<td><?php 
                            /*
                                                          $time5 = $fetchcomtab2->min_entry_time;
                                                          $time5p = date('h:i:s A', strtotime($time5));
                                                          echo $time5p; */ ?></td>
                                            -->
                                                 <td><?php 
                                                         $entrytime5 = $fetchcomtab2->m_in_time;
                                                         $entrytime5p = date('h:i:s A', strtotime($entrytime5));
                                                         echo $entrytime5p;  ?></td> 
                                            <td><?php 
                                         $ftchranmcinsp = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetchcomtab2->reporting_pereson'");
                                         $ftchranmcinsprs = mysqli_fetch_object($ftchranmcinsp);
                         
                                 if($type == 'in'){
                                 if($fetchcomtab2->in_app_status == '0')echo 'Pending at'.$ftchranmcinsprs->fullname;
                                 else if($fetchcomtab2->in_app_status == '2')echo 'Pending at Babita Singh';
                                 else if($fetchcomtab2->in_app_status == '3')echo 'Approved';
                                 else if($fetchcomtab2->in_app_status == '4')echo 'Rejected by'.$ftchranmcinsprs->fullname;
                                 else if($fetchcomtab2->in_app_status == '5')echo 'Rejected by Babita Singh';
                                 }
                                 else if($type == 'out'){
                                 if($fetchcomtab2->out_app_status == '0')echo 'Pending at'.$ftchranmcinsprs->fullname;
                                 else if($fetchcomtab2->out_app_status == '2')echo 'Pending at Babita Singh';
                                 else if($fetchcomtab2->out_app_status == '3')echo 'Approved';
                                 else if($fetchcomtab2->out_app_status == '4')echo 'Rejected by'.$ftchranmcinsprs->fullname;
                                 else if($fetchcomtab2->out_app_status == '5')echo 'Rejected by Babita Singh';
                                 } ?>
								     </td>
                                            <td>
                                                <button onclick="window.location.href='view_att_aprvl.php?pg_id=main&tab_id=cm&row_id=<?php echo $fetchcomtab2->mstr_emp_id;?>&dept=<?php echo $fetchcomtab2->dept;?>&type=<?php echo $type;?>&dates=<?php echo $fetchcomtab2->pdate; ?>'" class="btn btn-primary" data-toggle="tooltip" title="View Details">View</button>
                                                  </td>
                                            
                                        </tr>
                                        
                                             <?php 
                                                 
                                                    }
                                             
                       if(in_array($fetchcomtab2->out_app_status, array('3','4','5'))){
                                                 ?>
                                                 
                                                 
                                              <tr><td><?php if(in_array($fetchcomtab2->in_app_status, array('3','5'))){$j= $k+1; echo $j; $k=$j; }else{echo $k;}?></td> 
                                                   <td><?php echo $fetchcomtab2->dept_name; ?></td>


												<td><?php echo $fetchcomtab2->fullname; ?></td>

												<td><?php echo 'OUT';  ?></td> 
                                            
                                                <td><?php echo $fetchcomtab2->pdate;  ?></td>
                                            
                                                 <!--<td><?php 
                                                 /*
                                                 $entrytime7 = $fetchcomtab2->mout_entry_time;
                                                 $entrytime7p = date('h:i:s A', strtotime($entrytime7));
                                                 
                                                 echo $entrytime7p; */?></td>
                                            -->
                                                 <td><?php 
                                                 $time7 = $fetchcomtab2->m_out_time;
                                                 $time7p = date('h:i:s A',strtotime($time7));
                                                 echo $time7p;  ?></td> 
                                                  
                                                 <td><?php 
                                         $ftchranmcoutsp = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetchcomtab2->reporting_pereson'");
                                         $ftchranmcoutsprs = mysqli_fetch_object($ftchranmcoutsp);
                         
                                 if($type == 'in'){
                                 if($fetchcomtab2->in_app_status == '0')echo 'Pending at'.$ftchranmcoutsprs->fullname;
                                 else if($fetchcomtab2->in_app_status == '2')echo 'Pending at Babita Singh';
                                 else if($fetchcomtab2->in_app_status == '3')echo 'Approved';
                                 else if($fetchcomtab2->in_app_status == '4')echo 'Rejected by'.$ftchranmcoutsprs->fullname;
                                 else if($fetchcomtab2->in_app_status == '5')echo 'Rejected by Babita Singh';
                                 }
                                 else if($type == 'out'){
                                 if($fetchcomtab2->out_app_status == '0')echo 'Pending at'.$ftchranmcoutsprs->fullname;
                                 else if($fetchcomtab2->out_app_status == '2')echo 'Pending at Babita Singh';
                                 else if($fetchcomtab2->out_app_status == '3')echo 'Approved';
                                 else if($fetchcomtab2->out_app_status == '4')echo 'Rejected by'.$ftchranmcoutsprs->fullname;
                                 else if($fetchcomtab2->out_app_status == '5')echo 'Rejected by Babita Singh';
                                 } ?>
								     </td>
                                                  <td>
                                                      <button onclick="window.location.href='view_att_aprvl.php?pg_id=main&tab_id=cm&row_id=<?php echo $fetchpndngtab2->mstr_emp_id;?>&dept=<?php echo $fetchpndngtab2->dept;?>&type=<?php echo $type;?>&dates=<?php echo $fetchpndngtab2->pdate; ?>'" class="btn btn-primary" data-toggle="tooltip" title="View Details">View</button>
                                                  </td>
                                                 </tr>
                                             
                                             
                                             <?php 
                                             }
                                              ?>
                                                 
                                             
                                              

<?php  $k++; } ?>



                                        </tbody>

                                    </table>

</div><!-- Ending of Complete Table_responsive -->
</div><!-- Ending of Complete Table Panel -->
                            
                 </div><!-- Tab Content Ends for Superadmin-->
    <!---------------------------------------------------End of Pending Table of Super admin Approval-------------------------------------------------------------->
     <?php }
          else if($checkrars->ra >0){?>                                           
<!--------------------------------Section for panel navigation---------------------------------->
                  <ul class="nav nav-tabs" style="margin:10px;">
				     <li class="active"><a href="#pendingdept" data-toggle="tab"><b>Pending</b></a></li>
                     <li><a href="#completeddept" data-toggle="tab"><b>Completed</b></a></li>
                  </ul>
                  <div class="tab-content" style="margin:10px;"><!-- Tab content -->          
<!---------------------------------------------------Start of Pending Table of Departmental Approval-------------------------------------------------------------->
                       <div class="tab-pane fade in active" id="pendingdept"><!-- Pending Table Panel start--> 
                           <div class="table-responsive" style="margin-top:10px; overflow:visible"><!-- Pending Table_responsive-->
                               <table class="table table-striped" id="deptpending">
                                      <thead> 
                                         <tr> 
                                           <th>#</th>
                                           <th>Employee Name</th>
                                           <th>Type(IN/OUT)</th>
                                           <th>Date</th>
                                           <th>IN/OUT Time</th>
                                           <th>Status</th>
								           <th>Messages</th>
                                           <th>Applied Time</th>
                                           <th>Actions</th> 
                                         </tr> 

								      </thead> 

								    <tbody>
<?php 
            	$pndngquery = mysqli_query($con,"SELECT x.*, y.fullname, z.reporting_person FROM hr_attendance_mstr x, mstr_emp y, hr_employee_service_register z WHERE x.mstr_emp_id=y.id AND x.srvc_reg_id=z.id AND z.reporting_person='$result[0]' AND x.pdate >
(SELECT 
 (IF
  ((SELECT COUNT(*) FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=x.`mstr_emp_id` GROUP BY b.hamd_req_id DESC LIMIT 1)>0,
   (SELECT LAST_DAY(CONCAT(a.`pyear`,'-',a.`pmonth`,'-01')) AS dater FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=x.`mstr_emp_id` GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1),
   ('2021-01-01')
  ))AS ldt) AND ((x.in_status='2' AND x.in_app_status='0') OR ((x.out_status='2' AND x.out_app_status='0') AND (x.in_app_status='1' OR x.in_app_status='3' OR x.in_app_status='2'))) ORDER BY x.id DESC");
                //echo "SELECT x.*, y.fullname FROM hr_attendance_mstr x, mstr_emp y, hr_employee_service_register z WHERE x.mstr_emp_id=y.id AND x.srvc_reg_id=z.id AND z.reporting_person='$result[0]' AND ((x.in_status='2' AND x.in_app_status='0') OR ((x.out_status='2' AND x.out_app_status='0') AND (x.in_app_status='1' OR x.in_app_status='3' OR x.in_app_status='2'))) ORDER BY x.id DESC";
                  
					$total_results = mysqli_num_rows($pndngquery);

		

						$i=1;

				    while($fetchpndngtab=mysqli_fetch_object($pndngquery))

					    { ?>
           
                        
                                    <tr>
                                        <td><?php echo $i;?></td> 

								        <td><?php echo $fetchpndngtab->fullname; ?></td>

								        <td><?php if($fetchpndngtab->in_app_status == 0)
                                                          {
                                                              echo 'IN';   
                                                              $type='in';
                                                          }
                                                           else if($fetchpndngtab->out_app_status == 0)
                                                           {
                                                               echo 'OUT';
                                                               $type='out';
                                                           }?></td> 
                                            
                                        <td><?php echo $fetchpndngtab->pdate;  ?></td>
                                            
                                        <td>
                                                     <?php if($fetchpndngtab->in_app_status == 0)
                                                          {
                                                              $dmanualin = $fetchpndngtab->m_in_time;
                                                              $dmanualin_time = date('h:i:s A',strtotime($dmanualin));
                                                               
                                                               echo $dmanualin_time;
                                                               
                                                               
                                                          }
                                                           else if($fetchpndngtab->out_app_status == 0)
                                                           {
                                                               $dmanualout=$fetchpndngtab->m_out_time;
                                                               $dmanualout_time = date('h:i:s A',strtotime($dmanualout));
                                                               echo $dmanualout_time;
                                                               
                                                           }?>
                                                     </td>
                                        <td><?php 
                                         $ftchranmdept = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetchpndngtab->reporting_person'");
                                         $ftchranmdeptrs = mysqli_fetch_object($ftchranmdept);
                         
                                 if($type == 'in'){
                                 if($fetchpndngtab->in_app_status == '0')echo 'Pending at'.$ftchranmdeptrs->fullname;
                                 else if($fetchpndngtab->in_app_status == '2')echo 'Pending at Babita Singh';
                                 else if($fetchpndngtab->in_app_status == '3')echo 'Approved';
                                 else if($fetchpndngtab->in_app_status == '4')echo 'Rejected by'.$ftchranmdeptrs->fullname;
                                 else if($fetchpndngtab->in_app_status == '5')echo 'Rejected by Babita Singh';
                                 }
                                 else if($type == 'out'){
                                 if($fetchpndngtab->out_app_status == '0')echo 'Pending at'.$ftchranmdeptrs->fullname;
                                 else if($fetchpndngtab->out_app_status == '2')echo 'Pending at Babita Singh';
                                 else if($fetchpndngtab->out_app_status == '3')echo 'Approved';
                                 else if($fetchpndngtab->out_app_status == '4')echo 'Rejected by'.$ftchranmdeptrs->fullname;
                                 else if($fetchpndngtab->out_app_status == '5')echo 'Rejected by Babita Singh';
                                 } ?>
								     </td>
										<td><?php if($type == 'in')
														   {
															   if($fetchpndngtab->in_app_status == '0'){ echo $fetchpndngtab->user_msgi; } 
															   else if($fetchpndngtab->in_app_status == '2' && $fetchpndngtab->dept_appr_msgin != ''){ echo $fetchpndngtab->dept_appr_msgin; }
															   else if($fetchpndngtab->in_app_status == '3' && $fetchpndngtab->hr_appr_msgin != ''){ echo $fetchpndngtab->hr_appr_msgin; }
													       }
														else if($type == 'out'){
														       if($fetchpndngtab->out_app_status == '0'){ echo $fetchpndngtab->user_msgo; }
															   else if($fetchpndngtab->out_app_status == '2' && $fetchpndngtab->dept_appr_msgout != ''){ echo $fetchpndngtab->dept_appr_msgout; }
															   else if($fetchpndngtab->out_app_status == '3' && $fetchpndngtab->hr_appr_msgout != ''){ echo $fetchpndngtab->hr_appr_msgout; }
														   }
													     ?>
                                                     </td>
                                        <td> 
                                            <?php if($fetchpndngtab->in_app_status == 0)
                                                    {
                                                       $dentryin = $fetchpndngtab->min_entry_time; 
                                                       $dentryin_time = date('h:i:s', strtotime($dentryin));
                                                       echo $dentryin;        
                                                    }
                                                  else if($fetchpndngtab->out_app_status == 0)
                                                    {   
                                                       $dentryout = $fetchpndngtab->mout_entry_time;  
                                                       $dentryout_time = date('h:i:s', strtotime($dentryout));
                                                       echo $dentryout;      
                                                    }?>
                                        </td> 
                                        <td>
                                            <button onclick="window.location.href='view_att_aprvl.php?pg_id=main&tab_id=pndng&row_id=<?php echo $fetchpndngtab->mstr_emp_id;?>&dept=<?php echo $fetchpndngtab->dept;?>&type=<?php echo $type;?>&dates=<?php echo $fetchpndngtab->pdate; ?>'" class="btn btn-primary" data-toggle="tooltip" title="View Details">View</button>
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
 </div><!-- Ending of Pending Table_responsive -->
</div><!-- Ending of Pending Table Panel -->
                        
                       
<!--------------------------------------- Starting of Complete table of Departmental Approval ---------------------------------------------------------------------->  
						
<!-- Complete Table Panel start--><div class="tab-pane fade" id="completeddept">
<!-- Complete Table Panel_responsive start--><div class="table-responsive" style="margin-top:10px;">
                              
								 	<table class="table table-striped" id="deptcompleted">

								 		<thead> 

											<tr> 

												<th>#</th>

												<th>Employee Name</th>

												<th>Type(IN/OUT)</th>

												<th>Date</th>

												<!--<th>Time</th>-->

												<th>IN/OUT Time</th>
                                               
                                                <th>Status</th>
                                                <th>Action</th>

												
											</tr> 
											


										</thead> 

										 <tbody>

<?php 


//---------------------------------------------------Complete Table Search Coding for Departmental Approval.----------------------------------------------                                            
                          
        
        //query to fetch master data
      

                        
			   	$compquery = mysqli_query($con,"SELECT x.*, y.fullname FROM hr_attendance_mstr x, mstr_emp y WHERE x.mstr_emp_id=y.id AND x.dept='$result[8]' AND (x.in_app_status IN ('2','3','4','5') OR x.out_app_status IN ('2','3','4','5')) ORDER BY x.id DESC");
			
//-----------------------------------------------------------------------------------------------------------------------------------------------
					
						
$i=1;
				    while($fetchcomtab=mysqli_fetch_object($compquery))

					    {
                        
                        if(in_array($fetchcomtab->in_app_status, array('2','3','4','5')))
                        {

				?>
                          
	                                    <tr><td><?php echo $i;?></td> 

												<td><?php echo $fetchcomtab->fullname; ?></td>

												<td><?php echo 'IN';  ?></td> 
                                            
                                                <td><?php echo $fetchcomtab->pdate;  ?></td>
                                            
                                                 <!--<td><?php 
                            
                                                         /* $time1 = $fetchcomtab->min_entry_time;
                                                          $time1p = date('h:i:s A', strtotime($time1));
                                                          echo $time1p;*/  ?></td>-->
                                            
                                                 <td><?php 
                                                         $entrytime1 = $fetchcomtab->m_in_time;
                                                         $entrytime1p = date('h:i:s A', strtotime($entrytime1));
                                                         echo $entrytime1p;  ?></td> 
                                                 
                                                 <td><?php 
                                         $ftchranmdeptcin = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetchcomtab->reporting_pereson'");
                                         $ftchranmdeptcinrs = mysqli_fetch_object($ftchranmdeptcin);
                         
                                 if($type == 'in'){
                                 if($fetchcomtab->in_app_status == '0')echo 'Pending at'.$ftchranmdeptcinrs->fullname;
                                 else if($fetchcomtab->in_app_status == '2')echo 'Pending at Babita Singh';
                                 else if($fetchcomtab->in_app_status == '3')echo 'Approved';
                                 else if($fetchcomtab->in_app_status == '4')echo 'Rejected by'.$ftchranmdeptcinrs->fullname;
                                 else if($fetchcomtab->in_app_status == '5')echo 'Rejected by Babita Singh';
                                 }
                                 else if($type == 'out'){
                                 if($fetchcomtab->out_app_status == '0')echo 'Pending at'.$ftchranmdeptcinrs->fullname;
                                 else if($fetchcomtab->out_app_status == '2')echo 'Pending at Babita Singh';
                                 else if($fetchcomtab->out_app_status == '3')echo 'Approved';
                                 else if($fetchcomtab->out_app_status == '4')echo 'Rejected by'.$ftchranmdeptcinrs->fullname;
                                 else if($fetchcomtab->out_app_status == '5')echo 'Rejected by Babita Singh';
                                 } ?>
								     </td>
                                                 <td>
                                                    <button onclick="window.location.href='view_att_aprvl.php?pg_id=main&tab_id=cm&row_id=<?php echo $fetchcomtab->mstr_emp_id;?>&dept=<?php echo $fetchcomtab->dept;?>&type=<?php echo $type;?>&dates=<?php echo $fetchcomtab->pdate; ?>'" class="btn btn-primary" data-toggle="tooltip" title="View Details">View</button>
                                                 </td>
                                        
                                             <?php }
                        if(in_array($fetchcomtab->out_app_status, array('2','3','4','5'))){
                                                 ?>
                                                 
                                                 
                                              <tr><td><?php if(in_array($fetchcomtab->in_app_status, array('2','3','4','5'))) {$j=$i+1; echo $j; $i=$j; }else{echo $i;}?></td> 

												   <td><?php echo $fetchcomtab->fullname; ?></td>

												   <td><?php echo 'OUT';  ?></td> 
                                            
                                                   <td><?php echo $fetchcomtab->pdate;  ?></td>
                                            
                                                    <!--<td><?php 
                                                 
                                                       /* $entrytime3 = $fetchcomtab->mout_entry_time;
                                                          $entrytime3p = date('h:i:s A', strtotime($entrytime3));
                                                 
                                                           echo $entrytime3p;*/ ?></td>-->
                                            
                                                    <td><?php 
                                                      $time3 = $fetchcomtab->m_out_time;
                                                      $time3p = date('h:i:s A',strtotime($time3));
                                                      echo $time3p;  ?></td> 
                                                    
                                                 <td><?php 
                                         $ftchranmdeptcout = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetchcomtab->reporting_pereson'");
                                         $ftchranmdeptcoutrs = mysqli_fetch_object($ftchranmdeptcout);
                         
                                 if($type == 'in'){
                                 if($fetchcomtab->in_app_status == '0')echo 'Pending at'.$ftchranmdeptcoutrs->fullname;
                                 else if($fetchcomtab->in_app_status == '2')echo 'Pending at Babita Singh';
                                 else if($fetchcomtab->in_app_status == '3')echo 'Approved';
                                 else if($fetchcomtab->in_app_status == '4')echo 'Rejected by'.$ftchranmdeptcoutrs->fullname;
                                 else if($fetchcomtab->in_app_status == '5')echo 'Rejected by Babita Singh';
                                 }
                                 else if($type == 'out'){
                                 if($fetchcomtab->out_app_status == '0')echo 'Pending at'.$ftchranmdeptcoutrs->fullname;
                                 else if($fetchcomtab->out_app_status == '2')echo 'Pending at Babita Singh';
                                 else if($fetchcomtab->out_app_status == '3')echo 'Approved';
                                 else if($fetchcomtab->out_app_status == '4')echo 'Rejected by'.$ftchranmdeptcoutrs->fullname;
                                 else if($fetchcomtab->out_app_status == '5')echo 'Rejected by Babita Singh';
                                 } ?>
								     </td>
                                                  <td>
                                                    <button onclick="window.location.href='view_att_aprvl.php?pg_id=main&tab_id=cm&row_id=<?php echo $fetchcomtab->mstr_emp_id;?>&dept=<?php echo $fetchcomtab->dept;?>&type=<?php echo $type;?>&dates=<?php echo $fetchcomtab->pdate; ?>'" class="btn btn-primary" data-toggle="tooltip" title="View Details">View</button>
                                                 </td>
                                                 </tr>
                                             
                                             
                                             <?php  } ?>
                                             
<?php $i++; } ?>
     </tbody>

                                    </table>

</div><!-- Ending of Complete Table_responsive -->
</div><!-- Ending of Complete Table Panel -->

                                    
</div><!-- Tab Content Ends-->
								<?php }
//---------------------------------------------------------Department Part of Approval Ends Here.
                                                    
                                                  
                                                    ?>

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

<!-- All Request Tables - call -->
        <script>
            $(document).ready(function() {
				
				$('#deptpending').DataTable();
				$('#deptcompleted').DataTable();
                $('#hrpending').DataTable();
				$('#hrcompleted').DataTable();
            })
        </script>

<!-- Metis Menu Plugin JavaScript -->

<script src="../js/metisMenu.min.js"></script>

<!-- Custom Theme JavaScript -->

<script src="../js/startmin.js"></script>

</body>

</html>