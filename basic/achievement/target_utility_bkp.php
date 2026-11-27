<?php 
require_once('../auth.php');
require_once('../config.php'); 
require_once('dbFun.php'); 
$db = new Dbfun($con);

$action = $_POST['action'];
if (isset($action) && $action == "getempdata") {
    $empid = $_POST["empID"];
    $res1 = mysqli_query($con, "SELECT b.designation,b.fullname, a.department_id, a.position, a.location_id, c.dept_name,d.lname FROM hr_employee_service_register a, mstr_emp b, hr_department c, hr_location d WHERE (a.ref_id=0 AND a.emp_name='$empid' AND b.id='$empid' AND a.department_id=c.id AND a.location_id=d.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id AND b.id='$empid');");
    $row1 = mysqli_fetch_assoc($res1);
    echo json_encode($row1);
}
else if (isset($action) && $action == "addAchMaster") {
    $name = $_POST["name"];
    $table = $_POST["table"];
    //$table="target_mstr_grade";
    $isDuplicate = $db->chkAchMasterDupByVal($table,$name);
    if($isDuplicate>0)echo 3;//Duplicate
    else{
        $lastinsertid = $db->addAchMaster($table,$name);
        if($lastinsertid>0)echo 1;//success
        else echo 2;//failed
    }        
}
else if (isset($action) && $action == "addAchMaster2") {
    $para = $_POST["para"];
    $name = $_POST["name"];
    $table = $_POST["table"];
    $zone = $_POST["zone"];
    //$table="target_mstr_grade";
    $isDuplicate = $db->chkAchMasterDupByVal($table,$name);
    if($isDuplicate>0)echo 3;//Duplicate
    else{
        if($para==3){
            $state = $_POST["state"];
            $lastinsertid = $db->addAchMaster2($table,$name,$zone,$state);
        }else{
            $lastinsertid = $db->addAchMaster2($table,$name,$zone);
        }
        
        if($lastinsertid>0)echo 1;//success
        else echo 2;//failed
    }        
}
else if (isset($action) && $action == "getAchMasterList") {
    $table = $_POST["table"];
    $gradearray = $db->getAchMasterAllValues($table);
    if($gradearray && count($gradearray)>0) {
      foreach($gradearray as $gradeid => $gradename) {
        $sl++; ?>
          <tr>
              <td><?=$sl?></td>
              <td><?=$gradename?></td>
              <td><strong style="color:green">Active</strong> </td>
              <td>
                  <input type="button" value="Edit" class="btn btn-xs btn-primary" onclick="editMaster(<?=$gradeid?>)" data-toggle="modal" data-target="#myModal">
                  <input type="button" value="Delete" class="btn btn-xs btn-danger" onclick="deleteMaster(<?=$gradeid?>)">
              </td>
          </tr>
      <?php }
    }  
}
else if (isset($action) && $action == "getAchMasterList2") {
    //$table = $_POST["table"];
    $sl=0;
    $statearray = $db->getAchMasterStateValues();
    //echo"<pre>";print_r($statearray);echo"</pre>";
    if(count($statearray) > 0) {
        foreach($statearray as $zonename => $zonedtls) {
            $cntstdtls=count($zonedtls);
            $rwspn=0;
            foreach($zonedtls as $state_id => $statename) {
                $sl++; 
                $rwspn++; 
                ?>
                  <tr>
                      <td><?=$sl?></td>
                      <td><?=$statename?></td>
                      <td><strong style="color:green">Active</strong> </td>
                      <td>
                          <input type="button" value="Edit" class="btn btn-xs btn-primary" onclick="editMaster(<?=$state_id?>)" data-toggle="modal" data-target="#myModal">
                          <input type="button" value="Delete" class="btn btn-xs btn-danger" onclick="deleteMaster(<?=$state_id?>)">
                      </td>
                      <?php if($rwspn==1){ ?>
                        <td rowspan="<?=$cntstdtls?>"><?=$zonename?></td>
                      <?php } ?>
                  </tr>
            <?php }
        }
    }  
}
else if (isset($action) && $action == "getAchMasterList3") {
    //$table = $_POST["table"];
    $sl=0;
    $districtarray = $db->getAchMasterDistValues();
    //echo"<pre>";print_r($districtarray);echo"</pre>";
    //echo"<br>statecnt=".count($districtarray);

    foreach ($districtarray as $zonename => $zonedtls) {
        //echo $zonename." has ".count($zonedtls). " elements<br>";
        $discont=0;
        foreach($zonedtls as $statename => $statedtls) {
            $discont+=count($statedtls);
        }
        $cntarry[$zonename]=$discont;
    }

    if(count($districtarray) > 0) {
        foreach($districtarray as $zonename => $zonedtls) {
            //$cntst=count($zonedtls);
            $totdis=$cntarry[$zonename];
            //echo"<br>conut=".$totdis;
            $rwspn2=0;
            foreach($zonedtls as $statename => $statedtls) {
                $cntdis=count($statedtls);
                $rwspn=0;                                                        
                foreach($statedtls as $district_id => $districtname) {
                    $sl++; 
                    $rwspn++;
                    $rwspn2++; 
                    ?>
                    <tr>
                        <td><?=$sl?></td>
                        <td><?=$districtname?></td>
                        <td><strong style="color:green">Active</strong> </td>
                        <td>
                            <input type="button" value="Delete" class="btn btn-xs btn-danger" onclick="deleteMaster(<?=$district_id?>)">
                        </td>
                        <?php if($rwspn==1){ ?>
                            <td rowspan="<?=$cntdis?>"><?=$statename?></td>
                        <?php }
                        if($rwspn2==1){ ?>
                            <td rowspan="<?=$totdis?>"><?=$zonename?></td>
                        <?php } ?>
                    </tr>
                <?php }

            }
        }
    }  
}else if (isset($action) && $action == "getzonestate") {
    $zone_id = $_POST["zone_id"];
    //echo"zone_id=".$zone_id;
    $statearray = $db->getZoneStates($zone_id);
    //echo"array=<pre>";print_r($statearray);echo"</pre>";
    if(count($statearray) > 0) { ?>
        <option value="">Select State</option>
        <?php foreach($statearray as $state_id => $statename) { ?>
            <option value="<?=$state_id?>"><?=$statename?></option>
        <?php }
    }  
}else if (isset($action) && $action == "deleteMaster") {
    $id = $_POST["id"];
    $table = $_POST["table"];
    $del = $db->dletemstr($table,$id);    
    if($del)echo 1;
    else echo 0;
    exit(); 
}else if (isset($action) && $action == "editMaster") {
    $id = $_POST["id"];
    $table = $_POST["table"];
    //$type = $_POST["type"];
    $editvalue=$db->getAchMasterValueById($table,$id);
    echo $editvalue;exit();
}else if (isset($action) && $action == "updateMaster") {
    //print_r($_POST);exit();
    $editid = $_POST["editid"];
    $table = $_POST["table"];
    $editname = $_POST["editname"];
    $isdup=$db->shownamefromidAlt("COUNT(id)",$table,"id!=$editid AND name='$editname'");
    if($isdup==0){
        $update=$db->updateAchMaster($table,$editname,$editid);
        if($update)echo 1;
        else echo 2;
    }else echo 3;
    exit();
}

