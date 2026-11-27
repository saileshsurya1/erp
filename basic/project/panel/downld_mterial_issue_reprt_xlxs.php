<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once('../PHPExcel/Classes/PHPExcel.php'); ?>
<?php
$objPHPExcel= new PHPExcel();
if((isset($_GET['godown_id'])) && (!isset($_GET['to_dt']))){
$filename="prj_material_issue_report".date("Y-m-d").".xlsx";
$file = fopen($filename,"w");
$sqlquery="";

      $godown_id = $_GET['godown_id'];
      $to_date = date('Y-m-d');
      $date2 = date("Y-m-d", strtotime($to_date));
    
      $sql=mysqli_query($con,"SELECT inventory_name FROM prj_inventory where id='$godown_id'");
      $row= mysqli_fetch_object($sql);

      $sql1="SELECT x.*, y.`fullname`, z.`supplier_name` FROM `prj_mtrl_rtrn_splr` x, `mstr_emp` y, `prj_supplier` z WHERE x.`gdwn_id` = '$godown_id' AND x.`created_by` = y.`id` AND x.`suplr_id`  = z.`id` ";
      $ftqry=mysqli_query($con,$sql1);

      $count=mysqli_num_rows($ftqry);
      if($count>0){
      $row=5;
      $i = 1;
      while ($fetch= mysqli_fetch_object($ftqry)) {
                
                
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetch->smrn_no)
                                    ->setCellValue('C'.$row,$fetch->req_date)
                                    ->setCellValue('D'.$row,$fetch->fullname)
                                    ->setCellValue('E'.$row,$fetch->supplier_name)
                                    ->setCellValue('F'.$row,$cnsgn_no)
                                    ->setCellValue('G'.$row,$ftnp->vhcl)
                                    ->setCellValue('H'.$row," ");
      $i++;
      $row++;
    }

    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(30);

    $objPHPExcel->getActiveSheet()->setCellValue('A4', 'Sl. No.')
                                  ->setCellValue('B4', 'MIN NO')
                                  ->setCellValue('C4', 'DATE')
                                  ->setCellValue('D4', 'RECEIVED BY')
                                  ->setCellValue('E4', 'SUPPLIER')
                                  ->setCellValue('F4', 'CONSIGNMENT NO')
                                  ->setCellValue('G4', 'VEHICLE NO')
                                  ->setCellValue('H4', 'TRANSIT NO');

  

$godown_id = $_GET['godown_id'];
// $date1 = date("Y-m-d", strtotime($from_dt));
// $to_date = date('Y-m-d');
// $date2 = date("Y-m-d", strtotime($to_date));
  if($godown_id!=""){
  $result9 = mysqli_query($con,"SELECT * FROM prj_inventory WHERE id='$godown_id'");
  $fetch9=mysqli_fetch_object($result9);
  
  }

  if(isset($_GET['godown_id']))
  {
  $newm = "SELECT y.`fullname` FROM `prj_inventory` x, `mstr_emp` y WHERE x.`id`=$godown_id AND x.`godown_incharge` = y.`id` AND x.`status` ='1'";
  $resm = mysqli_query($con,$newm);
  $fetchs = mysqli_fetch_object($resm);
  if(isset($fetchs->fullname)){
      $str_incharge=$fetchs->fullname;
  }else{
     $str_incharge="Others"; 
  }

  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Godown Name: ($fetch9->inventory_name) Store Incharge:($str_incharge)");

  }
  else{
  $objPHPExcel->getActiveSheet()->setCellValue('A2', 'No data to show');
  }                         
  }else{

    if(isset($_GET['godown_id']))
    {
    $godown_id = $_GET['godown_id'];
    if($godown_id!=""){
    $result9 = mysqli_query($con,"SELECT * FROM prj_inventory WHERE id='$godown_id'");
    $fetch9=mysqli_fetch_object($result9);
    
    }
    $newm = "SELECT y.`fullname` FROM `prj_inventory` x, `mstr_emp` y WHERE x.`id`=$godown_id AND x.`godown_incharge` = y.`id` AND x.`status` ='1'";
    $resm = mysqli_query($con,$newm);
    $fetchs = mysqli_fetch_object($resm);
    if(isset($fetchs->fullname)){
        $str_incharge=$fetchs->fullname;
    }else{
       $str_incharge="Others"; 
    }

    $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Godown Name: ($fetch9->inventory_name) Store Incharge:($str_incharge)");

    }
    $objPHPExcel->getActiveSheet()->setCellValue('A3', 'No data to show'); 
  }

}


