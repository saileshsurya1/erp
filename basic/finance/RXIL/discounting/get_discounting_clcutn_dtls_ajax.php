<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../workflownotif.php');
require_once('../../../approvalmatrixfunction.php');
include_once('../../../erp_reports/all_activity/function.php');

// used for all activity report Santosh
$module = "Finance";
$sub_module = "Bill Discounting";
$sub_sub_module = "Discounting";


$action = $_REQUEST['action'];
if ($action == 'listed_data') {
    //print_r($_POST);

    $organisation = $_POST['organisation'];
    $finnacer     = $_POST['finnacer'];
    $project      = $_POST['project'];
    $subproject   = $_POST['subproject'];
    $inv_type     = $_POST['inv_type'];
    $disc_id      = $_POST['disc_id'];
    $inv_name     = $_POST['inv_name'];
    $condition    = !$disc_id ? "" : "AND discounting_id != '$disc_id'";

    $get_dtls = mysqli_query($con, "SELECT x.`id`,x.`organ_id`,x.`finacer_id`,x.`prj_id`,x.`subprj_id`,y.`invoice_type`,y.`invoice_name` FROM `fin_rxil_discounting` x LEFT JOIN `fin_rxil_discounting_details` y ON x.`id`=y.`discounting_id` WHERE x.`organ_id`='$organisation' AND x.`finacer_id`='$finnacer' AND x.`prj_id`='$project' AND x.`subprj_id`='$subproject' AND y.invoice_type='$inv_type' AND y.invoice_name='$inv_name' AND x.id='$disc_id' GROUP BY x.`id`");
    $fetch_dtls = mysqli_fetch_object($get_dtls);
    $ftch_main_id      = $fetch_dtls->id;
    $ftch_organ_id     = $fetch_dtls->organ_id;
    $ftch_finacer_id   = $fetch_dtls->finacer_id;
    $ftch_prj_id       = $fetch_dtls->prj_id;
    $ftch_subprj_id    = $fetch_dtls->subprj_id;
    $ftch_invoice_type = $fetch_dtls->invoice_type;
    $ftch_invoice_name = $fetch_dtls->invoice_name;
    if ($inv_type == '1') { //--FOR Supplier 
        if ($ftch_organ_id == $organisation && $ftch_invoice_type == $inv_type && $ftch_invoice_name == $inv_name && $ftch_main_id == $disc_id) {
            $qry = mysqli_query($con, "SELECT MAX(`id`) AS id, `invoice_no`, MAX(`invoice_dt`) AS invoice_dt, MAX(invoice_name) AS invoice_name, SUM(amount) AS request_total_amount FROM `fin_rxil_discounting_details` WHERE `discounting_id`='$disc_id' GROUP BY `invoice_no`");
            echo "demo1";
            $i = 0;
            $y = 5000;
            $total_invc_amount   = 0.00;
            $totl_inprocessamount = 0.00;
            $totl_paidAmount     = 0.00;
            $totl_availableAmount = 0.00;
            $lc_inprocess_amnt   = 0.00;
            $lc_paidAmnt         = 0.00;
            while ($ftch = mysqli_fetch_object($qry)) {
                $i++;
                $y++;
                $row_id = "append_" . $i;
                $dis_dtls_mainId = $ftch->id;
                $invoice_num = $ftch->invoice_no;
                $challan_dt  = ($ftch->invoice_dt != '0000-00-00' && !empty($ftch->invoice_dt)) ? $ftch->invoice_dt : '';

                //---- Get Invoice Id
                $get_Dtls = mysqli_query($con, "SELECT `challan_no`,`id` AS invc_id,challan_dt FROM fin_inv_proc_supplier WHERE challan_no = '$invoice_num' AND suplr_id='$inv_name' AND org_id='$organisation' AND apv_status='1'");
                $ftch_Dtls = mysqli_fetch_object($get_Dtls);
                $invc_id = $ftch_Dtls->invc_id;
                //----Getting invoice ammount from invoice no.wise

                $get_invDtls = mysqli_query($con, "SELECT COALESCE(SUM(x.billed_tot), 0) AS invc_amount FROM `fin_inv_proc_supplier_tcs` x INNER JOIN `fin_inv_proc_supplier` y ON x.`sup_id`=y.`id` WHERE y.`challan_no` = '$invoice_num' AND y.`suplr_id`='$inv_name' AND y.`org_id`='$organisation' AND y.apv_status = '1'");

                if ($get_invDtls) {
                    $ftch_invDtls = mysqli_fetch_object($get_invDtls);
                    $total_invc_amount = (float)$ftch_invDtls->invc_amount;
                }

                /* $po_dtls = mysqli_query($con, "SELECT fips.challan_no,fips.po_no,ppo.id AS poid,ppo.unique_id,ppt.trade_amnt,ppt.po_amnt,fips.challan_dt,fips.id as invc_id FROM fin_inv_proc_supplier AS fips INNER JOIN prj_po_order AS ppo ON fips.po_no = ppo.po_no INNER JOIN pur_po_terms AS ppt ON ppo.unique_id = ppt.unique_id WHERE fips.id = '$invoice_num' AND fips.org_id='$organisation' AND fips.suplr_id='$inv_name' AND fips.apv_status='1' ");
                    
                    $data = mysqli_fetch_object($po_dtls);
                    $poid         = $data->poid;
                    $po_no        = $data->po_no;
                    $po_amnt      = $data->po_amnt;
                    $po_trade_amnt= $data->trade_amnt;
                    $challan_dt   = $data->challan_dt;
                    $invc_id      = $data->invc_id;
                    $challan_no   = $data->challan_no; 
                    //--Inprocess Amount
                    $qryInProcess = mysqli_query($con, "SELECT SUM(x.amount) AS inprocessamount, y.id AS discounting_id, z.id AS dtls_payment_entryid, erx.id AS payment_entry_id, entr.id AS entry_id FROM fin_rxil_discounting_details AS x INNER JOIN fin_rxil_discounting AS y ON x.discounting_id = y.id LEFT JOIN fin_payment_entry_rxil_dtls AS z ON z.inv_no = x.invoice_no LEFT JOIN fin_payment_entry_rxil AS erx ON erx.id = z.payEntRxil_id LEFT JOIN fin_payment_entry AS entr ON entr.id = erx.payent_id AND entr.pay_approval_stat NOT IN ('2','3','6') WHERE y.finacer_id = '$finnacer' AND y.organ_id = '$organisation' AND x.po_no = '$po_no' AND y.invoice_type = '$inv_type' AND y.invoice_name = '$inv_name' AND x.invoice_no = '$invoice_num' AND x.status NOT IN (1,6) $condition");

                    if ($qryInProcess) {
                        $row = mysqli_fetch_object($qryInProcess);
                        $totl_inprocessamount = (float)$row->inprocessamount;
                    }

                    //--Paid Amount
                    $qryPaid = mysqli_query($con, "SELECT SUM(x.amount) AS paidAmount, y.id AS discounting_id, z.id AS dtls_payment_entryid, erx.id AS payment_entry_id, entr.id AS entry_id FROM fin_rxil_discounting_details AS x INNER JOIN fin_rxil_discounting AS y ON x.discounting_id = y.id INNER JOIN fin_payment_entry_rxil_dtls AS z ON x.invoice_no = z.inv_no INNER JOIN fin_payment_entry_rxil AS erx ON z.payEntRxil_id = erx.id INNER JOIN fin_payment_entry AS entr ON erx.payent_id = entr.id WHERE y.finacer_id = '$finnacer' AND y.organ_id = '$organisation' AND x.po_no = '$po_no' AND y.invoice_type = '$inv_type' AND y.invoice_name = '$inv_name' AND x.invoice_no = '$invoice_num' AND x.status = '1' AND entr.pay_approval_stat = '2' ");
                    if ($qryPaid) {
                        $row1 = mysqli_fetch_object($qryPaid);
                        $totl_paidAmount = (float)$row1->paidAmount;
                    }
      
                    $totl_availableAmount = $po_trade_amnt - ($totl_inprocessamount + $totl_paidAmount);
                    */
                //--Inprocess Amount
                $qryInProcess = mysqli_query($con, "SELECT SUM(x.amount) AS inprocessamount, y.id AS discounting_id, z.id AS dtls_payment_entryid, erx.id AS payment_entry_id, entr.id AS entry_id FROM `fin_rxil_discounting_details` x 
                    INNER JOIN `fin_rxil_discounting` y ON x.discounting_id = y.id 
                    LEFT JOIN `fin_payment_entry_rxil_dtls` z ON z.inv_no = x.invoice_no 
                    LEFT JOIN `fin_payment_entry_rxil` erx ON erx.id = z.payEntRxil_id 
                    LEFT JOIN `fin_payment_entry` entr ON entr.id = erx.payent_id AND entr.pay_approval_stat NOT IN ('2','3','6') 
                    WHERE y.organ_id = '$organisation' AND y.invoice_type = '$inv_type' AND y.invoice_name = '$inv_name' AND x.invoice_no = '$invoice_num' AND x.status NOT IN (1,6) $condition");

                if ($qryInProcess) {
                    $row = mysqli_fetch_object($qryInProcess);
                    $totl_inprocessamount = (float)$row->inprocessamount;
                }

                //--Paid Amount
                $qryPaid = mysqli_query($con, "SELECT SUM(x.amount) AS paidAmount, y.id AS discounting_id, z.id AS dtls_payment_entryid, erx.id AS payment_entry_id, entr.id AS entry_id FROM `fin_rxil_discounting_details` x 
                    INNER JOIN `fin_rxil_discounting` y ON x.discounting_id = y.id 
                    INNER JOIN `fin_payment_entry_rxil_dtls` z ON x.invoice_no = z.inv_no 
                    INNER JOIN `fin_payment_entry_rxil` AS erx ON z.payEntRxil_id = erx.id 
                    INNER JOIN `fin_payment_entry` AS entr ON erx.payent_id = entr.id 
                    WHERE y.organ_id = '$organisation' AND y.invoice_type = '$inv_type' AND y.invoice_name = '$inv_name' AND x.invoice_no = '$invoice_num' AND x.status = '1' AND entr.pay_approval_stat = '2' ");
                if ($qryPaid) {
                    $row1 = mysqli_fetch_object($qryPaid);
                    $totl_paidAmount = (float)$row1->paidAmount;
                }

                //LC inprocess amount invoice wise
                $lc_inprocess = mysqli_query($con, "SELECT SUM(a.reqamnt) AS lc_inprocess_amnt FROM fin_lc_discunt_invcdtls AS a INNER JOIN fin_lc_discunt AS b ON a.lc_discunt_id = b.id INNER JOIN fin_lcasgn_dtls AS c ON c.id = a.lcasgndtls_id WHERE b.`org_id`='$organisation' AND a.invoice_number = '$invoice_num' AND b.suplr_id='$inv_name' AND b.aproval_status != '6' AND c.aprv_status = '2' AND c.paid_status = '0'");
                if ($lc_inprocess) {
                    $result_lc_inprocess = mysqli_fetch_object($lc_inprocess);
                    $lc_inprocess_amnt = (float)$result_lc_inprocess->lc_inprocess_amnt;
                }


                //LC paid amount invoice wise
                $Paid_LC = mysqli_query($con, "SELECT SUM(a.reqamnt) AS lc_paidAmnt FROM fin_lc_discunt_invcdtls AS a INNER JOIN fin_lc_discunt AS b ON a.lc_discunt_id = b.id INNER JOIN fin_lcasgn_dtls AS c ON c.id = a.lcasgndtls_id WHERE b.`org_id`='$organisation' AND a.invoice_number = '$invoice_num' AND b.suplr_id='$inv_name' AND b.aproval_status NOT IN ('6','0','3','2','4') AND c.aprv_status = '2' AND c.paid_status = '1'");
                if ($Paid_LC) {
                    $result_paid = mysqli_fetch_object($Paid_LC);
                    $lc_paidAmnt = (float)$result_paid->lc_paidAmnt;
                }


                $totl_availableAmount = $total_invc_amount - ($totl_inprocessamount + $totl_paidAmount + $lc_inprocess_amnt + $lc_paidAmnt);

                // ==============================================================
                //----Get po no. details data 
                // ==============================================================
                $po_details_array = [];
                $po_sql_qry = "SELECT po_no, po_id, po_uniq_id, prjdisptch_uniq_id, amount FROM `fin_rxil_discounting_details` WHERE `discounting_id` = '$disc_id' AND `invoice_no` = '$invoice_num' AND po_no IS NOT NULL AND po_no != ''";

                $po_sql = mysqli_query($con, $po_sql_qry);

                if ($po_sql) {
                    while ($po_row = mysqli_fetch_assoc($po_sql)) {

                        $current_po_no = $po_row['po_no']; // Use the correct variable from current row

                        // --- Fetch Master Data for Totals (PO Amount, Trade Amount) ---
                        $mstrQry = mysqli_query($con, "SELECT po.total_sum_all AS po_amnt, pur_po.trade_amnt FROM `fin_inv_proc_supplier` x 
                                LEFT JOIN `prj_mrn` m ON x.`mrnid`= m.`id` 
                                LEFT JOIN `prj_dispatch` Prj_dis ON Prj_dis.ordr_dte = m.ordr_dt AND Prj_dis.suplr_name_id = m.suplr_name_id AND Prj_dis.inv_no = m.inv_no 
                                LEFT JOIN `prj_dispatch_initial_po_material` IPM ON Prj_dis.unique_id = IPM.unique_id 
                                LEFT JOIN `prj_po_order` po ON IPM.po_no = po.po_no 
                                LEFT JOIN `pur_po_terms` pur_po ON po.unique_id = pur_po.unique_id 
                                WHERE x.apv_status='1' AND Prj_dis.status = '1' AND m.status = '1' AND po.status = '1' AND pur_po.trade_amnt <> '0' AND x.challan_no='$invoice_num' AND x.suplr_id='$inv_name' AND po.org_id='$organisation' AND po.po_no = '$current_po_no' GROUP BY IPM.unique_id, IPM.po_no");

                        $ftch_mstr = mysqli_fetch_assoc($mstrQry);

                        // --- Calculate Used Amounts (In Process / Paid) ---
                        $po_wise_in_process = mysqli_fetch_object(mysqli_query($con, "SELECT SUM(a.amount) AS amt FROM `fin_rxil_discounting_details` a INNER JOIN `fin_rxil_discounting` b ON a.discounting_id = b.id WHERE a.`po_no` = '$current_po_no' AND b.`invoice_type`='$inv_type' AND b.`invoice_name`='$inv_name' AND a.`invoice_no`='$invoice_num' AND b.`organ_id`='$organisation' AND b.`status` != '6' AND b.id != '$disc_id' "))->amt ?? 0;

                        $po_wise_paid = mysqli_fetch_object(mysqli_query($con, "SELECT SUM(a.amount) AS amt FROM `fin_rxil_discounting_details` a
                                INNER JOIN `fin_rxil_discounting` b ON a.discounting_id = b.id
                                WHERE a.po_no = '$current_po_no' AND b.`invoice_type`='$inv_type' AND b.`invoice_name`='$inv_name' AND a.`invoice_no`='$invoice_num' AND b.`organ_id`='$organisation' AND b.status IN ('1')"))->amt ?? 0;

                        // Balance Calculation
                        $po_amnt_val     = $ftch_mstr['po_amnt'] ?? 0;
                        $po_wise_balance = $po_amnt_val - ($po_wise_in_process + $po_wise_paid);

                        // --- Build Data Array ---
                        $po_details_array[] = [
                            'po_id'              => $po_row['po_id'],
                            'po_no'              => $current_po_no,
                            'po_uniq_id'         => $po_row['po_uniq_id'],
                            'prjdisptch_uniq_id' => $po_row['prjdisptch_uniq_id'],
                            'po_amount'          => number_format((float)($ftch_mstr['po_amnt'] ?? 0), 2, '.', ''),
                            'po_trade_amount'    => number_format((float)($ftch_mstr['trade_amnt'] ?? 0), 2, '.', ''),
                            'in_process'         => number_format((float)$po_wise_in_process, 2, '.', ''),
                            'paid'               => number_format((float)$po_wise_paid, 2, '.', ''),
                            'balance'            => number_format((float)$po_wise_balance, 2, '.', ''),
                            'amount'             => number_format((float)$po_row['amount'], 2, '.', '') // Saved Request Amount
                        ];
                    }
                }


                //----Encode to JSON
                $po_json_data = "";
                if (!empty($po_details_array)) {
                    // JSON_UNESCAPED_SLASHES prevents C/2607 from becoming C\/2607
                    $po_json_data = htmlspecialchars(
                        json_encode($po_details_array, JSON_UNESCAPED_SLASHES),
                        ENT_QUOTES,
                        'UTF-8'
                    );
                } ?>
                <tr id="<?php echo $row_id; ?>">
                    <td class="text-center">
                        <?php echo $i; ?>
                        <input type="hidden" name="dis_dtls_mainId[]" class="form-control" id="dis_dtls_mainId<?php echo $y; ?>" autocomplete="off" value="<?php echo $dis_dtls_mainId; ?>" readonly>
                    </td>
                    <td>
                        <div class="form-group" style="width: 100%;">
                            <select name="inv_no[]" class="form-control inv_no select2" id='inv_no<?php echo $y; ?>' data-rowid="<?php echo $y; ?>">
                                <?php
                                if ($inv_type == 1) {
                                    // Query to fetch invoice numbers for Supplier
                                    $invoice_query = "SELECT x.id as xid,x.challan_no AS invno FROM `fin_inv_proc_supplier` x INNER JOIN fin_rxil_discounting_details y ON x.challan_no=y.invoice_no WHERE x.suplr_id = '$inv_name' AND y.id='$ftch->id'";
                                    $result = mysqli_query($con, $invoice_query);
                                    while ($row = mysqli_fetch_object($result)) {
                                        $selected = ($ftch->invoice_no == $row->invno) ? 'selected' : '';
                                        echo "<option value='{$row->invno}' $selected>{$row->invno}</option>";
                                    }
                                }
                                ?>
                            </select>
                            <small id="inv_no_error_1" style="color: red; display: none;">Please select an invoice number.</small>
                        </div>
                    </td>
                    <td>
                        <div class="form-group" style="width: 100%;">
                            <input type="text" name="invc_amount[]" class="form-control invc_amount" id="invc_amount<?php echo $y; ?>" autocomplete="off" value="<?php echo $total_invc_amount; ?>" readonly>
                            <input type="hidden" name="invc_id[]" class="form-control invc_id" id="invc_id<?php echo $y; ?>" autocomplete="off" value="<?php echo $invc_id; ?>" readonly>
                            <input type="hidden" name="challan_dt[]" class="form-control challan_dt" id="challan_dt<?php echo $y; ?>" autocomplete="off" value="<?php echo $challan_dt; ?>" readonly>
                        </div>
                    </td>
                    <td>
                        <div class="form-group" style="width: 100%;">
                            <input type="text" name="inprocessamount[]" class="form-control inprocessamount" id="inprocessamount<?php echo $y; ?>" autocomplete="off" value="<?php echo $totl_inprocessamount; ?>" readonly>
                        </div>
                    </td>
                    <td>
                        <div class="form-group" style="width: 100%;">
                            <input type="text" name="paidamount[]" class="form-control paidamount" id="paidamount<?php echo $y; ?>" autocomplete="off" value="<?php echo $totl_paidAmount; ?>" readonly>
                        </div>
                    </td>
                    <td>
                        <div class="form-group" style="width: 100%;">
                            <input type="text" name="lc_inprocess_amnt[]" class="form-control lc_inprocess_amnt" id="lc_inprocess_amnt<?php echo $y; ?>" autocomplete="off" value="<?php echo $lc_inprocess_amnt; ?>" readonly>
                        </div>
                    </td>
                    <td>
                        <div class="form-group" style="width: 100%;">
                            <input type="text" name="lc_paid_amnt[]" class="form-control lc_paid_amnt" id="lc_paid_amnt<?php echo $y; ?>" autocomplete="off" value="<?php echo $lc_paidAmnt; ?>" readonly>
                        </div>
                    </td>
                    <td>
                        <div class="form-group" style="width: 100%;">
                            <input type="text" name="availableamount[]" class="form-control availableamount" id="availableamount<?php echo $y; ?>" autocomplete="off" value="<?php echo (float)$totl_availableAmount; ?>" readonly>
                        </div>
                    </td>
                    <td>
                        <div class="input-group" style="width: 100%;">
                            <input type="text" name="reqinvamount[]" class="form-control reqinvamount" id="reqinvamount<?php echo $y; ?>" autocomplete="off" onkeypress="return isNumber(event)" value="<?php echo (float)$ftch->request_total_amount; ?>" readonly placeholder="Click hear">
                        </div>
                        <small id="reqinvamount_error_1" style="color: red; display: none;">Amount field may not be blank.</small>
                        <div id="reqinverror_message_1" style="color: red; display: none;"></div>
                        <input type="hidden" name="po_data_json[]" id="po_meta_<?php echo $y; ?>" value="<?php echo $po_json_data; ?>">
                    </td>
                    <td class="text-center">
                        <button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button>
                    </td>
                </tr>
            <?php }
        } else {
            //echo "demo2";
            //==============when not match invoice name Supplier=======
            $i = 1;
            $y = 1;
            $row_id = "append_" . $i;
            ?>
            <tr id="<?php echo $row_id; ?>">
                <td class="text-center">1</td>
                <td>
                    <div class="form-group" style="width: 100%;">
                        <select name="inv_no[]" class="form-control inv_no select2" id='inv_no<?php echo $y; ?>' data-rowid="<?php echo $y; ?>">
                            <?php
                            $query = '';

                            if ($inv_type == 1) {
                                $query = "SELECT x.id AS xid,x.challan_no AS invno FROM fin_inv_proc_supplier x,prj_po_order y WHERE x.po_no = y.po_no AND y.org_id = '$organisation' AND y.prj_id= '$project' AND y.sp_id= '$subproject' AND x.suplr_id = '$inv_name' AND y.po_acceptance_status = '1' AND x.apv_status = '1'  GROUP BY x.challan_no ORDER BY x.id DESC";
                            }
                            $result = $con->query($query);
                            if ($result && $result->num_rows > 0) {
                                echo '<option value="">Select Supplier Invoice</option>';
                                while ($row = $result->fetch_object()) {
                                    $display_value = $row->invno;
                                    echo '<option value="' . htmlspecialchars($display_value, ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($display_value, ENT_QUOTES, 'UTF-8') . '</option>';
                                }
                            } else {
                                echo '<option value="">No Results Found</option>';
                            }
                            ?>
                        </select>
                        <small id="inv_no_error_1" style="color: red; display: none;">Please select an invoice number.</small>
                    </div>
                </td>
                <td>
                    <div class="form-group" style="width: 100%;">
                        <input type="text" name="invc_amount[]" class="form-control invc_amount" id="invc_amount<?php echo $y; ?>" autocomplete="off" value="<?php echo $total_invc_amount; ?>" readonly>
                        <input type="hidden" name="invc_id[]" class="form-control invc_id" id="invc_id<?php echo $y; ?>" autocomplete="off" value="" readonly>
                        <input type="hidden" name="challan_dt[]" class="form-control challan_dt" id="challan_dt<?php echo $y; ?>" autocomplete="off" value="" readonly>
                    </div>
                </td>
                <td>
                    <div class="form-group" style="width: 100%;">
                        <input type="text" name="inprocessamount[]" class="form-control inprocessamount" id="inprocessamount<?php echo $y; ?>" autocomplete="off" value="" readonly>
                    </div>
                </td>
                <td>
                    <div class="form-group" style="width: 100%;">
                        <input type="text" name="paidamount[]" class="form-control paidamount" id="paidamount<?php echo $y; ?>" autocomplete="off" value="" readonly>
                    </div>
                </td>
                <td>
                    <div class="form-group" style="width: 100%;">
                        <input type="text" name="lc_inprocess_amnt[]" class="form-control lc_inprocess_amnt" id="lc_inprocess_amnt<?php echo $y; ?>" autocomplete="off" value="" readonly>
                    </div>
                </td>
                <td>
                    <div class="form-group" style="width: 100%;">
                        <input type="text" name="lc_paid_amnt[]" class="form-control lc_paid_amnt" id="lc_paid_amnt<?php echo $y; ?>" autocomplete="off" value="" readonly>
                    </div>
                </td>
                <td>
                    <div class="form-group" style="width: 100%;">
                        <input type="text" name="availableamount[]" class="form-control availableamount" id="availableamount<?php echo $y; ?>" autocomplete="off" value="" readonly>
                    </div>
                </td>
                <td>
                    <div class="input-group" style="width: 100%;">
                        <input type="text" name="reqinvamount[]" class="form-control reqinvamount" id="reqinvamount<?php echo $y; ?>" autocomplete="off" onkeypress="return isNumber(event)" value="" readonly placeholder="Click hear">
                    </div>
                    <small id="reqinvamount_error_1" style="color: red; display: none;">Amount field may not be blank.</small>
                    <div id="reqinverror_message_1" style="color: red; display: none;"></div>
                    <input type="hidden" name="po_data_json[]" id="po_meta_<?php echo $y; ?>" value="">
                </td>
                <td class="text-center">
                    <button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button>
                </td>
            </tr>
            <?php
        }
    } else if ($inv_type == '2') { //--For Vender # Sreedhar Newly Created 13-05-2026

        if ($ftch_organ_id == $organisation && $ftch_invoice_type == $inv_type && $ftch_invoice_name == $inv_name && $ftch_main_id == $disc_id) {

            $qry = mysqli_query($con, "SELECT * FROM fin_rxil_discounting_details WHERE discounting_id = '$disc_id'");

            $i = 0;
            $y = 5000;
            $total_invc_amount   = 0.00;
            $totl_inprocessamount = 0.00;
            $totl_paidAmount     = 0.00;
            $totl_availableAmount = 0.00;
            $get_invDtls         = '';

            while ($ftch = mysqli_fetch_object($qry)) {
                $i++;
                $y++;
                $row_id = "append_" . $i;

                $invoice_num = $ftch->invoice_no;
                $invNoid = $ftch->invNo_id;

                //----Getting po According data from invoice no.

                $balanceQry = mysqli_query($con, "SELECT IFNULL(inv.invc_amount,0) AS invc_amount, IFNULL(proc.inprocessamount,0) AS inprocessamount, IFNULL(paid.paidAmount,0) AS paidAmount 
                    FROM ( SELECT  SUM(x.totl) AS invc_amount FROM fin_voucher_details x INNER JOIN fin_voucher y  ON x.voucher_id=y.id  WHERE y.id='$invNoid' ) inv

                    CROSS JOIN
                    (SELECT SUM(x.amount) AS inprocessamount FROM fin_rxil_discounting_details x INNER JOIN fin_rxil_discounting y ON x.discounting_id=y.id WHERE x.invNo_id='$invNoid' AND y.status NOT IN ('1','6') AND y.id !='$disc_id') proc

                    CROSS JOIN
                    (SELECT SUM(x.amount) AS paidAmount FROM fin_rxil_discounting_details x INNER JOIN fin_rxil_discounting y ON x.discounting_id=y.id WHERE x.invNo_id='$invNoid' AND y.status='1' AND y.id !='$disc_id') paid ");

                if (!$balanceQry) {
                    throw new Exception(mysqli_error($con));
                }

                $balanceData = mysqli_fetch_assoc($balanceQry);
                $total_invc_amount = (float)$balanceData['invc_amount'];
                $totl_inprocessamount = (float)$balanceData['inprocessamount'];
                $totl_paidAmount = (float)$balanceData['paidAmount'];
                $totl_availableAmount = $total_invc_amount - ($totl_inprocessamount + $totl_paidAmount); ?>

                <tr id="<?php echo $row_id; ?>">
                    <td class="text-center"><?php echo $i; ?></td>
                    <td>
                        <div class="form-group" style="width: 100%;">
                            <select name="inv_no[]" class="form-control inv_no select2" id='inv_no<?php echo $y; ?>' data-rowid="<?php echo $y; ?>">
                                <?php
                                if ($ftch->invoice_type == 2) {
                                    //- Query to fetch invoice numbers for Vendor
                                    $invoice_query = "SELECT x.id as xid,x.invno FROM fin_voucher x,fin_rxil_discounting_details y WHERE x.invno=y.invoice_no AND x.vendornm='$inv_name' AND y.id=$ftch->id";
                                    $result = mysqli_query($con, $invoice_query);
                                    while ($row = mysqli_fetch_object($result)) {
                                        echo "<option value='{$row->xid}' " . ($ftch->invoice_no == $row->invno ? 'selected' : '') . ">{$row->invno}</option>";
                                    }
                                }
                                ?>
                            </select>
                            <small id="inv_no_error_1" style="color: red; display: none;">Please select an invoice number.</small>
                        </div>
                    </td>
                    <td>
                        <div class="form-group" style="width: 100%;">
                            <input type="text" name="amount[]" class="form-control amount" id="amount<?php echo $y; ?>" autocomplete="off" value="<?php echo $total_invc_amount; ?>" readonly>
                        </div>
                    </td>
                    <td>
                        <div class="form-group" style="width: 100%;">
                            <input type="text" name="inprocessamount[]" class="form-control inprocessamount" id="inprocessamount<?php echo $y; ?>" autocomplete="off" value="<?php echo $totl_inprocessamount; ?>" readonly>
                        </div>
                    </td>
                    <td>
                        <div class="form-group" style="width: 100%;">
                            <input type="text" name="paidamount[]" class="form-control paidamount" id="paidamount<?php echo $y; ?>" autocomplete="off" value="<?php echo $totl_paidAmount; ?>" readonly>
                        </div>
                    </td>
                    <td>
                        <div class="form-group" style="width: 100%;">
                            <input type="text" name="availableamount[]" class="form-control availableamount" id="availableamount<?php echo $y; ?>" autocomplete="off" value="<?php echo $totl_availableAmount; ?>" readonly>
                        </div>
                    </td>
                    <td>
                        <input type="text" class="form-control pointer-cursor invoiceJobNo" name="invoiceJobNo[]" id="invoiceJobNo<?php echo $y; ?>" value="<?php echo $ftch->jo_no; ?>" placeholder="Job Order Number" data-toggle="modal" data-target="#myModal2" readonly>
                    </td>
                    <td>
                        <div class="input-group" style="width: 100%;">
                            <input type="text" name="reqinvamount[]" class="form-control reqinvamount" id="reqinvamount<?php echo $y; ?>" autocomplete="off" onkeypress="return isNumber(event)" value="<?php echo (float)$ftch->amount; ?>" placeholder="Enter Request Amount">
                        </div>
                        <small id="reqinvamount_error_1" style="color: red; display: none;">Amount field may not be blank.</small>
                        <div id="reqinverror_message_1" style="color: red; display: none;"></div>
                    </td>
                    <td class="text-center">
                        <button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button>
                    </td>
                </tr>
            <?php
            }
        } else {
            //==============when not match invoice name Transport Or Vendor=======
            $i = 1;
            $y = 1;
            $row_id = "append_" . $i;
            ?>
            <tr id="<?php echo $row_id; ?>" class="invoiceRow">
                <td class="text-center serial_no"> <?php echo $i; ?> </td>
                <td>
                    <div class="form-group" style="width:100%;">
                        <select name="inv_no[]" class="form-control inv_no select2" id="inv_no<?php echo $y; ?>" data-rowid="<?php echo $y; ?>">
                            <?php
                            $query = '';
                            if ($inv_type == 2) {
                                $query = "SELECT x.id as xid, x.invno, z.jon FROM fin_voucher x INNER JOIN fin_voucher_details y ON (x.id=y.voucher_id) LEFT JOIN prj_joborder_req z ON (x.joborder = z.id) WHERE x.vendornm='$inv_name' AND x.org='$organisation' AND x.status=1 AND x.projnm='$project' AND y.subproj='$subproject' AND x.invno IS NOT NULL GROUP BY x.id";
                            }
                            $result = $con->query($query);
                            if ($result && $result->num_rows > 0) {
                                echo '<option value="">Select Vendor Invoice</option>';
                                while ($row = $result->fetch_object()) {
                                    echo '<option value="' . $row->xid . '">' . htmlspecialchars($row->invno, ENT_QUOTES, 'UTF-8') . '</option>';
                                }
                            } else {
                                echo '<option value="">No Results Found</option>';
                            }
                            ?>
                        </select>
                        <small id="inv_no_error_<?php echo $y; ?>" class="inv_no_error" style="color:red;display:none;"> Please select invoice number. </small>
                    </div>
                </td>
                <td>
                    <input type="text" name="amount[]" class="form-control amount" id="amount<?php echo $y; ?>" autocomplete="off" readonly>
                </td>
                <td>
                    <input type="text" name="inprocessamount[]" class="form-control inprocessamount" id="inprocessamount<?php echo $y; ?>" autocomplete="off" readonly>
                </td>
                <td>
                    <input type="text" name="paidamount[]" class="form-control paidamount" id="paidamount<?php echo $y; ?>" autocomplete="off" readonly>
                </td>
                <td>
                    <input type="text" name="availableamount[]" class="form-control availableamount" id="availableamount<?php echo $y; ?>" autocomplete="off" readonly>
                </td>
                <td>
                    <input type="text" class="form-control pointer-cursor invoiceJobNo" name="invoiceJobNo[]" id="invoiceJobNo<?php echo $y; ?>" placeholder="Job Order Number" data-toggle="modal" data-target="#myModal2" readonly>
                </td>
                <td>
                    <div class="input-group" style="width:100%;">
                        <input type="text" name="reqinvamount[]" class="form-control reqinvamount" id="reqinvamount<?php echo $y; ?>" autocomplete="off" onkeypress="return isNumber(event)" placeholder="Enter Request Amount">
                    </div>
                    <small id="reqinvamount_error_<?php echo $y; ?>" class="reqinvamount_error" style="color:red;display:none;"> Amount field may not be blank. </small>
                    <div id="reqinverror_message_<?php echo $y; ?>" class="reqinverror_message" style="color:red;display:none;">
                    </div>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-danger btn-xs remove_field" style="margin-top:3px;"> X </button>
                </td>
            </tr>
            <?php
        }
    } else if ($inv_type == '3') { //--For Vender and Transporter

        if ($ftch_organ_id == $organisation && $ftch_invoice_type == $inv_type && $ftch_invoice_name == $inv_name && $ftch_main_id == $disc_id) {

            $qry = mysqli_query($con, "SELECT * FROM fin_rxil_discounting_details WHERE discounting_id = '$disc_id'");

            $i = 0;
            $y = 5000;
            $total_invc_amount   = 0.00;
            $totl_inprocessamount = 0.00;
            $totl_paidAmount     = 0.00;
            $totl_availableAmount = 0.00;
            $get_invDtls         = '';

            while ($ftch = mysqli_fetch_object($qry)) {
                $i++;
                $y++;
                $row_id = "append_" . $i;

                $invoice_num = $ftch->invoice_no;

                //----Getting po According data from invoice no.
                if ($inv_type == 2) {
                    $get_invDtls = mysqli_query($con, "SELECT COALESCE(SUM(x.totl), 0) AS invc_amount FROM `fin_voucher_details` x INNER JOIN `fin_voucher` y ON x.`voucher_id`=y.`id` WHERE y.`invno` = '$invoice_num' AND y.`vendornm`='$inv_name' AND y.`org`='$organisation' AND y.`status`='1' ");
                } else if ($inv_type == 3) {
                    $get_invDtls = mysqli_query($con, "SELECT COALESCE(SUM(x.totalamnt), 0) AS invc_amount  FROM `transport_details` x INNER JOIN `transport_entry` y ON x.`trans_inv_id` =y.`id` WHERE y.`invno` = '$invoice_num' AND y.`transporter`='$inv_name' AND y.`org`='$organisation' AND y.`status`='1' ");
                }
                if ($get_invDtls) {
                    $ftch_invDtls = mysqli_fetch_object($get_invDtls);
                    $total_invc_amount = (float)$ftch_invDtls->invc_amount;
                }

                /*//--Inprocess Amount
                    $qryInProcess = mysqli_query($con, "SELECT x.amount FROM fin_rxil_discounting_details x JOIN fin_rxil_discounting y WHERE x. discounting_id = y.id AND y.finacer_id='$finnacer' AND y.organ_id = '$organisation' AND x.invoice_no = '$invoice_num' AND y.invoice_type = '$inv_type' AND y.invoice_name = '$inv_name' AND x.status NOT IN ('1','6') $condition");

                    if ($qryInProcess) {
                        $row = mysqli_fetch_object($qryInProcess);
                        $totl_inprocessamount = (float)$row->inprocessamount;
                    }

                    //--Paid Amount
                    $qryPaid = mysqli_query($con, "SELECT x.amount FROM fin_rxil_discounting_details x JOIN fin_rxil_discounting y WHERE x. discounting_id = y.id AND y.finacer_id='$finnacer' AND y.organ_id = '$organisation' AND x.invoice_no = '$invoice_num' AND y.invoice_type = '$inv_type' AND y.invoice_name = '$inv_name' AND x.status ='1' $condition");
                    if ($qryPaid) {
                        $row1 = mysqli_fetch_object($qryPaid);
                        $totl_paidAmount = (float)$row1->paidAmount;
                    }
      
                    $totl_availableAmount = $po_trade_amnt - ($totl_inprocessamount + $totl_paidAmount);*/
                //--Inprocess Amount
                $qryInProcess = mysqli_query($con, "SELECT COALESCE(SUM(x.amount), 0) AS inprocessamount FROM fin_rxil_discounting_details x JOIN fin_rxil_discounting y WHERE x. discounting_id = y.id AND y.organ_id = '$organisation' AND x.invoice_no = '$invoice_num' AND y.invoice_type = '$inv_type' AND y.invoice_name = '$inv_name' AND x.status NOT IN ('1','6') $condition");

                if ($qryInProcess) {
                    $row = mysqli_fetch_object($qryInProcess);
                    $totl_inprocessamount = (float)$row->inprocessamount;
                }

                //--Paid Amount
                $qryPaid = mysqli_query($con, "SELECT COALESCE(SUM(x.amount), 0) AS paidAmount FROM fin_rxil_discounting_details x JOIN fin_rxil_discounting y WHERE x. discounting_id = y.id AND y.organ_id = '$organisation' AND x.invoice_no = '$invoice_num' AND y.invoice_type = '$inv_type' AND y.invoice_name = '$inv_name' AND x.status ='1' $condition");
                if ($qryPaid) {
                    $row1 = mysqli_fetch_object($qryPaid);
                    $totl_paidAmount = (float)$row1->paidAmount;
                }

                $totl_availableAmount = $total_invc_amount - ($totl_inprocessamount + $totl_paidAmount);

            ?>
                <tr id="<?php echo $row_id; ?>">
                    <td class="text-center"><?php echo $i; ?></td>
                    <td>
                        <div class="form-group" style="width: 100%;">
                            <select name="inv_no[]" class="form-control inv_no select2" id='inv_no<?php echo $y; ?>' data-rowid="<?php echo $y; ?>">
                                <?php
                                if ($ftch->invoice_type == 2) {
                                    //- Query to fetch invoice numbers for Vendor
                                    $invoice_query = "SELECT x.id as xid,x.invno FROM fin_voucher x,fin_rxil_discounting_details y WHERE x.invno=y.invoice_no AND x.vendornm='$inv_name' AND y.id=$ftch->id";
                                    $result = mysqli_query($con, $invoice_query);
                                    while ($row = mysqli_fetch_object($result)) {
                                        echo "<option value='{$row->invno}' " . ($ftch->invoice_no == $row->invno ? 'selected' : '') . ">{$row->invno}</option>";
                                    }
                                } elseif ($ftch->invoice_type == 3) {
                                    //- Query to fetch invoice numbers for Transporter
                                    $invoice_query = "SELECT x.id as xid,x.invno FROM transport_entry x,fin_rxil_discounting_details y WHERE x.invno=y.invoice_no AND x.transporter='$inv_name' AND y.id=$ftch->id";
                                    $result = mysqli_query($con, $invoice_query);
                                    while ($row = mysqli_fetch_object($result)) {
                                        echo "<option value='{$row->invno}' " . ($ftch->invoice_no == $row->invno ? 'selected' : '') . ">{$row->invno}</option>";
                                    }
                                }
                                ?>
                            </select>
                            <small id="inv_no_error_1" style="color: red; display: none;">Please select an invoice number.</small>
                        </div>
                    </td>
                    <td>
                        <div class="form-group" style="width: 100%;">
                            <input type="text" name="amount[]" class="form-control amount" id="amount<?php echo $y; ?>" autocomplete="off" value="<?php echo $total_invc_amount; ?>" readonly>
                        </div>
                    </td>
                    <td>
                        <div class="form-group" style="width: 100%;">
                            <input type="text" name="inprocessamount[]" class="form-control inprocessamount" id="inprocessamount<?php echo $y; ?>" autocomplete="off" value="<?php echo $totl_inprocessamount; ?>" readonly>
                        </div>
                    </td>
                    <td>
                        <div class="form-group" style="width: 100%;">
                            <input type="text" name="paidamount[]" class="form-control paidamount" id="paidamount<?php echo $y; ?>" autocomplete="off" value="<?php echo $totl_paidAmount; ?>" readonly>
                        </div>
                    </td>
                    <td>
                        <div class="form-group" style="width: 100%;">
                            <input type="text" name="availableamount[]" class="form-control availableamount" id="availableamount<?php echo $y; ?>" autocomplete="off" value="<?php echo $totl_availableAmount; ?>" readonly>
                        </div>
                    </td>
                    <td>
                        <div class="input-group" style="width: 100%;">
                            <input type="text" name="reqinvamount[]" class="form-control reqinvamount" id="reqinvamount<?php echo $y; ?>" autocomplete="off" onkeypress="return isNumber(event)" value="<?php echo (float)$ftch->amount; ?>" placeholder="Enter Request Amount">
                        </div>
                        <small id="reqinvamount_error_1" style="color: red; display: none;">Amount field may not be blank.</small>
                        <div id="reqinverror_message_1" style="color: red; display: none;"></div>
                    </td>
                    <td class="text-center">
                        <button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button>
                    </td>
                </tr>
            <?php
            }
        } else {
            //==============when not match invoice name Transport Or Vendor=======
            $i = 1;
            $y = 1;
            $row_id = "append_" . $i;
            echo "yyy";

            ?>
            <tr id="<?php echo $row_id; ?>">
                <td class="text-center"><?php echo $i; ?></td>
                <td>
                    <div class="form-group" style="width: 100%;">
                        <select name="inv_no[]" class="form-control inv_no select2" id='inv_no<?php echo $y; ?>' data-rowid="<?php echo $y; ?>">
                            <?php
                            $query = '';
                            if ($inv_type == 2) {
                                $query = "SELECT x.id as xid,x.invno FROM fin_voucher x,fin_voucher_details y WHERE x.id=y.voucher_id AND x.vendornm='$inv_name' AND x.org='$organisation' AND x.status=1 AND x.projnm= '$project' AND y.subproj= '$subproject' AND x.invno IS NOT NULL GROUP BY x.id";
                            } else if ($inv_type == 3) {
                                $query = "SELECT x.id as xid,x.invno FROM transport_entry x WHERE x.transporter='$inv_name' AND x.org='$organisation' AND x.project= '$project' AND x.subproj= '$subproject' AND x.status=1 AND x.invno IS NOT NULL GROUP BY x.id";
                            }
                            $result = $con->query($query);

                            if ($result && $result->num_rows > 0) {
                                if ($inv_type == '1') {
                                    echo '<option value="">Select Supplier Invoice</option>';
                                } else if ($inv_type == '2') {
                                    echo '<option value="">Select Vendor Invoice</option>';
                                } else {
                                    echo '<option value="">Select Transporter Invoice</option>';
                                }
                                while ($row = $result->fetch_object()) {
                                    // Dynamically choose the column based on $invv
                                    if ($inv_type == 1) {
                                        $display_value = $row->challan_no;
                                    } else if ($inv_type == 2) {
                                        $display_value = $row->invno;
                                    } else if ($inv_type == 3) {
                                        $display_value = $row->invno;
                                    }

                                    echo '<option value="' . htmlspecialchars($display_value, ENT_QUOTES, 'UTF-8') . '">'
                                        . htmlspecialchars($display_value, ENT_QUOTES, 'UTF-8') . '</option>';
                                }
                            } else {
                                echo '<option value="">No Results Found</option>';
                            }
                            ?>
                        </select>
                        <small id="inv_no_error_1" style="color: red; display: none;">Please select an invoice number.</small>
                    </div>
                </td>
                <td>
                    <div class="form-group" style="width: 100%;">
                        <input type="text" name="amount[]" class="form-control amount" id="amount<?php echo $y; ?>" autocomplete="off" value="" readonly>
                    </div>
                </td>
                <td>
                    <div class="form-group" style="width: 100%;">
                        <input type="text" name="inprocessamount[]" class="form-control inprocessamount" id="inprocessamount<?php echo $y; ?>" autocomplete="off" value="" readonly>
                    </div>
                </td>
                <td>
                    <div class="form-group" style="width: 100%;">
                        <input type="text" name="paidamount[]" class="form-control paidamount" id="paidamount<?php echo $y; ?>" autocomplete="off" value="" readonly>
                    </div>
                </td>
                <td>
                    <div class="form-group" style="width: 100%;">
                        <input type="text" name="availableamount[]" class="form-control availableamount" id="availableamount<?php echo $y; ?>" autocomplete="off" value="" readonly>
                    </div>
                </td>
                <td>
                    <div class="input-group" style="width: 100%;">
                        <input type="text" name="reqinvamount[]" class="form-control reqinvamount" id="reqinvamount<?php echo $y; ?>" autocomplete="off" onkeypress="return isNumber(event)" value="" placeholder="Enter Request Amount">
                    </div>
                    <small id="reqinvamount_error_1" style="color: red; display: none;">Amount field may not be blank.</small>
                    <div id="reqinverror_message_1" style="color: red; display: none;"></div>
                </td>
                <td class="text-center">
                    <button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button>
                </td>
            </tr>
        <?php
        }
    }
}

if ($action == 'listed_data_for_additionPart') {
    $organisation = $_POST['organisation'];
    $finnacer     = $_POST['finnacer'];
    $project      = $_POST['project'];
    $subproject   = $_POST['subproject'];
    $inv_type     = $_POST['inv_type'];
    $disc_id      = $_POST['disc_id'];
    $inv_name     = $_POST['inv_name'];
    //--For Vender and Transporter

    // 11-05-2026 #Sreedhar Changed hear from New 
    if ($inv_type == '2') {
        $i = 1;
        $y = 1;
        $row_id = "append_" . $i; ?>
        <tr id="<?php echo $row_id; ?>" class="invoiceRow">
            <td class="text-center serial_no"> <?php echo $i; ?> </td>
            <td>
                <div class="form-group" style="width:100%;">
                    <select name="inv_no[]" class="form-control inv_no select2" id="inv_no<?php echo $y; ?>" data-rowid="<?php echo $y; ?>">
                        <?php
                        $query = '';
                        if ($inv_type == 2) {
                            $query = "SELECT x.id as xid, x.invno, z.jon FROM fin_voucher x INNER JOIN fin_voucher_details y ON (x.id=y.voucher_id) LEFT JOIN prj_joborder_req z ON (x.joborder = z.id) WHERE x.vendornm='$inv_name' AND x.org='$organisation' AND x.status=1 AND x.projnm='$project' AND y.subproj='$subproject' AND x.invno IS NOT NULL GROUP BY x.id";
                        }
                        $result = $con->query($query);
                        if ($result && $result->num_rows > 0) {
                            echo '<option value="">Select Vendor Invoice</option>';
                            while ($row = $result->fetch_object()) {
                                echo '<option value="' . $row->xid . '">' . htmlspecialchars($row->invno, ENT_QUOTES, 'UTF-8') . '</option>';
                            }
                        } else {
                            echo '<option value="">No Results Found</option>';
                        }
                        ?>
                    </select>
                    <small id="inv_no_error_<?php echo $y; ?>" class="inv_no_error" style="color:red;display:none;"> Please select invoice number. </small>
                </div>
            </td>
            <td>
                <input type="text" name="amount[]" class="form-control amount" id="amount<?php echo $y; ?>" autocomplete="off" readonly>
            </td>
            <td>
                <input type="text" name="inprocessamount[]" class="form-control inprocessamount" id="inprocessamount<?php echo $y; ?>" autocomplete="off" readonly>
            </td>
            <td>
                <input type="text" name="paidamount[]" class="form-control paidamount" id="paidamount<?php echo $y; ?>" autocomplete="off" readonly>
            </td>
            <td>
                <input type="text" name="availableamount[]" class="form-control availableamount" id="availableamount<?php echo $y; ?>" autocomplete="off" readonly>
            </td>
            <td>
                <input type="text" class="form-control pointer-cursor invoiceJobNo" name="invoiceJobNo[]" id="invoiceJobNo<?php echo $y; ?>" placeholder="Job Order Number" data-toggle="modal" data-target="#myModal2" readonly>
            </td>
            <td>
                <div class="input-group" style="width:100%;">
                    <input type="text" name="reqinvamount[]" class="form-control reqinvamount" id="reqinvamount<?php echo $y; ?>" autocomplete="off" onkeypress="return isNumber(event)" placeholder="Enter Request Amount">
                </div>
                <small id="reqinvamount_error_<?php echo $y; ?>" class="reqinvamount_error" style="color:red;display:none;"> Amount field may not be blank. </small>
                <div id="reqinverror_message_<?php echo $y; ?>" class="reqinverror_message" style="color:red;display:none;">
                </div>
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-danger btn-xs remove_field" style="margin-top:3px;"> X </button>
            </td>
        </tr>
    <?php
    } else if ($inv_type == '3') {
        $i = 1;
        $y = 1;
        $row_id = "append_" . $i; ?>
        <tr id="<?php echo $row_id; ?>">
            <td class="text-center"><?php echo $i; ?></td>
            <td>
                <div class="form-group" style="width: 100%;">
                    <select name="inv_no[]" class="form-control inv_no select2" id='inv_no<?php echo $y; ?>' data-rowid="<?php echo $y; ?>">
                        <?php
                        $query = '';
                        if ($inv_type == 3) {
                            $query = "SELECT x.id as xid,x.invno FROM transport_entry x WHERE x.transporter='$inv_name' AND x.org='$organisation' AND x.project= '$project' AND x.subproj= '$subproject' AND x.status=1 AND x.invno IS NOT NULL GROUP BY x.invno";
                        }
                        $result = $con->query($query);

                        if ($result && $result->num_rows > 0) {
                            if ($inv_type == '1') {
                                echo '<option value="">Select Supplier Invoice</option>';
                            } else if ($inv_type == '2') {
                                echo '<option value="">Select Vendor Invoice</option>';
                            } else {
                                echo '<option value="">Select Transporter Invoice</option>';
                            }
                            while ($row = $result->fetch_object()) {
                                // Dynamically choose the column based on $invv
                                if ($inv_type == 1) {
                                    $display_value = $row->challan_no;
                                } else if ($inv_type == 2) {
                                    $display_value = $row->invno;
                                } else if ($inv_type == 3) {
                                    $display_value = $row->invno;
                                }

                                echo '<option value="' . htmlspecialchars($display_value, ENT_QUOTES, 'UTF-8') . '">'
                                    . htmlspecialchars($display_value, ENT_QUOTES, 'UTF-8') . '</option>';
                            }
                        } else {
                            echo '<option value="">No Results Found</option>';
                        }
                        ?>
                    </select>
                    <small id="inv_no_error_1" style="color: red; display: none;">Please select an invoice number.</small>
                </div>
            </td>
            <td>
                <div class="form-group" style="width: 100%;">
                    <input type="text" name="amount[]" class="form-control amount" id="amount<?php echo $y; ?>" autocomplete="off" value="" readonly>
                </div>
            </td>
            <td>
                <div class="form-group" style="width: 100%;">
                    <input type="text" name="inprocessamount[]" class="form-control inprocessamount" id="inprocessamount<?php echo $y; ?>" autocomplete="off" value="" readonly>
                </div>
            </td>
            <td>
                <div class="form-group" style="width: 100%;">
                    <input type="text" name="paidamount[]" class="form-control paidamount" id="paidamount<?php echo $y; ?>" autocomplete="off" value="" readonly>
                </div>
            </td>
            <td>
                <div class="form-group" style="width: 100%;">
                    <input type="text" name="availableamount[]" class="form-control availableamount" id="availableamount<?php echo $y; ?>" autocomplete="off" value="" readonly>
                </div>
            </td>
            <td>
                <div class="input-group" style="width: 100%;">
                    <input type="text" name="reqinvamount[]" class="form-control reqinvamount" id="reqinvamount<?php echo $y; ?>" autocomplete="off" onkeypress="return isNumber(event)" value="" placeholder="Enter Request Amount">
                </div>
                <small id="reqinvamount_error_1" style="color: red; display: none;">Amount field may not be blank.</small>
                <div id="reqinverror_message_1" style="color: red; display: none;"></div>
            </td>
            <td class="text-center">
                <button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button>
            </td>
        </tr>
    <?php
    } else {
        $i = 1;
        $y = 1;
        $row_id = "append_" . $i; ?>
        <tr id="<?php echo $row_id; ?>">
            <td class="text-center">1</td>
            <td>
                <div class="form-group" style="width: 100%;">
                    <select name="inv_no[]" class="form-control inv_no select2" id='inv_no<?php echo $y; ?>' data-rowid="<?php echo $y; ?>">
                        <?php
                        $query = '';

                        if ($inv_type == 1) {
                            //$query = "SELECT x.id AS xid,x.challan_no AS invno FROM fin_inv_proc_supplier x,prj_po_order y WHERE x.po_no = y.po_no AND y.org_id = '$organisation' AND y.prj_id= '$project' AND y.sp_id= '$subproject' AND x.suplr_id = '$inv_name' AND y.po_acceptance_status = '1' AND x.apv_status = '1'  GROUP BY x.challan_no ORDER BY x.id DESC";
                            $query = "SELECT x.id AS xid,x.challan_no AS invno,x.po_no,purpo.trade_amnt FROM `fin_inv_proc_supplier` x INNER JOIN `prj_po_order` y ON x.po_no = y.po_no INNER JOIN `pur_po_terms` purpo ON  y.`unique_id`= purpo.`unique_id` WHERE y.org_id = '$organisation' AND y.prj_id= '$project' AND y.sp_id= '$subproject' AND x.suplr_id = '$inv_name' AND y.po_acceptance_status = '1' AND x.apv_status = '1' AND purpo.trade_amnt <> 0 GROUP BY x.challan_no ORDER BY x.id DESC";
                        }
                        $result = $con->query($query);
                        if ($result && $result->num_rows > 0) {
                            echo '<option value="">Select Supplier Invoice</option>';
                            while ($row = $result->fetch_object()) {
                                $display_value = $row->invno;
                                echo '<option value="' . htmlspecialchars($display_value, ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($display_value, ENT_QUOTES, 'UTF-8') . '</option>';
                            }
                        } else {
                            echo '<option value="">No Results Found</option>';
                        }
                        ?>
                    </select>
                    <small id="inv_no_error_1" style="color: red; display: none;">Please select an invoice number.</small>
                </div>
            </td>
            <td>
                <div class="form-group" style="width: 100%;">
                    <input type="text" name="invc_amount[]" class="form-control invc_amount" id="invc_amount<?php echo $y; ?>" autocomplete="off" value="<?php echo $total_invc_amount; ?>" readonly>
                    <input type="hidden" name="invc_id[]" class="form-control invc_id" id="invc_id<?php echo $y; ?>" autocomplete="off" value="<?php echo $invc_id; ?>" readonly>
                    <input type="hidden" name="challan_dt[]" class="form-control challan_dt" id="challan_dt<?php echo $y; ?>" autocomplete="off" value="<?php echo $invc_id; ?>" readonly>
                </div>
            </td>
            <td>
                <div class="form-group" style="width: 100%;">
                    <input type="text" name="inprocessamount[]" class="form-control inprocessamount" id="inprocessamount<?php echo $y; ?>" autocomplete="off" value="" readonly>
                </div>
            </td>
            <td>
                <div class="form-group" style="width: 100%;">
                    <input type="text" name="paidamount[]" class="form-control paidamount" id="paidamount<?php echo $y; ?>" autocomplete="off" value="" readonly>
                </div>
            </td>
            <td>
                <div class="form-group" style="width: 100%;">
                    <input type="text" name="lc_inprocess_amnt[]" class="form-control lc_inprocess_amnt" id="lc_inprocess_amnt<?php echo $y; ?>" autocomplete="off" value="<?php echo $lc_inprocess_amnt; ?>" readonly>
                </div>
            </td>
            <td>
                <div class="form-group" style="width: 100%;">
                    <input type="text" name="lc_paid_amnt[]" class="form-control lc_paid_amnt" id="lc_paid_amnt<?php echo $y; ?>" autocomplete="off" value="" readonly>
                </div>
            </td>
            <td>
                <div class="form-group" style="width: 100%;">
                    <input type="text" name="availableamount[]" class="form-control availableamount" id="availableamount<?php echo $y; ?>" autocomplete="off" value="" readonly>
                </div>
            </td>
            <td>
                <div class="input-group" style="width: 100%;">
                    <input type="text" name="reqinvamount[]" class="form-control reqinvamount" id="reqinvamount<?php echo $y; ?>" autocomplete="off" onkeypress="return isNumber(event)" value="" readonly placeholder="Click hear">
                </div>
                <small id="reqinvamount_error_1" style="color: red; display: none;">Amount field may not be blank.</small>
                <div id="reqinverror_message_1" style="color: red; display: none;"></div>
                <input type="hidden" name="po_data_json[]" id="po_meta_<?php echo $y; ?>" value="">
            </td>
            <td class="text-center">
                <button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button>
            </td>
        </tr>
<?php
    }
}
?>