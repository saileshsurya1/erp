<?php require_once('../../auth.php'); 
  require_once('../../config.php');
  function amountCalcultion($con, $prNo, $poNo, $unique_id, $invNo){
    $total_amount = 0;
    $qrt12 = mysqli_query($con,"SELECT y.`dispatched_qty_pr` as dsq, y.`matrl_id_pr` as matId FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a WHERE a.`status`='1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id` AND  y.`pr_no` = '$prNo' AND  y.`ref_po_no` = '$poNo' AND a.`unique_id` = '$unique_id' AND y.`ref_inv_no` = '$invNo'");
    while($ftc12 = mysqli_fetch_object($qrt12)){

    $ftch_mat = mysqli_query($con,"SELECT y.* FROM `prj_quotation_material` y, `prj_po_order` z WHERE y.`unique_id` = z.`unique_id` AND y.`matid` = '$ftc12->matId' AND z.`po_no` = '$poNo' AND y.`status`='1'");
    $fetchmat = mysqli_fetch_object($ftch_mat);
     $amount = (int)$ftc12->dsq*(int)$fetchmat->rate;
     $gst_amount = ((int)$ftc12->dsq*(int)$fetchmat->rate*(int)$fetchmat->gst_rate)/100;
     $total_amount = $total_amount + ($amount+$gst_amount);
 }
     return $total_amount;
}

