<?php
//error_reporting(0);
 require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php

  function amountCalcultion1($con, $sp_id, $sub_work, $pos, $matrl_id){
           $pos = explode(',', $pos); 
           $total_amount = 0;                              
               foreach($pos as $poNo){                             
    
                                             




    

    $qry6 = mysqli_query($con,"SELECT x.* FROM `prj_shot_mrn_pr` x, `prj_mrn` a, `prj_requisition` y  WHERE  x.`mrn_id` = a.`id` AND x.`mrn_id` = a.`id`  AND y.`reqno` = x.`pr_no` AND y.`sp_id` = '$sp_id' AND y.`sub_work` = '$sub_work' AND x.`mrn_mat_id` = '$matrl_id' AND a.mrn_status = '3' AND x.`po_no` = '$poNo'");
                                             
if (mysqli_num_rows($qry6) > 0)
{
$invs = array();
                                        while($fetchs = mysqli_fetch_object($qry6)){
                                                
                                                array_push($invs, $fetchs->mrn_id);
                                             } 
                                             $invs = implode(",", $invs);
                                             $qryinvs = 'AND b.`id` NOT IN ('.$invs.')';


   $qrt8 =  mysqli_query($con,"SELECT SUM(x.`mrn_qty_recv`) as dsq, x.`mrn_mat_id` as matId FROM `prj_shot_mrn_pr` x, `prj_mrn` a, `prj_requisition` y  WHERE   x.`mrn_id` = a.`id`  AND y.`reqno` = x.`pr_no` AND y.`sp_id` = '$sp_id' AND y.`sub_work` = '$sub_work' AND x.`mrn_mat_id` = '$matrl_id' AND a.mrn_status = '3'  AND y.`ref_po_no` = '$poNo'");                                       
        $tot_shrt1 = $row8->dsq;                                    
}
else{

    $tot_shrt1 = 0;
    $qryinvs = '';
}
                                            
//$qrt8 = mysqli_query($con,"SELECT y.`dispatched_qty_pr` as dsq, y.`matrl_id_pr` as matId FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a,  `prj_mrn` b, `prj_requisition` x WHERE a.`status`='1' AND b.`status` = '1' AND b.`mrn_status` = '3' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id`  AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` =b.`ordr_dt` AND y.`pr_no` = x.`reqno` AND x.`sp_id` = '$sp_id' AND x.`sub_work` = '$sub_work' AND y.`matrl_id_pr` = '$matrl_id' ");

$qrt18 = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as dsq FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a,  `prj_mrn` b, `prj_requisition` x WHERE a.`status`='1' AND b.`status` = '1' AND b.`mrn_status` = '3' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id`  AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` =b.`ordr_dt` AND x.`reqno` = y.`pr_no` AND x.`sp_id` = '$sp_id' AND x.`sub_work` = '$sub_work' AND y.`matrl_id_pr` = '$matrl_id' AND y.`ref_po_no` = '$poNo' $qryinvs");
                                             $ftc18 = mysqli_fetch_object($qrt18);
          
    $tot_recv1 = $ftc18->dsq + $tot_shrt1;                                            


  //while($ftc8 = mysqli_fetch_object($qrt8)){

    $ftch_mat = mysqli_query($con,"SELECT y.* FROM `prj_quotation_material` y, `prj_po_order` a, `prj_requisition` x, `prj_quote_material_vitual_table` z WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND x.`sp_id` = '$sp_id' AND x.`sub_work` = '$sub_work' AND y.`matid` = '$matrl_id' AND y.`status`='1' AND  y.`unique_id` = z.`unique_id` AND z.`material_id` = y.`matid` AND x.`reqno` = z.`pr_no` AND a.`follow_up_status` NOT IN('4', '8') AND a.`po_no` = '$poNo'");
    $fetchmat = mysqli_fetch_object($ftch_mat);

     $amount = $tot_recv1*$fetchmat->rate;
     $gst_amount = ($tot_recv1*$fetchmat->rate*$fetchmat->gst_rate)/100;
     $total_amount = $total_amount + ($amount+$gst_amount);
 //}
     

  } 
  return $total_amount;

}

