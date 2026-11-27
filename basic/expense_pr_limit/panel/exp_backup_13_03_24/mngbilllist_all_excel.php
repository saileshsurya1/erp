<?php
require_once('../../config.php');
$filename = 'bill_list_all.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.","Ref No.","Invoice No.","Invoice Date","Invoice Amnt","Supplier Company","Supplier Name","Supplier GST No","Supplier Email ID","Supplier Contact No","Organisation","Doc","Invoice Type","State","GSTIN","Created","Status");
fputcsv($file, $column_headers);

    $result = mysqli_query($con,"SELECT * FROM exp_suplr_bill_entry ORDER BY `id` DESC");
  

$total_results = mysqli_num_rows($result);
if ($total_results == 0) // Set For Record Not Found 
{
    $Error_message = "NO RECORDS FOUND.";
}
$sl = 1;
while ($fetch = mysqli_fetch_object($result)) {
  $id=$fetch->id;
    $orgid=$fetch->orgid;
    $doc_path=$eberec->doc_path;
    if($doc_path!='' && $doc_path!=NULL){
      $doclink='<a href="'.$doc_path.'" target="_blank"><img src="images/doc.png" height="20"></a>';
    }else $doclink="";
    $refno=$fetch->refno;
    $invc_no=$fetch->invc_no;
    $suplr_comp_nm=$fetch->suplr_comp_nm;
    $suplr_cnct_nm=$fetch->suplr_cnct_nm;
    $sulpr_gstno=$fetch->sulpr_gstno;
    $sulpr_mail=$fetch->sulpr_mail;
    $suplr_cnct_no=$fetch->suplr_cnct_no;
    $suplr_dt=$fetch->suplr_dt;
    $invc_typ=$fetch->invc_typ;
    $created_by=$fetch->created_by;
    $created_on=$fetch->created_on;
    $ttl_qty=$fetch->ttl_qty;
    $total_amount=$fetch->total_amount;
    $stateid=$fetch->stateid;
    $gstin=$fetch->gstin;
    $status=$fetch->status;
    if($status==0)$stsname='Pending';
    else if($status==3){
    $stsname='Cancelled';
    $invc_no=$fetch->cinvno;
    }else if($status==2)$stsname='Commercial Approved';
    else if($status==1)$stsname='Approved';
    $invdate=date("d-m-Y",strtotime($suplr_dt));
    $crtddate=date("d-m-Y",strtotime($created_on));

   // $companynm=$db->shownamefromidAlt("companynm","fin_local_supplier","id=$suplr_comp_nm");

    $result1 = mysqli_query($con,"SELECT `companynm` FROM fin_local_supplier WHERE `id`='$suplr_comp_nm'");
    $fetch1 = mysqli_fetch_object($result1);
    $result1 = mysqli_query($con,"SELECT `companynm` FROM fin_local_supplier WHERE `id`='$suplr_comp_nm'");
    $fetch1 = mysqli_fetch_object($result1);
    $result2 = mysqli_query($con,"SELECT `organisation` FROM prj_organisation WHERE `id`='$orgid'");
    $fetch2 = mysqli_fetch_object($result2);
    $sqlqwerty=mysqli_query($con,"select sname from `prj_state` where id='$fetch->stateid'");
    $cntstate=mysqli_num_rows($sqlqwerty);
    if($cntstate>0){
      $fetchstate=mysqli_fetch_object($sqlqwerty);
      $state=$fetchstate->sname;
    }else{
      $state="NA";
    }
    $data = array($sl,$refno,$invc_no,$invdate,$total_amount,$fetch1->companynm,$suplr_cnct_nm,$sulpr_gstno,$sulpr_mail,$suplr_cnct_no,$fetch2->organisation,$doclink,$invc_typ,$state,$gstin,$crtddate,$stsname);
    fputcsv($file, $data);
    $sl++;
}
fclose($file);
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");
readfile($filename);
// deleting file
unlink($filename);
exit();
//}
?>