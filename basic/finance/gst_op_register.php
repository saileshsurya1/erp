<?php 
require_once('../auth.php');
require_once('../config.php'); 
include "dbFun.php";
$db = new Dbfun($con);

//echo"<br>MAC=".$MAC;exit();

$edt = date('Y-m-d');
$edt_b41month=date('Y-m-d', strtotime('-30 day', strtotime($edt)));
$cy = date('Y');
//$empid = $_SESSION['ERP_SESS_ID'];

//print_r($_POST);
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
        if($srch_head==11)$typename="CRM WTP";
        else if($srch_head==2)$typename="Credit Note";
    }
}else $typestmt="";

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

if(isset($_POST['bilfmid']) && $_POST['bilfmid']!=''){
    $bilfmid=$_POST['bilfmid'];    
    if($bilfmid==1000){
       $bilfmstmt="";
       //$orstname="All";
    }else{
       $bilfmstmt="AND bilfmid=$bilfmid";
       //$orstname=$db->shownamefromidAlt("sname","prj_state","id=$srch_orst");
    }
}else $bilfmstmt="";

if(isset($_POST['biltoid']) && $_POST['biltoid']!=''){
    $biltoid=$_POST['biltoid'];    
    if($biltoid==1000){
       $biltostmt="";
       //$orstname="All";
    }else{
       $biltostmt="AND biltoid=$biltoid";
       //$orstname=$db->shownamefromidAlt("sname","prj_state","id=$srch_orst");
    }
}else $biltostmt="";


$gstres=$db->mysqli->query("SELECT * FROM (
    (SELECT 2 AS type, b.id, b.to_org_id AS org_id, b.creditnote_no AS invoice_no, b.dispatch_id AS mrn_no, b.cust_id AS userid, d.companynm AS username, d.bilstate AS bilfmid, b.head_id AS user_type, MAX(c.igst) AS igst, MAX(c.cgst) AS cgst, MAX(c.sgst) AS sgst, NULL as totigst, NULL AS totcgst, NULL AS totsgst, (b.total_amt * -1) AS invamnt, (SUM(c.ret_qty_amt) * -1) AS taxableamnt, (SUM(c.ret_qty_amt)-b.total_amt) AS opgst, b.return_date AS createddate, 'Credit Note' AS invtype, NUll AS po_no, d.gstin AS gstno, f.sid AS biltoid, NULL AS po_date, NULL AS po_amount FROM credit_notes b RIGHT JOIN credit_notes_items c ON b.id=c.creditnote_id LEFT JOIN pur_address f ON b.org_add_id=f.id LEFT JOIN fin_customers d ON b.cust_id=d.id WHERE b.status=1 GROUP BY type, b.id)
    UNION ALL
    (SELECT 11 AS type, a.id, c.organisation, a.invoice_no, NULL AS mrn_no, a.customer AS userid, b.companynm AS username, f.sid AS bilfmid, NULL AS user_type, MAX(d.igst) AS igst, MAX(d.cgst) AS cgst, MAX(d.sgst) AS sgst, NULL as totigst, NULL AS totcgst, NULL AS totsgst, a.challan_amount AS invamnt, SUM(d.rate*e.dispatch_qty) AS taxableamnt, 1 AS opgst, a.invoice_date AS createddate, 'CRM WTP' AS invtype, c.po_no, b.gstin AS gstno, b.bilstate AS biltoid, c.po_date, c.po_amount FROM crmwtp_dispatch_details a LEFT JOIN fin_customers b ON a.customer=b.id LEFT JOIN crmwtp_po_details c ON a.so_no=c.ref_id LEFT JOIN crmwtp_po_items d ON d.po_id=c.id LEFT JOIN crmwtp_dispatch_items e ON e.dispatch_id=a.id LEFT JOIN pur_address f ON c.company_address=f.id WHERE d.material_id=e.material_id AND a.invoice_no!='' AND a.dispatch_status=3 GROUP BY type, a.id)
) results
WHERE $dtstmt $orgstmt $typestmt $userstmt $bilfmstmt $biltostmt AND opgst!=0 ORDER BY createddate ASC");
$gstcnt=$gstres->num_rows;
//echo"<br>gstcnt=".$gstcnt;exit();

