<?php 
 //error_reporting(0);
 require_once('../auth.php');
 require_once('../config.php');
 require_once("../tender/mpdf/mpdf.php");
 require_once('function.php'); 
 ?>
<?php

 $mpdf = $mpdf = new mPDF('c',    // mode - default ''
 '',    // format - A4, for example, default ''
 0,     // font size - default 0
 '',    // default font family
 15,    // margin_left
 15,    // margin right
 16,    // margin top
 16,    // margin bottom
 9,     // margin header
 9,     // margin footer
 'P');  // L - landscape, P - portrait
 
 // Define the Header/Footer before writing anything so they appear on the first page
$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: bold;">
    Transport Invoice Report
</div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');    
 ob_start();    
 $vl = '';
 $orgns = $_REQUEST['vl'];

 $orgid=$_GET['orgid'];
 //echo $orgid;exit;
 $type = $_GET['type'];
 //echo $type;exit;
 $to_dt = $_GET['to_dt']; 
 $from_dt = $_GET['from_dt'];


 $empids = $_SESSION['ERP_SESS_ID'];
 $edt = date('Y-m-d');

  if($orgid ==""){
      $orgstmt1="";
      $orgstmt2="";
  }else{
      $orgstmt1="AND org=$orgid";
      $orgstmt2="AND a.org=$orgid";
  }
 
  $date1 = date("Y-m-d", strtotime($_GET['date1']));
  $date2 = date("Y-m-d", strtotime($_GET['date2']));  
  $edt = date('Y-m-d');
  $bf1year=date('Y-m-d', strtotime('-1095 day', strtotime($edt)));

  if(isset($_GET['date1']) && $_GET['date1'] !='' && isset($_GET['date2']) && $_GET['date2'] !=''){
      $date1=$_GET['date1'];
      $date2=$_GET['date2'];
      $dtstmt="AND DATE(a.userdate) BETWEEN '$date1' AND '$date2'";
  }
  else{
      $date1=$bf1year;
      $date2=$edt;	
      $dtstmt="AND 1=1";
  }   
?>

<html lang="en">

    <head>

