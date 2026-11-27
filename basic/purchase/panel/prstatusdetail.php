<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php function amountCalcultion($con, $matId, $poNo, $qty){

    $ftch_mat = mysqli_query($con,"SELECT y.* FROM `prj_quotation_material` y, `prj_po_order` z WHERE y.`unique_id` = z.`unique_id` AND y.`matid` = '$matId' AND z.`po_no` = '$poNo' AND y.`status`='1'");
    $fetchmat = mysqli_fetch_object($ftch_mat);

     $amount = $qty*$fetchmat->rate;
     $gst_amount = ($qty*$fetchmat->rate*$fetchmat->gst_rate)/100;
     $total_amount = $amount+$gst_amount;
     echo $total_amount;

}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>PR Status Report : Suryam Group</title>
    <!-- Bootstrap Core CSS -->

    
    <!-- Bootstrap Core CSS -->

        <link href="../../css/bootstrap.min.css" rel="stylesheet">
        
        <!-- Custom CSS -->

        <link href="../../css/startmin.css" rel="stylesheet">
        <!-- Morris Charts CSS -->

        <link href="../../css/morris.css" rel="stylesheet">
        <!-- Custom Fonts -->

        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">


        <!-- jQuery -->

        <script src="../../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

         <script src="../../js/bootstrap.min.js"></script>       
    

        <link rel="shortcut icon" href="images/favicon.png" />

        

      
<style type="text/css">
    .table-striped td{ white-space:nowrap; }
   
   
    
     
    
   
     

</style>

    </head>
    <body>
        <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header" style="color: brown;">PR Status Report  of <?php echo $_GET['pr_no'];?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
<div class="row">
   <div class="col-lg-12">
      <div class="panel panel-default">  
                                
            
          <div class="table-responsive" style="padding: 5px;overflow:auto;">
                                    <table class="table table-striped" style="width:100%;" border='2'>
                                                                                <thead> 
                                            <tr style="background-color:#a2fc8b;"> 
                                      <th>Sl. No.</th>
                                      <th>Material</th>
                                      <th>UOM</th>
                                      <th>Quantity</th>
                                       <th>Amount</th>
                                       <th>PO No</th>
                                       <th>PO Date</th>
                                       <th>Total Quantity</th>
                                       <th>PO Amount</th>
                                       <th>Dispatch Date</th>
                                       <th>Quantity</th>
                                       <th>Amount</th>
                                       <th>MRN No</th>
                                       <th>MRN Date</th>
                                       <th>MRN Quantity</th>
                                       <th>Amount</th>                                      
                                                   
                                           </tr>
                                        </thead> 
