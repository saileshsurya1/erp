<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once('../../config.php');
include_once('../functions.php');
include_once('../../approvalmatrixfunction.php');

$data = json_decode(file_get_contents("php://input"));

if( !empty($data->id) && !empty($data->user_id) && !empty($data->auth)){    

    $user_id = $data->user_id;
    $auth = $data->auth; 
    $id = $data->id; 
    $detailsList=array();
    $fetchmatdata=array();
    $fetchapprv=array();
    $response=array();
    $response2=array();


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 



            $sqlwrkval="SELECT x.*,y.organisation,z.vendor_name,a.inventory_name,b.fullname,p.pname,s.spname,sb.sub_bms FROM `prj_material_rqst` x,prj_organisation y,prj_vendor z,prj_inventory a,mstr_emp b,prj_project p,prj_subproject s,prj_sub_bms sb WHERE x.`id` = '$id'  AND y.`id` = x.`orgn_id` AND z.id=x.vndr_id AND a.id=x.godown AND b.id=x.req_by AND x.`prj_id`=p.`id` and x.`sp_id`=s.`id` and x.`bms`=sb.`id` ";

            $sql_fetch = mysqli_query($con,$sqlwrkval);

            // $row = mysqli_fetch_object($sql_fetch);
            // $unqid=$row->unique_id;
            // $detailsList = array_merge($detailsList,$row);

           while($row = mysqli_fetch_assoc($sql_fetch)){
               $detailsList = array_merge($detailsList,$row);
               $req_no=$row['req_no'];
               $organisation=$row['organisation'];
               $pname=$row['pname'];
               $spname=$row['spname'];
               $req_dt=$row['date_req'];
               $vendor_name=$row['vendor_name'];
               $fullname=getAllemployeedetails($con, $row['req_by']);
               $inventory_name=$row['inventory_name'];
               $sub_bms=$row['sub_bms'];
               


            $sqlfetchmat= "SELECT y.*, z.`material_name`,z.`id`,x.`req_no` FROM `prj_material_rqst` x, `prj_mtrl_all_rqst` y, `prj_material` z WHERE x.`id` = $id AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = z.`id` ";
            $sql_fetchm = mysqli_query($con,$sqlfetchmat);
            while ($fetchs = mysqli_fetch_object($sql_fetchm)) {

               $result2['material_name']= $fetchs->material_name;
               $result2['avl_qty']= $fetchs->avl_qty;
               $result2['apv_qty']= $fetchs->apv_qty;
               $result2['rcv_qty']= $fetchs->rcv_qty;
               $result2['cnsm_qty']= $fetchs->cnsm_qty;
               $result2['reqd_qty']= $fetchs->reqd_qty;
               $re_qty=$fetchs->reqd_qty;
               
                           $sql_disp = mysqli_query($con,"SELECT SUM(y.issued_qty) as total_disp  FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y, `prj_material` z WHERE y.`reqno` = '$fetchs->req_no' AND x.`unique_id` = y.`unique_id` AND y.`matid` = z.`id` and y.`matid`='$fetchs->mat_id' AND x.`first_stage_aprrove`!='3' ");
                           $fetch_disp = mysqli_fetch_object($sql_disp);
                           if(isset($fetch_disp->dsptch_qty)){$dispatchqty= $fetch_disp->dsptch_qty;}else{$dispatchqty= 0;}
                           $pend= $re_qty-$dispatchqty;
                           
                $result2['disp_qty']= $dispatchqty;       
                $result2['pend_qty']= $pend;          
                           array_push($response,$result2);
           }
         }




            $sqlfetchapprv= "SELECT * from prj_material_rqst_aprrove where prjm_id='$id' ";
            $sqlfetchapprvqry = mysqli_query($con,$sqlfetchapprv);
            while ($fetchm = mysqli_fetch_object($sqlfetchapprvqry)) {

                              if($fetchm->status == '0'){
                                 $apprvsts= "Raised";
                                 }
                              if($fetchm->status == '1'){
                                 $apprvsts= "Approved";
                                 }
                              if($fetchm->status == '3'){
                                 $apprvsts= "Recheck";
                                 }
                            
                              if($fetchm->status == '4'){
                                 $apprvsts= "Rejected";
                                 }

                            $approvername=getAllemployeedetails($con,$fetchm->approve_by);

                            $result3['apprvsts']= $apprvsts;
                            $result3['approve_date']= $fetchm->approve_date;
                            $result3['dtlmsg']= $fetchm->dtlmsg;
                            $result3['approvername']= $approvername;
                            $result3['ip_address']= $fetchm->ip_address;

                            array_push($response2,$result3);
            }
         


        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['req_no'] = $req_no;
        $result['fullname'] = $fullname;
        $result['org_name'] = $organisation;
        $result['pname'] = $pname;
        $result['spname'] = $spname;
        $result['date_req'] = $req_dt;
        $result['vendor_name'] = $vendor_name;
        $result['inventory_name'] = $inventory_name;
        $result['sub_bms'] = $sub_bms;
        
        $result['materialdetails'] = $response;
        $result['apprv'] = $response2;
        //$result['query'] = $mtrqry;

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