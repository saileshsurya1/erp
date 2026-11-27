<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->auth) ){    

    
    $assignto   = $user_id = $empid =  $data->user_id;
    $auth       = $data->auth; 
    $dpt        = $data->dpt; 
    $assbydpt   = $data->assbydpt; 
    $ddate      = $data->ddate; 
    $ludate     = $data->ludate; 
    $assignby   = $data->assignby;  
    $status     = $data->status;  
    $hitool     = $data->hitool; 

    $whr_tool = "";
    $whr_dpt = "";
    $whr_assbydpt = "";
    $whr_ludate = "";
    $whr_ddt = "";
    $whr_assby = "";
    $whr_assto = "";
    $whr_status = "";

    if ($dpt != '') {
        $empidr = array();
        $resold = mysqli_query($con, "SELECT * FROM  hr_employee_service_register  WHERE department_id ='$dpt'");
        while ($rowold = mysqli_fetch_object($resold)) {
            if ($rowold->ref_id == 0) {
                $empidr[] = $rowold->emp_name;
            } else {
                $ref_id = $rowold->ref_id;
                $resemp = mysqli_query($con, "SELECT * FROM  mstr_emp  WHERE mstr_ref_id ='$ref_id'");
                $rowemp = mysqli_fetch_object($resemp);
                $empidr[] = $rowemp->id;
            }
        }
        $whr_dpt .= "  AND  a.`hir_respersonid` IN (".implode(',',$empidr).") ";
    }

    if ($assbydpt != '') {
        $whr_assbydpt .= " AND x.`hi_radept` = '" . $assbydpt . "'";
    }

    if ($ddate != '') {
        $whr_ddt .= " AND x.`hi_duedate` = '" . $ddate . "'";
    }
    if ($ludate != '') {
        $whr_ludate .= " AND DATE(x.`hi_lastupdatedt`) = '" . $ludate . "'";
    }
    if ($assignto != '') {
        $whr_assto .= "AND a.`hir_respersonid` = '" . $assignto . "'";
    }
    if ($assignby != '') {
        $whr_assby .= " AND x.`hi_raname` = '" . $assignby . "'";
    }
    if ($status != '') {
        $whr_status .= " AND x.`hi_status` = '" . $status . "'";
    }
    if ($hitool != '') {
        $whr_tool .= " AND x.`hi_tools` = '" . $hitool . "'";
    }


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 


        $sql="SELECT DISTINCT a.hir_parentid,x.*,y.h_name,z.fullname,prj_project.pname,prj_subproject.spname,B.fullname AS CreatedByName FROM hi_tomi_details x,`hi_tomi_tools` y, `mstr_emp` z, prj_project, prj_subproject, mstr_emp B,hi_tomi_resperson_data a WHERE x.`hi_tools`= y.`id` AND x.`hi_raname` = z.`id` AND x.`hi_id` = a.`hir_parentid` AND a.`hir_respersonid` = '$empid'  AND x.`hi_status` = '1' AND x.`hi_created_by` = B.id  
        AND prj_project.id = x.hi_pid AND prj_subproject.id = x.hi_spid $whr_dpt $whr_ddt $whr_ludate $whr_assto  $whr_assto $whr_assby $whr_status $whr_assbydpt $whr_tool ORDER BY hi_id DESC";

        $res = $con -> query($sql);

        // Fetch all
        $List = array();
            $i=0;
            while($row = mysqli_fetch_assoc($res)){
                
                //echo $i;
                 if (!empty($row['hi_parentid'])) {
                    $parent = $row['hi_parentid'];
                    $resultn = mysqli_query($con, "SELECT * FROM `hi_tomi_details` WHERE hi_id = '$parent'");
                    $fetchn = mysqli_fetch_object($resultn);
                    $tasktype="Sub Task";   
                        } else { 
                    $tasktype="Main Task";
                 }
                 if ($row['hi_status'] == 0) {
                    $statusclr =  'Pending';
                    $color = "";
                 } 
                 if ($row['hi_status'] == 1) {
                    $statusclr =  'In Progress';
                    $color = "";
                 }
                 if ($row['hi_status'] == 2) {
                    $statusclr =  'Completed By Responsible Person';
                    $color = "";
                 }
                 if ($row['hi_status'] == 3) {
                    $statusclr =  'Completed By Raiser Person';
                    $color = "";
                 }
                 if ($row['hi_status'] == 4) {
                    $statusclr =  'Reopen';
                     $color = "";
                 }
                 if ($row['hi_status'] == 5) {
                    $statusclr =  'Hold';
                    $color = "";
                 }
                 $qry = mysqli_query($con, "SELECT y.* FROM `hi_tomi_resperson_data` x, `mstr_emp` y WHERE x.`hir_respersonid`= y.`id` AND x.`hir_parentid`= '".$row['hi_id']."'");
                 $a = 1;
                 $AssignTo = '';
                 while($fch = mysqli_fetch_object($qry)) {
                      $AssignTo = $AssignTo.$a.". ".$fch->fullname.", ";
                     $a++;
                 }
                 $AssignTo = rtrim($AssignTo,', ');
                 $List[$i] = array("AssignTo" => $AssignTo,"Task Type" =>$tasktype,"status_clr"=>$color);
                $List[$i] = array_merge($List[$i],$row);
                $i++;
            }

        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['dprDtls'] = $List;

    }else{
        http_response_code(401);
        $result['status'] = "401";
        $result['message'] = "Credential mis Matched.";    
    }
    
    
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>