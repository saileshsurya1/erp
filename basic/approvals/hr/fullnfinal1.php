<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('../conditionsformatrix.php'); ?>
<?php include('../functions.php'); ?>

<!-- Custom CSS -->
<link href="../../css/startmin.css" rel="stylesheet">
<style type="text/css">
 .modal-body {
  overflow-y: auto;
}

</style>
<script>
$(document).ready(function(){
  $('[data-toggle="tooltip"]').tooltip();
});
</script>
<script>
  $(document).ready(function(){
    //Pagination numbers
    $('#pending_request_table').DataTable({
    "pagingType": "simple_numbers"
    });
  });
</script>
                <div class="row">

                <!-- Body Starts Here -->

					<div class="col-lg-12">

                        <div class="panel panel-default">                            

                            <!-- /.panel-heading Ends -->

                            <div class="panel-body">
                                                                  
                                               <div class="table-responsive">

                                                 <table class="table table-striped" id="pending_request_table">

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
 $result = '';
 $unionJoin = '';
 
   $hrID = array("24"); //--------------------- Setting Up the user id's for HR.
  if (in_array($_SESSION['ERP_SESS_ID'], $hrID)) {



    $result .= "(SELECT x.*, a.`fullname`, k.`dept_name`,l.`lname` FROM  `hr_department` k, `hr_location` l,(SELECT k.`id`, k.`fullname`, z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` = 0 AND z.`emp_name` = k.`id` UNION ALL SELECT k.`id`, k.`fullname`,z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` <> 0 AND k.`mstr_ref_id` = z.`ref_id` ) AS a, `fin_fnf` x  LEFT JOIN `hr_fnf_hrentry` m ON x.`id`=m.`resig_id` WHERE x.`emp`=a.`id` AND a.`department_id` = k.`id` AND a.`location_id`=l.`id` AND x.`closing_status`='0' AND (m.`hr_clearance`='no' OR m.`hr_clearance` is null)  ORDER BY `created_on` DESC)";
     
      //echo mysqli_error($con);

    $unionJoin = 'yes';
        
  }


  $result1 = mysqli_query($con,"SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` = 0 AND x.`emp_name`= y.`id` AND y.`status`='1' AND x.`hierarchy_level`='1' UNION ALL SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id` AND y.`status`='1' AND x.`hierarchy_level`='1'");

  while($prfq=mysqli_fetch_object($result1)){
$deptID[] = $prfq->empID;


        }  
  
  if (in_array($_SESSION['ERP_SESS_ID'], $deptID)) {
   $empID = $_SESSION['ERP_SESS_ID']; 

     if($unionJoin == 'yes'){ $result .= ' UNION ALL ';}

          
          $result .= "(SELECT x.*, a.`fullname`, k.`dept_name`,l.`lname` FROM  `hr_department` k, `hr_location` l,(SELECT k.`id`, k.`fullname`, z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` = 0 AND z.`emp_name` = k.`id` AND z.`dept_head` = '$empID' UNION ALL SELECT k.`id`, k.`fullname`,z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` <> 0 AND k.`mstr_ref_id` = z.`ref_id` AND z.`dept_head` = '$empID') AS a, `fin_fnf` x  LEFT JOIN `hr_fnf_deptentry` m ON x.`id`=m.`resig_id` WHERE x.`emp`=a.`id` AND a.`department_id` = k.`id` AND a.`location_id`=l.`id` AND x.`closing_status`='0' AND (m.`dept_clearance`='no' OR m.`dept_clearance` is null)  ORDER BY `created_on` DESC)";

          $unionJoin = 'yes';

  }
