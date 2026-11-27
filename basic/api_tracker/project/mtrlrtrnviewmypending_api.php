<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once('../../config.php');
 
$data = json_decode(file_get_contents("php://input"));

    if( !empty($data->user_id)){  

    $response1=array();

    $user_id = $data->user_id; 


        
        $sql = "SELECT x.`id`, x.`req_no`,x.`date_req`, y.`pname`,z.`spname`, c.`sub_bms`, d.`fullname`, e.`vendor_name`, f.`inventory_name`,x.`first_stage_aprrove` FROM `prj_material_rqst` x, `prj_project` y, `prj_subproject` z, `prj_sub_bms` c, `mstr_emp` d, `prj_vendor` e, `prj_inventory` f WHERE x.`prj_id` = y.`id` AND x.`bms` = c.`id` AND x.`sp_id` = z.`id` AND x.req_by = $user_id AND x.`req_by` = d.`id` AND x.`vndr_id` = e.`id` AND x.`godown` = f.`id`  ORDER BY x.`created_on`";

        $sql_fetch = mysqli_query($con,$sql);
        $result2 = $sql_fetch -> fetch_all(MYSQLI_ASSOC);
        
        // while($row = mysqli_fetch_assoc($sql_fetch)){
        

        //         $reqno=$row['req_no'];
        //         $reqt = mysqli_query($con,"SELECT SUM(y.`reqd_qty`) as req_total FROM `prj_material_rqst` x, `prj_mtrl_all_rqst` y WHERE x.`req_no` = $reqno AND x.`unique_id` = y.`unique_id` ");
        //         $freqt = mysqli_fetch_object($reqt);
        //         $smt = $freqt->req_total;
        //         $isst = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as ist FROM prj_mtrl_issue x,prj_mtrl_issue_details y WHERE y.`reqno` = $reqno and x.`unique_id`=y.`unique_id` AND  x.`first_stage_aprrove`!=3 ");
        //         $fisst = mysqli_fetch_object($isst);
        //         $imt = $fisst->ist;
        //         if($smt == $imt){
        //             $val= "<b style='color:green'>Completed</b>";
        //         } else{
        //              if($row['first_stage_aprrove'] == '1'){
        //                 $val= "In Progress";
        //              }
        //              else if($row['first_stage_aprrove'] == '3'){
        //                 $val= "Rejected";
        //              }
        //              else{
        //                 $val= "Pending";
        //              }
        //         }

        //         $response1['req_no']=$row['req_no'];
        //         $response1['date_req']=$row['date_req'];
        //         $response1['pname']=$row['pname'];
        //         $response1['spname']=$row['spname'];
        //         $response1['sub_bms']=$row['sub_bms'];
        //         $response1['fullname']=$row['fullname'];
        //         $response1['vendor_name']=$row['vendor_name'];
        //         $response1['inventory_name']=$row['inventory_name'];
        //         $response1['val']=$val;

        //         if($row['first_stage_aprrove'] == '1'){
        //            $apprv= "Approved";
        //           }
        //         if($row['first_stage_aprrove'] == '2'){
        //             $apprv= "Recheck";

        //         }
        //         if($row['first_stage_aprrove'] == '0'){
        //             $apprv= "Pending";
        //         }
        //         if($row['first_stage_aprrove'] == '3'){
        //             $apprv= "Rejected";
        //         } 
        //         $response1['apprvl_sts']=$apprv;

        // }



        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['intrnl_rqst_pending_list'] = $result2;
        //$result['query'] = $qtn2qry;
 
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>