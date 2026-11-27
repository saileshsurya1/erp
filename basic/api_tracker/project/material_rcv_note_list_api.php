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

     $sql_fetchsqry="SELECT x.`id`,x.`pmr_no`,x.`date_req`, y.`pname`,z.`spname`, d.`fullname`, e.`vendor_name`, f.`sub_bms` FROM `prj_mtrl_rtrn_gdwn` x, `prj_project` y, `prj_subproject` z, `mstr_emp` d, `prj_vendor` e, `prj_sub_bms` f WHERE x.`prj_id` = y.`id` AND x.`sp_id` = z.`id` AND x.`vndr_id` = e.`id` AND x.`bms` = f.`id` AND x.`rspn_by_id` = d.`id` ORDER BY x.`created_on`";

     $sql_fetchs = mysqli_query($con,$sql_fetchsqry);

	    $cou = mysqli_num_rows($sql_fetchs);
	    if($cou > 0){
        while ($fetchs = mysqli_fetch_object($sql_fetchs)) {

         
            $result['id']= $fetchs->id;
            $result['pmr_no']= $fetchs->pmr_no;
            $result['date_req']= $fetchs->date_req;
            $result['pname']= $fetchs->pname;
            $result['spname']= $fetchs->spname;
            $result['sub_bms']= $fetchs->sub_bms;
            $result['issued_by']= $fetchs->fullname;
            $qrychk = mysqli_query($con,"SELECT * FROM `prj_mtrl_mrn` WHERE `pmr_no` = '$fetchs->pmr_no' ");
            $numchk=mysqli_num_rows($qrychk);
            if($numchk>0)
            {
              $rcvbtn="disable"; 
            }else{
              $rcvbtn="enable"; 
            }
            $result['rcv_button']= $rcvbtn;
        	array_push($response,$result);
        }
        

        $response1['status'] = "200";
        $response1['message'] = "Credential Matched.";
        $response1['str_to_str_rqst_list']=$response;
        //$result['query'] = $sql_fetchsqry;	
	    }else{
	         $response1['status'] = 'failed';
             $response1['message'] = 'Null';
	    }


}
else{

 $response1['status'] = 'failed';
 $response1['message'] = 'details list not found';

}
					

 echo json_encode($response1);
?>