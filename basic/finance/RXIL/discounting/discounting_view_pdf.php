<?php
session_start();
require_once('../../../config.php');
include_once('../../../mpdf/mpdf/mpdf.php');
$mpdf = new mPDF('c',    // mode - default ''
 'A4-L',    // format - A4, for example, default ''
 11,     // font size - default 0
 'Calibri',    // default font family
 10,    // margin_left
 10,    // margin right
 10,    // margin top
 10,    // margin bottom
 5,     // margin header
 5,     // margin footer
 'L');  // L - landscape, P - portrait

$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: 500;">
   
</div>');
$mpdf->setFooter('{PAGENO}'); 
ob_start();
$sessionid = $_SESSION['ERP_SESS_ID'];
$id = $_GET["view_id"];
$query = "SELECT x.*, x.id AS xid, y.id, y.organisation, a.id, a.companynm, b.id, b.fullname 
          FROM fin_rxil_discounting x
          JOIN prj_organisation y ON x.organ_id = y.id
          JOIN mstr_emp b ON x.created_by = b.id
          JOIN prj_creditor a ON x.finacer_id = a.id
          WHERE x.id = $id";

$result = mysqli_query($con, $query); 

$fetch = mysqli_fetch_object($result);

// Sreedhar New Fetching details
$prjValue               = $fetch->prjValue;
$prjCreditLimitValue    = $fetch->prjCreditLimitValue;            
$prjDrCrBalance         = $fetch->prjDrCrBalance;        
$prjInprocessValue      = $fetch->prjInprocessValue;        
$prjBalanceValue        = $fetch->prjBalanceValue;   

$totalLimit = 0;
$totalLimit1 = 0;
$qry = mysqli_query($con, "SELECT request_amount FROM fin_rxil_discounting WHERE finacer_id=$fetch->finacer_id AND status IN(0,2)");
if ($qry) {
      while ($row = mysqli_fetch_object($qry)) {
          $totalLimit += $row->request_amount;
      }
      $limit_process = $totalLimit;
  } else {
      $limit_process = '0.00';
}
$qry1 = mysqli_query($con, "SELECT limit_used FROM fin_rxil_discounting WHERE finacer_id=$fetch->finacer_id AND status=1");
if ($qry) {
   while ($row1 = mysqli_fetch_object($qry1)) {
       $totalLimit1 += $row1->limit_used;
   }
   $limit_used = $totalLimit1;
  } else {
      $limit_used = '0.00';
}
$limit = $fetch->limit;
$limit_available = $limit - ($limit_used + $limit_process);

