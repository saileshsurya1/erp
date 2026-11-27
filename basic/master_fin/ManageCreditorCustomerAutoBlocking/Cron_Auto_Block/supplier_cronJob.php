<?php
ini_set('display_errors', 0);
// ========== for connection ==========
require_once('../../../config.php');
// ========== for function { getSubtypeIds } ==========
require_once('../../../approvalmatrixfunction.php');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

try {
    if (!mysqli_begin_transaction($con)) {
        throw new Exception("Failed to start transaction : " . mysqli_error($con));
    }
    $main_query = mysqli_query($con, "SELECT no_of_days FROM fin_creditor_customer_auto_blocking WHERE status=1 AND apv_status=1 AND head=1");

    if (!$main_query) {
        throw new Exception(mysqli_error($con));
    }

    if (mysqli_num_rows($main_query) > 0) {

        $row = mysqli_fetch_object($main_query);

        $cutoffDate = date("Y-m-d H:i:s", strtotime("-{$row->no_of_days} days"));

        $supplierMap = [
            [
                'table'       => 'prj_credit_lmt_suplr',
                'suplr_id'    => 'suplr_id',
                'created_on'  => 'created_on'
            ],
            [
                'table'       => 'chq_rqentry',
                'suplr_id'    => 'prtynm',
                'created_on'  => 'created_on'
            ],
            [
                'table'       => 'chqissueentry',
                'suplr_id'    => 'party_rl_nm',
                'created_on'  => 'created_on'
            ],
            [
                'table'       => 'fin_payment_request_supplier',
                'suplr_id'    => 'splrnm'
            ],
            [
                'table'       => 'fin_payment_request_others',
                'suplr_id'    => 'res_person'
            ],
            [
                'table'       => 'fin_inv_proc_supplier',
                'suplr_id'    => 'suplr_id',
                'created_on'  => 'created_on'
            ],
            [
                'table'       => 'prj_po_order',
                'suplr_id'    => 'supl_name',
                'created_on'  => 'created_on'
            ],
            [
                'table'       => 'prj_quotation',
                'suplr_id'    => 'supl_name',
                'created_on'  => 'created_on'
            ],
            [
                'table'       => 'prj_mrn',
                'suplr_id'    => 'suplr_name_id',
                'created_on'  => 'created_on'
            ],
            [
                'table'       => 'prj_dispatch',
                'suplr_id'    => 'suplr_name_id',
                'created_on'  => 'created_on'
            ],
            [
                'table'       => 'pur_po_terms',
                'suplr_id'    => 'supl_name',
                'created_on'  => 'created_on'
            ],
            [
                'table'       => 'fin_direct_payments',
                'suplr_id'    => 'paymentLedgerTo_no',
                'created_on'  => 'createdDt',
                'head'        => 'paymentLdrHdId'
            ],
            [
                'table'       => 'fin_reversMappingsp',
                'suplr_id'    => 'prtclrId',
                'created_on'  => 'createdDt',
                'head'        => 'othrhead'
            ],
            [
                'table'       => 'adjustment_entry_details',
                'suplr_id'    => 'nm',
                'created_on'  => 'dt',
                'head'        => 'inv_typ'
            ],
            [
                'table'       => 'fin_lcasgn',
                'suplr_id'    => 'splrid',
                'created_on'  => 'created_on'
            ],
            [
                'table'       => 'fin_lce',
                'suplr_id'    => 'partyid',
                'created_on'  => 'created_on'
            ],
            [
                'table'       => 'fin_lcr',
                'suplr_id'    => 'party',
                'created_on'  => 'created_on'
            ],
            [
                'table'       => 'fin_lc_discunt',
                'suplr_id'    => 'suplr_id',
                'created_on'  => 'created_dt'
            ]
        ];

        $ids = [];

        $idQuery = mysqli_query($con, "SELECT id FROM prj_supplier");

        if (!$idQuery) {
            throw new Exception(mysqli_error($con));
        }

        while ($obj = mysqli_fetch_object($idQuery)) {
            $ids[] = $obj->id;
        }

        $subtypeids = getSubtypeIds($con, 'prj_supplier');

        if (empty($subtypeids)) {
            throw new Exception("Subtype ids not found");
        }

        $active = [];

        foreach ($supplierMap as $key) {

            $baseTable = $key['table'] ?? '';

            if (empty($baseTable)) {
                throw new Exception('Table name missing in supplierMap');
            }

            $parent_col = $key['suplr_id'] ?? '';

            if (empty($parent_col)) {
                throw new Exception('Supplier id column missing for table: ' . $baseTable);
            }

            $created_col = $key['created_on'] ?? '';

            $head = $key['head'] ?? null;

            if ($baseTable == 'fin_payment_request_supplier') {

                $sql = "SELECT x.$parent_col id FROM $baseTable x JOIN fin_all_pay_request y ON y.id=x.payreq_id JOIN fin_payment_request z ON y.pay_request_id=z.id GROUP BY x.$parent_col HAVING MAX(z.created_on) BETWEEN '$cutoffDate' AND NOW()";
            } elseif ($baseTable == 'fin_payment_request_others') {

                $sql = "SELECT x.$parent_col id FROM $baseTable x JOIN fin_all_pay_request y ON y.id=x.payreq_id JOIN fin_payment_request z ON y.pay_request_id=z.id AND x.othrhead IN ($subtypeids) GROUP BY x.$parent_col HAVING MAX(z.created_on) BETWEEN '$cutoffDate' AND NOW()";
            } elseif (in_array($baseTable, ['fin_direct_payments', 'fin_reversMappingsp', 'adjustment_entry_details']) && !empty($head)) {

                if (empty($created_col)) {
                    throw new Exception('Created column missing for table: ' . $baseTable);
                }

                $sql = "SELECT $parent_col id FROM $baseTable WHERE $head IN ($subtypeids) GROUP BY $parent_col HAVING MAX($created_col) BETWEEN '$cutoffDate' AND NOW()";
            } else {

                if (empty($created_col)) {
                    throw new Exception('Created column missing for table: ' . $baseTable);
                }

                $sql = "SELECT $parent_col id FROM $baseTable GROUP BY $parent_col HAVING MAX($created_col) BETWEEN '$cutoffDate' AND NOW()";
            }

            $res = mysqli_query($con, $sql);

            if (!$res) {
                throw new Exception("Query failed for table : " . $baseTable . " Error : " . mysqli_error($con));
            }

            while ($obj = mysqli_fetch_object($res)) {

                $active[$obj->id] = true;
            }
        }

        $allActiveIds = [];

        $allInactiveIds = [];

        foreach ($ids as $id) {

            if (isset($active[$id])) {

                $allActiveIds[] = $id;
            } else {

                $allInactiveIds[] = $id;
            }
        }

        $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'CRON';

        if (!empty($allActiveIds)) {

            $activeId = implode(',', $allActiveIds);

            $activeQuery = mysqli_query($con, "SELECT id FROM prj_supplier WHERE id IN ($activeId) AND status='0'");

            if (!$activeQuery) {
                throw new Exception(mysqli_error($con));
            }

            $changedActive = [];

            while ($row = mysqli_fetch_object($activeQuery)) {
                $changedActive[] = $row->id;
            }

            if (!mysqli_query($con, "UPDATE prj_supplier SET status='1' WHERE id IN ($activeId) AND status='0'")) {
                throw new Exception(mysqli_error($con));
            }

            foreach ($changedActive as $supplierId) {

                $insertLog = mysqli_query($con, "INSERT INTO fin_creditor_customer_auto_block_log (entity_id, entity_type, action_type, ip_address) VALUES ('$supplierId','1','UNBLOCK','$ip_address')");

                if (!$insertLog) {

                    throw new Exception("Failed to insert UNBLOCK log for supplier ID " . $supplierId . " : " . mysqli_error($con));
                }
            }
        }

        if (!empty($allInactiveIds)) {

            $inactiveId = implode(',', $allInactiveIds);
            
            $inactiveQuery = mysqli_query($con, "SELECT id FROM prj_supplier WHERE id IN ($inactiveId) AND status='1'");

            if (!$inactiveQuery) {
                throw new Exception(mysqli_error($con));
            }

            $changedInactive = [];

            while ($row = mysqli_fetch_object($inactiveQuery)) {
                $changedInactive[] = $row->id;
            }

            if (!mysqli_query($con, "UPDATE prj_supplier SET status='0' WHERE id IN ($inactiveId) AND status='1'")) {
                throw new Exception(mysqli_error($con));
            }

            foreach ($changedInactive as $supplierId) {

                $insertLog = mysqli_query($con, "INSERT INTO fin_creditor_customer_auto_block_log (entity_id, entity_type, action_type, ip_address) VALUES ('$supplierId', '1', 'BLOCK', '$ip_address')");

                if (!$insertLog) {
                    throw new Exception("Failed to insert BLOCK log for supplier ID " . $supplierId . " : " . mysqli_error($con));
                }
            }
        }
    }

    if (!mysqli_commit($con)) {
        throw new Exception("Transaction commit failed : " . mysqli_error($con));
    }
} catch (Exception $e) {

    mysqli_rollback($con);

    error_log("supplier cron error: " . $e->getMessage());
}
