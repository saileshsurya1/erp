<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once('../PHPExcel/Classes/PHPExcel.php'); ?>
<?php
$objPHPExcel= new PHPExcel();
if(isset($_GET['godown_id']) && isset($_GET['org_id']) && (!isset($_GET['to_dt'])) && (!isset($_GET['bms_id'])) && (!isset($_GET['pct_id']))){
$filename="prj_gdwn_report".date("Y-m-d").".xlsx";
$file = fopen($filename,"w");
$sqlquery="";

      $godown_id = $_GET['godown_id'];
            $org_id = $_GET['org_id'];
            $from_dt = $_GET['from_dt'];
            $date1 = date("Y-m-d", strtotime($from_dt));
            $to_date = date('Y-m-d');
            $date2 = date("Y-m-d", strtotime($to_date));
    
    $sql1 = "SELECT ly.`material_name`,ly.`uom`,ly.`id` FROM (SELECT DISTINCT z.`material_name`, z.`uom`, z.`id` FROM `prj_mrn` x, `prj_mrn_material_received` y, `prj_material` z WHERE x.`godwn_id` = $godown_id AND x.`unique_id` = y.`unique_id` AND y.`mrn_matid` = z.`id` AND x.`status` = '1' UNION ALL SELECT DISTINCT z.`material_name`, z.`uom`, z.`id` FROM `prj_mtrl_mrn` x, `prj_mtrl_mrn_dtl` y, `prj_material` z WHERE x.`godown_id` = $godown_id AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = z.`id` AND x.`status` = '1' UNION ALL SELECT DISTINCT z.`material_name`, z.`uom`, z.`id` FROM `prj_mtrl_inv_dtls` x, `prj_material_inventory` y, `prj_material` z WHERE x.`inventory_name` = $godown_id AND x.`unique_id` = y.`unique_id` AND y.`material_name` = z.`id` AND y.`status` = '1') as ly GROUP BY ly.`material_name` ORDER BY ly.`material_name` ASC ";
    $ftqry=mysqli_query($con,$sql1);
    $count=mysqli_num_rows($ftqry);
    if($count>0){
    $row=5;
    $i = 1;
    while ($fetch= mysqli_fetch_object($ftqry)) {

                $isuqry = mysqli_query($con,"SELECT * FROM `prj_godown_stock_dtwise` x WHERE x.`godown_id` = '$godown_id' AND x.`org_id` = '$org_id' AND x.`material_id` = '$fetch->id' AND x.`date` < '$from_dt' ORDER BY id DESC LIMIT 1 ");
                if(mysqli_num_rows($isuqry)>0)
                {
                $isufth = mysqli_fetch_object($isuqry);
                if(isset($isufth->closing_stock)){ $closing_stock = $isufth->closing_stock; }
                else{$closing_stock = '0';}
                }
                else{
                $closing_stock = '0';

                }

                $dspq = mysqli_query($con,"SELECT x.`smdq`,y.`rcvdq` FROM (SELECT SUM(y.`mrn_qty_recv`) as smdq FROM `prj_mrn` x, `prj_mrn_material_received` y WHERE x.`godwn_id` = '$godown_id' AND x.`unique_id` = y.`unique_id` AND y.`mrn_matid` = '$fetch->id' and x.`mrn_status`='3') as x, (SELECT SUM(y.`received_qty`) as rcvdq FROM `prj_mtrl_mrn` x, `prj_mtrl_mrn_dtl` y WHERE x.`godown_id` = '$godown_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id') as y ");
                $ftsq = mysqli_fetch_object($dspq);

                $dsp1 = mysqli_query($con,"SELECT SUM(y.`quantity`) as qnt FROM `prj_material_inventory` x, `prj_mtrl_inv_dtls` y WHERE x.`material_name` = '$fetch->id' AND x.`unique_id` = y.`unique_id` AND y.`inventory_name` = $godown_id ");
                $fts1 = mysqli_fetch_object($dsp1);

                $dsp12 = mysqli_query($con,"SELECT SUM(y.`rtrn_qty`) as qntr FROM `prj_mtrl_rtrn_splr` x, `prj_suplr_rtrn_dtls` y WHERE y.`material_name` = '$fetch->id' AND x.`unique_id` = y.`unique_id` AND x.`gdwn_id` = $godown_id ");
                
                $fts12 = mysqli_fetch_object($dsp12);

                $str_rcv = mysqli_query($con,"SELECT x.*, SUM(y.`reqd_qty`) as smreq FROM `prj_str_dsptch` x, `prj_str_mtrl` y WHERE x.`frm_str` = '$godown_id' AND x.`aprv_status` = '1' AND x.`unique_id` = y.`unique_id` AND y.`mtrl_name` = '$fetch->id' ");
                $ftstr = mysqli_fetch_object($str_rcv);
                $unqy = $ftstr->smreq;  
                

                $str_rcv1 = mysqli_query($con,"SELECT x.*, SUM(y.`reqd_qty`) as smreq FROM `prj_str_slct` x, `prj_str_slct_mtrl` y WHERE x.`to_store` = '$godown_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' ");
                $ftstr1 = mysqli_fetch_object($str_rcv1);
                $unqy1 = $ftstr1->smreq;  
                
                if($unqy != ''){
                  $ttlrcv = ($ftsq->smdq+$ftsq->rcvdq+$fts1->qnt)-$fts12->qntr-$unqy; //echo $ttlrcv;
                }else{
                  $ttlrcv = ($ftsq->smdq+$ftsq->rcvdq+$fts1->qnt)-$fts12->qntr; //echo $ttlrcv;
                }

                if($unqy1 != ''){
                  $ttlrcv = ($ftsq->smdq+$ftsq->rcvdq+$fts1->qnt)-$fts12->qntr+$unqy1; //echo $ttlrcv;
                }else{
                  $ttlrcv = ($ftsq->smdq+$ftsq->rcvdq+$fts1->qnt)-$fts12->qntr; //echo $ttlrcv;
                }

                $isuqry = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as isuq FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y WHERE x.`godown` = '$godown_id' AND x.`unique_id` = y.`unique_id` AND y.`matid` = '$fetch->id' ");
                $isufth = mysqli_fetch_object($isuqry);
                if(isset($isufth->isuq)){
                 $isu = $isufth->isuq; 
                }
                else{ $isu = '0';}

                $r_qty=$ttlrcv - $isu;
                
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetch->material_name)
                                    ->setCellValue('C'.$row,$fetch->uom)
                                    ->setCellValue('D'.$row,$closing_stock)
                                    ->setCellValue('E'.$row," ")
                                    ->setCellValue('F'.$row,$ttlrcv)
                                    ->setCellValue('G'.$row," ")
                                    ->setCellValue('H'.$row,$isu)
                                    ->setCellValue('I'.$row," ")
                                    ->setCellValue('J'.$row," ")
                                    ->setCellValue('K'.$row," ")
                                    ->setCellValue('L'.$row," ")
                                    ->setCellValue('M'.$row," ")
                                    ->setCellValue('N'.$row,$r_qty)
                                    ->setCellValue('O'.$row," ");
      $i++;
      $row++;
    }

    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(50);

    $objPHPExcel->getActiveSheet()->setCellValue('D3', 'OPENING BALANCE')
                                  ->setCellValue('F3', 'RECEIVED AT STORE')
                                  ->setCellValue('H3', 'TOTAL ISSUED')
                                  ->setCellValue('J3', 'THEFT')
                                  ->setCellValue('L3', 'DAMAGE')
                                  ->setCellValue('N3', 'BALANCE')
                                  ->setCellValue('A4', 'Sl. No.')
                                  ->setCellValue('B4', 'MATERIALS')
                                  ->setCellValue('C4', 'UOM')
                                  ->setCellValue('D4', 'Qty')
                                  ->setCellValue('E4', 'Unit')
                                  ->setCellValue('F4', 'Qty')
                                  ->setCellValue('G4', 'Unit')
                                  ->setCellValue('H4', 'Qty')
                                  ->setCellValue('I4', 'Unit')
                                  ->setCellValue('J4', 'Qty')
                                  ->setCellValue('K4', 'Unit')
                                  ->setCellValue('L4', 'Qty')
                                  ->setCellValue('M4', 'Unit')
                                  ->setCellValue('N4', 'Qty')
                                  ->setCellValue('O4', 'Unit');

  

$godown_id = $_GET['godown_id'];
$org_id = $_GET['org_id'];
$from_dt = $_GET['from_dt'];
$date1 = date("Y-m-d", strtotime($from_dt));
$to_date = date('Y-m-d');
$date2 = date("Y-m-d", strtotime($to_date));
  if($org_id!=""){
  $result1 = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status = '1' AND id='$org_id'");
  $fetch1=mysqli_fetch_object($result1);
  }
  if($godown_id!=""){
  $result9 = mysqli_query($con,"SELECT * FROM prj_inventory WHERE id='$godown_id'");
  $fetch9=mysqli_fetch_object($result9);
  
  }

  if(isset($_GET['godown_id']) && $from_dt!="" && $_GET['godown_id']!="" && $org_id!="")
  {

  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Godown Name: ($fetch9->inventory_name) Organisation Name: ($fetch1->organisation) From Date : ($date1) To Date : ($date2)");

  }
  else if(isset($_GET['godown_id']) && $from_dt!="" && $_GET['godown_id']!="" && $org_id==""){

    $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Godown Name: ($fetch9->inventory_name) Organisation Name: ($fetch1->organisation) From Date : ($date1) To Date : ($date2))");

  }
  else if($from_dt=="" && $_GET['godown_id']!=""){

    $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Godown Name: ($fetch9->inventory_name)");

  }

  $objPHPExcel->getActiveSheet()->mergeCells('A2:Q2')
                                ->mergeCells('D3:E3')
                                ->mergeCells('F3:G3')
                                ->mergeCells('H3:I3')
                                ->mergeCells('J3:K3')
                                ->mergeCells('L3:M3') 
                                ->mergeCells('N3:O3');                           
  }else{
  $godown_id = $_GET['godown_id'];
$org_id = $_GET['org_id'];
$from_dt = $_GET['from_dt'];
$date1 = date("Y-m-d", strtotime($from_dt));
$to_date = date('Y-m-d');
$date2 = date("Y-m-d", strtotime($to_date));
  if($org_id!=""){
  $result1 = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status = '1' AND id='$org_id'");
  $fetch1=mysqli_fetch_object($result1);
  }
  if($godown_id!=""){
  $result9 = mysqli_query($con,"SELECT * FROM prj_inventory WHERE id='$godown_id'");
  $fetch9=mysqli_fetch_object($result9);
  
  }

  if(isset($_GET['godown_id']) && $from_dt!="" && $_GET['godown_id']!="" && $org_id!="")
  {

  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Godown Name: ($fetch9->inventory_name) Organisation Name: ($fetch1->organisation) From Date : ($date1) To Date : ($date2)");

  }
  else if(isset($_GET['godown_id']) && $from_dt!="" && $_GET['godown_id']!="" && $org_id==""){

    $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Godown Name: ($fetch9->inventory_name) Organisation Name: ($fetch1->organisation) From Date : ($date1) To Date : ($date2))");

  }
  else if($from_dt=="" && $_GET['godown_id']!=""){

    $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Godown Name: ($fetch9->inventory_name)");

  }
    $objPHPExcel->getActiveSheet()->setCellValue('A3', 'No data to show'); 
  }

}


