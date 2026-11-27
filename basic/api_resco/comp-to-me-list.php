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


        $sql="SELECT x.*,y.ticket_number,z.pname,a.sname,b.spname,c.complain_name  as compType FROM `main_complaints` x, `main_complaints_assigned_to` y, `prj_project` z,`prj_subproject` b,mstr_resco_complain_type c, `mstr_status` a WHERE x.`ticket_number`= y.`ticket_number` AND x.`status`='2' AND x.`cid`= c.`id` AND x.`costcent`= z.`id` AND x.`sub_proj`= b.`id` AND x.`complaint_status`= a.`id` AND y.`cmplnt_assignedto`!= x.`complaintby_id` AND y.`cmplnt_assignedto` = '$user_id' AND x.`complaint_status` IN (1,2,3,6)   GROUP BY x.`ticket_number` ORDER BY `id` DESC";
        $res = mysqli_query($con, $sql);

        // Associative array
        $track = $compList = array();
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
            $compList[$i] = array("AssignTo" => $AssignTo);
            $compList[$i] = array_merge($compList[$i],$row);
            $i++;
        }
       
        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['resultset'] = $compList;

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