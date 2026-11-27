<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once('../PHPExcel/Classes/PHPExcel.php'); ?>
<?php
$objPHPExcel= new PHPExcel();


$filename="Bom vs dispatch".date("Y-m-d").".xlsx";


$file = fopen($filename,"w");

//- get dispatch mrn qty in purchage module 
function amountCalcultion_dispatchamunt($con, $pid,$sp_id, $sub_work, $pos, $matrl_id){
  $pos = explode(',', $pos); 
  $mrn_received_qty = 0;
  $total_dispatched_amount = 0;
  $total_dispatched_qty = 0; 

  foreach($pos as $poNo){ 
    $qry6 = mysqli_query($con,"SELECT x.mrn_id FROM `prj_shot_mrn_pr` x, `prj_mrn` a, `prj_requisition` y  WHERE  x.`mrn_id` = a.`id` AND x.`mrn_id` = a.`id`  AND y.`reqno` = x.`pr_no` AND y.`project_name`='$pid' AND y.`sp_id` = '$sp_id' AND y.`sub_work` = '$sub_work' AND x.`mrn_mat_id` = '$matrl_id' AND a.mrn_status = '3' AND x.`po_no` = '$poNo'");
    if (mysqli_num_rows($qry6) > 0){
      $invs = array();
      while($fetchs = mysqli_fetch_object($qry6)){
        array_push($invs, $fetchs->mrn_id);
      } 
      $invs = implode(",", $invs);
      $qryinvs = 'AND b.`id` NOT IN ('.$invs.')';
      
      $qrt8 =  mysqli_query($con,"SELECT SUM(x.`mrn_qty_recv`) as dsq, x.`mrn_mat_id` as matId FROM `prj_shot_mrn_pr` x, `prj_mrn` a, `prj_requisition` y  WHERE   x.`mrn_id` = a.`id`  AND y.`reqno` = x.`pr_no` AND y.`project_name`='$pid' AND y.`sp_id` = '$sp_id' AND y.`sub_work` = '$sub_work' AND x.`mrn_mat_id` = '$matrl_id' AND a.mrn_status = '3'  AND y.`ref_po_no` = '$poNo'");                                       
        $tot_shrt1 = $row8->dsq;                                    
    }else{

      $tot_shrt1 = 0;
      $qryinvs = '';
    }
    
    $qrt18 = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as dsq FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a,  `prj_mrn` b, `prj_requisition` x WHERE a.`status`='1' AND b.`status` = '1' AND b.`mrn_status` = '3' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id`  AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` =b.`ordr_dt` AND x.`reqno` = y.`pr_no` AND x.`project_name`='$pid' AND x.`sp_id` = '$sp_id' AND x.`sub_work` = '$sub_work' AND y.`matrl_id_pr` = '$matrl_id' AND y.`ref_po_no` = '$poNo' $qryinvs");

    $ftc18 = mysqli_fetch_object($qrt18);
    $total_dispatched_qty = $ftc18->dsq;  
          
    $mrn_received_qty = $ftc18->dsq + $tot_shrt1;  //- mrn received qty                                            

    $ftch_mat = mysqli_query($con,"SELECT y.rate,y.gst_rate FROM `prj_quotation_material` y, `prj_po_order` a, `prj_requisition` x, `prj_quote_material_vitual_table` z WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND x.`project_name`='$pid' AND x.`sp_id` = '$sp_id' AND x.`sub_work` = '$sub_work' AND y.`matid` = '$matrl_id' AND y.`status`='1' AND  y.`unique_id` = z.`unique_id` AND z.`material_id` = y.`matid` AND x.`reqno` = z.`pr_no` AND a.`follow_up_status` NOT IN('4', '8') AND a.`po_no` = '$poNo'");
    $fetchmat = mysqli_fetch_object($ftch_mat);

    $amount = $mrn_received_qty*$fetchmat->rate;
    $gst_amount = ($mrn_received_qty*$fetchmat->rate*$fetchmat->gst_rate)/100;
    $total_dispatched_amount = $total_dispatched_amount + ($amount+$gst_amount);
  } 
  //return $total_dispatched_amount;  // - dispatch amount
  return [
      'total_dispatched_amount' => $total_dispatched_amount,
     
  ];

}

