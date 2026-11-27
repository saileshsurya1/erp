<?php

//error_reporting(0);

require_once('../../auth.php'); 
require_once('../../config.php'); 

 /*function amountCalcultion($con, $prNo, $poNo, $unique_id, $invNo){

    $total_amount = 0;

    $qrt12 = mysqli_query($con,"SELECT y.`dispatched_qty_pr` as dsq, y.`matrl_id_pr` as matId FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a WHERE a.`status`='1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id` AND  y.`pr_no` = '$prNo' AND  y.`ref_po_no` = '$poNo' AND a.`unique_id` = '$unique_id' AND y.`ref_inv_no` = '$invNo'");

    while($ftc12 = mysqli_fetch_object($qrt12)){

    $ftch_mat = mysqli_query($con,"SELECT y.* FROM `prj_quotation_material` y, `prj_po_order` z WHERE y.`unique_id` = z.`unique_id` AND y.`matid` = '$ftc12->matId' AND z.`po_no` = '$poNo' AND y.`status`='1'");

    $fetchmat = mysqli_fetch_object($ftch_mat);

     $amount = $ftc12->dsq*$fetchmat->rate;

     $gst_amount = ($ftc12->dsq*$fetchmat->rate*$fetchmat->gst_rate)/100;

     $total_amount = $total_amount + ($amount+$gst_amount);

 }

     return $total_amount;

}*/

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

     $amount = $ftc8->dsq*$fetchmat->rate;

     $gst_amount = ($ftc8->dsq*$fetchmat->rate*$fetchmat->gst_rate)/100;

     $total_amount = $total_amount + ($amount+$gst_amount);

 }

     return $total_amount;

}  

function amountCalcultion($con, $matId, $poNo, $qty){

    $ftch_mat = mysqli_query($con,"SELECT y.* FROM `prj_quotation_material` y, `prj_po_order` z WHERE y.`unique_id` = z.`unique_id` AND y.`matid` = '$matId' AND z.`po_no` = '$poNo' AND y.`status`='1'");

    $fetchmat = mysqli_fetch_object($ftch_mat);

     $amount = $qty*$fetchmat->rate;

     $gst_amount = ($qty*$fetchmat->rate*$fetchmat->gst_rate)/100;

     $total_amount = $amount+$gst_amount;

     return $total_amount;
}     

$filename = "prstatus_details_report_sheet.csv";

$file = fopen($filename,"w");


$lineData = array("Project","Sub Project","PR No","PR Type","PR Date","PR Approve Date","Material Name","PR Quantity","PR Amount","PO No","Total Quantity","Rate","Dispatch Quantity","Dispatch Amount","Invoice No","MRN Quantity","MRN Amount");

fputcsv($file,$lineData);                

                    

                    if(isset($_POST['fdate']) && $_POST['edate']!=''){

                       

                        $fdate = mysqli_real_escape_string($con,$_POST['fdate']);

                        $edate = mysqli_real_escape_string($con,$_POST['edate']);

                        

                         $srch_req_no1="(x.`created_on` BETWEEN '$fdate' AND '$edate') AND";   

                        

                            $srch_req_no2=" (x.`present_date` BETWEEN '$fdate' AND '$edate') AND";

                        

                            $srch_req_no3=" (x.`present_date` BETWEEN '$fdate' AND '$edate') AND";

                        

                            $srch_req_no4=" (x.`created_on` BETWEEN '$fdate' AND '$edate') AND";

                                         

                    }else{

                        $srch_req_no1=""; 

                        $srch_req_no2="";

                        $srch_req_no3="";

                        $srch_req_no4="";  

                    }         


