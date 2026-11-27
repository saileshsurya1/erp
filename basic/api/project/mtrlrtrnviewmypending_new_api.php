<?php 
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
require_once('../../config.php');

$data = json_decode(file_get_contents("php://input"));
$response=array();

$response1=array();
$result   =array();

 ?>
  <?php
   if( !empty($data->user_id)){  

     $gid = $data->user_id;

     //Material list fetch

     $sql_fetchs = mysqli_query($con,"SELECT x.`id`, x.`req_no`,x.`date_req`, y.`pname`,z.`spname`, c.`sub_bms`, d.`fullname`, e.`vendor_name`, f.`inventory_name`,x.`first_stage_aprrove`,x.`matrl_status` FROM `prj_material_rqst` x, `prj_project` y, `prj_subproject` z, `prj_sub_bms` c, `mstr_emp` d, `prj_vendor` e, `prj_inventory` f WHERE x.`prj_id` = y.`id` AND x.`bms` = c.`id` AND x.`sp_id` = z.`id` AND x.req_by = $gid AND x.`req_by` = d.`id` AND x.`vndr_id` = e.`id` AND x.`godown` = f.`id`  ORDER BY x.`created_on` DESC");


	$cou = mysqli_num_rows($sql_fetchs);
        while ($fetchs = mysqli_fetch_object($sql_fetchs)) {
            
            $result['id']= $fetchs->id;
            $result['req_no']= $fetchs->req_no;
            $result['date_req']= $fetchs->date_req;
            $result['pname']= $fetchs->pname;
            $result['spname']= $fetchs->spname;
            $result['sub_bms']= $fetchs->sub_bms;
            $result['orgn_id']= $fetchs->orgn_id;
            $result['fullname']= $fetchs->fullname;
            $result['vendor_name']= $fetchs->vendor_name;
            $result['inventory_name']= $fetchs->inventory_name;
            $result['first_stage_aprrove']= $fetchs->first_stage_aprrove;
            $result['matrl_status']= $fetchs->matrl_status;
            $reqt = mysqli_query($con,"SELECT SUM(y.`reqd_qty`) as req_total FROM `prj_material_rqst` x, `prj_mtrl_all_rqst` y WHERE x.`req_no` = $fetchs->req_no AND x.`unique_id` = y.`unique_id` ");

            $freqt = mysqli_fetch_object($reqt);

            $smt = $freqt->req_total;
            
            $isst = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as ist FROM prj_mtrl_issue x,prj_mtrl_issue_details y WHERE y.`reqno` = $fetchs->req_no and x.`unique_id`=y.`unique_id` AND  x.`first_stage_aprrove`!=3 ");

            $fisst = mysqli_fetch_object($isst);

            $imt = $fisst->ist;



            if($smt == $imt){

                $val= "Completed";

            } else{

                 if($fetchs->first_stage_aprrove == '1'){
                    $val= "In Progress";
                 }
                 
                 else if($fetchs->first_stage_aprrove == '3'){
                    
                    $val= "Rejected";
                 }
                 else{

                    $val= "Pending";
                 }

            }
            
             if($fetchs->first_stage_aprrove == '1'){

              $apprv= "Approved";

              }
              if($fetchs->first_stage_aprrove == '2'){

              $apprv= "Recheck";

              }
             if($fetchs->first_stage_aprrove == '0'){

              $apprv= "Pending";

             }
             if($fetchs->first_stage_aprrove == '3'){

              $apprv= "Rejected";

             } 
            $result['apprv']=  $apprv;
       		$result['mat_status']=  $val;
        	array_push($response,$result);
        }
        

        $response1['status'] = "200";
        $response1['message'] = "Credential Matched.";
        $response1['mtrl_rtn_list']=$response;	


}
else{

 $response1['status'] = 'failed';
 $response1['message'] = 'details list not found';

}
					

 echo json_encode($response1);
?>