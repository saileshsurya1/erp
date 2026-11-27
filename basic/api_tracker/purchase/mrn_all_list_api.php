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
    $page_no = $data->page_no;
    $tab_pane = $data->tab_pane;
    
    $start = ($page_no-1) * 10;
    
    $url = "purchase/panel/mngmrn.php";   
    $menuid = getMenuById($con, $url);
    $dte  = date('Y-m-d'); 
    $maintable = "prj_mrn_updates";
    $request_amount=''; 

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){
        if($tab_pane=="1"){
          $query = "SELECT nt.* FROM (SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`fullname`, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`,  d.`pname`, e.`spname`, b.`unique_id` as trnId, b.`invc_dte` FROM `prj_mrn` x JOIN `prj_inventory` y ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z JOIN `mstr_emp` a ON x.`suplr_name_id` = z.`id` AND a.`id` = x.`rspnb_prsn_id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id` JOIN `prj_project` d  ON d.`id` = b.`prj_id` JOIN `prj_subproject` e ON e.`id` = b.`sp_id` WHERE  x.`status`='1'  AND x.`rspnb_prsn_id` <>'0' AND x.`createdby_id` = '$user_id' UNION ALL SELECT x.*, y.`inventory_name`, z.`supplier_name`, 'NA' as fullname, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`, d.`pname`, e.`spname`, b.`unique_id` as trnId, b.`invc_dte` FROM `prj_mrn` x JOIN `prj_inventory` y  ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z ON  x.`suplr_name_id` = z.`id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id` JOIN `prj_project` d  ON d.`id` = b.`prj_id` JOIN `prj_subproject` e ON e.`id` = b.`sp_id` WHERE  x.`status`='1' AND  x.`rspnb_prsn_id` ='0' AND x.`createdby_id` = '$user_id') AS nt WHERE 1 ORDER BY nt.`id` DESC LIMIT $start, 10";
        }
        if($tab_pane=="7"){
            $query = "SELECT nt.* FROM (SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`fullname`, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`, d.`pname`, e.`spname`, b.`unique_id` as trnId FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z, `mstr_emp` a, `prj_dispatch` b, `prj_organisation` c,`prj_subproject` e, `prj_project` d WHERE    d.`id` = b.`prj_id` AND  e.`id` = b.`sp_id` AND x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1' AND a.`id` = x.`rspnb_prsn_id` AND b.`ordr_dte` = x.`ordr_dt` AND b.`org_name_id` = c.`id` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` AND x.`mrn_status` IN ('0','1') AND (((y.`godown_keeper` = '$user_id' OR y.`godown_mngr` = '$user_id' OR y.`godown_incharge` = '$user_id') AND x.`created_on` < '2023-12-16') OR (x.`rspnb_prsn_id` = '$user_id' AND x.`created_on` > '2023-12-16')) AND x.`rspnb_prsn_id` <> '0' UNION ALL SELECT x.*, y.`inventory_name`, z.`supplier_name`, 'NA' as fullname, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`, d.`pname`, e.`spname`, b.`unique_id` as trnId FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z, `prj_dispatch` b, `prj_organisation` c,`prj_subproject` e, `prj_project` d WHERE d.`id` = b.`prj_id` AND  e.`id` = b.`sp_id` AND x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1'  AND b.`ordr_dte` = x.`ordr_dt` AND b.`org_name_id` = c.`id` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` AND x.`mrn_status` IN ('0','1') AND (((y.`godown_keeper` = '$user_id' OR y.`godown_mngr` = '$user_id' OR y.`godown_incharge` = '$user_id') AND x.`created_on` < '2023-12-16') OR (x.`rspnb_prsn_id` = '$user_id' AND x.`created_on` > '2023-12-16')) AND x.`rspnb_prsn_id` = '0') AS nt WHERE 1 ORDER BY nt.`id` DESC LIMIT $start, 10";
        }
        if($tab_pane=="8"){
    $query = "SELECT * FROM (SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`fullname`, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`,  d.`pname`, e.`spname`, b.`unique_id` as trnId FROM `prj_mrn` x JOIN `prj_inventory` y ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z ON x.`suplr_name_id` = z.`id` JOIN `mstr_emp` a ON a.`id` = x.`rspnb_prsn_id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id` JOIN `prj_project` d  ON d.`id` = b.`prj_id` JOIN `prj_subproject` e ON e.`id` = b.`sp_id` WHERE  x.`status`='1' AND x.`mrn_status`='0' AND  x.`rspnb_prsn_id` <> '0' UNION ALL SELECT x.*, y.`inventory_name`, z.`supplier_name`, 'NA' as fullname, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`,  d.`pname`, e.`spname`, b.`unique_id` as trnId FROM `prj_mrn` x JOIN  `prj_inventory` y ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z ON x.`suplr_name_id` = z.`id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no`  JOIN  `prj_organisation` c ON b.`org_name_id` = c.`id` JOIN `prj_project` d  ON d.`id` = b.`prj_id` JOIN `prj_subproject` e ON e.`id` = b.`sp_id` WHERE  x.`status`='1' AND x.`mrn_status`='0'  AND x.`rspnb_prsn_id` = '0') AS nt WHERE 1 ORDER BY nt.`id` DESC LIMIT $start, 10";
}
if($tab_pane=="2"){
    $query = "SELECT nt.* FROM (SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`fullname`, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`, d.`pname`, e.`spname`, b.`unique_id` as trnId FROM `prj_mrn` x JOIN `prj_inventory` y ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z JOIN `mstr_emp` a ON x.`suplr_name_id` = z.`id` AND a.`id` = x.`rspnb_prsn_id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id` JOIN `prj_project` d  ON d.`id` = b.`prj_id` JOIN `prj_subproject` e ON e.`id` = b.`sp_id` WHERE  x.`status`='1'  AND x.`rspnb_prsn_id` <>'0' UNION ALL SELECT x.*, y.`inventory_name`, z.`supplier_name`, 'NA' as fullname, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`, d.`pname`, e.`spname`, b.`unique_id` as trnId FROM `prj_mrn` x JOIN `prj_inventory` y  ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z ON  x.`suplr_name_id` = z.`id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id` JOIN `prj_project` d  ON d.`id` = b.`prj_id` JOIN `prj_subproject` e ON e.`id` = b.`sp_id` WHERE  x.`status`='1' AND  x.`rspnb_prsn_id` ='0') AS nt WHERE nt.`final_approve` NOT IN ('1','6','3','4') AND nt.`mrn_status` <> '0' AND nt.`createdby_id` = '$user_id' ORDER BY nt.`id` DESC LIMIT $start, 10";
}
if($tab_pane=="3"){
    $query = "SELECT nt.* FROM (SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`fullname`, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`, d.`pname`, e.`spname`, b.`unique_id` as trnId FROM `prj_mrn` x JOIN `prj_inventory` y ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z JOIN `mstr_emp` a ON x.`suplr_name_id` = z.`id` AND a.`id` = x.`rspnb_prsn_id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id` JOIN `prj_project` d  ON d.`id` = b.`prj_id` JOIN `prj_subproject` e ON e.`id` = b.`sp_id` WHERE  x.`status`='1'  AND x.`rspnb_prsn_id` <>'0' UNION ALL SELECT x.*, y.`inventory_name`, z.`supplier_name`, 'NA' as fullname, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`, d.`pname`, e.`spname`, b.`unique_id` as trnId FROM `prj_mrn` x JOIN `prj_inventory` y  ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z ON  x.`suplr_name_id` = z.`id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id` JOIN `prj_project` d  ON d.`id` = b.`prj_id` JOIN `prj_subproject` e ON e.`id` = b.`sp_id` WHERE  x.`status`='1' AND  x.`rspnb_prsn_id` ='0') AS nt WHERE nt.`final_approve` = '1' AND nt.`createdby_id` = '$user_id' ORDER BY nt.`id` DESC LIMIT $start, 10";
}
if($tab_pane=="4"){
    $query = "SELECT nt.* FROM (SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`fullname`, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`, d.`pname`, e.`spname`, b.`unique_id` as trnId FROM `prj_mrn` x JOIN `prj_inventory` y ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z JOIN `mstr_emp` a ON x.`suplr_name_id` = z.`id` AND a.`id` = x.`rspnb_prsn_id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id` JOIN `prj_project` d  ON d.`id` = b.`prj_id` JOIN `prj_subproject` e ON e.`id` = b.`sp_id` WHERE  x.`status`='0'  AND x.`rspnb_prsn_id` <>'0' UNION ALL SELECT x.*, y.`inventory_name`, z.`supplier_name`, 'NA' as fullname, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`, d.`pname`, e.`spname`, b.`unique_id` as trnId FROM `prj_mrn` x JOIN `prj_inventory` y  ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z ON  x.`suplr_name_id` = z.`id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id` JOIN `prj_project` d  ON d.`id` = b.`prj_id` JOIN `prj_subproject` e ON e.`id` = b.`sp_id` WHERE  x.`status`='0' AND  x.`rspnb_prsn_id` ='0') AS nt WHERE nt.`final_approve` = '6' AND nt.`createdby_id` = '$user_id' ORDER BY nt.`id` DESC LIMIT $start, 10";
}
if($tab_pane=="5"){
    $query = "SELECT nt.* FROM (SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`fullname`, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`, d.`pname`, e.`spname`, b.`unique_id` as trnId FROM `prj_mrn` x JOIN `prj_inventory` y ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z JOIN `mstr_emp` a ON x.`suplr_name_id` = z.`id` AND a.`id` = x.`rspnb_prsn_id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id` JOIN `prj_project` d  ON d.`id` = b.`prj_id` JOIN `prj_subproject` e ON e.`id` = b.`sp_id` WHERE  x.`status`='1'  AND x.`rspnb_prsn_id` <>'0' UNION ALL SELECT x.*, y.`inventory_name`, z.`supplier_name`, 'NA' as fullname, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`, d.`pname`, e.`spname`, b.`unique_id` as trnId FROM `prj_mrn` x JOIN `prj_inventory` y  ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z ON  x.`suplr_name_id` = z.`id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id` JOIN `prj_project` d  ON d.`id` = b.`prj_id` JOIN `prj_subproject` e ON e.`id` = b.`sp_id` WHERE  x.`status`='1' AND  x.`rspnb_prsn_id` ='0') AS nt WHERE nt.`final_approve` = '3' AND nt.`createdby_id` = '$user_id' ORDER BY nt.`id` DESC LIMIT $start, 10";
}
if($tab_pane=="6"){
    $query = "SELECT nt.* FROM (SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`fullname`, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`, d.`pname`, e.`spname`, b.`unique_id` as trnId FROM `prj_mrn` x JOIN `prj_inventory` y ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z JOIN `mstr_emp` a ON x.`suplr_name_id` = z.`id` AND a.`id` = x.`rspnb_prsn_id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id` JOIN `prj_project` d  ON d.`id` = b.`prj_id` JOIN `prj_subproject` e ON e.`id` = b.`sp_id` WHERE  x.`status`='1'  AND x.`rspnb_prsn_id` <>'0' UNION ALL SELECT x.*, y.`inventory_name`, z.`supplier_name`, 'NA' as fullname, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`, d.`pname`, e.`spname`, b.`unique_id` as trnId FROM `prj_mrn` x JOIN `prj_inventory` y  ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z ON  x.`suplr_name_id` = z.`id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id` JOIN `prj_project` d  ON d.`id` = b.`prj_id` JOIN `prj_subproject` e ON e.`id` = b.`sp_id` WHERE  x.`status`='1' AND  x.`rspnb_prsn_id` ='0') AS nt WHERE nt.`final_approve` = '4' AND nt.`createdby_id` = '$user_id' ORDER BY nt.`id` DESC LIMIT $start, 10";
}
        $resultqry = mysqli_query($con,$query);
          $i=1;
          while($fetch=mysqli_fetch_object($resultqry))
              {
              $pr_no = array();
              $po_no = array();
              $po_qry = mysqli_query($con, "SELECT y.`ref_po_no` FROM `prj_dispatch` x, `prj_dispatch_initial_pr_material` y WHERE x.`inv_no` = '$fetch->inv_no' AND x.`suplr_name_id` = '$fetch->suplr_name_id' AND x.`unique_id` = y.`unique_id` AND x.`unique_id` = '$fetch->trnId' AND x.`status` = '1' AND y.`dispatched_qty_pr` <> '' GROUP BY y.`ref_po_no`");
                while ($ft_po = mysqli_fetch_object($po_qry)){
                    
                    array_push($po_no, $ft_po->ref_po_no);
                } 
                $pr_qry = mysqli_query($con, "SELECT y.`pr_no` FROM `prj_dispatch` x, `prj_dispatch_initial_pr_material` y WHERE x.`inv_no` = '$fetch->inv_no' AND x.`suplr_name_id` = '$fetch->suplr_name_id' AND x.`unique_id` = y.`unique_id` AND x.`unique_id` = '$fetch->trnId' AND x.`status` = '1' AND y.`dispatched_qty_pr` <> '' GROUP BY y.`pr_no`");
                while ($ft_pr = mysqli_fetch_object($pr_qry)){
                    array_push($pr_no, $ft_pr->pr_no);
                    
                }
                   
				$dept_id=getdeptid($con,$fetch->createdby_id);
				
                if($fetch->final_approve==4){
                $result4 = mysqli_query($con, "SELECT `updt_by_id` FROM $maintable WHERE `unique_id` = ".$fetch->id." ORDER BY `id` DESC LIMIT 1");
                $fetch4 = mysqli_fetch_object($result4);
               $approvers_array = array($fetch4->updt_by_id); 
            }else{
            $approver = checkbutton($con, $menuid, $fetch->apprval_flag, $fetch->final_approve, $fetch->prj_id, $fetch->sp_id, $dept_id, $request_amount, $maintable, 'unique_id', $fetch->id, 'updt_by_id', 'act_status', $fetch->createdby_id,'mrn_status');
            $approvers_array = explode(",", $approver); 
            }
			if(($fetch->mrn_status == '2' || $fetch->mrn_status == '3')  && ($fetch->hold_flag == '0') && ($fetch->final_approve == '0' || $fetch->final_approve == '2')){
         $pendWith = payliststatuswith($con, $menuid, $fetch->apprval_flag, $fetch->final_approve, $fetch->prj_id, $fetch->sp_id, $dept_id, $request_amount, $fetch->createdby_id, $maintable, 'unique_id', 'updt_by_id', 'act_status', $fetch->id, $fetch->id, 'mrn_status');
      } else{
        if($fetch->status == '0'){
          $canceler = array();
          array_push($canceler, $fetch->canceled_by);
          $cancelBy = getEmpByName($con, $canceler);
          $pendWith = "Canceled by ".$cancelBy[0];      
        }if($fetch->mrn_status != '0'){  
        $pendWith = statuswithother($con,$maintable,'unique_id',$fetch->id,$fetch->final_approve,"updt_by_id");
      }else{$pendWith ='';}
      }
					$result2['po_no.'] = implode(',', $po_no);
					$result2['pr_no.'] = implode(',', $pr_no);
                    $result2['sl_no.']=$i;
                    $result2['toolsname']=$fetch->supplier_name;
                    $result2['org_name']=$fetch->organisation;
                    $result2['pname']=$fetch->pname;
                    $result2['spname']=$fetch->spname;
                    $inv_no = $fetch->inv_no.'('.date("d/m/Y",strtotime($fetch->invc_dte)).')';
                    $result2['invoice_no']=$inv_no;
                    $result2['inventory_name']=$fetch->inventory_name;
                    
                    $result2['dispatch_cntact_no']=$fetch->dispatch_cntact_no;
                    $result2['resp_person_name']=getAllemployeedetails($con, $fetch->rspnb_prsn_id, true);
                    if($fetch->mrn_status == '0' ){ $mrn_no= 'NA';} else { $mrn_no= $fetch->mrn_no; }
                    $result2['mrn_no']=$mrn_no;
                    if($fetch->mrn_dte == '0000-00-00'){ $mrndte= 'NA';} else{ $mrndte= date("d/m/Y", strtotime($fetch->mrn_dte));}
                       $result2['mrndte']=$mrndte;
                    if($fetch->arrival_dte=='0000-00-00'){$arrival_dte='NA';}else{$arrival_dte=date("d/m/Y", strtotime($fetch->arrival_dte));}
                    $result2['arrival_dte']=$arrival_dte;
                    if(isset($fetch->apprval_flag) && $fetch->apprval_flag !=''){
                    if($fetch->status == '0'){
                    $mrn_status = 'Canceled';
                  }
                  else if($fetch->mrn_status == '1'){
                    $mrn_status = 'Rechecked';
                  }
                  else if($fetch->hold_flag != '0'){
                      $mrn_status = 'Hold';
                    }
                else{ 
                    if($fetch->mrn_status == '0'){
                      $mrn_status = 'Raised';
                      } 
                      else if($fetch->mrn_status == '3'){
                      $mrn_status = 'Approved';
                      }
                      else if($fetch->remark == ''){
                      $mrn_status = 'Submitted';
                      }
                    else{

                      $mrn_status = $fetch->remark;

                    }
    }
                            
        }   
        $result2['rspnsbl_prsn'] = $fetch->fullname;
        //if((($fetch->mrn_status == 0 || $fetch->mrn_status == 1 )  && ((($fetch->godown_keeper == $user_id) || ($fetch->godown_mngr == $user_id) || ($fetch->godown_incharge == $user_id) && strtotime($fetch->created_on) < $todte) || ($fetch->rspnb_prsn_id == $user_id && strtotime($fetch->created_on) > $todte))) || (($fetch->mrn_status == 2) && (in_array($user_id,$approvers_array )))){
        if((($fetch->mrn_status == 0 || $fetch->mrn_status == 1 )  && ((($fetch->godown_keeper == $user_id) || ($fetch->godown_mngr == $user_id) || ($fetch->godown_incharge == $user_id) && strtotime($fetch->created_on) < $todte) || ($fetch->rspnb_prsn_id == $user_id && strtotime($fetch->created_on) > $todte)))){
            //$viewlink="addmrn.php?id=". $fetch->id ."&u_id=". $fetch->unique_id ."&mrn_status=". $fetch->mrn_status;
            $viewbtn="addmrn";
            }else{
            if($fetch->mrn_status == '0') {  
                //$viewlink="vw_intial_mrn.php?id=". $fetch->id ."&u_id=". $fetch->unique_id;
                $viewbtn="intial_mrn";
            } else{
                 //$viewlink="viewmrn.php?id=". $fetch->id;
                 $viewbtn="viewmrn";
            }}
            if($fetch->mrn_status == '0') {
                                
                            }else{
                                
                            }
        
                    $result2['view_btn']=$viewbtn;
                            if($fetch->mrn_status == '3') {
                                $printlink="printmrn.php?id=".$fetch->id;
                            }else{
                                $printlink="";
                            }
                    $result2['print_btn']=$printlink;
                       $result2['mrn_status']=$mrn_status;
                       $result2['pend_with']=$pendWith;
                    $result2['id']=$fetch->id;
                    $result2['unique_id']=$fetch->unique_id;
                    $result2['mrnStatus']=$fetch->mrn_status;
                    array_push($response2,$result2);
                $i++;

              }
       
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