<?php 
require_once('../auth.php');
require_once('../config.php'); 
include "dbFun.php";
$db = new Dbfun($con);

$edt = date('Y-m-d');
$edt_b41month=date('Y-m-d', strtotime('-30 day', strtotime($edt)));
$cy = date('Y');
//$empid = $_SESSION['ERP_SESS_ID'];

if(isset($_POST['fromdt']) && $_POST['fromdt']!='' && isset($_POST['todt']) && $_POST['todt']!=''){
    $fromdt=$_POST['fromdt'];
    $todt=$_POST['todt'];
}else{
    $fromdt=$edt_b41month;
    $todt=$edt;	
}
$dtstmt="createddate BETWEEN '$fromdt' AND '$todt'";

if(isset($_POST['srch_org_id']) && $_POST['srch_org_id']!=''){
    $srch_org_id=$_POST['srch_org_id'];
    if($srch_org_id==1000){
       $orgstmt="";
       $organisation="All";
    }else{
       $orgstmt="AND org_id=$srch_org_id";
       $organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$srch_org_id");
    }
}else $orgstmt="";

if(isset($_POST['srch_head']) && $_POST['srch_head']!=''){
    $srch_head=$_POST['srch_head'];    
    if($srch_head==1000){
       $typestmt="";
       $typename="All";
    }else{
       $typestmt="AND type=$srch_head";
       if($srch_head==1)$typename="Supplier";
       else if($srch_head==2)$typename="Vendor";
       else if($srch_head==3)$typename="Transport";
       else if($srch_head==7)$typename="Transport(RCM)";
       else if($srch_head==4)$typename="Debit Note";
       else if($srch_head==5)$typename="Local Supplier";
    }
}else $typestmt="";

if(isset($_POST['srch_prj']) && $_POST['srch_prj']!=''){
    $srch_prj=$_POST['srch_prj'];    
    if($srch_prj==1000){
       $prjstmt="";
       $prjname="All";
    }else{
       $prjstmt="AND prj_id=$srch_prj";
       $prjname=$db->shownamefromidAlt("pname","prj_project","id=$srch_prj");
    }
}else $prjstmt="";

if(isset($_POST['srch_subprj']) && $_POST['srch_subprj']!=''){
    $srch_subprj=$_POST['srch_subprj'];    
    if($srch_subprj==1000){
       $subprjstmt="";
       $subprjname="All";
    }else{
       $subprjstmt="AND sp_id=$srch_subprj";
       $subprjname=$db->shownamefromidAlt("spname","prj_subproject","id=$srch_subprj");
    }
}else $subprjstmt="";

if(isset($_POST['srch_user']) && $_POST['srch_user']!=''){
    $srch_user=$_POST['srch_user'];    
    if($srch_user==1000){
       $userstmt="";
       $username="All";
    }else{
       $userstmt="AND username='$srch_user'";
       $username=$srch_user;
    }
}else $userstmt="";

if(isset($_POST['srch_orst']) && $_POST['srch_orst']!=''){
    $srch_orst=$_POST['srch_orst'];    
    if($srch_orst==1000){
       $orststmt="";
       $orstname="All";
    }else{
       $orststmt="AND orgsid=$srch_orst";
       $orstname=$db->shownamefromidAlt("sname","prj_state","id=$srch_orst");
    }
}else $orststmt="";


