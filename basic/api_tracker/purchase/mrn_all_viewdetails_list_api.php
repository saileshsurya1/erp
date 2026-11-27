<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
include_once'../../approvalmatrixfunction.php';
 
$data = json_decode(file_get_contents("php://input"));

if( !empty($data->id) && !empty($data->user_id) && !empty($data->auth)){    

    $user_id = $data->user_id;
    $auth = $data->auth; 
    $id = $data->id; 
    //$mrn_status = $data->mrn_status; 
    //$unique_id = $data->unique_id; 
    $detailsList=array();
    $fetchmatdata=array();
    $fetchapprv=array();
    $response=array();
    $response2=array();
    $response3=array();
    $response4=array();
    $response5=array();
    $response6=array();
    $po_no = array();
    $pr_no = array();


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 
    //$mrn_qry = mysqli_query($con, "SELECT x.*,y.`inventory_name`,z.`supplier_name`,a.`fullname` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`mstr_emp` a WHERE x.`suplr_name_id` = z.`id` AND x.`createdby_id`=a.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1' AND x.`id`=".$id);
    $mrn_qry = mysqli_query($con,"SELECT x.*,y.`inventory_name`,z.`supplier_name`,a.`fullname`, c.`organisation`, d.`pname`, e.`spname`, b.`transporter`, b.`consgnmnt_no`, b.`unique_id` as trnId, b.`dispatch_from` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`mstr_emp` a, `prj_dispatch` b, `prj_organisation` c, `prj_project` d, `prj_subproject` e WHERE x.`suplr_name_id` = z.`id` AND x.`rspnb_prsn_id`=a.`id` AND x.`godwn_id` = y.`id` AND b.`ordr_dte` = x.`ordr_dt` AND b.`org_name_id` = c.`id` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` AND d.`id` = b.`prj_id` AND e.`id` = b.`sp_id` AND x.`status`='1' AND x.`id`=".$id);
    $mrn_ftch = mysqli_fetch_object($mrn_qry);

    $result7['order_date']= $mrn_ftch->ordr_dt;
    $result7['supplier_name']= $mrn_ftch->supplier_name;
    $result7['invoice_number']= $mrn_ftch->inv_no;
    $result7['godown_name']= $mrn_ftch->inventory_name;
    $result7['contact_no']= $mrn_ftch->dispatch_cntact_no;
    $result7['arrival_date']= $mrn_ftch->arrival_dte;
    $result7['dispatch_from']= $mrn_ftch->dispatch_from;
    $result7['mrn_no']= $mrn_ftch->mrn_no;
    $result7['mrn_date']= $mrn_ftch->mrn_dte;
    $result7['created_by']= getAllemployeedetails($con, $mrn_ftch->rspnb_prsn_id, true);
    $result7['org']= $mrn_ftch->organisation;
    $result7['pname']= $mrn_ftch->pname;
    $result7['spname']= $mrn_ftch->spname;
        if($mrn_ftch->bu!=''){
            $result7['bu']= $mrn_ftch->bu;
        } else{
            $result7['bu'] = 'NA';
        }
            if($mrn_ftch->zone!=''){
                $result7['zone']= $mrn_ftch->zone;
            } else{
                $result7['zone'] = 'NA';
            }
            if($mrn_ftch->bu_head!=''){
                $result7['bu_head']= $mrn_ftch->bu_head;
            } else{
                $result7['bu_head'] = 'NA';
            }
            if($mrn_ftch->zone_head!=''){
                $result7['zone_head']= $mrn_ftch->zone_head;
            } else{
                $result7['zone_head'] = 'NA';
            }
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
            if($mrn_ftch->driver_nm!=''){
                $result7['driver_nm']= $mrn_ftch->driver_nm;
            } else{
                $result7['driver_nm'] = 'NA';
            }
            if($mrn_ftch->driver_dl!=''){
                $result7['driver_dl']= $mrn_ftch->driver_dl;
            } else{
                $result7['driver_dl'] = 'NA';
            }
            if($mrn_ftch->driver_contact!=''){
                $result7['driver_contact']= $mrn_ftch->driver_contact;
            } else{
                $result7['driver_contact'] = 'NA';
            }
            $result7['trnId']= $mrn_ftch->trnId;
            
    $po_qry = mysqli_query($con, "SELECT y.`pr_no`, y.`ref_po_no` FROM `prj_dispatch` x, `prj_dispatch_initial_pr_material` y WHERE x.`inv_no` = '$mrn_ftch->inv_no' AND x.`suplr_name_id` = '$mrn_ftch->suplr_name_id' AND x.`unique_id` = y.`unique_id` AND x.`unique_id` = '$mrn_ftch->unique_id' AND x.`status` = '1' GROUP BY y.`ref_po_no`");
    while ($ft_po = mysqli_fetch_object($po_qry)){
                        
                        array_push($po_no, $ft_po->ref_po_no);
                    }
                    $pr_qry = mysqli_query($con, "SELECT y.`pr_no`, y.`ref_po_no` FROM `prj_dispatch` x, `prj_dispatch_initial_pr_material` y WHERE x.`inv_no` = '$mrn_ftch->inv_no' AND x.`suplr_name_id` = '$mrn_ftch->suplr_name_id' AND x.`unique_id` = y.`unique_id` AND x.`unique_id` = '$mrn_ftch->trnId' AND x.`status` = '1' GROUP BY y.`pr_no`");
                    while ($ft_pr = mysqli_fetch_object($pr_qry)){
                        array_push($pr_no, $ft_pr->pr_no);
                        
                    }
    $result7['listPr'] = implode(', ', $pr_no);
    $result7['listPo'] = implode(', ', $po_no);
    if($mrn_ftch->loaded_vehicle!=''){
        $result7['loaded_vehicle']= $mrn_ftch->loaded_vehicle;
    } else{
        $result7['loaded_vehicle'] = 'NA';
    }
    
    if($mrn_ftch->unloaded_vehicle!=''){
        $result7['unloaded_vehicle']= $mrn_ftch->unloaded_vehicle;
    } else{
        $result7['unloaded_vehicle'] = 'NA';
    }
    
    if($mrn_ftch->store_space_before!=''){
        $result7['store_space_before']= $mrn_ftch->store_space_before;
    } else{
        $result7['store_space_before'] = 'NA';
    }
    
    if($mrn_ftch->store_space_after!=''){
        $result7['store_space_after']= $mrn_ftch->store_space_after;
    } else{
        $result7['store_space_after'] = 'NA';
    }
    
    if($mrn_ftch->way_slip_load!=''){
        $result7['way_slip_load']= $mrn_ftch->way_slip_load;
    } else{
        $result7['way_slip_load'] = 'NA';
    }
    
    if($mrn_ftch->way_slip_wo_load!=''){
        $result7['way_slip_wo_load']= $mrn_ftch->way_slip_wo_load;
    } else{
        $result7['way_slip_wo_load'] = 'NA';
    }
    if($mrn_ftch->lr_attach!=''){
        $result7['lr_attach']= $mrn_ftch->lr_attach;
    } else{
        $result7['lr_attach'] = 'NA';
    }
    
    if($mrn_ftch->eway_bill!=''){
        $result7['eway_bill']= $mrn_ftch->eway_bill;
    } else{
        $result7['eway_bill'] = 'NA';
    }
    
    if($mrn_ftch->lr_attach!=''){
        $result7['lr_attach']= $mrn_ftch->lr_attach;
    } else{
        $result7['lr_attach'] = 'NA';
    }
    
    
    $result7['invoice_attach']= $mrn_ftch->mrn_attachment;

    array_push($response,$result7);

               
                $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`material_name` FROM `prj_mrn_material_received` x,`prj_material` y WHERE x.`mrn_matid`=y.`id` AND x.`status` = '1' AND x.`mrn_qty_recv` <> 'No' AND x.`unique_id`=".$mrn_ftch->id);

                $i = 0;
                while ($fetchs = mysqli_fetch_object($sql_fetchs))
                {
                    $i++;

                    $disp_qty_qry = mysqli_fetch_object($inv_mtrl_qry);
                    $result2['sl_no']= $i;
                    $result2['mat_name']= $fetchs->material_name;
                    $result2['mat_uom']= $fetchs->mrn_uom;
                    $result2['qty_disp']= $fetchs->mrn_qty_disp;
                    $result2['qty_rcv']= $fetchs->mrn_qty_recv;
                    $result2['shrt_excs']= $fetchs->shrt_excs;
                    if($fetchs->matrl_attach!=''){
                    $result2['matrl_attach']= $fetchs->matrl_attach;
                    } else{
                    $result2['matrl_attach'] = 'NA';
                    }
                    
                    array_push($response2,$result2);
                }
                $sql2 = "SELECT x.* FROM `prj_mrn_attachment` x, `prj_mrn` y  WHERE x.`mrn_id`='$mrn_ftch->id'  and y.`id` = x.`mrn_id`  and x.`status` ='1' ";

          $res2 = mysqli_query($con, $sql2);
            $k = 0;
          while($row2 = mysqli_fetch_object($res2)){ 
            if($row2->mrn_attach!=''){
                $k++;
             $result4['mrn_attach']= $row2->mrn_attach;
                array_push($response4,$result4);
        } }
        $sql2 = "SELECT x.* FROM `prj_mrn_toll_attachment` x, `prj_mrn` y  WHERE x.`mrn_id`='$mrn_ftch->id'  and y.`id`=x.`mrn_id`";
          $res2 = mysqli_query($con, $sql2);
             $l = 0;
          while($row2 = mysqli_fetch_object($res2)){
            if($row2->toll_attach!=''){
                $l++;
           $result5['toll_attach']= $row2->toll_attach;
                array_push($response5,$result5);
        } }
        $sql2 = "SELECT x.* FROM `prj_mrn_all_attachment` x, `prj_mrn` y  WHERE x.`mrn_id`='$mrn_ftch->id'  and y.`id`=x.`mrn_id`";
          $res2 = mysqli_query($con, $sql2);
             $m = 0;
          while($row2 = mysqli_fetch_object($res2)){
            if($row2->attach!=''){
                $m++;
         $result6['other_name']= $row2->name;
           $result6['other_attach']= $row2->attach;
                array_push($response6,$result6);
        } }
            $nm_qry = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `prj_mrn_updates` x,`mstr_emp` y WHERE x.`unique_id`='$mrn_ftch->id' AND x.`updt_by_id`=y.`id`");
            $j = 0;
            while ($emp_ft = mysqli_fetch_object($nm_qry))
            {
                $j++;
                if ($emp_ft->act_status == '3') {

                                       $result3['status'] = 'RECHECKED';
                                    } else if ($emp_ft->act_status == '6') {

                                       $result3['status'] = 'CANCELED';
                                    }else if ($emp_ft->act_status == '4') {

                                       $result3['status'] = 'HOLD';
                                    } else if ($emp_ft->act_status == '1') {

                                       $result3['status'] = 'APPROVED';
                                    } else if ($emp_ft->act_status == '10') {

                                       $result3['status'] = 'RAISED';
                                    }else{
                                            $result3['status'] = $emp_ft->remark;
                                      
                                    }
                $result3['sl_no']= $j;
                $result3['fullname']= getemployeedetails($con, $emp_ft->updt_by_id);
                $result3['up_msg']= $emp_ft->up_msg;
                $result3['updt_dt']= $emp_ft->updt_dt;
                $result3['ip_address']= $emp_ft->ip_address;
                array_push($response3,$result3);
            }

        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['mrn_details'] = $response;
        $result['material_details'] = $response2;
        $result['mrn_update_details'] = $response3;
        $result['mrn_attach'] = $response4;
        $result['toll_attach'] = $response5;
        $result['all_other_attach'] = $response6;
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