if((isset($_GET['gdwn_vndr_id'])) && (!isset($_GET['to_dt_vndr']))){
$filename="prj_material_issue_report1".date("Y-m-d").".xlsx";
$file = fopen($filename,"w");
$sqlquery="";

      $gdwn_vndr_id = $_GET['gdwn_vndr_id'];
      // $to_date = date('Y-m-d');
      // $date2 = date("Y-m-d", strtotime($to_date));
    
      $sql=mysqli_query($con,"SELECT inventory_name FROM prj_inventory where id='$gdwn_vndr_id'");
      $row= mysqli_fetch_object($sql);

      $sql1="SELECT x.*, y.`fullname`, z.`vendor_name`, x.`resp_prsn_id` , c.`spname` FROM `prj_mtrl_issue` x, `mstr_emp` y, `prj_vendor` z, `prj_subproject` c WHERE x.`godown` = '$gdwn_vndr_id' AND x.`resp_prsn_id` = y.`id` AND x.`vndr_nm`  = z.`id` AND  x.`sp_id` = c.`id`  ";
      $ftqry=mysqli_query($con,$sql1);

      $count=mysqli_num_rows($ftqry);
      if($count>0){
      $row=5;
      $i = 1;
      while ($fetch= mysqli_fetch_object($ftqry)) {

                $ft_nm = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id = '$fetch->resp_prsn_id' ");
                      $qnm = mysqli_fetch_object($ft_nm);
                      $r_qnm=$qnm->fullname;
                
                
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetch->min_no)
                                    ->setCellValue('C'.$row,$fetch->req_date)
                                    ->setCellValue('D'.$row,$fetch->fullname)
                                    ->setCellValue('E'.$row,$fetch->spname)
                                    ->setCellValue('F'.$row,$fetch->vendor_name)
                                    ->setCellValue('G'.$row,$r_qnm);
      $i++;
      $row++;
    }

    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(30);

    $objPHPExcel->getActiveSheet()->setCellValue('A4', 'Sl. No.')
                                  ->setCellValue('B4', 'MIN NO')
                                  ->setCellValue('C4', 'DATE')
                                  ->setCellValue('D4', 'ISSUED BY')
                                  ->setCellValue('E4', 'SUB-PROJECT')
                                  ->setCellValue('F4', 'VENDOR')
                                  ->setCellValue('G4', 'RECEIVED BY');

  

$gdwn_vndr_id = $_GET['gdwn_vndr_id'];
// $date1 = date("Y-m-d", strtotime($from_dt));
// $to_date = date('Y-m-d');
// $date2 = date("Y-m-d", strtotime($to_date));
  if($gdwn_vndr_id!=""){
  $result9 = mysqli_query($con,"SELECT * FROM prj_inventory WHERE id='$gdwn_vndr_id'");
  $fetch9=mysqli_fetch_object($result9);
  
  }

  if(isset($_GET['gdwn_vndr_id']))
  {
  $newm = "SELECT y.`fullname` FROM `prj_inventory` x, `mstr_emp` y WHERE x.`id`=$gdwn_vndr_id AND x.`godown_incharge` = y.`id` AND x.`status` ='1'";
  $resm = mysqli_query($con,$newm);
  $fetchs = mysqli_fetch_object($resm);
  if(isset($fetchs->fullname)){
      $str_incharge=$fetchs->fullname;
  }else{
     $str_incharge="Others"; 
  }

  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Godown Name: ($fetch9->inventory_name) Store Incharge:($str_incharge)");

  }
  else{
  $objPHPExcel->getActiveSheet()->setCellValue('A2', 'No data to show');
  }                         
  }else{
  if(isset($_GET['gdwn_vndr_id']))
    {
    $gdwn_vndr_id = $_GET['gdwn_vndr_id'];
    if($gdwn_vndr_id!=""){
    $result9 = mysqli_query($con,"SELECT * FROM prj_inventory WHERE id='$gdwn_vndr_id'");
    $fetch9=mysqli_fetch_object($result9);
    
    }
    $newm = "SELECT y.`fullname` FROM `prj_inventory` x, `mstr_emp` y WHERE x.`id`=$gdwn_vndr_id AND x.`godown_incharge` = y.`id` AND x.`status` ='1'";
    $resm = mysqli_query($con,$newm);
    $fetchs = mysqli_fetch_object($resm);
    if(isset($fetchs->fullname)){
        $str_incharge=$fetchs->fullname;
    }else{
       $str_incharge="Others"; 
    }

    $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Godown Name: ($fetch9->inventory_name) Store Incharge:($str_incharge)");

    }
    $objPHPExcel->getActiveSheet()->setCellValue('A3', 'No data to show'); 
  }

}

