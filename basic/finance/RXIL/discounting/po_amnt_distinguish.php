<?php 
require_once('../../../auth.php');
require_once('../../../config.php'); 
error_reporting(0);

$history = "-1";

// Amount in Words Function
function AmountInWords($amount, $currency_id)
{
    $amount_after_decimal = round($amount - ($num = floor($amount)), 2) * 100;
    $count_length = strlen($num);
    $x = 0;
    $string = array();

    $change_words = array(
        0 => '', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four', 5 => 'Five',
        6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine', 10 => 'Ten',
        11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen', 14 => 'Fourteen',
        15 => 'Fifteen', 16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',
        19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty', 40 => 'Forty',
        50 => 'Fifty', 60 => 'Sixty', 70 => 'Seventy', 80 => 'Eighty',
        90 => 'Ninety'
    );

    $here_digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');

    while ($x < $count_length) {
        $divider = ($x == 2) ? 10 : 100;
        $amount = floor($num % $divider);
        $num = floor($num / $divider);
        $x += ($divider == 10) ? 1 : 2;

        if ($amount) {
            $counter = count($string);
            $string[] = ($amount < 21)
                ? $change_words[$amount] . " " . $here_digits[$counter] . " "
                : $change_words[floor($amount / 10) * 10] . " " . $change_words[$amount % 10] . " " . $here_digits[$counter] . " ";
        } else {
            $string[] = null;
        }
    }

    $implode = implode('', array_reverse($string));
    $paise = ($amount_after_decimal > 0)
        ? "And " . $change_words[$amount_after_decimal / 10] . " " . $change_words[$amount_after_decimal % 10] . " Paise"
        : '';

    return ($implode ? $currency_id . $implode : '') . $paise;
}

// Fetch PO
$ide = $_POST['poid'];
$qry = mysqli_query($con, "SELECT x.*, y.organisation FROM prj_po_order x, prj_organisation y WHERE x.id=$ide AND x.org_id=y.id AND x.status='1'");
$fetchp = mysqli_fetch_object($qry);

$currencycode = 'Rs.';
$currency1 = 'Rupees ';
$currency = '';

// Fetch Supplier
$sup = mysqli_query($con, "SELECT * FROM prj_supplier WHERE status='1' AND id=" . $fetchp->supl_name);
$fetchsup = mysqli_fetch_object($sup);

// Fetch Terms
$terms = mysqli_query($con, "SELECT * FROM pur_po_terms WHERE unique_id=" . $fetchp->unique_id);
$fetcht = mysqli_fetch_object($terms);
?>

<table class="table table-bordered table-hover table-responsive" style="border: 1px solid black;" id="pobinddetails">
<tbody>

<tr>
    <td colspan="10" style="font-size:25px; font-weight:600; text-align:center;">
        <b><?php echo strtoupper($fetchp->organisation); ?></b>
    </td>
</tr>

<tr>
    <td colspan="5"><b>PO No:</b> <?php echo $fetchp->po_no; ?> 
        <?php if ($fetchp->ptrm_type == 'ASSETS') { ?>
            &nbsp;&nbsp;&nbsp;<b>PO Type:</b> <?php echo $fetchp->ptrm_type; ?>
        <?php } ?>
    </td>
    <td colspan="5"><b>Date:</b> <?php echo date("d-m-Y", strtotime($fetchp->created_on)); ?></td>
</tr>

<tr>
    <td colspan="10"><b>REF:</b> <?php echo $fetchp->rfrnce; ?></td>
</tr>

<tr>
    <td colspan="10"><b>Supplier Name:</b> <?php echo $fetchsup->supplier_name; ?></td>
</tr>


<tr>
    
    <td colspan="6"><b>LC Amount:</b> <?php echo $currencycode . ' ' . $fetcht->lc_amnt; ?></td>
    <td colspan="6"><b>LC Days:</b> <?php echo $fetcht->lc_days; ?></td>
    
</tr>

<tr>
    <td colspan="6"><b>Cheque Amount:</b> <?php echo $currencycode . ' ' . $fetcht->chque_amnt; ?></td>
    <td colspan="6"><b>Cheque Days:</b> <?php echo $fetcht->chque_days; ?></td>
    
</tr>

<tr>
    <td colspan="6"><b>Trade Amount:</b> <?php echo $currencycode . ' ' . $fetcht->trade_amnt; ?></td>
    <td colspan="6"><b>Trade Days:</b> <?php echo $fetcht->trade_days; ?></td>
    
</tr>

<tr>
    <td colspan="6"><b>Credit Amount:</b> <?php echo $currencycode . ' ' . $fetcht->crdt_amnt; ?></td>
    <td colspan="6"><b>Credit Days:</b> <?php echo $fetcht->crdt_days; ?></td>
    
</tr>

<tr>
    <td colspan="3"><b>Advance Amount:</b> <?php echo $currencycode . ' ' . $fetcht->advnc_amt; ?></td>
    <td colspan="3"><b>Interim Amount:</b> <?php echo $currencycode . ' ' . $fetcht->intrm_amt; ?></td>
    <td colspan="4"><b>Final Amount:</b> <?php echo $currencycode . ' ' . $fetcht->final_amt; ?></td>
</tr>

<tr>
    <td colspan="6">
        <b>Amount in Words:</b>
        <?php echo AmountInWords(round($fetchp->total_sum_all), $currency1); ?> Only
    </td>
    <td colspan="2"><b>Total</b></td>
    <td><b><?php echo $currencycode; ?></b> <?php echo round($fetchp->total_sum_all); ?></td>
</tr>

</tbody>
</table>
