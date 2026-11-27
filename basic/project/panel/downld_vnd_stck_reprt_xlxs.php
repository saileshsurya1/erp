<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once('../PHPExcel/Classes/PHPExcel.php'); ?>
<?php
$objPHPExcel= new PHPExcel();
if(isset($_GET['type']) && $_GET['type']=="2"){
$filename="prj_vnd_stck_report".date("Y-m-d").".xlsx";
$file = fopen($filename,"w");
$sqlquery="";

            $vndr_id = $_GET['vndr_id'];
      $orgntn = $_GET['orgntn'];
      $frm_dt = $_GET['frm_dt'];
      //$to_dt = $_GET['to_dt'];
      $date1 = date("Y-m-d", strtotime($frm_dt));
      $to_date = date('Y-m-d');
      $date2 = date("Y-m-d", strtotime($to_date));
            $enteredid=$_SESSION['ERP_SESS_ID'];
        
    $sql1 = "SELECT z.`material_name`, z.`uom`, z.`id` FROM `prj_vendor_assign` x, `prj_material_info` y, `prj_material` z,prj_order o WHERE x.`vendor_id` = '$vndr_id' AND x.`project_id` = y.`project_id` AND y.`material_name` = z.`id` AND o.`id`=x.`project_id` AND o.`orgn_name`='$orgntn' GROUP BY z.`material_name` ";
    $ftqry=mysqli_query($con,$sql1);
    $count=mysqli_num_rows($ftqry);
    if($count>0){
    $row=5;
    $i = 1;
    while ($fetch= mysqli_fetch_object($ftqry)) {

                
                
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetch->material_name)
                                    ->setCellValue('C'.$row,$fetch->uom)
                                    ->setCellValue('D'.$row,$opbal)
                                    ->setCellValue('E'.$row," ")
                                    ->setCellValue('F'.$row,$ttlisu)
                                    ->setCellValue('G'.$row," ")
                                    ->setCellValue('H'.$row,$used1)
                                    ->setCellValue('I'.$row," ")
                                    ->setCellValue('J'.$row,$thft1)
                                    ->setCellValue('K'.$row," ")
                                    ->setCellValue('L'.$row,$dmg1)
                                    ->setCellValue('M'.$row," ")
                                    ->setCellValue('N'.$row,$r_qty)
                                    ->setCellValue('O'.$row," ");
      $i++;
      $row++;
    }

    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(50);

    $objPHPExcel->getActiveSheet()->setCellValue('D3', 'OPENING BALANCE')
                                  ->setCellValue('F3', 'TOTAL ISSUED')
                                  ->setCellValue('H3', 'TOTAL CONSUMED')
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

  

  $vndr_id = $_GET['vndr_id'];
  $orgntn = $_GET['orgntn'];
  $frm_dt = $_GET['frm_dt'];
  //$to_dt = $_GET['to_dt'];
  $date1 = date("Y-m-d", strtotime($frm_dt));
  $to_date = date('Y-m-d');
  $date2 = date("Y-m-d", strtotime($to_date));
  if($orgntn!=""){
  $result9 = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status = '1' AND id='$orgntn'");
  $fetch9=mysqli_fetch_object($result9);
  $organisation=$fetch9->organisation;
  }
  if($vndr_id!=""){
  $sqlqwerty = mysqli_query($con,"SELECT * FROM prj_vendor WHERE status = '1' AND id='$vndr_id'");
  $fetchqwerty=mysqli_fetch_object($sqlqwerty);
    }

  if(isset($_GET['vndr_id'])&&isset($_GET['orgntn'])&&$_GET['orgntn']!=""&&$_GET['frm_dt']!="")
  {

  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Organisation Name: ($fetch9->organisation) Vendor Name: ($fetchqwerty->vendor_name ) From Date:($date1) To Date:($date2)");

  }
  else if(isset($_GET['vndr_id'])&&isset($_GET['orgntn'])&&$_GET['orgntn']!=""&&$_GET['frm_dt']=="")
  {

  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Organisation Name: ($fetch9->organisation) Vendor Name: ($fetchqwerty->vendor_name )");

  }
  else if(isset($_GET['frm_dt']) && $_GET['vndr_id']=="") 
  {
  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of From Date:($date1) To Date:($date2)");
  }

    $objPHPExcel->getActiveSheet()->mergeCells('A2:Q2')
                                ->mergeCells('D3:E3')
                                ->mergeCells('F3:G3')
                                ->mergeCells('H3:I3')
                                ->mergeCells('J3:K3')
                                ->mergeCells('L3:M3') 
                                ->mergeCells('N3:O3');                           
  }else{
    $vndr_id = $_GET['vndr_id'];
  $orgntn = $_GET['orgntn'];
  $frm_dt = $_GET['frm_dt'];
  //$to_dt = $_GET['to_dt'];
  $date1 = date("Y-m-d", strtotime($frm_dt));
  $to_date = date('Y-m-d');
  $date2 = date("Y-m-d", strtotime($to_date));

  if($orgntn!=""){
  $result9 = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status = '1' AND id='$orgntn'");
  $fetch9=mysqli_fetch_object($result9);
  $organisation=$fetch9->organisation;
  }
  if($vndr_id!=""){
  $sqlqwerty = mysqli_query($con,"SELECT * FROM prj_vendor WHERE status = '1' AND id='$vndr_id'");
  $fetchqwerty=mysqli_fetch_object($sqlqwerty);
    }

  if(isset($_GET['vndr_id'])&&isset($_GET['orgntn'])&&$_GET['orgntn']!=""&&$_GET['frm_dt']!="")
  {

  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Organisation Name: ($fetch9->organisation) Vendor Name: ($fetchqwerty->vendor_name ) From Date:($date1) To Date:($date2)");

  }
  else if(isset($_GET['vndr_id'])&&isset($_GET['orgntn'])&&$_GET['orgntn']!=""&&$_GET['frm_dt']=="")
  {

  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Organisation Name: ($fetch9->organisation) Vendor Name: ($fetchqwerty->vendor_name )");

  }
  else if(isset($_GET['frm_dt']) && $_GET['vndr_id']=="") 
  {
  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of From Date:($date1) To Date:($date2)");
  }
  $objPHPExcel->getActiveSheet()->setCellValue('A3', 'No data to show'); 
  }

}

