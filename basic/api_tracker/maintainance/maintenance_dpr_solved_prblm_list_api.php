<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input"));

    if( !empty($data->user_id)){  
    $user_id = $data->user_id; 
    $total=$data->unit;

    $schedule_date=$data->schedule_date;
    $response2=array();

        $maintenance_pblm = mysqli_query($con,"SELECT main_dpr.*,main_dpr.id as xid,main_dpr_problem.*,main_dpr_prblm_dtls.*,main_dpr_problem.id as prblmid,main_dpr_problem.status as sstatus FROM main_dpr  LEFT JOIN main_dpr_problem ON main_dpr.id = main_dpr_problem.dpr_id LEFT JOIN main_dpr_prblm_dtls ON main_dpr.id = main_dpr_prblm_dtls.dpr_id WHERE `main_dpr`.`prjproblemss`!='' AND main_dpr_problem.raised_by='$user_id' AND (main_dpr_problem.status='1' OR main_dpr_problem.status='3') GROUP BY main_dpr.pdate, main_dpr.created_on ORDER BY main_dpr.pdate DESC");

        $sl=0;
        while($fetch_data = mysqli_fetch_object($maintenance_pblm))
        {
            $sl++;
                $result2['sl_no.']=$sl;
                $result2['created_date']=$fetch_data->created_on;
                $result2['dpr_number']=$fetch_data->xid;
                $result2['dpr_date']=$fetch_data->pdate;
                    $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetch_data->created_by."' ");
                    $fetch_dpr_by=mysqli_fetch_object($dpr_by);
                $result2['raised_by']=$fetch_dpr_by->fullname;
                $solved_on=$fetch_data->solved_on;
                $result2['solved_on']=$solved_on;
                $created_on=$fetch_data->created_on;
                if($solved_on!=''){
                    $startDate = new DateTime($created_on);
                    $endDate = new DateTime($solved_on);
                    $interval = $startDate->diff($endDate);
                    $duration = $interval->days.' days';
                    }else{ 
                        $startDate1 = new DateTime($created_on);
                        $endDate1 = new DateTime(); // Use current date as the end date
                        $interval1 = $startDate1->diff($endDate1);
                        $duration = $interval1->days.' days';
                    }
                $result2['ageing']=$duration;
                if($fetch_data->sstatus =='0'){
                    $statusdlts="Pending To Solve";
                   } else if($fetch_data->sstatus =='1'){
                    $statusdlts="Solved";
                   }
                   else if($fetch_data->sstatus =='2' ){
                    $statusdlts="Pending Review For User";
                   }else if($fetch_data->sstatus =='3' ){
                    $statusdlts="Closed";
                   }else if($fetch_data->sstatus =='5' ){
                    $statusdlts="Review By User";
                   }
                $result2['sts_dtls']=$statusdlts; 
                if($fetch_data->solved_by ==''){
                    $solved_by_prsn="Not Solved Yet";
                   } else{
                    $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetch_data->update_by."' ");
                    $fetch_dpr_by=mysqli_fetch_object($dpr_by);
                    $solved_by_prsn=$fetch_dpr_by->fullname;
                   }
                $result2['solved_by_prsn']=$solved_by_prsn; 
                $result2['view_id']=$fetch_data->prblmid; 
                array_push($response2,$result2);
        }
        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['resultset'] = $response2;
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>