$sqlquery="";
//== beneficiary account list filter
$dwnld_type = $_REQUEST['dwnld_type'];
if($dwnld_type == "dwnld_excel"){
$pro_id = $_GET['pro_id'];
$sub_id = $_GET['sub_id'];

$prjqry = mysqli_query($con,"SELECT a.*, b.`id`, a.`id` as newid FROM prj_project a, prj_order b WHERE a.`status`='1' AND b.`id`='$pro_id' AND b.`project_name`=a.`id`");
$prjobj = mysqli_fetch_object($prjqry);
$pname = $prjobj->pname;

$sprjqry = mysqli_query($con,"SELECT * FROM prj_subproject WHERE status = '1' AND id = '$sub_id'");
$sprjobj = mysqli_fetch_object($sprjqry);
$spname = $sprjobj->spname;

$objPHPExcel->getActiveSheet()->mergeCells('A2:D2');
$objPHPExcel->getActiveSheet()->mergeCells('A3:D3');

$objPHPExcel->getActiveSheet()->setCellValue('A2','Project Name:'.$pname);
$objPHPExcel->getActiveSheet()->setCellValue('A3','Sub Project Name:'.$spname);

$myqry = mysqli_query($con, "SELECT d.`bms_supply`, d.`id` as bid FROM prj_bms_supply_mstr d, prj_manpower_tow c WHERE c.`project_id`='$prjobj->newid' AND c.`sproject_id`='$sprjobj->id' AND c.`unique_id`=d.`unique_id` GROUP BY d.`id`");
$count = mysqli_num_rows($myqry);

        $objPHPExcel->getActiveSheet()->setCellValue('A4', 'SL NO.')
                                        ->setCellValue('B4', 'BMS')
                                        ->setCellValue('C4', 'SUB BMS')
                                        ->setCellValue('D4', 'MATERIALS')
                                        ->setCellValue('E4', 'UOM')
                                        ->setCellValue('F4', 'QTY/UNIT')
                                        ->setCellValue('G4', 'TOTAL UNIT')
                                        ->setCellValue('H4', 'TOTAL QTY')
                                        ->setCellValue('I4', 'TOTAL AMT')
                                        ->setCellValue('J4', 'PR APPROVE QTY')
                                        ->setCellValue('K4', 'PR APPROVE AMT')
                                        ->setCellValue('L4', 'PO QTY')
                                        ->setCellValue('M4', 'PO AMT')
                                        ->setCellValue('N4', 'DISPATCHED QTY')
                                        ->setCellValue('O4', 'DISPATCHED AMT')
                                        ->setCellValue('P4', 'MRN RECEIVE QTY')
                                        ->setCellValue('Q4', 'MRN RECEIVE AMT')
                                        ->setCellValue('R4', 'INVOICE QTY')
                                        ->setCellValue('S4', 'INVOICE AMT')
                                        ->setCellValue('T4', 'BILL QTY')
                                        ->setCellValue('U4', 'BILL AMT')
                                        ->setCellValue('V4', 'COLLECTION QTY')
                                        ->setCellValue('W4', 'COLLECTION AMT');
            
            $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
            $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
            $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
            $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
            $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
            $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
            $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
            $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
            $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
            $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(15);
            $objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(15);
            $objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(15);
            $objPHPExcel->getActiveSheet()->getColumnDimension('N')->setWidth(15);
            $objPHPExcel->getActiveSheet()->getColumnDimension('O')->setWidth(15);
            $objPHPExcel->getActiveSheet()->getColumnDimension('P')->setWidth(15);
            $objPHPExcel->getActiveSheet()->getColumnDimension('Q')->setWidth(15);
            $objPHPExcel->getActiveSheet()->getColumnDimension('R')->setWidth(15);
            $objPHPExcel->getActiveSheet()->getColumnDimension('S')->setWidth(15);
            $objPHPExcel->getActiveSheet()->getColumnDimension('T')->setWidth(15);
            $objPHPExcel->getActiveSheet()->getColumnDimension('U')->setWidth(15);
            $objPHPExcel->getActiveSheet()->getColumnDimension('V')->setWidth(15);
            $objPHPExcel->getActiveSheet()->getColumnDimension('W')->setWidth(15);

        if($count>0){
            $row=5;
            $a = 1;                         
            while ($myobj = mysqli_fetch_object($myqry)) {

                $pj = $_GET['pro_id'];
                $spj = $_GET['sub_id'];

                $pid = $_GET['pro_id'];
                $spid = $_GET['sub_id'];
                

                $nwqry = mysqli_query($con, "SELECT a.`sub_bms`, a.`id` as aid FROM `prj_sub_bms` a, `prj_bms_supply_mstr` b WHERE a.`main_bms_id`='$myobj->bid' AND a.`bms_type` = 'Supply' GROUP BY a.`sub_bms`");
                $cntr = mysqli_num_rows($nwqry);
                if($cntr>0){
                $mt = 1; 
                while($nwobj = mysqli_fetch_object($nwqry)){

                    $mtqr = mysqli_query($con,"SELECT x.*, y.`material_name`, y.`uom`, y.`id` as mtrid FROM `prj_material_info` x, `prj_material` y WHERE x.`project_id` = $pj AND x.`sub_id` = $spj AND x.`sub_work` = '$nwobj->aid' AND x.`material_name` = y.`id`");
                    if(mysqli_num_rows($mtqr)>0){
                      while($ftqry = mysqli_fetch_object($mtqr)){ 

                        $sub_work_id=$nwobj->aid;
                        $sub_work_new_id=$ftqry->sub_work_new;
                        $prj_sub_bms_sql1=mysqli_query($con,"SELECT main_bms_id,bms_type FROM prj_sub_bms WHERE id='$sub_work_id'");
                        $fetch_sub_bms1=mysqli_fetch_object($prj_sub_bms_sql1);
                        $main_bms_id1=$fetch_sub_bms1->main_bms_id;

                        $prj_sub_bms_sql2=mysqli_query($con,"SELECT main_bms_id,bms_type FROM prj_sub_bms WHERE id='$sub_work_new_id'");
                        $fetch_sub_bms2=mysqli_fetch_object($prj_sub_bms_sql2);
                        $main_bms_id2=$fetch_sub_bms2->main_bms_id;

                          $supply_mstr_sql=mysqli_query($con,"SELECT * FROM prj_bms_supply_mstr WHERE id='$main_bms_id1'");
                          $fetch_supply_mstr=mysqli_fetch_object($supply_mstr_sql);
                          $supply_bill=$fetch_supply_mstr->supply_bill;

                          $work_mstr_sql=mysqli_query($con,"SELECT * FROM prj_bms_work_mstr WHERE id='$main_bms_id2'");
                          $fetch_work_mstr=mysqli_fetch_object($work_mstr_sql);

                        $d=$ftqry->material_name;
                        $e=$ftqry->uom;
                        /*if($ftqry->qty != '' ){ $qtn = $ftqry->qty; $f = round($qtn,2); }else{$qtn = '0'; $f = $qtn;}*/
                        if($ftqry->qty != '' ){ 
                          $qtn = $ftqry->qty; 
                          $f = round($qtn,2); 
                          $per_qty = $ftqry->qty;
                        }else{
                          $per_qty = 0;
                          $f = '0'; 
                        }
                        $pjd = $pj;
                        $unt = mysqli_query($con,"SELECT SUM(y.`qty`) as tunit FROM `prj_order` x, `prj_order_add` y WHERE x.`id` = $pjd AND x.`unique_id` = y.`unique_id`");
                        $funt = mysqli_fetch_object($unt);
                        $unty = $funt->tunit;
                        $g = $unty;

                        $vrty = $ftqry->qty * $unty;
                        if(isset($vrty)){
                          $total = round($vrty,2); 
                        }else{
                          $total = 0;
                        }

                        $h = $total;

                        
                        //- Get Total Amount Of Materials 
                        //$i = $total*$ftqry->per_pc;
                        $i = ( ($ftqry->total_amount/$qtn)*$total );

                        ///- PR APPROVAL QUANTITY 
                        $chek_pr_qty=mysqli_query($con,"SELECT SUM(y.`final_qty`) as total_qty FROM prj_requisition x,prj_requisition_bom y, prj_req_approval z WHERE x.`project_name`='$pid' and x.`sp_id`='$spid' AND x.`sub_work`='$nwobj->aid' AND y.`material_name`='$ftqry->mtrid'  and z.`approve`='1' and x.`unique_id`=z.`unique_id` and x.`project_type`='EPC' AND x.`req_type`!='Additional' AND x.`unique_id`=y.`unique_id`");
                        if($chek_pr_qty->num_rows > 0){
                          $check_row = mysqli_fetch_object($chek_pr_qty);
                          $check_useqty=$check_row->total_qty;
                        }else{
                          $check_useqty = 0;
                        }

                        //-get total available cancle and close qty of material--

                        $check_clos_cncl = mysqli_query($con,"SELECT SUM(`qty`) AS totl_clos_cncl FROM `prj_requisition_cnls_clos` WHERE `prj_id`='$pid' AND `subprj_id`='$spid' AND `sub_bms_id`='$nwobj->aid' AND `material_id`='$ftqry->mtrid' AND `req_type`!='Additional' AND `po_status` IN('0','4')");
                        if(mysqli_num_rows($check_clos_cncl) > 0){
                        $ftch_clos_cncl = mysqli_fetch_object($check_clos_cncl);
                        $clos_cncl = $ftch_clos_cncl->totl_clos_cncl;
                        }else{
                        $clos_cncl = 0;
                        }
                        $j = $used_qty = $check_useqty-$clos_cncl;  //-pr approal quantity

                        //- PR APPROVAL BMS AMOUNT 
                        $pr_bmsamnt=mysqli_query($con,"SELECT SUM(y.`total_value`) AS total_bmsamunt FROM prj_requisition x,prj_requisition_bom y, prj_req_approval z WHERE x.`project_name`='$pid' AND x.`sp_id`='$spid' AND x.`sub_work`='$nwobj->aid' AND y.`material_name`='$ftqry->mtrid'  AND z.`approve`='1' AND x.`unique_id`=z.`unique_id` AND x.`project_type`='EPC' AND x.`req_type`!='Additional' AND x.`unique_id`=y.`unique_id`");
                        if($pr_bmsamnt->num_rows > 0){
                          $ftch_pr_bmsamnt = mysqli_fetch_object($pr_bmsamnt);
                          $used_pr_bmsamnt=$ftch_pr_bmsamnt->total_bmsamunt;
                        }else{
                          $used_pr_bmsamnt= 0;
                        }

                        //-get total available cancle and close Total bms amount of material--

                        $getcloscncl_bmamnt = mysqli_query($con,"SELECT SUM(`total_value`) AS totl_closcncl_bmamnt FROM `prj_requisition_cnls_clos` WHERE `prj_id`='$pid' AND `subprj_id`='$spid' AND `sub_bms_id`='$nwobj->aid' AND `material_id`='$ftqry->mtrid' AND `req_type`!='Additional' AND `po_status` IN('0','4')");
                        if(mysqli_num_rows($getcloscncl_bmamnt) > 0){
                        $ftch_closcncl_bmamnt = mysqli_fetch_object($getcloscncl_bmamnt);
                        $closcncl_bmamnt = $ftch_closcncl_bmamnt->totl_closcncl_bmamnt;
                        }else{
                        $closcncl_bmamnt = 0;
                        }
                        $used_bmamnt = $used_pr_bmsamnt-$closcncl_bmamnt; 
                        $k = number_format($used_bmamnt, 2, '.', ''); //-pr approval amount

                        //- get PO quantity
                        $ttlPOQty = 0; 
                        $qry14 = mysqli_query($con, "SELECT SUM(y.`qty`) AS `po_qty` FROM `prj_po_order` a LEFT JOIN `prj_quote_material_vitual_table` y ON a.`unique_id`=y.`unique_id` 
                        LEFT JOIN `prj_quotation_material` z ON (y.`unique_id` = z.`unique_id` AND y.`material_id` = z.`matid`) 
                        LEFT JOIN `prj_requisition` x ON y.`pr_no` = x.`reqno` 
                        WHERE a.`status`='1' AND x.`req_type`!='Additional' AND a.`follow_up_status` NOT IN('4', '8') AND x.`project_name`='$pid' AND x.`sp_id` = '$spid' AND x.`sub_work` = '$nwobj->aid' AND y.`material_id` = '$ftqry->mtrid' GROUP BY y.`pr_no` ");
                        
                        while($ftc14 = mysqli_fetch_object($qry14)){
                          $ttlPOQty = $ttlPOQty + $ftc14->po_qty;
                        }
                        $l = $ttlPOQty;

                        //- get PO Amount 
                        $totlPOAmnt = 0;
                        $qry15 = mysqli_query($con, "SELECT SUM(z.`total_amount`) AS PoAmnt FROM `prj_po_order` a LEFT JOIN `prj_quote_material_vitual_table` y ON a.`unique_id`=y.`unique_id` 
                        LEFT JOIN `prj_quotation_material` z ON (y.`unique_id` = z.`unique_id` AND y.`material_id` = z.`matid`) 
                        LEFT JOIN `prj_requisition` x ON y.`pr_no` = x.`reqno` 
                        WHERE a.`status`='1' AND x.`req_type`!='Additional' AND a.`follow_up_status` NOT IN('4', '8') AND x.`project_name`='$pid' AND x.`sp_id` = '$spid' AND x.`sub_work` = '$nwobj->aid' AND y.`material_id` = '$ftqry->mtrid' GROUP BY y.`pr_no` ");

                        while($ftc15 = mysqli_fetch_object($qry15)){
                          $totlPOAmnt += $ftc15->PoAmnt;
                        }
                        $m = number_format($totlPOAmnt, 2, '.', ''); // PO Amount

                        //- get dispatched Qty
                        $qrt8 = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as dsq FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a,  `prj_mrn` b, `prj_requisition` x WHERE a.`status`='1' AND b.`status` = '1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id`  AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` =b.`ordr_dt` AND x.`reqno` = y.`pr_no` AND x.`req_type`!='Additional' AND x.`sp_id` = '$spid' AND x.`sub_work` = '$nwobj->aid' AND y.`matrl_id_pr` = '$ftqry->mtrid' $qryinvs");
                        $ftc8 = mysqli_fetch_object($qrt8);

                        $n = $tot_recv1 = $ftc8->dsq;  // dispatched Qty
                         
                        // - get dispatched amount
                        $qrt7 = mysqli_query($con,"SELECT y.`ref_po_no` FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a, `prj_requisition` x WHERE a.`status`='1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id` AND x.`reqno` = y.`pr_no` AND x.`req_type`!='Additional' AND x.`project_name`='$pid' AND x.`sp_id` = '$spid' AND x.`sub_work` = '$nwobj->aid' AND y.`matrl_id_pr` = '$ftqry->mtrid' GROUP BY y.`unique_id`,IF(y.`ref_inv_no` != '', y.`ref_inv_no`,'')");
                        $pos = array();
                        while($ftc7 = mysqli_fetch_object($qrt7)){
                          array_push($pos, $ftc7->ref_po_no);
                        }
                        $pos = implode(",", $pos);

                        // Access the returned values of dispatched amount
                        $get_all_dtls_purchase = amountCalcultion_dispatchamunt($con, $pid, $spid, $nwobj->aid, $pos, $ftqry->mtrid); 

                        //$total_dispatched_amount = $get_all_dtls_purchase['total_dispatched_amount'];
                        
                        //$o = number_format($total_dispatched_amount, 2, '.', ''); //dispatched amount
                        $col_poqty_1 = $ttlPOQty;  //- po qty
                        $col_poamnt_2 = $totlPOAmnt; //po amount
                        $total_dispatched_amount = ($col_poamnt_2/$col_poqty_1)*$n;
                        if(is_nan($total_dispatched_amount))
                        {
                          $o='0';
                        }else{
                          $o= number_format((float)$total_dispatched_amount, 2, '.', '');
                        }


                        /*--- MRN received Quantity ---*/

                        $qry6 = mysqli_query($con,"SELECT x.* FROM `prj_shot_mrn_pr` x, `prj_mrn` a, `prj_requisition` y  WHERE  x.`mrn_id` = a.`id`  AND a.mrn_status = '3' AND y.`reqno` = x.`pr_no` AND y.`req_type`!='Additional' AND y.`sp_id` = '$spid' AND y.`sub_work` = '$nwobj->aid' AND x.`mrn_mat_id` = '$ftqry->mtrid'");
                        if (mysqli_num_rows($qry6) > 0){

                          $qry7 = mysqli_query($con,"SELECT SUM(x.`mrn_qty_recv`) as `all_shrt` FROM `prj_shot_mrn_pr` x, `prj_mrn` a, `prj_requisition` y  WHERE  x.`mrn_id` = a.`id` AND y.`reqno` = x.`pr_no` AND y.`req_type`!='Additional' AND y.`sp_id` = '$spid' AND y.`sub_work` = '$nwobj->aid' AND x.`mrn_mat_id` = '$ftqry->mtrid'");
                          $row2 = mysqli_fetch_object($qry7); 

                          $p = $Mrn_Received_Qty = $row2->all_shrt;
                        }else{
                          $tot_shrt1 = 0;
                          $qryinvs = '';
                                        
                          $qrt8 = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as dsq FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a,  `prj_mrn` b, `prj_requisition` x WHERE a.`status`='1' AND b.`status` = '1' AND b.`mrn_status` = '3' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id`  AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` =b.`ordr_dt` AND x.`reqno` = y.`pr_no` AND x.`req_type`!='Additional' AND x.`sp_id` = '$spid' AND x.`sub_work` = '$nwobj->aid' AND y.`matrl_id_pr` = '$ftqry->mtrid' $qryinvs");
                          $ftc8 = mysqli_fetch_object($qrt8);
                          $p = $Mrn_Received_Qty = $ftc8->dsq;
                        }

                        /*--- MRN received Amount ---*/

                        //$ttlPOQty;  //- po qty
                        //$totlPOAmnt; //po amount
                        $total_Mrn_recive_amnt = ($totlPOAmnt/$ttlPOQty)*$Mrn_Received_Qty;
                        if(is_nan($total_Mrn_recive_amnt))
                        {
                          $MRN_Recive_amnt= '0';
                        }else{
                          $MRN_Recive_amnt = number_format((float)$total_Mrn_recive_amnt, 2, '.', '');
                        }
                        
                        /*--- Invoice Quantity-----*/
                        $q = $n; //- Invoice Quantity

                        /*--- Invoice Amount-----*/
                        $col_poqty_3 = $ttlPOQty;  //- po qty
                        $col_poamnt_4 = $totlPOAmnt; //po amount
                        $total_invoice_amnt = ($col_poamnt_4/$col_poqty_3)*$n;
                        if(is_nan($total_invoice_amnt))
                        {
                          $invc_amnt= '0';
                        }else{
                          $invc_amnt = number_format((float)$total_invoice_amnt, 2, '.', ''); 
                        }

                        $bill_qty_ei=0;
                        $bill_amt_ei=0;

                        if($supply_bill==1){
                        $billprint_ei = mysqli_query($con,"SELECT amt.*,e.EI_inv_no FROM  prj_billprint_ei_dtl e,prj_billprint_ei ei,prj_amt_details_ei amt WHERE e.unique_id=amt.unique_id AND e.bill_type='EI' AND amt.bill_against = '2' AND amt.bms_id='$main_bms_id1'");
                        }else{
                        $billprint_ei = mysqli_query($con,"SELECT amt.*,e.EI_inv_no FROM  prj_billprint_ei_dtl e,prj_amt_details_ei amt WHERE e.unique_id=amt.unique_id AND e.bill_type='EI' AND amt.bill_against = '1' AND amt.bms_id='$main_bms_id2'");
                        }
                        
                        if(mysqli_num_rows($billprint_ei)>0){
                          while($bill_ei_fetch=mysqli_fetch_object($billprint_ei)){
                            $bill_ei_sql1=mysqli_query($con,"SELECT * FROM prj_billprint_ei WHERE EI_inv_no='$bill_ei_fetch->EI_inv_no' AND approve_status NOT IN('3','6','9')");
                                        
                            if(mysqli_num_rows($bill_ei_sql1)>0){
                            $bill_ei_fetch1=mysqli_fetch_object($bill_ei_sql1);
                            
                            $total_unit_ei=$bill_ei_fetch->total_unit;
                            // $rate_ei=$bill_ei_fetch->rate;
                            // $get_taxamount_ei = $total_unit_ei * $rate_ei ;

                            // if ( $bill_ei_fetch->igst!=0 ) {
                            //   $sql_gstslab = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$bill_ei_fetch->igst'");
                            //   $fetch_igst = mysqli_fetch_object($sql_gstslab);
                            //   $isgt_value = $fetch_igst->intstrate;

                            //   $gst_val = ($get_taxamount_ei * $isgt_value / 100) ;
                            // }
                            
                            // if ( $bill_ei_fetch->cgst!=0 && $bill_ei_fetch->sgst!=0 ) {
                            //     $sql_gstslab1 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$bill_ei_fetch->cgst'");
                            //     $fetch_cgst = mysqli_fetch_object($sql_gstslab1);
                            //     $cgst_value = $fetch_cgst->intstrate;

                            //     $sql_gstslab2 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetch_WS_amt->sgst'");
                            //     $fetch_sgst = mysqli_fetch_object($sql_gstslab2);
                            //     $sgst_value = $fetch_sgst->intstrate;

                            //     $gst_val = ($get_taxamount_ei * ($cgst_value + $sgst_value) / 100) ;
                            // }

                            // $total_amount_ei = $get_taxamount_ei + $gst_val;

                            // $bill_amt_ei=$bill_amt_ei+$total_amount_ei;

                            $bill_qty_ei=$bill_qty_ei+$total_unit_ei;
                            }
                          }
                        }

                        $bill_qty=0;
                        $bill_amt=0;

                        if($supply_bill==1){
                          $billprint = mysqli_query($con,"SELECT pamt.*,p.inv_no FROM  prj_billprint p,prj_amt_details pamt WHERE p.unique_id=pamt.unique_id AND p.approve_status NOT IN('3','6','9') AND pamt.bill_against = '2' AND pamt.bms_id='$main_bms_id1'");
                          }else{
                          $billprint = mysqli_query($con,"SELECT pamt.*,p.inv_no FROM  prj_billprint p,prj_amt_details pamt WHERE p.unique_id=pamt.unique_id AND p.approve_status NOT IN('3','6','9') AND pamt.bill_against = '1' AND pamt.bms_id='$main_bms_id2'");
                          }

                        

                        if(mysqli_num_rows($billprint)>0){
                          while($bill_fetch=mysqli_fetch_object($billprint)){
                            $ptotal_unit=$bill_fetch->total_unit;
                            // $prate=$bill_fetch->rate;
                            // $get_taxamount = $ptotal_unit * $prate ;

                            // if ( $bill_fetch->igst!=0 ) {
                            //   $sql_gstslab1 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$bill_fetch->igst'");
                            //   $fetch_igst1 = mysqli_fetch_object($sql_gstslab1);
                            //   $isgt_value1 = $fetch_igst1->intstrate;

                            //   $gst_val1 = ($get_taxamount * $isgt_value1 / 100) ;
                            // }
                            
                            // if ( $bill_fetch->cgst!=0 && $bill_fetch->sgst!=0 ) {
                            //     $sql_gstslab3 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$bill_fetch->cgst'");
                            //     $fetch_cgst3 = mysqli_fetch_object($sql_gstslab3);
                            //     $cgst_value3 = $fetch_cgst3->intstrate;

                            //     $sql_gstslab4 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetch_WS_amt->sgst'");
                            //     $fetch_sgst3 = mysqli_fetch_object($sql_gstslab4);
                            //     $sgst_value3 = $fetch_sgst3->intstrate;

                            //     $gst_val1 = ($get_taxamount * ($cgst_value3 + $sgst_value3) / 100) ;
                            // }

                            // $total_amount = $get_taxamount + $gst_val1;

                            // $bill_amt=$bill_amt+$total_amount;

                            $bill_qty=$bill_qty+$ptotal_unit;
                          }
                        }
                        //$ttl_bill_amt=$bill_amt_ei+$bill_amt;
                        $ttl_bill_qty=$bill_qty_ei+$bill_qty;
                        

                        $coll_col_qty=0;
                        $coll_col_amt=0;

                        $coll_collection=mysqli_query($con,"SELECT * FROM coll_collection WHERE collection_approve NOT IN('3','6','9') ORDER BY pay_collec_id ASC");

                        if(mysqli_num_rows($coll_collection)>0){
                          While($fetch_coll_col=mysqli_fetch_object($coll_collection)){
                            if($supply_bill==1){
                            $eidetails=mysqli_query($con,"SELECT prj_amt.* FROM prj_billprint_ei_dtl prj_ei,prj_amt_details prj_amt WHERE prj_ei.unique_id=prj_amt.unique_id AND prj_amt.bill_against = '2' AND prj_amt.bms_id='$main_bms_id1' AND prj_ei.EI_inv_no = '$fetch_coll_col->EI_invoice_no'");
                            }else{
                            $eidetails=mysqli_query($con,"SELECT prj_amt.* FROM prj_billprint_ei_dtl prj_ei,prj_amt_details prj_amt WHERE prj_ei.unique_id=prj_amt.unique_id AND prj_amt.bill_against = '1' AND prj_amt.bms_id='$main_bms_id2' AND prj_ei.EI_inv_no = '$fetch_coll_col->EI_invoice_no'");
                            }
                            if(mysqli_num_rows($eidetails)>0){
                              while($fetch_eidetails=mysqli_fetch_object($eidetails)){

                                // $col_amt=$fetch_coll_col->coll_amount;
                                // $coll_col_amt=$coll_col_amt+$col_amt;

                                $col_qty=$fetch_eidetails->total_unit;
                                $coll_col_qty=$coll_col_qty+$col_qty;
                              }
                            }
                          }
                        }

                        $colctn_bilqty = $ttl_bill_qty * $per_qty; //- Bill qty of collection 

                        //--- collection bill amount 
                        // $colctn_1 = $used_qty;  //- pr approval qty
                        // $colctn_2 = $used_bmamnt; //pr approval amount
                        // $colctn_bill_amount = ($colctn_2/$colctn_1)*$colctn_bilqty;
                        $col_poqty_1 = $ttlPOQty;  //- po qty
                        $col_poamnt_2 = $totlPOAmnt; //po amount
                        $colctn_bill_amount = ($col_poamnt_2/$col_poqty_1)*$colctn_bilqty;
                        if (is_nan($colctn_bill_amount))
                        {
                          $s = 0;
                        }else{
                          $s = number_format((float)$colctn_bill_amount, 2, '.', '');
                        }
                        
                        
                        //=== collection qty
                        $coll_col_qty_all = $coll_col_qty * $per_qty;

                        //- Collection Amount
                        // $colctn_amnt_1 = $used_qty;  //- pr approval qty
                        // $colctn_amnt_2 = $used_bmamnt; //pr approval amount
                        // $colctn_amount_all = ($colctn_amnt_2/$colctn_amnt_1)*$coll_col_qty_all;
                        $col_poqty_1 = $ttlPOQty;  //- po qty
                        $col_poamnt_2 = $totlPOAmnt; //po amount
                        $colctn_amount_all = ($col_poamnt_2/$col_poqty_1)*$coll_col_qty_all;
                        if(is_nan($colctn_amount_all)){
                          $u = 0;
                        }else{
                          $u = number_format((float)$colctn_amount_all, 2, '.', '');
                        }

                        if($mt==1){
                        //$s=number_format((float)$ttl_bill_amt, 2, '.', '');
                        //$u=number_format((float)$coll_col_amt, 2, '.', '');
                        }else{
                        //$s='';
                        //$u='';
                        //$coll_col_qty='';
                        }

                        $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$a)
                                                    ->setCellValue('B'.$row,$myobj->bms_supply)
                                                    ->setCellValue('C'.$row,$nwobj->sub_bms)
                                                    ->setCellValue('D'.$row,$d)
                                                    ->setCellValue('E'.$row,$e)
                                                    ->setCellValue('F'.$row,$f)
                                                    ->setCellValue('G'.$row,$g)
                                                    ->setCellValue('H'.$row,$h)
                                                    ->setCellValue('I'.$row,$i)
                                                    ->setCellValue('J'.$row,$j)
                                                    ->setCellValue('K'.$row,$k)
                                                    ->setCellValue('L'.$row,$l)
                                                    ->setCellValue('M'.$row,$m)
                                                    ->setCellValue('N'.$row,$n)
                                                    ->setCellValue('O'.$row,$o)
                                                    ->setCellValue('P'.$row,$p)
                                                    ->setCellValue('Q'.$row,$MRN_Recive_amnt)
                                                    ->setCellValue('R'.$row,$q)
                                                    ->setCellValue('S'.$row,$invc_amnt)
                                                    ->setCellValue('T'.$row,$colctn_bilqty)
                                                    ->setCellValue('U'.$row,$s)
                                                    ->setCellValue('V'.$row,$coll_col_qty_all)
                                                    ->setCellValue('W'.$row,$u);

                        $a++;
                        $row++;
                        $mt++;
                        }
                    }else{
                        if($mt==1){
                        $ttl_bill_qty=0;
                        $ttl_bill_amt=0;
                        $coll_col_qty=0;
                        $coll_col_amt=0;
                        }else{
                        $ttl_bill_qty='';
                        $ttl_bill_amt='';
                        $coll_col_qty='';
                        $coll_col_amt=''; 
                        }

                        $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$a)
                                                    ->setCellValue('B'.$row,$myobj->bms_supply)
                                                    ->setCellValue('C'.$row,$nwobj->sub_bms)
                                                    ->setCellValue('D'.$row,'')
                                                    ->setCellValue('E'.$row,'')
                                                    ->setCellValue('F'.$row,'')
                                                    ->setCellValue('G'.$row,'')
                                                    ->setCellValue('H'.$row,'')
                                                    ->setCellValue('I'.$row,'')
                                                    ->setCellValue('J'.$row,'')
                                                    ->setCellValue('K'.$row,'')
                                                    ->setCellValue('L'.$row,'')
                                                    ->setCellValue('M'.$row,'')
                                                    ->setCellValue('N'.$row,'')
                                                    ->setCellValue('O'.$row,'')
                                                    ->setCellValue('P'.$row,'')
                                                    ->setCellValue('Q'.$row,'')
                                                    ->setCellValue('R'.$row,'')
                                                    ->setCellValue('S'.$row,'')
                                                    ->setCellValue('R'.$row,'')
                                                    ->setCellValue('S'.$row,'')
                                                    ->setCellValue('T'.$row,'')
                                                    ->setCellValue('U'.$row,'');
                                                    /*->setCellValue('T'.$row,$coll_col_qty)
                                                    ->setCellValue('U'.$row,$coll_col_amt);*/

                        $a++;
                        $row++;

                    }
                  $mt++;
                }
        
            }else{
              if($mt==1){
                $ttl_bill_qty=0;
                $ttl_bill_amt=0;
                $coll_col_qty=0;
                $coll_col_amt=0;
                }else{
                $ttl_bill_qty='';
                $ttl_bill_amt='';
                $coll_col_qty='';
                $coll_col_amt=''; 
                }
                $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$a)
                                            ->setCellValue('B'.$row,$myobj->bms_supply)
                                            ->setCellValue('C'.$row,'')
                                            ->setCellValue('D'.$row,'')
                                            ->setCellValue('E'.$row,'')
                                            ->setCellValue('F'.$row,'')
                                            ->setCellValue('G'.$row,'')
                                            ->setCellValue('H'.$row,'')
                                            ->setCellValue('I'.$row,'')
                                            ->setCellValue('J'.$row,'')
                                            ->setCellValue('K'.$row,'')
                                            ->setCellValue('L'.$row,'')
                                            ->setCellValue('M'.$row,'')
                                            ->setCellValue('N'.$row,'')
                                            ->setCellValue('O'.$row,'')
                                            ->setCellValue('P'.$row,'')
                                            ->setCellValue('Q'.$row,'')
                                            ->setCellValue('R'.$row,'')
                                            ->setCellValue('S'.$row,'')
                                            ->setCellValue('R'.$row,'')
                                            ->setCellValue('S'.$row,'')
                                            ->setCellValue('T'.$row,'')
                                            ->setCellValue('U'.$row,'');
                                            /*->setCellValue('T'.$row,$coll_col_qty)
                                            ->setCellValue('U'.$row,$coll_col_amt)*/

                $a++;
                $row++;

            }
            
        }
          
        }else{
            $objPHPExcel->getActiveSheet()->setCellValue('A5', 'No data to show');
        }


    }
         
      header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheets.sheet");


      header("Content-Disposition: attachment; filename=".$filename);
    
    
      header('Cache-control: max-age=0');
    
    
       
    
    
      
    
    
      $file = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel2007');
    
    
      $file->save('PHP://output');
    
    
    exit();
?>