
<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['s_nm'])) {

 $nm = $_POST['s_nm'];

   $result = mysqli_query($con, "SELECT * FROM `hr_employee_service_register` WHERE `emp_name`='$nm' AND `status`='1' LIMIT 1");
    if(mysqli_num_rows($result) > 0) 
    {
      $row = mysqli_fetch_object($result);
     $empid = $row->employee_id;
     $empdpt = $row->department_id;
    }else{
      $result = mysqli_query($con, "SELECT * FROM `hr_employee_service_register` WHERE `id`='$nm' AND `status`='1' LIMIT 1");
      $row = mysqli_fetch_object($result);
     $empid = $row->employee_id;
     $empdpt = $row->department_id;
    }

  if ($empid=='') {
    $empcode="NA";
  }else{
    $empcode=$empid;
  }
//############################  empdepthd ##############
  if ($empdpt=="14"){
    $dphresult = mysqli_query($con,"SELECT x.id, x.ref_id, x.emp_name, x.position, x.location_id, x.hierarchy_level, x.access_type, x.reporting_person,x.department_id, y.lname, y.loc_type FROM hr_employee_service_register x, hr_location y WHERE x.location_id=y.id AND x.department_id= '6' AND hierarchy_level='1' AND (x.addnl_lst_wrking_dt = '0000-00-00')");
  }else{
    $dphresult = mysqli_query($con,"SELECT x.id, x.ref_id, x.emp_name, x.position, x.location_id, x.hierarchy_level, x.access_type, x.reporting_person,x.department_id, y.lname, y.loc_type FROM hr_employee_service_register x, hr_location y WHERE x.location_id=y.id AND x.department_id= '$empdpt' AND hierarchy_level='1' AND (x.addnl_lst_wrking_dt = '0000-00-00')");
  }
  //echo "SELECT x.id, x.ref_id, x.emp_name, x.position, x.location_id, x.hierarchy_level, x.access_type, x.reporting_person,x.department_id, y.lname, y.loc_type FROM hr_employee_service_register x, hr_location y WHERE x.location_id=y.id AND x.department_id= '$empdpt' AND hierarchy_level='1' AND (x.addnl_lst_wrking_dt = '0000-00-00')";
$fetch=mysqli_fetch_object($dphresult);
if(mysqli_num_rows($dphresult) > 0) 
    {
      if($fetch->ref_id != 0){
        $empdepthdid = $fetch->id; 
        $empdepthd = $fetch->emp_name; 
        } else{
        $ftchnmqry = mysqli_query($con, "SELECT id,fullname FROM mstr_emp WHERE id='$fetch->emp_name'");
        $ftchnmres = mysqli_fetch_object($ftchnmqry);
         $empdepthdid = $ftchnmres->id;
         $empdepthd = $ftchnmres->fullname;
      }
    }else{

        $ftchnmqry = mysqli_query($con, "SELECT * FROM hr_department WHERE id='$empdpt'");
        $ftchnmres = mysqli_fetch_object($ftchnmqry);
        $vetdepthd = $ftchnmres->vertical_head;
        $sqlqwerty=mysqli_query($con,"SELECT id,fullname from `mstr_emp` WHERE id='$vetdepthd'");
        $fetchqwerty=mysqli_fetch_object($sqlqwerty);
        $empdepthdid=mysqli_fetch_object($sqlqwerty);
        $empdepthd = $fetchqwerty->fullname;
    }


  //#####################################  emptype ########
  $result = mysqli_query($con, "SELECT * FROM `hr_employee_service_register` WHERE `emp_name`='$nm' AND `status`='1' LIMIT 1");
    if(mysqli_num_rows($result) > 0) 
    {
      $row = mysqli_fetch_object($result);
      $location_id = $row->location_id; 
      $department = $row->department_id; 
    }else{
      $result = mysqli_query($con, "SELECT * FROM `hr_employee_service_register` WHERE `id`='$nm' AND `status`='1' LIMIT 1");
      $row = mysqli_fetch_object($result);
      $location_id = $row->location_id; 
      $department = $row->department_id; 
    }
    $sql=mysqli_query($con, "SELECT id,loc_type from hr_location where id='$row->location_id' and status='1'");
    $data=mysqli_fetch_object($sql);
    $ltype= $data->loc_type;   
    if($ltype =='office')
    {
    $emptype="Office Employee";
    }else{
    $emptype="Site Employee";
    } 
   // echo $empcode.'*'.$empdepthd.'*'.$emptype.'*'.$empdepthdid.'*'.$department.'*'.$location_id;
    echo $empcode.'*'.$empdepthd.'*'.$emptype.'*'.$department.'*'.$location_id.'*'.$empdepthdid;
}  ?>
<?php
  if(isset($_POST['c_nm'])) {
    $nm = $_POST['c_nm'];
    $e_type = $_POST['e_type'];
    if ($e_type=="Site Employee") {
    $result = mysqli_query($con, "SELECT * FROM `hr_employee_service_register` WHERE `emp_name`='$nm' AND `status`='1' LIMIT 1");
      if(mysqli_num_rows($result) > 0) 
      {
        $row = mysqli_fetch_object($result);
       $empid = $row->employee_id;
       $empdpt = $row->department_id;
      }else{
        $result = mysqli_query($con, "SELECT * FROM `hr_employee_service_register` WHERE `id`='$nm' AND `status`='1' LIMIT 1");
        $row = mysqli_fetch_object($result);
       $empid = $row->employee_id;
       $empdpt = $row->department_id;
      }

      if ($empdpt=="14"){
      $result = mysqli_query($con,"SELECT x.id, x.ref_id, x.emp_name, x.position, x.location_id, x.hierarchy_level, x.access_type, x.reporting_person,x.department_id, y.lname, y.loc_type FROM hr_employee_service_register x, hr_location y WHERE x.location_id=y.id AND x.department_id= '6' AND y.loc_type ='office' AND hierarchy_level!='1'AND (x.addnl_lst_wrking_dt = '0000-00-00')");
      }else{
      $result = mysqli_query($con,"SELECT x.id, x.ref_id, x.emp_name, x.position, x.location_id, x.hierarchy_level, x.access_type, x.reporting_person,x.department_id, y.lname, y.loc_type FROM hr_employee_service_register x, hr_location y WHERE x.location_id=y.id AND x.department_id= '$empdpt' AND y.loc_type ='office' AND hierarchy_level!='1'AND (x.addnl_lst_wrking_dt = '0000-00-00')");
      }
      while($fetch=mysqli_fetch_object($result))
              {
                if($fetch->ref_id != 0){
                  echo "<option value='".$fetch->id."'>".$fetch->emp_name."</option>";
              //echo $fetch->emp_name; 
              } else{
              $ftchnmqry = mysqli_query($con, "SELECT id,fullname FROM mstr_emp WHERE id='$fetch->emp_name'");
              $ftchnmres = mysqli_fetch_object($ftchnmqry);
               echo "<option value='".$ftchnmres->id."'>".$ftchnmres->fullname."</option>";
              //echo $ftchnmres->fullname;
              }
              }
    }else{
          echo "<option value='0'>NA</option>";
        }

  }
?>