function amountCalcultion1($con, $prNo, $poNo, $unique_id, $invNo){
    $total_amount = 0;
    $qry6 = mysqli_query($con,"SELECT x.* FROM `prj_shot_mrn_pr` x, `prj_mrn` a  WHERE  x.`pr_no` = '$prNo' AND  x.`po_no` = '$poNo' AND x.`mrn_id` = a.`id`  AND a.`inv_no` = '$invNo' AND a.`unique_id` = '$unique_id' AND a.mrn_status = '3'"); 
if (mysqli_num_rows($qry6) > 0)
{
   $qrt8 =  mysqli_query($con,"SELECT x.`mrn_qty_recv` as dsq, x.`mrn_mat_id` as matId FROM `prj_shot_mrn_pr` x, `prj_mrn` a  WHERE  x.`pr_no` = '$prNo' AND  x.`po_no` = '$poNo' AND x.`mrn_id` = a.`id`  AND a.`inv_no` = '$invNo' AND a.`unique_id` = '$unique_id' AND a.mrn_status = '3'");
}
else{ 
$qrt8 = mysqli_query($con,"SELECT y.`dispatched_qty_pr` as dsq, y.`matrl_id_pr` as matId FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a,  `prj_mrn` b WHERE a.`status`='1' AND b.`status` = '1' AND b.`mrn_status` = '3' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id`  AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` =b.`ordr_dt` AND  y.`pr_no` = '$prNo' AND y.`ref_po_no` = '$poNo' AND a.`unique_id` = '$unique_id' AND y.`ref_inv_no` = '$invNo' ");
}
  while($ftc8 = mysqli_fetch_object($qrt8)){
    $ftch_mat = mysqli_query($con,"SELECT y.* FROM `prj_quotation_material` y, `prj_po_order` z WHERE y.`unique_id` = z.`unique_id` AND y.`matid` = '$ftc8->matId' AND z.`po_no` = '$poNo' AND y.`status`='1'");
    $fetchmat = mysqli_fetch_object($ftch_mat);
     $amount = (int)$ftc8->dsq*(int)$fetchmat->rate;
     $gst_amount = ((int)$ftc8->dsq*(int)$fetchmat->rate*(int)$fetchmat->gst_rate)/100;
     $total_amount = $total_amount + ($amount+$gst_amount);
 }
     return $total_amount;
} 
/*$filename = "prstatus_report_sheet.csv";
$file = fopen($filename,"w");
    $lineData = array("Project","Sub Project","PR No","PR Type","PR Date","PR Approve Date","PR Ageing","Quantity","Amount","PO No","PO Date","PO Ageing","Total Quantity","PO Amount","Dispatch Date","Dispatch Ageing","Quantity","Amount","MRN No","MRN Date","MRN Ageing","MRN Quantity","Amount","Total Ageing");
    fputcsv($file,$lineData);
     //$search_by = mysqli_real_escape_string($con,$_GET['search']); 
                    $prj_type = mysqli_real_escape_string($con,$_GET['prj_type']);
                    if(isset($_GET['prj_type']) && $_GET['prj_type']!=''){
                    $prj_type = mysqli_real_escape_string($con,$_GET['prj_type']);
                    if($prj_type == "CORPORATE"){
                     $prj_type1='Office';   
                    } 
                    else{
                        $prj_type1=$prj_type;
                     } 

                    }

                    if(isset($_GET['p_name']) && $_GET['p_name']!=''){
                    $prj_type = mysqli_real_escape_string($con,$_GET['prj_type']);
                    $p_name=$_GET['p_name'];                  

                    if($prj_type == "EPC" || $prj_type == "CORPORATE"){
                     $srch_p_name1="AND e.`id` = '$p_name'"; 
                        $srch_p_name4="";
                        $srch_p_name2="";
                    }

                     else if($prj_type == "ASSETS"){
                        $srch_p_name4="AND x.`project` = '$p_name'";
                        $srch_p_name1=""; 
                        $srch_p_name2="";
                     }

                     else {
                        $srch_p_name2="AND x.`project_id` = '$p_name'";
                        $srch_p_name1=""; 
                        $srch_p_name4="";
                     }

                }else{
                     $srch_p_name1="";
                        $srch_p_name4="";
                        $srch_p_name2="";
                    }
                    if(isset($_GET['sp_name']) && $_GET['sp_name']!=''){
                        $prj_type = mysqli_real_escape_string($con,$_GET['prj_type']);
                    $sp_name=$_GET['sp_name'];
                    if($prj_type == "EPC" || $prj_type == "CORPORATE"){
                    $srch_sp_name1="AND c.`id` = '$sp_name'";
                        $srch_sp_name3="";
                }else{$srch_sp_name3="AND y.`id` = '$sp_name'";
            $srch_sp_name1=""; 
                  }
                    }else{
                    $srch_sp_name1=""; 
                        $srch_sp_name3="";
                    }

                    if(isset($_GET['req_no']) && $_GET['req_no']!=''){
                        $prj_type = mysqli_real_escape_string($con,$_GET['prj_type']);

                    $req_no = mysqli_real_escape_string($con,$_GET['req_no']);
                    if($prj_type == "EPC" || $prj_type == "CORPORATE"){
                     $srch_req_no1="AND x.`reqno` LIKE '%$req_no%'"; 
                    $srch_req_no2="";
                    $srch_req_no3="";
                    $srch_req_no4=""; 
                    }

                     else if($prj_type == "CMC"){
                        $srch_req_no2="AND x.`cmcpr_no` LIKE '%$req_no%'";
                        $srch_req_no1=""; 
                    $srch_req_no3="";
                    $srch_req_no4="";
                     }else if($prj_type == "RESCOCMC"){
                        $srch_req_no3="AND x.`rescopr_no` LIKE '%$req_no%'";
                        $srch_req_no1=""; 
                    $srch_req_no2="";                  

                    $srch_req_no4="";
                     }else if($prj_type == "ASSETS"){
                        $srch_req_no4="AND x.`aset_pr_no` LIKE '%$req_no%'";
                        $srch_req_no1="";
                    $srch_req_no2="";
                    $srch_req_no3="";
                     }
                    }else{
                    $srch_req_no1=""; 

                    $srch_req_no2="";

                    $srch_req_no3="";

                    $srch_req_no4="";  

                    }*/

            $result = mysqli_query($con,"SELECT x.`reqno`, x.`project_type`, e.`pname`, c.`spname`, d.`alias_name`, x.`created_on`, a.`approval_date` as approve_date FROM `prj_requisition` x, `prj_order` y,`prj_req_approval` a, `prj_subproject` c, `prj_sub_bms` d, `prj_project` e WHERE y.`id` = x.`project_name` AND y.`project_name` = e.`id` AND x.`unique_id` = a.`unique_id` AND x.`sp_id` = c.`id` AND x.`sub_work` = d.`id` AND x.`project_type` in('EPC')  AND a.`approve` NOT IN('0','2') GROUP BY x.`reqno` UNION ALL SELECT x.`reqno`, x.`project_type`, e.`pname`, c.`spname`, d.`alias_name`, x.`created_on`, a.`approval_date` as approve_date FROM `prj_requisition` x, `prj_req_approval` a, `prj_subproject` c, `prj_sub_bms` d, `prj_project` e WHERE x.`project_name` = e.`id` AND x.`unique_id` = a.`unique_id` AND x.`sp_id` = c.`id` AND x.`sub_work` = d.`id` AND x.`project_type` in('Office')  AND a.`approve` NOT IN('0','2') GROUP BY x.`reqno` UNION ALL SELECT x.`cmcpr_no` as reqno, 'CMC' as project_type, e.`pname`, y.`spname`, '' as alias_name, x.`present_date` as created_on, z.`approve_dt` as approve_date FROM `main_pr_req` x,`prj_subproject` y, `main_approval_accept` z, `prj_project` e  WHERE x.`project_id` = e.`id` AND x.`subprj_id`=y.`id` AND z.`rel_id` = x.`id` AND x.`approval`= '2' GROUP BY x.`cmcpr_no` UNION ALL SELECT x.`rescopr_no` as reqno, 'RESCOCMC' as project_type, e.`pname`, y.`spname`, '' as alias_name, x.`present_date` as created_on, z.`approve_dt` as approve_date FROM `resco_pr_req` x,`prj_subproject` y, `resco_approval_accept` z, `prj_project` e  WHERE x.`project_id` = e.`id` AND x.`subprj_id`=y.`id` AND z.`rel_id` = x.`id` AND x.`approval`= '2' GROUP BY x.`rescopr_no` UNION ALL SELECT x.`aset_pr_no` as reqno, 'ASSETS' as project_type, e.`pname`, '' as spname, '' as alias_name, x.`created_on`, y.`date` as approve_date FROM `aset_pr` x, `aset_req_details` y, `prj_project` e WHERE x.`project` = e.`id` AND x.id = y.asset_id AND x.`status`= '1'  GROUP BY x.`aset_pr_no`  ORDER BY `created_on` DESC"); 

                 //$result = mysqli_query($con,"SELECT x.`reqno`, x.`project_type`, e.`pname`, c.`spname`, d.`alias_name`, x.`created_on`, a.`approval_date` as approve_date FROM `prj_requisition` x, `prj_order` y,`prj_req_approval` a, `prj_subproject` c, `prj_sub_bms` d, `prj_project` e WHERE  y.`id` = x.`project_name` AND y.`project_name` = e.`id` AND x.`unique_id` = a.`unique_id` AND x.`sp_id` = c.`id` AND x.`sub_work` = d.`id` AND x.`project_type` in('EPC')  AND a.`approve` NOT IN('0','2') GROUP BY x.`reqno` UNION ALL SELECT x.`reqno`, x.`project_type`, e.`pname`, c.`spname`, d.`alias_name`, x.`created_on`, a.`approval_date` as approve_date FROM `prj_requisition` x, `prj_req_approval` a, `prj_subproject` c, `prj_sub_bms` d, `prj_project` e WHERE  x.`project_name` = e.`id` AND x.`unique_id` = a.`unique_id` AND x.`sp_id` = c.`id` AND x.`sub_work` = d.`id` AND x.`project_type` in('Office')  AND a.`approve` NOT IN('0','2') GROUP BY x.`reqno` UNION ALL SELECT x.`cmcpr_no` as reqno, 'CMC' as project_type, e.`pname`, y.`spname`, '' as alias_name, x.`present_date` as created_on, z.`approve_dt` as approve_date FROM `main_pr_req` x,`prj_subproject` y, `main_approval_accept` z, `prj_project` e  WHERE  x.`project_id` = e.`id` AND x.`subprj_id`=y.`id` AND z.`rel_id` = x.`id` AND x.`approval`= '2' GROUP BY x.`cmcpr_no` UNION ALL SELECT x.`rescopr_no` as reqno, 'RESCOCMC' as project_type, e.`pname`, y.`spname`, '' as alias_name, x.`present_date` as created_on, z.`approve_dt` as approve_date FROM `resco_pr_req` x,`prj_subproject` y, `resco_approval_accept` z, `prj_project` e  WHERE  x.`project_id` = e.`id` AND x.`subprj_id`=y.`id` AND z.`rel_id` = x.`id` AND x.`approval`= '2' GROUP BY x.`rescopr_no` UNION ALL SELECT x.`aset_pr_no` as reqno, 'ASSETS' as project_type, e.`pname`, '' as spname, '' as alias_name, x.`created_on`, y.`date` as approve_date FROM `aset_pr` x, `aset_req_details` y, `prj_project` e WHERE  x.`project` = e.`id` AND x.id = y.asset_id AND x.`status`= '1'  GROUP BY x.`aset_pr_no`  ORDER BY `created_on` DESC"); 

