<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once('../../config.php');
//include_once('../../workflownotif.php');
include_once('../functions.php');
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->auth)){    

    $user_id = $data->user_id;
    $auth = $data->auth; 
    $pm_id = $data->rtrn_id; 
    $detailsList=array();
    $fetchmatdata=array();
    $fetchapprv=array();
    $response=array();
    $response2=array();


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 


            $resultqry = dynamicAccess($con,$user_id);
            $ftchatdmonthqry="SELECT id, fyear, fmonth FROM hr_attendance_appr_details WHERE l_id='$resultqry[6]' AND (hr_actn='0' OR hr_actn='1') AND (f_actn='0' OR f_actn='1') AND (m_actn='0' OR m_actn='1') ORDER BY id DESC LIMIT 1";
            $ftchatdmonth = mysqli_query($con,$ftchatdmonthqry);                       
            $ftchatdmonthrw = mysqli_num_rows($ftchatdmonth);
            $ftchatdmonthrs = mysqli_fetch_object($ftchatdmonth);
            
            if($ftchatdmonthrw>0 && $ftchatdmonthrs->id != NULL && $ftchatdmonthrs->fyear != NULL && $ftchatdmonthrs->fmonth !=NULL )
            {
                $month = $ftchatdmonthrs->fyear.'-'.$ftchatdmonthrs->fmonth;
                
                    $ldt1  = date('Y-m-t',strtotime($month));
            
                $ldt = $ldt1;
            }
            else{
                $ldt = '2020-12-31';
            }
            // $qry="SELECT req_no, created_on FROM hr_leave_app WHERE ((from_date>$ldt AND to_date>$ldt) OR (to_date>$ldt)) AND first_approve_status != '2' AND reapply_status != '1' AND created_by='$user_id'";
            $qry="SELECT req_no, created_on, first_approve_status FROM hr_leave_app WHERE from_date >
                (SELECT 
                (IF
                ((SELECT COUNT(*) FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=hr_leave_app.`name` GROUP BY b.hamd_req_id DESC LIMIT 1)>0,
                (SELECT LAST_DAY(CONCAT(a.`pyear`,'-',a.`pmonth`,'-01')) AS dater FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=hr_leave_app.`name` GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1),
                ('2021-01-01')
                ))AS ldt)  AND first_approve_status != '2' AND reapply_status != '1' AND created_by='$user_id'";
            $sql = mysqli_query($con,$qry);
            while($fetch = mysqli_fetch_object($sql)){
                $cdate = date('Y-m-d', strtotime($fetch->created_on));
                $result2['cdate']=$cdate;
                $result2['req_no']=$fetch->req_no;
                $result2['stat']=$fetch->first_approve_status;
                $req_no=$fetch->req_no;
                array_push($response,$result2);
            }

           
         

         


        $result['status'] = "200";
        $result['message'] = "Credential Matched.";

        $result['data_details'] = $response;
        //$result['dates'] = $response2;
        // $result['materialdetails'] = $response;

        //$result['query'] = $qry;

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