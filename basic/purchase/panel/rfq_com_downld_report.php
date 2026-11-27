<?php
//error_reporting(0);
 require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php    
     
$filename = "rfq_report_sheet.csv";

$file = fopen($filename,"w");
 
$lineData = array("CS Date","No. Of Quote","Project Type","Project","RFQ No.","Status","CS Type","Approval Date");
fputcsv($file,$lineData);

if($_GET['status']==1){
$enqryqry = mysqli_query($con,"SELECT x.*,y.`pname`, z.`rfq_status` FROM `prj_cs_approval` x, `prj_project` y, `prj_rfq` z WHERE x.`prjct_id`=y.`id` AND x.`rfq_no`=z.`rfq_no` AND x.`status`='1' AND z.`rfq_status`='Competitive' ORDER BY x.`id` DESC");
} else{
  $enqryqry = mysqli_query($con,"SELECT x.*,y.`pname`, z.`rfq_status` FROM `prj_cs_approval` x, `prj_project` y, `prj_rfq` z WHERE x.`prjct_id`=y.`id` AND x.`rfq_no`=z.`rfq_no` AND x.`status`='1' AND z.`rfq_status`='Non Competitive' ORDER BY x.`id` DESC");
}

while($fetchp = mysqli_fetch_object($enqryqry)){


$date = $fetchp->created_on;

$dt = new DateTime($date);

$dte = $dt->format('Y-m-d');

$cntqry = mysqli_query($con,"SELECT COUNT(*) as num from `prj_cs_quotation` where `rfq_no` =".$fetchp->rfq_no);

 $cntftch = mysqli_fetch_object($cntqry);

$num = $cntftch->num;

$rfqqry = mysqli_query($con,"SELECT * from `prj_rfq` where `rfq_no` =".$fetchp->rfq_no);

$rfqftch = mysqli_fetch_object($rfqqry);

$ptypeqry = mysqli_query($con,"SELECT * from `mstr_rate_rqst_type` where `id` =".$rfqftch->prj_type);

$ptypeftch = mysqli_fetch_object($ptypeqry);

$ptype = $ptypeftch->prj_type;

if($fetchp->canceled_flag != '0'){



                    $stus = 'CANCELED';

                  }

                  else if($fetchp->rechecked_flag != '0'){



                    $stus = 'RECHECKED';

                  }

else{

    if($fetchp->apprval_flag == '1'){



      $stus = 'INITIATED';



    }

    else if($fetchp->apprval_flag == '2'){

      $stus = 'CHECKED';

    }

    else if($fetchp->apprval_flag == '3'){

      $stus = 'PASSED';

    }

    else{

      $stus = 'APPROVED';

    } }

    if($fetchp->canceled_flag != 1){ $apv_dt = $fetchp->apprvl_flag_dt;}else{ $apv_dt = $fetchp->canceled_dt;}

    $prj_nm = $fetchp->pname;
    $rfq_no = $fetchp->rfq_no;

    $rfq_status = $fetchp->rfq_status;
	
$lineData = array($dte,$num,$ptype,$prj_nm,$rfq_no,$stus,$rfq_status,$apv_dt);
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