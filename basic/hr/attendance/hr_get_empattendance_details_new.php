<?php

/*
::Page Nomenclature::

            # Module Name: HR
            # Page Name: hr_yearly_attreport_view.php
            # About Page: This page is used to fetch employee data with attendance data for AJAX call .
        
            # Creation By: Sradha Suman Behera
            # Creation Date: 2021-12-28 

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): 
            # Database Tables: mstr_emp,hr_employee_service_register
*/

 ?>
<?php require_once('../../config.php'); ?>

<?php


 if( isset( $_POST['user_name'] ) )
{
 
        $name = $_POST['user_name'];
       
        $qry = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$name'");
        $res = mysqli_fetch_object($qry);
        $a = $res->mstr_ref_id;
    
        if($a == 0){
			
    $resg_ftchfrmdata = mysqli_query($con, "SELECT y.id,y.date_of_joining, y.department_id, y.location_id, y.position, y.employee_id, z.dept_name, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id=z.id AND y.location_id=k.id AND  x.id='$name'");
  $resg_mstrdata =mysqli_fetch_object($resg_ftchfrmdata);
          
        } else {
          
    $resg_ftchfrmdata = mysqli_query($con, "SELECT y.id,y.date_of_joining, y.department_id, y.location_id, y.position, y.employee_id,z.dept_name, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id=z.id AND y.location_id=k.id AND y.ref_id='$a'");
  $resg_mstrdata =mysqli_fetch_object($resg_ftchfrmdata);
	
   
        }
       
     $joindt       =   $resg_mstrdata->date_of_joining;
     $arr        =   explode('-',$joindt);
     $cnvrtdt    =   $arr[2].'-'.$arr[1].'-'.$arr[0];
        //query to fetch master data
echo json_encode(['srvcreg_id'=>$resg_mstrdata->id,'doj'=>$cnvrtdt,'dept_id'=>$resg_mstrdata->department_id,'loc_id'=>$resg_mstrdata->location_id,'department'=>$resg_mstrdata->dept_name,'location'=>$resg_mstrdata->lname,'position'=>$resg_mstrdata->position,'employee_id'=>$resg_mstrdata->employee_id]);
   
    
} 
?>