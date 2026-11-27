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
    $mrn_status = $data->mrn_status; 
    $unique_id = $data->unique_id; 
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

            $mrn_qry = mysqli_query($con,"SELECT x.*,y.`inventory_name`,z.`supplier_name`,a.`fullname`, c.`organisation`, d.`pname`,  b.`prj_id`, e.`spname`, b.`transporter`, b.`consgnmnt_no`, b.`unique_id` as trnId, b.`dispatch_from` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`mstr_emp` a, `prj_dispatch` b, `prj_organisation` c, `prj_project` d, `prj_subproject` e WHERE x.`suplr_name_id` = z.`id` AND x.`rspnb_prsn_id`=a.`id` AND x.`godwn_id` = y.`id` AND b.`ordr_dte` = x.`ordr_dt` AND b.`org_name_id` = c.`id` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` AND d.`id` = b.`prj_id` AND e.`id` = b.`sp_id` AND x.`status`='1' AND x.`id`=".$id);
            $mrn_ftch = mysqli_fetch_object($mrn_qry);
            $result7['order_date']= date('d/m/Y' , strtotime($mrn_ftch->ordr_dt));
            $result7['supplier_name']= $mrn_ftch->supplier_name;
            $result7['godown_name']= $mrn_ftch->inventory_name;
            $result7['inv_no']= $mrn_ftch->inv_no;
            $result7['contact_no']= $mrn_ftch->dispatch_cntact_no;
            $result7['arrival_date']= date('d/m/Y' , strtotime($mrn_ftch->arrival_dte));
            $result7['dispatch_from']= $mrn_ftch->dispatch_from;
            $result7['created_by']= getAllemployeedetails($con, $mrn_ftch->rspnb_prsn_id, true);
            $result7['org']= $mrn_ftch->organisation;
            $result7['pname']= $mrn_ftch->pname;
            $result7['spname']= $mrn_ftch->spname;
            $result7['mrn_date']= date('d/m/Y' , strtotime($mrn_ftch->mrn_dte));
            $result7['mrn_no']= $mrn_ftch->mrn_no;
            $result7['invoice_number']= $mrn_ftch->inv_no;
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
                    $po_qry = mysqli_query($con, "SELECT y.`pr_no`, y.`ref_po_no` FROM `prj_dispatch` x, `prj_dispatch_initial_pr_material` y WHERE x.`inv_no` = '$mrn_ftch->inv_no' AND x.`suplr_name_id` = '$mrn_ftch->suplr_name_id' AND x.`unique_id` = y.`unique_id` AND x.`unique_id` = '$mrn_ftch->trnId' AND x.`status` = '1' GROUP BY y.`ref_po_no`");
                    while ($ft_po = mysqli_fetch_object($po_qry)){
                        
                        array_push($po_no, $ft_po->ref_po_no);
                    }
                    $pr_qry = mysqli_query($con, "SELECT y.`pr_no`, y.`ref_po_no` FROM `prj_dispatch` x, `prj_dispatch_initial_pr_material` y WHERE x.`inv_no` = '$mrn_ftch->inv_no' AND x.`suplr_name_id` = '$mrn_ftch->suplr_name_id' AND x.`unique_id` = y.`unique_id` AND x.`unique_id` = '$mrn_ftch->trnId' AND x.`status` = '1' GROUP BY y.`pr_no`");
                    while ($ft_pr = mysqli_fetch_object($pr_qry)){
                        array_push($pr_no, $ft_pr->pr_no);
                        
                    }
                    $result7['listPr'] = implode(', ', $pr_no);
                    $result7['listPo'] = implode(', ', $po_no);

            if ($mrn_status != 0)
            {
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
                    
                    if($mrn_ftch->mrn_attachment!=''){
                    $result7['invoice_attach']= $mrn_ftch->mrn_attachment;
                    } else{
                        $result7['invoice_attach'] = 'NA';
                    }
                 $res2 = "SELECT x.* FROM `prj_mrn_attachment` x, `prj_mrn` y  WHERE x.`mrn_id`='$mrn_ftch->id'  and y.`id` = x.`mrn_id`  and x.`status` ='1' ";
                while($row2 = mysqli_fetch_object($res2)){ 
                    if($row2->mrn_attach!=''){
                        $result7['mrn_attach']= $row2->mrn_attach;
                    }
                }
            }
            


            if ($mrn_status == 0)

            {  if($mrn_ftch->bu!=''){$result7['bu'] = $mrn_ftch->bu;} else{
                $srch_uname=mysqli_query($con,"SELECT y.`unit_name`, y.`id` FROM `module_prj_assignment` x, `module_bsns_unit` y WHERE x.`bsnsunit_id`=y.`id` AND x.`prj_id` = '$mrn_ftch->prj_id' AND x.`status` = '1'");
                            if(mysqli_num_rows($srch_uname)>0){
                                             $uname = mysqli_fetch_object($srch_uname);
                                         $unit_name = $uname->unit_name;
                                     }else{
                                            $unit_name = 'NA';
                                     }

                                     $result7['bu'] = $unit_name;
            }
            if($mrn_ftch->zone!=''){$result7['zone'] = $mrn_ftch->zone;} else{
            $srch_zname=mysqli_query($con,"SELECT y.`zone_name`, y.`id` FROM `module_prj_assignment` x, `module_zone` y WHERE x.`zone_id` =y.`id` AND x.`prj_id` = '$mrn_ftch->prj_id' AND x.`status` = '1'");
                                if(mysqli_num_rows($srch_zname)>0){
                                             $zname = mysqli_fetch_object($srch_zname);
                                             $zone_name = $zname->zone_name;
                                         }else{
                                            $zone_name = 'NA';
                                     } 
                                      $result7['zone'] = $zone_name;
            }
            if($mrn_ftch->bu_head!=''){$result7['bu_head'] = $mrn_ftch->bu_head;} else{
            $bsnsunit_head = mysqli_query($con, "SELECT z.`fullname`, y.`id` FROM `module_set_position` x, `module_bsns_unit` y,  `mstr_emp` z WHERE x.`abbreviation` = 'BH' AND x.`position`=y.`id` AND y.`id` = '$zname->id' AND x.`head_name` = z.`id` AND x.`status` = '1'");
                                if (mysqli_num_rows($bsnsunit_head)>0) {
                                $get = mysqli_fetch_object($bsnsunit_head);
                                
                                    $bushead = $get->fullname;
                                } else {
                                    $bushead = 'NA';
                                }
               

                                $result7['bu_head'] = $bushead;
            }
            if($mrn_ftch->zone_head!=''){$result7['zone_head'] = $mrn_ftch->zone_head;} else{
            $zone_head = mysqli_query($con, "SELECT z.`fullname` FROM `module_set_position` x, `module_zone` y,  `mstr_emp` z WHERE x.`abbreviation` = 'ZH' AND x.`position`=y.`id` AND y.`id` = '$zname->id' AND x.`head_name` = z.`id` AND x.`status` = '1'");
                                if (mysqli_num_rows($zone_head)>0) {
                                        $get = mysqli_fetch_object($zone_head);
                                        
                                            $zonehd = $get->fullname;
                                        } else {
                                            $zonehd = 'NA';
                                        }
                $result7['zone_head'] = $zonehd;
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
                $ftqry = mysqli_query($con, "SELECT z.`modl_id`,z.`uom`,z.`ref_inv_no`,a.`material_name` FROM `prj_mrn` x,`prj_dispatch_initial_po_material` z, `prj_material` a,`prj_dispatch` y WHERE  x.`inv_no` = z.`ref_inv_no` AND x.`suplr_name_id` = y.`suplr_name_id` AND z.`modl_id`=a.`id` AND y.`unique_id`= z.`unique_id` AND IF(z.`ref_inv_no` != '', z.`ref_inv_no` = y.`inv_no`,'') AND y.`ordr_dte`= x.`ordr_dt`  AND z.`dispatched_qty` <> 0 AND x.`id`=".$id." GROUP BY z.`modl_id`");

                $i = 0;
                while ($fetch = mysqli_fetch_object($ftqry))
                {
                    $po_qry = mysqli_query($con, "SELECT y.* FROM `prj_dispatch` x, `prj_dispatch_initial_po_material` y WHERE y.`modl_id` = '$fetch->modl_id' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = '" . $mrn_ftch->inv_no . "','')  AND x.`suplr_name_id` = '$mrn_ftch->suplr_name_id' AND x.`unique_id` = y.`unique_id` AND x.`unique_id` = '$mrn_ftch->trnId' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = x.`inv_no`,'')   AND y.`dispatched_qty` <> '' GROUP BY y.`po_no`,`modl_id`");
               $ft_po = mysqli_fetch_object($po_qry);                   
                
                
                $sql_fetch_amt = mysqli_query($con,"SELECT b.`rate`, b.`gst_rate` FROM `prj_po_order` x,`prj_quotation_material` b  WHERE x.`po_no` = '$ft_po->po_no' AND x.`unique_id`=b.`unique_id` AND b.`matid` = '$fetch->modl_id'");
                    
                $fetch_amt = mysqli_fetch_object($sql_fetch_amt);
                    $i++;
                    $inv_mtrl_qry=mysqli_query($con, "SELECT SUM(o.total) as k FROM (SELECT x.`dispatched_qty` AS total FROM `prj_dispatch_initial_po_material` x,`prj_dispatch` z WHERE x.`ref_inv_no` = '".$fetch->ref_inv_no."' AND x.`unique_id` = '$mrn_ftch->trnId' AND z.`status`='1' AND x.`unique_id`= z.`unique_id` AND IF(x.`ref_inv_no` != '', x.`ref_inv_no` = z.`inv_no`,'') AND x.`modl_id` = ".$fetch->modl_id.") AS o") ;

                    $disp_qty_qry = mysqli_fetch_object($inv_mtrl_qry);
                    $result2['sl_no']= $i;
                    $result2['mat_name']= $fetch->material_name;
                    $result2['mat_rate']= $fetch_amt->rate;
                    $result2['mat_id']= $fetch->modl_id;
                    $result2['uom']= $fetch->uom;
                    $result2['qty_disp']= $disp_qty_qry->k;
                    $result2['apndnw_id']= "";
                    $result2['qty_rcv']= "";
                        $result2['qty_short']= "";
                    if ($disp_qty_qry->k == '0')
                        {
                            $readonly= 'readonly';
                            $result2['readonly']= $readonly;
                        }
                    array_push($response,$result2);

                    
                }
            }
            else if ($mrn_status == 1 || $mrn_status == 2 || $mrn_status == 3)
            {
                //echo "SELECT SUM(o.total) as k FROM (SELECT x.`dispatched_qty` AS total FROM `prj_dispatch_initial_po_material` x,`prj_dispatch` z WHERE x.`unique_id` = '" . $fetch->unique_id . "' AND IF(x.`ref_inv_no` != '', x.`ref_inv_no` = '" . $fetch->ref_inv_no . "','') AND z.`status`='1' AND x.`unique_id`= z.`unique_id` AND IF(x.`ref_inv_no` != '', x.`ref_inv_no` = z.`inv_no`,'')  AND x.`modl_id` = " . $fetch->modl_id . " ) AS o";
                $ftqry = mysqli_query($con,"SELECT x.*,y.`material_name` FROM `prj_mrn_material_received` x,`prj_material` y WHERE x.`mrn_matid`=y.`id` AND x.`status` = '1' AND x.`mrn_qty_recv` <> 'No' AND x.`unique_id`=".$mrn_ftch->id);

                    $i = 1;
                    while ($fetchs = mysqli_fetch_object($ftqry))
                    {
                
                
                         $po_qry = mysqli_query($con, "SELECT y.* FROM `prj_dispatch` x, `prj_dispatch_initial_po_material` y WHERE y.`modl_id` = '$fetchs->mrn_matid' AND y.`ref_inv_no` = '$mrn_ftch->inv_no' AND x.`suplr_name_id` = '$mrn_ftch->suplr_name_id' AND x.`unique_id` = y.`unique_id` AND x.`unique_id` = '$mrn_ftch->trnId'  AND y.`dispatched_qty` <> '' GROUP BY y.`po_no`,y.`modl_id`");
               $ft_po = mysqli_fetch_object($po_qry);                   
                
                
                $sql_fetch_amt = mysqli_query($con,"SELECT b.`rate`, b.`gst_rate` FROM `prj_po_order` x,`prj_quotation_material` b  WHERE x.`po_no` = '$ft_po->po_no' AND x.`unique_id`=b.`unique_id` AND b.`matid` = '$fetchs->mrn_matid'");
                    
                $fetch_amt = mysqli_fetch_object($sql_fetch_amt);
                        $i++;
                        $result2['sl_no']= $i;
                        $result2['mat_name']= $fetchs->material_name;
                        $result2['mat_rate']= $fetch_amt->rate;
                        $result2['mat_id']= $fetchs->mrn_matid;
                        $result2['apndnw_id']= $fetchs->id;
                        $result2['uom']= $fetchs->mrn_uom;
                        $result2['qty_disp']= $fetchs->mrn_qty_disp;
                        $result2['qty_rcv']= $fetchs->mrn_qty_recv;
                        $result2['qty_short']= $fetchs->shrt_excs;
                        if($fetchs->matrl_attach!=''){
                        $result2['matrl_attach']= $fetchs->matrl_attach;
                        } else{
                        $result2['matrl_attach'] = 'NA';
                        }

                        if ($fetch->mrn_qty_disp == '0')
                            {
                                $readonly= 'readonly';
                                $result2['readonly']= $readonly;
                            } 
                        array_push($response,$result2);
                    }
            }
            array_push($response2,$result7);
            $sql2 = "SELECT x.* FROM `prj_mrn_attachment` x, prj_mrn y  WHERE x.`mrn_id`='$id'  and y.id=x.mrn_id  and x.status='1' ";

            $res2 = mysqli_query($con, $sql2);

            while($row2 = mysqli_fetch_object($res2)){ 
                if($row2->mrn_attach!=''){
                    $result4['mrn_attachmenmt']=$row2->mrn_attach;
                    array_push($response4,$result4);
                }
            }
            $sql3 = "SELECT x.* FROM `prj_mrn_toll_attachment` x, prj_mrn y  WHERE x.`mrn_id`='$id'  and y.id=x.mrn_id ";

            $res3 = mysqli_query($con, $sql3);

            while($row3 = mysqli_fetch_object($res3)){ 
                if($row3->toll_attach!=''){
                    $result5['toll_attach']=$row3->toll_attach;
                    array_push($response5,$result5);
                }
            }
            $sql4 = "SELECT x.* FROM `prj_mrn_all_attachment` x, `prj_mrn` y  WHERE x.`mrn_id`='$mrn_ftch->id'  and y.`id`=x.`mrn_id`";
          $res4 = mysqli_query($con, $sql4);
             $m = 0;
          while($row4 = mysqli_fetch_object($res4)){
            if($row4->attach!=''){
                $m++;
         $result6['other_name']= $row4->name;
           $result6['other_attach']= $row4->attach;
                array_push($response6,$result6);
        } }

            $nm_qry = mysqli_query($con, "SELECT x.*,y.`fullname` FROM `prj_mrn_updates` x,`mstr_emp` y WHERE x.`unique_id`='$id' AND x.`updt_by_id`=y.`id` ");
            $j = 0;
            while ($emp_ft = mysqli_fetch_object($nm_qry))
            {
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
                $j++;
                $result3['sl_no']= $j;
                $result3['fullname']= getemployeedetails($con, $emp_ft->updt_by_id);
                $result3['up_msg']= $emp_ft->up_msg;
                $result3['updt_dt']= date('d/m/Y h:i A', strtotime($emp_ft->updt_dt));
                $result3['ip_address']= $emp_ft->ip_address;
                array_push($response3,$result3);
            }

        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['mrn_details'] = $response2;
        $result['materialdetails'] = $response;
        $result['mrn_update_details'] = $response3;
        $result['mrn_attachmnt'] = $response4;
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