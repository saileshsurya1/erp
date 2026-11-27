<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once '../../../new_header.php';

?>
<?php
$fin_id = $_GET['fin_id'];
$org_id = $_GET['org_id'];
$query= mysqli_query($con,"SELECT x.*,x.`id` as xid,y.`id`,y.`companynm`,b.`id`,b.`fullname`,c.`organisation` FROM `fin_rxil_discounting` x,`prj_creditor` y,`mstr_emp` b,`prj_organisation` c WHERE x.`finacer_id`=y.`id` AND x.`created_by`=b.`id` AND x.`organ_id`=c.`id` AND x.finacer_id = $fin_id AND x.organ_id = $org_id GROUP BY y.`companynm`,x.`organ_id` ORDER BY x.`id` DESC");  
$qry_fetch = mysqli_fetch_object($query); 

//total limit
// $financer_id = mysqli_real_escape_string($con, $qry_fetch->finacer_id);
// $organ_id = mysqli_real_escape_string($con, $qry_fetch->organ_id);
// $limit_qry = mysqli_query($con, "SELECT total_amount FROM fin_rxil_financer WHERE financer_id = '$financer_id' AND orgnz_id='$organ_id' AND status = 1");

// if ($limit_qry) {
//     $limit_qry_row = mysqli_fetch_object($limit_qry);
//     $totallimit_qry = $limit_qry_row->total_amount ? $limit_qry_row->total_amount : 0.00;
// } else {
//     $totallimit_qry = 0.00;
// } 

$totallimit_qry = 0;
//$totalLimit1 = 0;

$financer_id = mysqli_real_escape_string($con, $qry_fetch->finacer_id);
$organ_id = mysqli_real_escape_string($con, $qry_fetch->organ_id);
$Limit = 0.00;
$today = date('Y-m-d'); // Define $today

$banks = [];
$sql = "SELECT d.bank_id 
      FROM fin_rxil_financer_dtls d
      JOIN fin_rxil_financer a ON a.id = d.financer_id
      WHERE a.financer_id = $financer_id AND a.orgnz_id = $organ_id AND a.valid_dt <= '$today' AND a.valid_upto >= '$today' AND a.status = 1";

$result = mysqli_query($con, $sql);
if ($result) {
  while ($row = mysqli_fetch_assoc($result)) {
      $banks[] = $row;
  }
}

