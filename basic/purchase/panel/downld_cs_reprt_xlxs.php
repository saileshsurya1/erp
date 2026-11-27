<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
//require_once('function.php');
 ?>
<?php require_once('../../project/PHPExcel/Classes/PHPExcel.php'); ?>
<?php
$objPHPExcel= new PHPExcel();


if((isset($_GET['type'])) && $_GET['type']==1){
        $filename="cs_report".date("Y-m-d").".xlsx";
        $file = fopen($filename,"w");
        $sqlquery="";
                    
        if(isset($_GET['project_id']) && $_GET['project_id']!=''){
        $project_id=$_GET['project_id'];
        $srch_pct_id="x.prj_id='$project_id'";
        }else{
        $srch_pct_id="1=1";   
        }

        $sql="SELECT x.*,y.`pname`, z.`prj_type` as ptype FROM `prj_rfq` x, `prj_project` y, `mstr_rate_rqst_type` z WHERE x.`prj_id`=y.`id` AND x.`prj_type`= z.`id` AND $srch_pct_id ORDER BY x.`id` DESC";

        $ftqry = mysqli_query($con,$sql);

      $count=mysqli_num_rows($ftqry);
      if($count>0){
      $row=5;
      $i = 1;
      while ($fetch= mysqli_fetch_object($ftqry)) {
        
        $cntqry = mysqli_query($con,"SELECT COUNT(*) as num from `prj_cs_quotation` where `rfq_no` =".$fetch->rfq_no);

        $cntftch = mysqli_fetch_object($cntqry);
        $cntftch_num = $cntftch->num;
            
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetch->rfq_no)
                                    ->setCellValue('C'.$row,$fetch->ptype)
                                    ->setCellValue('D'.$row,$fetch->pname)
                                    ->setCellValue('E'.$row,$cntftch_num);
                                   

        $i++;
        $row++;
        }
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);

        $objPHPExcel->getActiveSheet()->setCellValue('A4', 'S/N')
                                      ->setCellValue('B4', 'RFQ No.')
                                      ->setCellValue('C4', 'Project Type')
                                      ->setCellValue('D4', 'Project')
                                      ->setCellValue('E4', 'No Of Quotations');

  
    if(isset($_GET['project_id']) && $_GET['project_id']!=""){
    $project_id = $_GET['project_id'];
    }else{
    $project_id ="";  
    }

    if($_GET['project_id'] != "" ){
    $objPHPExcel->getActiveSheet()->setCellValue('A1',"Displaying Data Of");
    if($project_id!=""){
    $p_sql="SELECT * FROM prj_project WHERE id='$project_id' AND status='1'";
    $result10 = mysqli_query($con,$p_sql);
    $fetch10=mysqli_fetch_object($result10);
    $objPHPExcel->getActiveSheet()->setCellValue('A2',"Project Name:($fetch10->pname)");

    }
    }
}
else{
    if(isset($_GET['project_id']) && $_GET['project_id']!=""){
    $project_id = $_GET['project_id'];
    }else{
    $project_id ="";  
    }

    if($_GET['project_id'] != ""){
    $objPHPExcel->getActiveSheet()->setCellValue('A1',"Displaying Data Of");
    if($project_id!=""){
    $p_sql="SELECT * FROM prj_project WHERE id='$project_id' AND status='1'";
    $result10 = mysqli_query($con,$p_sql);
    $fetch10=mysqli_fetch_object($result10);
    $objPHPExcel->getActiveSheet()->setCellValue('A2',"Project Name:($fetch10->pname)");

    }
    }

$objPHPExcel->getActiveSheet()->setCellValue('A5', 'No data to show');
}

}