if(isset($_GET['type']) && $_GET['type']=="3"){
$filename="prj_vnd_stck_report3".date("Y-m-d").".xlsx";
$file = fopen($filename,"w");
$sqlquery="";

      $vndr_id = $_GET['vndr_id'];
      $orgntn = $_GET['orgntn'];
      $prj_id = $_GET['pct_id'];
      $frm_dt = $_GET['frm_dt'];
      //$to_dt = $_GET['to_dt'];
      $date1 = date("Y-m-d", strtotime($frm_dt));
      $to_date = date('Y-m-d');
      $date2 = date("Y-m-d", strtotime($to_date));
            $enteredid=$_SESSION['ERP_SESS_ID'];
        
    $sql1 = "SELECT z.`material_name`, z.`uom`, z.`id` FROM `prj_vendor_assign` x, `prj_material_info` y, `prj_material` z, `prj_order` a WHERE x.`vendor_id` = '$vndr_id' AND x.`project_id` = a.`id` AND a.`project_name` = '$prj_id' AND x.`project_id` = y.`project_id` AND y.`material_name` = z.`id` GROUP BY z.`material_name` ";
    $ftqry=mysqli_query($con,$sql1);
    $count=mysqli_num_rows($ftqry);
    if($count>0){
    $row=5;
    $i = 1;
    while ($fetch= mysqli_fetch_object($ftqry)) {

                $query_chk="SELECT * FROM `prj_vendor_stock_dtwise` WHERE `vendor_id`='$vndr_id' AND `material_id`='$fetch->id'  and `org_id`='$orgntn' and status='1' and date<'$frm_dt' LIMIT 1 ";
                    $result_chk=mysqli_query($con , $query_chk);
                    if(mysqli_num_rows($result_chk) > 0) 
                    {
                    $row_chk=mysqli_fetch_object($result_chk);
                    $opbal=$row_chk->opening_stock;
                    }
                    else{
                    $opbal=0;
                    }

                $isuqry = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as isuq FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y WHERE x.`vndr_nm` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`matid` = '$fetch->id' ");
                        $isufth = mysqli_fetch_object($isuqry);
                        if(isset($isufth->isuq)){ $isu = $isufth->isuq; }
                        else{$isu = '0';}

                        $isuqry1 = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as issue FROM `prj_material_trnsfr` x, `prj_mtrl_trns_dtls` y WHERE x.`rcv_vndr_id` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' ");
                        $isufth1 = mysqli_fetch_object($isuqry1);
                        if(isset($isufth1->issue)){ $isu1 = $isufth1->issue; }
                        else{$isu1 = '0';}

                        $isuqry12 = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as issue FROM `prj_material_trnsfr` x, `prj_mtrl_trns_dtls` y WHERE x.`vndr_id` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' ");
                        $isufth12 = mysqli_fetch_object($isuqry12);
                        if(isset($isufth12->issue)){ $isu12 = $isufth12->issue; }
                        else{$isu12 = '0';} 

                        $ttlisu = ($isu+$isu1)-$isu12;

                $usedqry = mysqli_query($con,"SELECT SUM(y.`used_quantity`) as usq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' ");
                        $usedfth = mysqli_fetch_object($usedqry);
                        if(isset($usedfth->usq)){ $used1 = $usedfth->usq;}
                        else{$used1 = '0';}

                $thftqry = mysqli_query($con,"SELECT SUM(y.`theft_qty`) as thq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' ");
                        $thftfth = mysqli_fetch_object($thftqry);
                        if(isset($thftfth->thq)){ $thft1 = $thftfth->thq;}
                        else{$thft1 = '0';} 

                $dmgqry = mysqli_query($con,"SELECT SUM(y.`quantity_dmg`) as dmgq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' ");
                        $dmgfth = mysqli_fetch_object($dmgqry);
                        if(isset($dmgfth->dmgq)){ $dmg1 = $dmgfth->dmgq;}
                        else{$dmg1 = '0';}  

                $r_qty=($opbal+$ttlisu) - ($used1+$thft1+$dmg1);
                
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetch->material_name)
                                    ->setCellValue('C'.$row,$fetch->uom)
                                    ->setCellValue('D'.$row,$opbal)
                                    ->setCellValue('E'.$row," ")
                                    ->setCellValue('F'.$row,$ttlisu)
                                    ->setCellValue('G'.$row," ")
                                    ->setCellValue('H'.$row,$used1)
                                    ->setCellValue('I'.$row," ")
                                    ->setCellValue('J'.$row,$thft1)
                                    ->setCellValue('K'.$row," ")
                                    ->setCellValue('L'.$row,$dmg1)
                                    ->setCellValue('M'.$row," ")
                                    ->setCellValue('N'.$row,$r_qty)
                                    ->setCellValue('O'.$row," ");
      $i++;
      $row++;
    }

    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(50);

    $objPHPExcel->getActiveSheet()->setCellValue('D3', 'OPENING BALANCE')
                                  ->setCellValue('F3', 'TOTAL ISSUED')
                                  ->setCellValue('H3', 'TOTAL CONSUMED')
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

  

  $vndr_id = $_GET['vndr_id'];
  $orgntn = $_GET['orgntn'];
  $prj_id = $_GET['pct_id'];
  $frm_dt = $_GET['frm_dt'];
  //$to_dt = $_GET['to_dt'];
  $date1 = date("Y-m-d", strtotime($frm_dt));
  $to_date = date('Y-m-d');
  $date2 = date("Y-m-d", strtotime($to_date));
  if($orgntn!=""){
  $result9 = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status = '1' AND id='$orgntn'");
  $fetch9=mysqli_fetch_object($result9);
  $organisation=$fetch9->organisation;
  }
  $sqlqwerty = mysqli_query($con,"SELECT * FROM prj_vendor WHERE status = '1' AND id='$vndr_id'");
  $fetchqwerty=mysqli_fetch_object($sqlqwerty);

  $sqlqwerty1 = mysqli_query($con,"SELECT * FROM prj_project WHERE id='$prj_id'");
  $fetchqwerty1=mysqli_fetch_object($sqlqwerty1);

  if(isset($_GET['vndr_id'])&&isset($_GET['orgntn'])&&$_GET['orgntn']!="" && $_GET['pct_id']!="" &&$_GET['frm_dt']!="")
  {

  $objPHPExcel->getActiveSheet()->setCellValue('A1', "Displaying Data Of Organisation Name: ($fetch9->organisation) Vendor Name: ($fetchqwerty->vendor_name )");

  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Project Name:($fetchqwerty1->pname) From Date:($date1) To Date:($date2)");

  }
  else if(isset($_GET['vndr_id'])&&isset($_GET['orgntn'])&&$_GET['orgntn']!="" && $_GET['pct_id']!="" &&$_GET['frm_dt']=="")
  {

  $objPHPExcel->getActiveSheet()->setCellValue('A1', "Displaying Data Of Organisation Name: ($fetch9->organisation) Vendor Name: ($fetchqwerty->vendor_name )");

  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Project Name:($fetchqwerty1->pname)");

  }
  else if(isset($_GET['frm_dt']) && $_GET['vndr_id']=="") 
  {
  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of From Date:($date1) To Date:($date2)");
  }

    $objPHPExcel->getActiveSheet()->mergeCells('A1:Q1')->mergeCells('A2:Q2')
                                ->mergeCells('D3:E3')
                                ->mergeCells('F3:G3')
                                ->mergeCells('H3:I3')
                                ->mergeCells('J3:K3')
                                ->mergeCells('L3:M3') 
                                ->mergeCells('N3:O3');                           
  }else{
    $vndr_id = $_GET['vndr_id'];
  $orgntn = $_GET['orgntn'];
  $prj_id = $_GET['pct_id'];
  $frm_dt = $_GET['frm_dt'];
  //$to_dt = $_GET['to_dt'];
  $date1 = date("Y-m-d", strtotime($frm_dt));
  $to_date = date('Y-m-d');
  $date2 = date("Y-m-d", strtotime($to_date));

  if($orgntn!=""){
  $result9 = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status = '1' AND id='$orgntn'");
  $fetch9=mysqli_fetch_object($result9);
  $organisation=$fetch9->organisation;
  }
  $sqlqwerty = mysqli_query($con,"SELECT * FROM prj_vendor WHERE status = '1' AND id='$vndr_id'");
  $fetchqwerty=mysqli_fetch_object($sqlqwerty);

  $sqlqwerty1 = mysqli_query($con,"SELECT * FROM prj_project WHERE id='$prj_id'");
  $fetchqwerty1=mysqli_fetch_object($sqlqwerty1);

  if(isset($_GET['vndr_id'])&&isset($_GET['orgntn'])&&$_GET['orgntn']!="" && $_GET['pct_id']!="" &&$_GET['frm_dt']!="")
  {

  $objPHPExcel->getActiveSheet()->setCellValue('A1', "Displaying Data Of Organisation Name: ($fetch9->organisation) Vendor Name: ($fetchqwerty->vendor_name )");

  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Project Name:($fetchqwerty1->pname) From Date:($date1) To Date:($date2)");

  }
  else if(isset($_GET['vndr_id'])&&isset($_GET['orgntn'])&&$_GET['orgntn']!="" && $_GET['pct_id']!="" &&$_GET['frm_dt']=="")
  {

  $objPHPExcel->getActiveSheet()->setCellValue('A1', "Displaying Data Of Organisation Name: ($fetch9->organisation) Vendor Name: ($fetchqwerty->vendor_name )");

  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Project Name:($fetchqwerty1->pname)");

  }
  else if(isset($_GET['frm_dt']) && $_GET['vndr_id']=="") 
  {
  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of From Date:($date1) To Date:($date2)");
  }
  $objPHPExcel->getActiveSheet()->setCellValue('A3', 'No data to show');  
  }

}