function amountCalcultion2($con, $p_id, $sp_id, $pos, $matrl_id){
           $pos = explode(',', $pos); 
           $total_amount = 0;                              
               foreach($pos as $poNo){                             
    
                                             




    

    $qry6 = mysqli_query($con,"SELECT x.* FROM `prj_shot_mrn_pr` x, `prj_mrn` a, `prj_requisition` y, `prj_project` d, `prj_order` c  WHERE  x.`mrn_id` = a.`id` AND x.`mrn_id` = a.`id`  AND y.`reqno` = x.`pr_no` AND y.`sp_id` = '$sp_id' AND d.`id` = '$p_id' AND x.`mrn_mat_id` = '$matrl_id' AND a.mrn_status = '3' AND x.`po_no` = '$poNo' AND c.`id` = y.`project_name` AND d.`id` = c.`project_name`");
                                             
if (mysqli_num_rows($qry6) > 0)
{
$invs = array();
                                        while($fetchs = mysqli_fetch_object($qry6)){
                                                
                                                array_push($invs, $fetchs->mrn_id);
                                             } 
                                             $invs = implode(",", $invs);
                                             $qryinvs = 'AND b.`id` NOT IN ('.$invs.')';


   $qrt8 =  mysqli_query($con,"SELECT SUM(x.`mrn_qty_recv`) as dsq, x.`mrn_mat_id` as matId FROM `prj_shot_mrn_pr` x, `prj_mrn` a, `prj_requisition` y, `prj_project` d, `prj_order` c  WHERE   x.`mrn_id` = a.`id`  AND y.`reqno` = x.`pr_no` AND y.`sp_id` = '$sp_id' AND d.`id` = '$p_id' AND x.`mrn_mat_id` = '$matrl_id' AND a.mrn_status = '3'  AND y.`ref_po_no` = '$poNo' AND c.`id` = y.`project_name` AND d.`id` = c.`project_name`");                                       
        $tot_shrt1 = $row8->dsq;                                    
}
else{

    $tot_shrt1 = 0;
    $qryinvs = '';
}
                                            
//$qrt8 = mysqli_query($con,"SELECT y.`dispatched_qty_pr` as dsq, y.`matrl_id_pr` as matId FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a,  `prj_mrn` b, `prj_requisition` x WHERE a.`status`='1' AND b.`status` = '1' AND b.`mrn_status` = '3' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id`  AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` =b.`ordr_dt` AND y.`pr_no` = x.`reqno` AND x.`sp_id` = '$sp_id' AND x.`sub_work` = '$sub_work' AND y.`matrl_id_pr` = '$matrl_id' ");

$qrt18 = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as dsq FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a,  `prj_mrn` b, `prj_requisition` x, `prj_project` d, `prj_order` c WHERE a.`status`='1' AND b.`status` = '1' AND b.`mrn_status` = '3' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id`  AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` =b.`ordr_dt` AND x.`reqno` = y.`pr_no` AND x.`sp_id` = '$sp_id' AND d.`id` = '$p_id' AND y.`matrl_id_pr` = '$matrl_id' AND y.`ref_po_no` = '$poNo' $qryinvs AND c.`id` = x.`project_name` AND d.`id` = c.`project_name`");
                                             $ftc18 = mysqli_fetch_object($qrt18);
          
    $tot_recv1 = $ftc18->dsq + $tot_shrt1;                                            


  //while($ftc8 = mysqli_fetch_object($qrt8)){

    $ftch_mat = mysqli_query($con,"SELECT y.* FROM `prj_quotation_material` y, `prj_po_order` a, `prj_requisition` x, `prj_quote_material_vitual_table` z, `prj_project` d, `prj_order` c WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND x.`sp_id` = '$sp_id' AND d.`id` = '$p_id' AND y.`matid` = '$matrl_id' AND y.`status`='1' AND  y.`unique_id` = z.`unique_id` AND z.`material_id` = y.`matid` AND x.`reqno` = z.`pr_no` AND a.`follow_up_status` NOT IN('4', '8') AND a.`po_no` = '$poNo' AND c.`id` = x.`project_name` AND d.`id` = c.`project_name`");
    $fetchmat = mysqli_fetch_object($ftch_mat);

     $amount = $tot_recv1*$fetchmat->rate;
     $gst_amount = ($tot_recv1*$fetchmat->rate*$fetchmat->gst_rate)/100;
     $total_amount = $total_amount + ($amount+$gst_amount);
 //}
     

  } 
  
  return $total_amount;
} 
     
$filename = "bomstatus_report_sheet.csv";

$file = fopen($filename,"w");
 

    $lineData = array("BMS","SUB BMS","Materials","UOM","Unit/Quantity","Total Unit","Total Quantity","Rate","GST Rate","Total Rate","PR Quantity","PR Amount","PR Amount Balance","PR Amount Balance %","PR Balance Quantity","PR Balance Quantity %","PO Quantity","PO Amount","PO Amount Balance","PO Amount Balance %","PO Balance Quantity","PO Balance Quantity %","MRN Quantity","MRN Amount","MRN Amount Balance","MRN Amount Balance %","MRN Balance Quantity","MRN Balance Quantity %","Quantity","Quantity %","Amount","Amount %","Quantity","Quantity %","Amount","Amount %");
    fputcsv($file,$lineData);



     $search_by = mysqli_real_escape_string($con,$_GET['search_by']);               
                    

                    if(isset($_GET['p_name']) && $_GET['p_name']!=''){
                    
                    $p_name=$_GET['p_name'];                   
                    
                     $srch_p_name1="z.`project_id` = '$p_name'";   
                    
               
                }else{
                    
                     $srch_p_name1=""; 
                      
                    }

                    if(isset($_GET['sp_name']) && $_GET['sp_name']!=''){
                       
                    $sp_name=$_GET['sp_name'];
                    
                    $srch_sp_name1="AND z.`sproject_id` = '$sp_name'";
                
                    }else{
                    $srch_sp_name1="";                     
                       
                    }

            $vwb = mysqli_query($con,"SELECT DISTINCT z.*,w.`project_name`, x.sub_id, x.`project_name` as pId FROM `prj_bill_material` x, `prj_material_info` y, `prj_sub_bms` z,`prj_order` w WHERE ($srch_p_name1  $srch_sp_name1 )  AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = z.`id` AND x.`project_name` = w.`id`  ORDER BY z.id DESC");                

                  

                 