if((isset($_GET['gdwn_str_id'])) && (!isset($_GET['to_dt_str']))){
$filename="prj_material_issue_report2".date("Y-m-d").".xlsx";
$file = fopen($filename,"w");
$sqlquery="";

      $gdwn_str_id = $_GET['gdwn_str_id'];
      // $to_date = date('Y-m-d');
      // $date2 = date("Y-m-d", strtotime($to_date));
    
      $sql=mysqli_query($con,"SELECT inventory_name FROM prj_inventory where id='$gdwn_str_id'");
      $row= mysqli_fetch_object($sql);

      $sql1="SELECT x.*, y.`fullname`, z.`inventory_name` FROM `prj_str_dsptch` x, `mstr_emp` y, `prj_inventory` z WHERE x.`frm_str` = '$gdwn_str_id' AND x.`req_by_id` = y.`id` AND x.`frm_str`  = z.`id`";
      $ftqry=mysqli_query($con,$sql1);

      $count=mysqli_num_rows($ftqry);
      if($count>0){
      $row=5;
      $i = 1;
      while ($fetch= mysqli_fetch_object($ftqry)) {

                if($fetch->apv_by)
                {
                $ft_nm = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id = '$fetch->apv_by' ");
                $qnm = mysqli_fetch_object($ft_nm);
                $aprv_by=$qnm->fullname;
                }

                $sql2 = mysqli_query($con,"SELECT inventory_name FROM prj_inventory WHERE id = '$fetch->frm_str' ");
                $qnm2 = mysqli_fetch_object($sql2);
                $rtn_store=$qnm2->inventory_name;
                
                
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetch->req_no)
                                    ->setCellValue('C'.$row,$fetch->req_dt)
                                    ->setCellValue('D'.$row,$aprv_by)
                                    ->setCellValue('E'.$row,$rtn_store)
                                    ->setCellValue('F'.$row,$fetch->fullname)
                                    ->setCellValue('G'.$row,$ftnp->remark);
      $i++;
      $row++;
    }

    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(30);

    $objPHPExcel->getActiveSheet()->setCellValue('A4', 'Sl. No.')
                                  ->setCellValue('B4', 'REQ NO')
                                  ->setCellValue('C4', 'DATE')
                                  ->setCellValue('D4', 'APROVED BY')
                                  ->setCellValue('E4', 'RETURNED STORE')
                                  ->setCellValue('F4', 'RETURNED BY')
                                  ->setCellValue('G4', 'REMARK');

  

$gdwn_str_id = $_GET['gdwn_str_id'];
// $date1 = date("Y-m-d", strtotime($from_dt));
// $to_date = date('Y-m-d');
// $date2 = date("Y-m-d", strtotime($to_date));
  if($gdwn_str_id!=""){
  $result9 = mysqli_query($con,"SELECT * FROM prj_inventory WHERE id='$gdwn_str_id'");
  $fetch9=mysqli_fetch_object($result9);
  
  }

  if(isset($_GET['gdwn_str_id']))
  {
  $newm = "SELECT y.`fullname` FROM `prj_inventory` x, `mstr_emp` y WHERE x.`id`=$gdwn_str_id AND x.`godown_incharge` = y.`id` AND x.`status` ='1'";
  $resm = mysqli_query($con,$newm);
  $fetchs = mysqli_fetch_object($resm);
  if(isset($fetchs->fullname)){
      $str_incharge=$fetchs->fullname;
  }else{
     $str_incharge="Others"; 
  }

  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Godown Name: ($fetch9->inventory_name) Store Incharge:($str_incharge)");

  }
  else{
  $objPHPExcel->getActiveSheet()->setCellValue('A2', 'No data to show');
  }                         
  }else{
    if(isset($_GET['gdwn_str_id']))
    {
    $gdwn_str_id = $_GET['gdwn_str_id'];
    if($gdwn_str_id!=""){
    $result9 = mysqli_query($con,"SELECT * FROM prj_inventory WHERE id='$gdwn_str_id'");
    $fetch9=mysqli_fetch_object($result9);
    
    }
    $newm = "SELECT y.`fullname` FROM `prj_inventory` x, `mstr_emp` y WHERE x.`id`=$gdwn_str_id AND x.`godown_incharge` = y.`id` AND x.`status` ='1'";
    $resm = mysqli_query($con,$newm);
    $fetchs = mysqli_fetch_object($resm);
    if(isset($fetchs->fullname)){
        $str_incharge=$fetchs->fullname;
    }else{
       $str_incharge="Others"; 
    }

    $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Godown Name: ($fetch9->inventory_name) Store Incharge:($str_incharge)");

    }
    $objPHPExcel->getActiveSheet()->setCellValue('A3', 'No data to show'); 
  }

}

