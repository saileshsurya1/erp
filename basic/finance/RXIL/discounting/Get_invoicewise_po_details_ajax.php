<?php 
    require_once('../../../auth.php');
    require_once('../../../config.php');
    
    
    $action = $_REQUEST['action'];
    //====== Add time popup
    if($action=='get_invoice_popup_details'){
        $inv_no     = $_POST['inv_no'];
        $row_no     = $_POST['row_no'];
        $inv_type   = $_POST['inv_type'];
        $orgId      = $_POST['orgId'];
        $suplrId    = $_POST['suplrId'];
        $invc_id    = $_POST['invc_id'];
        $prjId      = $_POST['subproject'];
        $subprjId   = $_POST['subprjId'];
        //--- for project and sub project wise 
        /* $sql = mysqli_query($con,"SELECT x.mrnid,x.challan_no, IPM.unique_id, po.unique_id, po.id, po.po_no AS po_name,po.total_sum_all AS po_amnt,po.org_id, po.prj_id, po.sp_id, po.supl_name, pur_po.trade_amnt FROM `fin_inv_proc_supplier` x 
        LEFT JOIN `prj_mrn` m ON x.`mrnid`= m.`id` 
        LEFT JOIN `prj_dispatch` Prj_dis ON Prj_dis.ordr_dte = m.ordr_dt AND Prj_dis.suplr_name_id = m.suplr_name_id AND Prj_dis.inv_no = m.inv_no 
        LEFT JOIN `prj_dispatch_initial_po_material` IPM ON Prj_dis.unique_id = IPM.unique_id 
        LEFT JOIN `prj_po_order` po ON IPM.po_no = po.po_no 
        LEFT JOIN `pur_po_terms` pur_po ON po.unique_id = pur_po.unique_id 
        WHERE x.apv_status='1' AND Prj_dis.status = '1' AND m.status = '1' AND po.status = '1' AND pur_po.trade_amnt <> '0' AND x.challan_no='$inv_no' AND x.suplr_id='$suplrId' AND po.org_id='$orgId' AND po.prj_id='$prjId' AND po.sp_id='$subprjId' GROUP BY IPM.unique_id,IPM.po_no"); */

        $sql = mysqli_query($con,"SELECT x.mrnid,x.challan_no, IPM.unique_id AS dipstch_unqId, po.unique_id, po.id, po.po_no AS po_name,po.total_sum_all AS po_amnt,po.org_id, po.prj_id, po.sp_id, po.supl_name, pur_po.trade_amnt FROM `fin_inv_proc_supplier` x 
        LEFT JOIN `prj_mrn` m ON x.`mrnid`= m.`id` 
        LEFT JOIN `prj_dispatch` Prj_dis ON Prj_dis.ordr_dte = m.ordr_dt AND Prj_dis.suplr_name_id = m.suplr_name_id AND Prj_dis.inv_no = m.inv_no 
        LEFT JOIN `prj_dispatch_initial_po_material` IPM ON Prj_dis.unique_id = IPM.unique_id 
        LEFT JOIN `prj_po_order` po ON IPM.po_no = po.po_no 
        LEFT JOIN `pur_po_terms` pur_po ON po.unique_id = pur_po.unique_id 
        WHERE x.apv_status='1' AND Prj_dis.status = '1' AND m.status = '1' AND po.status = '1' AND pur_po.trade_amnt <> '0' AND x.challan_no='$inv_no' AND x.suplr_id='$suplrId' AND po.org_id='$orgId' GROUP BY IPM.unique_id,IPM.po_no");

        $i = 0;
        while ($row = mysqli_fetch_assoc($sql)) {

            /* $in_process = mysqli_fetch_object(mysqli_query($con,"SELECT SUM(amount) AS amt FROM `fin_rxil_discounting_details` a INNER JOIN `fin_rxil_discounting` b ON a.discounting_id = b.id WHERE a.po_no = '{$row['po_name']}' AND b.status != '6' "))->amt ?? 0;

            $paid = mysqli_fetch_object(mysqli_query($con,"SELECT SUM(amount) AS amt FROM `fin_rxil_discounting_details` a
                INNER JOIN `fin_rxil_discounting` b ON a.discounting_id = b.id
                WHERE a.po_no = '{$row['po_name']}' AND b.status IN ('1')"))->amt ?? 0; */
               
            $in_process = mysqli_fetch_object(mysqli_query($con,"SELECT SUM(a.amount) AS amt FROM `fin_rxil_discounting_details` a INNER JOIN `fin_rxil_discounting` b ON a.discounting_id = b.id WHERE a.`po_no` = '{$row['po_name']}' AND b.`invoice_type`='$inv_type' AND b.`invoice_name`='$suplrId' AND a.`invoice_no`='$inv_no' AND b.`organ_id`='$orgId' AND b.`status` != '6' "))->amt ?? 0;

            $paid = mysqli_fetch_object(mysqli_query($con,"SELECT SUM(a.amount) AS amt FROM `fin_rxil_discounting_details` a
                INNER JOIN `fin_rxil_discounting` b ON a.discounting_id = b.id
                WHERE a.po_no = '{$row['po_name']}' AND b.`invoice_type`='$inv_type' AND b.`invoice_name`='$suplrId' AND a.`invoice_no`='$inv_no' AND b.`organ_id`='$orgId' AND b.status IN ('1')"))->amt ?? 0;

            $rowKey = $i;
            $balance = $row['trade_amnt'] - ($in_process + $paid);
            ?>
            <tr data-row="<?= $rowKey ?>">

                <td class="text-center">
                    <input type="checkbox" class="po-check" data-row="<?= $rowKey ?>" name="po_details[<?= $i ?>][checked]">

                    <input type="hidden" name="po_details[<?= $i ?>][po_uniq_id]" value="<?= $row['unique_id'] ?>">
                    <input type="hidden" name="po_details[<?= $i ?>][prjdisptch_uniq_id]" value="<?= $row['dipstch_unqId'] ?>">
                    <input type="hidden" class="po_id" name="po_details[<?= $i ?>][po_id]" value="<?= $row['id'] ?>">
                </td>

                <td>
                    <input class="form-control po_no" readonly name="po_details[<?= $i ?>][po_no]" value="<?= $row['po_name'] ?>">
                </td>

                <td>
                    <input class="form-control" readonly id="po_amount_<?= $rowKey ?>" name="po_details[<?= $i ?>][po_amount]" value="<?= $row['po_amnt'] ?>">
                </td>

                <td>
                    <input class="form-control" readonly name="po_details[<?= $i ?>][po_trade_amount]" value="<?= $row['trade_amnt'] ?>">
                </td>

                <td>
                    <input class="form-control" readonly id="po_inprc_amount_<?= $rowKey ?>" name="po_details[<?= $i ?>][in_process]" value="<?= number_format($in_process, 2, '.', '') ?>">
                </td>

                <td>
                    <input class="form-control" readonly id="po_paid_amount_<?= $rowKey ?>" name="po_details[<?= $i ?>][paid]" value="<?= number_format($paid, 2, '.', '') ?>">
                </td>

                <td>
                    <input class="form-control po_balance" readonly id="po_blnc_amount_<?= $rowKey ?>" name="po_details[<?= $i ?>][balance]" value="<?= number_format($balance, 2, '.', '') ?>">
                </td>

                <td>
                    <input type="number" step="0.01" class="form-control po_reqamount" id="po_reqamnt_<?= $rowKey ?>" name="po_details[<?= $i ?>][req_amount]" value="0.00" readonly>
                </td>

            </tr>
            <?php
            $i++;
        }
    }

    //====== Update time popup
    if($action=='get_invoice_popup_Updt_details'){
        $inv_no     = $_POST['inv_no'];
        $row_no     = $_POST['row_no'];
        $inv_type   = $_POST['inv_type'];
        $orgId      = $_POST['orgId'];
        $suplrId    = $_POST['suplrId'];
        $invc_id    = $_POST['invc_id'];
        $prjId      = $_POST['subproject'];
        $subprjId   = $_POST['subprjId'];
        $discId     = $_POST['discId'];
        $dis_dtls_mainId   = $_POST['dis_dtls_mainId'];

        //========= FETCH SAVED DATA (To Pre-fill)
    
        $saved_po_data = [];
        if (!empty($discId)) {
            $chk_sql = "SELECT po_no, amount FROM `fin_rxil_discounting_details` WHERE `discounting_id` = '$discId' AND `invoice_no` = '$inv_no' ";
            
            $chk_qry = mysqli_query($con, $chk_sql);
            while ($s_row = mysqli_fetch_assoc($chk_qry)) {
                // Store in array: Key = PO_NO, Value = Amount
                $saved_po_data[trim($s_row['po_no'])] = $s_row['amount'];
            }
        }
        //--- for project and sub project wise 
        /* $sql = mysqli_query($con,"SELECT x.mrnid,x.challan_no, IPM.unique_id, po.unique_id, po.id, po.po_no AS po_name,po.total_sum_all AS po_amnt,po.org_id, po.prj_id, po.sp_id, po.supl_name, pur_po.trade_amnt FROM `fin_inv_proc_supplier` x 
        LEFT JOIN `prj_mrn` m ON x.`mrnid`= m.`id` 
        LEFT JOIN `prj_dispatch` Prj_dis ON Prj_dis.ordr_dte = m.ordr_dt AND Prj_dis.suplr_name_id = m.suplr_name_id AND Prj_dis.inv_no = m.inv_no 
        LEFT JOIN `prj_dispatch_initial_po_material` IPM ON Prj_dis.unique_id = IPM.unique_id 
        LEFT JOIN `prj_po_order` po ON IPM.po_no = po.po_no 
        LEFT JOIN `pur_po_terms` pur_po ON po.unique_id = pur_po.unique_id 
        WHERE x.apv_status='1' AND Prj_dis.status = '1' AND m.status = '1' AND po.status = '1' AND pur_po.trade_amnt <> '0' AND x.challan_no='$inv_no' AND x.suplr_id='$suplrId' AND po.org_id='$orgId' AND po.prj_id='$prjId' AND po.sp_id='$subprjId' GROUP BY IPM.unique_id,IPM.po_no"); */

        $sql = mysqli_query($con,"SELECT x.mrnid,x.challan_no, IPM.unique_id AS dipstch_unqId, po.unique_id, po.id, po.po_no AS po_name,po.total_sum_all AS po_amnt,po.org_id, po.prj_id, po.sp_id, po.supl_name, pur_po.trade_amnt FROM `fin_inv_proc_supplier` x 
        LEFT JOIN `prj_mrn` m ON x.`mrnid`= m.`id` 
        LEFT JOIN `prj_dispatch` Prj_dis ON Prj_dis.ordr_dte = m.ordr_dt AND Prj_dis.suplr_name_id = m.suplr_name_id AND Prj_dis.inv_no = m.inv_no 
        LEFT JOIN `prj_dispatch_initial_po_material` IPM ON Prj_dis.unique_id = IPM.unique_id 
        LEFT JOIN `prj_po_order` po ON IPM.po_no = po.po_no 
        LEFT JOIN `pur_po_terms` pur_po ON po.unique_id = pur_po.unique_id 
        WHERE x.apv_status='1' AND Prj_dis.status = '1' AND m.status = '1' AND po.status = '1' AND pur_po.trade_amnt <> '0' AND x.challan_no='$inv_no' AND x.suplr_id='$suplrId' AND po.org_id='$orgId' GROUP BY IPM.unique_id,IPM.po_no");

        $i = 0;
        while ($row = mysqli_fetch_assoc($sql)) {

            $in_process = mysqli_fetch_object(mysqli_query($con,"SELECT SUM(a.amount) AS amt FROM `fin_rxil_discounting_details` a INNER JOIN `fin_rxil_discounting` b ON a.discounting_id = b.id WHERE a.`po_no` = '{$row['po_name']}' AND b.`invoice_type`='$inv_type' AND b.`invoice_name`='$suplrId' AND a.`invoice_no`='$inv_no' AND b.`organ_id`='$orgId' AND b.`status` != '6' AND b.id != '$discId' "))->amt ?? 0;

            $paid = mysqli_fetch_object(mysqli_query($con,"SELECT SUM(a.amount) AS amt FROM `fin_rxil_discounting_details` a
                INNER JOIN `fin_rxil_discounting` b ON a.discounting_id = b.id
                WHERE a.po_no = '{$row['po_name']}' AND b.`invoice_type`='$inv_type' AND b.`invoice_name`='$suplrId' AND a.`invoice_no`='$inv_no' AND b.`organ_id`='$orgId' AND b.status IN ('1')"))->amt ?? 0;

            $rowKey = $i;
            $balance = $row['trade_amnt'] - ($in_process + $paid);

            //======== MATCHING LOGIC (Check if this PO is saved in details)
            $isChecked = '';
            $isReadonly = 'readonly';
            $reqAmountValue = '0.00';
            $inputBorder = '1px solid #ccc';

            $po_no_key = trim($row['po_name']); // Key for matching

            if (array_key_exists($po_no_key, $saved_po_data)) {
                $isChecked = 'checked';
                $isReadonly = ''; 
                $reqAmountValue = $saved_po_data[$po_no_key]; 
            }
            ?>
            <tr data-row="<?= $rowKey ?>">

                <td class="text-center">
                    <input type="checkbox" class="po-check" data-row="<?= $rowKey ?>" name="po_details[<?= $i ?>][checked]" <?= $isChecked ?>>

                    <input type="hidden" name="po_details[<?= $i ?>][po_uniq_id]" value="<?= $row['unique_id'] ?>">
                    <input type="hidden" name="po_details[<?= $i ?>][prjdisptch_uniq_id]" value="<?= $row['dipstch_unqId'] ?>">
                    <input type="hidden" class="po_id" name="po_details[<?= $i ?>][po_id]" value="<?= $row['id'] ?>">
                </td>

                <td>
                    <input class="form-control po_no" readonly name="po_details[<?= $i ?>][po_no]" value="<?= $row['po_name'] ?>">
                </td>

                <td>
                    <input class="form-control" readonly id="po_amount_<?= $rowKey ?>" name="po_details[<?= $i ?>][po_amount]" value="<?= $row['po_amnt'] ?>">
                </td>

                <td>
                    <input class="form-control" readonly name="po_details[<?= $i ?>][po_trade_amount]" value="<?= $row['trade_amnt'] ?>">
                </td>

                <td>
                    <input class="form-control" readonly id="po_inprc_amount_<?= $rowKey ?>" name="po_details[<?= $i ?>][in_process]" value="<?= number_format($in_process, 2, '.', '') ?>">
                </td>

                <td>
                    <input class="form-control" readonly id="po_paid_amount_<?= $rowKey ?>" name="po_details[<?= $i ?>][paid]" value="<?= number_format($paid, 2, '.', '') ?>">
                </td>

                <td>
                    <input class="form-control po_balance" readonly id="po_blnc_amount_<?= $rowKey ?>" name="po_details[<?= $i ?>][balance]" value="<?= number_format($balance, 2, '.', '') ?>">
                </td>

                <td>
                    <input type="number" step="0.01" class="form-control po_reqamount" id="po_reqamnt_<?= $rowKey ?>" name="po_details[<?= $i ?>][req_amount]" value="<?= $reqAmountValue ?>" <?= $isReadonly ?> style="border:<?= $inputBorder ?>;">
                </td>

            </tr>
            <?php
            $i++;
        }
    }
    
    //====== View time popup
    if($action=='get_invoice_popup_ViewPage_details'){
        $invoice_no  = $_POST['invoice_no'];
        $discount_id = $_POST['discount_id'];
        ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>PO No</th>
                    <th class="text-right">PO Amount</th>
                    <th class="text-right">Trade Amount</th>
                    <th class="text-right">In Process</th>
                    <th class="text-right">Paid</th>
                    <th class="text-right">Balance</th>
                    <th class="text-right">Requested</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $poSql = mysqli_query($con,"SELECT * FROM `fin_rxil_discounting_details` WHERE `discounting_id`='$discount_id' AND `invoice_no`='$invoice_no'");
                
                while($po = mysqli_fetch_assoc($poSql)){
                    ?>
                    <tr>
                        <td><?= $po['po_no'] ?></td>
                        <td class="text-right"><?= number_format($po['po_amount'],2) ?></td>
                        <td class="text-right"><?= number_format($po['trade_amount'],2) ?></td>
                        <td class="text-right"><?= number_format($po['po_inprocess'],2) ?></td>
                        <td class="text-right"><?= number_format($po['po_paid'],2) ?></td>
                        <td class="text-right"><?= number_format($po['po_balance'],2) ?></td>
                        <td class="text-right text-success">
                            <?= number_format($po['amount'],2) ?>
                        </td>
                    </tr>
                    <?php 
                } 
                ?>
            </tbody>
        </table>
        <?php
    }
    
?>
