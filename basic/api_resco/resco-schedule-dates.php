<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../config.php';
 
$data = json_decode(file_get_contents("php://input"));

    $unique = $data->unique; 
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

    
        

        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['mode'] = $mode;
        $result['lastDate'] = $enddate;
        $result['dates'] = $arr_date;

   

echo json_encode($result);

?>