$gstres=$db->mysqli->query("SELECT * FROM (
     (SELECT 1 AS type, a.id, a.org_id, a.challan_no AS invoice_no, g.mrn_no, g.mrn_dte, d.supplier_name AS username, NULL AS user_type, MAX(c.igst) AS igst, MAX(c.cgst) AS cgst, MAX(c.sgst) AS sgst,
     SUM(c.igstamnt) as totigst, SUM(c.cgstamnt) AS totcgst, SUM(c.sgstamnt) AS totsgst, b.billed_tcs AS tcs, 
     CASE WHEN a.is_tcs=1 THEN b.billed_tot 
     ELSE SUM(c.totl) 
     END AS invamnt, SUM(c.total) AS taxableamnt, SUM(c.gstamnt) AS ipgst, a.challan_dt AS createddate, 'Supplier' AS invtype, a.po_no, NULL AS jobid, e.prj_id, e.sp_id, d.sup_tin_no AS gstno, f.sid AS orgsid 
     FROM fin_inv_proc_supplier a 
     RIGHT JOIN fin_inv_proc_supplier_tcs b ON a.id=b.sup_id 
     RIGHT JOIN fin_inv_proc_meterial c ON a.id=c.inv_supplier_id
     LEFT JOIN prj_supplier d ON a.suplr_id=d.id 
     LEFT JOIN prj_po_order e ON a.po_no=e.po_no
     LEFT JOIN pur_address f ON e.bill_addrss_id=f.id
     LEFT JOIN prj_mrn g ON g.inv_no=a.challan_no 
     WHERE a.status=3 AND a.challan_no!='' AND g.suplr_name_id=a.suplr_id AND g.status='1' AND g.is_cancel='0' AND g.is_supplier_assign='1' AND g.mrn_status='3' GROUP BY type, a.id)

     UNION ALL
     (SELECT 2 AS type, a.id, a.org, a.invno AS invoice_no, NULL AS mrn_no, NULL AS mrn_dte, c.vendor_name AS username, NULL AS user_type, MAX(b.igst), MAX(b.cgst), MAX(b.sgst), SUM(b.igstamnt) as totigst, SUM(b.cgstamnt) AS totcgst, SUM(b.sgstamnt) AS totsgst, NULL AS tcs, SUM(b.totl) AS invamnt, SUM(b.amnt) AS taxableamnt, (SUM(b.igstamnt)+SUM(b.cgstamnt)+SUM(b.sgstamnt)) AS ipgst, a.userdt AS createddate, a.invtype, NUll AS po_no, a.joborder AS jobid, a.projnm AS prj_id, b.subproj AS sp_id, c.tin_no AS gstno, d.sid AS orgsid FROM fin_voucher a RIGHT JOIN fin_voucher_details b ON a.id=b.voucher_id LEFT JOIN prj_vendor c ON a.vendornm=c.id LEFT JOIN pur_address d ON (a.org=d.org_id AND a.billstate=d.sid AND d.addrss_type='Billing Address') WHERE a.status=1 GROUP BY type, a.id)

     UNION ALL
     (SELECT 3 AS type, a.id, a.org, a.invno AS invoice_no, NULL AS mrn_no, NULL AS mrn_dte, c.transport_name AS username, NULL AS user_type, MAX(b.igst), MAX(b.cgst), MAX(b.sgst), SUM(b.igstamnt) as totigst, SUM(b.cgstamnt) AS totcgst, SUM(b.sgstamnt) AS totsgst, NULL AS tcs, SUM(b.totalamnt) AS invamnt, SUM(b.amnt) AS taxableamnt, (SUM(b.igstamnt)+SUM(b.cgstamnt)+SUM(b.sgstamnt)) AS ipgst, a.userdate AS createddate, 'Transporter' AS invtype, NUll AS po_no, NULL AS jobid, a.project, a.subproj, c.gstin AS gstno, d.sid AS orgsid  
     FROM transport_entry a 
     RIGHT JOIN transport_details b ON a.id=b.trans_inv_id
     RIGHT JOIN prj_transport c ON a.transporter=c.id
     LEFT JOIN pur_address d ON (a.org=d.org_id AND a.billstate=d.sid AND d.addrss_type='Billing Address')
     WHERE a.status=3 AND a.is_rcm_applicable='0' GROUP BY type, a.id)

     UNION ALL
     (SELECT 7 AS type, a.id, a.org, a.invno AS invoice_no, NULL AS mrn_no, NULL AS mrn_dte, c.transport_name AS username, c.bilstate AS user_type, MAX(b.igst), MAX(b.cgst), MAX(b.sgst), SUM(b.igstamnt) as totigst, SUM(b.cgstamnt) AS totcgst, SUM(b.sgstamnt) AS totsgst, NULL AS tcs, SUM(b.totalamnt) AS invamnt, SUM(b.amnt) AS taxableamnt, ((5/100)*SUM(b.amnt)) AS ipgst, a.userdate AS createddate, 'Transporter(RCM)' AS invtype, NUll AS po_no, NULL AS jobid, a.project, a.subproj, c.gstin AS gstno, a.billstate AS orgsid  
     FROM transport_entry a 
     RIGHT JOIN transport_details b ON a.id=b.trans_inv_id
     RIGHT JOIN prj_transport c ON a.transporter=c.id
     WHERE a.status=3 AND a.is_rcm_applicable='1' GROUP BY type, a.id)

     UNION ALL
     (SELECT 4 AS type, b.id, b.org_id, b.debit_note_no AS invoice_no, b.inv_id AS mrn_no, NULL AS mrn_dte, b.user_id AS username, b.user_type, MAX(c.igst), MAX(c.cgst), MAX(c.sgst), NULL as totigst, NULL AS totcgst, NULL AS totsgst, NULL AS tcs, (b.total_amt * -1) AS invamnt, (SUM(c.ret_qty_amt) * -1) AS taxableamnt, (SUM(c.ret_qty_amt)-b.total_amt) AS ipgst, b.return_date AS createddate, 'Debit Note' AS invtype, NUll AS po_no, NULL AS jobid, b.prj_id, b.sub_prj_id, NULL AS gstno, NULL AS orgsid FROM debit_notes b RIGHT JOIN debit_note_items c ON b.id=c.debitnote_id WHERE b.status=1 GROUP BY type, b.id)

     UNION ALL
     (SELECT 5 AS type, a.id, a.orgid, a.invc_no, NULL AS mrn_no, NULL AS mrn_dte, b.companynm AS username, NULL AS user_type, MAX(c.igstprcnt) AS igst, MAX(c.cgstprcnt) AS cgst, MAX(c.sgstprcnt) AS sgst, SUM(c.igstamnt) as totigst, SUM(c.cgstamnt) AS totcgst, SUM(c.sgstamnt) AS totsgst, NULL AS tcs, a.total_amount AS invamnt, SUM(c.amount) AS taxableamnt, SUM(c.ttlgstamnt) AS ipgst, a.suplr_dt AS createddate, 'Local Supplier' AS invtype, NUll AS po_no, NULL AS jobid, c.prj, c.prj_sub, b.gstin AS gstno, a.stateid AS orgsid FROM exp_suplr_bill_entry a LEFT JOIN fin_local_supplier b ON a.suplr_comp_nm=b.id RIGHT JOIN exp_splrbill_amount_dtl c ON c.splrbllentryid=a.id WHERE a.invc_no!='' AND a.status='1' GROUP BY type, a.id)
) results
WHERE $dtstmt $orgstmt $typestmt $prjstmt $subprjstmt $userstmt $orststmt AND ipgst!=0 ORDER BY createddate ASC");
$gstcnt=$gstres->num_rows;