<tbody>
    <?php
    $rid = $_GET['pr_no'];
    
    if($_GET['pr_typ'] == 'EPC' || $_GET['pr_typ'] == 'Office'){
    $new_qry = mysqli_query($con,"SELECT sum(y.`final_qty`)as `ttl_qty`,z.`material_name`,z.`uom`,z.`id` as matide FROM `prj_requisition` x, `prj_requisition_bom` y, `prj_material` z WHERE x.`reqno` = '$rid' AND x.`unique_id` = y.`unique_id` AND z.`status`='1' AND y.`material_name` = z.`id` GROUP BY y.`material_name`");

}else if($_GET['pr_typ'] == 'CMC'){

$new_qry = mysqli_query($con,"SELECT SUM(y.`qty`)as `ttl_qty`,z.`material_name`,z.`uom`,z.`id` as `matide` FROM  `main_pr_req` x,`main_pr_req_detail` y,`prj_material`z WHERE x.`unique_id` = y.`unique_id` AND x.`cmcpr_no`='$rid' AND y.`material`= z.`id` GROUP BY y.`material` ");

 } else if($_GET['pr_typ'] == 'RESCOCMC'){
      
$new_qry = mysqli_query($con,"SELECT SUM(y.`qty`)as`ttl_qty`,z.`material_name`,z.`uom`,z.`id` as `matide` FROM  `resco_pr_req` x,`resco_pr_req_details` y,`prj_material`z WHERE x.`unique_id` = y.`unique_id` AND x.`rescopr_no`='$rid' AND y.`material`= z.`id`  GROUP BY y.`material` ");



 } else if($_GET['pr_typ'] == 'ASSETS'){
      
$new_qry = mysqli_query($con,"SELECT SUM(y.`qty`)as`ttl_qty`,z.`material_name`,z.`uom`,z.`prj_matid` as `matide` FROM  `aset_pr` x,`aset_pr_detail` y,`aset_item_creation`z WHERE x.`id` = y.`last_id` AND x.`aset_pr_no`='$rid' AND y.`aset_name`= z.`id`  GROUP BY y.`aset_name` ");


}     
         
   
$i=1;       

                    while($fetch=mysqli_fetch_object($new_qry))

                        {
                        

           
                                             $totlRow = 2;
                                             $qrt2 = mysqli_query($con,"SELECT COUNT(y.`unique_id`) AS totlPo, a.`po_no` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$rid' AND y.`material_id` = '$fetch->matide' GROUP BY y.`unique_id`") ;            
                                            while($ftc1 = mysqli_fetch_object($qrt2)){
                                             $qrt8 = mysqli_query($con,"SELECT COUNT(t.`id`) as totlInv FROM (SELECT y.`id` FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a WHERE a.`status`='1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'')  AND a.`unique_id` = y.`unique_id` AND  y.`pr_no` = '$rid' AND  y.`ref_po_no` = '$ftc1->po_no' AND y.`matrl_id_pr` = '$fetch->matide' GROUP BY y.`unique_id`, IF(y.`ref_inv_no` != '', y.`ref_inv_no`,'')) AS t");
                                             $ftc8 = mysqli_fetch_object($qrt8);
                                              if($ftc8->totlInv>0){
                                             
                                                
                                             
                                                $totlRow = $totlRow + $ftc8->totlInv;
                                             }else{
                                                 $totlRow = $totlRow + 1;
                                             }

                                            
                                         }

                        if($_GET['pr_typ'] == 'EPC' || $_GET['pr_typ'] == 'Office'){
                            $qrt1 = mysqli_query($con,"SELECT SUM(CAST(x.`final_qty` AS DECIMAL(10,2))) as fnq FROM `prj_requisition_bom` x, `prj_requisition` y WHERE x.`unique_id` = y.`unique_id` AND y.`reqno` = '".$rid."' AND x.`material_name` = '".$fetch->matide."'");
                        }
                        else if($_GET['pr_typ'] =='CMC'){
                            $qrt1 = mysqli_query($con,"SELECT sum(CAST(y.`qty` AS DECIMAL(10,2))) as `fnq` FROM `main_pr_req` x, `main_pr_req_detail` y WHERE  x.`cmcpr_no` = '".$rid."' AND  y.`material` = '".$fetch->matide."' AND x.`unique_id` = y.`unique_id` GROUP BY x.`cmcpr_no`");
                        }
                        else if($_GET['pr_typ'] =='RESCOCMC'){
                            $qrt1 = mysqli_query($con,"SELECT sum(CAST(y.`qty` AS DECIMAL(10,2))) as `fnq` FROM `resco_pr_req` x, `resco_pr_req_details` y WHERE  x.`rescopr_no` = '".$rid."' AND  y.`material` = '".$fetch->matide."' AND x.`unique_id` = y.`unique_id` GROUP BY x.`rescopr_no`");
                        }
                        else if($_GET['pr_typ'] =='ASSETS'){
                            $qrt1 = mysqli_query($con,"SELECT sum(CAST(y.`qty` AS DECIMAL(10,2))) as `fnq` FROM `aset_pr` x, `aset_pr_detail` y WHERE  x.`aset_pr_no` = '".$rid."' AND y.`aset_name` = '".$fetch->matide."' AND x.`id` = y.`last_id` GROUP BY x.`aset_pr_no`");
                        }
            $ftc2 = mysqli_fetch_object($qrt1);

                            
               

        $qrt6 = mysqli_query($con,"SELECT  SUM(CAST(z.`total_amount` AS DECIMAL(10,2))) as tolPoAmnt FROM `prj_quote_material_vitual_table` y,`prj_quotation_material` z,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND y.`unique_id` = z.`unique_id` AND y.`material_id` = z.`matid` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$rid' AND y.`material_id` = '$fetch->matide' GROUP BY y.`pr_no`, y.`material_id`") ;
        $ftc6 = mysqli_fetch_object($qrt6);
        
        if(!isset($ftc6->tolPoAmnt)){ $totlRow = 1; }
       
?>
    <tr>
    <td rowspan="<?php echo $totlRow;?>"><?php echo $i; ?></td>
    <td rowspan="<?php echo $totlRow;?>"><?php echo $fetch->material_name; ?></td>
    <td rowspan="<?php echo $totlRow;?>"><?php echo $fetch->uom; ?></td>
    <td rowspan="<?php echo $totlRow;?>"><?php echo $fetch->ttl_qty; ?></td>

 
    
          
          <?php $sql_fetchs = mysqli_query($con,"SELECT SUM(x.total_value) as tlvlu FROM `prj_requisition_bom` x, `prj_requisition` y  WHERE  x.`unique_id` = y.`unique_id` AND x.`status`='1'  AND y.`reqno` = '$rid' AND x.`material_name` = '$fetch->matide' GROUP BY y.`reqno`, x.`material_name`");

                                   $tftch = mysqli_fetch_object($sql_fetchs);?>   
        <td rowspan="<?php echo $totlRow;?>"><?php echo $tftch->tlvlu;?></td>
      
        <?php
        if(isset($ftc6->tolPoAmnt)){ 
$ttlPOQty = 0;
$totlPOAmnt = 0;
        $qrt3 = mysqli_query($con,"SELECT  a.`po_no`, a.`created_on` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$rid' AND y.`material_id` = '$fetch->matide' GROUP BY y.`unique_id`") ;
            while($ftc5 = mysqli_fetch_object($qrt3)){ 
                
                $qrt13 = mysqli_query($con,"SELECT  SUM(CAST(z.`total_amount` AS DECIMAL(10,2))) as PoAmnt FROM `prj_quote_material_vitual_table` y,`prj_quotation_material` z, `prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND y.`unique_id` = z.`unique_id` AND y.`material_id` = z.`matid` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$rid' AND y.`material_id` = '$fetch->matide' AND a.`po_no` = '$ftc5->po_no' GROUP BY y.`pr_no`,y.`material_id`") ;
           

           while($ftc13 = mysqli_fetch_object($qrt13)){
                $totlPOAmnt = $totlPOAmnt + $ftc13->PoAmnt;
           }
                 
                $qrt14 = mysqli_query($con,"SELECT SUM(CAST(y.`qty`AS DECIMAL(10,2)))as `dsq` FROM `prj_quote_material_vitual_table` y, `prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$rid' AND y.`material_id` = '$fetch->matide' AND a.`po_no` = '$ftc5->po_no' GROUP BY y.`pr_no`,y.`material_id`") ;
   

            while($ftc14 = mysqli_fetch_object($qrt14)){
                $ttlPOQty = $ttlPOQty + $ftc14->dsq;
            }
            
              
                

        $qrt7 = mysqli_query($con,"SELECT y.`ref_po_no`, a.`inv_no`, a.`created_on`, a.`unique_id` FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a WHERE a.`status`='1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id` AND  y.`pr_no` = '$rid' AND  y.`ref_po_no` = '$ftc5->po_no' AND y.`matrl_id_pr` = '$fetch->matide' GROUP BY y.`unique_id`,IF(y.`ref_inv_no` != '', y.`ref_inv_no`,'')");
        
         if(mysqli_num_rows($qrt7)>0){ 

            while($ftc7 = mysqli_fetch_object($qrt7)){ 

                $qrt4 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y, `prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$rid' AND a.`po_no` = '$ftc7->ref_po_no' AND y.`material_id` = '$fetch->matide' GROUP BY y.`pr_no`,y.`material_id`") ;


            $ftc4 = mysqli_fetch_object($qrt4);
            
            

            $qrt12 = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as dsq FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a WHERE a.`status`='1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id` AND  y.`pr_no` = '$rid' AND  y.`ref_po_no` = '$ftc7->ref_po_no' AND y.`matrl_id_pr` = '$fetch->matide' AND a.`unique_id` = '$ftc7->unique_id' AND y.`ref_inv_no` = '$ftc7->inv_no' GROUP BY y.`unique_id`,IF(y.`ref_inv_no` != '', y.`ref_inv_no`,'')");

             $ftc12 = mysqli_fetch_object($qrt12);

            $qrt9 = mysqli_query($con,"SELECT  SUM(CAST(z.`total_amount` AS DECIMAL(10,2))) as PoAmnt FROM `prj_quote_material_vitual_table` y,`prj_quotation_material` z, `prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND y.`unique_id` = z.`unique_id` AND y.`material_id` = z.`matid` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$rid' AND a.`po_no` = '$ftc7->ref_po_no' AND y.`material_id` = '$fetch->matide' GROUP BY y.`pr_no`,y.`material_id`") ;


            $ftc9 = mysqli_fetch_object($qrt9);

            
            ?>
            <td><?php echo $ftc7->ref_po_no;?></td>
            <td><?php if(isset($ftc5->created_on)){echo date('d-m-Y',strtotime($ftc5->created_on));}?></td>
          
    <td><?php echo $ftc4->dsq;?></td>
    <td><?php echo $ftc9->PoAmnt;?></td>
    <td><?php if(isset($ftc7->created_on)){echo date('d-m-Y',strtotime($ftc7->created_on));}?></td>
    
    <td><?php echo $ftc12->dsq;?></td>
    <td><?php echo amountCalcultion($con, $fetch->matide, $ftc7->ref_po_no, $ftc12->dsq);?></td>
    <td><?php echo $ftc7->inv_no;?></td>
    <td><?php 

    $qry4 = mysqli_query($con,"SELECT c.`updt_dt` FROM `prj_dispatch` a, `prj_mrn` b, `prj_mrn_updates` c WHERE a.`status`='1' AND b.`status` = '1' AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` = b.`ordr_dt` AND c.`unique_id` = b.`id` AND a.`inv_no` = '$ftc7->inv_no' AND a.`unique_id` = '$ftc7->unique_id'  ORDER BY c.`id` DESC LIMIT 0, 1");
                                           
                                             
                                             
                                             $ftc11 = mysqli_fetch_object($qry4);
                                            if(isset($ftc11->updt_dt)){
                                              echo date('d-m-Y',strtotime($ftc11->updt_dt));
                                          } 
                                             ?></td>

                                       <td><?php 
                                       $qry6 = mysqli_query($con,"SELECT x.* FROM `prj_shot_mrn_pr` x, `prj_mrn` a  WHERE  x.`pr_no` = '$rid' AND  x.`po_no` = '$ftc7->ref_po_no' AND x.`mrn_id` = a.`id`  AND a.`inv_no` = '$ftc7->inv_no'  AND a.mrn_status = '3'");
                                             if (mysqli_num_rows($qry6) > 0)
                                             {
                                             while($fetchs = mysqli_fetch_object($qry6)){
                                                $invs = implode(",", $fetchs->mrn_id);
                                             } 

                                             $qryinvs = 'AND b.`id` NOT IN ('.$invs.')';

                                            $qry7 = mysqli_query($con,"SELECT SUM(x.`mrn_qty_recv`) as `all_shrt` FROM `prj_shot_mrn_pr` x, `prj_mrn` a  WHERE  x.`pr_no` = '$rid' AND  x.`po_no` = '$ftc7->ref_po_no' AND x.`mrn_id` = a.`id` AND a.`inv_no` = '$ftc7->inv_no' ");
                                            $row2 = mysqli_fetch_object($qry7);
                                            $tot_shrt1 = $row2->all_shrt; 
                                             }
                                             else{
                                                $tot_shrt1 = 0;
                                                 $qryinvs = '';
                                                
                                             }  
                                             $qrt8 = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as dsq FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a,  `prj_mrn` b WHERE a.`status`='1' AND b.`status` = '1' AND b.`mrn_status` = '3' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id`  AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` =b.`ordr_dt` $qryinvs AND  y.`pr_no` = '$rid' AND y.`ref_po_no` = '$ftc7->ref_po_no' AND y.`matrl_id_pr` = '$fetch->matide' AND a.`unique_id` = '$ftc7->unique_id' AND y.`ref_inv_no` = '$ftc7->inv_no' ");
                                             $ftc8 = mysqli_fetch_object($qrt8);

                                             echo $tot_recv1 = $ftc8->dsq + $tot_shrt1; ?>
                                                 
                                             </td>
                                       <td><?php echo amountCalcultion($con, $fetch->matide, $ftc7->ref_po_no, $tot_recv1);?></td>
                                      
                </tr>                       


    <?php   } }else{
        $qrt4 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y, `prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$rid' AND a.`po_no` = '$ftc5->po_no'  AND y.`material_id` = '$fetch->matide' GROUP BY y.`pr_no`,y.`material_id`") ;


            $ftc4 = mysqli_fetch_object($qrt4);

            

            $qrt9 = mysqli_query($con,"SELECT  SUM(CAST(z.`total_amount` AS DECIMAL(10,2))) as PoAmnt FROM `prj_quote_material_vitual_table` y,`prj_quotation_material` z, `prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND y.`unique_id` = z.`unique_id` AND y.`material_id` = z.`matid` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$rid' AND a.`po_no` = '$ftc5->po_no' AND y.`material_id` = '$fetch->matide' GROUP BY y.`pr_no`,y.`material_id`") ;


            $ftc9 = mysqli_fetch_object($qrt9);
            
            ?>
            <td><?php echo $ftc5->po_no;?></td>
            <td><?php if(isset($ftc5->created_on)){echo date('d-m-Y',strtotime($ftc5->created_on));}?></td>
          
    <td><?php echo $ftc4->dsq;?></td>
    <td><?php echo $ftc9->PoAmnt;?></td>
    <td>&nbsp;</td>
    
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    
                                       <td>&nbsp;</td>
                                       <td>&nbsp;</td>
                                      
                                       
</tr>
<?php }?>

<?php }?>

</tr>
<tr>
    <td><strong>Total</strong></td>
<td></td>
<td><strong><?php echo $ttlPOQty;?></strong></td>
<td><strong><?php echo $totlPOAmnt;?></strong></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>

</tr>
<tr>
    <td><strong>Pending</strong></td>
<td></td>
<td><strong><?php echo $ftc2->fnq - $ttlPOQty;?></strong></td>
<td><strong><?php echo $tftch->tlvlu - $totlPOAmnt;?></strong></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>

</tr>
<?php $i++;
 } else{
     echo '<td colspan="12">&nbsp;</td>';
 } }
?>
</tbody>
                                    </table>
                                    

                                </div>
                                <!-- /.table-responsive -->
      </div>
   </div>
</div>            </div>
            
        
    </body>
</html>