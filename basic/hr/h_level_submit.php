<?php include ("../config.php"); ?>
<?php
$verifykey = 0;
 //print_r(($_REQUEST['h_level'])); 
 foreach($_REQUEST["srvc_id"] as $value){//------loop for checked data
  
      $h_level = $_REQUEST['h_level'][$verifykey];
     
      $access_type = $_REQUEST['access_type'][$verifykey];
      $reporting_person = $_REQUEST['reporting_person'][$verifykey];
      $vertical_head = $_POST['vrtclhead'];
 
  $assign_hl=mysqli_query($con,"UPDATE `hr_employee_service_register` SET `hierarchy_level`='$h_level', `access_type`='$access_type',`reporting_person` = '$reporting_person', `vertical_head`='$vertical_head'  WHERE `id`='$value'");
    
 //added by smita mishra...dt:15/03/2022...for updating in promotion table...start... 
 echo "SELECT ref_id, emp_name FROM `hr_employee_service_register` WHERE id='$value'";
 $gt_id = mysqli_query($con,"SELECT ref_id, emp_name FROM `hr_employee_service_register` WHERE id='$value'");
 $ftch_id = mysqli_fetch_object($gt_id);
 $emp_name= $ftch_id->emp_name;
 $ref_id = $ftch_id->ref_id;
 $dptmnt = $_POST['dept'];
 //TO UPDATE VERTICAL HEAD IN 'hr_employee_service_register_demo_promot' TABLE(Promotion Section)... 
     if($ref_id == '0'){
      

        $assign_hl1=mysqli_query($con,"UPDATE `hr_employee_service_register_demo_promot` SET `vert_head`='$vertical_head' WHERE `emp_name`='$emp_name' AND `department_id`='$dptmnt'");
     } else if($ref_id != '0'){
        //echo "UPDATE `hr_employee_service_register_demo_promot` SET `vert_head`='$vertical_head' WHERE `ref_id`='$ref_id' AND `department_id`='$dptmnt'";
        $assign_hl1=mysqli_query($con,"UPDATE `hr_employee_service_register_demo_promot` SET `vert_head`='$vertical_head' WHERE `ref_id`='$ref_id' AND `department_id`='$dptmnt'");
 
     }
//To update vertical head in 'hr_employee_service_register_demo_transfer' table.....
    if($ref_id == '0'){
		$assign_hl1=mysqli_query($con,"UPDATE `hr_employee_service_register_demo_transfer` SET `vert_head`='$vertical_head' WHERE `emp_name`='$emp_name' AND `department_id`='$dptmnt'");
	 } else if($ref_id != '0'){
		$assign_hl1=mysqli_query($con,"UPDATE `hr_employee_service_register_demo_transfer` SET `vert_head`='$vertical_head' WHERE `ref_id`='$ref_id' AND `department_id`='$dptmnt'");
 
	 }
//TO UPDATE VERTICAL HEAD IN 'hr_employee_service_register_demo' TABLE(Leave Assignment Section)...
     if($ref_id == '0'){
		$assign_hl1=mysqli_query($con,"UPDATE `hr_employee_service_register_demo` SET `vrticl_hd`='$vertical_head' WHERE `emp_name`='$emp_name' AND `department_id`='$dptmnt'");
	 } else if($ref_id != '0'){
		$assign_hl1=mysqli_query($con,"UPDATE `hr_employee_service_register_demo` SET `vrticl_hd`='$vertical_head' WHERE `ref_id`='$ref_id' AND `department_id`='$dptmnt'");
 
	 }
//added by smita mishra...dt:15/03/2022...for updating in promotion table...end... 
 /*
 
 
     if($ref_id == '0'){
        $assign_hl1=mysqli_query($con,"UPDATE `hr_employee_service_register_demo` SET `vrticl_hd`='$vertical_head' WHERE `emp_name`='$emp_name' AND `department_id`='$dptmnt'");
     } else if($ref_id != '0'){
        $assign_hl1=mysqli_query($con,"UPDATE `hr_employee_service_register_demo` SET `vrticl_hd`='$vertical_head' WHERE `ref_id`='$ref_id' AND `department_id`='$dptmnt'");
 
     }*/
$verifykey++; 
}
    
      $dept = $_POST['dept'];
     $assign_vhead=mysqli_query($con,"UPDATE `hr_department` SET `vertical_head`='$vertical_head' WHERE `id`='$dept'");
     //echo 1;



 //-----------------------------------------Department head updation part.

    $cdate = date('Y-m-d');
    $ftchdpthdid = mysqli_query($con,"SELECT y.id as emp_id FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='$dept' AND x.hierarchy_level='1' UNION (SELECT y.id as emp_id FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='$dept' AND x.hierarchy_level='1')");
    //echo mysqli_error($con);
    //echo "SELECT y.id as emp_id FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='$dept' AND x.hierarchy_level='1' UNION (SELECT y.id as emp_id FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='$dept' AND x.hierarchy_level='1')";
    $ftchdpthdidrs = mysqli_fetch_object($ftchdpthdid);
    
    $dptheadid = $ftchdpthdidrs->emp_id;
    //echo $dptheadid;
    $updtsrvcregtbl = mysqli_query($con,"UPDATE `hr_employee_service_register` SET `dept_head`='$dptheadid' WHERE `department_id`='$dept'");
    //echo mysqli_error($con);
   /* $ftchidfrupdt = mysqli_query($con,"SELECT x.id  FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='$dept' UNION (SELECT x.id FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='$dept')");
    while($ftchidfrupdtrs = mysqli_fetch_object($ftchidfrupdt))
    {*/
        //$updtsrvcregtbl = mysqli_query($con,"UPDATE `hr_employee_service_register` SET `dept_head`='$dptheadid' WHERE `department_id`='$dept' AND `id`='$ftchidfrupdtrs->id'");
    /*}
    echo mysqli_error($con);*/

    $updtsrvcregdemotbl = mysqli_query($con,"UPDATE `hr_employee_service_register_demo` SET `dept_head`='$dptheadid' WHERE `department_id`='$dept'");
    $updtsrvcregdemoprmttbl = mysqli_query($con,"UPDATE `hr_employee_service_register_demo_promot` SET `dept_head`='$dptheadid' WHERE `department_id`='$dept'");
    $updtsrvcregincrmnttbl = mysqli_query($con,"UPDATE `hr_employee_service_register_increment` SET `dept_head`='$dptheadid' WHERE `department_id`='$dept'");
    $updtsrvcregtrnsfrtbl = mysqli_query($con,"UPDATE `hr_employee_service_register_demo_transfer` SET `dept_head`='$dptheadid' WHERE `department_id`='$dept'");
 
 
    ?>