<?php
require_once('../../../auth.php');
require_once('../../../config.php');

$po_uniq_id       = $_POST['po_uniq_id'];
$prj_dispatch_id  = $_POST['prj_dispatch_id'];
$invoice_id       = $_POST['invoice_id'];
$id = $_POST['id'];


// error_reporting(E_ALL);
// ini_set('display_errors', 1);

$sql = mysqli_query($con, "
    SELECT DISTINCT
        IPM.unique_id,
        po.id,
        po.po_no AS po_name,
        po.total_sum_all AS po_amnt, po.currency,
        pur_po.lc_amnt
    FROM prj_dispatch_initial_po_material IPM
    LEFT JOIN prj_dispatch Prj_dis ON IPM.unique_id = Prj_dis.unique_id
    LEFT JOIN prj_po_order po ON IPM.po_no = po.po_no
    LEFT JOIN pur_po_terms pur_po ON po.unique_id = pur_po.unique_id
    WHERE IPM.unique_id = '$po_uniq_id'
      AND Prj_dis.id = '$prj_dispatch_id'
      AND Prj_dis.status = '1'
");

$i = 0;
while ($row = mysqli_fetch_assoc($sql)) {


    $in_process = mysqli_fetch_object(mysqli_query($con, "
    SELECT SUM(c.reqamnt) AS amt
    FROM fin_lc_discunt_invcdtls a
    INNER JOIN fin_lc_discunt b ON a.lc_discunt_id = b.id
    INNER JOIN fin_lc_discunt_invcdtls c ON b.id = c.lc_discunt_id
    INNER JOIN fin_lcasgn_dtls d ON c.lcasgndtls_id = d.id
    WHERE a.po_num = '{$row['po_name']}'
      AND b.aproval_status != '6' AND d.paid_status = '0' AND a.lc_discunt_id != '$id'
"))->amt ?? 0;

    $paid = mysqli_fetch_object(mysqli_query($con, "
    SELECT SUM(c.reqamnt) AS amt
    FROM fin_lc_discunt_invcdtls a
    INNER JOIN fin_lc_discunt b ON a.lc_discunt_id = b.id
    INNER JOIN fin_lc_discunt_invcdtls c ON b.id = c.lc_discunt_id
    INNER JOIN fin_lcasgn_dtls d ON c.lcasgndtls_id = d.id
    WHERE a.po_num = '{$row['po_name']}'
      AND b.aproval_status NOT IN ('6','0','2','3','4') AND d.paid_status = '1' AND a.lc_discunt_id != '$id'
"))->amt ?? 0;

  $editData = mysqli_fetch_object(mysqli_query($con, "SELECT
        a.reqamnt,
        a.rate,
        a.currency
    FROM fin_lc_discunt_invcdtls a
    INNER JOIN fin_lc_discunt b
        ON a.lc_discunt_id = b.id
    WHERE a.po_num = '{$row['po_name']}'
      AND a.lc_discunt_id = '$id'
"));

$req_amount = $editData->reqamnt ?? 0;
$rate       = $editData->rate ?? 0;
$currency   = $editData->currency ?? '';

    $rowKey = $invoice_id . '_' . $i;
?>

    <tr data-row="<?= $rowKey ?>" data-invoice="<?= $invoice_id ?>">

        <td class="text-center">
            <input type="checkbox"
                class="po-check"
                data-row="<?= $rowKey ?>"
                data-invoice="<?= $invoice_id ?>" name="po_details[<?= $invoice_id ?>][<?= $i ?>][checked]" checked>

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
                value="<?= number_format($in_process, 2) ?>">
        </td>

        <td>
            <input class="form-control" readonly
                id="po_paid_amount_<?= $rowKey ?>"
                name="po_details[<?= $invoice_id ?>][<?= $i ?>][paid]"
                value="<?= number_format($paid, 2) ?>">
        </td>

        <td>
            <input type="number" step="0.01"
                class="form-control po_reqamount"
                id="po_reqamnt_<?= $rowKey ?>"
                name="po_details[<?= $invoice_id ?>][<?= $i ?>][req_amount]"
                value="<?= $req_amount ?>"
                readonly>
        </td>
        <td>
            <input class="form-control" readonly
                id="po_paid_amount_<?= $rowKey ?>"
                name="po_details[<?= $invoice_id ?>][<?= $i ?>][currency]"
           value="<?= htmlspecialchars($row['currency'] ?? '') ?>"
           readonly>
        </td>
        <td>
            <input type="number"
                step="0.000001"
                class="form-control"
                id="po_rate_<?= $rowKey ?>"
                name="po_details[<?= $invoice_id ?>][<?= $i ?>][rate]"
                value="<?= htmlspecialchars((string)$rate) ?>"
                readonly>
        </td>
        <!-- Request Amount -->
        <td>
            <input type="number"
                step="0.01"
                class="form-control po_reqamount"
                id="po_reqamnt_<?= $rowKey ?>"
                name="po_details[<?= $invoice_id ?>][<?= $i ?>][req_amount]"
                value="<?= htmlspecialchars((string)$req_amount) ?>"
                readonly>
        </td>

    </tr>

<?php $i++;
} ?>


<script>
    function getNumber(val) {
        return parseFloat(val.replace(/,/g, '')) || 0;
    }

    function calculateBalance(row) {

        let lcAmt = getNumber($('#po_lc_amount_' + row).val());
        let inProc = getNumber($('#po_inprc_amount_' + row).val());
        let paid = getNumber($('#po_paid_amount_' + row).val());

        let balance = lcAmt - (inProc + paid);
        //alert(balance);
        return balance > 0 ? balance : 0;
    }

    $(document).on('change', '.po-check', function() {

        let row = $(this).data('row');
        let reqField = $('#po_reqamnt_' + row);

        if ($(this).is(':checked')) {
            reqField.prop('readonly', true);
        } else {
            reqField.prop('readonly', true).val('0.00');
        }

        calculateInvoiceTotal($(this).data('invoice'));
    });

    $(document).on('keyup change', '.po_reqamount', function() {

        let row = $(this).closest('tr').data('row');

        let balance = calculateBalance(row);
        let entered = parseFloat($(this).val()) || 0;

        if (entered > balance) {

            alert('Request amount cannot exceed PO LC balance');
            $this.css('border', '2px solid red');
            setTimeout(function() {
                $this.css('border', '');
            }, 6000);

            $(this).val(balance.toFixed(2));
        } else {
            $this.css('border', '');
        }

        calculateInvoiceTotal($(this).closest('tr').data('invoice'));
    });

    function calculateInvoiceTotal(invoiceId) {

        let total = 0;

        $('.po-check[data-invoice="' + invoiceId + '"]:checked').each(function() {

            let row = $(this).data('row');

            total += parseFloat($('#po_reqamnt_' + row).val()) || 0;

        });

        $('#invoice_req_total_' + invoiceId).val(total.toFixed(2));

    }
</script>