if((isset($_GET['godown_id'])) && (isset($_GET['to_dt'])) && (isset($_GET['frm_dt']))){
$filename="prj_material_issue_report3".date("Y-m-d").".xlsx";
$file = fopen($filename,"w");
$sqlquery="";

      $godown_id = $_GET['godown_id'];
      $frm_dt = $_GET['frm_dt'];
      $to_dt = $_GET['to_dt'];
    
      $sql=mysqli_query($con,"SELECT inventory_name FROM prj_inventory where id='$godown_id'");
      $row= mysqli_fetch_object($sql);

      $sql1="SELECT x.*, y.`fullname`, z.`supplier_name` FROM `prj_mtrl_rtrn_splr` x, `mstr_emp` y, `prj_supplier` z WHERE x.`gdwn_id` = '$godown_id' AND x.`created_by` = y.`id` AND x.`suplr_id`  = z.`id` AND DATE(x.`req_date`) BETWEEN '$frm_dt' AND '$to_dt'";
      $ftqry=mysqli_query($con,$sql1);

      $count=mysqli_num_rows($ftqry);
      if($count>0){
      $row=5;
      $i = 1;
      while ($fetch= mysqli_fetch_object($ftqry)) {

                $trnp = mysqli_query($con,"SELECT * FROM prj_dispatch WHERE inv_no = '$fetch->inv_no' ");
                $ftnp = mysqli_fetch_object($trnp);
                $transporter=$ftnp->transporter;

                
                
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetch->smrn_no)
                                    ->setCellValue('C'.$row,$fetch->req_date)
                                    ->setCellValue('D'.$row,$fetch->fullname)
                                    ->setCellValue('E'.$row,$fetch->supplier_name)
                                    ->setCellValue('F'.$row,$cnsgn_no)
                                    ->setCellValue('G'.$row,$ftnp->vhcl)
                                    ->setCellValue('H'.$row," ");
      $i++;
      $row++;
    }

    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(30);

    $objPHPExcel->getActiveSheet()->setCellValue('A4', 'Sl. No.')
                                  ->setCellValue('B4', 'MIN NO')
                                  ->setCellValue('C4', 'DATE')
                                  ->setCellValue('D4', 'RECEIVED BY')
                                  ->setCellValue('E4', 'SUPPLIER')
                                  ->setCellValue('F4', 'CONSIGNMENT NO')
                                  ->setCellValue('G4', 'VEHICLE NO')
                                  ->setCellValue('H4', 'TRANSIT NO');

  

$godown_id = $_GET['godown_id'];
$frm_dt = $_GET['frm_dt'];
$to_dt = $_GET['to_dt'];
$date1 = date("Y-m-d", strtotime($frm_dt));
// $to_date = date('Y-m-d');
$date2 = date("Y-m-d", strtotime($to_dt));
  if($godown_id!=""){
  $result9 = mysqli_query($con,"SELECT * FROM prj_inventory WHERE id='$godown_id'");
  $fetch9=mysqli_fetch_object($result9);
  
  }

  if(isset($_GET['godown_id']) && $_GET['godown_id']!="" && $_GET['frm_dt']!="" && $_GET['to_dt']!="")
  {
  $newm = "SELECT y.`fullname` FROM `prj_inventory` x, `mstr_emp` y WHERE x.`id`=$godown_id AND x.`godown_incharge` = y.`id` AND x.`status` ='1'";
  $resm = mysqli_query($con,$newm);
  $fetchs = mysqli_fetch_object($resm);
  if(isset($fetchs->fullname)){
      $str_incharge=$fetchs->fullname;
  }else{
     $str_incharge="Others"; 
  }

  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Godown Name: ($fetch9->inventory_name) Store Incharge:($str_incharge) From Date :($date1) To Date:($date2)");

  }
  else{
  $objPHPExcel->getActiveSheet()->setCellValue('A2', 'No data to show');
  }                         
  }else{
  if(isset($_GET['godown_id']))
    {
    $frm_dt = $_GET['frm_dt'];
    $to_dt = $_GET['to_dt'];
    $date1 = date("Y-m-d", strtotime($frm_dt));
    // $to_date = date('Y-m-d');
    $date2 = date("Y-m-d", strtotime($to_dt));
    $godown_id = $_GET['godown_id'];
    if($godown_id!=""){
    $result9 = mysqli_query($con,"SELECT * FROM prj_inventory WHERE id='$godown_id'");
    $fetch9=mysqli_fetch_object($result9);
    
    }
    $newm = "SELECT y.`fullname` FROM `prj_inventory` x, `mstr_emp` y WHERE x.`id`=$godown_id AND x.`godown_incharge` = y.`id` AND x.`status` ='1'";
    $resm = mysqli_query($con,$newm);
    $fetchs = mysqli_fetch_object($resm);
    if(isset($fetchs->fullname)){
        $str_incharge=$fetchs->fullname;
    }else{
       $str_incharge="Others"; 
    }

    $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Godown Name: ($fetch9->inventory_name) Store Incharge:($str_incharge) From Date :($date1) To Date:($date2)");

    }
    $objPHPExcel->getActiveSheet()->setCellValue('A3', 'No data to show'); 
  }

}

