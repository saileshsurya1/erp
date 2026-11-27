<?php 
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
include_once('../../config.php');

$data = json_decode(file_get_contents("php://input"));
$response=array();
$response1=array();
$result   =array();

 ?>
  <?php
   if( !empty($data->user_id)){  

     $gid = $data->user_id;

     //Material list fetch

     $sql_fetchsqry="SELECT x.`id`, x.`req_no`,x.`date_req`, y.`pname`,z.`spname`, c.`sub_bms`, d.`fullname`, e.`vendor_name`, f.`inventory_name`,x.`first_stage_aprrove` FROM `prj_material_rqst` x, `prj_project` y, `prj_subproject` z, `prj_sub_bms` c, `mstr_emp` d, `prj_vendor` e, `prj_inventory` f WHERE x.`prj_id` = y.`id` AND x.`bms` = c.`id` AND x.`sp_id` = z.`id` AND x.`req_by` = d.`id` AND x.`vndr_id` = e.`id` AND x.`godown` = f.`id` AND f.`godown_incharge` = '$gid' AND x.`first_stage_aprrove`='1' ORDER BY x.`created_on` DESC";
     $sql_fetchs = mysqli_query($con,$sql_fetchsqry);


     $i=1; 

     while($fetchp=mysqli_fetch_object($sql_fetchs))
 
     {
 
         $reqt = mysqli_query($con,"SELECT SUM(y.`reqd_qty`) as req_total FROM `prj_material_rqst` x, `prj_mtrl_all_rqst` y WHERE x.`req_no` = $fetchp->req_no AND x.`unique_id` = y.`unique_id` ");
 
             $freqt = mysqli_fetch_object($reqt);
 
             $smt = $freqt->req_total;
 
 
 
             $isst = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as ist FROM prj_mtrl_issue x,prj_mtrl_issue_details y WHERE y.`reqno` = $fetchp->req_no and x.`unique_id`=y.`unique_id` AND  x.`first_stage_aprrove`!=3 ");
 
             $fisst = mysqli_fetch_object($isst);
 
             $imt = $fisst->ist;
 
 
 
             if($smt == $imt){
 
                 continue;
 
                 $val= "Completed";
 
             } else{
 
                 $val= "In Progress";
 
             }

             $result['id']= $fetchp->id;
             $result['req_no']= $fetchp->req_no;
             $result['date']= $fetchp->date_req;
             $result['pname']= $fetchp->pname;
             $result['spname']= $fetchp->spname;
             $result['sub_bms']= $fetchp->sub_bms;
             $result['sub_bms']= $fetchp->sub_bms;
             $result['req_by']= $fetchp->fullname;
             $result['vendor_name']= $fetchp->vendor_name;
             $result['from_store']= $fetchp->inventory_name;
             if($fetchp->first_stage_aprrove == '1'){

              $apprv= "Approved";
   
              }
              if($fetchp->first_stage_aprrove == '2'){
   
              $apprv= "Recheck";
   
              }
              if($fetchp->first_stage_aprrove == '0'){
   
              $apprv= "Pending";
   
             }
              if($fetchp->first_stage_aprrove == '3'){
   
              $apprv= "Rejected";
   
             } 
              if($smt != $imt){ 
                 $apprvbtn="yes";   
                }else{
                 $apprvbtn="no";
                }
             
            
             $result['mat_status']=  $val;
             $result['apprv']=  $apprv;
             $result['apprv_btn']=  $apprvbtn;
             array_push($response,$result);
        }
        

        $response1['status'] = "200";
        $response1['message'] = "Credential Matched.";
        $response1['str_to_str_rqst_list']=$response;
        //$result['query'] = $sql_fetchsqry;	


}
else{

 $response1['status'] = 'failed';
 $response1['message'] = 'details list not found';

}
					

 echo json_encode($response1);
?>