$result = mysqli_query($con,"SELECT e.`pname`, c.`spname`, x.`reqno`, x.`project_type`,  x.`created_on`, a.`approval_date` as approve_date FROM `prj_requisition` x, `prj_order` y,`prj_req_approval` a, `prj_subproject` c, `prj_project` e WHERE $srch_req_no1  y.`id` = x.`project_name` AND x.`unique_id` = a.`unique_id` AND y.`project_name` = e.`id` AND x.`sp_id` = c.`id` AND x.`project_type` in('EPC')  AND a.`approve` NOT IN('0','2') GROUP BY x.`reqno` UNION ALL SELECT e.`pname`, c.`spname`,x.`reqno`, x.`project_type`, x.`created_on`, a.`approval_date` as approve_date FROM `prj_requisition` x, `prj_req_approval` a, `prj_subproject` c, `prj_project` e WHERE   $srch_req_no1 x.`unique_id` = a.`unique_id` AND x.`project_name` = e.`id`  AND x.`sp_id` = c.`id` AND x.`project_type` in('Office')  AND a.`approve` NOT IN('0','2') GROUP BY x.`reqno` UNION ALL SELECT e.`pname`, y.`spname`,x.`cmcpr_no` as reqno, 'CMC' as project_type, x.`present_date` as created_on, z.`approve_dt` as approve_date FROM `main_pr_req` x, `prj_subproject` y,`main_approval_accept` z, `prj_project` e  WHERE  $srch_req_no2    z.`rel_id` = x.`id` AND x.`project_id` = e.`id` AND x.`subprj_id`=y.`id` AND x.`approval`= '2' GROUP BY x.`cmcpr_no` UNION ALL SELECT  e.`pname`, y.`spname`,x.`rescopr_no` as reqno, 'RESCOCMC' as project_type, x.`present_date` as created_on, z.`approve_dt` as approve_date FROM `resco_pr_req` x, `resco_approval_accept` z, `prj_subproject` y, `prj_project` e  WHERE  $srch_req_no3  z.`rel_id` = x.`id`AND  x.`approval`= '2' AND x.`project_id` = e.`id` AND x.`subprj_id`=y.`id` GROUP BY x.`rescopr_no` UNION ALL SELECT e.`pname`, '' as spname, x.`aset_pr_no` as reqno, 'ASSETS' as project_type, x.`created_on`, y.`date` as approve_date FROM `aset_pr` x, `aset_req_details` y, `prj_project` e WHERE  $srch_req_no4   x.id = y.asset_id AND x.`status`= '1' AND x.`project` = e.`id` GROUP BY x.`aset_pr_no`  ORDER BY `created_on` DESC"); 