//==================filter query=======================
    $gstFiltres=$db->mysqli->query("SELECT * FROM (
        (SELECT 2 AS type, b.id, b.to_org_id AS org_id, b.creditnote_no AS invoice_no, b.dispatch_id AS mrn_no, b.cust_id AS userid, d.companynm AS username, d.bilstate AS bilfmid, b.head_id AS user_type, MAX(c.igst) AS igst, MAX(c.cgst) AS cgst, MAX(c.sgst) AS sgst, NULL as totigst, NULL AS totcgst, NULL AS totsgst, (b.total_amt * -1) AS invamnt, (SUM(c.ret_qty_amt) * -1) AS taxableamnt, (SUM(c.ret_qty_amt)-b.total_amt) AS opgst, b.return_date AS createddate, 'Credit Note' AS invtype, NUll AS po_no, d.gstin AS gstno, f.sid AS biltoid, NULL AS po_date, NULL AS po_amount FROM credit_notes b RIGHT JOIN credit_notes_items c ON b.id=c.creditnote_id LEFT JOIN pur_address f ON b.org_add_id=f.id LEFT JOIN fin_customers d ON b.cust_id=d.id WHERE b.status=1 GROUP BY type, b.id)
        UNION ALL
        (SELECT 11 AS type, a.id, c.organisation, a.invoice_no, NULL AS mrn_no, a.customer AS userid, b.companynm AS username, b.bilstate AS biltoid, NULL AS user_type, MAX(d.igst) AS igst, MAX(d.cgst) AS cgst, MAX(d.sgst) AS sgst, NULL as totigst, NULL AS totcgst, NULL AS totsgst, a.challan_amount AS invamnt, SUM(d.rate*e.dispatch_qty) AS taxableamnt, 1 AS opgst, a.invoice_date AS createddate, 'CRM WTP' AS invtype, c.po_no, b.gstin AS gstno, f.sid AS bilfmid, c.po_date, c.po_amount FROM crmwtp_dispatch_details a LEFT JOIN fin_customers b ON a.customer=b.id LEFT JOIN crmwtp_po_details c ON a.so_no=c.ref_id LEFT JOIN crmwtp_po_items d ON d.po_id=c.id LEFT JOIN crmwtp_dispatch_items e ON e.dispatch_id=a.id LEFT JOIN pur_address f ON c.company_address=f.id WHERE d.material_id=e.material_id AND a.invoice_no!='' AND a.dispatch_status=3 GROUP BY type, a.id)
    ) results
    WHERE $dtstmt $orgstmt $typestmt AND opgst!=0 ORDER BY createddate ASC");
//==================filter query=======================

$userarray=array();
$billfromarray=array();
$billtoarray=array();
while($gstdata=$gstFiltres->fetch_assoc()){
    $type=$gstdata['type'];
    $user_type=$gstdata['user_type'];
    $bilfmid2=$gstdata['bilfmid'];
    $biltoid2=$gstdata['biltoid'];
    $billfromarray[$bilfmid2]=$db->shownamefromidAlt("sname","prj_state","id=$bilfmid2");
    $billtoarray[$biltoid2]=$db->shownamefromidAlt("sname","prj_state","id=$biltoid2");
    $username=$gstdata['username'];
    $userarray[$username]=ucwords(strtolower($username));    
}

$userarray=array_filter(array_unique($userarray));
$billfromarray=array_filter(array_unique($billfromarray));
$billtoarray=array_filter(array_unique($billtoarray));
asort($userarray);
asort($billfromarray);
asort($billtoarray);