if((isset($_GET['gdwn_vndr_id'])) && (isset($_GET['to_dt_vndr'])) && (isset($_GET['frm_dt_vndr']))){
$filename="prj_material_issue_report4".date("Y-m-d").".xlsx";
$file = fopen($filename,"w");
$sqlquery="";

      $gdwn_vndr_id = $_GET['gdwn_vndr_id'];
      $frm_dt_vndr = $_GET['frm_dt_vndr'];
      $to_dt_vndr = $_GET['to_dt_vndr'];
    
      $sql=mysqli_query($con,"SELECT inventory_name FROM prj_inventory where id='$gdwn_vndr_id'");
      $row= mysqli_fetch_object($sql);

      $sql1="SELECT x.*, y.`fullname`, z.`vendor_name`, x.`resp_prsn_id` , c.`spname` FROM `prj_mtrl_issue` x, `mstr_emp` y, `prj_vendor` z, `prj_subproject` c WHERE x.`godown` = '$gdwn_vndr_id' AND x.`resp_prsn_id` = y.`id` AND x.`vndr_nm`  = z.`id` AND  x.`sp_id` = c.`id` AND DATE(x.`req_date`) BETWEEN '$frm_dt_vndr' AND '$to_dt_vndr'";
      $ftqry=mysqli_query($con,$sql1);

      $count=mysqli_num_rows($ftqry);
      if($count>0){
      $row=5;
      $i = 1;
      while ($fetch= mysqli_fetch_object($ftqry)) {

                $ft_nm = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id = '$fetch->resp_prsn_id' ");
                      $qnm = mysqli_fetch_object($ft_nm);
                      $r_qnm=$qnm->fullname;
                
                
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetch->min_no)
                                    ->setCellValue('C'.$row,$fetch->req_date)
                                    ->setCellValue('D'.$row,$fetch->fullname)
                                    ->setCellValue('E'.$row,$fetch->spname)
                                    ->setCellValue('F'.$row,$fetch->vendor_name)
                                    ->setCellValue('G'.$row,$r_qnm);
      $i++;
      $row++;
    }

    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(30);

    $objPHPExcel->getActiveSheet()->setCellValue('A4', 'Sl. No.')
                                  ->setCellValue('B4', 'MIN NO')
                                  ->setCellValue('C4', 'DATE')
                                  ->setCellValue('D4', 'ISSUED BY')
                                  ->setCellValue('E4', 'SUB-PROJECT')
                                  ->setCellValue('F4', 'VENDOR')
                                  ->setCellValue('G4', 'RECEIVED BY');

  

$gdwn_vndr_id = $_GET['gdwn_vndr_id'];
$frm_dt_vndr = $_GET['frm_dt_vndr'];
$to_dt_vndr = $_GET['to_dt_vndr'];
$date1 = date("Y-m-d", strtotime($frm_dt_vndr));
// $to_date = date('Y-m-d');
$date2 = date("Y-m-d", strtotime($to_dt_vndr));
  if($gdwn_vndr_id!=""){
  $result9 = mysqli_query($con,"SELECT * FROM prj_inventory WHERE id='$gdwn_vndr_id'");
  $fetch9=mysqli_fetch_object($result9);
  
  }

  if(isset($_GET['gdwn_vndr_id']) && $_GET['gdwn_vndr_id']!="" && $_GET['frm_dt_vndr']!="" && $_GET['to_dt_vndr']!="")
  {
  $newm = "SELECT y.`fullname` FROM `prj_inventory` x, `mstr_emp` y WHERE x.`id`=$gdwn_vndr_id AND x.`godown_incharge` = y.`id` AND x.`status` ='1'";
  $resm = mysqli_query($con,$newm);
  $fetchs = mysqli_fetch_object($resm);
  if(isset($fetchs->fullname)){
      $str_incharge=$fetchs->fullname;
  }else{
     $str_incharge="Others"; 
  }

  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Godown Name: ($fetch9->inventory_name) Store Incharge:($str_incharge) From Date :($date1) To Date:($date2)");

  }
  else{
  $objPHPExcel->getActiveSheet()->setCellValue('A2', 'No data to show');
  }                         
  }else{
  if(isset($_GET['gdwn_vndr_id']))
    {
      $frm_dt_vndr = $_GET['frm_dt_vndr'];
      $to_dt_vndr = $_GET['to_dt_vndr'];
      $date1 = date("Y-m-d", strtotime($frm_dt_vndr));
      // $to_date = date('Y-m-d');
      $date2 = date("Y-m-d", strtotime($to_dt_vndr));
    $gdwn_vndr_id = $_GET['gdwn_vndr_id'];
    if($gdwn_vndr_id!=""){
    $result9 = mysqli_query($con,"SELECT * FROM prj_inventory WHERE id='$gdwn_vndr_id'");
    $fetch9=mysqli_fetch_object($result9);
    
    }
    $newm = "SELECT y.`fullname` FROM `prj_inventory` x, `mstr_emp` y WHERE x.`id`=$gdwn_vndr_id AND x.`godown_incharge` = y.`id` AND x.`status` ='1'";
    $resm = mysqli_query($con,$newm);
    $fetchs = mysqli_fetch_object($resm);
    if(isset($fetchs->fullname)){
        $str_incharge=$fetchs->fullname;
    }else{
       $str_incharge="Others"; 
    }

    $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Godown Name: ($fetch9->inventory_name) Store Incharge:($str_incharge) From Date :($date1) To Date:($date2)");

    }
    $objPHPExcel->getActiveSheet()->setCellValue('A3', 'No data to show'); 
  }

}