if((isset($_GET['type'])) && $_GET['type']==2){
        $filename="cs_report".date("Y-m-d").".xlsx";
        $file = fopen($filename,"w");
        $sqlquery="";
                    
        if(isset($_GET['project_id']) && $_GET['project_id']!=''){
        $project_id=$_GET['project_id'];
        $srch_pct_id="x.prj_id='$project_id'";
        }else{
        $srch_pct_id="1=1";   
        }

        $rf_qry = mysqli_query($con,"SELECT * FROM `prj_cs_approval` WHERE status='1'");

        // if(mysqli_num_rows($rf_qry) > 0){
        while($mtrl=mysqli_fetch_object($rf_qry)){ 

        $rfq_no_ref[] = $mtrl->rfq_no;
        $rfrn = implode(",",$rfq_no_ref);
         //echo $rfrn;

        } 


        $sql="SELECT x.*,y.`pname`, a.`prj_type` as ptype FROM `prj_rfq` x, `prj_project` y,`prj_cs_quotation` z,`mstr_rate_rqst_type` a WHERE x.`rfq_no`= z.`rfq_no`  AND x.`prj_id`=y.`id` AND $srch_pct_id AND x.`prj_type`= a.`id` AND z.`rfq_no` NOT IN($rfrn) GROUP BY z.`rfq_no` DESC";

        $ftqry = mysqli_query($con,$sql);

      $count=mysqli_num_rows($ftqry);
      if($count>0){
      $row=5;
      $i = 1;
      while ($fetch= mysqli_fetch_object($ftqry)) {
        
        $cntqry = mysqli_query($con,"SELECT COUNT(*) as num from `prj_cs_quotation` where `rfq_no` =".$fetch->rfq_no);

        $cntftch = mysqli_fetch_object($cntqry);
        $cntftch_num = $cntftch->num;
            
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetch->rfq_no)
                                    ->setCellValue('C'.$row,$fetch->ptype)
                                    ->setCellValue('D'.$row,$fetch->pname)
                                    ->setCellValue('E'.$row,$cntftch_num);
                                   

        $i++;
        $row++;
        }
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);

        $objPHPExcel->getActiveSheet()->setCellValue('A4', 'S/N')
                                      ->setCellValue('B4', 'RFQ No.')
                                      ->setCellValue('C4', 'Project Type')
                                      ->setCellValue('D4', 'Project')
                                      ->setCellValue('E4', 'No Of Quotations');

  
    if(isset($_GET['project_id']) && $_GET['project_id']!=""){
    $project_id = $_GET['project_id'];
    }else{
    $project_id ="";  
    }

    if($_GET['project_id'] != "" ){
    $objPHPExcel->getActiveSheet()->setCellValue('A1',"Displaying Data Of");
    if($project_id!=""){
    $p_sql="SELECT * FROM prj_project WHERE id='$project_id' AND status='1'";
    $result10 = mysqli_query($con,$p_sql);
    $fetch10=mysqli_fetch_object($result10);
    $objPHPExcel->getActiveSheet()->setCellValue('A2',"Project Name:($fetch10->pname)");

    }
    }
}
else{
    if(isset($_GET['project_id']) && $_GET['project_id']!=""){
    $project_id = $_GET['project_id'];
    }else{
    $project_id ="";  
    }

    if($_GET['project_id'] != ""){
    $objPHPExcel->getActiveSheet()->setCellValue('A1',"Displaying Data Of");
    if($project_id!=""){
    $p_sql="SELECT * FROM prj_project WHERE id='$project_id' AND status='1'";
    $result10 = mysqli_query($con,$p_sql);
    $fetch10=mysqli_fetch_object($result10);
    $objPHPExcel->getActiveSheet()->setCellValue('A2',"Project Name:($fetch10->pname)");

    }
    }

$objPHPExcel->getActiveSheet()->setCellValue('A5', 'No data to show');
}

}