</head>
<!-- <body onload="window.print();"> -->
    <body>
    <div class="panel-body">

        <div class="table-responsive">
        <?php 
         $srch_org_id = $_GET['orgid'];
         $date1 = date("Y-m-d", strtotime($_GET['date1']));
         $date2 = date("Y-m-d", strtotime($_GET['date2']));
         $org = mysqli_query($con,"SELECT x.`organisation` FROM `prj_organisation` x WHERE x.`id` = '$srch_org_id'");
         $orgname = mysqli_fetch_object($org);
         ?>
        <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <?php if(isset($_GET['orgid'])&&$_GET['date1']==""&&$_GET['date2']=="" )
         {echo "Displaying Data Of : ($orgname->organisation)";} 
        else if(isset($_GET['date1']) && isset($_GET['date2']) && $_GET['orgid']=="" ) 
        {
          echo "Displaying From Date : ($date1) To Date : ($date2) ";
        }
        else if(isset($_GET['orgid'])&&isset($_GET['date1'])&&isset($_GET['date2'])){
          echo "Displaying Data Of : ($orgname->organisation) From Date :($date1) To :($date2)";
        }else{
          echo "No data to show";
        }
        ?></h4>
    <?php
                if($type == "Pending"){
            ?>
   <?php 
if($empids == '74' || $empids == '72' || $empids == '287' || $empids == '536' || $empids == '611')
{
    ?>
    <table class="table table-striped" id='pro_idq' style="width:100%;" border=''>
        <thead> 
            <tr style="background-color:#E5E7E9;"> 
                <th style="width:5px;">Sl.</th>
                <th style="width:10px;">Transporter</th>
                <th style="width:10px;">Invoice No</th>
                <th style="width:10px;">Invoice Date</th>
                <th style="width:10px;">Organisation</th>
                <th style="width:10px;">Initial</th>
                <th style="width:10px;">Commercial</th>
                <th style="width:10px;">Finance</th>
                <th style="width:10px;">Status</th>
                
            </tr> 
        </thead> 
        <tbody>
            <?php
            $inn = "";
            $i=1;

           $result = mysqli_query($con,"SELECT a.*, b.organisation FROM transport_entry a LEFT JOIN prj_organisation b ON a.org=b.id WHERE a.status='1' $dtstmt $orgstmt1 AND a.is_cancel=0 ORDER BY a.id DESC"); 
            while($fet=mysqli_fetch_object($result))
            {
            	
            	
            $idm = $fet->id;
            $refno = $fet->refno;
            $cdt = $fet->cdat;
            $enterby = $fet->enterby;
            $status = $fet->status;

            $empcode = $fet->empcode;
            $invtype = $fet->invtype;
            $invno = $fet->invno;
            $userdt = $fet->userdate;
            $transporter = $fet->transporter;
            $doc_path = $fet->doc_path;
            $organisation = $fet->organisation;

            $trns = getDtls($con,'transport_name','prj_transport','id',$transporter);
            	
            ?>

            <tr style="background-color:#f5f0f4;"> 
            <td><?php echo $i; ?></td>
            <td><?=ucwords(strtolower($trns))?></td>
            <td><?php echo $invno; ?></td>
            <td><?php echo date('d-m-Y', strtotime($userdt)); ?></td>
            <td><?=ucwords(strtolower($organisation))?></td>
            <td><?php echo date('d-m-Y', strtotime($cdt)); ?></td>
            <td></td>
            <td></td>
            <td><?php if($status==1){ ?><strong style="color:orange;">Pending</strong><?php } ?></td>
            </tr> 

            <?php
            $i++;
            } 
            ?>

        </tbody>
    </table>

    	<?php
}
else if($empids == '18' || $empids == '13')
{
    ?>
    <table class="table table-striped" id='pro_idm' style="width:100%;" border=''>
    <thead> 
    <tr style="background-color:#E5E7E9;"> 
    <th style="width:5px;">Sl.</th>
    <th style="width:10px;">Transporter Name</th>
    <th style="width:10px;">Challan No</th>
    <th style="width:10px;">Invoice Type</th>
    <th style="width:10px;">Invoice Date</th>
    <th style="width:10px;">Initial</th>
    <th style="width:10px;">Commercial</th>
    <th style="width:10px;">Finance</th>
    <th style="width:10px;">Status</th>
    
    </tr> 
    </thead> 
    <tbody>
    <?php
    $inn = "";
    $i=1; 
    $result = mysqli_query($con,"SELECT * FROM transport_entry WHERE status='2' $dtstmt $orgstmt1 AND is_cancel=0");  
    while($fet=mysqli_fetch_object($result))
    {
    $idr = $fet->id;
    $refno = $fet->refno;
    $cdt = $fet->cdat;
    $enterby = $fet->enterby;
    $status = $fet->status;

    $empcode = $fet->empcode;
    $invtype = $fet->invtype;
    $invno = $fet->invno;
    $userdt = $fet->userdate;

    $transporter = $fet->transporter;
    $doc_paths = $fet->doc_path;

    $descp_commer = $fet->descp_commr;
    $modify_dt_commer = $fet->descp_commr_dt;

    $trns = getDtls($con,'transport_name','prj_transport','id',$transporter);

    ?>

    <tr style="background-color:#f5f0f4;"> 
    <td><?php echo $i; ?></td>
    <td><?php echo $trns; ?></td>
    <td><?php echo $invno; ?></td>
    <td><?php echo $invtype; ?></td>
    <td><?php echo date('d-m-Y', strtotime($userdt)); ?></td>
    <td><?php echo date('d-m-Y', strtotime($cdt)); ?></td>
    <td><?php echo date('d-m-Y', strtotime($modify_dt_commer)); ?></td>
    <td></td>
    <td><?php if($status==2){ ?><strong style="color:orange;">Commerce Approved</strong><?php } ?></td>
    </tr> 

    <?php
    $i++;
    } 
    ?>

    </tbody>
    </table>
    <?php
} ?>		
<?php } ?>					


                              </div>
                              </div>
                            </div>

            
                          </div>
                        </div>
						
						

								
