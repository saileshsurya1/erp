<?php
require_once('../../../auth.php');
require_once('../../../config.php');

$po_uniq_id       = $_POST['po_uniq_id'];
$prj_dispatch_id  = $_POST['prj_dispatch_id'];
$invoice_id       = $_POST['invoice_id'];



$sql = mysqli_query($con, "SELECT DISTINCT
        IPM.unique_id,
        po.id,
        po.po_no AS po_name,
        po.total_sum_all AS po_amnt,po.currency,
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


    $in_process = mysqli_fetch_object(mysqli_query($con, "SELECT SUM(c.reqamnt) AS amt
    FROM fin_lc_discunt_invcdtls a
    INNER JOIN fin_lc_discunt b ON a.lc_discunt_id = b.id
    INNER JOIN fin_lc_discunt_invcdtls c ON b.id = c.lc_discunt_id
    INNER JOIN fin_lcasgn_dtls d ON c.lcasgndtls_id = d.id
    WHERE a.po_num = '{$row['po_name']}'
      AND b.aproval_status != '6' AND d.paid_status = '0'
"))->amt ?? 0;

    $paid = mysqli_fetch_object(mysqli_query($con, "SELECT SUM(c.reqamnt) AS amt
    FROM fin_lc_discunt_invcdtls a
    INNER JOIN fin_lc_discunt b ON a.lc_discunt_id = b.id
    INNER JOIN fin_lc_discunt_invcdtls c ON b.id = c.lc_discunt_id
    INNER JOIN fin_lcasgn_dtls d ON c.lcasgndtls_id = d.id
    WHERE a.po_num = '{$row['po_name']}'
      AND b.aproval_status NOT IN ('6','0','2','3','4')
      AND d.paid_status = '1'
"))->amt ?? 0;

    $rowKey = $invoice_id . '_' . $i;
?>
    <tr data-row="<?= $rowKey ?>" data-invoice="<?= $invoice_id ?>">
        <td class="text-center">
            <input type="checkbox" class="po-check" data-row="<?= $rowKey ?>" data-invoice="<?= $invoice_id ?>" name="po_details[<?= $invoice_id ?>][<?= $i ?>][checked]">
            <input type="hidden" name="po_details[<?= $invoice_id ?>][<?= $i ?>][po_uniq_id]" value="<?= $po_uniq_id ?>">
            <input type="hidden" name="po_details[<?= $invoice_id ?>][<?= $i ?>][po_id]" value="<?= $row['id'] ?>">
        </td>
        <td>
            <input class="form-control" readonly name="po_details[<?= $invoice_id ?>][<?= $i ?>][po_no]" value="<?= $row['po_name'] ?>">
        </td>
        <td>
            <input class="form-control" readonly id="po_amount_<?= $rowKey ?>" name="po_details[<?= $invoice_id ?>][<?= $i ?>][po_amount]" value="<?= $row['po_amnt'] ?>">
        </td>
        <td>
            <input class="form-control" readonly id="po_lc_amount_<?= $rowKey ?>" name="po_details[<?= $invoice_id ?>][<?= $i ?>][po_lc_amount]"
                value="<?= $row['lc_amnt'] ?>">
        </td>
        <td>
            <input class="form-control" readonly id="po_inprc_amount_<?= $rowKey ?>" name="po_details[<?= $invoice_id ?>][<?= $i ?>][in_process]"
                value="<?= number_format($in_process, 2) ?>">
        </td>
        <td>
            <input class="form-control" readonly id="po_paid_amount_<?= $rowKey ?>" name="po_details[<?= $invoice_id ?>][<?= $i ?>][paid]"
                value="<?= number_format($paid, 2) ?>">
        </td>
        <td>
            <input class="form-control" readonly id="po_blnc_amount_<?= $rowKey ?>" name="po_details[<?= $invoice_id ?>][<?= $i ?>][balance]"
                value="<?= number_format($row['lc_amnt'] - ($in_process + $paid), 2) ?>">
        </td>
        <!-- Currency  rani-->
        <td> 
            <input class="form-control" readonly id="po_currency_<?= $rowKey ?>" name="po_details[<?= $invoice_id ?>][<?= $i ?>][currency]" value="<?= htmlspecialchars($row['currency'])  ?>"> 
        </td> 
        <?php
        $currency = strtoupper(trim($row['currency']));
        $isINR = ($currency === 'INR');
        ?>
        <!-- Rate -->
        <td class="rate-column">
            <input type="number" step="0.0001" min="0" class="form-control po_rate"  id="po_rate_<?= $rowKey ?>" name="po_details[<?= $invoice_id ?>][<?= $i ?>][rate]"  value="<?= $isINR ? '1' : '0' ?>" <?= $isINR ? 'readonly' : '' ?> data-is-inr="<?= $isINR ? '1' : '0' ?>">
        </td>
        
        <td>
            <input type="number" step="0.01" class="form-control po_reqamount" id="po_reqamnt_<?= $rowKey ?>"
                name="po_details[<?= $invoice_id ?>][<?= $i ?>][req_amount]" value="0.00" readonly>
        </td>
    </tr>
<?php $i++;
} ?>


<script>
    let activePoCurrency = null; 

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

    $(document).on('change', '.po-check', function () {
        let $chk     = $(this);
        let row      = $chk.data('row');
        let currency = ($('#po_currency_' + row).val() || '').trim().toUpperCase();

        // ---------- ENFORCE SINGLE CURRENCY ----------
        if ($chk.is(':checked')) {
            if (activePoCurrency === null) {
                activePoCurrency = currency;
            }

            if (currency !== activePoCurrency) {
                let selectedCurrency = activePoCurrency;

                $chk.prop('checked', false);

                // restored later as "checked" with stale values
                $('#po_reqamnt_' + row).prop('readonly', true).val('0.00');
                $('#po_rate_' + row).prop('readonly', true).val((currency === 'INR') ? '1' : '0');
                

                recalcModalTotal();

                // if ($('.po-check:checked').length === 0) {
                //     activePoCurrency = null;
                // }

                alert('You can only select POs of the same currency.\n' + 'Current selection is in: ' + activePoCurrency + '\n' +'This PO is in: ' + currency);
                return;
            }
        } 
        // else {
        //     let anyStillChecked = $('.po-check:checked').length > 0;
        //     if (!anyStillChecked) {
        //         activePoCurrency = null;
        //     }
        // }

        // ---------- NORMAL ROW LOGIC ----------
        let reqField  = $('#po_reqamnt_' + row);
        let rateField = $('#po_rate_' + row);
        let isINR     = (currency === 'INR');

        if ($chk.is(':checked')) {
            reqField.prop('readonly', false);

            if (isINR) {
                rateField.prop('readonly', true).val('1');
            } else {
                rateField.prop('readonly', false);
            }
        } else {
            reqField.prop('readonly', true).val('0.00');
            rateField.prop('readonly', true).val(isINR ? '1' : '0');
        }

        //calculateTotalBalanceINR(row);
        calculateInvoiceTotal($chk.data('invoice'));
        recalcModalTotal();
    });

    $(document).on('keyup change', '.po_reqamount', function() {
        let $this   = $(this);                 
        let row     = $this.closest('tr').data('row');
        let balance = calculateBalance(row);
        let entered = parseFloat($this.val()) || 0;

        if (entered > balance) {
            alert('Request amount cannot exceed PO LC balance');
            $this.css('border', '2px solid red');
            setTimeout(function() {
                $this.css('border', '');
            }, 6000);

            $this.val('');
        } else {
            $this.css('border', '');
        }

        calculateInvoiceTotal($this.closest('tr').data('invoice'));
        if (typeof recalcModalTotal === 'function') recalcModalTotal();
    });

    function calculateInvoiceTotal(invoiceId) {
        let total = 0;
        $('.po-check[data-invoice="' + invoiceId + '"]:checked').each(function() {
            let row = $(this).data('row');
            total += parseFloat($('#po_reqamnt_' + row).val()) || 0;
        });
        $('#invoice_req_total_' + invoiceId).val(total.toFixed(2));

    }


    $(document).on('keyup change', '.po_rate', function() {
        let row = $(this).closest('tr').data('row');
        calculateInvoiceTotal($(this).closest('tr').data('invoice'));
    });

    /* Rate × Request amount*/
    function getRowRateReqAmount(row) {
        let req  = parseFloat($('#po_reqamnt_' + row).val()) || 0;
        let rate = parseFloat($('#po_rate_' + row).val()) || 0;
        let currency = ($('#po_currency_' + row).val() || '').trim().toUpperCase();

        // INR: rate is always 1
        if (currency === 'INR') {
            return req;
        }
        return req * rate;
    }
</script>