foreach ($banks as $bank) {
  $bank_id = intval($bank['bank_id']);

  $limitqry = mysqli_query($con, "
      SELECT limit_val, valid_dt, valid_upto 
      FROM fin_rxil_bnk_limit 
      WHERE bank_id = $bank_id 
        AND orgnz_id = $organ_id 
        AND status = 1 
        AND valid_dt <= '$today' 
        AND valid_upto >= '$today' 
      ORDER BY id DESC 
      LIMIT 1
  ");

  if ($limitqry && mysqli_num_rows($limitqry) > 0) {
      $limitdata = mysqli_fetch_assoc($limitqry);
      $limit = floatval($limitdata['limit_val']);
  } else {
      $totallimit_qry = 0.00;
  }

  $totallimit_qry += $limit;
}
//limit used
$limit_used_qry = mysqli_query($con, "SELECT SUM(request_amount) AS limit_used FROM fin_rxil_discounting WHERE finacer_id = $qry_fetch->finacer_id AND organ_id = $organ_id AND status = 1");
$limit_used_row = mysqli_fetch_object($limit_used_qry);
$totalLimit_used = $limit_used_row->limit_used ? $limit_used_row->limit_used : 0.00;
//limit process
$limit_process_qry = mysqli_query($con, "SELECT SUM(request_amount) AS limit_process FROM fin_rxil_discounting WHERE finacer_id = $qry_fetch->finacer_id AND organ_id = $organ_id AND status NOT IN(1,6)");
$limit_process_row = mysqli_fetch_object($limit_process_qry);
$totalLimit_process = $limit_process_row->limit_process ? $limit_process_row->limit_process : 0.00;

$limit_available = $totallimit_qry - ($totalLimit_used + $totalLimit_process); 
?>
<?php
function convert_number_to_words($number) {
  $hyphen = '-';
  $conjunction = ' and ';
  $separator = ', ';
  $negative = 'negative ';
  $decimal = ' point ';
  $dictionary = array(
      0 => 'zero',
      1 => 'one',
      2 => 'two',
      3 => 'three',
      4 => 'four',
      5 => 'five',
      6 => 'six',
      7 => 'seven',
      8 => 'eight',
      9 => 'nine',
      10 => 'ten',
      11 => 'eleven',
      12 => 'twelve',
      13 => 'thirteen',
      14 => 'fourteen',
      15 => 'fifteen',
      16 => 'sixteen',
      17 => 'seventeen',
      18 => 'eighteen',
      19 => 'nineteen',
      20 => 'twenty',
      30 => 'thirty',
      40 => 'forty',
      50 => 'fifty',
      60 => 'sixty',
      70 => 'seventy',
      80 => 'eighty',
      90 => 'ninety',
      100 => 'hundred',
      1000 => 'thousand',
      1000000 => 'million',
      1000000000 => 'billion',
      1000000000000 => 'trillion',
      1000000000000000 => 'quadrillion',
      1000000000000000000 => 'quintillion'
  );

  if (!is_numeric($number)) {
      return false;
  }

  if (($number >= 0 && (int) $number < 0) || (int) $number < 0 - PHP_INT_MAX) {
      // overflow
      trigger_error(
          'convert_number_to_words only accepts numbers between -' . PHP_INT_MAX . ' and ' . PHP_INT_MAX,
          E_USER_WARNING
      );
      return false;
  }

  if ($number < 0) {
      return $negative . convert_number_to_words(abs($number));
  }

  $string = $fraction = null;

  if (strpos($number, '.') !== false) {
      list($number, $fraction) = explode('.', $number);
  }

  switch (true) {
      case $number < 21:
          $string = $dictionary[$number];
          break;
      case $number < 100:
          $tens = ((int) ($number / 10)) * 10;
          $units = $number % 10;
          $string = $dictionary[$tens];
          if ($units) {
              $string .= $hyphen . $dictionary[$units];
          }
          break;
      case $number < 1000:
          $hundreds = $number / 100;
          $remainder = $number % 100;
          $string = $dictionary[$hundreds] . ' ' . $dictionary[100];
          if ($remainder) {
              $string .= $conjunction . convert_number_to_words($remainder);
          }
          break;
      default:
          $baseUnit = pow(1000, floor(log($number, 1000)));
          $numBaseUnits = (int) ($number / $baseUnit);
          $remainder = $number % $baseUnit;
          $string = convert_number_to_words($numBaseUnits) . ' ' . $dictionary[$baseUnit];
          if ($remainder) {
              $string .= $remainder < 100 ? $conjunction : $separator;
              $string .= convert_number_to_words($remainder);
          }
          break;
  }

  if (null !== $fraction && is_numeric($fraction)) {
      $string .= $decimal;
      $words = array();
      foreach (str_split((string) $fraction) as $number) {
          $words[] = $dictionary[$number];
      }
      $string .= implode(' ', $words);
  }

  return $string;
}
?>
<div id="page-wrapper">
  <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 fw-bolder text-center">Bill Discounting Report View
               <span class="float-right list_icon mt-1">
                   <a onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                </span>
            </h4>
         </div>
      </div>
      <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> 
            <div class=" col-lg-3 col-md-3 col-sm-3 col-xs-12 panel-title pull-right p-0">
               <div class="list_icon text-right mr-1">
                  <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadpdf()" id="datapdfformat" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                  <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel()" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
               </div>
            </div>
             <h5 class="fw-bolder border-bottom">Basic:</h5>
                <form name="form" method="post" class="forms-sample">
                   <div class="form-row mt-1">
                    <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
                     <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear_cal">Financer:</label>
                              <?php echo $qry_fetch->companynm; ?>                            
                         </div>
                      </div>
                      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear_cal">Organisation:</label>
                              <?php echo $qry_fetch->organisation; ?>                            
                         </div>
                      </div>
                      </div>
                      <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Total Limit:</label>
                            <?php echo '₹' . number_format($totallimit_qry, 2); ?>                     
                         </div>
                      </div>
                      
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Limit Used:</label>
                            <?php echo '₹' . number_format($totalLimit_used,2);?>
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Limit Process:</label>
                            <?php echo '₹' . number_format($totalLimit_process,2);?>
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Limit Available:</label>
                            <?php echo '₹' . number_format($limit_available,2);?>
                         </div>
                      </div>
                   </div>
                   <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                   <h5 class="border-bottom fw-bolder">Approved Request Details:</h5>
                   <div class="table-responsive">
                       <table class='table table-bordered' style='width: 100%;'>
                           <thead>
                               <tr>
                                   <th>Sl No.</th>
                                   <th>Request No</th>
                                   <th>Created By</th>
                                   <th>Created On</th>
                                   <th>Organisation</th>
                                   <th>Financer</th>
                                   <th>Request Amount</th>
                                   <th>Status</th>
                               </tr>
                           </thead>
                           <tbody>
                               <?php
                               $i = 1;
                               $total_amount = 0;
                               $approve_qry = mysqli_query($con, "SELECT x.*, x.`id` AS xid, y.`id` AS org_id, y.`organisation`, a.`id` AS sub_id, a.`companynm`, b.`id` AS emp_id, b.`fullname` FROM `fin_rxil_discounting` x JOIN `prj_organisation` y ON x.`organ_id` = y.`id` JOIN `mstr_emp` b ON x.`created_by` = b.`id` JOIN `prj_creditor` a ON x.`finacer_id` = a.`id` WHERE x.`finacer_id` = $fin_id AND x.`organ_id` = $qry_fetch->organ_id AND x.`status` = 1");

                               if (mysqli_num_rows($approve_qry) > 0) {
                               while ($fetch_qry = mysqli_fetch_object($approve_qry)) {
                                   $total_amount += $fetch_qry->request_amount;
                                   ?>
                                   <tr>
                                       <td><?php echo $i; ?></td>
                                       <td><?php echo $fetch_qry->discount_req_no; ?></td>
                                       <td><?php echo $fetch_qry->fullname; ?></td>
                                       <td><?php echo date('d-m-Y H:i:s',strtotime($fetch_qry->created_on)); ?></td>
                                       <td><?php echo $fetch_qry->organisation; ?></td>
                                       <td><?php echo $fetch_qry->companynm; ?></td>
                                       <td><?php echo '₹' . number_format($fetch_qry->request_amount, 2); ?></td>
                                       <td><?php echo 'Approved'; // Assuming status is always "Approved" ?></td>
                                   </tr>
                                   <?php
                                   $i++;
                               }
                               ?>
                               <tr>
                                   <td colspan='6' class='fw-bolder'>Total Amount</td>
                                   <td class='fw-bolder'><?php echo '₹' . number_format($total_amount, 2); ?></td>
                                   <td></td>
                               </tr>
                               <tr>
                                   <td colspan='6' class='fw-bolder'>Total Amount In Words</td>
                                   <td class='fw-bolder'><?php echo ucfirst(convert_number_to_words($total_amount)) . ' rupees only'; ?></td>
                                   <td></td>
                               </tr>
                               <?php
                                } else {
                                    ?>
                                    <tr>
                                        <td colspan="9" class="text-center"><span style="color:red">!! No data found</span></td>
                                    </tr>
                                    <?php
                                }
                                ?>
                           </tbody>
                       </table>
                   </div>
               </div>


               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                   <h5 class="border-bottom fw-bolder">Pending Request Details:</h5>
                   <div class="table-responsive">
                     <table class='table table-bordered' style='width: 100%;'>
                         <thead>
                             <tr>
                                 <th>Sl No.</th>
                                 <th>Request No</th>
                                 <th>Created By</th>
                                 <th>Created On</th>
                                 <th>Organisation</th>
                                 <th>Financer</th>
                                 <th>Request Amount</th>
                                 <th>Status</th>
                             </tr>
                         </thead>
                         <tbody>
                               <?php
                               $i = 1;
                               $total_amount = 0;
                               $approve_qry = mysqli_query($con, "SELECT x.*, x.`id` AS xid, y.`id` AS org_id, y.`organisation`, a.`id` AS sub_id, a.`companynm`, b.`id` AS emp_id, b.`fullname` FROM `fin_rxil_discounting` x JOIN `prj_organisation` y ON x.`organ_id` = y.`id` JOIN `mstr_emp` b ON x.`created_by` = b.`id` JOIN `prj_creditor` a ON x.`finacer_id` = a.`id` WHERE x.`finacer_id` = $fin_id AND x.`organ_id` = $qry_fetch->organ_id AND x.`status` NOT IN (1,6)");
                               if (mysqli_num_rows($approve_qry) > 0) {
                               while ($fetch_qry = mysqli_fetch_object($approve_qry)) {
                                   $total_amount += $fetch_qry->request_amount;
                                   ?>
                                   <tr>
                                       <td><?php echo $i; ?></td>
                                       <td><?php echo $fetch_qry->discount_req_no; ?></td>
                                       <td><?php echo $fetch_qry->fullname; ?></td>
                                       <td><?php echo date('d-m-Y H:i:s',strtotime($fetch_qry->created_on)); ?></td>
                                       <td><?php echo $fetch_qry->organisation; ?></td>
                                       <td><?php echo $fetch_qry->companynm; ?></td>
                                       <td><?php echo '₹' . number_format($fetch_qry->request_amount, 2); ?></td>
                                       <td><?php 
                                            if($fetch_qry->status == '0' OR $fetch_qry->status == '2') {echo 'Pending';}else if($fetch_qry->status == '3') {echo 'Recheck';}
                                                else if($fetch_qry->status == '4') {echo 'Hold';}
                                                else {echo 'NA';}
                                           ?></td>
                                   </tr>
                                   <?php
                                   $i++;
                               }
                               ?>
                               <tr>
                                   <td colspan='6' class='fw-bolder'>Total Amount</td>
                                   <td class='fw-bolder'><?php echo '₹' . number_format($total_amount, 2); ?></td>
                                   <td></td>
                               </tr>
                               <tr>
                                   <td colspan='6' class='fw-bolder'>Total Amount In Words</td>
                                   <td class='fw-bolder'><?php echo ucfirst(convert_number_to_words($total_amount)) . ' rupees only'; ?></td>
                                   <td></td>
                               </tr>
                               <?php
                                } else {
                                    ?>
                                    <tr>
                                        <td colspan="9" class="text-center"><span style="color:red">!! No data found</span></td>
                                    </tr>
                                    <?php
                                }
                                ?>
                           </tbody>
                     </table>
                   </div>
               </div>
            </form>
         </div>
      </div>
  </section>
</div>
    <!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php'); ?>

<script>
   $(function () {
      $('[data-toggle="tooltip"]').tooltip()
   });
</script>
<script type="text/javascript">
 $(document).ready(function(){
   ezoom.onInit($('#imgDiv img'), {
      hideControlBtn: false,
      onClose: function (result) {
         console.log(result);
      },
      onRotate: function (result) {
         console.log(result);
      },
   });

});

// function amountInWords($amount) {
//     $formatter = new NumberFormatter('en', NumberFormatter::SPELLOUT);
//     return ucfirst($formatter->format($amount));
// }

function downloadexcel() {
    var view_id = "<?php echo isset($_GET['fin_id']) ? $_GET['fin_id'] : ''; ?>";
    var org_id = "<?php echo isset($_GET['org_id']) ? $_GET['org_id'] : ''; ?>";
    if (view_id && org_id) {
        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/RXIL/bill_discount_report/report_view_excel.php?view_id=" + view_id + "&organisation=" + org_id );
    } else {
        alert("No view ID specified.");
    }
}
function downloadpdf() {
    var view_id = "<?php echo isset($_GET['fin_id']) ? $_GET['fin_id'] : ''; ?>";
    var org_id = "<?php echo isset($_GET['org_id']) ? $_GET['org_id'] : ''; ?>";
    if (view_id && org_id) {
        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/RXIL/bill_discount_report/report_view_pdf.php?view_id=" + view_id + "&organisation=" + org_id );
    } else {
        alert("No view ID specified.");
    }
}

</script>