if((isset($_GET['type'])) && $_GET['type']==3){
        $filename="cs_pend_rprt".date("Y-m-d").".xlsx";
        $file = fopen($filename,"w");
        $sqlquery="";

        if(isset($_GET['project_id']) && $_GET['project_id']!=''){
        $project_id=$_GET['project_id'];
        $srch_pct_id="x.prjct_id='$project_id'";
        }else{
        $srch_pct_id="1=1";   
        }

        if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
        //echo "hii";exit;
        $date1=$_GET['date1'];
        $date2=$_GET['date2'];
        $dtstmt="AND DATE(x.created_on) BETWEEN '$date1' AND '$date2'";
        }else{
        $dtstmt="AND 1=1";
        }

        $sql="SELECT x.*,y.`pname` FROM `prj_cs_approval` x, `prj_project` y  WHERE x.`prjct_id`=y.`id` AND $srch_pct_id $dtstmt AND x.`status`='1' ORDER BY x.`id` DESC";

        $ftqry = mysqli_query($con,$sql);

      $count=mysqli_num_rows($ftqry);
      if($count>0){
      $row=5;
      $i = 1;
      while ($fetch= mysqli_fetch_object($ftqry)) {
        if(($fetch->canceled_flag != 1 && $fetch->apprval_flag == 1 && ($_SESSION['ERP_SESS_ID'] == 16 || $_SESSION['ERP_SESS_ID']==483) ) || ($fetch->canceled_flag != 1 && $fetch->apprval_flag == 2 && ($_SESSION['ERP_SESS_ID'] == 18 || $_SESSION['ERP_SESS_ID']==74) ) || ($fetch->canceled_flag != 1 && $fetch->apprval_flag == 3 && ($_SESSION['ERP_SESS_ID'] == 202 || $_SESSION['ERP_SESS_ID']==74) ) )    {
        $cntqry = mysqli_query($con,"SELECT COUNT(*) as num from `prj_cs_quotation` where `rfq_no` =".$fetch->rfq_no);
        $cntftch = mysqli_fetch_object($cntqry);
        $cntftch_num = $cntftch->num;

        $rfqqry = mysqli_query($con,"SELECT * from `prj_rfq` where `rfq_no` =".$fetch->rfq_no);

        $rfqftch = mysqli_fetch_object($rfqqry);

        $ptypeqry = mysqli_query($con,"SELECT * from `mstr_rate_rqst_type` where `id` =".$rfqftch->prj_type);

        $ptypeftch = mysqli_fetch_object($ptypeqry);
        $ptypeftch_prj_type = $ptypeftch->prj_type;

        if($fetch->canceled_flag != '0'){

        $sts = 'CANCELED';
        }
        else{
        if($fetch->apprval_flag == '1'){

        $sts = 'INITIATED';

        }
        else if($fetch->apprval_flag == '2'){
        $sts = 'CHECKED';
        }
        else if($fetch->apprval_flag == '3'){
        $sts = 'PASSED';
        }
        else{
        $sts = 'APPROVED';
        } }

        if($fetch->canceled_flag != 1){ $apprvl_flag_dt = $fetch->apprvl_flag_dt;}else{ $apprvl_flag_dt = $fetch->canceled_dt;}
            
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetch->id)
                                    ->setCellValue('C'.$row,$fetch->created_on)
                                    ->setCellValue('D'.$row,$cntftch_num)
                                    ->setCellValue('E'.$row,$ptypeftch_prj_type)
                                    ->setCellValue('F'.$row,$fetch->pname)
                                    ->setCellValue('G'.$row,$fetch->rfq_no)
                                    ->setCellValue('H'.$row,$sts)
                                    ->setCellValue('I'.$row,$apprvl_flag_dt);
                                   

            $i++;
            $row++;
            }
        }
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(30);
        $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);

        $objPHPExcel->getActiveSheet()->setCellValue('A4', 'S/N')
                                      ->setCellValue('B4', 'CS No')
                                      ->setCellValue('C4', 'CS Date')
                                      ->setCellValue('D4', 'No. Of Quote')
                                      ->setCellValue('E4', 'Project Type')
                                      ->setCellValue('F4', 'Project')
                                      ->setCellValue('G4', 'RFQ No.')
                                      ->setCellValue('H4', 'Status')
                                      ->setCellValue('I4', 'Date');

  
    if(isset($_GET['project_id']) && $_GET['project_id']!=""){
    $project_id = $_GET['project_id'];
    }else{
    $project_id ="";  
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

    if($_GET['project_id'] != "" || $_GET['date1'] != "" || $_GET['date2'] != ""){
    $objPHPExcel->getActiveSheet()->setCellValue('A1',"Displaying Data Of");
    if($project_id!=""){
    $p_sql="SELECT * FROM prj_project WHERE id='$project_id' AND status='1'";
    $result10 = mysqli_query($con,$p_sql);
    $fetch10=mysqli_fetch_object($result10);
    $objPHPExcel->getActiveSheet()->setCellValue('A2',"Project Name:($fetch10->pname)");

    }
    
    if($_GET['date1'] != "" && $_GET['date2'] != ""){
    
    $objPHPExcel->getActiveSheet()->setCellValue('A3', "From Date: ($date1) To Date: ($date2)"); 
    }
    }
}
else{
    if(isset($_GET['project_id']) && $_GET['project_id']!=""){
    $project_id = $_GET['project_id'];
    }else{
    $project_id ="";  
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

    if($_GET['project_id'] != "" || $_GET['date1'] != "" || $_GET['date2'] != ""){
    $objPHPExcel->getActiveSheet()->setCellValue('A1',"Displaying Data Of");
    if($project_id!=""){
    $p_sql="SELECT * FROM prj_project WHERE id='$project_id' AND status='1'";
    $result10 = mysqli_query($con,$p_sql);
    $fetch10=mysqli_fetch_object($result10);
    $objPHPExcel->getActiveSheet()->setCellValue('A2',"Project Name:($fetch10->pname)");

    }
    
    if($_GET['date1'] != "" && $_GET['date2'] != ""){

    $objPHPExcel->getActiveSheet()->setCellValue('A3', "From Date: ($date1) To Date: ($date2)"); 
    }
    }

$objPHPExcel->getActiveSheet()->setCellValue('A5', 'No data to show');
}

}