if((isset($_GET['gdwn_str_id'])) && (isset($_GET['frm_dt_str'])) && (isset($_GET['to_dt_str']))){
$filename="prj_material_issue_report5".date("Y-m-d").".xlsx";
$file = fopen($filename,"w");
$sqlquery="";

      $gdwn_str_id = $_GET['gdwn_str_id'];
      $frm_dt_str = $_GET['frm_dt_str'];
      $to_dt_str = $_GET['to_dt_str'];
    
      $sql=mysqli_query($con,"SELECT inventory_name FROM prj_inventory where id='$gdwn_str_id'");
      $row= mysqli_fetch_object($sql);

      $sql1="SELECT x.*, y.`fullname`, z.`inventory_name` FROM `prj_str_dsptch` x, `mstr_emp` y, `prj_inventory` z WHERE x.`to_str` = '$gdwn_str_id' AND x.`req_by_id` = y.`id` AND x.`to_str`  = z.`id`  AND DATE(x.`req_dt`) BETWEEN '$frm_dt_str' AND '$to_dt_str'";
      $ftqry=mysqli_query($con,$sql1);

      $count=mysqli_num_rows($ftqry);
      if($count>0){
      $row=5;
      $i = 1;
      while ($fetch= mysqli_fetch_object($ftqry)) {

                if($fetch->apv_by)
                {
                $ft_nm = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id = '$fetch->apv_by' ");
                $qnm = mysqli_fetch_object($ft_nm);
                $aprv_by=$qnm->fullname;
                }

                $sql2 = mysqli_query($con,"SELECT inventory_name FROM prj_inventory WHERE id = '$fetch->frm_str' ");
                $qnm2 = mysqli_fetch_object($sql2);
                $rtn_store=$qnm2->inventory_name;
                
                
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetch->req_no)
                                    ->setCellValue('C'.$row,$fetch->req_dt)
                                    ->setCellValue('D'.$row,$aprv_by)
                                    ->setCellValue('E'.$row,$rtn_store)
                                    ->setCellValue('F'.$row,$fetch->fullname)
                                    ->setCellValue('G'.$row,$ftnp->remark);
      $i++;
      $row++;
    }

    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(30);

    $objPHPExcel->getActiveSheet()->setCellValue('A4', 'Sl. No.')
                                  ->setCellValue('B4', 'REQ NO')
                                  ->setCellValue('C4', 'DATE')
                                  ->setCellValue('D4', 'APROVED BY')
                                  ->setCellValue('E4', 'RETURNED STORE')
                                  ->setCellValue('F4', 'RETURNED BY')
                                  ->setCellValue('G4', 'REMARK');

  

$gdwn_str_id = $_GET['gdwn_str_id'];
$frm_dt_str = $_GET['frm_dt_str'];
$to_dt_str = $_GET['to_dt_str'];
$date1 = date("Y-m-d", strtotime($frm_dt_str));
// $to_date = date('Y-m-d');
$date2 = date("Y-m-d", strtotime($to_dt_str));
  if($gdwn_str_id!=""){
  $result9 = mysqli_query($con,"SELECT * FROM prj_inventory WHERE id='$gdwn_str_id'");
  $fetch9=mysqli_fetch_object($result9);
  
  }

  if(isset($_GET['gdwn_str_id']) && $_GET['gdwn_str_id']!="" && $_GET['frm_dt_str']!="" && $_GET['to_dt_str']!="")
  {
  $newm = "SELECT y.`fullname` FROM `prj_inventory` x, `mstr_emp` y WHERE x.`id`=$gdwn_str_id AND x.`godown_incharge` = y.`id` AND x.`status` ='1'";
  $resm = mysqli_query($con,$newm);
  $fetchs = mysqli_fetch_object($resm);
  if(isset($fetchs->fullname)){
      $str_incharge=$fetchs->fullname;
  }else{
     $str_incharge="Others"; 
  }

  $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Godown Name: ($fetch9->inventory_name) Store Incharge:($str_incharge) From Date :($date1) To Date:($date2)");

  }
  else{
  $objPHPExcel->getActiveSheet()->setCellValue('A2', 'No data to show');
  }                         
  }else{
  if(isset($_GET['gdwn_str_id']))
    {
      $frm_dt_str = $_GET['frm_dt_str'];
      $to_dt_str = $_GET['to_dt_str'];
      $date1 = date("Y-m-d", strtotime($frm_dt_str));
      // $to_date = date('Y-m-d');
      $date2 = date("Y-m-d", strtotime($to_dt_str));
    $gdwn_str_id = $_GET['gdwn_str_id'];
    if($gdwn_str_id!=""){
    $result9 = mysqli_query($con,"SELECT * FROM prj_inventory WHERE id='$gdwn_str_id'");
    $fetch9=mysqli_fetch_object($result9);
    
    }
    $newm = "SELECT y.`fullname` FROM `prj_inventory` x, `mstr_emp` y WHERE x.`id`=$gdwn_str_id AND x.`godown_incharge` = y.`id` AND x.`status` ='1'";
    $resm = mysqli_query($con,$newm);
    $fetchs = mysqli_fetch_object($resm);
    if(isset($fetchs->fullname)){
        $str_incharge=$fetchs->fullname;
    }else{
       $str_incharge="Others"; 
    }

    $objPHPExcel->getActiveSheet()->setCellValue('A2', "Displaying Data Of Godown Name: ($fetch9->inventory_name) Store Incharge:($str_incharge) From Date :($date1) To Date:($date2)");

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