//==================filter query=======================
    $gstFiltres=$db->mysqli->query("SELECT * FROM (
         (SELECT 1 AS type, a.id, a.org_id, a.challan_no AS invoice_no, g.mrn_no, g.mrn_dte, d.supplier_name AS username, NULL AS user_type, MAX(c.igst) AS igst, MAX(c.cgst) AS cgst, MAX(c.sgst) AS sgst,
     SUM(c.igstamnt) as totigst, SUM(c.cgstamnt) AS totcgst, SUM(c.sgstamnt) AS totsgst, b.billed_tcs AS tcs, 
     CASE WHEN a.is_tcs=1 THEN b.billed_tot 
     ELSE SUM(c.totl) 
     END AS invamnt, SUM(c.total) AS taxableamnt, SUM(c.gstamnt) AS ipgst, a.challan_dt AS createddate, 'Supplier' AS invtype, a.po_no, NULL AS jobid, e.prj_id, e.sp_id, d.sup_tin_no AS gstno, f.sid AS orgsid 
     FROM fin_inv_proc_supplier a 
     RIGHT JOIN fin_inv_proc_supplier_tcs b ON a.id=b.sup_id 
     RIGHT JOIN fin_inv_proc_meterial c ON a.id=c.inv_supplier_id
     LEFT JOIN prj_supplier d ON a.suplr_id=d.id 
     LEFT JOIN prj_po_order e ON a.po_no=e.po_no
     LEFT JOIN pur_address f ON e.bill_addrss_id=f.id
     LEFT JOIN prj_mrn g ON g.inv_no=a.challan_no 
     WHERE a.status=3 AND a.challan_no!='' AND g.suplr_name_id=a.suplr_id AND g.status='1' AND g.is_cancel='0' AND g.is_supplier_assign='1' AND g.mrn_status='3' GROUP BY type, a.id)

     UNION ALL
     (SELECT 2 AS type, a.id, a.org, a.invno AS invoice_no, NULL AS mrn_no, NULL AS mrn_dte, c.vendor_name AS username, NULL AS user_type, MAX(b.igst), MAX(b.cgst), MAX(b.sgst), SUM(b.igstamnt) as totigst, SUM(b.cgstamnt) AS totcgst, SUM(b.sgstamnt) AS totsgst, NULL AS tcs, SUM(b.totl) AS invamnt, SUM(b.amnt) AS taxableamnt, (SUM(b.igstamnt)+SUM(b.cgstamnt)+SUM(b.sgstamnt)) AS ipgst, a.userdt AS createddate, a.invtype, NUll AS po_no, a.joborder AS jobid, a.projnm AS prj_id, b.subproj AS sp_id, c.tin_no AS gstno, d.sid AS orgsid FROM fin_voucher a RIGHT JOIN fin_voucher_details b ON a.id=b.voucher_id LEFT JOIN prj_vendor c ON a.vendornm=c.id LEFT JOIN pur_address d ON (a.org=d.org_id AND a.billstate=d.sid AND d.addrss_type='Billing Address') WHERE a.status=1 GROUP BY type, a.id)

     UNION ALL
     (SELECT 3 AS type, a.id, a.org, a.invno AS invoice_no, NULL AS mrn_no, NULL AS mrn_dte, c.transport_name AS username, NULL AS user_type, MAX(b.igst), MAX(b.cgst), MAX(b.sgst), SUM(b.igstamnt) as totigst, SUM(b.cgstamnt) AS totcgst, SUM(b.sgstamnt) AS totsgst, NULL AS tcs, SUM(b.totalamnt) AS invamnt, SUM(b.amnt) AS taxableamnt, (SUM(b.igstamnt)+SUM(b.cgstamnt)+SUM(b.sgstamnt)) AS ipgst, a.userdate AS createddate, 'Transporter' AS invtype, NUll AS po_no, NULL AS jobid, a.project, a.subproj, c.gstin AS gstno, d.sid AS orgsid  
     FROM transport_entry a 
     RIGHT JOIN transport_details b ON a.id=b.trans_inv_id
     RIGHT JOIN prj_transport c ON a.transporter=c.id
     LEFT JOIN pur_address d ON (a.org=d.org_id AND a.billstate=d.sid AND d.addrss_type='Billing Address')
     WHERE a.status=3 AND a.is_rcm_applicable='0' GROUP BY type, a.id)

     UNION ALL
     (SELECT 7 AS type, a.id, a.org, a.invno AS invoice_no, NULL AS mrn_no, NULL AS mrn_dte, c.transport_name AS username, c.bilstate AS user_type, MAX(b.igst), MAX(b.cgst), MAX(b.sgst), SUM(b.igstamnt) as totigst, SUM(b.cgstamnt) AS totcgst, SUM(b.sgstamnt) AS totsgst, NULL AS tcs, SUM(b.totalamnt) AS invamnt, SUM(b.amnt) AS taxableamnt, ((5/100)*SUM(b.amnt)) AS ipgst, a.userdate AS createddate, 'Transporter(RCM)' AS invtype, NUll AS po_no, NULL AS jobid, a.project, a.subproj, c.gstin AS gstno, a.billstate AS orgsid  
     FROM transport_entry a 
     RIGHT JOIN transport_details b ON a.id=b.trans_inv_id
     RIGHT JOIN prj_transport c ON a.transporter=c.id
     WHERE a.status=3 AND a.is_rcm_applicable='1' GROUP BY type, a.id)

     UNION ALL
     (SELECT 4 AS type, b.id, b.org_id, b.debit_note_no AS invoice_no, b.inv_id AS mrn_no, NULL AS mrn_dte, b.user_id AS username, b.user_type, MAX(c.igst), MAX(c.cgst), MAX(c.sgst), NULL as totigst, NULL AS totcgst, NULL AS totsgst, NULL AS tcs, (b.total_amt * -1) AS invamnt, (SUM(c.ret_qty_amt) * -1) AS taxableamnt, (SUM(c.ret_qty_amt)-b.total_amt) AS ipgst, b.return_date AS createddate, 'Debit Note' AS invtype, NUll AS po_no, NULL AS jobid, b.prj_id, b.sub_prj_id, NULL AS gstno, NULL AS orgsid FROM debit_notes b RIGHT JOIN debit_note_items c ON b.id=c.debitnote_id WHERE b.status=1 GROUP BY type, b.id)

     UNION ALL
     (SELECT 5 AS type, a.id, a.orgid, a.invc_no, NULL AS mrn_no, NULL AS mrn_dte, b.companynm AS username, NULL AS user_type, MAX(c.igstprcnt) AS igst, MAX(c.cgstprcnt) AS cgst, MAX(c.sgstprcnt) AS sgst, SUM(c.igstamnt) as totigst, SUM(c.cgstamnt) AS totcgst, SUM(c.sgstamnt) AS totsgst, NULL AS tcs, a.total_amount AS invamnt, SUM(c.amount) AS taxableamnt, SUM(c.ttlgstamnt) AS ipgst, a.suplr_dt AS createddate, 'Local Supplier' AS invtype, NUll AS po_no, NULL AS jobid, c.prj, c.prj_sub, b.gstin AS gstno, a.stateid AS orgsid FROM exp_suplr_bill_entry a LEFT JOIN fin_local_supplier b ON a.suplr_comp_nm=b.id RIGHT JOIN exp_splrbill_amount_dtl c ON c.splrbllentryid=a.id WHERE a.invc_no!='' AND a.status='1' GROUP BY type, a.id)
    ) results
    WHERE $dtstmt $orgstmt $typestmt AND ipgst!=0 ORDER BY createddate ASC");
