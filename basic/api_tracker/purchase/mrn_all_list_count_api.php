<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
include_once'../../approvalmatrixfunction.php';
 
$data = json_decode(file_get_contents("php://input") );

if(!empty($data->user_id) && !empty($data->auth)){    

    $response2=array();
    
    $user_id = $data->user_id;
    $auth = $data->auth;
    

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){
        $test_qry1 = mysqli_query($con, "SELECT x.`id` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1' AND x.`mrn_status` IN ('0','1') AND (((y.`godown_keeper` = '$user_id' OR y.`godown_mngr` = '$user_id' OR y.`godown_incharge` = '$user_id') AND x.`created_on` < '2023-12-16') OR (x.`rspnb_prsn_id` = '$user_id' AND x.`created_on` > '2023-12-16'))");
                        
                             $cnt_pend1 = mysqli_num_rows($test_qry1);
                             $response2['cnt_my_pending'] = $cnt_pend1;
                             
                             $result3 = mysqli_query($con,"SELECT COUNT(*) as cnt_folwp FROM (SELECT x.`id` FROM `prj_mrn` x JOIN `prj_inventory` y ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z ON x.`suplr_name_id` = z.`id` JOIN `mstr_emp` a ON a.`id` = x.`rspnb_prsn_id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id` JOIN `prj_project` d  ON d.`id` = b.`prj_id` JOIN `prj_subproject` e ON e.`id` = b.`sp_id` WHERE  x.`status`='1' AND x.`mrn_status`='0' AND  x.`rspnb_prsn_id` <> '0' UNION ALL SELECT x.`id` FROM `prj_mrn` x JOIN  `prj_inventory` y ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z ON x.`suplr_name_id` = z.`id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no`  JOIN  `prj_organisation` c ON b.`org_name_id` = c.`id` JOIN `prj_project` d  ON d.`id` = b.`prj_id` JOIN `prj_subproject` e ON e.`id` = b.`sp_id` WHERE  x.`status`='1' AND x.`mrn_status`='0'  AND x.`rspnb_prsn_id` = '0') as nt");
                             $fet_res3 = mysqli_fetch_object($result3);
                             $response2['cnt_folowup'] = $fet_res3->cnt_folwp;
                             
                            $result1 = mysqli_query($con, "SELECT COUNT(*) as cnt_all FROM (SELECT x.`id` FROM `prj_mrn` x JOIN `prj_inventory` y ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z JOIN `mstr_emp` a ON x.`suplr_name_id` = z.`id` AND a.`id` = x.`rspnb_prsn_id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id` JOIN `prj_project` d  ON d.`id` = b.`prj_id` JOIN `prj_subproject` e ON e.`id` = b.`sp_id` WHERE  x.`status`='1'  AND x.`rspnb_prsn_id` <>'0' AND x.`createdby_id` = '$user_id' UNION ALL SELECT x.`id` FROM `prj_mrn` x JOIN `prj_inventory` y  ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z ON  x.`suplr_name_id` = z.`id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id` JOIN `prj_project` d  ON d.`id` = b.`prj_id` JOIN `prj_subproject` e ON e.`id` = b.`sp_id` WHERE  x.`status`='1' AND  x.`rspnb_prsn_id` ='0' AND x.`createdby_id` = '$user_id') as nt");
                            $fet_res1 = mysqli_fetch_object($result1);
                             $response2['cnt_all'] = $fet_res1->cnt_all;
                             
                             
                             $test_qry = mysqli_query($con, "SELECT COUNT(*) as cnt_pend FROM (SELECT x.`id` FROM `prj_mrn` x JOIN `prj_inventory` y ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z JOIN `mstr_emp` a ON x.`suplr_name_id` = z.`id` AND a.`id` = x.`rspnb_prsn_id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id` JOIN `prj_project` d  ON d.`id` = b.`prj_id` JOIN `prj_subproject` e ON e.`id` = b.`sp_id` WHERE  x.`status`='1'  AND x.`rspnb_prsn_id` <>'0' AND x.`final_approve` NOT IN ('1','6','3','4') AND x.`mrn_status` <> '0' AND x.`createdby_id` = '$user_id' UNION ALL SELECT x.`id` FROM `prj_mrn` x JOIN `prj_inventory` y  ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z ON  x.`suplr_name_id` = z.`id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id` JOIN `prj_project` d  ON d.`id` = b.`prj_id` JOIN `prj_subproject` e ON e.`id` = b.`sp_id` WHERE  x.`status`='1' AND  x.`rspnb_prsn_id` ='0' AND x.`final_approve` NOT IN ('1','6','3','4','10') AND x.`mrn_status` <> '0' AND x.`createdby_id` = '$user_id') as nt");
                             $fet_qry = mysqli_fetch_object($test_qry);
                             $response2['cnt_pending'] = $fet_qry->cnt_pend;
                             
                                    
                                   $result4 = mysqli_query($con, "SELECT COUNT(*) as cnt_cmpltd FROM (SELECT x.`id` FROM `prj_mrn` x JOIN `prj_inventory` y ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z JOIN `mstr_emp` a ON x.`suplr_name_id` = z.`id` AND a.`id` = x.`rspnb_prsn_id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id` JOIN `prj_project` d  ON d.`id` = b.`prj_id` JOIN `prj_subproject` e ON e.`id` = b.`sp_id` WHERE  x.`status`='1'  AND x.`rspnb_prsn_id` <>'0' AND x.`final_approve` = '1' AND x.`createdby_id` = '$user_id' UNION ALL SELECT x.`id` FROM `prj_mrn` x JOIN `prj_inventory` y  ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z ON  x.`suplr_name_id` = z.`id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id` JOIN `prj_project` d  ON d.`id` = b.`prj_id` JOIN `prj_subproject` e ON e.`id` = b.`sp_id` WHERE  x.`status`='1' AND  x.`rspnb_prsn_id` ='0' AND x.`final_approve` = '1' AND x.`createdby_id` = '$user_id') as nt");
                                   
                                    $fet_res4 = mysqli_fetch_object($result4);
                             $response2['cnt_approved'] = $fet_res4->cnt_cmpltd;
                                    $result5 = mysqli_query($con, "SELECT COUNT(*) as cnt_rjectd FROM (SELECT x.`id` FROM `prj_mrn` x JOIN `prj_inventory` y ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z JOIN `mstr_emp` a ON x.`suplr_name_id` = z.`id` AND a.`id` = x.`rspnb_prsn_id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id` JOIN `prj_project` d  ON d.`id` = b.`prj_id` JOIN `prj_subproject` e ON e.`id` = b.`sp_id` WHERE  x.`status`='0'  AND x.`rspnb_prsn_id` <>'0' AND x.`final_approve` = '6' AND x.`createdby_id` = '$user_id' UNION ALL SELECT x.`id` FROM `prj_mrn` x JOIN `prj_inventory` y  ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z ON  x.`suplr_name_id` = z.`id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id` JOIN `prj_project` d  ON d.`id` = b.`prj_id` JOIN `prj_subproject` e ON e.`id` = b.`sp_id` WHERE  x.`status`='0' AND  x.`rspnb_prsn_id` ='0' AND x.`final_approve` = '6' AND x.`createdby_id` = '$user_id') as nt");
                                   
                                    $fet_res5 = mysqli_fetch_object($result5);
                             $response2['cnt_rejected'] = $fet_res5->cnt_rjectd;
                                    
                                    $result6 = mysqli_query($con, "SELECT COUNT(*) as cnt_rchkd FROM (SELECT x.`id` FROM `prj_mrn` x JOIN `prj_inventory` y ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z JOIN `mstr_emp` a ON x.`suplr_name_id` = z.`id` AND a.`id` = x.`rspnb_prsn_id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id` JOIN `prj_project` d  ON d.`id` = b.`prj_id` JOIN `prj_subproject` e ON e.`id` = b.`sp_id` WHERE  x.`status`='1'  AND x.`rspnb_prsn_id` <>'0' AND x.`final_approve` = '3' AND x.`createdby_id` = '$user_id' UNION ALL SELECT x.`id` FROM `prj_mrn` x JOIN `prj_inventory` y  ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z ON  x.`suplr_name_id` = z.`id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id` JOIN `prj_project` d  ON d.`id` = b.`prj_id` JOIN `prj_subproject` e ON e.`id` = b.`sp_id` WHERE  x.`status`='1' AND  x.`rspnb_prsn_id` ='0' AND x.`final_approve` = '3' AND x.`createdby_id` = '$user_id') as nt");
                                    $fet_res6 = mysqli_fetch_object($result6);
                             $response2['cnt_recheck'] = $fet_res6->cnt_rchkd;
                                    
                                    $result7 = mysqli_query($con, "SELECT COUNT(*) as cnt_hold FROM (SELECT x.`id` FROM `prj_mrn` x JOIN `prj_inventory` y ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z JOIN `mstr_emp` a ON x.`suplr_name_id` = z.`id` AND a.`id` = x.`rspnb_prsn_id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id` JOIN `prj_project` d  ON d.`id` = b.`prj_id` JOIN `prj_subproject` e ON e.`id` = b.`sp_id` WHERE  x.`status`='1'  AND x.`rspnb_prsn_id` <>'0' AND x.`final_approve` = '4' AND x.`createdby_id` = '$user_id' UNION ALL SELECT x.`id` FROM `prj_mrn` x JOIN `prj_inventory` y  ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z ON  x.`suplr_name_id` = z.`id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id` JOIN `prj_project` d  ON d.`id` = b.`prj_id` JOIN `prj_subproject` e ON e.`id` = b.`sp_id` WHERE  x.`status`='1' AND  x.`rspnb_prsn_id` ='0' AND x.`final_approve` = '4' AND x.`createdby_id` = '$user_id') as nt");
                                    $fet_res7 = mysqli_fetch_object($result7);
                             $response2['cnt_hold'] = $fet_res7->cnt_hold;
        
          
       
        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['data_details'] = $response2;
        //$result['query'] = $sql;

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