<?php 
require_once('../auth.php');
require_once('../config.php'); 
require_once('dbFun.php'); 
$db = new Dbfun($con);

$action = $_POST['action'];
if (isset($action) && $action == "getempdata") {
    $empid = $_POST["empID"];
    $res1 = mysqli_query($con, "SELECT b.designation, b.fullname, a.reporting_person, a.department_id, a.position, a.location_id, c.dept_name, d.lname FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id=a.ref_id)) LEFT JOIN hr_department c ON c.id=a.department_id LEFT JOIN hr_location d ON d.id=a.location_id WHERE b.id='$empid' AND b.status='1';");
    $row1 = mysqli_fetch_assoc($res1);
    $rep_per = $row1['reporting_person'];
    $d = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id=$rep_per");
    $row2 = mysqli_fetch_assoc($d);
    $rep_name = $row2['fullname'];

    $response = array(
        'designation' => $row1['designation'],
        'position' => $row1['position'],
        'fullname' => $row1['fullname'],
        'dept_name' => $row1['dept_name'],
        'lname' => $row1['lname'],
        'rep_id' => $row1['reporting_person'],
        'rep_name' => $rep_name
    );

    echo json_encode($response);

}
else if (isset($action) && $action == "getemplist") {
    $loc = $_POST["loc"];
    if($loc==1){
        $res1 = mysqli_query($con, "SELECT b.id,b.fullname FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) LEFT JOIN hr_location d ON d.id=a.location_id WHERE b.status='1' AND b.id>0 AND d.loc_type='office' AND d.status='1' ORDER BY b.fullname ASC");
    }
    else if($loc==2){ //site
        $res1 = mysqli_query($con, "SELECT b.id,b.fullname FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) LEFT JOIN hr_location d ON d.id=a.location_id WHERE b.status='1' AND b.id>0 AND d.loc_type='project' AND d.status='1' ORDER BY b.fullname ASC");
    }
    else if($loc==3){ //factory
        $res1 = mysqli_query($con, "SELECT b.id,b.fullname FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) LEFT JOIN hr_location d ON d.id=a.location_id WHERE b.status='1' AND b.id>0 AND d.loc_type='factory' AND d.status='1' ORDER BY b.fullname ASC");
    } 
    ?><option value="">Select Employee</option><?php
    if(mysqli_num_rows($res1)>0){
        while ($row1=mysqli_fetch_assoc($res1)) {
            $empid=$row1['id'];
            $fullname=$row1['fullname'];
            ?><option value="<?=$empid?>"><?=$fullname?></option><?php
        }
    }
}
else if (isset($action) && $action == "getofcprojlist") {
    $loc = $_POST["loc"];
    if($loc==1){
        $type="Office";
        $res1 = mysqli_query($con, "SELECT d.id,d.lname FROM hr_location d WHERE d.loc_type='office' AND d.status='1' ORDER BY d.lname ASC");
    }
    else if($loc==2){ //site
        $type="Project";
        $res1 = mysqli_query($con, "SELECT d.id,d.lname FROM hr_location d WHERE d.loc_type='project' AND d.status='1' ORDER BY d.lname ASC");
    }
    else if($loc==3){ //factory
        $type="Factory";
        $res1 = mysqli_query($con, "SELECT d.id,d.lname FROM hr_location d WHERE d.loc_type='factory' AND d.status='1' ORDER BY d.lname ASC");
    }
    ?><option value="">Select <?=$type?></option><?php
    if(mysqli_num_rows($res1)>0){
        while ($row1=mysqli_fetch_assoc($res1)) {
            $loid=$row1['id'];
            $lname=$row1['lname'];
            ?><option value="<?=$loid?>"><?=$lname?></option><?php
        }
    }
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
// this bewlow process of code is only for master uom entery 
else if (isset($_POST['action']) && $_POST['action'] == "addAchMaster1") {
    $tar_cat = $_POST['tar_cat'];
    $name = $_POST["name"];
    $table = $_POST["table"];

    $isDuplicate = $db->chkAchMasterDupByVal($table,$name);
    if($isDuplicate>0){
        echo 3; // Duplicate
    } else {
        $lastinsertid = $db->addAchMaster1($table, $tar_cat, $name);
        if($lastinsertid>0){
            echo 1; // Success
        } else {
            echo 2; // Failed
        }
    }        
}
// end master uom entery code funciton 
if (isset($action) && $action == "gettatdtls") {
    $compltndt = $_POST["compltndt"];
    $tstime = $_POST["tstime"];
    $tqnty = $_POST["tqnty"];
    $twc = $_POST["twc"];
    $tar_id = $_POST["tar_id"];
    $uommid=$_POST["uommid"];
    if($uommid==14){
        $compltndt=date("Y-m-d H:i:s",strtotime($compltndt));
        $ach_tat=0;
        $diff=strtotime($compltndt)-strtotime($tstime);
        $diffdays=ceil($diff / (60 * 60 * 24));
        $jsdata['diff']=ceil($diffdays);
        $ach_tat=$diffdays;
        $jsdata['ach']=$ach_tat;
        $jsdata['ageing']=round($diffdays-$tqnty);
        $tat_ach_cent=($tqnty/$diffdays)*100;
        if($diffdays<=$tqnty){
            $tat_wt_ach_cent=$twc;
        }
        else if($diffdays>$tqnty){
            $tat_wt_ach_cent=($tqnty*$twc)/$diffdays;
        }
        $tat_ach_cent=round($tat_ach_cent,2);
        $tat_wt_ach_cent=round($tat_wt_ach_cent,2);
        $jsdata['achcent']=$tat_ach_cent;
        $jsdata['wtachcent']=$tat_wt_ach_cent;
        $enjdta=json_encode($jsdata);
        echo $enjdta;
        exit();
    }
    else if($uommid==15){
    $compltndt = date("Y-m-d H:i:s", strtotime($compltndt));

    $ach_tat = 0;
    $diff = strtotime($compltndt) - strtotime($tstime);
    $diffhours = ceil($diff / (60 * 60));
    $jsdata['diff']=($diffhours);
    $ach_tat = $diffhours;
    
    $jsdata['ach'] = $ach_tat;
    $jsdata['ageing'] = $diffhours - $tqnty;
    $tat_ach_cent = ($tqnty / $diffhours) * 100;
    $tat_ach_cent=round($tat_ach_cent,2);
    
    if ($diffhours <= $tqnty) {
        $tat_wt_ach_cent = $twc;
    } else if ($diffhours > $tqnty) {
        $tat_wt_ach_cent = ($tqnty * $twc) / $diffhours;
        $tat_wt_ach_cent=round($tat_wt_ach_cent,2);
    }
    $tat_ach_cent=round($tat_ach_cent,2);
    $tat_wt_ach_cent=round($tat_wt_ach_cent,2);
    $jsdata['achcent'] = $tat_ach_cent;
    $jsdata['wtachcent'] = $tat_wt_ach_cent;
    $enjdta = json_encode($jsdata);
    echo $enjdta;
    exit();
    }
    else if($uommid ==16){
        $compltndt = date("Y-m-d H:i:s", strtotime($compltndt));
        $ach_tat = 0;
        $diff = strtotime($compltndt) - strtotime($tstime);
        $diffminutes = ceil($diff / 60);
        $jsdata['diff']=($diffminutes);
        $ach_tat = $diffminutes;
        
        $jsdata['ach'] = $ach_tat;
        $jsdata['ageing'] = $diffminutes - $tqnty;
        $tat_ach_cent = ($tqnty / $diffminutes) * 100;
        $tat_ach_cent=round($tat_ach_cent,2);
        if ($diffminutes <= $tqnty) {
            $tat_wt_ach_cent = $twc;
        } else if ($diffminutes > $tqnty) {
            $tat_wt_ach_cent = ($tqnty * $twc) / $diffminutes;
            $tat_wt_ach_cent=round($tat_wt_ach_cent,2);
        }
        
        $jsdata['achcent'] = $tat_ach_cent;
        $jsdata['wtachcent'] = $tat_wt_ach_cent;
        $enjdta = json_encode($jsdata);
        echo $enjdta;
        exit();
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
        <input type="button" value="Edit" class="btn btn-xs btn-primary" onclick="editMaster(<?=$gradeid?>)"
            data-toggle="modal" data-target="#myModal">
        <input type="button" value="Delete" class="btn btn-xs btn-danger" onclick="deleteMaster(<?=$gradeid?>)">
    </td>
</tr>
<?php }
    }  
}
// this get masterlist1 code only for fatcing the master uom data
else if (isset($action) && $action == "getAchMasterList1") {
    $table = $_POST["table"];
    $uomarray = $db->getAchUomMasterAllValues($table); // use the correct function name
    $last_tar_cat = '';
    if (count($uomarray) > 0) {
        foreach ($uomarray as $uomid => $data) {
            $sl++;
            if ($data['tar_cat'] != $last_tar_cat) {
                $last_tar_cat = $data['tar_cat'];
                $uom_rowspan = count(array_filter($uomarray, function ($uom) use ($last_tar_cat) {
                    return $uom['tar_cat'] == $last_tar_cat;
                }));
            } else {
                $uom_rowspan = 0;
            }
        ?>
<tr>
    <td><?= $sl ?></td>
    <?php if ($uom_rowspan > 0) { ?>
    <td rowspan="<?= $uom_rowspan ?>">
        <?php if($data['tar_cat']==1){echo 'Physcial';}if($data['tar_cat']==3){echo 'Timeline';} ?></td>
    <?php } ?>
    <td><?= $data['name'] ?></td>
    <td><strong style="color:green">Active</strong></td>
    <td><input type="button" value="Edit" class="btn btn-xs btn-primary" onclick="editMaster(<?= $uomid ?>)"
            data-toggle="modal" data-target="#myModal">
        <input type="button" value="Delete" class="btn btn-xs btn-danger" onclick="deleteMaster(<?= $uomid ?>)">
    </td>
</tr>
<?php
        }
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
        <input type="button" value="Edit" class="btn btn-xs btn-primary" onclick="editMaster(<?=$state_id?>)"
            data-toggle="modal" data-target="#myModal">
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
}
else if (isset($action) && $action == "getPhysicalUom") {
    $uomid = $_POST["cat"];
    $uomarray = $db->getRecordById("id,name","target_mstr_uom","tar_cat=$uomid ORDER BY name ASC");
    ?><option value="">Select</option><?php
    if($uomarray->num_rows>0){
        while($res=$uomarray->fetch_assoc()){
            $id=$res['id'];
            $name=$res['name'];
            ?><option value="<?=$id?>"><?=$name?></option><?php
        }
    }
    if(count($statearray) > 0) { ?>
<option value="">Select Uom </option>
<?php foreach($uomarray as $uom_id => $uomname) { ?>
<option value="<?=$uom_id?>"><?=$uomname?></option>
<?php }
    }  
}
else if (isset($action) && $action == "getTimelineUom") {
    $uomid = $_POST["cat"];
    $uomarray = $db->getRecordById("id,name","target_mstr_uom","tar_cat=$uomid ORDER BY name ASC");
    ?><option value="">Select</option><?php
    if($uomarray->num_rows>0){
        while($res=$uomarray->fetch_assoc()){
            $id=$res['id'];
            $name=$res['name'];
            ?><option value="<?=$id?>"><?=$name?></option><?php
        }
    }
    if(count($statearray) > 0) { ?>
<option value="">Select Uom </option>
<?php foreach($uomarray as $uom_id => $uomname) { ?>
<option value="<?=$uom_id?>"><?=$uomname?></option>
<?php }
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
}else if (isset($action) && $action == "getdistrictbystateid") {
    $stateid = $_POST["stateid"];
    //echo"zone_id=".$zone_id;
    $stateqry = $db->getRecordById("id,name","target_mstr_district","state_id=$stateid ORDER BY name ASC");
    ?><option value="">Select</option><?php
    if($stateqry->num_rows>0){
        while($res=$stateqry->fetch_assoc()){
            $id=$res['id'];
            $name=$res['name'];
            ?><option value="<?=$id?>"><?=$name?></option><?php
        }
    }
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
else if (isset($action) && $action == "getFltrTAList") {
    //print_r($_POST);exit();
    $tcat = $_POST["tcat"];
    $fromdt=$_POST['fdate'];
    $todt=$_POST['tdate'];
    $fdt=$fromdt." 00:00:00";
    $tdt=$todt." 23:59:59";
    $department=$_POST['dept'];
    $wgt_ach_end=$_POST['wgt_ach'];
    $emp=$_POST['emp'];
    $tar=$_POST['tar'];
    $sup=$_POST['supv'];
    $sessionid=$_POST['sessionid'];
    if($wgt_ach_end!=''){
        $wgt_ach_st=$wgt_ach_end-20;
        // $wtstmt="AND (d.phy_wt_ach_cent+d.fin_wt_ach_cent+d.tat_wt_ach_cent)>$wgt_ach_st AND (d.phy_wt_ach_cent+d.fin_wt_ach_cent+d.tat_wt_ach_cent)<=$wgt_ach_end"; // this is comment because it is based on the target_total table.
        $wtstmt="AND (h.phy_wt_ach_cent+h.fin_wt_ach_cent+h.tat_wt_ach_cent)>$wgt_ach_st AND (h.phy_wt_ach_cent+h.fin_wt_ach_cent+h.tat_wt_ach_cent)<=$wgt_ach_end"; // this is based on the target_approvae_total table.
    }else $wtstmt="";

    if($tcat!=''){
        $catstmt="AND a.tar_cat='$tcat'";
    }else $catstmt='';

    if($department!=''){
        $deptstmt="AND g.id='$department'";
    }else $deptstmt='';

    if($fromdt!='' && $todt!=''){
        $dtstmt="AND a.created BETWEEN '$fdt' AND '$tdt'";
    }else $dtstmt='';    

    if($tar!=''){
        $tarstmt="AND a.id='$tar'";
    }else $tarstmt='';

    if($sup!=''){
        $supv = "AND a.supervisor LIKE '%\"$sup\"%'";
    }
 

    // code for session id creation filter
    $sql = mysqli_query($con, "SELECT b.id FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) LEFT JOIN hr_department c ON c.id=a.department_id WHERE a.department_id=5 AND b.status='1' ");
    if (mysqli_num_rows($sql) > 0) {
       while ($ress = mysqli_fetch_assoc($sql)) {
          $mgmtemp[] = $ress['id'];
        
       }     
        $mgmtemp[]=1;
        $mgmtemp[]=74;   
    }

    $sql99=mysqli_query($con, "SELECT DISTINCT a.reporting_person FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) WHERE a.reporting_person!=0 AND b.status='1' AND b.id IN(SELECT emp_id FROM target WHERE id IN(SELECT tar_id FROM target_achieved))");
    if(mysqli_num_rows($sql99)){
        // echo "<script>alert('i am n remp of target utility');</script>";
        while($ress =mysqli_fetch_assoc($sql99)){
            $repemp[] = $ress['reporting_person'];
        }
    }

    if(in_array($sessionid, $mgmtemp)) {
        $replogin = "";
        if($emp!=''){
            $empstmt="AND a.emp_id=$emp";
        }else $empstmt='';
    }else if(in_array($sessionid, $repemp)) {
        $replogin= "(a.emp_id=$sessionid OR f.reporting_person=$sessionid) AND";  // this is for the reporting person login condition.
        if($emp!=''){
            $empstmt="AND (a.emp_id=$emp )";
        }else $empstmt='';
    }else{
        
        // $replogin= "(a.emp_id=$sessionid OR f.reporting_person=$sessionid) AND"; 
        $empstmt="AND a.emp_id=$sessionid";
       
    }

    if($tcat==4)$colspn=20;
    else $colspn=12;

    //$sql = "SELECT a.id as targetid,a.tar_no,a.tar_cat,a.created,e.created as updated,b.fullname,SUM(c.frequency) as frequency,SUM(c.amnt) as amnt,SUM(c.qnty) as qnty, d.* FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id INNER JOIN target_achieved e ON a.id=e.tar_id INNER JOIN target_totals d ON d.tar_id=a.id where a.tar_no IS NOT NULL $catstmt $dtstmt GROUP BY a.tar_no"; 

    $sql = "SELECT a.id as targetid,a.tar_no,a.tar_cat,a.created,a.supervisor,e.created as updated,b.fullname, d.tar_qty,d.tar_amnt,d.tar_tat,h.ach_qty,h.ach_amnt,h.ach_tat,h.phy_ach_cent, h.phy_wt_ach_cent,h.fin_ach_cent, h.fin_wt_ach_cent,h.tat_ach_cent,h.tat_wt_ach_cent,g.dept_name FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id INNER JOIN target_achieved e ON a.id=e.tar_id INNER JOIN target_totals d ON d.tar_id=a.id INNER JOIN target_apprv_totals h ON h.tar_id=a.id LEFT JOIN hr_employee_service_register f ON ((f.ref_id=0 AND f.emp_name=a.emp_id) OR (f.ref_id!=0 AND b.mstr_ref_id = f.ref_id)) LEFT JOIN hr_department g ON g.id=f.department_id  where $replogin a.tar_no IS NOT NULL $catstmt $deptstmt $dtstmt $wtstmt $empstmt $tarstmt $supv GROUP BY a.tar_no desc"; 
    // echo $sql;exit();
    // echo $sql;exit();
    $result = $con->query($sql);

    ?>

<thead class="sticky-thead">
    <tr>
        <th colspan="4" style="text-align:center;">Target Details</th>
        <?php if($tcat==1 || $tcat==4 || $tcat==''){ ?><th colspan="4" style="text-align:center;">Physical (Quantity)
        </th><?php } ?>
        <?php if($tcat==2 || $tcat==4 || $tcat==''){ ?><th colspan="4" style="text-align:center;">Financial (Amount)
        </th><?php } ?>
        <?php if($tcat==3 || $tcat==4 || $tcat==''){ ?><th colspan="4" style="text-align:center;">TAT (Days)</th>
        <?php } ?>
        <th colspan="2" style="text-align:center;">Total</th>
        <th></th>
        <th class="colshow supervisor"></th>
        <th class="colshow department"></th>
        <th class="colshow created"></th>
        <th class="colshow updated"></th>
    </tr>
    <tr>
        <th>S/N</th>
        <th>Target No</th>
        <th>Target Type</th>
        <th>Employee</th>
        <?php if($tcat==4 || $tcat==''){
                for($i=0;$i<3;$i++){ ?>
        <th>Target</th>
        <th>Achieved</th>
        <th>Achieved %</th>
        <th>Wtg Achieved %</th>
        <?php }
            }else{ ?>
        <th>Target</th>
        <th>Achieved</th>
        <th>Achieved %</th>
        <th>Wtg Achieved %</th>
        <?php } ?>

        <th>Achieved %</th>
        <th>Wtg Achieved %</th>
        <th class="colshow supervisor" id="supervisor">Supervisors</th>
        <th class="colshow department" id="Department">Department</th>
        <th class="colshow created" id="Created">Created</th>
        <th class="colshow updated" id="Updated">Updated</th>
        <th>Operation</th>
    </tr>
</thead>
<tbody>
    <?php
        if($result->num_rows>0){
            $sl=0;
            $tot_ach=0;
            $tot_wtg_ach=0;
            while ($row = $result->fetch_assoc()) {
                $tot_ach=0;
                $tot_wtg_ach=0;
            $id=$row['targetid'];
              //$is_ach_added=$db->shownamefromidAlt("COUNT(id)","target_achieved","tar_id='$id' LIMIT 1");
            $tar_no=$row['tar_no'];
            $tar_cat=$row['tar_cat'];
            $tarcatname=$db->getCatName($tar_cat);
            $fullname=$row['fullname'];
            $dept_name=$row['dept_name'];
            $created = $row['created'];
            $supervisor=$row['supervisor'];
            $created = date('h:i A, d M Y', strtotime($created));
            $updated = $row['updated'];
            $updated = date('h:i A, d M Y', strtotime($updated));
            
            $amnt=$row['tar_amnt'];
            $qnty=$row['tar_qty'];
            $tat=$row['tar_tat'];
            $ach_qty=$row['ach_qty'];
            $ach_amnt=$row['ach_amnt'];
            $ach_tat=$row['ach_tat'];

            $tot_ach+=$phy_ach_cent=$row['phy_ach_cent'];
            $tot_wtg_ach+=$phy_wt_ach_cent=$row['phy_wt_ach_cent'];
            $tot_ach+=$fin_ach_cent=$row['fin_ach_cent'];
            $tot_wtg_ach+=$fin_wt_ach_cent=$row['fin_wt_ach_cent'];
            $tot_ach+=$tat_ach_cent=$row['tat_ach_cent'];
            $tot_wtg_ach+=$tat_wt_ach_cent=$row['tat_wt_ach_cent'];

            if($tar_cat==4){$tot_ach=$tot_ach/3; $tot_ach=round($tot_ach,2);}
            $sl++;

            // if($tot_wtg_ach==100)$colcode='style="background-color:green;color:white;"';
            // else if($tot_wtg_ach>80)$colcode='style="background-color:blue;color:white;"';
            // else if($tot_wtg_ach>60)$colcode='style="background-color:yellow;"';
            // else if($tot_wtg_ach>40)$colcode='style="background-color:violet;"';
            // else if($tot_wtg_ach>20)$colcode='style="background-color:red;color:white;"';
            // else $colcode='style="background-color:gray;color:white;"';

            //=====new color===============
            if ($tot_wtg_ach == 100) $colcode = 'style="background-color:#70db70d9;"';//green
            else if ($tot_wtg_ach > 80) $colcode = 'style="background-color:#1919dc54;"';//blue
            else if ($tot_wtg_ach > 60) $colcode = 'style="background-color:#ffff0052;"';//yellow
            else if ($tot_wtg_ach > 40) $colcode = 'style="background-color:#e87be880;"';//violet
            else if ($tot_wtg_ach > 20) $colcode = 'style="background-color:#ff080859;"';//red
            else $colcode = 'style="background-color:#8080807d;"';//gray
            //=====new color===============
            ?>

    <tr <?=$colcode?>>
        <td><?=$sl?></td>
        <td><?=$tar_no?></td>
        <td><?=$tarcatname?></td>
        <td><?=$fullname?></td>
        <?php if($tcat==1 || $tcat==4 || $tcat==''){ ?>
        <td><?=$qnty?></td>
        <td><?=$ach_qty?></td>
        <td><?=$phy_ach_cent?></td>
        <td><?=$phy_wt_ach_cent?></td>
        <?php }if($tcat==2 || $tcat==4 || $tcat==''){ ?>
        <td><?=$amnt?></td>
        <td><?=$ach_amnt?></td>
        <td><?=$fin_ach_cent?></td>
        <td><?=$fin_wt_ach_cent?></td>
        <?php }if($tcat==3 || $tcat==4 || $tcat==''){ ?>
        <td><?=$tat?></td>
        <td><?php echo $ach_tat?></td>
        <td><?=$tat_ach_cent?></td>
        <td><?=$tat_wt_ach_cent?></td>
        <?php } ?>
        <td><?=$tot_ach?></td>
        <td><strong><?=$tot_wtg_ach?></strong></td>

        <td class="colshow supervisor">
            <?php $de_supervisor = json_decode($supervisor);
                    $lvl = 0;
                    foreach ($de_supervisor as $value) {
                        $lvl++; ?>
            L<?= $lvl ?> :
            <?= $db->shownamefromidAlt("fullname", "mstr_emp", "id=$value") ?><br>
            <?php }  ?>
        </td>

        <td class="colshow department" id=""><?= $dept_name ?></td>
        <td class="colshow created" id=""><?= $created ?></td>
        <td class="colshow updated" id=""><?= $updated ?></td>
        <td>
            <a class="btn btn-primary" style="font-weight: 600;" href="achv_dtls.php?id=<?=$id?>">Details</a>

        </td>
    </tr>
    <?php
           }
        }else{
            ?><tr>
        <td colspan="<?=$colspn?>" align="center"><strong style="color:red;">! Record not found</strong></td>
    </tr><?php
        }
        ?>
</tbody><?php
}
else if (isset($action) && $action == "getFltrTLList") {
    //print_r($_POST);exit();
     $tcat = $_POST["tcat"];
     $fromdt=$_POST['fdate'];
     $todt=$_POST['tdate'];
     $fdt=$fromdt." 00:00:00";
     $tdt=$todt." 23:59:59";
     $tar = $_POST["tar"];
     $emp = $_POST["emp"];
     $dept=$_POST['dept'];
     $wgt_ach_end=$_POST['wgt_ach'];
     $status=$_POST['status'];
     $showaddach=$_POST['showaddach'];
     $sessionid = $_SESSION['ERP_SESS_ID'];
    
    if($wgt_ach_end!=''){
        $wgt_ach_st=$wgt_ach_end-20;
        $wtstmt="AND (e.phy_wt_ach_cent+e.fin_wt_ach_cent+e.tat_wt_ach_cent)>$wgt_ach_st AND (e.phy_wt_ach_cent+e.fin_wt_ach_cent+e.tat_wt_ach_cent)<=$wgt_ach_end";
    }else $wtstmt="";

    if($tcat!=''){
        $catstmt="AND a.tar_cat='$tcat'";
    }else $catstmt='';

    if($tar!=''){
        $tarstmt=" AND a.tar_no='$tar'";
    }else $tarstmt='';

    if($status!=''){
        $stat="AND a.status='$status'";
    }else $stat="";

    if($emp!=''){
        $empstmt=" AND b.id ='$emp'";
    }else $empstmt='';

    if($dept!=''){
        $deptstmt=" AND c.id ='$dept'";
    }else $deptstmt='';
 
    if($fromdt!='' && $todt!=''){
        $dtstmt="AND a.created BETWEEN '$fdt' AND '$tdt'";
    }else $dtstmt='';

    if($tcat==4)$colspn=20;
    else $colspn=12;

    $sql = mysqli_query($con, "SELECT b.id FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) LEFT JOIN hr_department c ON c.id=a.department_id WHERE a.department_id=5 AND b.status='1'");
    if (mysqli_num_rows($sql) > 0) {
       while ($ress = mysqli_fetch_assoc($sql)) {
          $mgmtemp[] = $ress['id'];
       }
       //$mgmtemp[]=484;
        $mgmtemp[]=1;
        $mgmtemp[]=74; 
    }
    //echo"<br>sessionid=".$sessionid;
    $sql99=mysqli_query($con, "SELECT DISTINCT a.reporting_person FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) WHERE a.reporting_person!=0 AND b.status='1' AND b.id IN(SELECT emp_id FROM target)");
    if(mysqli_num_rows($sql99)){
        // echo "<script>alert('i am n remp of target utility');</script>";
        while($ress =mysqli_fetch_assoc($sql99)){
            $repemp[] = $ress['reporting_person'];
        }
    }
    if(in_array($sessionid, $repemp)) {
        if($emp!=''){
            // echo "<script>alert('i am in remp condition loop');</script>";
            $empstmt="AND (a.emp_id=$emp )";
        }else $empstmt='';
    }
    if (in_array($sessionid, $mgmtemp)) {
        $sql = "SELECT a.id,a.tar_no,a.status,a.emp_id,a.tar_cat,a.supervisor,a.created as tr_created,d.created as ach_created,e.phy_wt_ach_cent,e.fin_wt_ach_cent,e.tat_wt_ach_cent,b.fullname,SUM(c.frequency) as frequency,SUM(c.amnt) as amnt,SUM(c.qnty) as qnty,SUM(c.tat) as tat FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id LEFT JOIN target_achieved d on d.tar_id=a.id LEFT JOIN target_apprv_totals e ON e.tar_id=a.id where a.tar_no IS NOT NULL $catstmt $tarstmt $empstmt $deptstmt $wtstmt $dtstmt $stat GROUP BY a.tar_no DESC";
    } else if(in_array($sessionid, $repemp)){
        // echo "<script>alert('dkj')</script>";
        $sql = "SELECT a.id,a.tar_no,a.tar_cat,a.emp_id,a.status,a.supervisor,a.created as tr_created,d.created as ach_created,e.phy_wt_ach_cent,e.fin_wt_ach_cent,e.tat_wt_ach_cent,b.fullname,SUM(c.frequency) as frequency,SUM(c.amnt) as amnt,SUM(c.qnty) as qnty,SUM(c.tat) as tat FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id LEFT JOIN target_achieved d on d.tar_id=a.id LEFT JOIN target_apprv_totals e ON e.tar_id=a.id LEFT JOIN hr_employee_service_register f ON ((f.ref_id=0 AND f.emp_name=a.emp_id) OR (f.ref_id!=0 AND b.mstr_ref_id = f.ref_id)) LEFT JOIN hr_department g ON g.id=f.department_id where (a.emp_id=$sessionid OR f.reporting_person=$sessionid) AND  a.tar_no IS NOT NULL $catstmt $tarstmt  $empstmt $deptstmt $wtstmt $dtstmt $stat GROUP BY a.tar_no DESC";
    //    exit();
    }
    else{

        $sql = "SELECT a.id,a.tar_no,a.tar_cat,a.emp_id,a.status,a.supervisor,a.created as tr_created,d.created as ach_created,e.phy_wt_ach_cent,e.fin_wt_ach_cent,e.tat_wt_ach_cent,b.fullname,SUM(c.frequency) as frequency,SUM(c.amnt) as amnt,SUM(c.qnty) as qnty,SUM(c.tat) as tat FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id LEFT JOIN target_achieved d on d.tar_id=a.id LEFT JOIN target_apprv_totals e ON e.tar_id=a.id where a.emp_id=$sessionid AND a.tar_no IS NOT NULL $catstmt $tarstmt  $empstmt $deptstmt $wtstmt $dtstmt $stat GROUP BY a.tar_no DESC";
    }
    // echo $sql;exit();
    $result = $con->query($sql);
    ?>

<script>
// $(document).ready(function() {
//    $('#example').DataTable();
// });
</script>
<table class="table table-bordered table-hover" id="example" style="width:100%">
    <thead class="sticky-thead">
        <tr>
            <th style="width:5%;">S/N</th>
            <th style="width:2%;">Target No</th>
            <th style="width:2%;">Category</th>
            <th>Employee</th>
            <th>Supervisor</th>
            <th>Quantity</th>
            <th>Amount</th>
            <!-- <th>Frequency</th> -->
            <th>Timeline</th>
            <!-- <th>Wtg Achvmt</th> -->
            <!-- <th>Department</th> -->
            <th>Target Created</th>
            <th>Achmt Updated</th>
            <th>Status</th>
            <th style="width:15%;">Operation</th>
        </tr>
    </thead>
    <tbody>

        <?php

           if ($result->num_rows > 0) {
              $sl = 0;
              while ($row = $result->fetch_assoc()) {
                 $total_wt_ach_cent = 0;
                 $id = $row['id'];
                 $is_ach_added = $db->shownamefromidAlt("COUNT(id)", "target_achieved", "tar_id='$id' LIMIT 1");
                 $tar_no = $row['tar_no'];
                 $tar_cat = $row['tar_cat'];
                 $tarcatname = $db->getCatName($tar_cat);
                 $fullname = $row['fullname'];
                 $supervisor = $row['supervisor'];
                 $frequency = $row['frequency'];
                 $amnt = $row['amnt'];
                 $qnty = $row['qnty'];
                 $tat = $row['tat'];
                 $status=$row['status'];
                 $emp_id = $row['emp_id'];
                 
                 $tr_created = $row['tr_created'];
                 $tr_created = date('d M Y, h:i a', strtotime($tr_created));
                 $ach_created = $row['ach_created'];
                 
                 if($ach_created!==null){
                    $ach_created = date('d M Y, h:i a', strtotime($ach_created));
                 }
                 else{
                    $ach_created="";
                 }
                 if ($sessionid == $emp_id) {
                    $showaddach = 1;
                 } else {
                    $showaddach = 0;
                 }
                 $phy_wt_ach_cent = $row['phy_wt_ach_cent'];
                 $fin_wt_ach_cent = $row['fin_wt_ach_cent'];
                 $tat_wt_ach_cent = $row['tat_wt_ach_cent'];
                 $total_wt_ach_cent = $phy_wt_ach_cent + $fin_wt_ach_cent + $tat_wt_ach_cent;

                 $sl++;
                 //------------color---------------
                //  if($total_wt_ach_cent==100)$colcode='style="background-color:green;color:white;"';
                // else if($total_wt_ach_cent>80)$colcode='style="background-color:blue;color:white;"';
                // else if($total_wt_ach_cent>60)$colcode='style="background-color:yellow;"';
                // else if($total_wt_ach_cent>40)$colcode='style="background-color:violet;"';
                // else if($total_wt_ach_cent>20)$colcode='style="background-color:red;color:white;"';
                // else $colcode='style="background-color:gray;color:white;"';

                //=====new color===============
                if ($total_wt_ach_cent == 100) $colcode = 'style="background-color:#70db70d9;"';//green
                else if ($total_wt_ach_cent > 80) $colcode = 'style="background-color:#1919dc54;"';//blue
                else if ($total_wt_ach_cent > 60) $colcode = 'style="background-color:#ffff0052;"';//yellow
                else if ($total_wt_ach_cent > 40) $colcode = 'style="background-color:#e87be880;"';//violet
                else if ($total_wt_ach_cent > 20) $colcode = 'style="background-color:#ff080859;"';//red
                else $colcode = 'style="background-color:#8080807d;"';//gray
                //=====new color===============
            ?>
        <tr>
            <td><?= $sl ?></td>
            <td><?= $tar_no ?></td>
            <td><?= $tarcatname ?></td>
            <td><?= $fullname ?></td>

            <td>
                <p>
                    <?php $de_supervisor = json_decode($supervisor);
                      $lvl = 0;
                      foreach ($de_supervisor as $value) {
                         $lvl++; ?>
                    L<?= $lvl ?> :
                    <?= $db->shownamefromidAlt("fullname", "mstr_emp", "id=$value") ?><br>
                    <?php } ?>
                </p>
            </td>
            <!-- <td><?= $amnt ?></td> -->
            <td><?= $qnty ?></td>
            <td><?= $amnt ?></td>
            <!-- <td><? //= $frequency 
                        ?></td> -->
            <td><?= $tat ?></td>
            <!-- <td><?= $total_wt_ach_cent?>%</td> -->

            <td style="width: 80px;"><?= $tr_created ?></td>
            <td style="width: 80px;"><?= $ach_created ?></td>

            <td
                style="color:<?php if($status==0){echo "#c89130" ;}else if($status==1){ echo "#3c761f";}else if($status==2){echo "red";}?>;font-weight:bold;">
                <div class="p-1" style="background-color:white;width:fit-content;height:fit-content; margin:auto">
                    <?php if($status==0){echo "Pending" ;}else if($status==1){ echo "Approved";}else if($status==2){echo "Cancelled";}?>
                </div>
            </td>
            <td style="text-align: center; vertical-align: middle;">
                <a class="btn btn-success btn-xs" style="font-weight: bold;"
                    href="target_dtls.php?id=<?= $id ?>">Details</a>
                <?php if ( $status==1 && $showaddach == 1) { ?>
                <a class="btn btn-primary btn-xs" style="font-weight: bold;"
                    href="update_achv.php?id=<?= $id ?>">Achievement</a>
                <?php } ?>
            </td>
        </tr>
        <?php
        }
            }else{ 
                ?><tr>
            <td colspan="<?=$colspn?>" align="center"><strong style="color:red;">! Record not found</strong></td>
        </tr><?php
            }
            ?>

    </tbody>
</table>
<?php }
//=============settings==============
    else if (isset($action) && $action == "addSettingMaster") {
    
        $title = $_POST["title"];
        $code=preg_replace('/[^A-Za-z0-9\- ]/', '', strtolower($title));
        $value = $_POST["value"];
        $table = $_POST["table"];
        //$table="target_mstr_grade";
        $isDuplicate = $db->chkSettingMasterDupByVal($table,$title);
        if($isDuplicate>0)echo 3;//Duplicate
        else{
            $lastinsertid = $db->addSettingMaster($table,$title,$value,$code);
            if($lastinsertid>0)echo 1;//success
            else echo 2;//failed
        }        
    }
    else if (isset($action) && $action == "editSettingMaster") {
        $id = $_POST["id"];
        //echo"id=".$id;exit();
        $table = $_POST["table"];
        //$type = $_POST["type"];
        $editvalue=$db->getSettingMasterValueById($table,$id);
        echo json_encode($editvalue);exit();
    }
    else if (isset($action) && $action == "updateSettingMaster") {
        //print_r($_POST);exit();
        $editid = $_POST["editid"];
        $table = $_POST["table"];
        $editvalue = $_POST["editvalue"];
        $update=$db->updateSettingMaster($table,$editvalue,$editid);
        if($update)echo 1;
        else echo 2;    
        exit();
    }
    else if (isset($action) && $action == "deleteSettingMaster") {
        $id = $_POST["id"];
        $table = $_POST["table"];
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
        <input type="button" value="Edit" class="btn btn-xs btn-primary" onclick="editMaster(<?=$id?>)"
            data-toggle="modal" data-target="#myModal">
        <input type="button" value="Delete" class="btn btn-xs btn-danger" onclick="deleteMaster(<?=$id?>)">
    </td>
</tr>
<?php //}
            }  
        }
    }
//=============settings==============

    else if (isset($action) && $action == "getDetails") {
        $detailsid=$_POST['detailsid'];
        // echo "<script>alert('$detailsid');</script>";

        $sql=mysqli_query($con, " SELECT a.*, b.tar_no FROM `target_achieved` a LEFT JOIN `target` b ON (a.tar_id = b.id) WHERE a.id ='$detailsid'");

        $result=mysqli_fetch_assoc($sql);
        if($result){
            $tar_id=$result['tar_no'];
            $tar_dtls_id=$result['tar_dtls_id'];
            $status = $result['status'];
            
                // if ($status == 1) {$status = 'Final Approved';$color = 'darkgreen';} 
                // elseif ($status == 2) {$status = 'Initial Approved';$color = 'blue';} 
                // elseif ($status == 3) {$status = 'Cancelled';$color = 'red';} 
                // elseif ($status == 0) {$status = 'Waiting';$color = 'green';}
            $st_stg_apv_by=$result['1st_stg_apv_by'];
                if($st_stg_apv_by!=null){
                    $st_stg_apv_by=$db->shownamefromidAlt("fullname", "mstr_emp", "id=$st_stg_apv_by");
                }
                // else{$st_stg_apv_by=$db->shownamefromidAlt("fullname", "mstr_emp", "id=$st_stg_apv_by");}
            $st_stg_apv_in = $result['1st_stg_apv_in'];
            $st_stg_apv_in=date("h:ia, jS M, Y ", strtotime($st_stg_apv_in));        
            $final_stg_apv_by=$result['final_stg_apv_by'];
                if($final_stg_apv_by !=null){
                    $final_stg_apv_by = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$final_stg_apv_by");
                }
                // else{$final_stg_apv_by=$db->shownamefromidAlt("fullname", "mstr_emp", "id=$final_stg_apv_by");}
            $final_stg_apv_in=$result['final_stg_apv_in'];
            $final_stg_apv_in =date("h:ia, jS M, Y ", strtotime($final_stg_apv_in));

        }
        ?>
<style>
.alert {
    padding: 0px 2px 0px 3px;
    margin: 6px 0px 6px 0px;
}

h5,
h6 {
    margin: 5px;
}

.alert-desc {
    background-color: #b7b3b382;

}

.alert-success {
    color: #274927;
    background-color: #8dc775;
    border-color: #d6e9c6;
}
</style>
<?php if ($status == 0) { ?>
<div class="alert alert-warning">
    <center><strong>Pending</strong></center>
</div>
<?php } else if($status ==1){ ?>
<div class="alert " style=" background-color:#feebab;color: #675000;">
    <h5>Achievement is <b>Initial Approved</b> by <?php echo $st_stg_apv_by; echo ' on '; echo $st_stg_apv_in;  ?></h5>
</div>
<div class="alert alert-desc" style=" ">
    <h6 style="color:black">Initial Desc. :- <?php echo $result['desc']?></h6>
</div>
<div class="alert alert-success" style=" ">
    <h5> Achievement is <b>Final Approved</b> by <?php echo $final_stg_apv_by; echo ' on '; echo $final_stg_apv_in; ?>
    </h5>
</div>
<div class="alert alert-desc" style=" ">
    <h6 style="color:black">Final Desc. :- <?php echo $result['desc_f']?></h6>

</div>
<?php } else if($status ==2){ ?>
<div class="alert " style=" background-color:#feebab;color: #675000;">
    <h5>Achievement is <b>Initial Approved</b> by <?php echo $st_stg_apv_by; echo ' on '; echo $st_stg_apv_in;  ?></h5>
</div>
<div class="alert alert-desc" style=" ">
    <h6 style="color:black">Initial. Desc. :- <?php echo $result['desc']?></h6>

</div>
<?php } else if($status ==3){
                        if($final_stg_apv_by==null){  ?>
<div class="alert alert-danger" style=" ">
    <h5>Achievement is <b>Cancelled </b> by <?php echo $st_stg_apv_by; echo ' on '; echo $st_stg_apv_in;  ?></h5>
</div>
<div class="alert alert-desc" style=" ">
    <h6 style="color:black">Initial Desc. :- <?php echo $result['desc']?></h6>

</div>
<?php }else{ ?>
<div class="alert " style=" ;background-color:#feebab;color: #675000;">
    <h5>Achievement is <b>Initial Approved</b> by <?php echo $st_stg_apv_by; echo ' on '; echo $st_stg_apv_in;  ?></h5>
</div>
<div class="alert alert-desc" style=" ">
    <h6 style="color:black">Initial Desc. :- <?php echo $result['desc']?></h6>

</div>
<div class="alert alert-danger" style=" ">
    <h5>Achievement is <b>Cancelled </b> by <?php echo $final_stg_apv_by; echo ' on '; echo $st_stg_apv_in;  ?></h5>
</div>
<div class="alert alert-desc" style=" ">
    <h6 style="color:black">Final Desc. :- <?php echo $result['desc_f']?></h6>
</div>
<?php } } ?>

<?php 
    }


?>