if(isset($_GET['type']) && $_GET['type']=="4"){
$filename="prj_vnd_stck_report4".date("Y-m-d").".xlsx";
$file = fopen($filename,"w");
$sqlquery="";

      $vndr_id = $_GET['vndr_id'];
      $orgntn = $_GET['orgntn'];
      $prj_id = $_GET['pct_id'];
      $spct_id = $_GET['spct_id'];
      $frm_dt = $_GET['frm_dt'];
      //$to_dt = $_GET['to_dt'];
      $date1 = date("Y-m-d", strtotime($frm_dt));
      $to_date = date('Y-m-d');
      $date2 = date("Y-m-d", strtotime($to_date));
            $enteredid=$_SESSION['ERP_SESS_ID'];
        
    $sql1 = "SELECT z.`material_name`, z.`uom`, z.`id` FROM `prj_vendor_assign` x, `prj_material_info` y, `prj_material` z, `prj_order` a WHERE x.`vendor_id` = '$vndr_id' AND x.`project_id` = a.`id` AND x.`spj_id` = '$spct_id' AND a.`project_name` = '$prj_id' AND x.`project_id` = y.`project_id` AND y.`material_name` = z.`id` GROUP BY z.`material_name` ";
    $ftqry=mysqli_query($con,$sql1);
    $count=mysqli_num_rows($ftqry);
    if($count>0){
    $row=5;
    $i = 1;
    while ($fetch= mysqli_fetch_object($ftqry)) {

                $query_chk="SELECT * FROM `prj_vendor_stock_dtwise` WHERE `vendor_id`='$vndr_id' AND `material_id`='$fetch->id'  and `org_id`='$orgntn' and status='1' and date<'$frm_dt' LIMIT 1 ";
                    $result_chk=mysqli_query($con , $query_chk);
                    if(mysqli_num_rows($result_chk) > 0) 
                    {
                    $row_chk=mysqli_fetch_object($result_chk);
                    $opbal=$row_chk->opening_stock;
                    }
                    else{
                    $opbal=0;
                    }

                $isuqry = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as isuq FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y WHERE x.`vndr_nm` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`matid` = '$fetch->id' ");
                        $isufth = mysqli_fetch_object($isuqry);
                        if(isset($isufth->isuq)){ $isu = $isufth->isuq; }
                        else{$isu = '0';}

                        $isuqry1 = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as issue FROM `prj_material_trnsfr` x, `prj_mtrl_trns_dtls` y WHERE x.`rcv_vndr_id` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' ");
                        $isufth1 = mysqli_fetch_object($isuqry1);
                        if(isset($isufth1->issue)){ $isu1 = $isufth1->issue; }
                        else{$isu1 = '0';}

                        $isuqry12 = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as issue FROM `prj_material_trnsfr` x, `prj_mtrl_trns_dtls` y WHERE x.`vndr_id` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' ");
                        $isufth12 = mysqli_fetch_object($isuqry12);
                        if(isset($isufth12->issue)){ $isu12 = $isufth12->issue; }
                        else{$isu12 = '0';} 

                        $ttlisu = ($isu+$isu1)-$isu12;

                $usedqry = mysqli_query($con,"SELECT SUM(y.`used_quantity`) as usq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' ");
                        $usedfth = mysqli_fetch_object($usedqry);
                        if(isset($usedfth->usq)){ $used1 = $usedfth->usq;}
                        else{$used1 = '0';}

                $thftqry = mysqli_query($con,"SELECT SUM(y.`theft_qty`) as thq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' ");
                        $thftfth = mysqli_fetch_object($thftqry);
                        if(isset($thftfth->thq)){ $thft1 = $thftfth->thq;}
                        else{$thft1 = '0';} 

                $dmgqry = mysqli_query($con,"SELECT SUM(y.`quantity_dmg`) as dmgq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' ");
                        $dmgfth = mysqli_fetch_object($dmgqry);
                        if(isset($dmgfth->dmgq)){ $dmg1 = $dmgfth->dmgq;}
                        else{$dmg1 = '0';}  

                $r_qty=($opbal+$ttlisu) - ($used1+$thft1+$dmg1);
                
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetch->material_name)
                                    ->setCellValue('C'.$row,$fetch->uom)
                                    ->setCellValue('D'.$row,$opbal)
                                    ->setCellValue('E'.$row," ")
                                    ->setCellValue('F'.$row,$ttlisu)
                                    ->setCellValue('G'.$row," ")
                                    ->setCellValue('H'.$row,$used1)
                                    ->setCellValue('I'.$row," ")
                                    ->setCellValue('J'.$row,$thft1)
                                    ->setCellValue('K'.$row," ")
                                    ->setCellValue('L'.$row,$dmg1)
                                    ->setCellValue('M'.$row," ")
                                    ->setCellValue('N'.$row,$r_qty)
                                    ->setCellValue('O'.$row," ");
      $i++;
      $row++;
    }

    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(50);

    $objPHPExcel->getActiveSheet()->setCellValue('D3', 'OPENING BALANCE')
                                  ->setCellValue('F3', 'TOTAL ISSUED')
                                  ->setCellValue('H3', 'TOTAL CONSUMED')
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

  

  $vndr_id = $_GET['vndr_id'];
  $orgntn = $_GET['orgntn'];
  $prj_id = $_GET['pct_id'];
  $spct_id = $_GET['spct_id'];
  $frm_dt = $_GET['frm_dt'];
  //$to_dt = $_GET['to_dt'];
  $date1 = date("Y-m-d", strtotime($frm_dt));
  $to_date = date('Y-m-d');
  $date2 = date("Y-m-d", strtotime($to_date));
  if($orgntn!=""){
  $result9 = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status = '1' AND id='$orgntn'");
  $fetch9=mysqli_fetch_object($result9);
  $organisation=$fetch9->organisation;
  }
  $sqlqwerty = mysqli_query($con,"SELECT * FROM prj_vendor WHERE status = '1' AND id='$vndr_id'");
  $fetchqwerty=mysqli_fetch_object($sqlqwerty);

  $sqlqwerty1 = mysqli_query($con,"SELECT * FROM prj_project WHERE id='$prj_id'");
  $fetchqwerty1=mysqli_fetch_object($sqlqwerty1);

  $sqlqwerty2 = mysqli_query($con,"SELECT * FROM prj_subproject WHERE id='$spct_id'");
  $fetchqwerty2=mysqli_fetch_object($sqlqwerty2);

  if(isset($_GET['vndr_id'])&&isset($_GET['orgntn'])&&$_GET['orgntn']!="" && $_GET['pct_id']!="" &&$_GET['frm_dt']!="")
  {

  $objPHPExcel->getActiveSheet()->setCellValue('A1', "Displaying Data Of Organisation Name: ($fetch9->organisation) Vendor Name: ($fetchqwerty->vendor_name )");

  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Project Name:($fetchqwerty1->pname) Sub Project Name:($fetchqwerty2->spname) From Date:($date1) To Date:($date2)");

  }
  else if(isset($_GET['vndr_id'])&&isset($_GET['orgntn'])&&$_GET['orgntn']!="" && $_GET['pct_id']!="" &&$_GET['frm_dt']=="")
  {

  $objPHPExcel->getActiveSheet()->setCellValue('A1', "Displaying Data Of Organisation Name: ($fetch9->organisation) Vendor Name: ($fetchqwerty->vendor_name )");

  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Project Name:($fetchqwerty1->pname) Sub Project Name:($fetchqwerty2->spname)");

  }
  else if(isset($_GET['frm_dt']) && $_GET['vndr_id']=="") 
  {
  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of From Date:($date1) To Date:($date2)");
  }

    $objPHPExcel->getActiveSheet()->mergeCells('A1:Q1')->mergeCells('A2:Q2')
                                ->mergeCells('D3:E3')
                                ->mergeCells('F3:G3')
                                ->mergeCells('H3:I3')
                                ->mergeCells('J3:K3')
                                ->mergeCells('L3:M3') 
                                ->mergeCells('N3:O3');                           
  }else{

  $vndr_id = $_GET['vndr_id'];
  $orgntn = $_GET['orgntn'];
  $prj_id = $_GET['pct_id'];
  $spct_id = $_GET['spct_id'];
  $frm_dt = $_GET['frm_dt'];
  //$to_dt = $_GET['to_dt'];
  $date1 = date("Y-m-d", strtotime($frm_dt));
  $to_date = date('Y-m-d');
  $date2 = date("Y-m-d", strtotime($to_date));
  if($orgntn!=""){
  $result9 = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status = '1' AND id='$orgntn'");
  $fetch9=mysqli_fetch_object($result9);
  $organisation=$fetch9->organisation;
  }
  $sqlqwerty = mysqli_query($con,"SELECT * FROM prj_vendor WHERE status = '1' AND id='$vndr_id'");
  $fetchqwerty=mysqli_fetch_object($sqlqwerty);

  $sqlqwerty1 = mysqli_query($con,"SELECT * FROM prj_project WHERE id='$prj_id'");
  $fetchqwerty1=mysqli_fetch_object($sqlqwerty1);

  $sqlqwerty2 = mysqli_query($con,"SELECT * FROM prj_subproject WHERE id='$spct_id'");
  $fetchqwerty2=mysqli_fetch_object($sqlqwerty2);

  if(isset($_GET['vndr_id'])&&isset($_GET['orgntn'])&&$_GET['orgntn']!="" && $_GET['pct_id']!="" &&$_GET['frm_dt']!="")
  {

  $objPHPExcel->getActiveSheet()->setCellValue('A1', "Displaying Data Of Organisation Name: ($fetch9->organisation) Vendor Name: ($fetchqwerty->vendor_name )");

  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Project Name:($fetchqwerty1->pname) Sub Project Name:($fetchqwerty2->spname) From Date:($date1) To Date:($date2)");

  }
  else if(isset($_GET['vndr_id'])&&isset($_GET['orgntn'])&&$_GET['orgntn']!="" && $_GET['pct_id']!="" &&$_GET['frm_dt']=="")
  {

  $objPHPExcel->getActiveSheet()->setCellValue('A1', "Displaying Data Of Organisation Name: ($fetch9->organisation) Vendor Name: ($fetchqwerty->vendor_name )");

  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Project Name:($fetchqwerty1->pname) Sub Project Name:($fetchqwerty2->spname)");

  }
  else if(isset($_GET['frm_dt']) && $_GET['vndr_id']=="") 
  {
  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of From Date:($date1) To Date:($date2)");
  }
  $objPHPExcel->getActiveSheet()->setCellValue('A3', 'No data to show');  
  }

}