//---------
else if (isset($action) && $action == "addSettingMaster") {
    
    $title = $_POST["title"];
    $code=$_POST['code'];
    $value = $_POST["value"];
    $table = $_POST["table"];
    //$table="target_mstr_grade";
    $isDuplicate = $db->chkSettingMasterDupByVal($table,$title,$value,$code);
    if($isDuplicate>0)echo 3;//Duplicate
    else{
        $lastinsertid = $db->addSettingMaster($table,$title,$value,$code);
        if($lastinsertid>0)echo 1;//success
        else echo 2;//failed
    }        
}
else if (isset($action) && $action == "editSettingMaster") {
    $id = $_POST["id"];
    $table = $_POST["table"];
    //$type = $_POST["type"];
    $editvalue=$db->getSettingMasterValueById($table,$id);
    echo $editvalue;exit();
}else if (isset($action) && $action == "updateMaster2") {
    //print_r($_POST);exit();
    $editid = $_POST["editid"];
    $table = $_POST["table"];
    $editname = $_POST["editname"];
    //$title=$_POST['title'];
    //$value=$_POST['value'];
    $isdup=$db->shownamefromidAlt("COUNT(id)",$table,"id!=$editid AND value='$editname'");
    if($isdup==0){
        $update=$db->updateSettingMaster($table,$editname,$editid,$value,$title);
        if($update)echo 1;
        else echo 2;
    }else echo 3;
    exit();
}
else if (isset($action) && $action == "deleteMaster") {
    $id = $dtls["id"];
    $table = $dtls["table"];
    $del = $db->dletemstr($table,$id);    
    if($del)echo 1;
    else echo 0;
    exit(); 
}
else if (isset($action) && $action == "getSettingMasterList") {
    $table = $_POST["table"];
    $settingarray = $db->getsettingMasterAllValues($table);
    if($settingarray && count($settingarray)>0) {
      foreach($settingarray as $dtls) {
        //foreach($settingarray as $settingid => $settingvalue) {
        $id=$dtls['id'];
        $title=$dtls['title'];
        $code=$dtls['code'];
        $value=$dtls['value'];
        $sl++; ?>
          <tr>
              <td><?=$sl?></td>
              <td><?=$title?></td>
              <td><?=$code?> </td>
              <td><?=$value?> </td>
              <td>
                  <input type="button" value="Edit" class="btn btn-xs btn-primary" onclick="editMaster(<?=$id?>)" data-toggle="modal" data-target="#myModal">
                  <input type="button" value="Delete" class="btn btn-xs btn-danger" onclick="deleteMaster(<?=$id?>)">
              </td>
          </tr>
      <?php //}
    }  
}
}

//----------


?>