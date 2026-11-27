<?php 
  require_once('../../../auth.php');
  require_once('../../../config.php');
  ?>
    <!-- select2 -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <style>
        /* Modal Width */
        #poModal1 .modal-dialog {
            max-width: 950px;
            width: 95%;
            margin: 30px auto;
        }
        
        /* Modal Content */
        #poModal1 .modal-content1 {
            background: #fff;
            border-radius: 6px;
            box-shadow: 0 5px 20px rgba(0,0,0,.3);
            overflow: hidden;
        }
        
        /* Header */
        #poModal1 .modal-header1 {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            border-bottom: 1px solid #ddd;
            background: #f8f9fa;
        }
        
        #poModal1 .modal-header1 h5 {
            margin: 0;
            font-size: 22px;
            font-weight: 500;
        }
        
        /* Close Button */
        #poModal1 .close {
            border: 0;
            background: transparent;
            font-size: 28px;
            cursor: pointer;
            line-height: 1;
        }
        
        /* Body */
        #poModal1 .modal-body1 {
            padding: 20px;
            max-height: 500px;
            overflow-y: auto;
        }
        
        /* Footer */
        #poModal1 .modal-footer {
            padding: 15px 20px;
            border-top: 1px solid #ddd;
            text-align: right;
        }
        
        /* Table */
        #poModal1 .table {
            margin-bottom: 0;
        }
        
        #poModal1 .table th {
            background: #f5f5f5;
            text-align: center;
            vertical-align: middle;
        }
        
        #poModal1 .table td {
            vertical-align: middle;
        }
        
        /* Input Fields */
        #poModal1 input.form-control {
            height: 34px;
        }
        
        /* Total Amount Box */
        #total_req_amount {
            font-weight: bold;
            background: #f7f7f7;
        }

         #poModal1 .table th,
        #poModal1 .table td {
            vertical-align: middle;
            white-space: nowrap;
        }

        #poModal1 .table input.form-control {
            height: 34px;
            min-width: 100px;
        }

        #poModal1 .po_reqamount {
            min-width: 120px;
        }

        #poModal1 .po_rate {
            min-width: 90px;
        }

        #poModal1 .po_user_entry {
            min-width: 110px;
        }

        #poModal1 .po_convert {
            min-width: 80px;
        }

        #poModal1 .modal-body1 {
            overflow-x: auto;
        }
    </style>
    <?php 
    if(isset($_GET['lc_no']) && !empty($_GET['lc_no'])){ 
        $lc_no = $_GET['lc_no'];
        
        ?>
        <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
            <table class="table table-bordered">
                <thead class="thead-dark">
                    <tr>
                        <th style="text-align: center;">S.NO.</th>
                        <th style="text-align: center;">Invoice Number</th>
                        <th style="text-align: center;">Invoice Date</th>
                        <th style="text-align: center;">Invoice Amount</th>
                        <th style="text-align: center;"> LC Inprocess Amount</th>
                        <th style="text-align: center;"> LC paid Amount</th>
                        <th style="text-align: center;"> Trade Inprocess Amount</th>
                        <th style="text-align: center;">Trade paid Amount</th>
                        <th style="text-align: center;">Invoice Balance Amount</th>
                        <th style="text-align: center;">Total PO Balance Amount(Rate × Request)</th> <!--  NEW -->
                        <th style="text-align: center;">Request Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $ttlpramnt=0;
                    $sqlquery=mysqli_query($con,"SELECT x.*,x.id AS lcasgndtls_id FROM `fin_lcasgn_dtls` AS x
                      LEFT JOIN `fin_lcasgn` AS y ON x.`lcasgnid`=y.`id`
                      WHERE y.`lcnumid`='$lc_no' AND y.aprv_status='1' AND x.rcrdstatus!='2' ORDER BY x.`id` DESC");
                    if(mysqli_num_rows($sqlquery)>0){
                        $i=0; 
                        while($data=mysqli_fetch_object($sqlquery)){
                            $lcasgndtls_ids= $data->lcasgndtls_id;

                            $get_main = mysqli_query($con,"SELECT id from fin_lc_discunt where `lc_no_id`='$lc_no' AND `aproval_status`!='6' ");
                            
                            // to get po details 
                            $invoice=mysqli_query($con,"SELECT DISTINCT IPM.unique_id, spinv.po_no, spinv.challan_no as inv_no, Prj_dis.invc_dte, sptot.billed_tot, po.total_sum_all AS po_amnt, pur_po.lc_amnt 
                                FROM prj_dispatch_initial_po_material AS IPM 
                                LEFT JOIN prj_dispatch AS Prj_dis ON IPM.unique_id = Prj_dis.unique_id 
                                LEFT JOIN fin_inv_proc_supplier AS spinv ON Prj_dis.inv_no = spinv.challan_no 
                                LEFT JOIN fin_inv_proc_supplier_tcs AS sptot ON sptot.sup_id = spinv.id 
                                LEFT JOIN prj_po_order AS po ON IPM.po_no = po.po_no 
                                LEFT JOIN pur_po_terms AS pur_po ON po.unique_id = pur_po.unique_id
                                WHERE IPM.unique_id = '".$data->PO_uniq_id."' AND Prj_dis.id = '".$data->prj_dispatch_id."' AND Prj_dis.status = '1' ");
                            $res_invoice2 = mysqli_fetch_object($invoice);
                            
                            //inprocess amount invoice wise
                            $in_process = mysqli_query($con,"SELECT SUM(a.reqamnt) AS inprocess_amnt FROM fin_lc_discunt_invcdtls AS a INNER JOIN fin_lc_discunt AS b ON a.lc_discunt_id = b.id INNER JOIN fin_lcasgn_dtls AS c ON c.id = a.lcasgndtls_id WHERE a.invoice_number = '$res_invoice2->inv_no' AND b.aproval_status != '6' AND c.aprv_status = '1' AND c.paid_status = '0'");
                            $result_in_process = mysqli_fetch_object($in_process);
                            //paid amount invoice wise
                            $Paid_LC=mysqli_query($con,"SELECT SUM(a.reqamnt) AS paid FROM fin_lc_discunt_invcdtls AS a INNER JOIN fin_lc_discunt AS b ON a.lc_discunt_id = b.id INNER JOIN fin_lcasgn_dtls AS c ON c.id = a.lcasgndtls_id WHERE a.invoice_number = '$res_invoice2->inv_no' AND b.aproval_status NOT IN ('6','0','3','2','4') AND c.aprv_status = '1' AND c.paid_status = '1'");
                            $result_paid = mysqli_fetch_object($Paid_LC);
                            
                            //inprocess Trade amount invoice wise
                            $trade_in_process = mysqli_query($con,"SELECT SUM(a.amount) AS trade_inprocess_amnt FROM fin_rxil_discounting_details a INNER JOIN fin_lc_rxil_report b ON a.discounting_id = b.discounting_id LEFT JOIN fin_payment_entry_rxil_dtls AS z ON z.inv_no = a.invoice_no LEFT JOIN fin_payment_entry_rxil AS erx ON erx.id = z.payEntRxil_id LEFT JOIN fin_payment_entry AS entr ON entr.id = erx.payent_id AND entr.pay_approval_stat NOT IN ('2','3') WHERE b.inv_no = '$res_invoice2->inv_no' AND a.status NOT IN('1','6')");
                            $result_Trade_in_process = mysqli_fetch_object($trade_in_process);
                            
                            //paid amount invoice wise
                            $trade_Paid_LC=mysqli_query($con,"SELECT SUM(a.amount) AS paid_trade_amnt FROM fin_rxil_discounting_details a INNER JOIN fin_lc_rxil_report b ON a.discounting_id = b.discounting_id LEFT JOIN fin_payment_entry_rxil_dtls AS z ON z.inv_no = a.invoice_no LEFT JOIN fin_payment_entry_rxil AS erx ON erx.id = z.payEntRxil_id LEFT JOIN fin_payment_entry AS entr ON entr.id = erx.payent_id WHERE b.inv_no = '$res_invoice2->inv_no' AND a.status = '1' AND entr.pay_approval_stat = '2' ");
                            $result_Trade_paid = mysqli_fetch_object($trade_Paid_LC);
                            ?>
                            <tr>
                                <td style="color: blue;" align="center">
                                    <?php
                                        $invoice=mysqli_query($con,"SELECT DISTINCT IPM.unique_id,invS.id,invS.challan_no AS inv_no,invS.po_no, Prj_dis.invc_dte FROM `prj_dispatch_initial_po_material` AS IPM INNER JOIN `prj_dispatch` Prj_dis ON IPM.`unique_id`=Prj_dis.`unique_id` INNER JOIN prj_mrn mrn ON (mrn.unique_id = IPM.unique_id) LEFT JOIN fin_inv_proc_supplier invS ON (invS.mrnid = mrn.id) LEFT JOIN fin_lcasgn_dtls AS lcasgn ON Prj_dis.inv_no = lcasgn.invcno AND IPM.unique_id = lcasgn.PO_uniq_id WHERE  IPM.unique_id='".$data->PO_uniq_id."' AND  Prj_dis.id='".$data->prj_dispatch_id."' ");
                                        $res_invoice=mysqli_fetch_object($invoice); 
                                        $inv_id = $res_invoice->id;
                                    ?>
                                   <input type="checkbox" name="check_inv<?php echo $inv_id;?>[]" id="chcl" class="check_inv" 
                                    <?php
                                    while($ftch_main = mysqli_fetch_object($get_main)){
                                        $get_id = $ftch_main ->id;
                                       
                                        $get_invdtls = mysqli_query($con,"SELECT `lcasgndtls_id` FROM `fin_lc_discunt_invcdtls` WHERE `lc_discunt_id`='$get_id' ");

                                        while($ftch_inv = mysqli_fetch_object($get_invdtls)){
                                            $lcasgndtls_id=$ftch_inv->lcasgndtls_id;
                                            if($lcasgndtls_id == $lcasgndtls_ids){
                                                echo ""; 
                                            }
                                        }
                                    }
                                    ?> >   
                                </td>
                                <td style="color: blue;" align="center">
                                    <input type="hidden" class="form-control" name="lcasgndtls_id<?php echo $inv_id;?>" id="lcasgndtls_id_<?php echo $i;?>" value="<?php echo $lcasgndtls_ids;?>" placeholder="Enter LC Assign details id "> 
                                    <input type="hidden" class="form-control" name="invc_id<?php echo $inv_id;?>" id="invc_id_id_<?php echo $i;?>" value="<?php echo $inv_id;?>" placeholder="Enter Invoice id "> 
                                    <input type="text" class="form-control" name="invoice_number<?php echo $inv_id;?>" id="invoice_number_<?php echo $i;?>" value="<?php echo !empty($res_invoice->inv_no) ? $res_invoice->inv_no : 'Not Available'; ?>" placeholder="Enter Date Invoice No" readonly> 
                                </td>
                                <td><input type="text" class="form-control" name="invcdt<?php echo $inv_id;?>" id="invcdt_<?php echo $i;?>" value="<?php echo !empty($data->invcdt) ? $data->invcdt : 'Not Available'; ?>" placeholder="Enter Date Here" readonly></td>
                                <td><input type="text" class="form-control invcamount" name="invcamnt<?php echo $inv_id;?>" id="invcamnt_<?php echo $i;?>" placeholder="Enter Amount Here" value="<?php echo !empty($res_invoice->inv_no) ? $data->invcamnt : '0.00'; ?>" readonly></td>
                                <td><input type="text" class="form-control inprocess" id="inprocess_amnt_<?php echo $i;?>" value="<?php echo $result_in_process->inprocess_amnt ?? 0;?>" name="inprocess_amnt<?php echo $inv_id;?>" readonly></td>
                                <td><input type="text" class="form-control paid" id="paid_amnt_<?php echo $i;?>" value="<?php echo $result_paid->paid ?? 0; ?>" name="paid_amnt<?php echo $inv_id;?>" readonly></td>
                                <td><input type="text" class="form-control trade_inprocess" id="trade_inprocess_amnt_<?php echo $i;?>" value="<?php echo $result_Trade_in_process->trade_inprocess_amnt ?? 0; ?>" name="trade_inprocess_amnt<?php echo $inv_id;?>" readonly></td>
                                <td><input type="text" class="form-control trade_paid" id="trade_paid_amnt_<?php echo $i;?>" value="<?php echo $result_Trade_paid->paid_trade_amnt ?? 0; ?>" name="trade_paid_amnt<?php echo $inv_id;?>" readonly></td>
                                <td><input type="text" class="form-control blnc" id="blnc_amnt_<?php echo $i;?>" value="0.00" name="blnc_amnt<?php echo $inv_id;?>" readonly></td>
                                 <!-- NEW: Total PO Balance Amount -->
                                <td>
                                    <input type="text" class="form-control po_total_balance"
                                        id="po_total_balance_<?php echo $i; ?>" name="po_total_balance<?php echo $inv_id; ?>"
                                        value="0.00" readonly>
                                </td>
                                <td>
                                  <input type="hidden" name="prj_dispatch_id<?php echo $inv_id;?>" value="<?php echo $data->prj_dispatch_id;?>">
                                  <input type="hidden" name="PO_uniq_id<?php echo $inv_id;?>" value="<?php echo $data->PO_uniq_id;?>">
                                  
                                  <input type="text"
                                         class="form-control reqamount"
                                         id="reqamnt_<?php echo $i;?>"
                                         name="reqamnt<?php echo $inv_id;?>"
                                         value="<?php echo $data->reqamnt;?>"
                                         data-invoice-id="<?php echo $inv_id;?>"
                                         onclick="openPoModal(<?php echo $i;?>,
                                                              '<?php echo $data->PO_uniq_id;?>',
                                                              '<?php echo $data->prj_dispatch_id;?>','<?php echo $inv_id;?>')" placeholder="Click Here" style="border-color:blue;" readonly>
                                  
                                  <!-- Hidden container for PO details array -->
                                  <div id="po_details_container_<?php echo $inv_id;?>"></div>
                                </td>

                            </tr>
                            <?php
                            $i++;
                        }
                    }
                    ?>
                </tbody>

                <tfoot>
                    <tr>
                        <td style="color:blue;" align="center" colspan="9">
                            <label for="totl_amt_discunt">Total Amount to be discount :</label>
                        </td>
                        <td style="color:blue;" align="center">
                            <input type="text" class="form-control" name="totl_po_balance" id="totl_po_balance" value="0.00" placeholder="Total PO Balance Amount" readonly>
                            <!-- Hidden field that actually submits to PHP -->
                            <input type="hidden" name="grand_total_po_balance" id="grand_total_po_balance" value="0.00">
                        </td>
                        <td style="color:blue;" align="center">
                            <!--<input type="hidden" class="form-control" id="totl_amt_inprcs" name="totl_amt_inprcs">-->
                            <!--<input type="hidden" class="form-control" id="totl_amt_paid" name="totl_amt_paid">-->
                            <!--<input type="hidden" class="form-control" id="totl_amt_blnc" name="totl_amt_blnc">-->
                            <input type="text" class="form-control" name="totl_amt_discunt" id="totl_amt_discunt" value="" placeholder="Total Amount to be discount Here" readonly="">
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
            <h4 class="errordiv_checkbox " id="errstr_checkbox" style="color:red;text-align:center;"></h4>
        </div>
        <div class="modal fade" id="poModal1">
          <div class="modal-dialog modal-xl">
            <div class="modal-content">
        
                <div class="modal-header1" style="position: relative;">
                    <h5>Select PO Amount</h5>
                    
                    <div style="text-align: center; margin-right:250px;">
                        <label for=""> Balance = </label> <label style="color:darkred"> ( </label> PO LC Amount <label style="color:red"> - </label> <label style="color: #1cbb0e;"> ( </label> In Process <label style="color:red"> + </label> Paid <label style="color: #1cbb0e;"> ) </label> <label style="color:darkred"> ) </label>
                    </div>
                
                    <button class="close" data-dismiss="modal" style="position: absolute; top: 10px; right: 15px;">&times;</button>
                </div>
        
              <div class="modal-body1">
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th>Select</th>
                      <th>PO No</th>
                      <th>PO Amount</th>
                      <th>PO LC Amount</th>
                      <th>In Process</th>
                      <th>Paid</th>
                      <th>Balance</th>
                       <!--- add field by rani and colspan="10"--------->
                      <th>Currency</th>
                      <th>Rate</th>
                      <th>Request</th>
                    </tr>
                  </thead>
                  <tbody id="poTableBody"></tbody>
                  <tfoot>
                    <tr>
                      <td colspan="9" align="right"><b>Total</b></td>
                      <!--------------rani----------->
                      <td>
                        <input type="text" id="total_req_amount" class="form-control" readonly>
                      </td>
                    </tr>
                  </tfoot>
                </table>
              </div>
        
              <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="applyPoAmount()">Apply</button>
              </div>
        
            </div>
          </div>
        </div>

<script>
    $(document).ready(function () {
        // recalc on checkbox change
        $('.check_inv').on('change', function () {
            let row = $(this).closest('tr').index();

            if ($(this).is(':checked')) {
                if (!validateInvoiceRequest(row)) {
                    $(this).prop('checked', false);
                    calculateTotalPoBalanceFooter();  
                    return;
                }
            }
            calculateDiscountTotal();
            calculateTotalPoBalanceFooter();          
        });
    
    });
    
    // total request amount (checked invoices only)
    function calculateDiscountTotal() {
        let total = 0;
        $('.check_inv:checked').each(function () {
            total += parseFloat($(this).closest('tr').find('.reqamount').val()) || 0;
        });
        $('#totl_amt_discunt').val(total.toFixed(2));
    }

    /* Sum of "Total PO Balance Amount" column across ALL rows (checked or not) */
    function calculateTotalPoBalanceFooter() {
        let total = 0;

        $('.check_inv:checked').each(function () {
            let $tr = $(this).closest('tr');
            total += parseFloat($tr.find('.po_total_balance').val()) || 0;
        });

        $('#totl_po_balance').val(total.toFixed(2));
       // $('#grand_total_po_balance').val(total.toFixed(2));
    }
    

</script>
<script>
let activeRow = null;
let activeInvoiceId = null;
let invoicePoData = {};

/* ================= OPEN MODAL ================= */
function openPoModal(row, poUniqId, dispatchId, invoiceId) {
    activeRow = row;
    activeInvoiceId = invoiceId;
    activePoCurrency = null;
    let balance = parseFloat($('#blnc_amnt_' + row).val()) || 0;

    if (balance <= 0) {
        alert('No balance available for this invoice');
        return;
    }

    $('#poModal1').modal('show');
    $('#poTableBody').html('<tr><td colspan="7">Loading...</td></tr>');

    $.post('po_details_ajax.php', {
        po_uniq_id: poUniqId,
        prj_dispatch_id: dispatchId,
        invoice_id: invoiceId
    }, function (html) {
        $('#poTableBody').html(html);

        // Reset footer total (will be recomputed after restore)
        $('#total_req_amount').val('0.00');
        try {
            if (invoicePoData[invoiceId]) {
                for (let r in invoicePoData[invoiceId]) {
                    let saved = invoicePoData[invoiceId][r];
                    let req  = (typeof saved === 'object') ? saved.req  : saved;
                    let rate = (typeof saved === 'object') ? saved.rate : null;

                    let $chk = $('.po-check[data-row="' + r + '"]');
                    if (!$chk.length) continue;

                    $chk.prop('checked', true);
                    $('#po_reqamnt_' + r).prop('readonly', false).val(req);

                    // Set rate VALUE only — do NOT unlock
                    if (rate !== null && rate !== undefined && !isNaN(rate)) {
                        $('#po_rate_' + r).val(rate);
                    }
                }
            }

            /* ---- 2) Enforce readonly rule for EVERY row ---- */
            $('.po_rate').each(function () {
                let $rate = $(this);
                let row = $rate.closest('tr').data('row');
                let currency = ($('#po_currency_' + row).val() || '').trim().toUpperCase();
                let isChecked = $('.po-check[data-row="' + row + '"]').is(':checked');

                if (currency === 'INR') {
                    $rate.prop('readonly', true).val('1');
                } else if (isChecked) {
                    $rate.prop('readonly', false);
                } else {
                    $rate.prop('readonly', true);
                }
            });

        } catch (err) {
            console.error('openPoModal restore error:', err);
        }

        recalcModalTotal();
    });
}

/* ================= MODAL TOTAL ================= */
function recalcModalTotal() {
    let total = 0;

    if (!invoicePoData[activeInvoiceId]) invoicePoData[activeInvoiceId] = {};
    invoicePoData[activeInvoiceId] = {};

    $('.po-check:checked').each(function() {
        let row = $(this).data('row');
        let req = parseFloat($('#po_reqamnt_' + row).val()) || 0;
        let rate = parseFloat($('#po_rate_' + row).val()) || 0;
        let currency = ($('#po_currency_' + row).val() || '').trim().toUpperCase();

        invoicePoData[activeInvoiceId][row] = { req: req, rate: rate, currency: currency };
        total += req;
    });

    $('#total_req_amount').val(total.toFixed(2));
}

$(document).on('keyup change', '.po-check, .po_reqamount', recalcModalTotal);

/* ================= APPLY ================= */

function applyPoAmount() {
    let modalTotal = parseFloat($('#total_req_amount').val()) || 0;
    $('#reqamnt_' + activeRow).val(modalTotal.toFixed(2));
    let invoiceBalance = parseFloat($('#blnc_amnt_' + activeRow).val()) || 0;

    if (modalTotal > invoiceBalance) {
        alert('PO Request amount cannot exceed Invoice Balance amount');
        return false;
    } else if (modalTotal == '0') {
        alert('PO Request amount cannot Zero');
        return false;
    }

    // Clear previous PO details for this invoice
    $('#po_details_container_' + activeInvoiceId).empty();

    // Create hidden inputs for each checked PO
    let poIndex = 0;
    let totalPoBalance = 0;

    $('.po-check:checked').each(function () {
        let row = $(this).data('row');
        let $tr = $(this).closest('tr');

        // Row data
        let po_uniq_id    = $tr.find('input[name*="[po_uniq_id]"]').val();
        let po_no         = $tr.find('input[name*="[po_no]"]').val();
        let po_amount     = $tr.find('input[name*="[po_amount]"]').val();
        let po_lc_amount  = $tr.find('input[name*="[po_lc_amount]"]').val();
        let in_process    = $tr.find('input[name*="[in_process]"]').val();
        let paid          = $tr.find('input[name*="[paid]"]').val();
        let balance       = $tr.find('input[name*="[balance]"]').val();
        let req_amount    = $('#po_reqamnt_' + row).val();
        let currency      = $('#po_currency_' + row).val();
        let rate          = $('#po_rate_' + row).val();
        

        let effectiveRate = (currency === 'INR') ? 1 : rate;
        let rowTotalBalance = req_amount * effectiveRate;
        totalPoBalance += rowTotalBalance;

        //<input type="hidden" name="po_details[${activeInvoiceId}][${poIndex}][checked]" value="1"> 


        $('#po_details_container_' + activeInvoiceId).append(`
            <input type="hidden" name="po_details[${activeInvoiceId}][${poIndex}][]"           value="1">
            <input type="hidden" name="po_details[${activeInvoiceId}][${poIndex}][po_uniq_id]"        value="${po_uniq_id}">
            <input type="hidden" name="po_details[${activeInvoiceId}][${poIndex}][po_no]"             value="${po_no}">
            <input type="hidden" name="po_details[${activeInvoiceId}][${poIndex}][po_amount]"         value="${po_amount}">
            <input type="hidden" name="po_details[${activeInvoiceId}][${poIndex}][po_lc_amount]"      value="${po_lc_amount}">
            <input type="hidden" name="po_details[${activeInvoiceId}][${poIndex}][in_process]"        value="${in_process}">
            <input type="hidden" name="po_details[${activeInvoiceId}][${poIndex}][paid]"              value="${paid}">
            <input type="hidden" name="po_details[${activeInvoiceId}][${poIndex}][balance]"           value="${balance}">
            <input type="hidden" name="po_details[${activeInvoiceId}][${poIndex}][req_amount]"        value="${req_amount}">
            <input type="hidden" name="po_details[${activeInvoiceId}][${poIndex}][currency]"          value="${currency}">
            <input type="hidden" name="po_details[${activeInvoiceId}][${poIndex}][rate]"              value="${rate}">
        `);

        poIndex++;
    });

    // Update main table row's Total PO Balance Amount
   $('#po_total_balance_' + activeRow).val(totalPoBalance.toFixed(2));

    $('#poModal1').modal('hide');
    calculateGrandTotal();
    calculateTotalPoBalanceFooter();
}

/* ================= FINAL TOTAL ================= */

function calculateGrandTotal() {
    let total = 0;
    $('.check_inv:checked').each(function () {
        total += parseFloat($(this).closest('tr').find('.reqamount').val()) || 0;
    });
    $('#totl_amt_discunt').val(total.toFixed(2));
}

$(document).on('change', '.check_inv', calculateGrandTotal);

function calculateInvoiceBalance(row) {
    let invoiceAmt  = parseFloat($('#invcamnt_' + row).val()) || 0;
    let inProcess   = parseFloat($('#inprocess_amnt_' + row).val()) || 0;
    let paid        = parseFloat($('#paid_amnt_' + row).val()) || 0;
    let Trade_inProcess   = parseFloat($('#trade_inprocess_amnt_' + row).val()) || 0;
    let Trade_paid        = parseFloat($('#trade_paid_amnt_' + row).val()) || 0;

    let balance = invoiceAmt - (inProcess + paid + Trade_paid + Trade_inProcess);
    if (balance < 0) balance = 0;
    $('#blnc_amnt_' + row).val(balance.toFixed(2));
}

$(document).ready(function () {
    $('input[id^="invcamnt_"]').each(function () {
        let row = this.id.split('_')[1];
        calculateInvoiceBalance(row);
    });
});

function validateInvoiceRequest(row) {
    let reqAmt   = parseFloat($('#reqamnt_' + row).val()) || 0;
    let balAmt   = parseFloat($('#blnc_amnt_' + row).val()) || 0;
    if (reqAmt > balAmt) {
        $('#errstr_checkbox').text(
            'Request amount cannot exceed invoice balance amount'
        );
        // reset request amount
        $('#reqamnt_' + row).val('0.00');
        // uncheck invoice checkbox
        $('.check_inv').eq(row).prop('checked', false);
        calculateGrandTotal();
        return false;
    }

    $('#errstr_checkbox').text('');
    return true;
}

</script>

<?php
}
?>
    