//=========total=============
    $tot_taxableamnt=0;
    $tot_invamnt=0;
    $tot_igst5=0;
    $tot_igst12=0;
    $tot_igst18=0;
    $tot_cgst25=0;
    $tot_cgst9=0;
    $tot_cgst6=0;
    $tot_sgst25=0;
    $tot_sgst9=0;
    $tot_sgst6=0;
    while($gstdtl=$gstres->fetch_assoc()){
        $tot_taxableamnt+=$taxableamnt=$gstdtl['taxableamnt'];
        $tot_invamnt+=$invamnt=$gstdtl['invamnt'];

        $type=$gstdtl['type'];
        $user_type=$gstdtl['user_type'];
        $opgst=$gstdtl['opgst'];
        $igst=$gstdtl['igst'];
        $cgst=$gstdtl['cgst'];
        $sgst=$gstdtl['sgst'];

        // $totigst=$gstdtl['totigst'];
        // $totcgst=$gstdtl['totcgst'];
        // $totsgst=$gstdtl['totsgst'];
        if($type==2){
            if($igst>0)$totigst=$opgst;
            else if($cgst>0){
                $totcgst=$totsgst=$opgst/2;
            }
        }else if($type==11){
            if($igst>0)$totigst=$invamnt-$taxableamnt;
            else if($cgst>0){
                $totcgst=$totsgst=($invamnt-$taxableamnt)/2;
            }
        }                                                       

        if($igst==5)$tot_igst5+=$totigst;
        if($igst==12)$tot_igst12+=$totigst;
        if($igst==18)$tot_igst18+=$totigst;
        if($cgst==2.5)$tot_cgst25+=$totcgst;
        if($cgst==9)$tot_cgst9+=$totcgst;
        if($cgst==6)$tot_cgst6+=$totcgst;
        if($sgst==2.5)$tot_sgst25+=$totsgst;
        if($sgst==9)$tot_sgst9+=$totsgst;
        if($sgst==6)$tot_sgst6+=$totsgst;
    }
    $tot_taxableamnt=number_format((float)$tot_taxableamnt, 2, '.', '');
    $tot_igst5=number_format((float)$tot_igst5, 2, '.', '');
    $tot_igst12=number_format((float)$tot_igst12, 2, '.', '');
    $tot_igst18=number_format((float)$tot_igst18, 2, '.', '');
    $tot_cgst25=number_format((float)$tot_cgst25, 2, '.', '');
    $tot_sgst25=number_format((float)$tot_sgst25, 2, '.', '');
    $tot_cgst9=number_format((float)$tot_cgst9, 2, '.', '');
    $tot_sgst9=number_format((float)$tot_sgst9, 2, '.', '');
    $tot_cgst6=number_format((float)$tot_cgst6, 2, '.', '');
    $tot_sgst6=number_format((float)$tot_sgst6, 2, '.', '');
    $tot_invamnt=number_format((float)$tot_invamnt, 2, '.', '');
//=========total=============
$gstres->data_seek(0);