$limit_1 =number_format($limit);
$limit_used_1 = number_format($limit_used);
$limit_process_1 = number_format($limit_process);
$limit_available_1 = number_format($limit_available);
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
<div id="page_print">
     <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <!--Basic Details-->
                <table>
                    <thead class="bg-dark">
                        <tr>
                            <th colspan="6" class="text-center">DISCOUNT DETAILS</th>
                        </tr>
                        <tr>
                            <th colspan="6" class="text-center">Basic</th>
                        </tr>
                        <tr style="background-color: #e9ecef;">
                            <th>Request No.</th>
                            <th>Organisation</th>
                            <th>Financer</th>
                            <th>Created By</th>
                            <th>Created On</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php echo $fetch->discount_req_no; ?></td>
                            <td><?php echo $fetch->organisation; ?></td>
                            <td><?php echo $fetch->companynm; ?></td>
                            <td><?php echo $fetch->fullname; ?></td>
                            <td><?php echo date('d-m-Y H:i:s', strtotime($fetch->created_on)); ?></td>
                            <td>
                                <?php 
                                $stat = $fetch->status;
                                $statusLabels = [
                                    0 => ['label' => 'Raised', 'color' => '#ff9600'],
                                    1 => ['label' => 'Approved', 'color' => 'green'],
                                    2 => ['label' => 'Inprogress', 'color' => '#696cff'],
                                    3 => ['label' => 'Recheck', 'color' => '#a74402'],
                                    4 => ['label' => 'Hold', 'color' => '#696cff'],
                                    6 => ['label' => 'Reject', 'color' => '#ed063ed6'],
                                ];

                                $status = isset($statusLabels[$stat]) ? $statusLabels[$stat]['label'] : '';
                                $color = isset($statusLabels[$stat]) ? $statusLabels[$stat]['color'] : '';

                                echo '<b><span style="color: ' . $color . ';">' . $status . '</span></b>';
                                ?>    
                            </td>
                        </tr>
                    </tbody>
                </table>
                
                 <table>
                    <thead class="bg-dark">
                        <tr>
                            <th colspan="5">Project Wise Amount Details (As per the Creation Time)</th>
                        </tr>
                        <tr style="background-color: #e9ecef;">
                            <th>Project Value</th>
                            <th>Project Credit Limit Amount</th>
                            <th>Project Debit/Credit Amount</th>
                            <th>Project Total In-process Amount</th>
                            <th>Project Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php echo number_format($prjValue, 2); ?></td>
                            <td><?php echo number_format($prjCreditLimitValue, 2); ?></td>
                            <td><?php echo number_format($prjDrCrBalance, 2); ?></td>
                            <td><?php echo number_format($prjInprocessValue, 2); ?></td>
                            <td><?php echo number_format($prjBalanceValue, 2); ?></td>
                        </tr>
                    </tbody>
                </table>

                <!--Limit Details-->
                <table>
                    <thead class="bg-dark">
                        <tr>
                            <th colspan="6">Limit Details</th>
                        </tr>
                        <tr style="background-color: #e9ecef;">
                            <th>Limit</th>
                            <th>Limit Used</th>
                            <th>Limit In Process</th>
                            <th>Limit Available</th>
                            <th>Request Amount</th>
                            <th>Credit Days</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php echo $limit_1; ?></td> 
                            <td><?php echo $limit_used_1; ?></td>
                            <td><?php echo $limit_process_1; ?></td>
                            <td><?php echo $limit_available_1; ?></td>
                            <td><?php echo number_format($fetch->request_amount, 2); ?></td>
                            <td><?php echo $fetch->credit_days; ?></td>
                        </tr>
                    </tbody>
                </table>

                <!--Invoice Details-->
                <table>
                    <thead class="bg-dark">
                        <tr>
                            <th colspan='6'>Invoice Details</th>
                        </tr>
                        <tr style="background-color: #e9ecef;">
                            <th>Sl No</th>
                            <th>Invoice Type</th>
                            <th>Invoice Name</th>
                            <th>Invoice No</th>
                            <th>Amount</th>
                            <th>Inprocess Amount</th>
                            <th>Paid Amount</th>
                            <th>Available Amount</th>
                            <th>Request Invoice Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $qry = mysqli_query($con, "SELECT * FROM fin_rxil_discounting_details WHERE discounting_id = $id");
                        $i = 1;
                        while ($ftch = mysqli_fetch_object($qry)) {
                            // Determine the invoice type
                            switch ($ftch->invoice_type) {
                                case '1':
                                    $Type = "Supplier";
                                    break;
                                case '2':
                                    $Type = "Vendor";
                                    break;
                                case '3':
                                    $Type = "Transporter";
                                    break;
                                default:
                                    $Type = "";
                            }

                            // Fetch the invoice name based on invoice type
                            if ($ftch->invoice_type == 1) {
                                $supplier_query = "SELECT x.supplier_name AS name,y.challan_no,z.totl FROM prj_supplier x JOIN fin_inv_proc_supplier y JOIN fin_inv_proc_meterial z WHERE x.id = y.suplr_id AND y.id=z.inv_supplier_id AND y.suplr_id = '$ftch->invoice_name' AND y.id='$ftch->invoice_no' ORDER BY x.id";
                                     $result = mysqli_query($con, $supplier_query);
                                     if ($row = mysqli_fetch_assoc($result)) {
                                         $invoice_name = $row['name'];
                                         $invoice_no = $row['challan_no'];
                                         $invoice_amnt = $row['totl'];
                                     } else {
                                         $invoice_name = "Not Found";
                                         $invoice_no = "Not Found";
                                         $invoice_amnt = "Not Found";
                                     }
                            } elseif ($ftch->invoice_type == 2) {
                                $vendor_query = "SELECT x.vendor_name AS name,y.invno,z.totl FROM prj_vendor x JOIN fin_voucher y JOIN fin_voucher_details z WHERE x.id = y.vendornm AND y.id=z.voucher_id AND y.vendornm = '$ftch->invoice_name' AND y.id='$ftch->invoice_no' ORDER BY x.id DESC";
                                     $result = mysqli_query($con, $vendor_query);
                                     if ($row = mysqli_fetch_assoc($result)) {
                                         $invoice_name = $row['name'];
                                         $invoice_no = $row['invno'];
                                         $invoice_amnt = $row['totl'];
                                     } else {
                                         $invoice_name = "Not Found";
                                         $invoice_no = "Not Found";
                                         $invoice_amnt = "Not Found";
                                     }
                            } elseif ($ftch->invoice_type == 3) {
                                $transporter_query = "SELECT x.transport_name AS name,y.invno,z.totalamnt FROM prj_transport x JOIN transport_entry y JOIN fin_voucher y JOIN transport_details z WHERE x.id = y.transporter AND y.id=z.trans_inv_id AND y.transporter = '$ftch->invoice_name' AND y.id='$ftch->invoice_no' ORDER BY x.id DESC";
                                     $result = mysqli_query($con, $transporter_query);
                                     if ($row = mysqli_fetch_assoc($result)) {
                                         $invoice_name = $row['name'];
                                         $invoice_no = $row['invno'];
                                         $invoice_amnt = $row['totalamnt'];
                                     } else {
                                         $invoice_name = "Not Found";
                                         $invoice_no = "Not Found";
                                         $invoice_amnt = "Not Found";
                                     }
                            } else {
                                $invoice_name = "Unknown";
                                $invoice_no = "Unknown";
                                $invoice_amnt = "Unknown";
                            }
                            $totalinprocess = 0;
                                 $qryInProcess = mysqli_query($con, "SELECT amount FROM fin_rxil_discounting_details WHERE invoice_no = '$ftch->invoice_no' AND invoice_type = '$ftch->invoice_type' AND status IN (0, 2)");
                                 if ($qryInProcess) {
                                         while ($row = mysqli_fetch_object($qryInProcess)) {
                                             $totalinprocess += $row->amount;
                                         }
                                         $amount_process =  number_format($totalinprocess, 2);
                                     } else {
                                         $amount_process = '0.00';
                                  }
                                  $totalpaid = 0;
                                  $qryPaid = mysqli_query($con, "SELECT amount FROM fin_rxil_discounting_details WHERE invoice_no = '$ftch->invoice_no' AND invoice_type = '$ftch->invoice_type' AND status = '1' ");
                                 if ($qryPaid) {
                                         while ($row = mysqli_fetch_object($qryPaid)) {
                                             $totalpaid += $row->amount;
                                         }
                                         $amount_paid = number_format($totalpaid, 2);
                                     } else {
                                         $amount_paid = '0.00';
                                  }

                                 $availableamount = $invoice_amnt - ($amount_process + $amount_paid);

                                 $amount = $ftch->amount;
                                 $total_amount +=$amount;
                        ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $Type; ?></td>
                            <td><?php echo $invoice_name; ?></td>
                            <td><?php echo $invoice_no; ?></td>
                            <td><?php echo number_format($invoice_amnt,2); ?></td>
                            <td><?php echo $amount_process; ?></td>
                            <td><?php echo $amount_paid; ?></td>
                            <td><?php echo number_format($availableamount,2); ?></td>
                            <td><?php echo number_format($ftch->amount, 2); ?></td>
                        </tr>
                        <?php $i++; } ?>
                    </tbody>
                </table>
                <table>
                    <thead class="bg-dark">
                        <tr>
                            <th>Total Amount</th>
                            <th colspan="8"></th>
                            <th><?php echo number_format($total_amount, 2); ?></th>
                        </tr>
                        <tr >
                            <th>Total Amount In Words</th>
                            <th colspan="8"></th>
                            <th ><?php echo htmlspecialchars(convert_number_to_words($total_amount) . ' Rupees Only', ENT_QUOTES, 'UTF-8'); ?></th>
                        </tr>
                    </thead>
                </table>
        </div>
    </div>
</div>
<?php
$html = ob_get_contents();
ob_end_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8'); // By Jitendra
$stylesheet = '<style>.table td, .table th {
        font-size: 11px;
    }
.bordn{
  border-bottom:none;
}
 /* Common Table Styling */
    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px; /* Space between tables */
    }

    table th, table td {
        border: 1px solid #dee2e6;
        text-align: center;
        padding: 10px;
    }

    /* Header Row Styling */
    // thead.bg-dark th {
    //     background-color: lightblue;
    //     color: white;
    // }

    /* Light Gray Background for Specific Rows */
    tr[style="background-color: #e9ecef;"] th {
        background-color: #e9ecef;
        color: #333;
    }

    /* Center Text for Header Rows */
    th[colspan="6"].text-center {
        text-align: center;
        background-color: #495057;
        color: white;
        font-size: 1.1em;
    }

    /* Set Equal Heights */
    td {
        vertical-align: middle;
    }

    /* Add Space Between Tables */
    table + table {
        margin-top: 20px;
    }</style>';
$mpdf->WriteHTML($stylesheet,1);
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html, 2);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('Discount_details.pdf', 'D'); 
exit;
?>