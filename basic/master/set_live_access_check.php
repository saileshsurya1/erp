<?php include ("../config.php"); ?>
<?php
if ($_POST['empID'] && $_POST['role'] == '0')
{
    $empId = $_POST['empID'];
    
    

               
    
        $res = array();        
        $result = mysqli_query($con, "SELECT * FROM `master_live_menu`  ORDER BY `parent_id`, `position`");
        while ($fetch = mysqli_fetch_object($result))
        {
            
            $lastId = $fetch->id;
            $acc_type = $_POST['chk' . $lastId];
            if($acc_type!=1){$acc_type=0;}
            $mnu_list = array("mnuID" => $lastId, "accType" =>$acc_type);
            array_push($res, $mnu_list);
        }
        $mnu_serlz = serialize($res);
        $sql = mysqli_query($con, "SELECT * FROM `master_live_emp_mnu_access` WHERE `emp_id`='$empId' ");
        $cunt = mysqli_num_rows($sql); 
        if($cunt>0){
        $query1 = "UPDATE `master_live_emp_mnu_access` SET `mnu_id` = '$mnu_serlz' WHERE `emp_id` = '$empId'"; 
    }else{
        $query1 = "INSERT INTO `master_live_emp_mnu_access` (`mnu_id`,`emp_id`, `status`) VALUES ('$mnu_serlz','$empId','1')";
    }
        $sql1 = mysqli_query($con, $query1);
    
    echo '<script>location.href="getassignlivemnudetails.php?id='.$empId.'&msg=1"</script>';
}
else if ($_POST['empID'])
{
    $empId = $_POST['empID'];
    $roleId = $_POST['role'];
    $sql = mysqli_query($con, "DELETE FROM `master_live_emp_mnu_access` WHERE `emp_id`='$empId' ");

    $sql1 = mysqli_query($con, "UPDATE `hr_employee_service_register` SET `access_type` = '$roleId' WHERE `id`= '$empId'");                 
    
        $res = array();        
        $result = mysqli_query($con, "SELECT * FROM `master_live_menu`  ORDER BY `parent_id`, `position`");
        while ($fetch = mysqli_fetch_object($result))
        {
            
            $lastId = $fetch->id;
            $acc_type = $_POST['chk' . $lastId];
            if($acc_type!=1){$acc_type=0;}
            $mnu_list = array("mnuID" => $lastId, "accType" =>$acc_type);
            array_push($res, $mnu_list);
        }
        $mnu_serlz = serialize($res);
        $query1 = "INSERT INTO `master_live_emp_mnu_access` (`mnu_id`,`emp_id`, `status`) VALUES ('$mnu_serlz','$empId','1')";
        $sql1 = mysqli_query($con, $query1);
    
    echo '<script>location.href="getassignlivemnudetails.php?id='.$empId.'&msg=1"</script>';
}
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
        $sql = mysqli_query($con, "SELECT * FROM `master_live_emp_mnu_access` WHERE `emp_id`='$empId' ");
        $cunt = mysqli_num_rows($sql); 
        if($cunt>0){
        $query1 = "UPDATE `master_live_emp_mnu_access` SET `dept_id` = '$mnu_serlz' WHERE `emp_id` = '$empId'"; 
    }else{
        $query1 = "INSERT INTO `master_live_emp_mnu_access` (`dept_id`,`emp_id`, `status`) VALUES ('$mnu_serlz','$empId','1')";
    }
        $sql1 = mysqli_query($con, $query1);
    
    
    echo '<script>location.href="getassignlivedeptdetails.php?id='.$empId.'&msg=1"</script>';
}
else if($_POST['deptid'])
{

    $deptid = $_POST['deptid'];
    
    $sql = mysqli_query($con, "DELETE FROM `master_live_menu_access` WHERE `dept_id`='$deptid' ");    
    $acc = mysqli_query($con, "SELECT * FROM hr_mstr_accesstype WHERE `id`!='0'");    
    while ($acc_ftch = mysqli_fetch_object($acc))
    {
        $res = array();
        $role = $acc_ftch->id;
        $result = mysqli_query($con, "SELECT * FROM `master_live_menu`  ORDER BY `parent_id`, `position`");
        while ($fetch = mysqli_fetch_object($result))
        {
            
            $lastId = $fetch->id;
            $acc_type = $_POST['chk' . $role . $deptid . $lastId];
            if($acc_type!=1){$acc_type=0;}
            $mnu_list = array("mnuID" => $lastId, "accType" =>$acc_type);
            array_push($res, $mnu_list);
        }
        $mnu_serlz = serialize($res);
        $query1 = "INSERT INTO `master_live_menu_access` (`mnu_id`,`dept_id`,`role`, `status`) VALUES ('$mnu_serlz','$deptid','$role','1')";
        $sql1 = mysqli_query($con, $query1);
    }
    echo '<script>location.href="mnglivemenuaccess.php?msg=1"</script>';
    
}
else
{

    
    $sql = mysqli_query($con, "DELETE FROM `master_live_menu_access` WHERE `dept_id`='0' ");    
    
        $res = array();
        
        $result = mysqli_query($con, "SELECT * FROM `master_live_menu`  ORDER BY `parent_id`, `position`");
        while ($fetch = mysqli_fetch_object($result))
        {
            
            $lastId = $fetch->id;
            $acc_type = $_POST['chk' . $lastId];
            if($acc_type!=1){$acc_type=0;}
            $mnu_list = array("mnuID" => $lastId, "accType" =>$acc_type);
            array_push($res, $mnu_list);
        }
        $mnu_serlz = serialize($res);
        $query1 = "INSERT INTO `master_live_menu_access` (`mnu_id`,`dept_id`,`status`) VALUES ('$mnu_serlz','0','1')";
        $sql1 = mysqli_query($con, $query1);
    
    echo '<script>location.href="mnglivemenuaccess.php?msg=1"</script>';

}


?>