$orgres=$db->getRecordsfromDatabase("id,organisation","prj_organisation","id>0","","");
?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>GST Output Register : Suryam Group</title>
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
      <!-- date picker -->
       <!-- Data tables-->
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
        <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
        <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
        <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
        <!-- datatable -->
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
                            <h4 class="float-left"><b>GST Output Register</b></h4>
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
                                         <div class="col-md-3 col-xs-6">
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
                                                    <option value="2" <?php if($srch_head==2)echo'selected'; ?>>Credit Note</option>
                                                    <option value="11" <?php if($srch_head==11)echo'selected'; ?>>CRM WTP</option>
                                                </select>
                                            </div>
                                         </div>
                                        <div class="col-md-1 col-xs-6">
                                            <div class="form-group">
                                                <label>Bill From</label>
                                                <select class="form-control input-sm" name="bilfmid" id="bilfmid" onchange="subform()">
                                                    <option value="1000" <?php if($bilfmid==1000)echo'selected'; ?>>All</option>
                                                    <?php foreach($billfromarray AS $bfkey => $bfname){
                                                        if($bilfmid==$bfkey)$sell='selected';
                                                        else $sell='';
                                                        ?>
                                                        <option value="<?=$bfkey?>" <?=$sell?>><?=$bfname?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-1 col-xs-6">
                                            <div class="form-group">
                                                <label>Bill To</label>
                                                <select class="form-control input-sm" name="biltoid" id="biltoid" onchange="subform()">
                                                    <option value="1000" <?php if($biltoid==1000)echo'selected'; ?>>All</option>
                                                    <?php foreach($billtoarray AS $btkey => $btname){
                                                        if($biltoid==$btkey)$sell='selected';
                                                        else $sell='';
                                                        ?>
                                                        <option value="<?=$btkey?>" <?=$sell?>><?=$btname?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-xs-6">
                                            <div class="form-group">
                                                <label>Client Name</label>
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
                                        <div class="col-md-1 col-xs-6" style="margin-top: 20px;">
                                            <div class="form-group text-center">
                                                <?php if($gstcnt>0){ ?>
                                                    <input type="hidden" name="action" value="gstoutreg_exp2csv">
                                                    <button onclick="export2csv()" class="btn btn-sm btn-primary">Download</button>
                                                <?php } ?>
                                            </div>
                                        </div>
                                      </div>
                                   </form>
                                </div>                            
                                <div class="panel-body p-3" id="divtoprint2">
                                    <div class="table-responsive">
                                        <table class="table table-hover table-bordered " id="example">
                                            <thead>
                                                <tr class="warning">
                                                    <td colspan="7" align="right"><strong>Total</strong></td>
                                                    <td align="right"><strong><?=$tot_taxableamnt?></strong></td>
                                                    <td align="right"><strong><?=$tot_igst5?></strong></td>
                                                    <td align="right"><strong><?=$tot_igst12?></strong></td>
                                                    <td align="right"><strong><?=$tot_igst18?></strong></td>
                                                    <td align="right"><strong><?=$tot_cgst25?></strong></td>
                                                    <td align="right"><strong><?=$tot_sgst25?></strong></td>
                                                    <td align="right"><strong><?=$tot_cgst9?></strong></td>
                                                    <td align="right"><strong><?=$tot_sgst9?></strong></td>
                                                    <td align="right"><strong><?=$tot_cgst6?></strong></td>
                                                    <td align="right"><strong><?=$tot_sgst6?></strong></td>
                                                    <td align="right"><strong><?=$tot_invamnt?></strong></td>
                                                    <td colspan="5"></td>
                                                </tr>
                                                <tr class="success">
                                                   <th>S/N</th>
                                                   <th>Organisation</th>
                                                   <th>Date</th>
                                                   <th>Client Name</th>
                                                   <th>Voucher Type</th>
                                                   <th>Invoice No</th>
                                                   <th>Party GSTIN</th>
                                                   <th>Basic</th>
                                                   <th>IGST 5%</th>
                                                   <th>IGST 12%</th>
                                                   <th>IGST 18%</th>
                                                   <th>CGST 2.5%</th>
                                                   <th>SGST 2.5%</th>
                                                   <th>CGST 9%</th>
                                                   <th>SGST 9%</th>
                                                   <th>CGST 6%</th>
                                                   <th>SGST 6%</th>
                                                   <th>Total</th>
                                                   <th>Project</th>
                                                   <th>Sub Project</th>
                                                   <th>Bill From</th>
                                                   <th>Bill To</th>
                                                   <th>Organisation GSTIN</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if($gstcnt>0){
                                                   	$slno=0;
                                                    //print_r($gstres2);exit();
                                                   	while($gstrec=$gstres->fetch_assoc()){
                                                        $slno++;
                                                        $id=$gstrec['id'];
                                                        $type=$gstrec['type'];
                                                        $org_id=$gstrec['org_id'];
                                                        $createddate=$gstrec['createddate'];
                                                        $invoice_no=$gstrec['invoice_no'];
                                                        $userid=$gstrec['userid'];
                                                        $username=$gstrec['username'];
                                                        $user_type=$gstrec['user_type'];
                                                        $gstno=$gstrec['gstno'];
                                                        $opgst=$gstrec['opgst'];

                                                        $igst=$gstrec['igst'];
                                                        $cgst=$gstrec['cgst'];
                                                        $sgst=$gstrec['sgst'];
                                                        $invamnt=$gstrec['invamnt'];
                                                        $taxableamnt=$gstrec['taxableamnt'];
                                                        // $totigst=$gstrec['totigst'];
                                                        // $totcgst=$gstrec['totcgst'];
                                                        // $totsgst=$gstrec['totsgst'];
                                                        $bilfmid=$gstrec['bilfmid'];
                                                        $biltoid=$gstrec['biltoid'];
                                                        if($type==2){
                                                            if($igst>0)$totigst=$opgst;
                                                            else if($cgst>0){
                                                                $totcgst=$totsgst=$opgst/2;
                                                            }
                                                            $orgsid=$biltoid;
                                                        }else if($type==11){
                                                            if($igst>0)$totigst=$invamnt-$taxableamnt;
                                                            else if($cgst>0){
                                                                $totcgst=$totsgst=($invamnt-$taxableamnt)/2;
                                                            }
                                                            $orgsid=$bilfmid;
                                                        }

                                                        
                                                        $invtype=$gstrec['invtype'];

                                                        
                                                        if($igst==5)$igst5=$totigst;
                                                        else $igst5='';
                                                        if($igst==12)$igst12=$totigst;
                                                        else $igst12='';
                                                        if($igst==18)$igst18=$totigst;
                                                        else $igst18='';
                                                        if($cgst==2.5)$cgst25=$totcgst;
                                                        else $cgst25='';
                                                        if($cgst==9)$cgst9=$totcgst;
                                                        else $cgst9='';
                                                        if($cgst==6)$cgst6=$totcgst;
                                                        else $cgst6='';                                                        
                                                        if($sgst==2.5)$sgst25=$totsgst;
                                                        else $sgst25='';
                                                        if($sgst==9)$sgst9=$totsgst;
                                                        else $sgst9='';
                                                        if($sgst==6)$sgst6=$totsgst;
                                                        else $sgst6='';

                                                        

                                                        $taxableamnt=number_format((float)$taxableamnt, 2, '.', '');
                                                        $invamnt=number_format((float)$invamnt, 2, '.', '');
                                                        $organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$org_id");
                                                        $org_gst=$db->shownamefromidAlt("gst_no","pur_address","org_id=$org_id AND addrss_type='Billing Address' AND sid=$orgsid AND status='1'");
                                                        $bilfmname=$db->shownamefromidAlt("sname","prj_state","id=$bilfmid");
                                                        $biltoname=$db->shownamefromidAlt("sname","prj_state","id=$biltoid");
                                                        $createddate=date("d-m-Y",strtotime($createddate));
                                                        $username=ucwords(strtolower($username));
                                                        $bilfmname=ucwords(strtolower($bilfmname));
                                                        $biltoname=ucwords(strtolower($biltoname));
                                                    	?>
                                                        <tr>
                                                           <td align="center"><?=$slno?></td>
                                                           <td><?=$organisation?></td>
                                                           <td><?=$createddate?></td>
                                                           <td><?=$username?></td>
                                                           <td><?=$invtype?></td>
                                                           <td><?=$invoice_no?></td>
                                                           <td><?=$gstno?></td>
                                                           <td align="right"><?=$taxableamnt?></td>
                                                           <td align="right"><?=$igst5?></td>
                                                           <td align="right"><?=$igst12?></td>
                                                           <td align="right"><?=$igst18?></td>
                                                           <td align="right"><?=$cgst25?></td>
                                                           <td align="right"><?=$sgst25?></td>
                                                           <td align="right"><?=$cgst9?></td>
                                                           <td align="right"><?=$sgst9?></td>
                                                           <td align="right"><?=$cgst6?></td>
                                                           <td align="right"><?=$sgst6?></td>
                                                           <td align="right"><?=$invamnt?></td>
                                                           <td></td>
                                                           <td></td>
                                                           <td><?=$bilfmname?></td>
                                                           <td><?=$biltoname?></td>
                                                           <td><?=$org_gst?></td>
                                                        </tr>
                                                    <?php }
                                                } ?>
                                            </tbody>
                                        </table>
                                          
                                    </div>
                                    <div class="row" id="pagefooter" align="right" style="padding-right: 15px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
            <?php require_once('../footer.php'); ?>
        </div>

        <script src="../js/metisMenu.min.js"></script>
        <script src="../js/startmin.js"></script>
   </body>
    <script type="text/javascript">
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
            $("#example_paginate").detach().appendTo('#pagefooter');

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
            $("#filterform").attr('action', 'gst_op_register.php');
            $("#filterform").submit();
        }

        function export2csv(){
            $("#filterform").attr('action', 'exptocsv.php');
            $("#filterform").submit();
        }
    </script>
</html>