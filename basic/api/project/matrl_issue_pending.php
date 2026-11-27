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
if(!empty($data->user_id)){  

     $gid = $data->user_id;

     //Material list fetch

   $pms =  $gid; //216

    $test = "SELECT x.`id`, x.`min_no`,x.`created_on`, y.`pname`,z.`spname`, e.`vendor_name`, f.`inventory_name` ,x.`first_stage_aprrove` FROM `prj_mtrl_issue` x, `prj_project` y, `prj_subproject` z, `prj_vendor` e, `prj_inventory` f WHERE x.`prj_id` = y.`id` AND x.`sp_id` = z.`id` AND x.`vndr_nm` = e.`id` AND x.`godown` = f.`id` AND x.`first_stage_aprrove`='0' AND x.`rcvd_by`='$pms' ORDER BY x.`created_on` DESC";

     $sql_fetchs = mysqli_query($con,$test);


     $i=1; 

     while($fetchp=mysqli_fetch_object($sql_fetchs))
 
     {

             $result['id']= $fetchp->id;
             $result['min_no']= $fetchp->min_no;
             $result['created_on']= $fetchp->created_on;
             $result['pname']= $fetchp->pname;
             $result['spname']= $fetchp->spname;
             $result['vendor_name']= $fetchp->vendor_name;
             $result['inventory_name']= $fetchp->inventory_name;


             if($fetchp->first_stage_aprrove == '1'){
               
                   $apprv = "Approved";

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



             $result['apprv']=  $apprv;
             array_push($response,$result);
        }
        

           

                $response1['status'] = "200";
                $response1['message'] = "Credential Matched.";
                $response1['issue_pending']=$response;

    } else{      
    $response1['status'] = "400";
    $response1['message'] = "Data is incomplete.";
}
echo json_encode($response1);
?>


