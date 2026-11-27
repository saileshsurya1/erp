<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->auth)){    

    
    $user_id = $data->user_id;
    $auth = $data->auth; 

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 


        $sql="SELECT x.*,y.ticket_number,z.pname,a.sname,c.spname,b.cname FROM `main_complaints` x, `main_complaints_assigned_to` y, `prj_project` z, `mstr_status` a ,`prj_subproject` c,`main_complain_mstr` b WHERE  x.`status`='1' AND x.`ticket_number`= y.`ticket_number` AND x.`costcent`= z.`id` AND x.`sub_proj`= c.`id` AND x.`complaint_status`= a.`id` AND x.`cid`= b.`id` AND y.`cmplnt_assignedto`!= x.`complaintby_id` AND y.`cmplnt_assignedto` = ".$user_id."  AND x.`complaint_status` IN (1,2,3,6)  GROUP BY x.`ticket_number` ORDER BY `id` DESC";
        $res = mysqli_query($con, $sql);

        // Associative array
        $track = $maintenanceList = array();
        $i=0;
        while($row = mysqli_fetch_assoc($res)){
            
            
            //echo $i;

            $qry = mysqli_query($con, "SELECT x.*,y.* FROM `main_complaints_assigned_to` x, `mstr_emp` y WHERE x.`cmplnt_assignedto`= y.`id` AND x.`ticket_number`= '".$row['ticket_number']."' AND x.`cmplnt_assignedto`!=".$row['complaintby_id']);
            $a = 1;
            $AssignTo = '';
            while($fch = mysqli_fetch_object($qry)) {
                 $AssignTo = $AssignTo.$a.". ".$fch->fullname.", ";
                $a++;
            }
            $AssignTo = rtrim($AssignTo,', ');
            $maintenanceList[$i] = array("AssignTo" => $AssignTo);
            $maintenanceList[$i] = array_merge($maintenanceList[$i],$row);
            $i++;
        }
       
        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['resultset'] = $maintenanceList;

    }else{
        http_response_code(401);
        $result['status'] = "401";
        $result['message'] = "Credential mis Matched.";  
        $result['resultset'] = array();
    }
    
    
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
    $result['resultset'] = array();
    
}

echo json_encode($result);

?>