while($ftvw = mysqli_fetch_object($vwb)) 

                        {
                             $subproid = $ftvw->sub_id;
                            $projid =  $ftvw->project_name;

             $totlRow = 0;
                                             $mtqr = mysqli_query($con,"SELECT COUNT(x.`material_name`) AS totlMtrl FROM `prj_material_info` x, `prj_material` y WHERE x.`sub_id` = $subproid AND x.`sub_work` = '$ftvw->id' AND x.`material_name` = y.`id`");
                if(mysqli_num_rows($mtqr)>0){ 
                                            $ftc17 = mysqli_fetch_object($mtqr);
                                            $totlRow = $ftc17->totlMtrl; 
                                                
                                              } else{
                                               $totlRow = $totlRow + 1; 

                                             }   

                                         
        for($i = 0; $i<$totlRow; $i++){

             $mibm = mysqli_query($con,"SELECT `bms_supply`,`bms_supply_alias`,`bms_supply_uom` FROM prj_bms_supply_mstr WHERE id = $ftvw->main_bms_id; ");
                            $ftmb = mysqli_fetch_object($mibm);
                            $bms_supply = $ftmb->bms_supply;

                            $sub_bms = $ftvw->sub_bms;
         $mtqr = mysqli_query($con,"SELECT x.*, y.`material_name`, y.`uom`, y.`id` as mtrid FROM `prj_material_info` x, `prj_material` y WHERE x.`sub_id` = $subproid AND x.`sub_work` = '$ftvw->id' AND x.`material_name` = y.`id`");

             
          
        while($ftqry = mysqli_fetch_object($mtqr)){
                
               
            $material_name = $ftqry->material_name;
             $uom = $ftqry->uom;
              if($ftqry->qty != '' ){ $qtn = round($ftqry->qty,2); }else{$qtn = '0'; }

              $unt = mysqli_query($con,"SELECT SUM(y.`qty`) as tunit FROM `prj_order` x, `prj_order_add` y WHERE x.`id` = $ftvw->pId AND x.`unique_id` = y.`unique_id`");
          $funt = mysqli_fetch_object($unt);
          $sql_fetchs = mysqli_query($con,"SELECT y.* FROM `prj_manpower_tow` x, `prj_bms_supply_mstr` y WHERE x.`project_id` = $projid AND  FIND_IN_SET('$subproid',sproject_id) AND x.`unique_id` = y.`unique_id` AND x.`status`='1' AND y.`first_stage_aprrove`='1' AND y.`sec_stage_approve`='1'");
        

              

                           
                         while ($fetchs2 = mysqli_fetch_object($sql_fetchs)) {

        
        $unt = mysqli_query($con,"SELECT SUM(y.qty) as tunit FROM `prj_village_qty` x, `prj_village_qty_detail` y WHERE x.`project_id` = $projid AND x.`subprj_id`=$subproid AND x.`id` = y.`prj_vill_id` AND y.`bm_type`='Supply'  AND y.`bm`='$fetchs2->id'");
          $funt = mysqli_fetch_object($unt);
          $unty = $funt->tunit;
      
  }
          $vrty = $ftqry->qty * $unty;
            if(isset($vrty)){
              $vrty = round($vrty,2); 
            }else{
              $vrty = 0;
            }
              
            $sums = $ftqry->per_pc;

            $sums1 = ($sums * $ftqry->gst_percent)/100;

            

            $sumtotalm = ($vrty)*($sums+$sums1);

            

        $totlPRAmnt = 0;
             $ttlPRQty = 0;
             $ttlPOQty = 0;
             $totlPOAmnt = 0;
             $tot_recv1 = 0;
  

                $qrt1 = mysqli_query($con,"SELECT SUM(x.`final_qty`) as fnq FROM `prj_requisition_bom` x, `prj_requisition` y, `prj_req_approval` a WHERE  y.`unique_id` = a.`unique_id` AND x.`unique_id` = y.`unique_id` AND y.`sp_id` = '$subproid' AND y.`sub_work` = '$ftvw->id' AND x.`material_name` = '$ftqry->mtrid' AND y.`status`='1' AND y.`project_type` IN('EPC')  AND a.`approve` NOT IN('0','2')");
                      
          while($ftc2 = mysqli_fetch_object($qrt1)){
                $ttlPRQty = $ttlPRQty + $ftc2->fnq;
            }             
            

            $sql_fetchs = mysqli_query($con,"SELECT SUM(x.total_value) as tlvlu FROM `prj_requisition_bom` x, `prj_requisition` y, `prj_req_approval` a  WHERE y.`unique_id` = a.`unique_id` AND x.`unique_id` = y.`unique_id` AND y.`sp_id` = '$subproid' AND y.`sub_work` = '$ftvw->id'  AND x.`material_name` = '$ftqry->mtrid' AND y.`status`='1'  AND y.`project_type` IN('EPC')  AND a.`approve` NOT IN('0','2')");

                                    while($tftch = mysqli_fetch_object($sql_fetchs)){
                                  
                $totlPRAmnt = $ttlPRQty + $tftch->tlvlu;
           } 
   

    $amtPRBalnc = ($sumtotalm) - $totlPRAmnt;                              


$amtPRBalncper =  number_format($amtPRBalnc /($sumtotalm)*100,2);

$balncPRQty =  $vrty - $ttlPRQty;

$balncPRQtyper = number_format(($balncPRQty/$vrty)*100,2);


$qrt13 = mysqli_query($con,"SELECT  SUM(CAST(z.`total_amount` AS DECIMAL(10,2))) as PoAmnt FROM `prj_quote_material_vitual_table` y,`prj_quotation_material` z, `prj_po_order` a, `prj_requisition` x WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND y.`unique_id` = z.`unique_id` AND y.`material_id` = z.`matid` AND x.`reqno` = y.`pr_no` AND a.`follow_up_status` NOT IN('4', '8') AND x.`sp_id` = '$subproid' AND x.`sub_work` = '$ftvw->id' AND y.`material_id` = '$ftqry->mtrid' GROUP BY y.`pr_no`") ;
           

           while($ftc13 = mysqli_fetch_object($qrt13)){
                $totlPOAmnt = $totlPOAmnt + $ftc13->PoAmnt;
           }
                 
              
                $qrt14 = mysqli_query($con,"SELECT SUM(CAST(y.`qty`AS DECIMAL(10,2)))as `dsq` FROM `prj_quote_material_vitual_table` y,`prj_quotation_material` z, `prj_po_order` a, `prj_requisition` x WHERE  y.`unique_id` = a.`unique_id` AND y.`unique_id` = z.`unique_id` AND y.`material_id` = z.`matid` AND x.`reqno` = y.`pr_no` AND a.`status`='1' AND a.`follow_up_status` NOT IN('4', '8') AND x.`sp_id` = '$subproid' AND x.`sub_work` = '$ftvw->id' AND y.`material_id` = '$ftqry->mtrid' GROUP BY y.`pr_no`") ;
   

            while($ftc14 = mysqli_fetch_object($qrt14)){
                $ttlPOQty = $ttlPOQty + $ftc14->dsq;
            }

            

            $amtPOBalnc = $totlPRAmnt - $totlPOAmnt;                              


$amtPOBalnc_per = number_format(($amtPOBalnc/$totlPRAmnt)*100,2);

$balncPOQty = $ttlPRQty - $ttlPOQty;

$balncPOQtyper = number_format($balncPOQty/$ttlPRQty,2);


$qry6 = mysqli_query($con,"SELECT x.* FROM `prj_shot_mrn_pr` x, `prj_mrn` a, `prj_requisition` y  WHERE  x.`mrn_id` = a.`id`  AND a.mrn_status = '3' AND y.`reqno` = x.`pr_no` AND y.`sp_id` = '$subproid' AND y.`sub_work` = '$ftvw->id' AND x.`mrn_mat_id` = '$ftqry->mtrid'");
                                             if (mysqli_num_rows($qry6) > 0)
                                             {
$invs = array();                                              while($fetchs = mysqli_fetch_object($qry6)){
                                                
                                                 array_push($invs, $fetchs->mrn_id);
                                             } 
                                             $invs = implode(",", $invs);
                                             $qryinvs = 'AND b.`id` NOT IN ('.$invs.')';
                                             
                                            $qry7 = mysqli_query($con,"SELECT SUM(x.`mrn_qty_recv`) as `all_shrt` FROM `prj_shot_mrn_pr` x, `prj_mrn` a, `prj_requisition` y  WHERE  x.`mrn_id` = a.`id` AND y.`reqno` = x.`pr_no` AND y.`sp_id` = '$subproid' AND y.`sub_work` = '$ftvw->id' AND x.`mrn_mat_id` = '$ftqry->mtrid'");
                                            $row2 = mysqli_fetch_object($qry7);
                                            
                                            $tot_shrt1 = $row2->all_shrt;
                                             }
                                             else{
                                                $tot_shrt1 = 0;
                                                 $qryinvs = '';
                                                
                                            }
                                             $qrt8 = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as dsq FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a,  `prj_mrn` b, `prj_requisition` x WHERE a.`status`='1' AND b.`status` = '1' AND b.`mrn_status` = '3' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id`  AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` =b.`ordr_dt` AND x.`reqno` = y.`pr_no` AND x.`sp_id` = '$subproid' AND x.`sub_work` = '$ftvw->id' AND y.`matrl_id_pr` = '$ftqry->mtrid' $qryinvs");
                                             $ftc8 = mysqli_fetch_object($qrt8);
                                            
                                         $tot_recv1 = $ftc8->dsq + $tot_shrt1;

                                         $qrt7 = mysqli_query($con,"SELECT y.`ref_po_no` FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a, `prj_requisition` x WHERE a.`status`='1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id` AND x.`reqno` = y.`pr_no` AND x.`sp_id` = '$subproid' AND x.`sub_work` = '$ftvw->id' AND y.`matrl_id_pr` = '$ftqry->mtrid' GROUP BY y.`unique_id`,IF(y.`ref_inv_no` != '', y.`ref_inv_no`,'')");
$pos = array();
            while($ftc7 = mysqli_fetch_object($qrt7)){
               
                array_push($pos, $ftc7->ref_po_no);
             }
 $pos = implode(",", $pos);


 $tot_recvAmnt = amountCalcultion1($con, $subproid, $ftvw->id, $pos, $ftqry->mtrid);

  $amtMRNBalnc = $totlPOAmnt - $tot_recvAmnt;                              


$amtMRNBalncper = number_format(($amtMRNBalnc/$totlPOAmnt)*100,2);

$balncMRnQty = $ttlPOQty - $tot_recv1;

$balncMRnQtyper =  number_format(($balncMRnQty/$ttlPOQty)*100,2);

$Pr_PoQty = $ttlPRQty - $ttlPOQty;
$Pr_PoQty_Per = ($ttlPOQty/$ttlPRQty)*100;
$Pr_PoAmnt = $totlPRAmnt - $totlPOAmnt;
$Pr_PoAmnt_Per = ($totlPOAmnt/$totlPRAmnt)*100;
$Po_RecQty = $ttlPOQty - $tot_recv1;
$Po_RecQty_Per = ($tot_recv1/$ttlPOQty)*100;
$Po_RecAmnt = $totlPOAmnt - $tot_recvAmnt;
$Po_RecAmnt_Per = ($tot_recvAmnt/$totlPOAmnt)*100;
                                                
            $lineData = array($bms_supply ,$sub_bms,$material_name,$uom , $qtn, $unty,$vrty,$sums,$sums1,$sumtotalm,$ttlPRQty,$totlPRAmnt,$amtPRBalnc,$amtPRBalncper,$balncPRQty,$balncPRQtyper,$ttlPOQty,$totlPOAmnt,$amtPOBalnc,$amtPOBalnc_per,$balncPOQty,$balncPOQtyper,$tot_recv1,$tot_recvAmnt,$amtMRNBalnc,$amtMRNBalncper,$balncMRnQty,$balncMRnQtyper,$Pr_PoQty,$Pr_PoQty_Per,$Pr_PoAmnt,$Pr_PoAmnt_Per,$Po_RecQty,$Po_RecQty_Per,$Po_RecAmnt,$Po_RecAmnt_Per );
            fputcsv($file,$lineData);


      } }
       

      } 

      $p_name1 = $_GET['p_name'];
    $sp_name1 = $_GET['sp_name']; 
    $mtrs1 = array();
           
           $mtqr1 = mysqli_query($con,"SELECT DISTINCT x.`material_name` as mtrid FROM `prj_material_info` x, `prj_order` z, `prj_project` b WHERE x.`sub_id` = '$sp_name1' AND b.`id` = '$p_name1' AND z.`id` = x.`project_id` AND b.`id` = z.`project_name`");
           while($ftqry1 = mysqli_fetch_object($mtqr1)){
            array_push($mtrs1, $ftqry1->mtrid);            
           }
           $mtrs1 = implode(",", $mtrs1);

              $qrt2 = mysqli_query($con,"SELECT DISTINCT x.`material_name` as mtrid, c.`material_name`, c.`uom`  FROM `prj_requisition_bom` x, `prj_requisition` y, `prj_order` z, `prj_project` b, `prj_req_approval` a, `prj_material` c WHERE  y.`unique_id` = a.`unique_id` AND x.`unique_id` = y.`unique_id` AND y.`sp_id` = '$sp_name1' AND b.`id` = '$p_name1' AND x.`material_name` NOT IN($mtrs1) AND y.`status`='1' AND y.`project_type` IN('EPC')  AND a.`approve` NOT IN('0','2') AND z.`id` = y.`project_name` AND b.`id` = z.`project_name` AND x.`material_name` = c.`id`");
 

          
        while($ftqry2 = mysqli_fetch_object($qrt2)){

            $material_name = $ftqry2->material_name;
            $uom =$ftqry2->uom;

            $totlPRAmnt = 0;
             $ttlPRQty = 0;
             $ttlPOQty = 0;
             $totlPOAmnt = 0;
             $tot_recv1 = 0;
  

                $qrt1 = mysqli_query($con,"SELECT SUM(x.`final_qty`) as fnq FROM `prj_requisition_bom` x, `prj_requisition` y, `prj_order` z, `prj_project` b, `prj_req_approval` a WHERE  y.`unique_id` = a.`unique_id` AND x.`unique_id` = y.`unique_id` AND y.`sp_id` = '$sp_name1' AND b.`id` = '$p_name1' AND x.`material_name` = '$ftqry2->mtrid' AND y.`status`='1' AND y.`project_type` IN('EPC')  AND a.`approve` NOT IN('0','2') AND z.`id` = y.`project_name` AND b.`id` = z.`project_name`");
                      
          while($ftc2 = mysqli_fetch_object($qrt1)){
                $ttlPRQty = $ttlPRQty + $ftc2->fnq;
            }             
            

            $sql_fetchs = mysqli_query($con,"SELECT SUM(x.total_value) as tlvlu FROM `prj_requisition_bom` x, `prj_requisition` y, `prj_order` z, `prj_project` b, `prj_req_approval` a  WHERE y.`unique_id` = a.`unique_id` AND x.`unique_id` = y.`unique_id` AND y.`sp_id` = '$sp_name1' AND b.`id` = '$p_name1' AND x.`material_name` = '$ftqry2->mtrid' AND y.`status`='1'  AND y.`project_type` IN('EPC')  AND a.`approve` NOT IN('0','2') AND z.`id` = y.`project_name` AND b.`id` = z.`project_name`");

                                    while($tftch = mysqli_fetch_object($sql_fetchs)){
                                  
                $totlPRAmnt = $ttlPRQty + $tftch->tlvlu;
           }

           

           $qrt13 = mysqli_query($con,"SELECT  SUM(CAST(z.`total_amount` AS DECIMAL(10,2))) as PoAmnt FROM `prj_quote_material_vitual_table` y,`prj_quotation_material` z, `prj_po_order` a, `prj_requisition` x, `prj_project` b, `prj_order` c WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND y.`unique_id` = z.`unique_id` AND y.`material_id` = z.`matid` AND x.`reqno` = y.`pr_no` AND a.`follow_up_status` NOT IN('4', '8') AND x.`sp_id` = '$sp_name1' AND b.`id` = '$p_name1' AND y.`material_id` = '$ftqry2->mtrid' AND c.`id` = x.`project_name` AND b.`id` = c.`project_name` GROUP BY y.`pr_no`") ;
           

           while($ftc13 = mysqli_fetch_object($qrt13)){
                $totlPOAmnt = $totlPOAmnt + $ftc13->PoAmnt;
           }
                 
              
                $qrt14 = mysqli_query($con,"SELECT SUM(CAST(y.`qty`AS DECIMAL(10,2)))as `dsq` FROM `prj_quote_material_vitual_table` y,`prj_quotation_material` z, `prj_po_order` a, `prj_requisition` x, `prj_project` b, `prj_order` c WHERE  y.`unique_id` = a.`unique_id` AND y.`unique_id` = z.`unique_id` AND y.`material_id` = z.`matid` AND x.`reqno` = y.`pr_no` AND a.`status`='1' AND a.`follow_up_status` NOT IN('4', '8') AND x.`sp_id` = '$sp_name1' AND b.`id` = '$p_name1' AND y.`material_id` = '$ftqry2->mtrid' AND c.`id` = x.`project_name` AND b.`id` = c.`project_name` GROUP BY y.`pr_no`") ;
   

            while($ftc14 = mysqli_fetch_object($qrt14)){
                $ttlPOQty = $ttlPOQty + $ftc14->dsq;
            }

           

            $amtPOBalnc = $totlPRAmnt - $totlPOAmnt;                              


$amtPOBalnc_per = number_format(($amtPOBalnc/$totlPRAmnt)*100,2);
$balncPOQty = $ttlPRQty - $ttlPOQty;
$balncPOQtyper = number_format($balncPOQty/$ttlPRQty,2);

$invs = array();

                                       $qry6 = mysqli_query($con,"SELECT x.* FROM `prj_shot_mrn_pr` x, `prj_mrn` a, `prj_requisition` y, `prj_project` b, `prj_order` c  WHERE  x.`mrn_id` = a.`id`  AND a.mrn_status = '3' AND y.`reqno` = x.`pr_no` AND y.`sp_id` = '$sp_name1' AND b.`id` = '$p_name1' AND x.`mrn_mat_id` = '$ftqry2->mtrid' AND c.`id` = y.`project_name` AND b.`id` = c.`project_name`");
                                             if (mysqli_num_rows($qry6) > 0)
                                             {
                                              while($fetchs = mysqli_fetch_object($qry6)){
                                                
                                                array_push($invs, $fetchs->mrn_id); 
                                             } 

                                             $invs = implode(",", $invs);

                                             $qryinvs = 'AND b.`id` NOT IN ('.$invs.')';
                                             
                                            $qry7 = mysqli_query($con,"SELECT SUM(x.`mrn_qty_recv`) as `all_shrt` FROM `prj_shot_mrn_pr` x, `prj_mrn` a, `prj_requisition` y, `prj_project` b, `prj_order` c  WHERE  x.`mrn_id` = a.`id` AND y.`reqno` = x.`pr_no` AND y.`sp_id` = '$sp_name1' AND b.`id` = '$p_name1' AND x.`mrn_mat_id` = '$ftqry2->mtrid' AND c.`id` = y.`project_name` AND b.`id` = c.`project_name`");
                                            $row2 = mysqli_fetch_object($qry7);
                                            
                                            $tot_shrt1 = $row2->all_shrt;
                                             }
                                             else{
                                                $tot_shrt1 = 0;
                                                 $qryinvs = '';
                                                
                                            }
                                             $qrt8 = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as dsq FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a,  `prj_mrn` b, `prj_requisition` x, `prj_project` d, `prj_order` c WHERE a.`status`='1' AND b.`status` = '1' AND b.`mrn_status` = '3' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id`  AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` =b.`ordr_dt` AND x.`reqno` = y.`pr_no` AND x.`sp_id` = '$sp_name1' AND d.`id` = '$p_name1' AND y.`matrl_id_pr` = '$ftqry2->mtrid' $qryinvs AND c.`id` = x.`project_name` AND d.`id` = c.`project_name`");
                                             $ftc8 = mysqli_fetch_object($qrt8);
                                            
                                         $tot_recv1 = $ftc8->dsq + $tot_shrt1;

                                         $qrt7 = mysqli_query($con,"SELECT y.`ref_po_no` FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a, `prj_requisition` x, `prj_project` d, `prj_order` c WHERE a.`status`='1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id` AND x.`reqno` = y.`pr_no` AND x.`sp_id` = '$sp_name1' AND d.`id` = '$p_name1' AND y.`matrl_id_pr` = '$ftqry2->mtrid' GROUP BY y.`unique_id`,IF(y.`ref_inv_no` != '', y.`ref_inv_no`,'') AND c.`id` = x.`project_name` AND d.`id` = c.`project_name`");
$pos = array();
            while($ftc7 = mysqli_fetch_object($qrt7)){
                
                 array_push($pos, $ftc7->ref_po_no); 
             }

               $pos = implode(",", $pos); 

               $tot_recvAmnt = amountCalcultion2($con, $p_name1, $sp_name1, $pos, $ftqry2->mtrid);


               $amtMRNBalnc = $totlPOAmnt - $tot_recvAmnt;                              


$amtMRNBalncper =  number_format(($amtMRNBalnc/$totlPOAmnt)*100,2);

$balncMRnQty = $ttlPOQty - $tot_recv1;

$balncMRnQtyper = number_format(($balncMRnQty/$ttlPOQty)*100,2);

$Pr_PoQty = $ttlPRQty - $ttlPOQty;
$Pr_PoQty_Per = ($ttlPOQty/$ttlPRQty)*100;
$Pr_PoAmnt = $totlPRAmnt - $totlPOAmnt;
$Pr_PoAmnt_Per = ($totlPOAmnt/$totlPRAmnt)*100;
$Po_RecQty = $ttlPOQty - $tot_recv1;
$Po_RecQty_Per = ($tot_recv1/$ttlPOQty)*100;
$Po_RecAmnt = $totlPOAmnt - $tot_recvAmnt;
$Po_RecAmnt_Per = ($tot_recvAmnt/$totlPOAmnt)*100;


            $lineData = array('' ,'',$material_name,$uom , '', '','','','','',$ttlPRQty,$totlPRAmnt,'0','0','0','0',$ttlPOQty,$totlPOAmnt,$amtPOBalnc,$amtPOBalnc_per,$balncPOQty,$balncPOQtyper,$tot_recv1,$tot_recvAmnt,$amtMRNBalnc,$amtMRNBalncper,$balncMRnQty,$balncMRnQtyper,$Pr_PoQty,$Pr_PoQty_Per,$Pr_PoAmnt,$Pr_PoAmnt_Per,$Po_RecQty,$Po_RecQty_Per,$Po_RecAmnt,$Po_RecAmnt_Per );
            fputcsv($file,$lineData);
}