while($fetch = mysqli_fetch_object($result)){ 
                            if($fetch->project_type == 'EPC' || $fetch->project_type == 'Office'){
                            $qrt1 = mysqli_query($con,"SELECT SUM(x.`final_qty`) as fnq FROM `prj_requisition_bom` x, `prj_requisition` y WHERE x.`unique_id` = y.`unique_id`AND x.`reqno` = '".$fetch->reqno."' ");
                        }

                        else if($fetch->project_type =='CMC'){
                            $qrt1 = mysqli_query($con,"SELECT sum(y.`qty`) as `fnq` FROM `main_pr_req` x, `main_pr_req_detail` y WHERE  x.`cmcpr_no` = '".$fetch->reqno."' AND x.`unique_id` = y.`unique_id` GROUP BY x.`cmcpr_no`");

                        }

                        else if($fetch->project_type =='RESCOCMC'){

                            $qrt1 = mysqli_query($con,"SELECT sum(y.`qty`) as `fnq` FROM `resco_pr_req` x, `resco_pr_req_details` y WHERE  x.`rescopr_no` = '".$fetch->reqno."' AND x.`unique_id` = y.`unique_id` GROUP BY x.`rescopr_no`");

                        }

                        else if($fetch->project_type =='ASSETS'){

                            $qrt1 = mysqli_query($con,"SELECT sum(y.`qty`) as `fnq` FROM `aset_pr` x, `aset_pr_detail` y WHERE  x.`aset_pr_no` = '".$fetch->reqno."' AND x.`id` = y.`last_id` GROUP BY x.`aset_pr_no`");

                        }

            $ftc2 = mysqli_fetch_object($qrt1);
             $totlRow = 0;

                                             $qrt2 = mysqli_query($con,"SELECT COUNT(y.`unique_id`) AS totlPo, a.`po_no` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$fetch->reqno' GROUP BY y.`unique_id`") ;
                                            while($ftc1 = mysqli_fetch_object($qrt2)){

                                             $qrt8 = mysqli_query($con,"SELECT COUNT(t.`id`) as totlInv FROM (SELECT y.`id` FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a WHERE a.`status`='1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'')  AND a.`unique_id` = y.`unique_id` AND  y.`pr_no` = '$fetch->reqno' AND  y.`ref_po_no` = '$ftc1->po_no' GROUP BY y.`unique_id`, IF(y.`ref_inv_no` != '', y.`ref_inv_no`,'')) AS t");
                                             $ftc8 = mysqli_fetch_object($qrt8);
                                              if($ftc8->totlInv>0){
                                                $totlRow = $totlRow + $ftc8->totlInv;
                                             }else{
                                                 $totlRow = $totlRow + 1;
                                             }
                                         }
                                         $qrt6 = mysqli_query($con,"SELECT  SUM(CAST(z.`total_amount` AS DECIMAL(10,2))) as tolPoAmnt FROM `prj_quote_material_vitual_table` y,`prj_quotation_material` z,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND y.`unique_id` = z.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$fetch->reqno' GROUP BY y.`pr_no`") ;

        $ftc6 = mysqli_fetch_object($qrt6);
        if(!isset($ftc6->tolPoAmnt)){ $totlRow = 1; }
        for($i = 0; $i<$totlRow; $i++){
             $pnm =  $fetch->pname;

    $spnm = $fetch->spname;

    $reqno =  $fetch->reqno;

    $prjtyp =  $fetch->project_type;

     $cretDt = date('d-m-Y',strtotime($fetch->created_on));  

     $appv_dt = date('d-m-Y',strtotime($fetch->approve_date));
    $start_dte = new DateTime($fetch->approve_date);

                $end_dte = new DateTime($fetch->created_on);

                $interval = $start_dte->diff($end_dte);

            $intrv_day =  $interval->days + 1 ;

                $fnq4 = $ftc2->fnq;

          if(isset($ftc6->tolPoAmnt)){  
        
 $ttlPOQty = 0;

$totlPOAmnt = 0;
$tolPoAmnt = $ftc6->tolPoAmnt;

        $qrt3 = mysqli_query($con,"SELECT  a.`po_no`, a.`created_on` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$fetch->reqno' GROUP BY y.`unique_id`") ;

            while($ftc5 = mysqli_fetch_object($qrt3)){ 
/*-- Modify--*/
                
$qrt13 = mysqli_query($con,"SELECT  SUM(CAST(z.`total_amount` AS DECIMAL(10,2))) as PoAmnt FROM `prj_quote_material_vitual_table` y,`prj_quotation_material` z, `prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND y.`unique_id` = z.`unique_id` AND y.`material_id` = z.`matid` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$fetch->reqno' AND a.`po_no` = '$ftc5->po_no' GROUP BY y.`pr_no`") ;

           while($ftc13 = mysqli_fetch_object($qrt13)){
                $totlPOAmnt = $totlPOAmnt + $ftc13->PoAmnt;

           }                

                $qrt14 = mysqli_query($con,"SELECT SUM(CAST(y.`qty`AS DECIMAL(10,2)))as `dsq` FROM `prj_quote_material_vitual_table` y, `prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$fetch->reqno' AND a.`po_no` = '$ftc5->po_no' GROUP BY y.`pr_no`") ;
            while($ftc14 = mysqli_fetch_object($qrt14)){
                $ttlPOQty = $ttlPOQty + $ftc14->dsq;

            }
/*-- Modify--*/

        $qrt7 = mysqli_query($con,"SELECT y.`ref_po_no`, a.`inv_no`, a.`created_on`, a.`unique_id` FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a WHERE a.`status`='1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id` AND  y.`pr_no` = '$fetch->reqno' AND  y.`ref_po_no` = '$ftc5->po_no' GROUP BY y.`unique_id`,IF(y.`ref_inv_no` != '', y.`ref_inv_no`,'')");        

         if(mysqli_num_rows($qrt7)>0){ 
            while($ftc7 = mysqli_fetch_object($qrt7)){ 

                $qrt4 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y, `prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$fetch->reqno' AND a.`po_no` = '$ftc7->ref_po_no' GROUP BY y.`pr_no`") ;

            $ftc4 = mysqli_fetch_object($qrt4); 

            $qrt12 = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as dsq FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a WHERE a.`status`='1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id` AND  y.`pr_no` = '$fetch->reqno' AND  y.`ref_po_no` = '$ftc7->ref_po_no' AND a.`unique_id` = '$ftc7->unique_id' AND y.`ref_inv_no` = '$ftc7->inv_no' GROUP BY y.`unique_id`,IF(y.`ref_inv_no` != '', y.`ref_inv_no`,'')");

             $ftc12 = mysqli_fetch_object($qrt12);

            $qrt9 = mysqli_query($con,"SELECT  SUM(CAST(z.`total_amount` AS DECIMAL(10,2))) as PoAmnt FROM `prj_quote_material_vitual_table` y,`prj_quotation_material` z, `prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND y.`unique_id` = z.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$fetch->reqno' AND a.`po_no` = '$ftc7->ref_po_no' GROUP BY y.`pr_no`") ;
            $ftc9 = mysqli_fetch_object($qrt9);
           $po_no = $ftc7->ref_po_no;
            $creDate = $ftc5->created_on;

           if(isset($ftc5->created_on)){

                $start_dte = new DateTime($fetch->approve_date);

                $end_dte = new DateTime($ftc5->created_on);

                $interval = $start_dte->diff($end_dte);

            $int_day = $interval->days + 1; 

                }else{

            $to_dte = date('Y-m-d h:i:s');

            $start_dte = new DateTime($fetch->approve_date);

            $end_dte = new DateTime($to_dte);            

            $interval = $start_dte->diff($end_dte);

            $int_day = $interval->days + 1 ;

            }  
         $dsq = $ftc4->dsq;

         $PoAmnt = $ftc9->PoAmnt;

      $creDate1 = $ftc7->created_on;

    if(isset($ftc7->created_on)){

                $start_dte = new DateTime($ftc5->created_on);

                $end_dte = new DateTime($ftc7->created_on);

                $interval = $start_dte->diff($end_dte);

            $int1_day = $interval->days + 1 ; 

                }else{

            $to_dte = date('Y-m-d h:i:s');

            $start_dte = new DateTime($ftc5->created_on);

            $end_dte = new DateTime($to_dte);            

            $interval = $start_dte->diff($end_dte);

            $int1_day = $interval->days + 1 ;

            }   

    $dsq1 = $ftc12->dsq;

    $PoAmnt1 = amountCalcultion($con, $fetch->reqno, $ftc7->ref_po_no, $ftc7->unique_id, $ftc7->inv_no);

    $inv_no = $ftc7->inv_no;

    $qry4 = mysqli_query($con,"SELECT c.`updt_dt` FROM `prj_dispatch` a, `prj_mrn` b, `prj_mrn_updates` c WHERE a.`status`='1' AND b.`status` = '1' AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` = b.`ordr_dt` AND c.`unique_id` = b.`id` AND a.`inv_no` = '$ftc7->inv_no' AND a.`unique_id` = '$ftc7->unique_id'  ORDER BY c.`id` DESC LIMIT 0, 1");

                                             $ftc11 = mysqli_fetch_object($qry4);

                                            if(isset($ftc11->updt_dt)){
                                              $creDate2 = date('d-m-Y',strtotime($ftc11->updt_dt));

                                          } 

                                             if(isset($ftc11->updt_dt)){

                                                $start_dte = new DateTime($ftc7->created_on);

                                                $end_dte = new DateTime($ftc11->updt_dt);

                                                $interval = $start_dte->diff($end_dte);

                                                $int2_day = $interval->days + 1;                                               

                                                     }else{

            $to_dte = date('Y-m-d h:i:s');

            $start_dte = new DateTime($ftc7->created_on);

            $end_dte = new DateTime($to_dte);            

            $interval = $start_dte->diff($end_dte);

            $int2_day = $interval->days + 1;

            }    

                                       $qry6 = mysqli_query($con,"SELECT x.* FROM `prj_shot_mrn_pr` x, `prj_mrn` a  WHERE  x.`pr_no` = '$fetch->reqno' AND  x.`po_no` = '$ftc7->ref_po_no' AND x.`mrn_id` = a.`id`  AND a.`inv_no` = '$ftc7->inv_no' AND a.`unique_id` = '$ftc7->unique_id'  AND a.mrn_status = '3'");

                                             if (mysqli_num_rows($qry6) > 0)
                                             {

                                            $qry7 = mysqli_query($con,"SELECT SUM(x.`mrn_qty_recv`) as `all_shrt` FROM `prj_shot_mrn_pr` x, `prj_mrn` a  WHERE  x.`pr_no` = '$fetch->reqno' AND  x.`po_no` = '$ftc7->ref_po_no' AND x.`mrn_id` = a.`id` AND a.`inv_no` = '$ftc7->inv_no' AND a.`unique_id` = '$ftc7->unique_id'");

                                            $row2 = mysqli_fetch_object($qry7);                                            

                                            $tot_recv1 = $row2->all_shrt;

                                             }

                                             else{

                                                $tot_shrt1 = 0;

                                                 $qryinvs = '';

                                             $qrt8 = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as dsq FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a,  `prj_mrn` b WHERE a.`status`='1' AND b.`status` = '1' AND b.`mrn_status` = '3' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id`  AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` =b.`ordr_dt` AND  y.`pr_no` = '$fetch->reqno' AND y.`ref_po_no` = '$ftc7->ref_po_no' AND a.`unique_id` = '$ftc7->unique_id' AND y.`ref_inv_no` = '$ftc7->inv_no' GROUP BY y.`ref_inv_no`");
                                             if (mysqli_num_rows($qrt8) > 0)

                                             {

                                             $ftc8 = mysqli_fetch_object($qrt8);

                                             $dsq2 = $tot_recv1 = $ftc8->dsq;
                                         }
                                         else{
                                             $dsq2 = 0;
                                         }

                                         }
                                              $PoAmnt2 =  amountCalcultion1($con, $fetch->reqno, $ftc7->ref_po_no, $ftc7->unique_id, $ftc7->inv_no);

                                             if(isset($ftc11->updt_dt)){

                                                $start_dte = new DateTime($fetch->created_on);

                                                $end_dte = new DateTime($ftc11->updt_dt);

                                                 $interval = $start_dte->diff($end_dte);

                                               $int3_day = $interval->days + 1;

                                                      }else{

           $to_dte = date('Y-m-d h:i:s');

           $start_dte = new DateTime($fetch->created_on);

            $end_dte = new DateTime($to_dte);            

            $interval = $start_dte->diff($end_dte);

            $int3_day = $interval->days + 1;

            } 
      } }
/*--- Modify------*/
      else{

        $po_no = '';
        $int_day = '';
        $dsq = '';
        $PoAmnt = '';
        $creDate1 = '';
        $dsq1 = '';
        $PoAmnt1 = '';
        $inv_no = '';
        $creDate2 = '';
        $dsq2 = '';
        $PoAmnt2 = '';

        $qrt4 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y, `prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$fetch->reqno' AND a.`po_no` = '$ftc5->po_no' GROUP BY y.`pr_no`") ;
            $ftc4 = mysqli_fetch_object($qrt4);
            $qrt9 = mysqli_query($con,"SELECT  SUM(CAST(z.`total_amount` AS DECIMAL(10,2))) as PoAmnt FROM `prj_quote_material_vitual_table` y,`prj_quotation_material` z, `prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND y.`unique_id` = z.`unique_id` AND y.`material_id` = z.`matid` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$fetch->reqno' AND a.`po_no` = '$ftc5->po_no' GROUP BY y.`pr_no`") ;
            $ftc9 = mysqli_fetch_object($qrt9);

              if(isset($ftc5->created_on)){

                $start_dte = new DateTime($fetch->approve_date);

                $end_dte = new DateTime($ftc5->created_on);

                $interval = $start_dte->diff($end_dte);

            $int1_day = $interval->days + 1; 

                }else{

            $to_dte = date('Y-m-d h:i:s');

            $start_dte = new DateTime($fetch->approve_date);

            $end_dte = new DateTime($to_dte);            

            $interval = $start_dte->diff($end_dte);

           $int1_day = $interval->days + 1;

            } 

            $to_dte = date('Y-m-d h:i:s');

            $start_dte = new DateTime($ftc5->created_on);

            $end_dte = new DateTime($to_dte);            

            $interval = $start_dte->diff($end_dte);

           $int2_day = $interval->days + 1;

           $to_dte = date('Y-m-d h:i:s');

           $start_dte = new DateTime($fetch->created_on);

            $end_dte = new DateTime($to_dte);            

            $interval = $start_dte->diff($end_dte);

            $int3_day = $interval->days + 1;

                                              }
            //$lineData = array($pnm ,$spnm,$reqno,$prjtyp , $cretDt, $appv_dt,$intrv_day,$fnq4,$tolPoAmnt,$po_no,$int_day,$int_day,$dsq,$PoAmnt,$creDate1,$int1_day,$dsq1,$PoAmnt1,$inv_no,$creDate2,$int2_day,$dsq2,$PoAmnt2,$int3_day );

                                              $query = "INSERT INTO ('project',
                        'sub_project',
                        'pr_no',
                        'pr_type',
                        'pr_dt',
                        'pr_apv_dt',
                        'pr_ageing',
                        'pr_qty',
                        'pr_amnt',
                        'po_no',
                        'po_dt', 
                        'po_ageing',
                        'po_qty',
                        'po_amnt',
                        'disp_dt',
                        'disp_ageing', 
                        'disp_qty',
                        'disp_amnt',
                        'mrn_no',
                        'mrn_dt',
                        'mrn_ageing', 
                        'mrn_qty',
                        'mrn_amnt',
                        'totl_ageing') VALUES ($pnm ,$spnm,$reqno,$prjtyp , $cretDt, $appv_dt,$intrv_day,$fnq4,$tolPoAmnt,$po_no,$int_day,$int_day,$dsq,$PoAmnt,$creDate1,$int1_day,$dsq1,$PoAmnt1,$inv_no,$creDate2,$int2_day,$dsq2,$PoAmnt2,$int3_day)";
                                              mysqli_query($con, $query);

            

            //fputcsv($file,$lineData);

      } }
  }

}

/*fclose($file); 
// Download

header("Content-Description: File Transfer");

header("Content-Disposition: attachment; filename=".$filename);

header("Content-Type: application/csv"); 

readfile($filename);

// deleting file

unlink($filename);*/

exit();   
?>