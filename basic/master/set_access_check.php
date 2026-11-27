<?php include ("../config.php"); ?>
<?php function MenuBulkEmp($menu, $con){
    $query = mysqli_query($con, "SELECT * FROM `master_menu` WHERE `status`='1' AND `url` = '0' AND `id`=" . $menu);
    $sql = mysqli_fetch_object($query);
    $mnu_list = array($sql->id);
    if (!$sql->id==0)
        { 
            $mnu_list1 = MenuBulkEmp($sql->parent_id, $con);
            if(!$mnu_list1==''){
            $mnu_list = array_merge($mnu_list, $mnu_list1);
            }
        }
        return $mnu_list;
}
//Personal Access
if ($_POST['empID'] && $_POST['role'] == '0')
{
    $empId = $_POST['empID'];
        $res = array();        
        $result = mysqli_query($con, "SELECT * FROM `master_menu`  ORDER BY `parent_id`, `position`");
        while ($fetch = mysqli_fetch_object($result))
        {
            $lastId = $fetch->id;
            $acc_type = $_POST['chk' . $lastId];
            if($acc_type!=1){$acc_type=0;}
            $mnu_list = array("mnuID" => $lastId, "accType" =>$acc_type);
            array_push($res, $mnu_list);
        }
        $mnu_serlz = serialize($res);
        $sql = mysqli_query($con, "SELECT * FROM `master_emp_mnu_access` WHERE `emp_id`='$empId' ");
        $cunt = mysqli_num_rows($sql); 
        if($cunt>0){
        $query1 = "UPDATE `master_emp_mnu_access` SET `mnu_id` = '$mnu_serlz' WHERE `emp_id` = '$empId'"; 
    }else{
       $query1 = "INSERT INTO `master_emp_mnu_access` (`mnu_id`,`dept_id`,`emp_id`, `status`) VALUES ('$mnu_serlz','','$empId','1')";
    }
        $sql1 = mysqli_query($con, $query1);
    
    echo '<script>location.href="getassignmnudetails.php?id='.$empId.'&msg=1"</script>';
}
//Bulk Employee wise Access
else if($_POST['allowMenuId']){
    $mnuID = $_POST['allowMenuId'];
    $result = mysqli_query($con, "SELECT * FROM `master_menu`  WHERE `id` = '$mnuID'");
    $fetch = mysqli_fetch_object($result);
    $empId = $_POST['assignemp'];
    $res = array(); 
    $arr10 = unserialize($fetch->restict_emp);
    if($arr10==''){
        $arr10 = array('');
    }
    $res1 = array_diff($arr10, $empId);
    $emp_serlz = serialize($res1);
   $query1 = "UPDATE `master_menu` SET `restict_emp` = '$emp_serlz' WHERE `id` = '$mnuID'";
      $sql1 = mysqli_query($con, $query1);
      $mnu_list1 = array($mnuID);
       $mnu_list2 = MenuBulkEmp($fetch->parent_id, $con);
       $mnu_list = array_merge($mnu_list2,$mnu_list1);
      foreach ($empId as $key => $value) {
         $query2 = mysqli_query($con, "SELECT * FROM `master_emp_mnu_access` WHERE `emp_id`='$value' ");
        $cunt = mysqli_num_rows($query2); 
        if($cunt>0){
        $sql2 = mysqli_fetch_object($query2);
        $arr11 = unserialize($sql2->mnu_id);
        if($arr11==''){$arr11=array();}
        
       foreach ($mnu_list as $key1 => $value1)
        {
          
          $index = array_search($value1, array_column($arr11, 'mnuID'));
          
         
           if ($index !== false) {
                //unset($arr11[$index]);
                array_splice($arr11, $index, '1');
            }
        $mnu_list1 = array("mnuID"=>$value1, "accType" =>'1');
        array_push($arr11,$mnu_list1); 
        }
        
        $mnu_serlz = serialize($arr11);
        $query1 = "UPDATE `master_emp_mnu_access` SET `mnu_id` = '$mnu_serlz' WHERE `emp_id` = '$value'";
        $sql1 = mysqli_query($con, $query1);
        
    }else{
        $arr11 = array();
        foreach ($mnu_list as $key1 => $value1)
        {
        $mnu_list1 = array("mnuID"=>$value1, "accType" =>'1');
        array_push($arr11,$mnu_list1);
        }
        $mnu_serlz = serialize($arr11);
       $query1 = "INSERT INTO `master_emp_mnu_access` (`mnu_id`,`dept_id`,`emp_id`, `status`) VALUES ('$mnu_serlz','','$value','1')";
       $sql1 = mysqli_query($con, $query1);
    }
                    
  }
  echo 1;
   // echo '<script>location.href="emp_menu_tracker.php?msg=2"</script>';
}
//Remove Bulk Employee Access
else if($_POST['menuId']){
    $mnuID = $_POST['menuId'];
    $empId = $_POST['choose_emp'];
    $res = array(); 
   foreach ($empId as $key3 => $value3) {
        array_push($res, $value3);
        $emp_serlz = serialize($res);
   } 
   $query1 = "UPDATE `master_menu` SET `restict_emp` = '$emp_serlz' WHERE `id` = '$mnuID'";
      $sql1 = mysqli_query($con, $query1);
      echo 1;
    //echo '<script>location.href="emp_menu_tracker.php?msg=1"</script>';
}
//When Change Role Type through Menu Access
else if ($_POST['empID'])
{
    $empId = $_POST['empID'];
    $roleId = $_POST['role'];
    $sql = mysqli_query($con, "DELETE FROM `master_emp_mnu_access` WHERE `emp_id`='$empId' ");
    $sql1 = mysqli_query($con, "UPDATE `hr_employee_service_register` SET `access_type` = '$roleId' WHERE `id`= '$empId'");
        $res = array();        
        $result = mysqli_query($con, "SELECT * FROM `master_menu`  ORDER BY `parent_id`, `position`");
        while ($fetch = mysqli_fetch_object($result))
        {
            $lastId = $fetch->id;
            $acc_type = $_POST['chk' . $lastId];
            if($acc_type!=1){$acc_type=0;}
            $mnu_list = array("mnuID" => $lastId, "accType" =>$acc_type);
            array_push($res, $mnu_list);
        }
        $mnu_serlz = serialize($res);
       $query1 = "INSERT INTO `master_emp_mnu_access` (`mnu_id`,`emp_id`, `status`) VALUES ('$mnu_serlz','$empId','1')";
        $sql1 = mysqli_query($con, $query1);
    echo '<script>location.href="getassignmnudetails.php?id='.$empId.'&msg=1"</script>';
}
//Special Menu Access
else if ($_POST['specialEmpID'])
{
    $empId = $_POST['specialEmpID'];
    $res = array();
        $result = mysqli_query($con, "SELECT * FROM `hr_department` WHERE id!='n\a'  ORDER BY `id`");
        while ($fetch = mysqli_fetch_object($result))
        {
            $res1 = array();
            $lastId = $fetch->id;            
            $acc = mysqli_query($con, "SELECT * FROM hr_mstr_accesstype WHERE `id`!='0'");    
            while ($acc_ftch = mysqli_fetch_object($acc))
            {            
            $acc_Id = $acc_ftch->id; 
            $acc_type = $_POST['chk' . $lastId . $acc_Id];
            if($acc_type!=1){$acc_type=0;}
            $role_list = array("roleID" => $acc_Id, "accType" =>$acc_type);
            array_push($res1, $role_list);
        }
        $dept_list = array("deptID"=> $lastId, 'role' => $res1);
        array_push($res, $dept_list);
    }
        $mnu_serlz = serialize($res);       
        $sql = mysqli_query($con, "SELECT * FROM `master_emp_mnu_access` WHERE `emp_id`='$empId' ");
        $cunt = mysqli_num_rows($sql); 
        if($cunt>0){
        $query1 = "UPDATE `master_emp_mnu_access` SET `dept_id` = '$mnu_serlz' WHERE `emp_id` = '$empId'"; 
    }else{
        $query1 = "INSERT INTO `master_emp_mnu_access` (`mnu_id`,`dept_id`,`emp_id`, `status`) VALUES ('','$mnu_serlz','$empId','1')";
    }
       $sql1 = mysqli_query($con, $query1);
    echo '<script>location.href="getassigndeptdetails.php?id='.$empId.'&msg=1"</script>';
}
//Department wise Menu Access
else if($_POST['deptid'])
{
    $deptid = $_POST['deptid'];
    $sql = mysqli_query($con, "DELETE FROM `master_menu_access` WHERE `dept_id`='$deptid' ");    
    $acc = mysqli_query($con, "SELECT * FROM hr_mstr_accesstype WHERE `id`!='0'");    
    while ($acc_ftch = mysqli_fetch_object($acc))
    {
        $res = array();
        $role = $acc_ftch->id;
        $result = mysqli_query($con, "SELECT * FROM `master_menu`  ORDER BY `parent_id`, `position`");
        while ($fetch = mysqli_fetch_object($result))
        {
            $lastId = $fetch->id;
            $acc_type = $_POST['chk' . $role . $deptid . $lastId];
            if($acc_type!=1){$acc_type=0;}
            $mnu_list = array("mnuID" => $lastId, "accType" =>$acc_type);
            array_push($res, $mnu_list);
        }
        $mnu_serlz = serialize($res);
        $query1 = "INSERT INTO `master_menu_access` (`mnu_id`,`dept_id`,`role`, `status`) VALUES ('$mnu_serlz','$deptid','$role','1')";
        $sql1 = mysqli_query($con, $query1);
    }
    echo '<script>location.href="mngmenuaccess.php?msg=1"</script>';
}
//General Menu Access
else
{
    $sql = mysqli_query($con, "DELETE FROM `master_menu_access` WHERE `dept_id`='0' ");
        $res = array();
        $result = mysqli_query($con, "SELECT * FROM `master_menu`  ORDER BY `parent_id`, `position`");
        while ($fetch = mysqli_fetch_object($result))
        {
            $lastId = $fetch->id;
            $acc_type = $_POST['chk' . $lastId];
            if($acc_type!=1){$acc_type=0;}
            $mnu_list = array("mnuID" => $lastId, "accType" =>$acc_type);
            array_push($res, $mnu_list);
        }
        $mnu_serlz = serialize($res);
        $query1 = "INSERT INTO `master_menu_access` (`mnu_id`,`dept_id`,`role`,`status`) VALUES ('$mnu_serlz','0','0','1')";
        $sql1 = mysqli_query($con, $query1);
    echo '<script>location.href="mngmenuaccess.php?msg=1"</script>';
}
?>