$lineData = array("BMS","SUB BMS","Vendor Work","UOM","Unit/Quantity","Total Unit","Total Quantity","Rate","","Total Cost","","","","","","","JO Quantity","JO Amount","JO Amount Balance","JO Amount Balance %","JO Balance Quantity","JO Balance Quantity %","Work Quantity","Work Amount","Work Amount Balance","Work Amount Balance %","Work Balance Quantity","Work Balance Quantity %","","","","","Quantity","Quantity %","Amount","Amount %");
    fputcsv($file,$lineData);

    $vwb = mysqli_query($con,"SELECT DISTINCT z.*, w.`project_name`, x.sub_id, x.`project_name` as pId FROM `prj_bill_material_archive` x, `prj_bom_labour_archive` y, `prj_sub_bms` z, `prj_order` w WHERE ($srch_p_name1  $srch_sp_name1)  AND x.`unique_id` = y.`unique_id` AND y.`sub_work_lbr` = z.`id` AND x.`project_name` = w.`id`  ORDER BY z.id DESC");
      

                    while($ftvw = mysqli_fetch_object($vwb)) 

                        {
                             $subproid = $ftvw->sub_id;
                            $projid =  $ftvw->project_name;           
                                            
                
                            $mibm = mysqli_query($con,"SELECT `bms_work`,`bms_work_alias`,`bms_work_uom` FROM prj_bms_work_mstr WHERE id = $ftvw->main_bms_id; ");
                            $ftmb = mysqli_fetch_object($mibm);
                            $bms_work = $ftmb->bms_work;
                           $sub_bms = $ftvw->sub_bms;
                           $alias_name = $ftvw->alias_name;
                           $bms_work_uom = $ftmb->bms_work_uom;
                            $mtqr = mysqli_query($con,"SELECT y.`vendor_qty` FROM `prj_bill_material_archive` x, `prj_bom_labour_archive` y WHERE x.`sub_id` = $subproid AND y.`sub_work_lbr` = '$ftvw->id' AND x.`unique_id` = y.`unique_id` ORDER BY y.`id` DESC");

             
          
        $ftqry = mysqli_fetch_object($mtqr);
         if($ftqry->vendor_qty != '' ){ $qtn = $ftqry->vendor_qty;  }else{$qtn = '0'; } 

          $sql_fetchs = mysqli_query($con,"SELECT y.* FROM `prj_manpower_tow` x, `prj_bms_work_mstr` y WHERE x.`project_id` = $projid AND  FIND_IN_SET('$subproid',sproject_id) AND x.`unique_id` = y.`unique_id` AND x.`status`='1' AND y.`first_stage_aprrove`='1' AND y.`sec_stage_approve`='1'");
        

              

                           
                         while ($fetchs2 = mysqli_fetch_object($sql_fetchs)) {

        
        $unt = mysqli_query($con,"SELECT SUM(y.qty) as tunit FROM `prj_village_qty` x, `prj_village_qty_detail` y WHERE x.`project_id` = $projid AND x.`subprj_id`=$subproid AND x.`id` = y.`prj_vill_id` AND y.`bm_type`='Work'  AND y.`bm`='$fetchs2->id'");
          $funt = mysqli_fetch_object($unt);
          $unty = $funt->tunit;
      }
          
            $vrty = $ftqry->vendor_qty * $unty;
            
            
          
        
         $resultvnd = mysqli_query($con,"SELECT y.* FROM `prj_bill_material` x, `prj_bom_labour` y,`prj_order` w WHERE w.`project_name`='$projid' AND x.`unique_id` = y.`unique_id` AND y.`sub_work_lbr` = $ftvw->id AND x.`project_name` = w.`id`");        
          
                $rowbasvnd = mysqli_fetch_object($resultvnd);

                

                $sumvnd = $rowbasvnd->vendor_rate;
                
                $sumvndttl = $rowbasvnd->vendor_total * $vrty;
                 
                 
          
          $totalsumtotalm1 = $totalsumtotalm1 + $sumvndttl;
        
           
             $ttlJOQty = 0;
             $totlJOAmnt = 0;
             $tot_wc1 = 0;
             
                $qrt13 = mysqli_query($con,"SELECT SUM(CAST(x.`total_amnt` AS DECIMAL(10,2))) as JoAmnt FROM `prj_joborder_req_dtls` x, `prj_sub_bms` y, `prj_joborder_req` z WHERE x.`status`='1' AND x.`sub_proj_id` = '$subproid' AND x.`bm` = '$ftvw->id' AND x.`bm` = y.`id` AND z.`first_stage_approve` = '1' AND z.`second_stage_approve_by` ='1' AND z.`uniqval` = x.`uniqcode` AND z.`jo_status` = '0'") ;
                
           

           while($ftc13 = mysqli_fetch_object($qrt13)){
                $totlJOAmnt = $totlJOAmnt + $ftc13->JoAmnt;
                $totlBomJOAmnt = $totlBomJOAmnt + $totlJOAmnt;
           }
                 
              
                $qrt14 = mysqli_query($con,"SELECT SUM(CAST(x.`qty` AS DECIMAL(10,2))) as dsq from `prj_joborder_req_dtls` x, `prj_sub_bms` y, `prj_joborder_req` z WHERE x.`status`='1' AND x.`sub_proj_id` = '$subproid' AND x.`bm` = '$ftvw->id' AND x.`bm` = y.`id` AND z.`first_stage_approve` = '1' AND z.`second_stage_approve_by` ='1' AND z.`uniqval` = x.`uniqcode` AND z.`jo_status` = '0'") ;
   

            while($ftc14 = mysqli_fetch_object($qrt14)){
                $ttlJOQty = $ttlJOQty + $ftc14->dsq;
            }


    

     $amtJOBalnc = $sumvndttl - $totlJOAmnt; 
     $totlAmtJOBalnc =  $totlAmtJOBalnc +  $amtJOBalnc;                          

$amtJOBalnc_per = number_format(($amtJOBalnc/$totlAmtJOBalnc)*100,2);
  $balncJOQty = $vrty - $ttlJOQty;
 $balncJOQtyper = number_format(($balncJOQty/$vrty)*100,2);

                                       $workqry = mysqli_query($con,"SELECT SUM(`work_value`) as work FROM `prj_dpr_subwork` WHERE `project_name` = '$projid' AND sub_prj_id = '$subproid' AND sub_work = '$ftvw->id'");
                  
                  $workfth = mysqli_fetch_object($workqry);
                  if(isset($workfth->work)){
                  $value = $workfth->work;
                  }else{
                  $value = 0;
                  }
                                            
                                        

                                         $tot_recvAmnt = $sumvnd * $value; $tot_recvAmnt = "Rs. " . number_format($tot_recvAmnt,2);
$totlBomWCAmnt = $totlBomWCAmnt + $tot_recvAmnt;

     $amtWCBalnc = $totlPOAmnt - $tot_recvAmnt;
     $totlAmtWCBalnc = $totlAmtWCBalnc + $amtWCBalnc;                              
$amtWCBalnc  = "Rs. " . number_format($amtWCBalnc,2);

$totlAmtWCBalncPer = number_format(($amtWCBalnc/$totlJOAmnt)*100,2);

  $balncWCQty = $ttlJOQty - $value;
$balncWCQtyPer = number_format(($balncWCQty/$ttlJOQty)*100,2);
$balncJOQty = $ttlJOQty - $value;
 $balncJOQtyPer = number_format(($value/$ttlJOQty)*100,2);
  $Jo_RecQty  = "Rs. " . number_format($totlJOAmnt - $tot_recvAmnt,2);
  $Jo_RecQty_Per = number_format(($tot_recvAmnt/$totlJOAmnt)*100,2);


 $lineData = array($bms_work ,$sub_bms,$alias_name,$bms_work_uom ,$qtn,$unty,$vrty,$sumvnd,'',$sumvndttl,'','','','','','',$ttlJOQty,$totlJOAmnt,$amtJOBalnc,$amtJOBalnc_per,$balncJOQty,$balncJOQtyper,$value,$tot_recvAmnt,$amtWCBalnc, $totlAmtWCBalncPer,$balncWCQty,$balncWCQtyPer,'','','','',$balncJOQty,$balncJOQtyPer,$Jo_RecQty,$Jo_RecQty_Per );
            fputcsv($file,$lineData);
}

fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
unlink($filename);
exit();
                                        

?>