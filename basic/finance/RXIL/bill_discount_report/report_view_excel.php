<?php
header("Cache-Control: no-cache, must-revalidate");
header("Content-type: application/x-msdownload");
header('Content-Type: application/vnd.ms-excel');
header('Content-Type: application/x-msexcel');
require_once('../../../auth.php');
require_once('../../../config.php');

$fin_id=$_GET['view_id'];
$org_id = $_GET['organisation'];
$query = "SELECT x.*,x.`id` as xid,y.`id`,y.`companynm`,b.`id`,b.`fullname`,c.`organisation` FROM `fin_rxil_discounting` x,`prj_creditor` y,`mstr_emp` b,`prj_organisation` c WHERE x.`finacer_id`=y.`id` AND x.`created_by`=b.`id` AND x.`organ_id`=c.`id` AND x.`finacer_id` = $fin_id AND x.`organ_id` = $org_id";

$result = mysqli_query($con, $query); 
$qry_fetch = mysqli_fetch_object($result);
//total limit
$financer_id = mysqli_real_escape_string($con, $qry_fetch->finacer_id);
$organ_id = mysqli_real_escape_string($con, $qry_fetch->organ_id);
// $limit_qry = mysqli_query($con, "SELECT total_amount FROM fin_rxil_financer WHERE financer_id = '$financer_id' AND orgnz_id='$organ_id' AND status = 1");

// if ($limit_qry) {
//     $limit_qry_row = mysqli_fetch_object($limit_qry);
//     $totallimit_qry = $limit_qry_row->total_amount ? $limit_qry_row->total_amount : 0.00;
// } else {
//     $totallimit_qry = 0.00;
// } 
//limit used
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
$limit_process_qry = mysqli_query($con, "SELECT SUM(request_amount) AS limit_process FROM fin_rxil_discounting WHERE finacer_id = $qry_fetch->finacer_id AND organ_id = $organ_id AND status NOT IN (1,6)");
$limit_process_row = mysqli_fetch_object($limit_process_qry);
$totalLimit_process = $limit_process_row->limit_process ? $limit_process_row->limit_process : 0.00;

$limit_available = $totallimit_qry - ($totalLimit_used + $totalLimit_process); 

$filename = "Bill Discount Report Excel.xls";
header("Content-Disposition: attachment; filename=$filename");
?>
<?php
function convert_number_to_words($number) {
    $hyphen      = '-';
    $conjunction = ' and ';
    $separator   = ', ';
    $negative    = 'negative ';
    $decimal     = ' point ';
    $dictionary = [
    0                   => 'Zero',
    1                   => 'One',
    2                   => 'Two',
    3                   => 'Three',
    4                   => 'Four',
    5                   => 'Five',
    6                   => 'Six',
    7                   => 'Seven',
    8                   => 'Eight',
    9                   => 'Nine',
    10                  => 'Ten',
    11                  => 'Eleven',
    12                  => 'Twelve',
    13                  => 'Thirteen',
    14                  => 'Fourteen',
    15                  => 'Fifteen',
    16                  => 'Sixteen',
    17                  => 'Seventeen',
    18                  => 'Eighteen',
    19                  => 'Nineteen',
    20                  => 'Twenty',
    30                  => 'Thirty',
    40                  => 'Forty',
    50                  => 'Fifty',
    60                  => 'Sixty',
    70                  => 'Seventy',
    80                  => 'Eighty',
    90                  => 'Ninety',
    100                 => 'Hundred',
    1000                => 'Thousand',
    1000000             => 'Million',
    1000000000          => 'Billion',
    1000000000000       => 'Trillion',
    1000000000000000    => 'Quadrillion',
    1000000000000000000 => 'Quintillion'
];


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
            $tens   = ((int) ($number / 10)) * 10;
            $units  = $number % 10;
            $string = $dictionary[$tens];
            if ($units) {
                $string .= $hyphen . $dictionary[$units];
            }
            break;
        case $number < 1000:
            $hundreds  = $number / 100;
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
        $words = [];
        foreach (str_split((string) $fraction) as $number) {
            $words[] = $dictionary[$number];
        }
        $string .= implode(' ', $words);
    }

    return $string;
} 
?>
<!--Basic Details-->
<table border="1">
    <thead class="bg-dark">
        <tr >
            <th colspan='6' class="text-center">Bill Discount Report</th>
        </tr>
        <tr >
            <th colspan='6' class="text-center">Basic</th>  
        </tr>
        <tr style="background-color: #e9ecef;">
            <th>Financer</th>
            <th>Organisation</th>
            <th>Total Limit</th>
            <th>Limit Used</th>
            <th>Limit Process</th>
            <th>Limit Available</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><?php echo $qry_fetch->companynm; ?></td>
            <td><?php echo $qry_fetch->organisation; ?></td>
            <td><?php echo number_format($totallimit_qry,2); ?></td>
            <td><?php echo number_format($totalLimit_used,2); ?></td>
            <td><?php echo number_format($totalLimit_process,2); ?></td>
            <td><?php echo number_format($limit_available,2); ?></td>
        </tr>
    </tbody>
