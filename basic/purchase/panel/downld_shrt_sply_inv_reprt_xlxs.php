<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
//require_once('function.php');
 ?>
<?php require_once('../../project/PHPExcel/Classes/PHPExcel.php'); ?>
<?php
$objPHPExcel= new PHPExcel();


      if((isset($_GET['type'])) && $_GET['type']==1){
        $filename="short_supply_invoice_rprt".date("Y-m-d").".xlsx";
        $file = fopen($filename,"w");
        $sqlquery="";
                    
        if(isset($_GET['godown_id']) && $_GET['godown_id']!=''){
        $godown_id = mysqli_real_escape_string($con,$_GET['godown_id']);
        $srch_gd_id="x.godwn_id='$godown_id'";
        }else{
        $srch_gd_id="1=1";   
        }

        if(isset($_GET['supl_name']) && $_GET['supl_name']!=''){
        $supl_name=$_GET['supl_name'];
        $srch_supl_name="AND x.suplr_name_id='$supl_name'";
        }else{
        $srch_supl_name="AND 1=1";   
        }

        if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
        //echo "hii";exit;
        $date1=$_GET['date1'];
        $date2=$_GET['date2'];
        $dtstmt="AND DATE(x.mrn_dte) BETWEEN '$date1' AND '$date2'";
        }else{
        $dtstmt="AND 1=1";
        }

        $sql="SELECT x.*,y.`inventory_name`,y.`godown_incharge`,y.`godown_mngr`,y.`godown_keeper`,z.`supplier_name`, a.`invc_dte` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_dispatch` a, `prj_shot_mrn_pr` b WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`suplr_name_id` = x.`suplr_name_id` AND a.`inv_no` = x.`inv_no` AND b.`mrn_id` = x.`id` AND x.`mrn_status` = 3 AND $srch_gd_id $srch_supl_name $dtstmt GROUP BY x.`id` ORDER BY x.`id` DESC";

        $ftqry = mysqli_query($con,$sql);

      $count=mysqli_num_rows($ftqry);
      if($count>0){
      $row=5;
      $i = 1;
      while ($fetch=mysqli_fetch_object($ftqry)) {

        if ((($fetch->godown_keeper == $_SESSION['ERP_SESS_ID']) || ($fetch->godown_mngr == $_SESSION['ERP_SESS_ID']) || ($fetch->godown_incharge == $_SESSION['ERP_SESS_ID'])) || (in_array($_SESSION['ERP_SESS_ID'], $emp_ar))){
        $sql_fetchm = mysqli_query($con, "SELECT sum(y.`shrt_excs`) as `all_fnl` FROM `prj_shot_mrn_pr` y WHERE  y.`mrn_id` = " . $fetch->id . " GROUP BY y.`mrn_id`");
        $show = mysqli_fetch_object($sql_fetchm);

        $shrt_nw_qry1 = mysqli_query($con, "SELECT SUM(p.`totl`) as smrn_qty_disp,p.`status` FROM (SELECT x.`smrn_qty_disp` as totl,  a.`status` FROM `prj_smrn_material_received` x,`prj_smrn` a WHERE x.`unique_id` = a.`unique_id` AND a.`status` <> 0 AND a.`ref_mrn_id` ='" . $fetch->id . "' GROUP BY x.`smrn_matid`) AS p");
        $row2 = mysqli_fetch_object($shrt_nw_qry1);

        $shrt_nw_qry = mysqli_query($con, "SELECT SUM(x.`mrn_qty_recv`)as`all_shrt` FROM `prj_shot_smrn_pr` x,`prj_smrn` a  WHERE x.`smrn_id` = a.`id` AND a.`status` <> 0 AND a.`ref_mrn_id` ='" . $fetch->id . "' GROUP BY  x.`mrn_id`");
        $row1 = mysqli_fetch_object($shrt_nw_qry);
        if (mysqli_affected_rows($con) > 0)
        {

        $tot_shrt = $row2->smrn_qty_disp - $row1->all_shrt; 

        if ($row2->status == 3 && $tot_shrt <= 0)
        {
        $status = "Completed";
        }
        else
        {
        //$tot_shrt= $show->all_fnl;
        $status = "Pending";
        }
        }
        else
        {
        $status = "Pending";
        }

        if ($show->all_fnl > 0)
        {

        if($fetch->mrn_dte == '0000-00-00'){ $mrn_dte = 'NA';} else{  $mrn_dte = $fetch->mrn_dte;}
            
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                        ->setCellValue('B'.$row,$fetch->mrn_no)
                                        ->setCellValue('C'.$row,$mrn_dte)
                                        ->setCellValue('D'.$row, $fetch->invc_dte)
                                        ->setCellValue('E'.$row,$fetch->inv_no)
                                        ->setCellValue('F'.$row,$fetch->supplier_name)
                                        ->setCellValue('G'.$row,$fetch->inventory_name)
                                        ->setCellValue('H'.$row,$status);
                                   

        $i++;
        $row++;
        }}}
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(40);
        $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(40);

        $objPHPExcel->getActiveSheet()->setCellValue('A4', 'S/N')
                                      ->setCellValue('B4', 'MRN No')
                                      ->setCellValue('C4', 'MRN Date')
                                      ->setCellValue('D4', 'Invoice Date')
                                      ->setCellValue('E4', 'Invoice No.')
                                      ->setCellValue('F4', 'Supplier Name')
                                      ->setCellValue('G4', 'Godown')
                                      ->setCellValue('H4', 'Status');

  
    if(isset($_GET['godown_id']) && $_GET['godown_id']!=""){
    $godown_id = $_GET['godown_id'];
    }else{
    $godown_id ="";  
    }
    if(isset($_GET['supl_name']) && $_GET['supl_name']!=""){
    $supl_name = $_GET['supl_name'];
    }else{
    $supl_name ="";  
    }
    if(isset($_GET['date1']) && $_GET['date1']!=""){
    $date1 = $_GET['date1'];
    }else{
    $date1 ="";  
    }
    if(isset($_GET['date2']) && $_GET['date2']!=""){
    $date2 = $_GET['date2'];
    }else{
    $date2 ="";  
    }

    if($_GET['godown_id'] != "" || $_GET['supl_name'] != "" || $_GET['date1'] != "" || $_GET['date2'] != ""){
    $objPHPExcel->getActiveSheet()->setCellValue('A1',"Displaying Data Of");
    if($godown_id!=""){
    $p_sql="SELECT * FROM prj_inventory WHERE id='$godown_id' AND status='1'";
    $result10 = mysqli_query($con,$p_sql);
    $fetch10=mysqli_fetch_object($result10);
    $objPHPExcel->getActiveSheet()->setCellValue('A2',"Godown Name:($fetch10->inventory_name)");

    }
    if($supl_name!=""){
    $s_sql="SELECT * FROM prj_supplier WHERE id='$supl_name' AND status='1'";
    $result11 = mysqli_query($con,$s_sql);
    $fetch11=mysqli_fetch_object($result11);
    $objPHPExcel->getActiveSheet()->setCellValue('A3',"Supplier Name:($fetch11->supplier_name)");
    }
    
    if($_GET['date1'] != "" && $_GET['date2'] != ""){
    if($_GET['supl_name']!=""){
    $objPHPExcel->getActiveSheet()->setCellValue('E3', "From MRN Date: ($date1) To MRN Date: ($date2)");
    }else{
    $objPHPExcel->getActiveSheet()->setCellValue('A3', "From MRN Date: ($date1) To MRN Date: ($date2)"); 
    }
    }
    }
}
else{
    if(isset($_GET['godown_id']) && $_GET['godown_id']!=""){
    $godown_id = $_GET['godown_id'];
    }else{
    $godown_id ="";  
    }
    if(isset($_GET['supl_name']) && $_GET['supl_name']!=""){
    $supl_name = $_GET['supl_name'];
    }else{
    $supl_name ="";  
    }
    if(isset($_GET['date1']) && $_GET['date1']!=""){
    $date1 = $_GET['date1'];
    }else{
    $date1 ="";  
    }
    if(isset($_GET['date2']) && $_GET['date2']!=""){
    $date2 = $_GET['date2'];
    }else{
    $date2 ="";  
    }

    if($_GET['godown_id'] != "" || $_GET['supl_name'] != "" || $_GET['date1'] != "" || $_GET['date2'] != ""){
    $objPHPExcel->getActiveSheet()->setCellValue('A1',"Displaying Data Of");
    if($godown_id!=""){
    $p_sql="SELECT * FROM prj_inventory WHERE id='$godown_id' AND status='1'";
    $result10 = mysqli_query($con,$p_sql);
    $fetch10=mysqli_fetch_object($result10);
    $objPHPExcel->getActiveSheet()->setCellValue('A2',"Godown Name:($fetch10->inventory_name)");

    }
    if($supl_name!=""){
    $s_sql="SELECT * FROM prj_supplier WHERE id='$supl_name' AND status='1'";
    $result11 = mysqli_query($con,$s_sql);
    $fetch11=mysqli_fetch_object($result11);
    $objPHPExcel->getActiveSheet()->setCellValue('A3',"Supplier Name:($fetch11->supplier_name)");
    }
    
    if($_GET['date1'] != "" && $_GET['date2'] != ""){
    if($_GET['supl_name']!=""){
    $objPHPExcel->getActiveSheet()->setCellValue('E3', "From MRN Date: ($date1) To MRN Date: ($date2)");
    }else{
    $objPHPExcel->getActiveSheet()->setCellValue('A3', "From MRN Date: ($date1) To MRN Date: ($date2)"); 
    }
    }
    }

$objPHPExcel->getActiveSheet()->setCellValue('A5', 'No data to show');
}

}

