<?php 
require_once('../../../auth.php');
require_once('../../../config.php');


$po_uniq_id       = $_POST['po_uniq_id'];
$prj_dispatch_id  = $_POST['prj_dispatch_id'];
$invoice_id       = $_POST['invoice_id'];
$id = $_POST['id'];

$sql = mysqli_query($con,"
    SELECT DISTINCT
        jobr.id,
        jobr.uniqval as unique_id,
        jobr.jon AS po_name,
        jobrd.total AS po_amnt,
        joblc.lc_amnt
    FROM prj_joborder_req jobr
    LEFT JOIN prj_joborder_req_dtls jobrd ON jobr.uniqval = jobrd.uniqcode
    LEFT JOIN prj_joborder_lc joblc ON jobrd.uniqcode = joblc.uniqcode 
    WHERE jobr.uniqval = '$po_uniq_id'
      AND jobr.id = '$prj_dispatch_id'
      AND jobr.status = '1'
");

$i = 0;
while ($row = mysqli_fetch_assoc($sql)) {


$in_process = mysqli_fetch_object(mysqli_query($con,"
    SELECT SUM(a.reqamnt) AS amt
    FROM fin_lc_discunt_invcdtls a
    INNER JOIN fin_lc_discunt b ON a.lc_discunt_id = b.id
    INNER JOIN fin_lc_discunt_invcdtls c ON b.id = c.lc_discunt_id
    INNER JOIN fin_lcasgn_dtls d ON c.lcasgndtls_id = d.id
    WHERE a.po_num = '{$row['po_name']}'
      AND b.aproval_status != '6' AND d.paid_status = '0' AND a.lc_discunt_id != '$id'
"))->amt ?? 0;

$paid = mysqli_fetch_object(mysqli_query($con,"
    SELECT SUM(a.reqamnt) AS amt
    FROM fin_lc_discunt_invcdtls a
    INNER JOIN fin_lc_discunt b ON a.lc_discunt_id = b.id
    INNER JOIN fin_lc_discunt_invcdtls c ON b.id = c.lc_discunt_id
    INNER JOIN fin_lcasgn_dtls d ON c.lcasgndtls_id = d.id
    WHERE a.po_num = '{$row['po_name']}'
      AND b.aproval_status NOT IN ('6','0','2','3','4') AND d.paid_status = '1' AND a.lc_discunt_id != '$id'
"))->amt ?? 0;

$req_amount = mysqli_fetch_object(mysqli_query($con,"
    SELECT a.reqamnt
    FROM fin_lc_discunt_invcdtls a
    INNER JOIN fin_lc_discunt b ON a.lc_discunt_id = b.id
    WHERE a.po_num = '{$row['po_name']}' AND 
      a.lc_discunt_id = '$id'
"))->reqamnt ?? 0;

$rowKey = $invoice_id . '_' . $i;
?>

<tr data-row="<?= $rowKey ?>" data-invoice="<?= $invoice_id ?>">

<td class="text-center">
    <input type="checkbox"
           class="po-check"
           data-row="<?= $rowKey ?>"
           data-invoice="<?= $invoice_id ?>" name="po_details[<?= $invoice_id ?>][<?= $i ?>][checked]"  >

    <input type="hidden"
           name="po_details[<?= $invoice_id ?>][<?= $i ?>][po_uniq_id]"
           value="<?= $po_uniq_id ?>">
    <input type="hidden"
           name="po_details[<?= $invoice_id ?>][<?= $i ?>][po_id]"
           value="<?= $row['id'] ?>">
</td>

<td>
    <input class="form-control" readonly
           name="po_details[<?= $invoice_id ?>][<?= $i ?>][po_no]"
           value="<?= $row['po_name'] ?>">
</td>

<td>
    <input class="form-control" readonly
           id="po_amount_<?= $rowKey ?>"
           name="po_details[<?= $invoice_id ?>][<?= $i ?>][po_amount]"
           value="<?= $row['po_amnt'] ?>">
</td>

<td>
    <input class="form-control" readonly
           id="po_lc_amount_<?= $rowKey ?>"
           name="po_details[<?= $invoice_id ?>][<?= $i ?>][po_lc_amount]"
           value="<?= $row['lc_amnt'] ?>">
</td>

<td>
    <input class="form-control" readonly
           id="po_inprc_amount_<?= $rowKey ?>"
           name="po_details[<?= $invoice_id ?>][<?= $i ?>][in_process]"
           value="<?= number_format($in_process,2) ?>">
</td>

<td>
    <input class="form-control" readonly
           id="po_paid_amount_<?= $rowKey ?>"
           name="po_details[<?= $invoice_id ?>][<?= $i ?>][paid]"
           value="<?= number_format($paid,2) ?>">
</td>

<td>
    <input class="form-control" readonly
           id="po_blnc_amount_<?= $rowKey ?>"
           name="po_details[<?= $invoice_id ?>][<?= $i ?>][balance]"
           value="<?= number_format($row['lc_amnt'] - ($in_process + $paid),2) ?>">
</td>

<td>
    
    <input type="number" step="0.01"
           class="form-control po_reqamount"
           id="po_reqamnt_<?= $rowKey ?>"
           name="po_details[<?= $invoice_id ?>][<?= $i ?>][req_amount]"
           value="<?= $req_amount ?>"
           readonly>
</td>

</tr>

<?php $i++; } ?>


<script>
function getNumber(val){
    return parseFloat(val.replace(/,/g,'')) || 0;
}
function calculateBalance(row) {

    let lcAmt  = getNumber($('#po_lc_amount_' + row).val());
    let inProc = getNumber($('#po_inprc_amount_' + row).val());
    let paid   = getNumber($('#po_paid_amount_' + row).val());

    let balance = lcAmt - (inProc + paid);
    //alert(balance);
    return balance > 0 ? balance : 0;
}

$(document).on('change', '.po-check', function () {

    let row = $(this).data('row');
    let reqField = $('#po_reqamnt_' + row);

    if ($(this).is(':checked')) {
        reqField.prop('readonly', false);
    } 
    else {
        reqField.prop('readonly', true).val('0.00');
    }

    calculateInvoiceTotal($(this).data('invoice'));
});

$(document).on('keyup change', '.po_reqamount', function () {

    let row = $(this).closest('tr').data('row');

    let balance = calculateBalance(row);
    let entered = parseFloat($(this).val()) || 0;

    let $this = $(this);
    
    if (entered > balance) {
        alert('Request amount cannot exceed PO LC balance');
    
        $this.css('border', '2px solid red');
    
        setTimeout(function () {
            $this.css('border', '');
        }, 6000);
    
        $this.val(balance.toFixed(2));
    }else{
        $this.css('border', '');
    }

    calculateInvoiceTotal($(this).closest('tr').data('invoice'));
});

function calculateInvoiceTotal(invoiceId) {

    let total = 0;

    $('.po-check[data-invoice="'+invoiceId+'"]:checked').each(function () {

        let row = $(this).data('row');

        total += parseFloat($('#po_reqamnt_' + row).val()) || 0;

    });

    $('#invoice_req_total_' + invoiceId).val(total.toFixed(2));

}

$(document).ready(function () {
    $('.po-check:checked').each(function () {
        let row = $(this).data('row');
        $('#po_reqamnt_' + row).prop('readonly', false);
    });
});
</script>