if(isset($_GET['pct_id']) && isset($_GET['godown_id']) && (!isset($_GET['to_dt'])) && (!isset($_GET['bms_id']))){
$filename="prj_gdwn_report1".date("Y-m-d").".xlsx";
$file = fopen($filename,"w");
$sqlquery="";

            $gdwn_id = $_GET['godown_id'];
            $org_id=$_GET['org_id'];
            $pct_id = $_GET['pct_id'];
            $from_dt = $_GET['from_dt'];
            $date1 = date("Y-m-d", strtotime($from_dt));
            $to_date = date('Y-m-d');
            $date2 = date("Y-m-d", strtotime($to_date));
        
    $sql1 = "SELECT DISTINCT z.`material_name`, z.`uom`, z.`id`,y.`qty` FROM `prj_material_info` y, `prj_material` z, `prj_order` a WHERE a.`project_name` = '$pct_id' AND a.`id` = y.`project_id` AND y.`material_name` = z.`id` ORDER BY z.`material_name` ASC ";
    $ftqry=mysqli_query($con,$sql1);
    $count=mysqli_num_rows($ftqry);
    if($count>0){
    $row=5;
    $i = 1;
    while ($fetch= mysqli_fetch_object($ftqry)) {

                $isuqry = mysqli_query($con,"SELECT * FROM `prj_godown_stock_dtwise` x WHERE x.`godown_id` = '$gdwn_id' AND x.`org_id` = '$org_id' AND x.`material_id` = '$fetch->id' AND x.`date` < '$from_dt' ORDER BY id DESC LIMIT 1 ");
                if(mysqli_num_rows($isuqry)>0)
                {
                $isufth = mysqli_fetch_object($isuqry);
                if(isset($isufth->closing_stock)){ $closing_stock = $isufth->closing_stock; }
                else{$closing_stock = '0';}
                  }
                  else{
                    $closing_stock = '0';
                    
                  }

                $dspq = mysqli_query($con,"SELECT x.`smdq`,y.`rcvdq` FROM (SELECT SUM(y.`mrn_qty_recv`) as smdq FROM `prj_mrn` x, `prj_mrn_material_received` y WHERE x.`godwn_id` = '$gdwn_id' AND x.`unique_id` = y.`unique_id` AND y.`mrn_matid` = '$fetch->id') as x, (SELECT SUM(y.`received_qty`) as rcvdq FROM `prj_mtrl_mrn` x, `prj_mtrl_mrn_dtl` y WHERE x.`godown_id` = '$gdwn_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id') as y ");
                //echo "SELECT x.`smdq`,y.`rcvdq` FROM (SELECT SUM(`mrn_qty_recv`) as smdq FROM `prj_mrn_material_received` WHERE mrn_matid = '$fetch->id') as x, (SELECT SUM(`received_qty`) as rcvdq FROM `prj_mtrl_mrn_dtl` WHERE mat_id = '$fetch->id') as y";
                $ftsq = mysqli_fetch_object($dspq);

                $dsp1 = mysqli_query($con,"SELECT SUM(y.`quantity`) as qnt FROM `prj_material_inventory` x, `prj_mtrl_inv_dtls` y WHERE x.`material_name` = '$fetch->id' AND x.`unique_id` = y.`unique_id` AND y.`inventory_name` = $gdwn_id ");
                //echo "SELECT SUM(y.`quantity`) as qnt FROM `prj_material_inventory` x, `prj_mtrl_inv_dtls` y WHERE x.`material_name` = '$fetch->id' AND x.`unique_id` = y.`unique_id` AND y.`inventory_name` = $godown_id";
                $fts1 = mysqli_fetch_object($dsp1);

                $ttlrcv = $ftsq->smdq+$ftsq->rcvdq+$fts1->qnt;

                $isuqry = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as isuq FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y WHERE x.`prj_id` = '$pct_id' AND x.`unique_id` = y.`unique_id` AND y.`matid` = '$fetch->id' and x.godown='$gdwn_id' ");
                $isufth = mysqli_fetch_object($isuqry);
                if(isset($isufth->isuq)){ $isu = $isufth->isuq; }
                else{$isu = '0';}

                /*$isuqry1 = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as issue FROM `prj_material_trnsfr` x, `prj_mtrl_trns_dtls` y WHERE x.`prjct_id` = '$pct_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' ");*/
                $isuqry1 = mysqli_query($con,"SELECT SUM(y.`rtrn_qty`) as issue FROM `prj_mtrl_rtrn_splr` x, `prj_suplr_rtrn_dtls` y WHERE  x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' and x.gdwn_id='$gdwn_id' ");

                $isufth1 = mysqli_fetch_object($isuqry1); 
                if(isset($isufth1->issue)){ $isu1 = $isufth1->issue; }
                else{$isu1 = '0';} 

                $ttlisu = $isu+$isu1;

                $allft = $ttlrcv - $ttlisu;

                $unt_qt = $fetch->qty;

                $r_qty = round($allft/$unt_qt,2);
                
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetch->material_name)
                                    ->setCellValue('C'.$row,$fetch->uom)
                                    ->setCellValue('D'.$row,$closing_stock)
                                    ->setCellValue('E'.$row," ")
                                    ->setCellValue('F'.$row,$ttlrcv)
                                    ->setCellValue('G'.$row," ")
                                    ->setCellValue('H'.$row,$ttlisu)
                                    ->setCellValue('I'.$row," ")
                                    ->setCellValue('J'.$row," ")
                                    ->setCellValue('K'.$row," ")
                                    ->setCellValue('L'.$row," ")
                                    ->setCellValue('M'.$row," ")
                                    ->setCellValue('N'.$row,$allft)
                                    ->setCellValue('O'.$row,$r_qty);
      $i++;
      $row++;
    }

    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(50);

    $objPHPExcel->getActiveSheet()->setCellValue('D3', 'OPENING BALANCE')
                                  ->setCellValue('F3', 'RECEIVED AT STORE')
                                  ->setCellValue('H3', 'TOTAL ISSUED QTY')
                                  ->setCellValue('J3', 'THEFT')
                                  ->setCellValue('L3', 'DAMAGE')
                                  ->setCellValue('N3', 'BALANCE')
                                  ->setCellValue('A4', 'Sl. No.')
                                  ->setCellValue('B4', 'MATERIALS')
                                  ->setCellValue('C4', 'UOM')
                                  ->setCellValue('D4', 'Qty')
                                  ->setCellValue('E4', 'Unit')
                                  ->setCellValue('F4', 'Qty')
                                  ->setCellValue('G4', 'Unit')
                                  ->setCellValue('H4', 'Qty')
                                  ->setCellValue('I4', 'Unit')
                                  ->setCellValue('J4', 'Qty')
                                  ->setCellValue('K4', 'Unit')
                                  ->setCellValue('L4', 'Qty')
                                  ->setCellValue('M4', 'Unit')
                                  ->setCellValue('N4', 'Qty')
                                  ->setCellValue('O4', 'Unit');

  

$godown_id = $_GET['godown_id'];
$org_id=$_GET['org_id'];
$pct_id = $_GET['pct_id'];
$from_dt = $_GET['from_dt'];
$date1 = date("Y-m-d", strtotime($from_dt));
$to_date = date('Y-m-d');
$date2 = date("Y-m-d", strtotime($to_date));

if($org_id!=""){
  $result1 = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status = '1' AND id='$org_id'");
  $fetch1=mysqli_fetch_object($result1);
  }
  if($godown_id!=""){
  $result9 = mysqli_query($con,"SELECT * FROM prj_inventory WHERE id='$godown_id'");
  $fetch9=mysqli_fetch_object($result9);
  
  }
  if($pct_id!=""){
  $sqlqwerty1 = mysqli_query($con,"SELECT * FROM prj_project WHERE id='$pct_id'");
  $fetchqwerty1=mysqli_fetch_object($sqlqwerty1);
  
  }

  

  if($_GET['godown_id']!="" && $from_dt!="" && $_GET['pct_id']!="")
  {

  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Godown Name: ($fetch9->inventory_name) Organisation Name: ($fetch1->organisation) Project Name: ($fetchqwerty1->pname) From Date : ($date1) To Date : ($date2)");

  }
  else if($_GET['godown_id']!="" && $from_dt!="" && $_GET['pct_id']==""){

    $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Godown Name: ($fetch9->inventory_name) Organisation Name: ($fetch1->organisation) From Date : ($date1) To Date : ($date2)");

  }
  else if($_GET['godown_id']!="" && $from_dt=="" && $_GET['pct_id']==""){

    $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Godown Name: ($fetch9->inventory_name) Organisation Name: ($fetch1->organisation)");

  }

  else if($_GET['godown_id']=="" && $from_dt!="" && $_GET['pct_id']==""){

    $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data From Date : ($date1) To Date : ($date2)");

  }

    $objPHPExcel->getActiveSheet()->mergeCells('A2:Q2')
                                ->mergeCells('D3:E3')
                                ->mergeCells('F3:G3')
                                ->mergeCells('H3:I3')
                                ->mergeCells('J3:K3')
                                ->mergeCells('L3:M3') 
                                ->mergeCells('N3:O3');                           
  }else{
    $godown_id = $_GET['godown_id'];
$org_id=$_GET['org_id'];
$pct_id = $_GET['pct_id'];
$from_dt = $_GET['from_dt'];
$date1 = date("Y-m-d", strtotime($from_dt));
$to_date = date('Y-m-d');
$date2 = date("Y-m-d", strtotime($to_date));

if($org_id!=""){
  $result1 = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status = '1' AND id='$org_id'");
  $fetch1=mysqli_fetch_object($result1);
  }
  if($godown_id!=""){
  $result9 = mysqli_query($con,"SELECT * FROM prj_inventory WHERE id='$godown_id'");
  $fetch9=mysqli_fetch_object($result9);
  
  }
  if($pct_id!=""){
  $sqlqwerty1 = mysqli_query($con,"SELECT * FROM prj_project WHERE id='$pct_id'");
  $fetchqwerty1=mysqli_fetch_object($sqlqwerty1);
  
  }

    if($_GET['godown_id']!="" && $from_dt!="" && $_GET['pct_id']!="")
    {

    $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Godown Name: ($fetch9->inventory_name) Organisation Name: ($fetch1->organisation) Project Name: ($fetchqwerty1->pname) From Date : ($date1) To Date : ($date2)");

    }
    else if($_GET['godown_id']!="" && $from_dt!="" && $_GET['pct_id']==""){

      $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Godown Name: ($fetch9->inventory_name) Organisation Name: ($fetch1->organisation) From Date : ($date1) To Date : ($date2)");

    }
    else if($_GET['godown_id']!="" && $from_dt=="" && $_GET['pct_id']!=""){

    $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Godown Name: ($fetch9->inventory_name) Organisation Name: ($fetch1->organisation) Project Name: ($fetchqwerty1->pname)");

    }

    else if($_GET['godown_id']=="" && $from_dt!="" && $_GET['pct_id']==""){

      $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data From Date : ($date1) To Date : ($date2)");

    }
    $objPHPExcel->getActiveSheet()->setCellValue('A3', 'No data to show'); 
  }

}