if((isset($_GET['type'])) && $_GET['type']==2){
        $filename="short_supply_invoice_rprt1".date("Y-m-d").".xlsx";
        $file = fopen($filename,"w");
        $sqlquery="";

        if(isset($_GET['godown_id']) && $_GET['godown_id']!=''){
        $godown_id = mysqli_real_escape_string($con,$_GET['godown_id']);
        $srch_gd_id="x.godwn_id='$godown_id'";
        }else{
        $srch_gd_id="1=1";   
        }

        if(isset($_GET['supl_name']) && $_GET['supl_name']!=''){
        $supl_name=$_GET['supl_name'];
        $srch_supl_name="AND x.suplr_name_id='$supl_name'";
        }else{
        $srch_supl_name="AND 1=1";   
        }

        if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
        //echo "hii";exit;
        $date1=$_GET['date1'];
        $date2=$_GET['date2'];
        $dtstmt="AND DATE(x.mrn_dte) BETWEEN '$date1' AND '$date2'";
        }else{
        $dtstmt="AND 1=1";
        }

        $sql="SELECT x.*,y.`inventory_name`,y.`godown_incharge`,y.`godown_mngr`,y.`godown_keeper`,z.`supplier_name`, a.`invc_dte` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_dispatch` a, `prj_shot_mrn_pr` b WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`suplr_name_id` = x.`suplr_name_id` AND a.`inv_no` = x.`inv_no` AND b.`mrn_id` = x.`id` AND x.`mrn_status` = 3 AND $srch_gd_id $srch_supl_name $dtstmt GROUP BY x.`id` ORDER BY x.`id` DESC";

        $ftqry = mysqli_query($con,$sql);

      $count=mysqli_num_rows($ftqry);
      if($count>0){
      $row=5;
      $i = 1;
      while ($fetch= mysqli_fetch_object($ftqry)) {

        if ((($fetch->godown_keeper == $_SESSION['ERP_SESS_ID']) || ($fetch->godown_mngr == $_SESSION['ERP_SESS_ID']) || ($fetch->godown_incharge == $_SESSION['ERP_SESS_ID'])))
        {
        $sql_fetchm = mysqli_query($con, "SELECT sum(y.`shrt_excs`) as `all_fnl` FROM `prj_shot_mrn_pr` y WHERE  y.`mrn_id` = " . $fetch->id . " GROUP BY y.`mrn_id`");
        $show1 = mysqli_fetch_object($sql_fetchm);

        $shrt_nw_qry1 = mysqli_query($con, "SELECT SUM(p.`totl`) as smrn_qty_disp,p.`status` FROM (SELECT x.`smrn_qty_disp` as totl,  a.`status` FROM `prj_smrn_material_received` x,`prj_smrn` a WHERE x.`unique_id` = a.`unique_id` AND a.`status` <> 0 AND a.`ref_mrn_id` ='" . $fetch->id . "' GROUP BY x.`smrn_matid`) AS p");
        $row2 = mysqli_fetch_object($shrt_nw_qry1);

        $shrt_nw_qry = mysqli_query($con, "SELECT SUM(x.`mrn_qty_recv`)as`all_shrt` FROM `prj_shot_smrn_pr` x,`prj_smrn` a  WHERE x.`smrn_id` = a.`id` AND a.`status` <> 0 AND a.`ref_mrn_id` ='" . $fetch->id . "' GROUP BY  x.`mrn_id`");

        $row1 = mysqli_fetch_object($shrt_nw_qry);

        $show = false;
        if (mysqli_affected_rows($con) > 0)
        {
        $tot_shrt = $row2->smrn_qty_disp - $row1->all_shrt;
        //if ($tot_shrt > 0)
        if ($row2->status <> 3 || ($row2->status == 3 && $tot_shrt > 0))
        {
        $show = true;
        }
        }
        else
        {
        if ($show1->all_fnl > 0)
        {
        $show = true;
        }
        }
        if ($show)
        {
        if($fetch->mrn_dte == '0000-00-00'){ $mrn_dte = 'NA';} else{  $mrn_dte = $fetch->mrn_dte;}
            
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                        ->setCellValue('B'.$row,$fetch->mrn_no)
                                        ->setCellValue('C'.$row,$mrn_dte)
                                        ->setCellValue('D'.$row, $fetch->invc_dte)
                                        ->setCellValue('E'.$row,$fetch->inv_no)
                                        ->setCellValue('F'.$row,$fetch->supplier_name)
                                        ->setCellValue('G'.$row,$fetch->inventory_name)
                                        ->setCellValue('H'.$row,$status);
                                   

        $i++;
        $row++;
        }}}
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(40);
        $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(40);

        $objPHPExcel->getActiveSheet()->setCellValue('A4', 'S/N')
                                      ->setCellValue('B4', 'MRN No')
                                      ->setCellValue('C4', 'MRN Date')
                                      ->setCellValue('D4', 'Invoice Date')
                                      ->setCellValue('E4', 'Invoice No.')
                                      ->setCellValue('F4', 'Supplier Name')
                                      ->setCellValue('G4', 'Godown')
                                      ->setCellValue('H4', 'Status');

  
    if(isset($_GET['godown_id']) && $_GET['godown_id']!=""){
    $godown_id = $_GET['godown_id'];
    }else{
    $godown_id ="";  
    }
    if(isset($_GET['supl_name']) && $_GET['supl_name']!=""){
    $supl_name = $_GET['supl_name'];
    }else{
    $supl_name ="";  
    }
    if(isset($_GET['date1']) && $_GET['date1']!=""){
    $date1 = $_GET['date1'];
    }else{
    $date1 ="";  
    }
    if(isset($_GET['date2']) && $_GET['date2']!=""){
    $date2 = $_GET['date2'];
    }else{
    $date2 ="";  
    }

    if($_GET['godown_id'] != "" || $_GET['supl_name'] != "" || $_GET['date1'] != "" || $_GET['date2'] != ""){
    $objPHPExcel->getActiveSheet()->setCellValue('A1',"Displaying Data Of");
    if($godown_id!=""){
    $p_sql="SELECT * FROM prj_inventory WHERE id='$godown_id' AND status='1'";
    $result10 = mysqli_query($con,$p_sql);
    $fetch10=mysqli_fetch_object($result10);
    $objPHPExcel->getActiveSheet()->setCellValue('A2',"Godown Name:($fetch10->inventory_name)");

    }
    if($supl_name!=""){
    $s_sql="SELECT * FROM prj_supplier WHERE id='$supl_name' AND status='1'";
    $result11 = mysqli_query($con,$s_sql);
    $fetch11=mysqli_fetch_object($result11);
    $objPHPExcel->getActiveSheet()->setCellValue('A3',"Supplier Name:($fetch11->supplier_name)");
    }
    
    if($_GET['date1'] != "" && $_GET['date2'] != ""){
    if($_GET['supl_name']!=""){
    $objPHPExcel->getActiveSheet()->setCellValue('E3', "From MRN Date: ($date1) To MRN Date: ($date2)");
    }else{
    $objPHPExcel->getActiveSheet()->setCellValue('A3', "From MRN Date: ($date1) To MRN Date: ($date2)"); 
    }
    }
    }
}
else{
    if(isset($_GET['godown_id']) && $_GET['godown_id']!=""){
    $godown_id = $_GET['godown_id'];
    }else{
    $godown_id ="";  
    }
    if(isset($_GET['supl_name']) && $_GET['supl_name']!=""){
    $supl_name = $_GET['supl_name'];
    }else{
    $supl_name ="";  
    }
    if(isset($_GET['date1']) && $_GET['date1']!=""){
    $date1 = $_GET['date1'];
    }else{
    $date1 ="";  
    }
    if(isset($_GET['date2']) && $_GET['date2']!=""){
    $date2 = $_GET['date2'];
    }else{
    $date2 ="";  
    }

    if($_GET['godown_id'] != "" || $_GET['supl_name'] != "" || $_GET['date1'] != "" || $_GET['date2'] != ""){
    $objPHPExcel->getActiveSheet()->setCellValue('A1',"Displaying Data Of");
    if($godown_id!=""){
    $p_sql="SELECT * FROM prj_inventory WHERE id='$godown_id' AND status='1'";
    $result10 = mysqli_query($con,$p_sql);
    $fetch10=mysqli_fetch_object($result10);
    $objPHPExcel->getActiveSheet()->setCellValue('A2',"Godown Name:($fetch10->inventory_name)");

    }
    if($supl_name!=""){
    $s_sql="SELECT * FROM prj_supplier WHERE id='$supl_name' AND status='1'";
    $result11 = mysqli_query($con,$s_sql);
    $fetch11=mysqli_fetch_object($result11);
    $objPHPExcel->getActiveSheet()->setCellValue('A3',"Supplier Name:($fetch11->supplier_name)");
    }
    
    if($_GET['date1'] != "" && $_GET['date2'] != ""){
    if($_GET['supl_name']!=""){
    $objPHPExcel->getActiveSheet()->setCellValue('E3', "From MRN Date: ($date1) To MRN Date: ($date2)");
    }else{
    $objPHPExcel->getActiveSheet()->setCellValue('A3', "From MRN Date: ($date1) To MRN Date: ($date2)"); 
    }
    }
    }

$objPHPExcel->getActiveSheet()->setCellValue('A5', 'No data to show');
}

}

//exit;


  header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheets.sheet");
  header("Content-Disposition: attachment; filename=".$filename);
  header('Cache-control: max-age=0');
   
  
  $file = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel2007');
  $file->save('PHP://output');
exit();
?>