<div class="adrs" style="margin-top: 10px;">
<div class="row">
<div class="form-group">
<div class="col-lg-12">
<?php
    if($type == "Complete"){
?>                                  
<?php 
if($empids == '74' || $empids == '72' || $empids == '287' || $empids == '536' || $empids == '611')
{
  ?>
  <table class="table table-striped" id='pro_ids' style="width:100%;" border=''>
  <thead> 
    <tr style="background-color:#E5E7E9;"> 
      <th style="width:5px;">Sl.</th>
      <th style="width:10px;">Transporter</th>
      <th style="width:10px;">Invoice No</th>
      <th style="width:10px;">Invoice Date</th>
      <th style="width:10px;">Organisation</th>
      <th style="width:10px;">Initial</th>
      <th style="width:10px;">Commercial</th>
      <th style="width:10px;">Finance</th>
      <th style="width:10px;">Status</th>
      
    </tr> 
  </thead> 
  <tbody>
  <?php
  $inn = "";
  $i=1;
  $result = mysqli_query($con,"SELECT a.*, b.organisation FROM transport_entry a LEFT JOIN prj_organisation b ON a.org=b.id WHERE (a.status='2' OR a.status='3' OR a.is_cancel=1) $dtstmt $orgstmt2 ORDER BY a.id DESC");
  while($fet=mysqli_fetch_object($result)){
  $idg = $fet->id;
  $refno = $fet->refno;
  $cdt = $fet->cdat;
  $enterby = $fet->enterby;
  $empcode = $fet->empcode;
  $invtype = $fet->invtype;
  $invno = $fet->invno;
  $userdt = $fet->userdate;
  $status = $fet->status;
  $transporter = $fet->transporter;
  $organisation = $fet->organisation;
  $descp_commer = $fet->descp_commr;
  $modify_dt_commer = $fet->descp_commr_dt;
  $descp_fin_dt = $fet->descp_fin_dt;

  $is_cancel = $fet->is_cancel;
  if($is_cancel==1){
    $cancel_date=date("d-m-Y",strtotime($fet->cancel_date));
    $btncls="danger";
    $btncls2="danger";
  }else {
    $btncls="default";
    $btncls2="success";
  }

  //=====updated======================
  if ($descp_fin_dt!=NULL && $descp_fin_dt!='' && $descp_fin_dt!='0000-00-00') {
      $mydate = date('d-m-Y', strtotime($descp_fin_dt));
  } else {
      $mydate = '';
  }
  if ($modify_dt_commer!=NULL && $modify_dt_commer!='' && $modify_dt_commer!='0000-00-00') {
      $modify_dt_commer = date('d-m-Y', strtotime($modify_dt_commer));
  } else {
      $modify_dt_commer = '';
  }
  //=====updated======================

  $trns = getDtls($con,'transport_name','prj_transport','id',$transporter);  	
  ?>

  <tr class="<?=$btncls?>"> 
  <td><?=$i?></td>
  <td><?=ucwords(strtolower($trns))?></td>
  <td><?=$invno?></td>
  <td><?php echo date('d-m-Y', strtotime($userdt)); ?></td>
  <td><?=ucwords(strtolower($organisation))?></td>
  <td><?php echo date('d-m-Y', strtotime($cdt)); ?></td>
  <td><?=$modify_dt_commer?></td>
  <td><?=$mydate?></td>
  <td>
    <?php 
    if($is_cancel==1){ ?><strong style="color:red;">Cancelled</strong>
    <?php } 
    else if($status==3){ ?><strong style="color:green;">Approved</strong>
    <?php } 
    else if($status==2){ ?><strong style="color:orange;">Commerce Approved</strong>
    <?php }
    ?>
  </td>

  </tr> 
  <?php
  $i++;
  } 
  ?>

  </tbody>

  </table>

  <?php
}
else if($empids == '18' || $empids == '13')
{
	?>
	<table class="table table-striped" id='pro_idp' style="width:100%;" border=''>
<thead> 
<tr style="background-color:#E5E7E9;"> 
<th style="width:5px;">Sl.</th>
<th style="width:10px;">Transporter Name</th>
<th style="width:10px;">Challan No</th>
<th style="width:10px;">Invoice Type</th>
<th style="width:10px;">Invoice Date</th>
<th style="width:10px;">Initial</th>
<th style="width:10px;">Commercial</th>
<th style="width:10px;">Finance</th>
    <th style="width:10px;">Status</th>
    
</tr> 
</thead> 
<tbody>
<?php
$inn = "";
$i=1;
$result = mysqli_query($con,"SELECT * FROM transport_entry WHERE status='3' $dtstmt $orgstmt1 OR is_cancel=1");  
while($fet=mysqli_fetch_object($result))
{
  $idp = $fet->id;
  $cdt = $fet->cdat;
  $invtype = $fet->invtype;
  $invno = $fet->invno;
  $userdt = $fet->userdate;
  $transporter = $fet->transporter;
  $modify_dt_commer = $fet->descp_commr_dt;
  $descp_fin_dt = $fet->descp_fin_dt;
  $is_cancel = $fet->is_cancel;
  $status = $fet->status;

  if($is_cancel==1){
    $cancel_date=date("d-m-Y",strtotime($fet->cancel_date));
    $btncls="danger";
    $btncls2="danger";
  }else {
    $btncls="default";
    $btncls2="success";
  }

  $trns = getDtls($con,'transport_name','prj_transport','id',$transporter);

  //=====updated======================
  if ($descp_fin_dt!=NULL && $descp_fin_dt!='' && $descp_fin_dt!='0000-00-00') {
      $descp_fin_dt = date('d-m-Y', strtotime($descp_fin_dt));
  } else {
      $descp_fin_dt = '';
  }
  if ($modify_dt_commer!=NULL && $modify_dt_commer!='' && $modify_dt_commer!='0000-00-00') {
      $modify_dt_commer = date('d-m-Y', strtotime($modify_dt_commer));
  } else {
      $modify_dt_commer = '';
  }
  //=====updated======================

  ?>

  <tr class="<?=$btncls?>"> 
  <td><?php echo $i; ?></td>
  <td><?php echo $trns; ?></td>
  <td><?php echo $invno; ?></td>
  <td><?php echo $invtype; ?></td>
  <td><?php echo date('d-m-Y', strtotime($userdt)); ?></td>
  <td><?php echo date('d-m-Y', strtotime($cdt)); ?></td>
  <td><?php echo $modify_dt_commer; ?></td>
  <td><?php echo $descp_fin_dt; ?></td>
  <td>
    <?php if($is_cancel==1){ ?><strong style="color:red;">Cancelled</strong><?php }
    else if($status==3){ ?><strong style="color:green;">Approved</strong>
    <?php }  ?>
  </td>
  </tr> 

  <?php
  $i++;
} 
?>

</tbody>
</table>
	<?php 
}
else
{
	?>
	
	<?php
}
?>	
<?php } ?>
     </div>
 </div>
 </body>

</html>
<?php
$content = ob_get_contents();
ob_end_clean();

//call watermark content aand image
$mpdf->SetWatermarkText('Surya International');
$mpdf->showWatermarkText = true;
$mpdf->watermarkTextAlpha = 0.1;
$mpdf->WriteHTML($content);

//save the file put which location you need folder/filname
$mpdf->Output("Transport_Invoice_Processing_pdfdownload_live".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
$mpdf->Output();


?>