$adminID = array("55"); //--------------------- Setting Up the user id's for Admin.
  if (in_array($_SESSION['ERP_SESS_ID'], $adminID)) { 

   if($unionJoin == 'yes'){ $result .= ' UNION ALL ';}       

    $result .= "(SELECT x.*, a.`fullname`, k.`dept_name`,l.`lname` FROM  `hr_department` k, `hr_location` l,(SELECT k.`id`, k.`fullname`, z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` = 0 AND z.`emp_name` = k.`id` UNION ALL SELECT k.`id`, k.`fullname`,z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` <> 0 AND k.`mstr_ref_id` = z.`ref_id` ) AS a, `fin_fnf` x  LEFT JOIN `hr_fnf_adminentry` m ON x.`id`=m.`resig_id` WHERE x.`emp`=a.`id` AND a.`department_id` = k.`id` AND a.`location_id`=l.`id` AND x.`closing_status`='0' AND (m.`admin_clearance`='no' OR m.`admin_clearance` is null)  ORDER BY `created_on` DESC)";
     $unionJoin = 'yes';

  }
$financeID = array("584"); //--------------------- Setting Up the user id's for Finance.
  if (in_array($_SESSION['ERP_SESS_ID'], $financeID)) {  

   if($unionJoin == 'yes'){ $result .= ' UNION ALL ';}      

    $result .= "(SELECT x.*, a.`fullname`, k.`dept_name`,l.`lname` FROM  `hr_department` k, `hr_location` l,(SELECT k.`id`, k.`fullname`, z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` = 0 AND z.`emp_name` = k.`id` UNION ALL SELECT k.`id`, k.`fullname`,z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` <> 0 AND k.`mstr_ref_id` = z.`ref_id` ) AS a, `fin_fnf` x  LEFT JOIN `hr_fnf_financeentry` m ON x.`id`=m.`resig_id` WHERE x.`emp`=a.`id` AND a.`department_id` = k.`id` AND a.`location_id`=l.`id` AND x.`closing_status`='0' AND (m.`fin_clearance`='no' OR m.`fin_clearance` is null)  ORDER BY `created_on` DESC)";

      $unionJoin = 'yes';
  }

 $supadminID = array("1","12","42"); //--------------------- Setting Up the user id's for Super Admin.
  if (in_array($_SESSION['ERP_SESS_ID'], $supadminID)) {    

   if($unionJoin == 'yes'){ $result .= ' UNION ALL ';}    

        $result .= "(SELECT x.*, a.`fullname`, k.`dept_name`,l.`lname` FROM  `hr_department` k, `hr_location` l,(SELECT k.`id`, k.`fullname`, z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` = 0 AND z.`emp_name` = k.`id` UNION ALL SELECT k.`id`, k.`fullname`,z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` <> 0 AND k.`mstr_ref_id` = z.`ref_id` ) AS a, `fin_fnf` x  LEFT JOIN `hr_fnf_hrentry` m ON x.`id`=m.`resig_id` LEFT JOIN `hr_fnf_deptentry` n ON x.id=n.`resig_id` LEFT JOIN `hr_fnf_adminentry` o ON x.`id`=o.`resig_id` LEFT JOIN `hr_fnf_financeentry` p ON x.`id`=p.`resig_id` LEFT JOIN `hr_fnf_supadmentry` q ON x.`id`=q.`resig_id` WHERE x.`emp`=a.`id` AND a.`department_id` = k.`id` AND a.`location_id`=l.`id` AND x.`closing_status`='0' AND m.hr_clearance='yes' AND n.dept_clearance='yes' AND o.admin_clearance='yes' AND p.fin_clearance='yes' AND (q.sa_clearance='no' OR q.sa_clearance is null) ORDER BY `created_on` DESC)";        
  
  }

  $result = 'SELECT u.* FROM ('.$result.') AS u GROUP BY u.`emp`';
		   $b = 1;

		   $qry = mysqli_query($con,$result);

    while($fetch=mysqli_fetch_object($qry))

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
						
						                                     <a href="../hr/fnfsettlement_appr_entry.php?id=<?php echo $fetch->id; ?>&memp_id=<?php echo $fetch->emp; ?>&srvc_id=<?php echo $fetch->srvc_reg_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>

					                                     </td>

			                                             </tr>

<?php $b++; } ?>

                                                   </tbody>

                                                  </table>
                                    
                                                </div><!-- Table responsive tag-->

                                        </div><!--Panel body-->
                               </div><!--col-12-->
                
                           </div><!--Row-->

                    <!-- /#page-wrapper --></div>