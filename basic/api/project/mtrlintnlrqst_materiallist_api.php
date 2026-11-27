<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once('../../config.php');
 
$data = json_decode(file_get_contents("php://input"));

    if( !empty($data->prid)){  

    $response1=array();

    $id = $data->prid; 
    $spid = $data->sp_id; 
    $bms_id = $data->bms_id; 
    $vndr_id = $data->vndr_id; 
    $gdwn_id = $data->gdwn_id; 
    $orgn_id = $data->orgn_id; 

        
        $sql = "SELECT x.`material_name`,x.`id`, x.`uom`,y.`qty` as matqty FROM `prj_material` x, `prj_material_info` y, `prj_order` z WHERE y.`project_id` = z.`id` AND z.`project_name` = $id AND y.`sub_id` = $spid AND y.`sub_work_new` = '$bms_id' AND y.`material_name` = x.`id` AND y.`aprv_status`='1'  ORDER BY x.`material_name` ASC ";
        // $sql = "SELECT x.`material_name`,x.`id`, x.`uom`,y.`qty` as matqty FROM `prj_material` x, `prj_material_info` y, `prj_order` z WHERE y.`project_id` = z.`id` AND z.`project_name` = $id AND y.`sub_id` = $spid AND y.`sub_work_new` = '$bms_id' AND y.`material_name` = x.`id` ORDER BY x.`material_name` ASC ";
        $sql_fetch = mysqli_query($con,$sql);
        $i=0;
        while($row = mysqli_fetch_assoc($sql_fetch)){

                $response1[$i]['material_name']=$row['material_name'];
                $response1[$i]['uom']=$row['uom'];
                $response1[$i]['matqty']=$row['matqty'];
                $response1[$i]['id']=$row['id'];
                $matid=$row['id'];

                    $query_chk2="SELECT * FROM `prj_godown_stock` WHERE `godown_id`='$gdwn_id' AND `material_id`='$matid'  and `org_id`='$orgn_id' and status='1' ";
                    $result_chk2=mysqli_query($con , $query_chk2);
                    $godownstock = mysqli_fetch_assoc($result_chk2);
                    
                    $childSql1 = "SELECT (SUM(transac_receivedQty) - SUM(transac_issuedQty)) AS openingBalance FROM prj_store_material_transaction_svp WHERE 
                     transac_material = '".$matid."' AND transac_organisation='$orgn_id' AND transac_store='$gdwn_id' AND transac_stat = 1";
                     $childFetchQuery1 = mysqli_query($con,$childSql1);
                     $childFetch1 = mysqli_fetch_object($childFetchQuery1);
                     if($childFetch1->openingBalance != ''){
                       $openningBalance = $childFetch1->openingBalance;
                     }
                     else{
                       $openningBalance = 0;
                     }
                     
                        $response1[$i]['stck_qty']=$openningBalance;

                    $assgnqty="SELECT SUM(y.`qty`) as sqt FROM `prj_vendor_assign` x, `prj_vndr_bms_assign` y WHERE x.`vendor_id` = $vndr_id AND x.`unique_id` = y.`unique_id` AND y.`bms` = $bms_id and x.`first_stage_aprrove`='1' and x.`second_stage_aprrove`='1' ";
                    $dspq1 = mysqli_query($con,$assgnqty);
                    $ftsq1 = mysqli_fetch_assoc($dspq1);

                            if(isset($ftsq1['sqt'])){ 
                                $ttlrcv12 = $ftsq1['sqt'];
                                $mtq = $row['matqty'];
                                $rst = $ttlrcv12*$mtq;
                            }else{
                                $rst = '0';
                            }
                    $response1[$i]['assgn_qty']=$rst;
                    $qtn = mysqli_query($con,"SELECT SUM(y.`reqd_qty`) as rqty FROM `prj_material_rqst` x, `prj_mtrl_all_rqst` y WHERE x.`prj_id` = $id AND x.`sp_id` = $spid AND x.`vndr_id` = $vndr_id AND x.`bms` = $bms_id AND y.`mat_id` = '$matid' AND x.`unique_id` = y.`unique_id` ");
                    $ftcn = mysqli_fetch_object($qtn);
                    $rqst_qty = $ftcn->rqty ;
                    $pend_qty=$rst-$rqst_qty;
                    $response1[$i]['rqst_qty']=$rqst_qty;
                    $response1[$i]['pending_qty']=$pend_qty;

                    // $qtnqry="SELECT SUM(y.`issued_qty`) as alqty FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y WHERE x.`prj_id` = $id AND x.`sp_id` = $spid AND x.`vndr_nm` = $vndr_id AND y.`matid` = '$matid' AND x.`unique_id` = y.`unique_id`  ";
                    $qtnqry="SELECT SUM(y.`issued_qty`) as alqty FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y WHERE x.`prj_id` = $id AND x.`sp_id` = $spid AND x.`vndr_nm` = $vndr_id AND  x.`bms_id` = $bms_id AND y.`matid` = '$matid' AND x.`unique_id` = y.`unique_id`";
                    $qtn1 = mysqli_query($con,$qtnqry);
                    $ftcn1 = mysqli_fetch_object($qtn1);
                    $rcv_qty = $ftcn1->alqty ;
                    $response1[$i]['rcv_qty']=$rcv_qty;

                   $qtn2qry="SELECT (SUM(y.`used_quantity`) + SUM(y.`quantity_dmg`) + SUM(y.`theft_qty`)) as tlt FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`project_name` = $id AND x.`sub_prj_id` = $spid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $bms_id AND y.`material_name` = '$matid' ";
                   $qtn2 = mysqli_query($con,$qtn2qry);
                    $ftcn2 = mysqli_fetch_object($qtn2);
                    $cnsm_qty = $ftcn2->tlt ;
                    $response1[$i]['cnsm_qty']=$cnsm_qty;
                    $i++;

        }



        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['matdetails_list'] = $response1;
        //$result['query'] = $qtn2qry;

    
    
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>