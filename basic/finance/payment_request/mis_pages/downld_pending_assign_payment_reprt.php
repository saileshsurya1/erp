<?php 
 error_reporting(0);
 require_once('../../../auth.php');
 require_once('../../../config.php');
 require_once("../../../tender/mpdf/mpdf.php");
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
    Pending Payment Report
</div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');    
 ob_start();       
?>
<html lang="en">
    <head>
</head>
<!-- <body onload="window.print();"> -->
    <body>
    <div class="panel-body">
         <div class="table-responsive">
         <table class="table table-striped table-bordered" id="tm_table">
          <thead>
            <tr class="bg-dark">   
              <th>#</th>
              <th>Organisation Name</th>
              <th>Account Name</th>
              <th>Account Number</th>
              <th>Bank Name</th>
              <th>Branch Name</th>
              <th>Upload By</th>
              <th>Request For</th>
              <th>PR No.</th>
              <th>Payee Name.</th>
              <th>Transaction Type</th>
              <th>Credit</th>
              <th>Debit</th>
              <th>Upload Date</th>
              <th>Transaction Date</th>
              <th>Delay</th>
              <th>STG-1 APV DATE</th>
              <th>Approver</th>
              <th>Delay</th>
            </tr> 
            </thead>
            <tbody>
              <?php
                $whrcon=""; 
                if ($_GET['req_for']) {
                $req_for = $_GET['req_for'];
                $whrcon .=" AND x.trnscto LIKE '%".$req_for."%' ";
                }
                if ($_GET['orgpdfrm']) {
                $orgpdfrm = $_GET['orgpdfrm'];
                $whrcon .=" AND x.orgnsn_name='".$orgpdfrm."' ";
                }
                if ($_GET['bnkaccnt']) {
                $bnkaccnt = $_GET['bnkaccnt'];
                $whrcon .=" AND z.bnkacc_id='".$bnkaccnt."' ";
                }
                if ($_GET['from_date'] && $_GET['to_date']) {
                $date1 = date("Y-m-d", strtotime($_GET['from_date']));
                $date2 = date("Y-m-d", strtotime($_GET['to_date']));
                $whrcon .="  AND DATE(y.`transac_dt`) BETWEEN '$date1' AND '$date2' ";
                }
                if ($_GET['hiddt']) {
                $hiddt = $_GET['hiddt'];
                }else{
                $hiddt = " ";
                }
                $start = $_GET['start'];
                $limit = $_GET['limit']; 
                // $result = mysqli_query($con,"SELECT x.*, x.id as payentid, y.*, y.id as bnkimpid, z.* FROM `fin_payment_entry` x, `fin_banking_imports` y, `fin_statement_preview` z WHERE x.`bnkimprt_id`=y.`id` AND x.`statement_id`=z.`id` AND x.`pay_approval_stat`='1' AND z.`status`='1' ORDER BY y.`transac_dt` DESC");
                if($_GET['hiddt']!=''){
                  $result = mysqli_query($con,"SELECT x.*, x.id as payentid, y.*, y.id as bnkimpid, z.* FROM `fin_payment_entry` x, `fin_banking_imports` y, `fin_statement_preview` z WHERE x.`bnkimprt_id`=y.`id` AND x.`statement_id`=z.`id` AND x.`pay_approval_stat`='1' AND z.`status`='1' ".$whrcon." ORDER BY y.`transac_dt` DESC limit $start,$limit");
                }else{
                  $result = mysqli_query($con,"SELECT x.*, x.id as payentid, y.*, y.id as bnkimpid, z.* FROM `fin_payment_entry` x, `fin_banking_imports` y, `fin_statement_preview` z WHERE x.`bnkimprt_id`=y.`id` AND x.`statement_id`=z.`id` AND x.`pay_approval_stat`='1' AND z.`status`='1' ORDER BY y.`transac_dt` DESC limit $start,$limit");
                }
                $i=1;
               while($fetch=mysqli_fetch_object($result))
               {
                $bankresult = mysqli_query($con,"SELECT * FROM `fin_bankaccount` x WHERE `id`= ".$fetch->bnkacc_id);
                $fetchbank = mysqli_fetch_object($bankresult);
                if ($fetchbank->acc_type=='1') 
                {
                  $tablename = "fin_bank";
                }else if($fetchbank->acc_type=='2'){
                  $tablename = "fin_work_capital";
                }
                $bnkqr = mysqli_query($con, "SELECT x.*, y.organisation FROM ".$tablename." x, `prj_organisation` y WHERE x.`orgname`=y.`id` AND x.`id`= '".$fetchbank->bnkname."'");
                $bankdetails = mysqli_fetch_object($bnkqr);
                $orgns=$bankdetails->organisation ? $bankdetails->organisation:'Not Available';
                $bnkname = $bankdetails->bnkname ? $bankdetails->bnkname:'Not Available';
                $branchname = $bankdetails->branch ? $bankdetails->branch:'Not Available';
                $accntname=$fetchbank->accnm ? $fetchbank->accnm:'Not Available';//account name
                $accntnumber=$fetchbank->accntnum ? $fetchbank->accntnum:'Not Available';//account name
                $empresult = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE `id`= ".$fetch->upload_by);
                $empdetails=mysqli_fetch_object($empresult);
               ?>
              <tr>
               <td><?php echo $i; ?></td>
               <td><?php echo $orgns; ?></td>
               <td><?php echo $accntname; ?></td>
               <td><?php echo $accntnumber; ?></td>
               <td><?php echo $bnkname; ?></td>
               <td><?php echo $branchname; ?></td>
               <td><?php echo $empdetails->fullname; ?></td>
               <td><?php echo $fetch->trnscto; ?></td>
               <td><?php echo $fetch->pr_num ? $fetch->pr_num:"Not Given"; ?></td>
               <td><?php echo $fetch->payee_name ? $fetch->payee_name:"Not Given"; ?></td>
               <td><?php echo $fetch->transac_type ? $fetch->transac_type:"Not Given"; ?></td>
               <td><?php if($fetch->transac_type == 'Credit'){ echo $fetch->transac_amt;}else{echo '0.00' ;} ?></td>
                <td><?php if($fetch->transac_type == 'Debit'){ echo $fetch->transac_amt;}else{echo '0.00' ;} ?></td>
               <td><?php echo $fetch->upload_dt ? $fetch->upload_dt:"Not Given"; ?></td>
               <td><?php echo $fetch->transac_dt ? $fetch->transac_dt:"Not Given"; ?></td>
               <td>
                 <?php 
                  $uploaddt = date('Y-m-d', strtotime($fetch->upload_dt));
                  $transcdt = date('Y-m-d', strtotime($fetch->transac_dt));
                  $days = (strtotime($uploaddt) - strtotime($transcdt)) / (60 * 60 * 24);
                  print $days;
                 ?>
               </td>
               <td><?php echo $fetch->frst_apprv_date ? $fetch->frst_apprv_date:"Not Given"; ?></td>
               <td>
                  <?php $fetch->frst_apprv;
                    $empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fetch->frst_apprv'");
                    $empnm = mysqli_fetch_object($empqr);
                    echo $empnm->fullname;
                  ?>
               </td>
               <td>
                 <?php 
                  $todatdt = date("Y-m-d");
                  $newsdate = date('Y-m-d', strtotime($fetch->frst_apprv_date));
                  $days = (strtotime($todatdt) - strtotime($newsdate)) / (60 * 60 * 24);
                  print $days;
                 ?>

               </td>
            </tr>
            <?php $i++; } ?>
            </tbody>
          </table>
        </table>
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
$mpdf->Output("journal_report_live".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
$mpdf->Output();


?>