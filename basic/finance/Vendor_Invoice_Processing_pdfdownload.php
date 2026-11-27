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
    Supplier Invoice Report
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
      $dtstmt="AND DATE(a.userdt) BETWEEN '$date1' AND '$date2'";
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
   
         <table class="table table-striped table-bordered" id="tm_table">
                        <thead>
                        <tr class="bg-dark">
                            <th>Sl. No.</th>
                            <th>Vendor</th>
                            <th>Invoice No</th>
                            <th>Invoice Date</th>
                            <th>Organisation</th>
                            <th>Initial</th>
                            <th>Commercial</th>
                            <th>Finance</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                <tbody>
            <?php
                if($type == "Pending"){
            ?>
                    <?php
               //74:sushantm, 72:srimanta, 287:pabitraks, 536:Sasmita Pradhan, 611:Chitta Ranjan Samal //comm exec 
                    if($empids == '74' || $empids == '72' || $empids == '536' || $empids == '611') { ?>
                    
                        <?php
                            $i=1;
                            $result = mysqli_query($con,"SELECT a.*, b.organisation FROM fin_voucher a LEFT JOIN prj_organisation b ON a.org=b.id WHERE a.status='1' $dtstmt $orgstmt1 AND is_cancel=0 ORDER BY a.id DESC"); 
                            while($fet=mysqli_fetch_object($result)){
                                $idm = $fet->id;
                                $refno = $fet->refno;
                                $enterby = $fet->enterby;
                                $cdt = $fet->cdt;
                                $empcode = $fet->empcode;
                                $invtype = $fet->invtype;
                                $invno = $fet->invno;
                                $cinvno = $fet->cinvno;
                                $is_cancel = $fet->is_cancel;
                                if($is_cancel==1)$invno=$cinvno;
                                $userdt = $fet->userdt;
                                $vendornm = $fet->vendornm;
                                $projnm = $fet->projnm;
                                $joborder = $fet->joborder;
                                $organisation = $fet->organisation;
                                $org = $fet->org;
                                $uniqid = $fet->uniqid;
                                $status = $fet->status;
                                $chkstat = $fet->chkstat;

                                if($chkstat =="1")$stmsg="<strong style='color:orange;'>Pending</strong>";
                                else if($chkstat == "2")$stmsg="<strong style='color:orange;'>Commerce Approved</strong>";
                                else if($chkstat == "3")$stmsg="<strong style='color:green;'>Approved</strong>";
                                else if($chkstat == "4")$stmsg="<strong style='color:red;'>Recheck Request</strong>";

                                $vndr = getDtls($con,'vendor_name','prj_vendor','id',$vendornm);

                                ?>

                                <tr style="background-color:#f5f0f4;"> 
                                <td><?php echo $i; ?></td>
                                <td><?=ucwords(strtolower($vndr))?></td>
                                <td><?php echo $invno; ?></td>
                                <td><?php echo date('d-m-Y', strtotime($userdt)); ?></td>
                                <td><?=ucwords(strtolower($organisation))?></td>
                                <td><?php echo date('d-m-Y', strtotime($cdt)); ?></td>
                                <td></td>
                                <td></td>
                                <td><?php echo $stmsg; ?></td>
                                </tr> 
                        <?php $i++; 
                            } 
                        ?>
                           </tbody>
                    </table>
                    <?php }
                    else if($empids == '18' || $empids == '13'){  //18:sisirkumar ?>
                        <?php
                            $inn = "";
                            $i=1;
                            //$result = mysqli_query($con,"SELECT * FROM fin_voucher WHERE status='2' $orgstmt1 AND is_cancel=0");
                            $result = mysqli_query($con,"SELECT a.*, b.organisation FROM fin_voucher a LEFT JOIN prj_organisation b ON a.org=b.id WHERE a.status='2' $dtstmt $orgstmt1 AND is_cancel=0 ORDER BY a.id DESC");   
                            while($fet=mysqli_fetch_object($result))
                            {
                            $idr = $fet->id;
                            $refno = $fet->refno;
                            $enterby = $fet->enterby;
                            $cdt = $fet->cdt;
                            $empcode = $fet->empcode;
                            $invtype = $fet->invtype;
                            $invno = $fet->invno;
                            $userdt = $fet->userdt;
                            $vendornm = $fet->vendornm;
                            $projnm = $fet->projnm;
                            $joborder = $fet->joborder;
                            $org = $fet->org;
                            $uniqid = $fet->uniqid;
                            $status = $fet->status;
                            $descp_commer = $fet->descp_commer;
                            $modify_dt_commer = $fet->modify_dt_commer;
                            $chkstat = $fet->chkstat;

                            if($chkstat =="1")$stmsg="<strong style='color:orange;'>Pending</strong>";
                            else if($chkstat == "2")$stmsg="<strong style='color:orange;'>Commerce Approved</strong>";
                            else if($chkstat == "3")$stmsg="<strong style='color:green;'>Approved</strong>";
                            else if($chkstat == "4")$stmsg="<strong style='color:red;'>Recheck Request</strong>";
                            $vndr = getDtls($con,'vendor_name','prj_vendor','id',$vendornm);				
                            ?>

                            <tr style="background-color:#f5f0f4;"> 
                            <td><?php echo $i; ?></td>
                            <td><?=ucwords(strtolower($vndr))?></td>
                            <td><?php echo $invno; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($userdt)); ?></td>
                            <td><?=ucwords(strtolower($organisation))?></td>
                            <td><?php echo date('d-m-Y', strtotime($cdt)); ?></td>
                            <td><?php echo date('d-m-Y', strtotime($modify_dt_commer)); ?></td>
                            <td></td>
                            <td><?php echo $stmsg; ?></td>
                         
                            </tr> 
                        <?php $i++; 
                            } ?>
                           </tbody>
                </table>
            
                    <?php }
                            else{
                            ?>
                            <strong style="color:red;">! Only for Authorised Users</strong>
                    <?php
                    } ?>
            <?php } ?>
            <?php
                if($type == "Complete"){
            ?>
                <?php  if($empids == '74' || $empids == '72' || $empids == '536' || $empids == '611'){?>

                    <?php
                        $inn = "";
                        $i=1;
                        $result = mysqli_query($con,"SELECT a.*, b.organisation FROM fin_voucher a LEFT JOIN prj_organisation b ON a.org=b.id WHERE (a.status='2' OR a.status='3' OR a.is_cancel=1) $dtstmt $orgstmt2 ORDER BY a.id DESC");
                        while($fet=mysqli_fetch_object($result))
                        {
                            $idg = $fet->id;
                            $refno = $fet->refno;
                            $enterby = $fet->enterby;
                            $cdt = $fet->cdt;
                            $empcode = $fet->empcode;
                            $invtype = $fet->invtype;
                            $invno = $fet->invno;
                            $cinvno = $fet->cinvno;
                            $userdt = $fet->userdt;
                            $vendornm = $fet->vendornm;
                            $projnm = $fet->projnm;
                            $joborder = $fet->joborder;
                            $org = $fet->org;
                            $uniqid = $fet->uniqid;
                            $status = $fet->status;
                            $descp_commer = $fet->descp_commer;
                            $modify_dt_commer = $fet->modify_dt_commer;
                            $modify_dt_financ = $fet->modify_dt_financ;
                            $chkstat = $fet->chkstat;
                            $is_cancel = $fet->is_cancel;
                            $organisation = $fet->organisation;

                            if($is_cancel ==1){
                                $invno=$cinvno;
                                $cancel_date=date("d-m-Y",strtotime($fet->cancel_date));
                                $stmsg="<strong style='color:red;'>Cancelled</strong>";
                            }else if($chkstat =="1")$stmsg="<strong style='color:orange;'>Pending</strong>";
                            else if($chkstat == "2")$stmsg="<strong style='color:orange;'>Commerce Approved</strong>";
                            else if($chkstat == "3")$stmsg="<strong style='color:green;'>Approved</strong>";
                            else if($chkstat == "4")$stmsg="<strong style='color:red;'>Recheck Request</strong>";

                            //=====updated======================
                            if ($modify_dt_financ!=NULL && $modify_dt_financ!='' && $modify_dt_financ!='0000-00-00') {
                                $mydate = date('d-m-Y', strtotime($modify_dt_financ));
                            } else {
                                $mydate = '';
                            }
                            if ($modify_dt_commer!=NULL && $modify_dt_commer!='' && $modify_dt_commer!='0000-00-00') {
                                $modify_dt_commer = date('d-m-Y', strtotime($modify_dt_commer));
                            } else {
                                $modify_dt_commer = '';
                            }
                            //=====updated======================

                            $vndr = getDtls($con,'vendor_name','prj_vendor','id',$vendornm);	
                            ?>

                            <tr style="background-color:#f5f0f4;"> 
                            <td><?=$i?></td>
                            <td><?=ucwords(strtolower($vndr))?></td>
                            <td><?=$invno?></td>
                            <td><?php echo date('d-m-Y', strtotime($userdt)); ?></td>
                            <td><?=ucwords(strtolower($organisation))?></td>
                            <td><?php echo date('d-m-Y', strtotime($cdt)); ?></td>
                            <td><?=$modify_dt_commer?></td>
                            <td><?=$mydate?></td>
                            <td><?=$stmsg?></td>
                            
                            </tr> 
                    <?php $i++; } ?>
                        </tbody>
                </table>

                    <?php } else if($empids == '18' || $empids == '13'){ ?>	

                        <?php
                            $inn = "";
                            $i=1;
                            $result = mysqli_query($con,"SELECT * FROM fin_voucher WHERE (status='3' OR is_cancel=1) $dtstmt $orgstmt1 ORDER BY id DESC");  
                            while($fet=mysqli_fetch_object($result))
                            {
                            $idp = $fet->id;
                            $refno = $fet->refno;
                            $enterby = $fet->enterby;
                            $cdt = $fet->cdt;
                            $empcode = $fet->empcode;
                            $invtype = $fet->invtype;
                            $invno = $fet->invno;
                            $cinvno = $fet->cinvno;
                            $userdt = $fet->userdt;
                            $vendornm = $fet->vendornm;
                            $projnm = $fet->projnm;
                            $joborder = $fet->joborder;
                            $org = $fet->org;
                            $uniqid = $fet->uniqid;
                            $status = $fet->status;
                            $descp_commer = $fet->descp_commer;
                            $modify_dt_commer = $fet->modify_dt_commer;
                            $modify_dt_financ = $fet->modify_dt_financ;
                            $chkstat = $fet->chkstat;
                            $is_cancel = $fet->is_cancel;

                            if($is_cancel ==1){
                                $cancel_date=date("d-m-Y",strtotime($fet->cancel_date));
                                $invno=$cinvno;
                                $stmsg="<strong style='color:red;'>Cancelled</strong>";
                            }else if($chkstat =="1")$stmsg="<strong style='color:orange;'>Pending</strong>";
                            else if($chkstat == "2")$stmsg="<strong style='color:orange;'>Commerce Approved</strong>";
                            else if($chkstat == "3")$stmsg="<strong style='color:green;'>Approved</strong>";
                            else if($chkstat == "4")$stmsg="<strong style='color:red;'>Recheck Request</strong>";
                            $vndr = getDtls($con,'vendor_name','prj_vendor','id',$vendornm);

                            //=====updated======================
                            if ($modify_dt_financ!=NULL && $modify_dt_financ!='' && $modify_dt_financ!='0000-00-00') {
                                $modify_dt_financ = date('d-m-Y', strtotime($modify_dt_financ));
                            } else {
                                $modify_dt_financ = '';
                            }
                            if ($modify_dt_commer!=NULL && $modify_dt_commer!='' && $modify_dt_commer!='0000-00-00') {
                                $modify_dt_commer = date('d-m-Y', strtotime($modify_dt_commer));
                            } else {
                                $modify_dt_commer = '';
                            }
                            //=====updated======================

                            ?>

                            <tr style="background-color:#f5f0f4;"> 
                            <td><?php echo $i; ?></td>
                            <td><?php echo $vndr; ?></td>
                            <td><?php echo $invno; ?></td>
                            <td><?php echo $invtype; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($userdt)); ?></td>
                            <td><?php echo date('d-m-Y', strtotime($cdt)); ?></td>
                            <td><?php echo $modify_dt_commer; ?></td>
                            <td><?php echo $modify_dt_financ; ?></td>
                            <td><?php echo $stmsg; ?></td>
                            </tr> 
                    <?php  $i++;}  ?>
                </tbody>
            </table>
            <?php } else{
                ?>
                <div align="center"><strong style="color:red;">! Only for Authorised Users</strong></div>
                <?php
                } ?>	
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
$mpdf->Output("Vendor_Invoice_Processing_pdfdownload_live".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
$mpdf->Output();


?>