while($fetch2 = mysqli_fetch_object($result)){ 

 $rid = $fetch2->reqno;

                        if($fetch2->project_type == 'EPC' || $fetch2->project_type == 'Office'){

                             $new_qry = mysqli_query($con,"SELECT sum(y.`final_qty`)as `ttl_qty`,z.`material_name`,z.`uom`,z.`id` as matide FROM `prj_requisition` x, `prj_requisition_bom` y, `prj_material` z WHERE x.`reqno` = '$rid' AND x.`unique_id` = y.`unique_id` AND z.`status`='1' AND y.`material_name` = z.`id` GROUP BY y.`material_name`");

                        }

                        else if($fetch2->project_type =='CMC'){

                            $new_qry = mysqli_query($con,"SELECT SUM(y.`qty`)as `ttl_qty`,z.`material_name`,z.`uom`,z.`id` as `matide` FROM  `main_pr_req` x,`main_pr_req_detail` y,`prj_material`z WHERE x.`unique_id` = y.`unique_id` AND x.`cmcpr_no`='$rid' AND y.`material`= z.`id` GROUP BY y.`material` ");

                        }

                        else if($fetch2->project_type =='RESCOCMC'){

                            $new_qry = mysqli_query($con,"SELECT SUM(y.`qty`)as`ttl_qty`,z.`material_name`,z.`uom`,z.`id` as `matide` FROM  `resco_pr_req` x,`resco_pr_req_details` y,`prj_material`z WHERE x.`unique_id` = y.`unique_id` AND x.`rescopr_no`='$rid' AND y.`material`= z.`id`  GROUP BY y.`material` ");

                        }

                        else if($fetch2->project_type =='ASSETS'){

                            $new_qry = mysqli_query($con,"SELECT SUM(y.`qty`)as`ttl_qty`,z.`material_name`,z.`uom`,z.`prj_matid` as `matide` FROM  `aset_pr` x,`aset_pr_detail` y,`aset_item_creation`z WHERE x.`id` = y.`last_id` AND x.`aset_pr_no`='$rid' AND y.`aset_name`= z.`id`  GROUP BY y.`aset_name` ");

                        } 

     $pname = $fetch2->pname;

    $spname = $fetch2->spname;        

    $reqno =  $fetch2->reqno;

    $prjtyp =  $fetch2->project_type; 

    $cretDt = date('d-m-Y',strtotime($fetch2->created_on));  

    $appv_dt = date('d-m-Y',strtotime($fetch2->approve_date));


                    while($fetch=mysqli_fetch_object($new_qry))

                        {

                                             
                        

        $qrt6 = mysqli_query($con,"SELECT  SUM(CAST(z.`total_amount` AS DECIMAL(10,2))) as tolPoAmnt FROM `prj_quote_material_vitual_table` y,`prj_quotation_material` z,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND y.`unique_id` = z.`unique_id` AND y.`material_id` = z.`matid` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$rid' AND y.`material_id` = '$fetch->matide' GROUP BY y.`pr_no`, y.`material_id`") ;

        $ftc6 = mysqli_fetch_object($qrt6);        

       

    $matl_nm = $fetch->material_name;

    $ttl_qty = $fetch->ttl_qty;

    $sql_fetchs = mysqli_query($con,"SELECT SUM(x.total_value) as tlvlu FROM `prj_requisition_bom` x, `prj_requisition` y  WHERE  x.`unique_id` = y.`unique_id` AND x.`status`='1'  AND y.`reqno` = '$rid' AND x.`material_name` = '$fetch->matide' GROUP BY y.`reqno`, x.`material_name`");


    $tftch = mysqli_fetch_object($sql_fetchs);

    $tol_val = $tftch->tlvlu;

    if(isset($ftc6->tolPoAmnt)){ 

       

        $qrt3 = mysqli_query($con,"SELECT  a.`po_no`, a.`created_on` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$rid' AND y.`material_id` = '$fetch->matide' GROUP BY y.`unique_id`") ;

            while($ftc5 = mysqli_fetch_object($qrt3)){                 

                             


                $qrt7 = mysqli_query($con,"SELECT y.`ref_po_no`, a.`inv_no`, a.`created_on`, a.`unique_id` FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a WHERE a.`status`='1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id` AND  y.`pr_no` = '$rid' AND  y.`ref_po_no` = '$ftc5->po_no' AND y.`matrl_id_pr` = '$fetch->matide' GROUP BY y.`unique_id`,IF(y.`ref_inv_no` != '', y.`ref_inv_no`,'')");
        

         if(mysqli_num_rows($qrt7)>0){ 

            while($ftc7 = mysqli_fetch_object($qrt7)){

                $qrt4 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y, `prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$rid' AND a.`po_no` = '$ftc7->ref_po_no' AND y.`material_id` = '$fetch->matide' GROUP BY y.`pr_no`,y.`material_id`") ;


            $ftc4 = mysqli_fetch_object($qrt4);

            $qrt12 = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as dsq FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a WHERE a.`status`='1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id` AND  y.`pr_no` = '$rid' AND  y.`ref_po_no` = '$ftc7->ref_po_no' AND y.`matrl_id_pr` = '$fetch->matide' AND a.`unique_id` = '$ftc7->unique_id' AND y.`ref_inv_no` = '$ftc7->inv_no' GROUP BY y.`unique_id`,IF(y.`ref_inv_no` != '', y.`ref_inv_no`,'')");

             $ftc12 = mysqli_fetch_object($qrt12);

            $qrt9 = mysqli_query($con,"SELECT  SUM(CAST(z.`rate` AS DECIMAL(10,2))) as PoAmnt FROM `prj_quote_material_vitual_table` y,`prj_quotation_material` z, `prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND y.`unique_id` = z.`unique_id` AND y.`material_id` = z.`matid` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$rid' AND a.`po_no` = '$ftc7->ref_po_no' AND y.`material_id` = '$fetch->matide' GROUP BY y.`pr_no`,y.`material_id`") ;


            $ftc9 = mysqli_fetch_object($qrt9);            

            $po_no = $ftc7->ref_po_no;            

            $dsq = $ftc4->dsq;

            $PoAmnt = $ftc9->PoAmnt;   

    $dsq1 = $ftc12->dsq;

    $PoAmnt1 = amountCalcultion($con, $fetch->matide, $ftc7->ref_po_no, $ftc12->dsq);

    $inv_no =  $ftc7->inv_no;



                                                                                       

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
                                        

                                             $qrt8 = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as dsq FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a,  `prj_mrn` b WHERE a.`status`='1' AND b.`status` = '1' AND b.`mrn_status` = '3' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id`  AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` =b.`ordr_dt` AND  y.`pr_no` = '$fetch2->reqno' AND y.`ref_po_no` = '$ftc7->ref_po_no' AND a.`unique_id` = '$ftc7->unique_id' AND y.`ref_inv_no` = '$ftc7->inv_no' GROUP BY y.`ref_inv_no`");
                                             if (mysqli_num_rows($qrt8) > 0)

                                             {

                                             $ftc8 = mysqli_fetch_object($qrt8);

                                             $dsq2 = $tot_recv1 = $ftc8->dsq;
                                             }
                                             else{
                                                 $dsq2 = 0;
                                             }

                                         } 
                                    $PoAmnt2 =  amountCalcultion1($con, $fetch2->reqno, $ftc7->ref_po_no, $ftc7->unique_id, $ftc7->inv_no);

      } } else{$qrt4 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y, `prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$rid' AND a.`po_no` = '$ftc5->po_no'  AND y.`material_id` = '$fetch->matide' GROUP BY y.`pr_no`,y.`material_id`") ;


            $ftc4 = mysqli_fetch_object($qrt4);

            

            $qrt9 = mysqli_query($con,"SELECT  SUM(CAST(z.`rate` AS DECIMAL(10,2))) as PoAmnt FROM `prj_quote_material_vitual_table` y,`prj_quotation_material` z, `prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND y.`unique_id` = z.`unique_id` AND y.`material_id` = z.`matid` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$rid' AND a.`po_no` = '$ftc5->po_no' AND y.`material_id` = '$fetch->matide' GROUP BY y.`pr_no`,y.`material_id`") ;


            $ftc9 = mysqli_fetch_object($qrt9);
            
             $po_no = $ftc5->po_no;
            
          
    $dsq = $ftc4->dsq;
    $PoAmnt = $ftc9->PoAmnt;
    $dsq1 = 0;
    $PoAmnt1= 0;
    $inv_no='';
    $dsq2=0;
    $PoAmnt2=0;
      }
  } 
 } else{
     
     $po_no = '';
            
          
    $dsq = 0;
    $PoAmnt = 0;
    $dsq1 = 0;
    $PoAmnt1= 0;
    $inv_no='';
    $dsq2=0;
    $PoAmnt2=0;
 }
      
            
 $lineData = array($pname,$spname,$reqno,$prjtyp , $cretDt, $appv_dt,$matl_nm,$ttl_qty,$tol_val,$po_no,$dsq,$PoAmnt,$dsq1,$PoAmnt1,$inv_no,$dsq2,$PoAmnt2 );

            fputcsv($file,$lineData); 
            
    }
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