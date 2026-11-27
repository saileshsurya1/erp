<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->auth) && !empty($data->unique)){    

    
    $user_id = $data->user_id;
    $auth = $data->auth; 
    $material_id = $data->material_id; 
    $unique = $data->unique; 
    $date = $data->date; 
    $project_id = $data->project_id;
    $subprj_id = $data->subprj_id;

    $qty = mysqli_query($con,"SELECT * FROM `resco_valuation_add` WHERE `project_id`='$project_id' AND `subproject_id`='$subprj_id'");
    $details = mysqli_fetch_object($qty);
    $resco_per = $details->resco_per;
    $completion_date = $details->completion_date;

    $final_date = new DateTime($completion_date);

    $final_date = $final_date->modify('+'.$resco_per.'Year');
    $enddate = $final_date = $final_date->format('Y-m-d');

    $qty = mysqli_query($con,"SELECT * FROM `resco_assignment` WHERE `unique_id`='$unique'");
    $details = mysqli_fetch_object($qty);
    $mode = $details->mode_cleaning;
    $strtdate = $weekdate = $details->cleaning_month;

    while($weekdate < $final_date){
        if ($mode == 'Daily')
        {
          $weekdays = new DateTime($weekdate);
          $weekdays->modify('+1day');
          $next_day = $weekdays->format('Y-m-d');
          $arr_date[] = $next_day;
          $weekdate = $next_day;
        }
        else if ($mode == 'Weekly')
        {
          $weekdays = new DateTime($weekdate);
          $weekdays->modify('+7day');
          $next_day = $weekdays->format('Y-m-d');
          $arr_date[] = $next_day;
          $weekdate = $next_day;
        }
        else if ($mode == 'fortnight')
        {
            $weekdays = new DateTime($weekdate);
            $weekdays->modify('+15day');
            $next_day = $weekdays->format('Y-m-d');
            $arr_date[] = $next_day;
            $weekdate = $next_day;
        }
        else if ($mode == 'Monthly')
        {
            $weekdays = new DateTime($weekdate);
            $weekdays->modify('+1month');
            $next_day = $weekdays->format('Y-m-d');
            $arr_date[] = $next_day;
            $weekdate = $next_day;
        }
        else if ($mode == 'Quaterly')
        {
            $weekdays = new DateTime($weekdate);
            $weekdays->modify('+3month');
            $next_day = $weekdays->format('Y-m-d');
            $arr_date[] = $next_day;
            $weekdate = $next_day;
        }
        else if ($mode == 'Half Yearly')
        {
            $weekdays = new DateTime($weekdate);
            $weekdays->modify('+6month');
            $next_day = $weekdays->format('Y-m-d');
            $arr_date[] = $next_day;
            $weekdate = $next_day;
        }
        else if ($mode == 'Yearly')
        {
            $weekdays = new DateTime($weekdate);
            $weekdays->modify('+12month');
            $next_day = $weekdays->format('Y-m-d');
            $arr_date[] = $next_day;
            $weekdate = $next_day;
        }
        else
        {
            $weekdate = 0;
        }
    }

    $count = count($arr_date);

    for($i=0;$i<$count-1;$i++){
        $k =$i+1;
        if($date>$arr_date[$i] && $date<$arr_date[$k]){
            $strtdate = $arr_date[$i];
            $enddate  = $arr_date[$k];
            break;
        }
    }

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 

        $qty = mysqli_query($con,"SELECT * FROM `resco_prj_material` WHERE `id`='$material_id'");
        $material_details = mysqli_fetch_object($qty);
        $totl_cpty = $material_details->totl_cpty;

        $material = mysqli_query($con,"SELECT x.*, SUM(y.comp_qty) as total_comp_qty FROM resco_prj_material x,  resco_cleaning_followup y WHERE x.id = y.material AND y.material = '$material_id' AND  y.unique_id ='$unique' AND y.follow_date BETWEEN '$strtdate' AND '$enddate' AND y.status ='1'");
    
    
        if(mysqli_num_rows($material)>0)
        {
            
            $total_pend = mysqli_fetch_object($material);
            //$total_qty = $total_pend->qty;
            $total_qty = $total_pend->totl_cpty;
            $total_comp = $total_pend->total_comp_qty;
            
            $remain_cpty = $total_qty-$total_comp;

        }
        else
        {
            $remain_cpty =  $totl_cpty;
        }

        

        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['TotalCapacity'] = $totl_cpty;
        $result['RemainCapacity'] = $remain_cpty;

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