if(isset($_GET['pct_id']) && isset($_GET['godown_id']) && isset($_GET['bms_id']) && (!isset($_GET['to_dt']))){
$filename="prj_gdwn_report2".date("Y-m-d").".xlsx";
$file = fopen($filename,"w");
    
    $gdwn_id = $_GET['godown_id'];
    $prj_id = $_GET['pct_id'];
    $org_id = $_GET['org_id'];
    //$spj_id = $_POST['spct_id'];
    $bms_id = $_GET['bms_id'];
    $from_dt = $_GET['from_dt'];
    $date1 = date("Y-m-d", strtotime($from_dt));
    $to_date = date('Y-m-d');
    $date2 = date("Y-m-d", strtotime($to_date));

    $sql1="SELECT DISTINCT z.`material_name`, z.`uom`, z.`id`,y.`qty` FROM `prj_material_info` y, `prj_material` z, `prj_order` a, `prj_order_details` b WHERE a.`project_name` = '$prj_id' AND a.`id` = y.`project_id` AND y.`material_name` = z.`id` AND y.`sub_work` = '$bms_id' ORDER BY z.`material_name` ASC ";
    $ftqry=mysqli_query($con,$sql1);
    $count=mysqli_num_rows($ftqry);
    if($count>0){
    $row=5;
    $i = 1;
        while($fetch= mysqli_fetch_object($ftqry)){
            $isuqry = mysqli_query($con,"SELECT * FROM `prj_godown_stock_dtwise` x WHERE x.`godown_id` = '$gdwn_id' AND x.`org_id` = '$org_id' AND x.`material_id` = '$fetch->id' AND x.`date` < '$from_dt' ORDER BY id DESC LIMIT 1 ");

                if(mysqli_num_rows($isuqry)>0)
                {
                $isufth = mysqli_fetch_object($isuqry);
                if(isset($isufth->closing_stock)){ $closing_stock = $isufth->closing_stock; }
                else{$closing_stock = '0';}
                }
                else{
                $closing_stock = '0';
                }

                $dspq = mysqli_query($con,"SELECT x.`smdq`,y.`rcvdq` FROM (SELECT SUM(y.`mrn_qty_recv`) as smdq FROM `prj_mrn` x, `prj_mrn_material_received` y WHERE x.`godwn_id` = '$gdwn_id' AND x.`unique_id` = y.`unique_id` AND y.`mrn_matid` = '$fetch->id') as x, (SELECT SUM(y.`received_qty`) as rcvdq FROM `prj_mtrl_mrn` x, `prj_mtrl_mrn_dtl` y WHERE x.`godown_id` = '$gdwn_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id') as y ");
                $ftsq = mysqli_fetch_object($dspq);

                $dsp1 = mysqli_query($con,"SELECT SUM(y.`quantity`) as qnt FROM `prj_material_inventory` x, `prj_mtrl_inv_dtls` y WHERE x.`material_name` = '$fetch->id' AND x.`unique_id` = y.`unique_id` AND y.`inventory_name` = $gdwn_id ");

                $fts1 = mysqli_fetch_object($dsp1);

                $ttlrcv = $ftsq->smdq+$ftsq->rcvdq+$fts1->qnt;

                $isuqry = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as isuq FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y WHERE x.`prj_id` = '$prj_id' AND x.`unique_id` = y.`unique_id` AND y.`matid` = '$fetch->id' ");
                $isufth = mysqli_fetch_object($isuqry);
                if(isset($isufth->isuq)){ 
                    $isu = $isufth->isuq; 
                }else{
                    $isu = '0';
                }

                $isuqry1 = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as issue FROM `prj_material_trnsfr` x, `prj_mtrl_trns_dtls` y WHERE x.`prjct_id` = '$prj_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' ");
                $isufth1 = mysqli_fetch_object($isuqry1);
                if(isset($isufth1->issue)){ $isu1 = $isufth1->issue; }
                else{$isu1 = '0';} 
                $ttlisu = $isu+$isu1;

                $allft = $ttlrcv - $ttlisu;

                $unt_qt = $fetch->qty;
                $r_qty=round($allft/$unt_qt,2);

                $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetch->material_name)
                                    ->setCellValue('C'.$row,$fetch->uom)
                                    ->setCellValue('D'.$row,$closing_stock)
                                    ->setCellValue('E'.$row," ")
                                    ->setCellValue('F'.$row,$ttlrcv)
                                    ->setCellValue('G'.$row," ")
                                    ->setCellValue('H'.$row,$ttlisu)
                                    ->setCellValue('I'.$row," ")
                                    ->setCellValue('J'.$row," ")
                                    ->setCellValue('K'.$row," ")
                                    ->setCellValue('L'.$row," ")
                                    ->setCellValue('M'.$row," ")
                                    ->setCellValue('N'.$row,$allft)
                                    ->setCellValue('O'.$row,$r_qty);
        $i++;
        $row++;
        }
    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(50);

    $objPHPExcel->getActiveSheet()->setCellValue('D3', 'OPENING BALANCE')
                                  ->setCellValue('F3', 'RECEIVED AT STORE')
                                  ->setCellValue('H3', 'TOTAL ISSUED QTY')
                                  ->setCellValue('J3', 'THEFT')
                                  ->setCellValue('L3', 'DAMAGE')
                                  ->setCellValue('N3', 'BALANCE')
                                  ->setCellValue('A4', 'Sl. No.')
                                  ->setCellValue('B4', 'MATERIALS')
                                  ->setCellValue('C4', 'UOM')
                                  ->setCellValue('D4', 'Qty')
                                  ->setCellValue('E4', 'Unit')
                                  ->setCellValue('F4', 'Qty')
                                  ->setCellValue('G4', 'Unit')
                                  ->setCellValue('H4', 'Qty')
                                  ->setCellValue('I4', 'Unit')
                                  ->setCellValue('J4', 'Qty')
                                  ->setCellValue('K4', 'Unit')
                                  ->setCellValue('L4', 'Qty')
                                  ->setCellValue('M4', 'Unit')
                                  ->setCellValue('N4', 'Qty')
                                  ->setCellValue('O4', 'Unit');

  

$gdwn_id = $_GET['godown_id'];
$prj_id = $_GET['pct_id'];
$org_id = $_GET['org_id'];
$bms_id = $_GET['bms_id'];
$from_dt = $_GET['from_dt'];
$date1 = date("Y-m-d", strtotime($from_dt));
$to_date = date('Y-m-d');
$date2 = date("Y-m-d", strtotime($to_date));

if($org_id!=""){
$result1 = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status = '1' AND id='$org_id'");
$fetch1=mysqli_fetch_object($result1);
}
if($gdwn_id!=""){
$result9 = mysqli_query($con,"SELECT * FROM prj_inventory WHERE id='$gdwn_id'");
$fetch9=mysqli_fetch_object($result9);

}
$sqlqwerty1 = mysqli_query($con,"SELECT * FROM prj_project WHERE id='$prj_id'");
$fetchqwerty1=mysqli_fetch_object($sqlqwerty1);

$sqlqwerty3 = mysqli_query($con,"SELECT * FROM prj_sub_bms WHERE id='$bms_id'");
$fetchqwerty3=mysqli_fetch_object($sqlqwerty3);

if(isset($_GET['godown_id']) && $prj_id!="" && $bms_id!="" && $from_dt!="")
{

$objPHPExcel->getActiveSheet()->setCellValue('A1', "Displaying Data Of Godown Name: ($fetch9->inventory_name) Organisation Name: ($fetch1->organisation)");
$objPHPExcel->getActiveSheet()->setCellValue('A2', "Project Name:($fetchqwerty1->pname) BMS Name:($fetchqwerty3->sub_bms) From Date:($date1) To Date:($date2)");

}
else if($_GET['godown_id']!="" && $from_dt!="" && $prj_id!="" && $bms_id==""){

  $objPHPExcel->getActiveSheet()->setCellValue('A1', "Displaying Data Of Godown Name: ($fetch9->inventory_name) Organisation Name: ($fetch1->organisation)");
  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Project Name:($fetchqwerty1->pname)  BMS Name:($fetchqwerty3->sub_bms)");

}
else if($_GET['godown_id']!="" && $from_dt=="" && $prj_id!="" && $bms_id!=""){

  $objPHPExcel->getActiveSheet()->setCellValue('A1', "Displaying Data Of Godown Name: ($fetch9->inventory_name) Organisation Name: ($fetch1->organisation)");
  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Project Name:($fetchqwerty1->pname) From Date:($date1) To Date:($date2)");

}

else if($_GET['godown_id']!="" && $from_dt!="" && $prj_id=="" && $bms_id==""){

  $objPHPExcel->getActiveSheet()->setCellValue('A1', "Displaying Data Of Godown Name: ($fetch9->inventory_name) Organisation Name: ($fetch1->organisation)");
  $objPHPExcel->getActiveSheet()->setCellValue('A2', "From Date:($date1) To Date:($date2)");

}

$objPHPExcel->getActiveSheet()->mergeCells('A1:j1')->mergeCells('A2:j2')
                            ->mergeCells('D3:E3')
                            ->mergeCells('F3:G3')
                            ->mergeCells('H3:I3')
                            ->mergeCells('J3:K3')
                            ->mergeCells('L3:M3') 
                            ->mergeCells('N3:O3');
}else{
  $gdwn_id = $_GET['godown_id'];
$prj_id = $_GET['pct_id'];
$org_id = $_GET['org_id'];
$bms_id = $_GET['bms_id'];
$from_dt = $_GET['from_dt'];
$date1 = date("Y-m-d", strtotime($from_dt));
$to_date = date('Y-m-d');
$date2 = date("Y-m-d", strtotime($to_date));

if($org_id!=""){
$result1 = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status = '1' AND id='$org_id'");
$fetch1=mysqli_fetch_object($result1);
}
if($gdwn_id!=""){
$result9 = mysqli_query($con,"SELECT * FROM prj_inventory WHERE id='$gdwn_id'");
$fetch9=mysqli_fetch_object($result9);

}
$sqlqwerty1 = mysqli_query($con,"SELECT * FROM prj_project WHERE id='$prj_id'");
$fetchqwerty1=mysqli_fetch_object($sqlqwerty1);

$sqlqwerty3 = mysqli_query($con,"SELECT * FROM prj_sub_bms WHERE id='$bms_id'");
$fetchqwerty3=mysqli_fetch_object($sqlqwerty3);

   if(isset($_GET['godown_id']) && $prj_id!="" && $bms_id!="" && $from_dt!="")
    {

    $objPHPExcel->getActiveSheet()->setCellValue('A1', "Displaying Data Of Godown Name: ($fetch9->inventory_name) Organisation Name: ($fetch1->organisation)");
    $objPHPExcel->getActiveSheet()->setCellValue('A2', "Project Name:($fetchqwerty1->pname) BMS Name:($fetchqwerty3->sub_bms) From Date:($date1) To Date:($date2)");

    }
    else if($_GET['godown_id']!="" && $from_dt!="" && $prj_id!="" && $bms_id==""){

      $objPHPExcel->getActiveSheet()->setCellValue('A1', "Displaying Data Of Godown Name: ($fetch9->inventory_name) Organisation Name: ($fetch1->organisation)");
      $objPHPExcel->getActiveSheet()->setCellValue('A2', "Project Name:($fetchqwerty1->pname) From Date:($date1) To Date:($date2)");

    }

    else if($_GET['godown_id']!="" && $from_dt!="" && $prj_id=="" && $bms_id==""){

      $objPHPExcel->getActiveSheet()->setCellValue('A1', "Displaying Data Of Godown Name: ($fetch9->inventory_name) Organisation Name: ($fetch1->organisation)");
      $objPHPExcel->getActiveSheet()->setCellValue('A2', "From Date:($date1) To Date:($date2)");

    }
    $objPHPExcel->getActiveSheet()->setCellValue('A3', 'No data to show'); 
}

}

  header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheets.sheet");
  header("Content-Disposition: attachment; filename=".$filename);
  header('Cache-control: max-age=0');
   
  
  $file = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel2007');
  $file->save('PHP://output');
exit();
?>