//==================filter query=======================

$prjarray=array();
$subprjarray=array();
$userarray=array();
$orgstarray=array();
while($gstdata=$gstFiltres->fetch_assoc()){
    $type=$gstdata['type'];
    $user_type=$gstdata['user_type'];
    $username=$gstdata['username'];
    if($type==4){
        if($user_type==1)$userarray[$username]=ucwords(strtolower($db->shownamefromidAlt("supplier_name","prj_supplier","id=$username")));
        else if($user_type==2)$userarray[$username]=ucwords(strtolower($db->shownamefromidAlt("vendor_name","prj_vendor","id=$username")));
        else if($user_type==3)$userarray[$username]=ucwords(strtolower($db->shownamefromidAlt("transport_name","prj_transport","id=$username")));
        //$username=ucwords(strtolower($username));
    }else $userarray[$username]=ucwords(strtolower($username));
    $prj_id=$gstdata['prj_id'];
    $sp_id=$gstdata['sp_id'];
    $orgsid=$gstdata['orgsid'];
    
    $prjarray[$prj_id]=$db->shownamefromidAlt("pname","prj_project","id=$prj_id");
    $subprjarray[$sp_id]=ucwords(strtolower($db->shownamefromidAlt("spname","prj_subproject","id=$sp_id")));
    $orgstarray[$orgsid]=$db->shownamefromidAlt("sname","prj_state","id=$orgsid");
}
$prjarray=array_filter(array_unique($prjarray));
$subprjarray=array_filter(array_unique($subprjarray));
$userarray=array_filter(array_unique($userarray));
$orgstarray=array_filter(array_unique($orgstarray));
asort($prjarray);
asort($subprjarray);
asort($userarray);
asort($orgstarray);


//=========total=============
    $tot_taxableamnt=0;
    $tot_invamnt=0;
    $tot_igst18=0;
    $tot_igst28=0;
    $tot_igst5=0;
    $tot_igst12=0;
    $tot_cgst14=0;
    $tot_cgst25=0;
    $tot_cgst9=0;
    $tot_cgst6=0;
    $tot_cgst15=0;
    $tot_sgst14=0;
    $tot_sgst25=0;
    $tot_sgst9=0;
    $tot_sgst6=0;
    $tot_sgst15=0;
    while($gstdtl=$gstres->fetch_assoc()){
        $tot_taxableamnt+=$gstdtl['taxableamnt'];
        $tot_invamnt+=$gstdtl['invamnt'];

        $type=$gstdtl['type'];
        $user_type=$gstdtl['user_type'];
        $ipgst=$gstdtl['ipgst'];
        $igst=$gstdtl['igst'];
        $cgst=$gstdtl['cgst'];
        $sgst=$gstdtl['sgst'];
        $totigst=$gstdtl['totigst'];
        $totcgst=$gstdtl['totcgst'];
        $totsgst=$gstdtl['totsgst'];
        if($type==4){
            if($igst>0)$totigst=$ipgst;
            else if($cgst>0){
                $totcgst=$totsgst=$ipgst/2;
            }
        }else if($type==7){
            if($user_type==$orgsid)$gsttype=2;
            else $gsttype=1;
            if($gsttype==1){
                $totigst=$ipgst;
                $igst=5;
            }else if($gsttype==2){
                $totcgst=$totsgst=$ipgst/2;
                $cgst=$sgst=2.5;
            }
            $tot_invamnt+=$ipgst;
        }                                                       

        if($igst==18)$tot_igst18+=$totigst;
        if($igst==28)$tot_igst28+=$totigst;
        if($igst==5)$tot_igst5+=$totigst;
        if($igst==12)$tot_igst12+=$totigst;
        if($cgst==14)$tot_cgst14+=$totcgst;
        if($cgst==2.5)$tot_cgst25+=$totcgst;
        if($cgst==9)$tot_cgst9+=$totcgst;
        if($cgst==6)$tot_cgst6+=$totcgst;
        if($cgst==1.5)$tot_cgst15+=$totcgst;

        if($sgst==14)$tot_sgst14+=$totsgst;
        if($sgst==2.5)$tot_sgst25+=$totsgst;
        if($sgst==9)$tot_sgst9+=$totsgst;
        if($sgst==6)$tot_sgst6+=$totsgst;
        if($sgst==1.5)$tot_sgst15+=$totsgst;
    }
    $tot_taxableamnt=number_format((float)$tot_taxableamnt, 2, '.', '');
    $tot_igst18=number_format((float)$tot_igst18, 2, '.', '');
    $tot_igst28=number_format((float)$tot_igst28, 2, '.', '');
    $tot_igst5=number_format((float)$tot_igst5, 2, '.', '');
    $tot_igst12=number_format((float)$tot_igst12, 2, '.', '');
    $tot_cgst14=number_format((float)$tot_cgst14, 2, '.', '');
    $tot_sgst14=number_format((float)$tot_sgst14, 2, '.', '');
    $tot_cgst25=number_format((float)$tot_cgst25, 2, '.', '');
    $tot_sgst25=number_format((float)$tot_sgst25, 2, '.', '');
    $tot_cgst9=number_format((float)$tot_cgst9, 2, '.', '');
    $tot_sgst9=number_format((float)$tot_sgst9, 2, '.', '');
    $tot_cgst6=number_format((float)$tot_cgst6, 2, '.', '');
    $tot_sgst6=number_format((float)$tot_sgst6, 2, '.', '');
    $tot_cgst15=number_format((float)$tot_cgst15, 2, '.', '');
    $tot_sgst15=number_format((float)$tot_sgst15, 2, '.', '');
    $tot_invamnt=number_format((float)$tot_invamnt, 2, '.', '');
