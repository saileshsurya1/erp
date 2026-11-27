<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if( !empty($data->id) && !empty($data->user_id) && !empty($data->auth)){    

    $user_id = $data->user_id;
    $auth = $data->auth; 
    $id = $data->id; 
    $mrn_status = $data->mrn_status; 
    $unique_id = $data->unique_id; 
    $detailsList=array();
    $fetchmatdata=array();
    $fetchapprv=array();
    $response=array();
    $response2=array();
    
    $po_no = array();
    $pr_no = array();


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 

            //$mrn_qry = mysqli_query($con, "SELECT x.*,y.`inventory_name`,z.`supplier_name`  FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`id`=".$id);
            $mrn_qry = mysqli_query($con,"SELECT x.*,y.`inventory_name`,z.`supplier_name`, c.`organisation`,a.`fullname`, d.`pname`, e.`spname`,  b.`prj_id`, b.`transporter`, b.`dispatch_from`, b.`consgnmnt_no`, b.`unique_id` as trnId  FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z, `prj_dispatch` b, `prj_organisation` c,`mstr_emp` a, `prj_project` d, `prj_subproject` e WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND b.`ordr_dte` = x.`ordr_dt` AND b.`org_name_id` = c.`id` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` AND x.`rspnb_prsn_id`=a.`id` AND d.`id` = b.`prj_id` AND e.`id` = b.`sp_id` AND x.`id`=".$id);
            $mrn_ftch = mysqli_fetch_object($mrn_qry);

            $result7['supplier_name']= $mrn_ftch->supplier_name;
            $result7['invoice_number']= $mrn_ftch->inv_no;
            $result7['godown_name']= $mrn_ftch->inventory_name;
            $result7['contact_no']= $mrn_ftch->dispatch_cntact_no;
            $result7['arrival_date']= $mrn_ftch->arrival_dte;
            $result7['dispatch_from']= $mrn_ftch->dispatch_from;
            $result7['created_by']= $mrn_ftch->fullname;
            $result7['org']= $mrn_ftch->organisation;
            $result7['pname']= $mrn_ftch->pname;
            $result7['spname']= $mrn_ftch->spname;
            $srch_uname=mysqli_query($con,"SELECT y.`unit_name` FROM `module_prj_assignment` x, `module_bsns_unit` y WHERE x.`bsnsunit_id`=y.`id` AND x.`prj_id` = '$mrn_ftch->prj_id' AND x.`status` = '1'");
                            if(mysqli_num_rows($srch_uname)>0){
                                             $uname = mysqli_fetch_object($srch_uname);
                                         $unit_name = $uname->unit_name;
                                     }else{
                                            $unit_name = 'NA';
                                     }

                                     $result7['bu'] = $unit_name;
            
            $srch_zname=mysqli_query($con,"SELECT y.`zone_name` FROM `module_prj_assignment` x, `module_zone` y WHERE x.`zone_id` =y.`id` AND x.`prj_id` = '$mrn_ftch->prj_id' AND x.`status` = '1'");
                                if(mysqli_num_rows($srch_zname)>0){
                                             $zname = mysqli_fetch_object($srch_zname);
                                             $zone_name = $zname->zone_name;
                                         }else{
                                            $zone_name = 'NA';
                                     } 
                                      $result7['zone'] = $zone_name;
            
            $bsnsunit_head = mysqli_query($con, "SELECT z.`fullname` FROM `module_set_position` x, `module_prj_assignment` y,  `mstr_emp` z WHERE x.`abbreviation` = 'BH' AND x.`position`=y.`id` AND y.`prj_id` = '$mrn_ftch->prj_id' AND x.`head_name` = z.`id` AND x.`status` = '1'");
                                if (mysqli_num_rows($bsnsunit_head)>0) {
                                $get = mysqli_fetch_object($bsnsunit_head);
                                
                                    $bushead = $get->fullname;
                                } else {
                                    $bushead = 'NA';
                                }
               

                                $result7['bu_head'] = $bushead;
            $zone_head = mysqli_query($con, "SELECT z.`fullname` FROM `module_set_position` x, `module_prj_assignment` y,  `mstr_emp` z WHERE x.`abbreviation` = 'ZH' AND x.`position`=y.`id` AND y.`prj_id` = '$mrn_ftch->prj_id' AND x.`head_name` = z.`id` AND x.`status` = '1'");
                                if (mysqli_num_rows($zone_head)>0) {
                                        $get = mysqli_fetch_object($zone_head);
                                        
                                            $zonehd = $get->fullname;
                                        } else {
                                            $zonehd = 'NA';
                                        }
                $result7['zone_head'] = $zonehd;
                 
            
            if($mrn_ftch->transporter!=''){
                $result7['transporter']= $mrn_ftch->transporter;
            } else{
                $result7['transporter'] = 'NA';
            }
            if($mrn_ftch->consgnmnt_no!=''){
                $result7['consgnmnt_no']= $mrn_ftch->consgnmnt_no;
            } else{
                $result7['consgnmnt_no'] = 'NA';
            }
            $result7['trnId']= $mrn_ftch->trnId;
            $po_qry = mysqli_query($con, "SELECT y.`pr_no`, y.`ref_po_no` FROM `prj_dispatch` x, `prj_dispatch_initial_pr_material` y WHERE x.`inv_no` = '$mrn_ftch->inv_no' AND x.`suplr_name_id` = '$mrn_ftch->suplr_name_id' AND x.`unique_id` = y.`unique_id` AND x.`unique_id` = '$mrn_ftch->unique_id' AND x.`status` = '1' GROUP BY y.`pr_no`");
    while ($ft_po = mysqli_fetch_object($po_qry)){
        array_push($pr_no, $ft_po->pr_no);
        array_push($po_no, $ft_po->ref_po_no);
    }
    $result7['listPr'] = implode(', ', $pr_no);
    $result7['listPo'] = implode(', ', $po_no);
            array_push($response,$result7);

               
                $ftqry = mysqli_query($con, "SELECT z.`modl_id`,z.`uom`,z.`ref_inv_no`,a.`material_name` FROM `prj_mrn` x,`prj_dispatch_initial_po_material` z, `prj_material` a,`prj_dispatch` y WHERE  x.`inv_no` = z.`ref_inv_no` AND x.`suplr_name_id` = y.`suplr_name_id` AND z.`modl_id`=a.`id` AND y.`unique_id`= z.`unique_id` AND y.`ordr_dte`= x.`ordr_dt`  AND z.`dispatched_qty` <> 0 AND x.`id`=".$id." GROUP BY z.`modl_id`"); 

                $i = 0;
                while ($fetch = mysqli_fetch_object($ftqry))
                {
                $i++;
                
                $inv_mtrl_qry=mysqli_query($con, "SELECT SUM(o.total) as k FROM (SELECT x.`dispatched_qty` AS total FROM `prj_dispatch_initial_po_material` x,`prj_dispatch` z WHERE x.`ref_inv_no` = '".$fetch->ref_inv_no."' AND z.`status`='1' AND x.`unique_id`= z.`unique_id` AND x.`ref_inv_no`= z.`inv_no` AND x.`modl_id` = ".$fetch->modl_id.") AS o") ;
                $disp_qty_qry = mysqli_fetch_object($inv_mtrl_qry);

                    $result2['sl_no']= $i;
                    $result2['mat_name']= $fetch->material_name;
                    $result2['apndnw_id']= $fetch->id;
                    $result2['mat_id']= $fetch->modl_id;
                    $result2['mat_uom']= $fetch->uom;
                    $result2['qty_disp']= $disp_qty_qry->k;

                    array_push($response2,$result2);
                }

        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['mrn_details'] = $response;
        $result['material_details'] = $response2;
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