if(isset($_GET['type']) && $_GET['type']=="5"){
$filename="prj_vnd_stck_report5".date("Y-m-d").".xlsx";
$file = fopen($filename,"w");
$sqlquery="";

      $vndr_id = $_GET['vndr_id'];
      $orgntn = $_GET['orgntn'];
      $prj_id = $_GET['pct_id'];
      $spct_id = $_GET['spct_id'];
      $bms_id = $_GET['bms_id'];
      $frm_dt = $_GET['frm_dt'];
      //$to_dt = $_GET['to_dt'];
      $date1 = date("Y-m-d", strtotime($frm_dt));
      $to_date = date('Y-m-d');
      $date2 = date("Y-m-d", strtotime($to_date));
            $enteredid=$_SESSION['ERP_SESS_ID'];
        
    $sql1 = "SELECT z.`material_name`, z.`uom`, z.`id` FROM `prj_vendor_assign` x, `prj_material_info` y, `prj_material` z, `prj_order` a WHERE x.`vendor_id` = '$vndr_id' AND x.`project_id` = a.`id` AND x.`spj_id` = '$spct_id' AND a.`project_name` = '$prj_id' AND x.`project_id` = y.`project_id` AND y.`material_name` = z.`id` AND y.`sub_work` = '$bms_id' GROUP BY z.`material_name` ";
    $ftqry=mysqli_query($con,$sql1);
    $count=mysqli_num_rows($ftqry);
    if($count>0){
    $row=5;
    $i = 1;
    while ($fetch= mysqli_fetch_object($ftqry)) {

                $query_chk="SELECT * FROM `prj_vendor_stock_dtwise` WHERE `vendor_id`='$vndr_id' AND `material_id`='$fetch->id'  and `org_id`='$orgntn' and status='1' and date<'$frm_dt' LIMIT 1 ";
                    $result_chk=mysqli_query($con , $query_chk);
                    if(mysqli_num_rows($result_chk) > 0) 
                    {
                    $row_chk=mysqli_fetch_object($result_chk);
                    $opbal=$row_chk->opening_stock;
                    }
                    else{
                    $opbal=0;
                    }

                $isuqry = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as isuq FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y WHERE x.`vndr_nm` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`matid` = '$fetch->id' ");
                        $isufth = mysqli_fetch_object($isuqry);
                        if(isset($isufth->isuq)){ $isu = $isufth->isuq; }
                        else{$isu = '0';}

                        $isuqry1 = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as issue FROM `prj_material_trnsfr` x, `prj_mtrl_trns_dtls` y WHERE x.`rcv_vndr_id` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' ");
                        $isufth1 = mysqli_fetch_object($isuqry1);
                        if(isset($isufth1->issue)){ $isu1 = $isufth1->issue; }
                        else{$isu1 = '0';}

                        $isuqry12 = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as issue FROM `prj_material_trnsfr` x, `prj_mtrl_trns_dtls` y WHERE x.`vndr_id` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' ");
                        $isufth12 = mysqli_fetch_object($isuqry12);
                        if(isset($isufth12->issue)){ $isu12 = $isufth12->issue; }
                        else{$isu12 = '0';} 

                        $ttlisu = ($isu+$isu1)-$isu12;

                $usedqry = mysqli_query($con,"SELECT SUM(y.`used_quantity`) as usq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' ");
                        $usedfth = mysqli_fetch_object($usedqry);
                        if(isset($usedfth->usq)){ $used1 = $usedfth->usq;}
                        else{$used1 = '0';}

                $thftqry = mysqli_query($con,"SELECT SUM(y.`theft_qty`) as thq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' ");
                        $thftfth = mysqli_fetch_object($thftqry);
                        if(isset($thftfth->thq)){ $thft1 = $thftfth->thq;}
                        else{$thft1 = '0';} 

                $dmgqry = mysqli_query($con,"SELECT SUM(y.`quantity_dmg`) as dmgq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' ");
                        $dmgfth = mysqli_fetch_object($dmgqry);
                        if(isset($dmgfth->dmgq)){ $dmg1 = $dmgfth->dmgq;}
                        else{$dmg1 = '0';}  

                $r_qty=($opbal+$ttlisu) - ($used1+$thft1+$dmg1);
                
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetch->material_name)
                                    ->setCellValue('C'.$row,$fetch->uom)
                                    ->setCellValue('D'.$row,$opbal)
                                    ->setCellValue('E'.$row," ")
                                    ->setCellValue('F'.$row,$ttlisu)
                                    ->setCellValue('G'.$row," ")
                                    ->setCellValue('H'.$row,$used1)
                                    ->setCellValue('I'.$row," ")
                                    ->setCellValue('J'.$row,$thft1)
                                    ->setCellValue('K'.$row," ")
                                    ->setCellValue('L'.$row,$dmg1)
                                    ->setCellValue('M'.$row," ")
                                    ->setCellValue('N'.$row,$r_qty)
                                    ->setCellValue('O'.$row," ");
      $i++;
      $row++;
    }

    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(50);

    $objPHPExcel->getActiveSheet()->setCellValue('D3', 'OPENING BALANCE')
                                  ->setCellValue('F3', 'TOTAL ISSUED')
                                  ->setCellValue('H3', 'TOTAL CONSUMED')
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

  

  $vndr_id = $_GET['vndr_id'];
  $orgntn = $_GET['orgntn'];
  $prj_id = $_GET['pct_id'];
  $spct_id = $_GET['spct_id'];
  $bms_id = $_GET['bms_id'];
  $frm_dt = $_GET['frm_dt'];
  //$to_dt = $_GET['to_dt'];
  $date1 = date("Y-m-d", strtotime($frm_dt));
  $to_date = date('Y-m-d');
  $date2 = date("Y-m-d", strtotime($to_date));
  if($orgntn!=""){
  $result9 = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status = '1' AND id='$orgntn'");
  $fetch9=mysqli_fetch_object($result9);
  $organisation=$fetch9->organisation;
  }
  $sqlqwerty = mysqli_query($con,"SELECT * FROM prj_vendor WHERE status = '1' AND id='$vndr_id'");
  $fetchqwerty=mysqli_fetch_object($sqlqwerty);

  $sqlqwerty1 = mysqli_query($con,"SELECT * FROM prj_project WHERE id='$prj_id'");
  $fetchqwerty1=mysqli_fetch_object($sqlqwerty1);

  $sqlqwerty2 = mysqli_query($con,"SELECT * FROM prj_subproject WHERE id='$spct_id'");
  $fetchqwerty2=mysqli_fetch_object($sqlqwerty2);

  $sqlqwerty3 = mysqli_query($con,"SELECT * FROM prj_sub_bms WHERE id='$bms_id'");
  $fetchqwerty3=mysqli_fetch_object($sqlqwerty3);

  if(isset($_GET['vndr_id'])&&isset($_GET['orgntn'])&&$_GET['orgntn']!="" && $_GET['pct_id']!="" &&$_GET['frm_dt']!="")
  {

  $objPHPExcel->getActiveSheet()->setCellValue('A1', "Displaying Data Of Organisation Name: ($fetch9->organisation) Vendor Name: ($fetchqwerty->vendor_name )");

  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Project Name:($fetchqwerty1->pname) Sub Project Name:($fetchqwerty2->spname) BMS Name:($fetchqwerty3->sub_bms) From Date:($date1) To Date:($date2)");

  }
  else if(isset($_GET['vndr_id'])&&isset($_GET['orgntn'])&&$_GET['orgntn']!="" && $_GET['pct_id']!="" &&$_GET['frm_dt']=="")
  {

  $objPHPExcel->getActiveSheet()->setCellValue('A1', "Displaying Data Of Organisation Name: ($fetch9->organisation) Vendor Name: ($fetchqwerty->vendor_name )");

  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Project Name:($fetchqwerty1->pname) Sub Project Name:($fetchqwerty2->spname) BMS Name:($fetchqwerty3->sub_bms)");

  }
  else if(isset($_GET['frm_dt']) && $_GET['vndr_id']=="") 
  {
  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of From Date:($date1) To Date:($date2)");
  }

    $objPHPExcel->getActiveSheet()->mergeCells('A1:Q1')->mergeCells('A2:Q2')
                                ->mergeCells('D3:E3')
                                ->mergeCells('F3:G3')
                                ->mergeCells('H3:I3')
                                ->mergeCells('J3:K3')
                                ->mergeCells('L3:M3') 
                                ->mergeCells('N3:O3');                           
  }else{
  $vndr_id = $_GET['vndr_id'];
  $orgntn = $_GET['orgntn'];
  $prj_id = $_GET['pct_id'];
  $spct_id = $_GET['spct_id'];
  $bms_id = $_GET['bms_id'];
  $frm_dt = $_GET['frm_dt'];
  //$to_dt = $_GET['to_dt'];
  $date1 = date("Y-m-d", strtotime($frm_dt));
  $to_date = date('Y-m-d');
  $date2 = date("Y-m-d", strtotime($to_date));
  if($orgntn!=""){
  $result9 = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status = '1' AND id='$orgntn'");
  $fetch9=mysqli_fetch_object($result9);
  $organisation=$fetch9->organisation;
  }
  $sqlqwerty = mysqli_query($con,"SELECT * FROM prj_vendor WHERE status = '1' AND id='$vndr_id'");
  $fetchqwerty=mysqli_fetch_object($sqlqwerty);

  $sqlqwerty1 = mysqli_query($con,"SELECT * FROM prj_project WHERE id='$prj_id'");
  $fetchqwerty1=mysqli_fetch_object($sqlqwerty1);

  $sqlqwerty2 = mysqli_query($con,"SELECT * FROM prj_subproject WHERE id='$spct_id'");
  $fetchqwerty2=mysqli_fetch_object($sqlqwerty2);

  $sqlqwerty3 = mysqli_query($con,"SELECT * FROM prj_sub_bms WHERE id='$bms_id'");
  $fetchqwerty3=mysqli_fetch_object($sqlqwerty3);

  if(isset($_GET['vndr_id'])&&isset($_GET['orgntn'])&&$_GET['orgntn']!="" && $_GET['pct_id']!="" &&$_GET['frm_dt']!="")
  {

  $objPHPExcel->getActiveSheet()->setCellValue('A1', "Displaying Data Of Organisation Name: ($fetch9->organisation) Vendor Name: ($fetchqwerty->vendor_name )");

  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Project Name:($fetchqwerty1->pname) Sub Project Name:($fetchqwerty2->spname) BMS Name:($fetchqwerty3->sub_bms) From Date:($date1) To Date:($date2)");

  }
  else if(isset($_GET['vndr_id'])&&isset($_GET['orgntn'])&&$_GET['orgntn']!="" && $_GET['pct_id']!="" &&$_GET['frm_dt']=="")
  {

  $objPHPExcel->getActiveSheet()->setCellValue('A1', "Displaying Data Of Organisation Name: ($fetch9->organisation) Vendor Name: ($fetchqwerty->vendor_name )");

  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Project Name:($fetchqwerty1->pname) Sub Project Name:($fetchqwerty2->spname) BMS Name:($fetchqwerty3->sub_bms)");

  }
  else if(isset($_GET['frm_dt']) && $_GET['vndr_id']=="") 
  {
  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of From Date:($date1) To Date:($date2)");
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