</table>

<!--Approved Record Details-->
<table border="1" class="table table-striped table-bordered table-hover">
    <thead class="bg-dark">
        <tr >
            <th colspan='6'>Approved Request Details</th>
        </tr>
        <tr style="background-color: #e9ecef;">
            <th>Sl No</th>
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
       $approve_qry = mysqli_query($con, "SELECT x.*, x.`id` AS xid, y.`id` AS org_id, y.`organisation`, a.`id` AS sub_id, a.`companynm`, b.`id` AS emp_id, b.`fullname` FROM `fin_rxil_discounting` x JOIN `prj_organisation` y ON x.`organ_id` = y.`id` JOIN `mstr_emp` b ON x.`created_by` = b.`id` JOIN `prj_creditor` a ON x.`finacer_id` = a.`id` WHERE x.`finacer_id` = $fin_id AND x.`organ_id` = $org_id AND x.`status` = 1");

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
               <td><?php echo number_format($fetch_qry->request_amount, 2); ?></td>
               <td><?php echo 'Approved'; // Assuming status is always "Approved" ?></td>
           </tr>
           <?php
           $i++;
       }
       ?>
       <tr>
           <td colspan='6' class='fw-bolder'>Total Amount</td>
           <td class='fw-bolder'><?php echo number_format($total_amount, 2); ?></td>
           <td></td>
       </tr>
       <tr>
           <td colspan='6' class='fw-bolder'>Total Amount In Words</td>
           <td class='fw-bolder'><?php echo ucfirst(convert_number_to_words($total_amount)) . ' rupees only'; ?></td>
           <td></td>
       </tr>
   </tbody>
</table>
<!--Pending Record Details-->
<table border="1" class="table table-striped table-bordered table-hover">
    <thead class="bg-dark">
        <tr >
            <th colspan='6'>Pending Request Details</th>
        </tr>
        <tr style="background-color: #e9ecef;">
            <th>Sl No</th>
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
       $approve_qry = mysqli_query($con, "SELECT x.*, x.`id` AS xid, y.`id` AS org_id, y.`organisation`, a.`id` AS sub_id, a.`companynm`, b.`id` AS emp_id, b.`fullname` FROM `fin_rxil_discounting` x JOIN `prj_organisation` y ON x.`organ_id` = y.`id` JOIN `mstr_emp` b ON x.`created_by` = b.`id` JOIN `prj_creditor` a ON x.`finacer_id` = a.`id` WHERE x.`finacer_id` = $fin_id AND x.`organ_id` = $org_id AND x.`status` NOT IN(1,6)");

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
               <td><?php echo number_format($fetch_qry->request_amount, 2); ?></td>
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
           <td class='fw-bolder'><?php echo number_format($total_amount, 2); ?></td>
           <td></td>
       </tr>
       <tr>
           <td colspan='6' class='fw-bolder'>Total Amount In Words</td>
           <td class='fw-bolder'><?php echo ucfirst(convert_number_to_words($total_amount)) . ' rupees only'; ?></td>
           <td></td>
       </tr>
   </tbody>
</table>