//=========total=============
$gstres->data_seek(0);


$orgres=$db->getRecordsfromDatabase("id,organisation","prj_organisation","id>0","","");
//$headres=$db->getRecordsfromDatabase("id,subtypenm","fin_grouping_subtype","grptypnm=5","","");
//$custres=$db->getRecordsfromDatabase("id,companynm","fin_customers","id IN(SELECT DISTINCT(cust_id) FROM credit_notes)","","");
?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>GST Input Register : Suryam Group</title>
      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <link href="../css/timeline.css" rel="stylesheet">
      <link href="../css/startmin.css" rel="stylesheet">
      <link href="../css/morris.css" rel="stylesheet">
      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css"> 

      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
      <link rel="shortcut icon" href="images/favicon.png" />
      <link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
      <script src="../js/jquery.min.js"></script>
      <!-- <script src="https://code.jquery.com/jquery-1.12.4.min.js"></script> -->
      <script src="../js/bootstrap.min.js"></script>
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <script type="text/javascript" src="../calendar/datepicker.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
      <script src="../js/clock.js" type="text/javascript"></script>
      <!-- Data tables-->
          <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
        <!-- datatable end -->
      <!-- date picker -->
      <link href="https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css" rel="stylesheet">
      <script src="https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>
      <!-- date picker -->
      <style type="text/css">
         td{
         font-weight: normal;
         }
         .alright{text-align: right;}
         .input-sm { padding: 5px 3px; }
         .form-group { margin-bottom: 0px; }
         #example_filter{display: none;}
         input, select { color: dimgray; }
      </style>
      <script>
         $(document).ready(function() { 
           startclock ();
         });
         if ( window.history.replaceState ) {
             window.history.replaceState( null, null, window.location.href );
         }


      </script>
   </head>
   <body>
        <?php include("../includes/loader.php"); ?>
        <div id="loader" style="display:none;"></div><div id="pageoverlay" style="display:none;"></div>
        <div id="wrapper">
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
                <?php require_once('../header.php'); // include Header Portion ?>
                <?php require_once('../menu.php');  ?>
            </nav>
            <div id="page-wrapper">
                <section class="top-sec">
                    <div class="row pt-2">
                        <div class="col-lg-10">
                            <h4 class="float-left"><b>GST Input Register</b></h4>
                        </div>
                        <div class="col-lg-2"></div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12 col-md-12">
                            <div class="panel panel-default">
                                <div class="panel-heading" style="padding: 5px 15px;">
                                   <form id="filterform" method="POST" action="">
                                      <div class="row">
                                         <div class="col-md-1 col-xs-6">
                                            <div class="form-group">
                                                <label for="date">From Date</label>
                                                <input type="text" name="fromdt" id="fromdt" class="form-control input-sm dtt" value="<?=$fromdt?>" readonly placeholder="Select Date">
                                            </div>
                                         </div>
                                         <div class="col-md-1 col-xs-6">
                                            <div class="form-group">
                                               <label for="date">To Date</label>
                                               <input type="text" name="todt" id="todt" class="form-control input-sm dtt" value="<?=$todt?>" readonly placeholder="Select Date">
                                            </div>
                                         </div>
                                         <div class="col-md-2 col-xs-6">
                                            <div class="form-group">
                                               <label>Organisation</label>
                                                <select class="form-control input-sm" name="srch_org_id" id="srch_org_id" onchange="subform()">
                                                    <option value="1000">All</option>
                                                    <?php while($orgrec=$orgres->fetch_assoc()){
                                                        if($srch_org_id==$orgrec['id'])$sell='selected';
                                                        else $sell='';
                                                        ?>
                                                        <option value="<?=$orgrec['id']?>" <?=$sell?>><?=$orgrec['organisation']?></option>
                                                    <?php } ?>
                                               </select>
                                            </div>
                                         </div>
                                         <div class="col-md-1 col-xs-6">
                                            <div class="form-group">
                                               <label>Type</label>
                                               <select class="form-control input-sm" name="srch_head" id="srch_head" onchange="subform()">
                                                    <option value="1000" <?php if($srch_head==1000)echo'selected'; ?>>All</option>
                                                    <option value="1" <?php if($srch_head==1)echo'selected'; ?>>Supplier</option>
                                                    <option value="2" <?php if($srch_head==2)echo'selected'; ?>>Vendor</option>
                                                    <option value="3" <?php if($srch_head==3)echo'selected'; ?>>Transport</option>
                                                    <option value="7" <?php if($srch_head==7)echo'selected'; ?>>Transport(RCM)</option>
                                                    <option value="4" <?php if($srch_head==4)echo'selected'; ?>>Debit Note</option>
                                                    <option value="5" <?php if($srch_head==5)echo'selected'; ?>>Local Supplier</option>
                                                </select>
                                            </div>
                                         </div>
                                        <div class="col-md-2 col-xs-6">
                                            <div class="form-group">
                                                <label>Project</label>
                                                <select class="form-control input-sm" name="srch_prj" id="srch_prj" onchange="subform()">
                                                    <option value="1000">All</option>
                                                    <?php foreach($prjarray AS $prjkey => $prjval){
                                                        if($srch_prj==$prjkey)$sell='selected';
                                                        else $sell='';
                                                        ?>
                                                        <option value="<?=$prjkey?>" <?=$sell?>><?=$prjval?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-1 col-xs-6">
                                            <div class="form-group">
                                                <label>Sub Project</label>
                                                <select class="form-control input-sm" name="srch_subprj" id="srch_subprj" onchange="subform()">
                                                    <option value="1000">All</option>
                                                    <?php foreach($subprjarray AS $sbprjkey => $sbprjval){
                                                        if($srch_subprj==$sbprjkey)$sell='selected';
                                                        else $sell='';
                                                        ?>
                                                        <option value="<?=$sbprjkey?>" <?=$sell?>><?=$sbprjval?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-xs-6">
                                            <div class="form-group">
                                                <label>Party Name</label>
                                                <select class="form-control input-sm" name="srch_user" id="srch_user" onchange="subform()">
                                                    <option value="1000">All</option>
                                                    <?php foreach($userarray AS $userkey => $userval){
                                                        if($srch_user==$userkey)$sell='selected';
                                                        else $sell='';
                                                        ?>
                                                        <option value="<?=$userkey?>" <?=$sell?>><?=$userval?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-1 col-xs-6">
                                            <div class="form-group">
                                                <label>State</label>
                                                <select class="form-control input-sm" name="srch_orst" id="srch_orst" onchange="subform()">
                                                    <option value="1000">All</option>
                                                    <?php foreach($orgstarray AS $orgstkey => $orgstval){
                                                        if($srch_orst==$orgstkey)$sell='selected';
                                                        else $sell='';
                                                        ?>
                                                        <option value="<?=$orgstkey?>" <?=$sell?>><?=$orgstval?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-1 col-xs-6" style="margin-top: 20px;">
                                            <div class="form-group text-center">
                                                <?php if($gstcnt>0){ ?>
                                                    <input type="hidden" name="action" value="gstreg_exp2csv">
                                                    <button onclick="export2csv()" class="btn btn-sm btn-primary">Download</button>
                                                <?php } ?>
                                            </div>
                                        </div>

                                         <!-- <div class="col-md-1 col-xs-6" style="margin-top: 20px;">
                                            <div class="form-group text-center">
                                               <?php if($gstcnt>0){ ?>
                                                  <button onclick="printlist()" class="btn btn-sm btn-warning"><i class="fa fa-print"></i> Print</button>
                                               <?php } ?>
                                            </div>
                                         </div> -->
                                      </div>
                                   </form>
                                </div>                            
                                <div class="panel-body p-3" id="divtoprint2">
                                    <div class="table-responsive" style="height:370px;">
                                        <table class="table table-hover table-bordered " id="example">
                                            <thead>
                                                <tr class="warning">
                                                    <td colspan="7" align="right"><strong>Total</strong></td>
                                                    <td align="right"><strong><?=$tot_taxableamnt?></strong></td>
                                                    <td align="right"><strong><?=$tot_igst18?></strong></td>
                                                    <td align="right"><strong><?=$tot_igst28?></strong></td>
                                                    <td align="right"><strong><?=$tot_igst5?></strong></td>
                                                    <td align="right"><strong><?=$tot_igst12?></strong></td>
                                                    <td align="right"><strong><?=$tot_cgst14?></strong></td>
                                                    <td align="right"><strong><?=$tot_sgst14?></strong></td>
                                                    <td align="right"><strong><?=$tot_cgst25?></strong></td>
                                                    <td align="right"><strong><?=$tot_sgst25?></strong></td>
                                                    <td align="right"><strong><?=$tot_cgst9?></strong></td>
                                                    <td align="right"><strong><?=$tot_sgst9?></strong></td>
                                                    <td align="right"><strong><?=$tot_cgst6?></strong></td>
                                                    <td align="right"><strong><?=$tot_sgst6?></strong></td>
                                                    <td align="right"><strong><?=$tot_cgst15?></strong></td>
                                                    <td align="right"><strong><?=$tot_sgst15?></strong></td>
                                                    <td colspan="2"></td>
                                                    <td align="right"><strong><?=$tot_invamnt?></strong></td>
                                                    <td colspan="10"></td>
                                                </tr>
                                                <tr class="success">
                                                   <th>S/N</th>
                                                   <th>Organisation</th>
                                                   <th>Invoice Date</th>
                                                   <th>Invoice No</th>
                                                   <th>Party Name</th>
                                                   <th>Party GSTIN</th>
                                                   <th>Voucher Type</th>
                                                   <th>Basic</th>
                                                   <th>IGST 18%</th>
                                                   <th>IGST 28%</th>
                                                   <th>IGST 5%</th>
                                                   <th>IGST 12%</th>
                                                   <th>CGST 14%</th>
                                                   <th>SGST 14%</th>
                                                   <th>CGST 2.5%</th>
                                                   <th>SGST 2.5%</th>
                                                   <th>CGST 9%</th>
                                                   <th>SGST 9%</th>
                                                   <th>CGST 6%</th>
                                                   <th>SGST 6%</th>
                                                   <th>CGST 1.5%</th>
                                                   <th>SGST 1.5%</th>
                                                   <th>TCS 0.1%</th>
                                                   <th>Other Charges</th>
                                                   <th>Total</th>
                                                   <th>State</th>
                                                   <th>Organisation GSTIN</th>
                                                   <th>Project</th>
                                                   <th>Sub Project</th>
                                                   <th>PO/JO No.</th>
                                                   <th>PO/JO Date</th>
                                                   <th>PO/JO Value</th>
                                                   <th>MRN No.</th>
                                                   <th>MRN Date</th>
                                                   <th>GSTR 2B Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                   if($gstcnt>0){
                                                   	$slno=0;
                                                    //print_r($gstres2);exit();
                                                   	while($gstrec=$gstres->fetch_assoc()){
                                                        $slno++;
                                                        $id=$gstrec['id'];
                                                        $type=$gstrec['type'];
                                                        $org_id=$gstrec['org_id'];
                                                        $createddate=$gstrec['createddate'];
                                                        $invoice_no=$gstrec['invoice_no'];
                                                        $username=$gstrec['username'];
                                                        $user_type=$gstrec['user_type'];
                                                        $gstno=$gstrec['gstno'];
                                                        $ipgst=$gstrec['ipgst'];

                                                        $igst=$gstrec['igst'];
                                                        $cgst=$gstrec['cgst'];
                                                        $sgst=$gstrec['sgst'];
                                                        $totigst=$gstrec['totigst'];
                                                        $totcgst=$gstrec['totcgst'];
                                                        $totsgst=$gstrec['totsgst'];
                                                        $orgsid=$gstrec['orgsid'];
                                                        $invamnt=$gstrec['invamnt'];

                                                        if($type==4){
                                                            $inv_id=$gstrec['mrn_no'];
                                                            //echo"<br>invoice_no=".$invoice_no;
                                                            //echo"<br>ipgst=".$ipgst;
                                                            if($user_type==1){
                                                                $gstno=$db->shownamefromidAlt("sup_tin_no","prj_supplier","id=$username");
                                                                $username=$db->shownamefromidAlt("supplier_name","prj_supplier","id=$username");
                                                                $po_no=$db->shownamefromidAlt("po_no","fin_inv_proc_supplier","id=$inv_id");
                                                                $bill_addrss_id=$db->shownamefromidAlt("bill_addrss_id","prj_po_order","po_no='$po_no'");
                                                                $orgsid=$db->shownamefromidAlt("sid","pur_address","id='$bill_addrss_id'");
                                                            }
                                                            else if($user_type==2){
                                                                $gstno=$db->shownamefromidAlt("tin_no","prj_vendor","id=$username");
                                                                $username=$db->shownamefromidAlt("vendor_name","prj_vendor","id=$username");
                                                                $orgsid=$db->shownamefromidAlt("billstate","fin_voucher","id=$inv_id");
                                                            }
                                                            else if($user_type==3){
                                                                $gstno=$db->shownamefromidAlt("gstin","prj_transport","id=$username");
                                                                $username=$db->shownamefromidAlt("transport_name","prj_transport","id=$username");
                                                                $orgsid=$db->shownamefromidAlt("billstate","transport_entry","id=$inv_id");
                                                            }

                                                            if($igst>0)$totigst=$ipgst;
                                                            else if($cgst>0){
                                                                $totcgst=$totsgst=$ipgst/2;
                                                            }
                                                            //$totcgst=number_format((float)$totcgst, 2, '.', '');
                                                            //$totsgst=number_format((float)$totsgst, 2, '.', '');
                                                        }else if($type==7){
                                                            if($user_type==$orgsid)$gsttype=2;
                                                            else $gsttype=1;
                                                            if($gsttype==1){
                                                                $totigst=$ipgst;
                                                                $igst=5;
                                                            }
                                                            else if($gsttype==2){
                                                                $totcgst=$totsgst=$ipgst/2;
                                                                $cgst=$sgst=2.5;
                                                            }
                                                            $invamnt+=$ipgst;
                                                        }
                                                        $invtype=$gstrec['invtype'];
                                                        $taxableamnt=$gstrec['taxableamnt'];                                                        

                                                        if($igst==18)$igst18=$totigst;
                                                        else $igst18='';
                                                        if($igst==28)$igst28=$totigst;
                                                        else $igst28='';
                                                        if($igst==5)$igst5=$totigst;
                                                        else $igst5='';
                                                        if($igst==12)$igst12=$totigst;
                                                        else $igst12='';
                                                        if($cgst==14)$cgst14=$totcgst;
                                                        else $cgst14='';
                                                        if($cgst==2.5)$cgst25=$totcgst;
                                                        else $cgst25='';
                                                        if($cgst==9)$cgst9=$totcgst;
                                                        else $cgst9='';
                                                        if($cgst==6)$cgst6=$totcgst;
                                                        else $cgst6='';
                                                        if($cgst==1.5)$cgst15=$totcgst;
                                                        else $cgst15='';

                                                        if($sgst==14)$sgst14=$totsgst;
                                                        else $sgst14='';
                                                        if($sgst==2.5)$sgst25=$totsgst;
                                                        else $sgst25='';
                                                        if($sgst==9)$sgst9=$totsgst;
                                                        else $sgst9='';
                                                        if($sgst==6)$sgst6=$totsgst;
                                                        else $sgst6='';
                                                        if($sgst==1.5)$sgst15=$totsgst;
                                                        else $sgst15='';

                                                        $tcs=$gstrec['tcs'];
                                                        $prj_id=$gstrec['prj_id'];
                                                        $sp_id=$gstrec['sp_id'];
                                                        //$bilstate=$gstrec['bilstate'];
                                                        //$orggst=$gstrec['orggst'];
                                                                                                     

                                                        if($type==1){
                                                            $pojo_no=$gstrec['po_no'];//type=1
                                                            $pojo_date=$db->shownamefromidAlt("created_on","prj_po_order","po_no='$pojo_no'");
                                                            $pojo_val=$db->shownamefromidAlt("total_sum_all","prj_po_order","po_no='$pojo_no'");
                                                            $mrn_no=$gstrec['mrn_no'];//type=1
                                                            $mrn_dte=$gstrec['mrn_dte'];//type=1
                                                            $mrn_dte=date("d-m-Y",strtotime($mrn_dte));
                                                            $pojo_date=date("d-m-Y",strtotime($pojo_date));
                                                        }else if($type==2){
                                                            $jobid=$gstrec['jobid'];//type=2
                                                            $pojo_no=$db->shownamefromidAlt("jon","prj_joborder_req","id=$jobid");
                                                            $pojo_date=$db->shownamefromidAlt("jondt","prj_joborder_req","id=$jobid");
                                                            $pojo_val=$db->shownamefromidAlt("SUM(total)","prj_joborder_req_dtls","uniqcode IN(SELECT uniqval FROM prj_joborder_req WHERE id=$jobid)");
                                                            $mrn_no='';
                                                            $mrn_dte='';
                                                        }else{
                                                            $pojo_no='';
                                                            $mrn_no='';
                                                            $mrn_dte='';
                                                            $pojo_date='';
                                                            $pojo_val='';
                                                        }

                                                        $taxableamnt=number_format((float)$taxableamnt, 2, '.', '');
                                                        $invamnt=number_format((float)$invamnt, 2, '.', '');
                                                        $organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$org_id");
                                                        $org_gst=$db->shownamefromidAlt("gst_no","pur_address","org_id=$org_id AND addrss_type='Billing Address' AND sid=$orgsid AND status='1'");
                                                        $sname=$db->shownamefromidAlt("sname","prj_state","id=$orgsid");
                                                        $pname=$db->shownamefromidAlt("pname","prj_project","id=$prj_id");
                                                        $spname=$db->shownamefromidAlt("spname","prj_subproject","id=$sp_id");
                                                        $createddate=date("d-m-Y",strtotime($createddate));

                                                        $username=ucwords(strtolower($username));
                                                        $pname=ucwords(strtolower($pname));
                                                        $spname=ucwords(strtolower($spname));
                                                    	?>
                                                        <tr>
                                                           <td align="center"><?=$slno?></td>
                                                           <td><?=$organisation?></td>
                                                           <td><?=$createddate?></td>
                                                           <td><?=$invoice_no?></td>
                                                           <td><?=$username?></td>
                                                           <td><?=$gstno?></td>
                                                           <td><?=$invtype?></td>
                                                           <td align="right"><?=$taxableamnt?></td>
                                                           <td align="right"><?=$igst18?></td>
                                                           <td align="right"><?=$igst28?></td>
                                                           <td align="right"><?=$igst5?></td>
                                                           <td align="right"><?=$igst12?></td>
                                                           <td align="right"><?=$cgst14?></td>
                                                           <td align="right"><?=$sgst14?></td>
                                                           <td align="right"><?=$cgst25?></td>
                                                           <td align="right"><?=$sgst25?></td>
                                                           <td align="right"><?=$cgst9?></td>
                                                           <td align="right"><?=$sgst9?></td>
                                                           <td align="right"><?=$cgst6?></td>
                                                           <td align="right"><?=$sgst6?></td>
                                                           <td align="right"><?=$cgst15?></td>
                                                           <td align="right"><?=$sgst15?></td>
                                                           <td align="right"><?=$tcs?></td>
                                                           <td align="right"></td>
                                                           <td align="right"><?=$invamnt?></td>
                                                           <td><?=$sname?></td>
                                                           <td><?=$org_gst?></td>
                                                           <td><?=$pname?></td>
                                                           <td><?=$spname?></td>
                                                           <td><?=$pojo_no?></td>
                                                           <td><?=$pojo_date?></td>
                                                           <td><?=$pojo_val?></td>
                                                           <td><?=$mrn_no?></td>
                                                           <td><?=$mrn_dte?></td>
                                                           <td></td>
                                                        </tr>
                                                    <?php }
                                                } ?>
                                            </tbody>
                                        </table>
                                          
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 col-sm-6" id="pagefooterleft" style="padding-left: 15px;padding-top: 25px;"></div>
                                        <div class="col-md-6 col-sm-6" id="pagefooterright" align="right" style="padding-right: 15px;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <!-- <div class="modal fade" id="myModal" role="dialog">
                <div class="modal-dialog modal-lg">
                   <div class="modal-content">
                      <div class="modal-header">
                         <button type="button" class="close" data-dismiss="modal">&times;</button>
                         <h4 class="modal-title">Credit Note Details</h4>
                      </div>
                      <div class="modal-body" style="padding-top:0px;"></div>
                      <div class="modal-footer">
                         <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                      </div>
                   </div>
                </div>
            </div> -->
            <?php require_once('../footer.php'); ?>
        </div>

        <script src="../js/metisMenu.min.js"></script>
        <script src="../js/startmin.js"></script>
   </body>
    <script type="text/javascript">
        function printlist(){
            var divToPrint=document.getElementById('divtoprint2');
            var newWin=window.open('','Print-Window');
            newWin.document.open();
            newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint, .dataTables_length, .dataTables_filter, .dataTables_paginate, .dataTables_info{display:none;}</style><body onload="window.print()"><table width="100%" class="table table-hover table-bordered"><tr><td colspan="9" align="center"><strong>Credit Note List</strong></td></tr></table>'+divToPrint.innerHTML+'</body></html>');
            newWin.document.close();
            setTimeout(function(){newWin.close();},10);
        }
        function viewdetails(srch_head,credid){
            $.ajax({
                url: "util.php",
                type: "POST",
                data: {action : "creditnotedtl",srch_head:srch_head,credid:credid},
                success: function(res){
                    $(".modal-body").html(res);
                }
            });
        }

        $(document).ready(function() {
            $('#example').DataTable({
              dom: 'lBfrtip',
              //scrollX: true,
              buttons: [
                {extend: 'copy'},
                {extend: 'csv'},
                {extend: 'excel'},
                {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
                {extend: 'print',
                  customize: function(win) {
                    $(win.document.body).addClass('white-bg');
                    $(win.document.body).css('font-size', '10px');
                    $(win.document.body).find('table')
                        .addClass('compact')
                        .css('font-size', 'inherit');
                    }
                }
              ]
            });
            $("#example_paginate").detach().appendTo('#pagefooterright');
            $("#example_info").detach().appendTo('#pagefooterleft');
            /*$( ".dtt" ).datepicker({
                dateFormat:"yy-mm-dd",
                maxDate: 0,
                onSelect: function(dateText) {
                    subform();
                }
            });*/

            $( ".dtt" ).datepicker({
                dateFormat:"yy-mm-dd",
                maxDate: 0,
                changeMonth: true,
                changeYear: true,
                onSelect: function(dateText) {
                    subform();

                }
            });

            function paginateScroll() {
                $('html, body').animate({
                    scrollTop: $(".dataTables_wrapper").offset().top
                }, 100);
                //console.log('pagination button clicked'); //remove after test
                $(".paginate_button").unbind('click', paginateScroll);
                $(".paginate_button").bind('click', paginateScroll);
            }
            paginateScroll();
        });

        function subform(){
            $("#loader").show();//loader
            $("#pageoverlay").show();//loader
            $("#filterform").attr('action', 'gst_register.php');
            $("#filterform").submit();
        }

        function export2csv(){
            $("#filterform").attr('action', 'exptocsv.php');
            $("#filterform").submit();
        }
    </script>
</html>