<?php
require_once('../../auth.php'); 
require_once('../../config.php');
include_once('mpdf/mpdf/mpdf.php');

$mpdf = $mpdf = new mPDF('c',    // mode - default ''
 '',    // format - A4, for example, default ''
 9,     // font size - default 0
 'Calibri',    // default font family
 15,    // margin_left
 15,    // margin right
 16,    // margin top
 16,    // margin bottom
 9,     // margin header
 9,     // margin footer
 'P');  // L - landscape, P - portrait
 
// $stylesheet = file_get_contents('mpdf/mpdf/mpdf.css'); // external css
// $mpdf->WriteHTML($stylesheet,1);
$mpdf->setFooter('{PAGENO}'); 

ob_start();
?>

<style>
table {
  border-collapse: collapse;
}

table, td, th {
  border: 1px solid black;
}

</style>


<div id="page_print">
  <div id="print_header">
    <h3>Account Wise Payment Entry</h3>
  </div>
  <div id="print_body">
    <div class="full_page">
      <table class="table table-striped">
        <thead>
          <tr>
            <th>Sl. No.</th>
            <th>Employee Name</th>
            <th>Employee Code</th>
            <th>Amount</th>
            <th>Total Credit</th>
            <th>Total Debit</th>
            <th>Balance</th>
          </tr>
        </thead> 
        <tbody>
<?php

if(isset($_POST['orgn'])){

  $orgns = $_POST['orgn'];
  
}

$sql = mysqli_query($con,"select DISTINCT employee_name from exp_journal_entry where organisation='$orgns'");
              
               $total_results = mysqli_num_rows($sql);
               $i=1;
               if($total_results>0)
               {
                while($row=mysqli_fetch_object($sql)){ ?>
              <tr>            
                <td><?php echo $i; ?></td>
                <td><?php $fnmsql=mysqli_query($con,"select fullname from mstr_emp where id='$row->employee_name'");
                      $fnm=mysqli_fetch_object($fnmsql);
                 ?>
                   <?php echo $fnm->fullname; ?></td>
                <?php  

                $empcode=mysqli_query($con,"select emp_cre_id from hr_assign_department where empname_id ='$row->employee_name' and status='1'");
                  
                  $rows=mysqli_num_rows($empcode);
                  if($rows>0){
                    $empcode=mysqli_fetch_object($empcode);
                    $empcode=$empcode->emp_cre_id;
                  }else{
                    $empcode="NA";
                  }   ?>                  
                <td> 
                  <?php echo $empcode;  ?>                  
                </td>
                
                <?php $ext=mysqli_query($con,"select * from fin_opening_balance where seltypname='$row->employee_name' and orgnsn='$orgns'");
                if(mysqli_num_rows($ext)>0){
                  $dta=mysqli_fetch_object($ext);
                  $amount=$dta->opnbalamt;
                }else{
                  $amount=0;
                }
                 ?>
                <td> <?php echo $amount; ?></td>
                
                <?php 
                $sqlamount=mysqli_query($con,"select y.amount from exp_journal_entry x,exp_journal_expenditure y where x.`organisation`='$orgns' and x.employee_name='$row->employee_name' and x.id=y.journal_id  order by x.id desc");

                $rows=mysqli_num_rows($sqlamount);
                  
                  $ttldebit=0;
                  while($dataamount=mysqli_fetch_object($sqlamount)){ 
                    $debit=$dataamount->amount;
                    $ttldebit=$ttldebit+$debit;
                  }   ?>
                <td>
                  <?php   $ttlcredit="0"; 
                      echo $ttlcredit; ?>
                  </td>
                <td><?php echo $ttldebit; ?></td>
                <td><?php $bal=$amount-$ttldebit+$ttlcredit; echo $bal; ?></td>
              </tr>


<?php $i++; }  }?>
      </tbody>
              </table>              
      
  </div>
 </div>
</div>
<?php
$orgnm=mysqli_query($con,"select * from prj_organisation where `status`='1' and id='$orgns'");
$orgdetl=mysqli_fetch_object($orgnm);    

$html = ob_get_contents();
ob_end_clean();
//echo $html;
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('expense ledger-'.$orgdetl->organisation.'.pdf', 'I'); 
exit;
?>