if((isset($_GET['type'])) && $_GET['type']==4){

        $filename="all_cs_rprt".date("Y-m-d").".xlsx";
        $file = fopen($filename,"w");
        $sqlquery="";
                    
        if(isset($_GET['project_id']) && $_GET['project_id']!=''){
        $project_id=$_GET['project_id'];
        $srch_pct_id="x.prjct_id='$project_id'";
        }else{
        $srch_pct_id="1=1";   
        }

        if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
        //echo "hii";exit;
        $date1=$_GET['date1'];
        $date2=$_GET['date2'];
        $dtstmt="AND DATE(x.created_on) BETWEEN '$date1' AND '$date2'";
        }else{
        $dtstmt="AND 1=1";
        }

        $sql="SELECT x.*,y.`pname` FROM `prj_cs_approval` x, `prj_project` y WHERE x.`prjct_id`=y.`id` AND $srch_pct_id $dtstmt AND x.`status`='1' ORDER BY x.`id` DESC";

        $ftqry = mysqli_query($con,$sql);

      $count=mysqli_num_rows($ftqry);
      if($count>0){
      $row=5;
      $i = 1;
      while ($fetch= mysqli_fetch_object($ftqry)) {
        
        $cntqry = mysqli_query($con,"SELECT COUNT(*) as num from `prj_cs_quotation` where `rfq_no` =".$fetch->rfq_no);
        $cntftch = mysqli_fetch_object($cntqry);
        $cntftch_num = $cntftch->num;

        $rfqqry = mysqli_query($con,"SELECT * from `prj_rfq` where `rfq_no` =".$fetch->rfq_no);

        $rfqftch = mysqli_fetch_object($rfqqry);

        $ptypeqry = mysqli_query($con,"SELECT * from `mstr_rate_rqst_type` where `id` =".$rfqftch->prj_type);

        $ptypeftch = mysqli_fetch_object($ptypeqry);
        $ptypeftch_prj_type = $ptypeftch->prj_type;

        if($fetch->canceled_flag != '0'){

        $sts = 'CANCELED';
        }
        else{
        if($fetch->apprval_flag == '1'){

        $sts = 'INITIATED';

        }
        else if($fetch->apprval_flag == '2'){
        $sts = 'CHECKED';
        }
        else if($fetch->apprval_flag == '3'){
        $sts = 'PASSED';
        }
        else{
        $sts = 'APPROVED';
        } }

        if($fetch->canceled_flag != 1){ $apprvl_flag_dt = $fetch->apprvl_flag_dt;}else{ $apprvl_flag_dt = $fetch->canceled_dt;}
            
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetch->id)
                                    ->setCellValue('C'.$row,$fetch->created_on)
                                    ->setCellValue('D'.$row,$cntftch_num)
                                    ->setCellValue('E'.$row,$ptypeftch_prj_type)
                                    ->setCellValue('F'.$row,$fetch->pname)
                                    ->setCellValue('G'.$row,$fetch->rfq_no)
                                    ->setCellValue('H'.$row,$sts)
                                    ->setCellValue('I'.$row,$apprvl_flag_dt);
                                   

        $i++;
        $row++;
        }

        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(30);
        $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);

        $objPHPExcel->getActiveSheet()->setCellValue('A4', 'S/N')
                                      ->setCellValue('B4', 'CS No')
                                      ->setCellValue('C4', 'CS Date')
                                      ->setCellValue('D4', 'No. Of Quote')
                                      ->setCellValue('E4', 'Project Type')
                                      ->setCellValue('F4', 'Project')
                                      ->setCellValue('G4', 'RFQ No.')
                                      ->setCellValue('H4', 'Status')
                                      ->setCellValue('I4', 'Date');

  
    if(isset($_GET['project_id']) && $_GET['project_id']!=""){
    $project_id = $_GET['project_id'];
    }else{
    $project_id ="";  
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

    if($_GET['project_id'] != "" || $_GET['date1'] != "" || $_GET['date2'] != ""){
    $objPHPExcel->getActiveSheet()->setCellValue('A1',"Displaying Data Of");
    if($project_id!=""){
    $p_sql="SELECT * FROM prj_project WHERE id='$project_id' AND status='1'";
    $result10 = mysqli_query($con,$p_sql);
    $fetch10=mysqli_fetch_object($result10);
    $objPHPExcel->getActiveSheet()->setCellValue('A2',"Project Name:($fetch10->pname)");

    }
    
    if($_GET['date1'] != "" && $_GET['date2'] != ""){
    
    $objPHPExcel->getActiveSheet()->setCellValue('A3', "From Date: ($date1) To Date: ($date2)"); 
    }
    }
}
else{
    if(isset($_GET['project_id']) && $_GET['project_id']!=""){
    $project_id = $_GET['project_id'];
    }else{
    $project_id ="";  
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

    if($_GET['project_id'] != "" || $_GET['date1'] != "" || $_GET['date2'] != ""){
    $objPHPExcel->getActiveSheet()->setCellValue('A1',"Displaying Data Of");
    if($project_id!=""){
    $p_sql="SELECT * FROM prj_project WHERE id='$project_id' AND status='1'";
    $result10 = mysqli_query($con,$p_sql);
    $fetch10=mysqli_fetch_object($result10);
    $objPHPExcel->getActiveSheet()->setCellValue('A2',"Project Name:($fetch10->pname)");

    }
    
    if($_GET['date1'] != "" && $_GET['date2'] != ""){

    $objPHPExcel->getActiveSheet()->setCellValue('A3', "From Date: ($date1) To Date: ($date2)"); 
    }
    }

$objPHPExcel->getActiveSheet()->setCellValue('A5', 'No data to show');
}

}

if((isset($_GET['type'])) && $_GET['type']==5){

        $filename="all_resp_cs_rprt".date("Y-m-d").".xlsx";
        $file = fopen($filename,"w");
        $sqlquery="";
                    
        if(isset($_GET['project_id']) && $_GET['project_id']!=''){
        $project_id=$_GET['project_id'];
        $srch_pct_id="x.prjct_id='$project_id'";
        }else{
        $srch_pct_id="1=1";   
        }

        if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
        //echo "hii";exit;
        $date1=$_GET['date1'];
        $date2=$_GET['date2'];
        $dtstmt="AND DATE(x.created_on) BETWEEN '$date1' AND '$date2'";
        }else{
        $dtstmt="AND 1=1";
        }

        $sql="SELECT x.*,y.`pname` FROM `prj_cs_cncl_rfrnc` x, `prj_project` y WHERE x.`prjct_id`=y.`id` AND $srch_pct_id $dtstmt AND x.`status`='1' ORDER BY x.`id` DESC";

        $ftqry = mysqli_query($con,$sql);

      $count=mysqli_num_rows($ftqry);
      if($count>0){
      $row=5;
      $i = 1;
      while ($fetch= mysqli_fetch_object($ftqry)) {
        
        $cntqry = mysqli_query($con,"SELECT COUNT(*) as num from `prj_cs_quotation` where `rfq_no` =".$fetch->rfq_no);
        $cntftch = mysqli_fetch_object($cntqry);
        $cntftch_num = $cntftch->num;

        $rfqqry = mysqli_query($con,"SELECT * from `prj_rfq` where `rfq_no` =".$fetch->rfq_no);

        $rfqftch = mysqli_fetch_object($rfqqry);

        $ptypeqry = mysqli_query($con,"SELECT * from `mstr_rate_rqst_type` where `id` =".$rfqftch->prj_type);

        $ptypeftch = mysqli_fetch_object($ptypeqry);
        $ptypeftch_prj_type = $ptypeftch->prj_type;

        if($fetch->canceled_flag != '0'){

        $sts = 'CANCELED';
        }
        else{
        if($fetch->apprval_flag == '1'){

        $sts = 'INITIATED';

        }
        else if($fetch->apprval_flag == '2'){
        $sts = 'CHECKED';
        }
        else if($fetch->apprval_flag == '3'){
        $sts = 'PASSED';
        }
        else{
        $sts = 'APPROVED';
        } }

        if($fetch->canceled_flag != 1){ $apprvl_flag_dt = $fetch->apprvl_flag_dt;}else{ $apprvl_flag_dt = $fetch->canceled_dt;}
            
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetch->id)
                                    ->setCellValue('C'.$row,$fetch->created_on)
                                    ->setCellValue('D'.$row,$cntftch_num)
                                    ->setCellValue('E'.$row,$ptypeftch_prj_type)
                                    ->setCellValue('F'.$row,$fetch->pname)
                                    ->setCellValue('G'.$row,$fetch->rfq_no)
                                    ->setCellValue('H'.$row,$sts)
                                    ->setCellValue('I'.$row,$apprvl_flag_dt);
                                   

        $i++;
        $row++;
        }

        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(30);
        $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);

        $objPHPExcel->getActiveSheet()->setCellValue('A4', 'S/N')
                                      ->setCellValue('B4', 'CS No')
                                      ->setCellValue('C4', 'CS Date')
                                      ->setCellValue('D4', 'No. Of Quote')
                                      ->setCellValue('E4', 'Project Type')
                                      ->setCellValue('F4', 'Project')
                                      ->setCellValue('G4', 'RFQ No.')
                                      ->setCellValue('H4', 'Status')
                                      ->setCellValue('I4', 'Date');

  
    if(isset($_GET['project_id']) && $_GET['project_id']!=""){
    $project_id = $_GET['project_id'];
    }else{
    $project_id ="";  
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

    if($_GET['project_id'] != "" || $_GET['date1'] != "" || $_GET['date2'] != ""){
    $objPHPExcel->getActiveSheet()->setCellValue('A1',"Displaying Data Of");
    if($project_id!=""){
    $p_sql="SELECT * FROM prj_project WHERE id='$project_id' AND status='1'";
    $result10 = mysqli_query($con,$p_sql);
    $fetch10=mysqli_fetch_object($result10);
    $objPHPExcel->getActiveSheet()->setCellValue('A2',"Project Name:($fetch10->pname)");

    }
    
    if($_GET['date1'] != "" && $_GET['date2'] != ""){
    
    $objPHPExcel->getActiveSheet()->setCellValue('A3', "From Date: ($date1) To Date: ($date2)"); 
    }
    }
}
else{
    if(isset($_GET['project_id']) && $_GET['project_id']!=""){
    $project_id = $_GET['project_id'];
    }else{
    $project_id ="";  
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

    if($_GET['project_id'] != "" || $_GET['date1'] != "" || $_GET['date2'] != ""){
    $objPHPExcel->getActiveSheet()->setCellValue('A1',"Displaying Data Of");
    if($project_id!=""){
    $p_sql="SELECT * FROM prj_project WHERE id='$project_id' AND status='1'";
    $result10 = mysqli_query($con,$p_sql);
    $fetch10=mysqli_fetch_object($result10);
    $objPHPExcel->getActiveSheet()->setCellValue('A2',"Project Name:($fetch10->pname)");

    }
    
    if($_GET['date1'] != "" && $_GET['date2'] != ""){

    $objPHPExcel->getActiveSheet()->setCellValue('A3', "From Date: ($date1) To Date: ($date2)"); 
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

